<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasUuids;

    protected $fillable = ['amount', 'currency', 'status', 'card_last4', 'idempotency_key', 'user_id'];

    protected $hidden = ['user_id', 'idempotency_key'];
}
