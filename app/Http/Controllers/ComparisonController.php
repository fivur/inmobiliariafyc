<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class ComparisonController extends Controller
{
    public function compare(Request $request)
    {
        $propertyIds = $request->input('properties', []);
        
        if (count($propertyIds) < 2 || count($propertyIds) > 3) {
            return redirect()->back()->with('error', 'Selecciona entre 2 y 3 propiedades para comparar');
        }
        
        $properties = Property::whereIn('id', $propertyIds)->get();
        
        if ($properties->count() !== count($propertyIds)) {
            return redirect()->back()->with('error', 'Algunas propiedades no fueron encontradas');
        }
        
        return view('public.comparison', compact('properties'));
    }
}