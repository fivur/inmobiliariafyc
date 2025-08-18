<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMediaSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'youtube_url',
        'whatsapp_number',
        'show_on_properties',
        'auto_share_properties'
    ];

    protected $casts = [
        'show_on_properties' => 'boolean',
        'auto_share_properties' => 'boolean'
    ];

    public static function getSettings()
    {
        return self::first() ?? new self();
    }
}