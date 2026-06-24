<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class ParkingSlot extends Model
{
    protected $fillable = [
        'slot_number',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'slot_id');
    }
}
