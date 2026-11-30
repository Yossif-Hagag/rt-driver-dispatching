<?php

namespace App\Http\Controllers\Api;

use App\Events\TripAccepted;
use App\Events\TripStatusUpdated;
use App\Http\Controllers\Controller;
use App\Jobs\DispatchTripJob;
use App\Models\Trip;
use App\Models\TripEvent;
use App\Services\TripService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TripController extends Controller
{
    public function __construct(protected TripService $tripService) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string',
            'pickup_latitude' => 'required|numeric|between:-90,90',
            'pickup_longitude' => 'required|numeric|between:-180,180',
        ]);

        $trip = Trip::create([
            'customer_id' => $validated['customer_id'],
            'name' => $validated['name'],
            'pickup_latitude' => $validated['pickup_latitude'],
            'pickup_longitude' => $validated['pickup_longitude'],
            'status' => 'searching',
        ]);

        TripEvent::create([
            'trip_id' => $trip->id,
            'status' => 'searching',
            'created_at' => now(),
        ]);

        DispatchTripJob::dispatch($trip);

        return response()->json([
            'message' => 'Trip created and dispatch process started',
            'data' => $trip,
        ], 201);
    }

    public function show($id)
    {
        $trip = Trip::with(['customer', 'driver', 'offers', 'events'])->findOrFail($id);

        return response()->json(['data' => $trip]);
    }

    public function accept(Request $request, $id)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
        ]);

        try {
            $trip = $this->tripService->acceptTrip($id, $validated['driver_id']);
        } catch (Exception $e) {
            $statusCode = $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 400;

            return response()->json([
                'message' => $e->getMessage(),
            ], $statusCode);
        }

        // The transaction has committed at this point, so the customer is only
        // notified about an acceptance that actually persisted.
        // A broadcasting failure must not turn a successful acceptance into an error.
        try {
            broadcast(new TripAccepted($trip));
        } catch (Exception $e) {
            Log::error("Failed to broadcast TripAccepted for trip #{$trip->id}: {$e->getMessage()}");
        }

        return response()->json([
            'message' => 'Trip accepted successfully',
            'data' => $trip,
        ], 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:arrived,started,completed',
            'driver_id' => 'required|exists:drivers,id',
        ]);

        $trip = Trip::findOrFail($id);

        if ($trip->driver_id != $validated['driver_id']) {
            return response()->json(['message' => 'Unauthorized driver for this trip'], 403);
        }

        $trip->status = $validated['status'];
        $trip->save();

        if ($validated['status'] === 'completed') {
            $trip->driver()->update(['is_available' => true]);
        }

        TripEvent::create([
            'trip_id' => $trip->id,
            'status' => $validated['status'],
            'created_at' => now(),
        ]);

        broadcast(new TripStatusUpdated($trip));

        return response()->json([
            'message' => "Trip status updated to {$validated['status']}",
            'data' => $trip,
        ]);
    }
}
