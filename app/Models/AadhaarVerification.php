<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AadhaarVerification extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'verification_code',
        'aadhaar_number',
        'masked_aadhaar',
        'person_name',
        'dob',
        'gender',
        'address',
        'status',
        'confidence_score',
        'verhoeff_valid',
        'verification_mode',
        'card_photo',
    ];

    protected $casts = [
        'verhoeff_valid' => 'boolean',
        'created_at' => 'datetime',
    ];
}
