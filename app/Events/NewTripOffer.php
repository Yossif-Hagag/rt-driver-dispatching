<?php

namespace App\Events;

use App\Models\TripDriverOffer;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewTripOffer implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public TripDriverOffer $offer)
    {
        $this->offer->load('trip.customer');
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('driver.' . $this->offer->driver_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new-trip-offer';
    }
}
