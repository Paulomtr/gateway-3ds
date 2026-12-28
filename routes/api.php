<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('payments', PaymentController::class)->only(['store', 'show']);
    Route::post('payments/{payment}/challenge', [PaymentController::class, 'challenge']);
});