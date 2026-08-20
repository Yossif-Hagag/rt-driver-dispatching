<?php
namespace App\Events;

use App\Models\Trip;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class TripStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(public Trip $trip) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('trip.' . $this->trip->id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'trip-status-updated';
    }
}
