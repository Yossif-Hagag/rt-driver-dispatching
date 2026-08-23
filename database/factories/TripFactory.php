<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Trip ' . $this->faker->unique()->randomNumber(3),
            'customer_id' => Customer::factory(),
            'driver_id' => Driver::factory(),
            'pickup_latitude' => $this->faker->latitude(30.0, 31.0),
            'pickup_longitude' => $this->faker->longitude(31.0, 32.0),
            'status' => $this->faker->randomElement(['searching', 'arrived', 'started', 'completed', 'cancelled']),
        ];
    }
}
