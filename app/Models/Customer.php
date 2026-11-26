<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'customer_code',
        'name',
        'phone',
        'alternate_phone',
        'email',
        'address',
        'landmark',
        'city',
        'pincode',
        'khata_type',
        'credit_limit',
        'opening_balance',
        'current_balance',
        'ration_preferences',
        'delivery_day',
        'customer_tag',
        'status',
        'notes',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'created_at' => 'datetime',
    ];
}
