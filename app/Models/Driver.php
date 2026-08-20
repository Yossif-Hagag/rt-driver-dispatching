<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'current_latitude',
        'current_longitude',
        'is_available',
    ];

    protected $casts = [
        'phone' => 'string',
        'current_latitude' => 'float',
        'current_longitude' => 'float',
        'is_available' => 'boolean',
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function offers()
    {
        return $this->hasMany(TripDriverOffer::class);
    }

    public function locations()
    {
        return $this->hasMany(DriverLocation::class);
    }
}
