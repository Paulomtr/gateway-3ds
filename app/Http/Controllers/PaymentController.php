<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\FakeIssuer;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, FakeIssuer $issuer)
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:1',
            'card_last4' => 'required|digits:4',
        ]);

        $key = $request->header('Idempotency-Key');
        abort_if(! $key || strlen($key) > 255, 400, 'Envie o cabeçalho Idempotency-Key.');

        $payment = Payment::createOrFirst(
            ['user_id' => $request->user()->id, 'idempotency_key' => $key],
            $data
        );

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

    public function show(Request $request, Payment $payment)
    {
        abort_if((int) $payment->user_id !== $request->user()->id, 404);

        return $payment;
    }

    public function challenge(Request $request, Payment $payment)
    {
        abort_if((int) $payment->user_id !== $request->user()->id, 404);

        $data = $request->validate(['code' => 'required|digits:6']);

        $updated = Payment::whereKey($payment->id)
            ->where('status', 'challenge_required')
            ->update(['status' => $data['code'] === '123456' ? 'authenticated' : 'declined']);

        abort_if($updated === 0, 409, 'Este pagamento não aguarda um desafio.');

        return $payment->refresh();
    }
}