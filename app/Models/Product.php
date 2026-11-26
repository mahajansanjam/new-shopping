<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'category',
        'price',
        'stock_qty',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
