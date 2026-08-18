<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripDriverOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'driver_id',
        'status',
        'distance',
    ];

    protected $casts = [
        'distance' => 'float',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
