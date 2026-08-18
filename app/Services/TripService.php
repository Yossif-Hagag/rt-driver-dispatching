<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\TripDriverOffer;
use App\Models\TripEvent;
use Illuminate\Support\Facades\DB;
use Exception;

class TripService
{
    /**
     * Accept a trip by a driver, ensuring that only one driver can accept it even under high concurrency.
     */
    public function acceptTrip(int $tripId, int $driverId)
    {
        return DB::transaction(function () use ($tripId, $driverId) {

            // 1. Retrieve the trip and lock it (preventing other operations from modifying it until this transaction is complete)
            $trip = Trip::where('id', $tripId)->lockForUpdate()->first();

            if (!$trip) {
                throw new Exception('Trip not found', 404);
            }

            // 2. Check if the trip is still available
            // If another driver has already completed their transaction, the status will be 'accepted'
            if ($trip->status !== 'searching') {
                throw new Exception('Trip already accepted', 422);
            }

            // 3. Ensure this driver has been sent an offer (Offer) in the first place
            $offer = TripDriverOffer::where('trip_id', $tripId)
                ->where('driver_id', $driverId)
                ->first();

            if (!$offer) {
                throw new Exception('You are not authorized to accept this trip', 403);
            }

            // 4. Update trip data and link it to the winning driver
            $trip->driver_id = $driverId;
            $trip->status = 'accepted';
            $trip->save();

            // 5. Update the winning driver's offer status
            $offer->update(['status' => 'accepted']);

            // 6. Reject the remaining offers for other drivers
            TripDriverOffer::where('trip_id', $tripId)
                ->where('id', '!=', $offer->id)
                ->update(['status' => 'rejected']);

            // 7. Change the driver's status to unavailable (since they are on a trip now)
            Driver::where('id', $driverId)->update(['is_available' => false]);

            // 8. Register the event (Event) for real-time updates
            TripEvent::create([
                'trip_id' => $trip->id,
                'status' => 'accepted',
                'created_at' => now(),
            ]);

            return $trip;
        });
    }
}
