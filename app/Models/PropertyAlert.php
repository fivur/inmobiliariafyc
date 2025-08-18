<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyAlert extends Model
{
    protected $fillable = [
        'email', 'name', 'phone', 'location', 'type', 'modality',
        'min_price', 'max_price', 'min_bedrooms', 'min_area', 'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'min_area' => 'decimal:2'
    ];
}