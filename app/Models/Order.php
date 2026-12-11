<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'subtotal',
        'shipping_cost',
        'total',
        'status',
        'payment_status',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Seluruh produk dalam transaksi
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Seluruh subpesanan berdasarkan toko
    public function sellerOrders()
    {
        return $this->hasMany(SellerOrder::class);
    }

    public function manualQris(){return $this->hasOne(ManualQrisPayment::class);}

    // Pembayaran utama
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Customer pemilik transaksi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Seluruh pengiriman dalam transaksi
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    // Jumlah subpesanan yang selesai
    public function completedSellerOrdersCount(): int
    {
        return $this->sellerOrders()
            ->where('status', 'completed')
            ->count();
    }

    // Apakah seluruh subpesanan berhasil diselesaikan
    public function allSellerOrdersCompleted(): bool
    {
        return $this->sellerOrders()->exists()
            && !$this->sellerOrders()
                ->whereNotIn('status', ['completed','refunded'])
                ->exists();
    }
}
