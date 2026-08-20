<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverLocation;
use App\Services\DispatchingService;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function available(Request $request, DispatchingService $dispatchingService)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|max:50',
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

        return response()->json([
            'message' => 'Location updated successfully',
            'data' => [
                'driver_id' => $driver->id,
                'latitude' => $driver->current_latitude,
                'longitude' => $driver->current_longitude,
            ],
        ]);
    }
}
