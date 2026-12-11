<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    protected $fillable = [
        'commission_rate',
        'first_warning_days',
        'final_warning_days',
        'no_product_limit_days',
        'inactivity_warning_days',
        'inactivity_limit_days',
        'auto_deactivate',
        'updated_by',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'first_warning_days' => 'integer',
        'final_warning_days' => 'integer',
        'no_product_limit_days' => 'integer',
        'inactivity_warning_days' => 'integer',
        'inactivity_limit_days' => 'integer',
        'auto_deactivate' => 'boolean',
    ];

    // AMBIL PENGATURAN PLATFORM

    public static function current(): self
    {
        return static::findOrFail(1);
    }

    // ADMIN TERAKHIR YANG MENGUBAH

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
