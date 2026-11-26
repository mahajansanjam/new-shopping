<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'customer_name',
        'phone',
        'email',
        'product_interest',
        'expected_amount',
        'status',
    ];

    protected $casts = [
        'expected_amount' => 'decimal:2',
        'created_at' => 'datetime',
    ];
}
