<?php

namespace Database\Factories;

use App\Models\Trip;
use App\Models\TripEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TripEvent>
 */
class TripEventFactory extends Factory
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
            'status' => $this->faker->randomElement(['searching', 'accepted', 'arrived', 'started', 'completed', 'cancelled']),
            'created_at' => now(),
        ];
    }
}
