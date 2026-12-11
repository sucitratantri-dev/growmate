<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    protected $fillable = [
        'seller_order_id',
        'changed_by',
        'old_status',
        'new_status',
        'actor_type',
        'description',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function sellerOrder()
    {
        return $this->belongsTo(SellerOrder::class);
    }

    public function actor()
    {
        return $this->belongsTo(
            User::class,
            'changed_by'
        );
    }
}
