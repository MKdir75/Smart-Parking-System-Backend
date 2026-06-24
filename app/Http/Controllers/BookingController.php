<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BookingService;

class BookingController extends Controller
{
    protected $service;

    public function __construct(BookingService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return $this->service->getAllBookings();
    }

    public function store(Request $request)
    {
        try {
            return $this->service->createBooking($request->all(), auth()->id());
        } catch (\Exception $e) {
            return response()->json(['error'=>$e->getMessage()],400);
        }
    }
}

