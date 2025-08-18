<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function calculator()
    {
        $settings = SiteSetting::where('group', 'calculator')->get()->keyBy('key');
        return view('admin.settings.calculator', compact('settings'));
    }

    public function updateCalculator(Request $request)
    {
        $request->validate([
            'calculator_enabled' => 'boolean',
            'calculator_title' => 'required|string|max:255',
            'calculator_description' => 'required|string',
            'uvt_value' => 'required|numeric|min:1'
        ]);

        SiteSetting::set('calculator_enabled', $request->has('calculator_enabled') ? '1' : '0', 'boolean', 'calculator');
        SiteSetting::set('calculator_title', $request->calculator_title, 'text', 'calculator');
        SiteSetting::set('calculator_description', $request->calculator_description, 'textarea', 'calculator');
        SiteSetting::set('uvt_value', $request->uvt_value, 'number', 'calculator');

        return redirect()->back()->with('success', 'Configuración de calculadora actualizada exitosamente.');
    }
    
    public function watermark()
    {
        $settings = SiteSetting::where('group', 'watermark')->get()->keyBy('key');
        return view('admin.settings.watermark', compact('settings'));
    }

    public function updateWatermark(Request $request)
    {
        $request->validate([
            'watermark_enabled' => 'boolean',
            'watermark_image' => 'nullable|image|mimes:png|max:1024',
            'watermark_opacity' => 'required|numeric|min:10|max:100',
            'watermark_position' => 'required|in:top-left,top-right,bottom-left,bottom-right,center'
        ]);

        SiteSetting::set('watermark_enabled', $request->has('watermark_enabled') ? '1' : '0', 'boolean', 'watermark');
        SiteSetting::set('watermark_opacity', $request->watermark_opacity, 'number', 'watermark');
        SiteSetting::set('watermark_position', $request->watermark_position, 'select', 'watermark');
        
        if ($request->hasFile('watermark_image')) {
            // Eliminar imagen anterior
            $oldImage = SiteSetting::get('watermark_image');
            if ($oldImage && \Storage::disk('public')->exists($oldImage)) {
                \Storage::disk('public')->delete($oldImage);
            }
            
            $path = $request->file('watermark_image')->store('watermarks', 'public');
            SiteSetting::set('watermark_image', $path, 'file', 'watermark');
        }
        
        if ($request->has('remove_watermark')) {
            $oldImage = SiteSetting::get('watermark_image');
            if ($oldImage && \Storage::disk('public')->exists($oldImage)) {
                \Storage::disk('public')->delete($oldImage);
            }
            SiteSetting::set('watermark_image', '', 'file', 'watermark');
        }

        return redirect()->back()->with('success', 'Configuración de marca de agua actualizada exitosamente.');
    }
    
    public function banners()
    {
        $settings = SiteSetting::where('group', 'banners')->get()->keyBy('key');
        return view('admin.settings.banners', compact('settings'));
    }

    public function updateBanners(Request $request)
    {
        $request->validate([
            'banner_home' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner_properties' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner_publish' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner_contact' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $banners = ['banner_home', 'banner_properties', 'banner_publish', 'banner_contact'];
        
        foreach ($banners as $banner) {
            if ($request->hasFile($banner)) {
                $oldImage = SiteSetting::get($banner);
                if ($oldImage && str_starts_with($oldImage, 'banners/') && \Storage::disk('public')->exists($oldImage)) {
                    \Storage::disk('public')->delete($oldImage);
                }
                
                $path = $request->file($banner)->store('banners', 'public');
                SiteSetting::set($banner, 'storage/' . $path, 'file', 'banners');
            }
        }

        return redirect()->back()->with('success', 'Banners actualizados exitosamente.');
    }
}