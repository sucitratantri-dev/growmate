<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingDispute extends Model
{
    protected $fillable = [
        'seller_order_id',
        'user_id',
        'type',
        'reason',
        'evidence',
        'previous_status',
        'status',
        'seller_response',
        'admin_response',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function sellerOrder()
    {
        return $this->belongsTo(SellerOrder::class);
    }

    public function customer()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function resolver()
    {
        return $this->belongsTo(
            User::class,
            'resolved_by'
        );
    }

    public function isActive(): bool
    {
        return in_array($this->status, [
            'open',
            'reviewing',
            'escalated',
        ]);
    }
}
