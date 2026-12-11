<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StarterKit extends Model
{
    protected $fillable = [
        'store_id',
        'name',
        'slug',
        'description',
        'price',
        'category',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(StarterKitItem::class);
    }
    public function store() { return $this->belongsTo(Store::class); }
}
