<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'account_status',
        'suspension_reason',
        'suspended_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at' => 'datetime',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    // Percakapan yang dimulai oleh Customer
    public function customerConversations()
    {
        return $this->hasMany(Conversation::class, 'customer_id');
    }

    // Pesan yang dikirim oleh user
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function isSuspended(): bool
    {
        return $this->account_status === 'suspended';
    }

}
