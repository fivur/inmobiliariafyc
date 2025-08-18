<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientProperty;
use App\Models\Property;
use Illuminate\Http\Request;

class ClientPropertyController extends Controller
{
    public function index()
    {
        $clientProperties = ClientProperty::with('reviewer')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.client-properties.index', compact('clientProperties'));
    }

    public function show(ClientProperty $clientProperty)
    {
        return view('admin.client-properties.show', compact('clientProperty'));
    }

    public function approve(ClientProperty $clientProperty)
    {
        // Crear propiedad oficial desde la consignada
        $property = new Property([
            'title' => $clientProperty->title,
            'description' => $clientProperty->description,
            'location' => $clientProperty->location,
            'type' => $clientProperty->type,
            'price' => $clientProperty->price,
            'area' => $clientProperty->area,
            'bedrooms' => $clientProperty->bedrooms,
            'bathrooms' => $clientProperty->bathrooms,
            'status' => 1,
            'user_id' => auth()->id()
        ]);
        
        // Agregar datos específicos si existen
        if ($clientProperty->specific_data) {
            foreach ($clientProperty->specific_data as $key => $value) {
                if (in_array($key, $property->getFillable())) {
                    $property->$key = $value;
                }
            }
        }
        
        // Manejar imágenes
        if ($clientProperty->images) {
            $property->image = $clientProperty->images[0] ?? null;
        }
        
        $property->save();
        
        // Actualizar estado de la propiedad consignada
        $clientProperty->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id()
        ]);
        
        return redirect()->route('admin.client-properties.index')
            ->with('success', 'Propiedad aprobada y publicada exitosamente');
    }

    public function reject(Request $request, ClientProperty $clientProperty)
    {
        $request->validate([
            'admin_notes' => 'required|string'
        ]);
        
        $clientProperty->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id()
        ]);
        
        return redirect()->route('admin.client-properties.index')
            ->with('success', 'Propiedad rechazada');
    }

    public function destroy(ClientProperty $clientProperty)
    {
        $clientProperty->delete();
        
        return redirect()->route('admin.client-properties.index')
            ->with('success', 'Propiedad eliminada');
    }
}