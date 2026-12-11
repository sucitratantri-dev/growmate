<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $fillable = [
        'product_id',
        'supplier_id',
        'type',
        'quantity',
        'reference',
        'notes',
    ];
}
