<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'email', 'name', 'phone', 'property_id'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}