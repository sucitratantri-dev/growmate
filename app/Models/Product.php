<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'stock',
        'min_stock',
        'difficulty',
        'sunlight',
        'water_needs',
        'harvest_days',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Percakapan yang berkaitan dengan produk ini
    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function scopeVisible($query) {
        return $query->where('is_active',true)->where(function($q) {
            $q->whereNull('store_id')->orWhereHas('store', fn($s) => $s->where('status','approved')->where('operational_status','active')->whereHas('user',fn($u)=>$u->where('account_status','active')));
        });
    }
}
