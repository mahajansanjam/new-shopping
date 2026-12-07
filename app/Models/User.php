<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'provider',
        'otp_code',
        'otp_expiry',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'otp_expiry' => 'datetime',
        'created_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'typing_at' => 'datetime',
    ];

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null && $this->last_seen_at->greaterThanOrEqualTo(now()->subSeconds(35));
    }

    public function isTypingTo(int $userId): bool
    {
        return (int) $this->typing_to_user_id === $userId
            && $this->typing_at !== null
            && $this->typing_at->greaterThanOrEqualTo(now()->subSeconds(5));
    }
}
