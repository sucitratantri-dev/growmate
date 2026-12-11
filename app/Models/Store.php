<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
        'chat_preferences', 'logo', 'banner', 'operational_since', 'inactivity_warning_at',
        'user_id',
        'store_name',
        'slug',
        'description',
        'phone',
        'address',
        'ktp_path',
        'ktp_consent_at',
        'ktp_verified_at',
        'status',
        'operational_status',
        'first_product_uploaded_at',
        'last_activity_at',
        'first_warning_at',
        'final_warning_at',
        'deactivated_at',
        'deactivation_reason',
        'deactivation_type',
        'reactivation_requested_at',
        'reviewed_by',
'reviewed_at',
'rejection_reason',
'ktp_verified_at',
    ];

    protected $hidden = [
        'ktp_path',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
    ];

    protected $casts = [
        'chat_preferences'=>'array', 'operational_since'=>'datetime', 'inactivity_warning_at'=>'datetime',
        'ktp_consent_at' => 'datetime',
        'ktp_verified_at' => 'datetime',
        'first_product_uploaded_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'first_warning_at' => 'datetime',
        'final_warning_at' => 'datetime',
        'deactivated_at' => 'datetime',
        'reactivation_requested_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(SellerOrder::class);
    }

    public function isOperational(): bool
    {
        return $this->status === 'approved'
            && $this->operational_status === 'active'
            && $this->user?->account_status === 'active';
    }

    public function commissions()
{
    return $this->hasMany(PlatformCommission::class);
}

public function reviewer()
{
    return $this->belongsTo(User::class, 'reviewed_by');
}

}
