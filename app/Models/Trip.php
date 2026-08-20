<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'customer_id',
        'driver_id',
        'pickup_latitude',
        'pickup_longitude',
        'status',
    ];

    protected $casts = [
        'pickup_latitude' => 'float',
        'pickup_longitude' => 'float',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function offers()
    {
        return $this->hasMany(TripDriverOffer::class);
    }

    public function events()
    {
        return $this->hasMany(TripEvent::class);
    }
}
