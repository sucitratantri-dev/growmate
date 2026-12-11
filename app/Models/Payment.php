<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'gateway',
        'gateway_transaction_id',
        'payment_type',
        'qr_url',
        'gross_amount',
        'status',
        'expires_at',
        'raw_response',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'expires_at' => 'datetime',
        'raw_response' => 'array',
    ];
}
