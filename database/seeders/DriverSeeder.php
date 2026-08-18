<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Driver::create([
            'id' => 1,
            'name' => 'Driver 1',
            'current_latitude' => 30.0500,
            'current_longitude' => 31.2400,
            'is_available' => true,
        ]);

        Driver::create([
            'id' => 2,
            'name' => 'Driver 2',
            'current_latitude' => 30.0700,
            'current_longitude' => 31.2500,
            'is_available' => true,
        ]);

        Driver::create([
            'id' => 3,
            'name' => 'Driver 3',
            'current_latitude' => 30.1000,
            'current_longitude' => 31.2800,
            'is_available' => false,
        ]);

        Driver::factory()->count(10)->create([
            'current_latitude' => 30.0450,
            'current_longitude' => 31.2360,
            'is_available' => true,
        ]);
    }
}
