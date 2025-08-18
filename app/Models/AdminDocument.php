<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminDocument extends Model
{
    protected $fillable = [
        'name', 'type', 'file_path', 'description', 'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];
}