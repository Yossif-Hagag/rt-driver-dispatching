<?php

namespace Tests\Feature\Models;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\TripDriverOffer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TripTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_acceptance_assigns_driver_to_trip()
    {
        $customer = Customer::factory()->create();
        $driver = Driver::factory()->create(['is_available' => true]);

        $trip = Trip::factory()->create([
            'customer_id' => $customer->id,
            'status' => 'searching',
        ]);

        TripDriverOffer::factory()->create([
            'trip_id' => $trip->id,
            'driver_id' => $driver->id,
            'status' => 'pending',
        ]);

        $response = $this->postJson("/api/trips/{$trip->id}/accept", [
            'driver_id' => $driver->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Trip accepted successfully',
            ]);

        $this->assertDatabaseHas('trips', [
            'id' => $trip->id,
            'driver_id' => $driver->id,
            'name' => $trip->name,
            'status' => 'accepted',
        ]);

        $this->assertDatabaseHas('drivers', [
            'id' => $driver->id,
            'is_available' => false,
        ]);
    }

    public function test_second_driver_cannot_accept_already_accepted_trip()
    {
        $customer = Customer::factory()->create();
        $driver1 = Driver::factory()->create(['is_available' => true]);
        $driver2 = Driver::factory()->create(['is_available' => true]);

        $trip = Trip::factory()->create([
            'customer_id' => $customer->id,
            'status' => 'searching',
        ]);

        TripDriverOffer::factory()->create(['trip_id' => $trip->id, 'driver_id' => $driver1->id]);
        TripDriverOffer::factory()->create(['trip_id' => $trip->id, 'driver_id' => $driver2->id]);

        // first driver accepts the trip
        $this->postJson("/api/trips/{$trip->id}/accept", ['driver_id' => $driver1->id]);

        // second driver tries to accept the same trip
        $response = $this->postJson("/api/trips/{$trip->id}/accept", ['driver_id' => $driver2->id]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Trip already accepted',
            ]);
    }

    public function test_it_handles_100_concurrent_acceptance_attempts_safely()
    {
        // this test simulates 100 drivers trying to accept the same trip at the same time,
        //  and ensures that only one driver can successfully accept it, while the others are rejected.

        $customer = Customer::factory()->create();
        $trip = Trip::factory()->create([
            'customer_id' => $customer->id,
            'status' => 'searching',
        ]);

        // create 100 drivers and offer them to the trip
        $drivers = Driver::factory()->count(100)->create(['is_available' => true]);

        foreach ($drivers as $driver) {
            TripDriverOffer::factory()->create([
                'trip_id' => $trip->id,
                'driver_id' => $driver->id,
            ]);
        }

        // to send 100 requests at the same time to the same endpoint
        $url = url("/api/trips/{$trip->id}/accept");

        $responses = Http::pool(function (Pool $pool) use ($drivers, $url) {
            return $drivers->map(function ($driver) use ($pool, $url) {
                return $pool->post($url, ['driver_id' => $driver->id]);
            });
        });

        $successfulAttempts = 0;
        $rejectedAttempts = 0;

        foreach ($responses as $response) {
            if ($response->status() === 200) {
                $successfulAttempts++;
            } elseif ($response->status() === 422 || $response->status() === 400) {
                $rejectedAttempts++;
            }
        }

        // make sure only one driver was able to accept the trip, and the rest were rejected
        $this->assertEquals(1, $successfulAttempts);
        $this->assertEquals(99, $rejectedAttempts);

        // make sure the trip status is updated to accepted
        $this->assertDatabaseHas('trips', [
            'id' => $trip->id,
            'name' => $trip->name,
            'status' => 'accepted',
        ]);
    }

    public function test_dispatch_only_selects_up_to_5_available_drivers_within_5_km()
    {
        $customer = Customer::factory()->create();

        // customer's pickup location
        $pickupLat = 30.0444;
        $pickupLng = 31.2357;

        // 1. Driver unavailable (nearby) - should be ignored
        Driver::factory()->create(['current_latitude' => 30.0450, 'current_longitude' => 31.2360, 'is_available' => false]);

        // 2. A driver who is too far away (outside a 5 km radius) - should be ignored
        Driver::factory()->create(['current_latitude' => 30.5000, 'current_longitude' => 31.5000, 'is_available' => true]);

        // 3. currently available drivers within 5 km
        Driver::factory()->count(10)->create([
            'current_latitude' => 30.0460,
            'current_longitude' => 31.2370,
            'is_available' => true
        ]);

        $response = $this->postJson('/api/trips', [
            'customer_id' => $customer->id,
            'name' => 'Test Trip',
            'pickup_latitude' => $pickupLat,
            'pickup_longitude' => $pickupLng,
            'service_type' => 'Car towing'
        ]);

        $response->assertStatus(201);

        $tripId = $response->json('data.id');

        // make sure there are 5 offers for the trip
        $this->assertDatabaseCount('trip_driver_offers', 5);

        // make sure all offers are for available drivers
        $offers = TripDriverOffer::where('trip_id', $tripId)->with('driver')->get();
        foreach ($offers as $offer) {
            $this->assertTrue($offer->driver->is_available);
        }
    }
}
