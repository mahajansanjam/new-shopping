<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'staff_code',
        'name',
        'photo',
        'phone',
        'alternate_phone',
        'email',
        'role',
        'salary',
        'joining_date',
        'address',
        'shift_timing',
        'id_proof_number',
        'status',
        'notes',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'joining_date' => 'date',
    ];
}
