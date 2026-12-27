<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\FakeIssuer;

class PaymentController extends Controller
{
    public function store(Request $request, FakeIssuer $issuer)
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:1',
            'card_last4' => 'required|digits:4',
        ]);

        $key = $request->header('Idempotency-Key');
        abort_if(!$key || strlen($key) > 255, 400, 'Envie o cabeçalho Idempotency-Key.');

        $payment = Payment::createOrFirst(['idempotency_key' => $key], $data);

        abort_if(
            (int) $payment->amount !== (int) $data['amount'] || $payment->card_last4 !== $data['card_last4'],
            409,
            'Chave já usada com outros dados.'
        );
        if ($payment->wasRecentlyCreated) {
            $payment->update(['status' => $issuer->authenticate($payment->card_last4)]);
        }

        return response()->json($payment->refresh(), $payment->wasRecentlyCreated ? 201 : 200);
    }
}