<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\PropertyAlert;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'property_id' => 'required|exists:properties,id'
        ]);

        $favorite = Favorite::firstOrCreate(
            ['email' => $request->email, 'property_id' => $request->property_id],
            $request->only(['name', 'phone'])
        );

        return response()->json([
            'success' => true,
            'message' => $favorite->wasRecentlyCreated ? 'Propiedad agregada a favoritos' : 'Ya está en favoritos',
            'is_favorite' => true
        ]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'property_id' => 'required|exists:properties,id'
        ]);

        Favorite::where('email', $request->email)
               ->where('property_id', $request->property_id)
               ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Propiedad removida de favoritos',
            'is_favorite' => false
        ]);
    }

    public function createAlert(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string',
            'type' => 'nullable|string',
            'modality' => 'nullable|string',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'min_bedrooms' => 'nullable|integer|min:1',
            'min_area' => 'nullable|numeric|min:0'
        ]);

        PropertyAlert::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Alerta creada exitosamente. Te notificaremos cuando aparezcan propiedades que coincidan.'
        ]);
    }
}