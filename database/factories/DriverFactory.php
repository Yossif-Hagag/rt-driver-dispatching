<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'current_latitude' => $this->faker->latitude(30.0000, 30.1000),
            'current_longitude' => $this->faker->longitude(31.2000, 31.3000),
            'is_available' => $this->faker->boolean(),
        ];
    }
}
