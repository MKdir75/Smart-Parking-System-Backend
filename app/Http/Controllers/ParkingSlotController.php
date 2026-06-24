<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ParkingSlotService;

class ParkingSlotController extends Controller
{
    protected $service;

    public function __construct(ParkingSlotService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return $this->service->getAllSlots();
    }

    public function store(Request $request)
    {
        return $this->service->createSlot($request->all());
    }
}
