<?php

namespace App\Services;

use App\Models\Payment;

class PaymentService
{
    public function createPayment($data)
    {
        return Payment::create([
            'booking_id' => $data['booking_id'],
            'amount' => $data['amount'],
            'status' => 'paid'
        ]);
    }

    public function getPayments()
    {
        return Payment::with('booking')->get();
    }
}
