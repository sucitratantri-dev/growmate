<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomKitItem extends Model
{
    protected $fillable = [
        'custom_kit_id',
        'product_id',
        'quantity',
        'unit_price',
    ];
}
