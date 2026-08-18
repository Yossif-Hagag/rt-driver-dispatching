<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\DriverLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DriverLocation>
 */
class DriverLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'driver_id' => Driver::factory(),
            'latitude' => $this->faker->latitude(30.0000, 30.1000),
            'longitude' => $this->faker->longitude(31.2000, 31.3000),
            'created_at' => now(),
        ];
    }
}
