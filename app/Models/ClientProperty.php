<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProperty extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_name', 'owner_phone', 'owner_email', 'owner_id_number', 'owner_address',
        'title', 'description', 'location', 'neighborhood', 'type', 'modality', 'price', 'area',
        'bedrooms', 'bathrooms', 'specific_data', 'images', 'status', 'admin_notes'
    ];

    protected $casts = [
        'specific_data' => 'array',
        'images' => 'array',
        'price' => 'decimal:2',
        'area' => 'decimal:2',
        'reviewed_at' => 'datetime'
    ];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}