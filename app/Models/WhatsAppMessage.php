<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppMessage extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_messages';

    protected $fillable = [
        'key',
        'page_type',
        'button_text',
        'message_text',
        'icon',
        'order',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    public static function getMessagesByPageType($pageType)
    {
        return self::where('page_type', $pageType)
                   ->where('active', true)
                   ->orderBy('order')
                   ->get();
    }

    public static function getDefaultMessages()
    {
        return self::where('page_type', 'general')
                   ->where('active', true)
                   ->orderBy('order')
                   ->get();
    }
}