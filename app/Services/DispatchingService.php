<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\TripDriverOffer;
use Illuminate\Support\Collection;

class DispatchingService
{
    /**
     * search for nearby available drivers within a certain radius (default 5 km)
     * from the given latitude and longitude.
     */
    public function findNearbyDrivers(float $latitude, float $longitude, int $radiusInKm = 5, int $limit = 5): Collection
    {
        /*
         * Haversine formula to calculate the great-circle distance between two points
         * on the Earth given their latitude and longitude in decimal degrees.
         * The number 6371 is the Earth's radius in kilometers.
         */
        $haversine = "(6371 * acos(cos(radians(?))
                        * cos(radians(current_latitude))
                        * cos(radians(current_longitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(current_latitude))))";

        return Driver::select('id', 'name', 'is_available')
            ->selectRaw("{$haversine} AS distance", [$latitude, $longitude, $latitude])
            ->where('is_available', true) // ensuring the driver is available
            ->having('distance', '<=', $radiusInKm) // fetching only those within the 5 km radius
            ->orderBy('distance', 'asc') // ordering them from the nearest to the farthest
            ->limit($limit) // limiting to the maximum of 5 drivers
            ->get();
    }

    /**
     * dispatch the trip to the nearest available drivers by creating offers for them.
     */
    public function dispatch(Trip $trip): Collection
    {
        // 1. search for the nearest available drivers based on the pickup location
        $nearbyDrivers = $this->findNearbyDrivers(
            $trip->pickup_latitude,
            $trip->pickup_longitude
        );

        if ($nearbyDrivers->isEmpty()) {
            // if no nearby drivers are found
            return $nearbyDrivers;
        }

        // 2. prepare the data for insertion into the trip driver offers table
        $offers = [];
        $now = now();

        foreach ($nearbyDrivers as $driver) {
            $offers[] = [
                'trip_id' => $trip->id,
                'driver_id' => $driver->id,
                'status' => 'pending',
                'distance' => $driver->distance,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 3. insert the offers into the trip driver offers table in a single query for efficiency
        TripDriverOffer::insert($offers);


        return $nearbyDrivers;
    }
}
