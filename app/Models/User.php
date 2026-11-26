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
    ];
}
