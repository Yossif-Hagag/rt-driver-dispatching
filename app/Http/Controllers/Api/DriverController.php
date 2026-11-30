<?php

namespace App\Http\Controllers\Api;

use App\Events\DriverLocationUpdated;
use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverLocation;
use App\Models\Trip;
use App\Services\DispatchingService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DriverController extends Controller
{
    /**
     * Trip statuses during which the customer should see the driver moving live.
     */
    private const ACTIVE_TRIP_STATUSES = ['accepted', 'arrived', 'started'];

    public function available(Request $request, DispatchingService $dispatchingService)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:1|max:50',
        ]);

        $drivers = $dispatchingService->findNearbyDrivers(
            $validated['latitude'],
            $validated['longitude'],
            $validated['radius'] ?? 5
        );

        return response()->json(['data' => $drivers]);
    }

    public function updateLocation(Request $request, $id)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $driver = Driver::findOrFail($id);

        $driver->update([
            'current_latitude' => $validated['latitude'],
            'current_longitude' => $validated['longitude'],
        ]);

        DriverLocation::create([
            'driver_id' => $driver->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'created_at' => now(),
        ]);

        // Push the new position to the customer of the driver's active trip, if any.
        $activeTrip = Trip::where('driver_id', $driver->id)
            ->whereIn('status', self::ACTIVE_TRIP_STATUSES)
            ->latest('id')
            ->first();

        if ($activeTrip) {
            try {
                broadcast(new DriverLocationUpdated(
                    $activeTrip->id,
                    (float) $validated['latitude'],
                    (float) $validated['longitude'],
                ));
            } catch (Exception $e) {
                Log::error("Failed to broadcast location for trip #{$activeTrip->id}: {$e->getMessage()}");
            }
        }

        return response()->json([
            'message' => 'Location updated successfully',
            'data' => [
                'driver_id' => $driver->id,
                'latitude' => $driver->current_latitude,
                'longitude' => $driver->current_longitude,
                'active_trip_id' => $activeTrip?->id,
            ],
        ]);
    }
}
