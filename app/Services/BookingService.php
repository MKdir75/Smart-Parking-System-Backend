<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\ParkingSlot;

class BookingService
{
    public function getAllBookings()
    {
        return Booking::with('slot')->get();
    }

    public function createBooking($data, $userId)
    {
        $slot = ParkingSlot::find($data['slot_id']);
        if ($slot->status !== 'available') {
            throw new \Exception('Slot not available');
        }

        $booking = Booking::create([
            'user_id' => $userId,
            'slot_id' => $slot->id,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time']
        ]);

        $slot->update(['status' => 'booked']);
        return $booking;
    }
}
