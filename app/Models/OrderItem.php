<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'seller_order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
        'commission_rate',
        'commission_amount',
        'seller_net_amount',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'seller_net_amount' => 'decimal:2',
    ];

    // Pesanan utama
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Pesanan berdasarkan toko
    public function sellerOrder()
    {
        return $this->belongsTo(SellerOrder::class);
    }

    // Informasi produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function platformCommission()
    {
        return $this->hasOne(PlatformCommission::class);
    }
}
