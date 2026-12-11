<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformCommission extends Model
{
    protected $fillable = [
        'reference_number',
        'order_item_id',
        'seller_order_id',
        'store_id',
        'store_name',
        'product_name',
        'quantity',
        'product_subtotal',
        'commission_rate',
        'commission_amount',
        'seller_net_amount',
        'status',
        'recognized_at',
        'reversed_at',
        'reversal_reason',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'product_subtotal' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'seller_net_amount' => 'decimal:2',
        'recognized_at' => 'datetime',
        'reversed_at' => 'datetime',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function sellerOrder()
    {
        return $this->belongsTo(SellerOrder::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
