<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\TripDriverOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TripDriverOffer>
 */
class TripDriverOfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'trip_id' => Trip::factory(),
            'driver_id' => Driver::factory(),
            'status' => $this->faker->randomElement(['pending', 'accepted', 'rejected']),
            'distance' => $this->faker->randomFloat(2, 0.5, 4.9),
        ];
    }
}
