<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyConsultController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query();
        
        // Filtros
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhere('neighborhood', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('modality')) {
            $query->where('modality', $request->modality);
        }
        
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }
        
        $properties = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.property-consult.index', compact('properties'));
    }
    
    public function show(Property $property)
    {
        return view('admin.property-consult.show', compact('property'));
    }
}