<?php

namespace Database\Seeders;

use App\Models\TripDriverOffer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripDriverOfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TripDriverOffer::factory()->count(10)->create();
    }
}
