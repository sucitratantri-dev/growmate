<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'order_id',
        'seller_order_id',
        'courier',
        'tracking_number',
        'shipping_proof',
        'status',
        'shipped_at',
        'estimated_arrival_at',
        'auto_complete_at',
        'extension_count',
        'extension_reason',
    ];

    protected $casts = [
        'shipped_at' => 'datetime',
        'estimated_arrival_at' => 'datetime',
        'auto_complete_at' => 'datetime',
        'extension_count' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sellerOrder()
    {
        return $this->belongsTo(SellerOrder::class);
    }

    // Mengecek apakah batas konfirmasi sudah habis
    public function isConfirmationExpired(): bool
    {
        return $this->auto_complete_at !== null
            && now()->greaterThanOrEqualTo(
                $this->auto_complete_at
            );
    }

    // Sisa waktu konfirmasi dalam detik
    public function remainingSeconds(): int
    {
        if (!$this->auto_complete_at) {
            return 0;
        }

        return max(
            0,
            $this->auto_complete_at->timestamp
                - now()->timestamp
        );
    }
}
