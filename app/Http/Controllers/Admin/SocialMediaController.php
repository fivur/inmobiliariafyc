<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialMediaSetting;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function index()
    {
        $settings = SocialMediaSetting::getSettings();
        return view('admin.social-media.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'whatsapp_number' => 'nullable|string|max:20',
            'show_on_properties' => 'boolean',
            'auto_share_properties' => 'boolean'
        ]);

        $settings = SocialMediaSetting::first();
        
        if (!$settings) {
            $settings = new SocialMediaSetting();
        }

        $settings->fill($request->all());
        $settings->show_on_properties = $request->has('show_on_properties');
        $settings->auto_share_properties = $request->has('auto_share_properties');
        $settings->save();

        return redirect()->back()->with('success', 'Configuración de redes sociales actualizada exitosamente');
    }
}