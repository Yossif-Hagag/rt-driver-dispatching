<?php
namespace App\Events;

use App\Models\Trip;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class TripAccepted implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(public Trip $trip)
    {
        $this->trip->load('driver');
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('customer.' . $this->trip->customer_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'trip-accepted';
    }
}
