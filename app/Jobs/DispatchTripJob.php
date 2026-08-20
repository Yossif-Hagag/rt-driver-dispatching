<?php

namespace App\Jobs;

use App\Events\NewTripOffer;
use App\Models\Trip;
use App\Models\TripDriverOffer;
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
        $drivers = $dispatchingService->dispatch($this->trip);

        Log::info("Dispatching trip #{$this->trip->id} to {$drivers->count()} drivers.");

        $offers = TripDriverOffer::where('trip_id', $this->trip->id)->get();

        foreach ($offers as $offer) {

            broadcast(new NewTripOffer($offer));

            Log::info("Real-time Event sent to Driver #{$offer->driver_id} for Trip #{$this->trip->id}");
        }
    }
}
