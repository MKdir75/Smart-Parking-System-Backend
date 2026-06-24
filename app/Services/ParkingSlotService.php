<?php

namespace App\Services;

use App\Models\ParkingSlot;

class ParkingSlotService
{
    public function getAllSlots()
    {
        return ParkingSlot::all();
    }

    public function createSlot($data)
    {
        return ParkingSlot::create([
            'slot_number' => $data['slot_number'],
            'status' => 'available'
        ]);
    }
}
