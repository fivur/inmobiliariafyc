<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'client_name',
        'client_phone',
        'client_email',
        'appointment_date',
        'notes',
        'status'
    ];

    protected $casts = [
        'appointment_date' => 'datetime'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}