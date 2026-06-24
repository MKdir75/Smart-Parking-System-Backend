<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\ParkingSlot;

class AdminController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'total_slots'    => ParkingSlot::count(),
            'booked_slots'   => ParkingSlot::where('status','booked')->count(),
            'total_bookings' => Booking::count(),
            'total_payments' => Payment::sum('amount')
        ]);
    }
}
