<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:1',
            'card_last4' => 'required|digits:4',
        ]);

        $payment = Payment::create($data);

        return response()->json($payment->refresh(), 201);
    }

    public function show(Payment $payment)
    {
        return $payment;
    }
}