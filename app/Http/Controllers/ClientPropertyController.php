<?php

namespace App\Http\Controllers;

use App\Models\ClientProperty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientPropertyController extends Controller
{
    public function create()
    {
        return view('public.client-property.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            // Datos del propietario
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:20',
            'owner_email' => 'required|email|max:255',
            'owner_id_number' => 'required|string|max:20',
            'owner_address' => 'required|string',
            
            // Datos de la propiedad
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'type' => 'required|string',
            'modality' => 'required|in:venta,arriendo',
            'price' => 'required|string',
            'area' => 'nullable|numeric',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            
            'images.*' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('images');
        // Limpiar formato de precio
        if (isset($data['price'])) {
            $data['price'] = str_replace('.', '', $data['price']);
        }
        
        $clientProperty = new ClientProperty($data);
        
        // Procesar imágenes
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('client-properties', 'public');
                $this->applyWatermark($path);
                $images[] = $path;
            }
        }
        $clientProperty->images = $images;
        
        // Procesar datos específicos según el tipo
        $specificData = [];
        foreach ($request->all() as $key => $value) {
            if (!in_array($key, ['_token', 'owner_name', 'owner_phone', 'owner_email', 'owner_id_number', 'owner_address', 'title', 'description', 'location', 'type', 'modality', 'price', 'area', 'bedrooms', 'bathrooms', 'images'])) {
                $specificData[$key] = $value;
            }
        }
        $clientProperty->specific_data = $specificData;
        
        $clientProperty->save();

        return redirect()->route('client-property.create')->with('success', '¡Propiedad enviada exitosamente! Su propiedad ha sido recibida y será revisada por nuestro equipo. Le contactaremos en las próximas 24 horas para confirmar la publicación. Gracias por confiar en nosotros.');
    }
    
    private function applyWatermark($imagePath)
    {
        if (!\App\Models\SiteSetting::getBool('watermark_enabled', false)) {
            return;
        }
        
        $watermarkPath = \App\Models\SiteSetting::get('watermark_image');
        if (!$watermarkPath || !\Storage::disk('public')->exists($watermarkPath)) {
            return;
        }
        
        try {
            $image = \Intervention\Image\ImageManager::gd()->read(\Storage::disk('public')->path($imagePath));
            $watermark = \Intervention\Image\ImageManager::gd()->read(\Storage::disk('public')->path($watermarkPath));
            
            $opacity = (int) \App\Models\SiteSetting::get('watermark_opacity', 50);
            $position = \App\Models\SiteSetting::get('watermark_position', 'bottom-right');
            
            $maxWidth = $image->width() * 0.3;
            $maxHeight = $image->height() * 0.3;
            
            if ($watermark->width() > $maxWidth || $watermark->height() > $maxHeight) {
                $watermark->scaleDown($maxWidth, $maxHeight);
            }
            
            $watermark = $watermark->reduceColors(255)->brightness($opacity - 100);
            
            $x = 0; $y = 0;
            switch ($position) {
                case 'top-left':
                    $x = 20; $y = 20;
                    break;
                case 'top-right':
                    $x = $image->width() - $watermark->width() - 20;
                    $y = 20;
                    break;
                case 'center':
                    $x = ($image->width() - $watermark->width()) / 2;
                    $y = ($image->height() - $watermark->height()) / 2;
                    break;
                case 'bottom-left':
                    $x = 20;
                    $y = $image->height() - $watermark->height() - 20;
                    break;
                case 'bottom-right':
                default:
                    $x = $image->width() - $watermark->width() - 20;
                    $y = $image->height() - $watermark->height() - 20;
                    break;
            }
            
            $image->place($watermark, 'top-left', $x, $y);
            $image->save(\Storage::disk('public')->path($imagePath));
            
        } catch (\Exception $e) {
            \Log::error('Error aplicando marca de agua: ' . $e->getMessage());
        }
    }
}