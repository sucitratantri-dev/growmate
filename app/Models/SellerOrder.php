<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerOrder extends Model
{
    protected $fillable = [
        'order_id',
        'store_id',
        'order_number',
        'store_name',
        'subtotal',
        'shipping_cost',
        'total',
        'status',
        'processed_at',
        'received_at',
        'completed_at',
        'completion_type',
        'commission_total',
'seller_net_total',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total' => 'decimal:2',
        'processed_at' => 'datetime',
        'received_at' => 'datetime',
        'completed_at' => 'datetime',
        'commission_total' => 'decimal:2',
'seller_net_total' => 'decimal:2',
    ];

    // Pesanan utama Customer
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Toko yang menerima pesanan
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    // Produk dalam pesanan toko
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Informasi pengiriman
    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    // Laporan kendala pengiriman
    public function disputes()
    {
        return $this->hasMany(ShippingDispute::class);
    }

    // Riwayat perubahan status
    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function returns(){return $this->hasMany(QrisReturn::class);}
    public function payoutItem(){return $this->hasOne(SellerPayoutItem::class);}

    // Mengecek laporan kendala yang masih aktif
    public function hasActiveDispute(): bool
    {
        return $this->returns()->whereIn('status',['open','reviewing','approved_refund'])->exists() || $this->disputes()
            ->whereIn('status', [
                'open',
                'reviewing',
                'escalated',
            ])
            ->exists();
    }

    // Mengecek apakah pesanan memenuhi syarat
    // penyelesaian otomatis
    public function canAutoComplete(): bool
    {
        $shipment = $this->shipment;

        return $this->order->payment_status === 'paid'
            && $this->status === 'shipped'
            && $shipment !== null
            && $shipment->auto_complete_at !== null
            && now()->greaterThanOrEqualTo(
                $shipment->auto_complete_at
            )
            && !$this->hasActiveDispute();
    }

    public function commissions()
{
    return $this->hasMany(PlatformCommission::class);
}
}
