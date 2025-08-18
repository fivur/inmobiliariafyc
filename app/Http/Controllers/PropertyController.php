<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    // Muestra la lista de propiedades
    public function index()
    {
        $properties = Property::all();
        return view('admin.properties.index', compact('properties'));
    }

    // Muestra el formulario para crear una nueva propiedad
    public function create()
    {
        return view('admin.properties.create');
    }

    // Almacena una nueva propiedad en la base de datos
    public function store(Request $request)
    {
        // Agregar validaciones necesarias para los campos
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string',
            'type' => 'required|string',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'garage' => 'nullable|integer',
            'area' => 'required|numeric', // Validación para el campo 'area'
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validación para imagen
        ]);

        // Manejo de archivo de imagen
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('properties', 'public');
        } else {
            $imagePath = null;
        }

        // Almacenar la nueva propiedad
        Property::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'type' => $request->type,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'garage' => $request->garage,
            'area' => $request->area,
            'image' => $imagePath, // Guardar la ruta de la imagen
        ]);

        return redirect()->route('admin.properties.index')->with('success', 'Propiedad creada correctamente.');
    }

    // Muestra los detalles de una propiedad específica
    public function show(Property $property)
    {
        return view('admin.properties.show', compact('property'));
    }

    // Muestra el formulario para editar una propiedad específica
    public function edit($id)
    {
        $property = Property::findOrFail($id);
        return view('admin.properties.edit', compact('property'));
    }

    // Actualiza una propiedad específica en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string',
            'type' => 'required|string',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'garage' => 'nullable|integer',
            'area' => 'required|numeric', // Validación para el campo 'area'
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validación para imagen
        ]);

        $property = Property::findOrFail($id);

        // Manejo de imagen actualizada
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('properties', 'public');
            // Eliminar la imagen anterior si existe
            if ($property->image && file_exists(storage_path('app/public/' . $property->image))) {
                unlink(storage_path('app/public/' . $property->image));
            }
        } else {
            $imagePath = $property->image; // Mantener la imagen anterior si no se sube una nueva
        }

        // Actualizar la propiedad
        $property->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'location' => $request->location,
            'type' => $request->type,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'garage' => $request->garage,
            'area' => $request->area,
            'image' => $imagePath, // Actualizar la ruta de la imagen
        ]);

        return redirect()->route('admin.properties.index')->with('success', 'Propiedad actualizada correctamente.');
    }

    // Elimina una propiedad específica de la base de datos
    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        // Eliminar imagen antes de eliminar la propiedad
        if ($property->image && file_exists(storage_path('app/public/' . $property->image))) {
            unlink(storage_path('app/public/' . $property->image));
        }
        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Propiedad eliminada correctamente.');
    }
}
