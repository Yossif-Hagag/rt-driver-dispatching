<?php

namespace App\Jobs;

use App\Models\Trip;
use App\Services\DispatchingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class DispatchTripJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Trip $trip) {}

    public function handle(DispatchingService $dispatchingService): void
    {
        // 1. send the trip to the nearest available drivers
        $drivers = $dispatchingService->dispatch($this->trip);

        // 2. Simulate sending mock notifications to the drivers
        // (in a real-world scenario, this would be replaced with actual notification logic)
        Log::info("Dispatching trip #{$this->trip->id} to {$drivers->count()} drivers.");

        foreach ($drivers as $driver) {
            Log::info("Mock Notification sent to Driver #{$driver->id} for Trip #{$this->trip->id}");
        }
    }
}
