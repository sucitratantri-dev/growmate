<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StarterKitItem extends Model
{
    protected $fillable = [
        'starter_kit_id',
        'product_id',
        'quantity',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
