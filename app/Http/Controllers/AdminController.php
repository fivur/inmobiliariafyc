<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class AdminController extends Controller
{
    public function index()
    {
        $totalProperties = Property::count();
        $activeProperties = Property::where('status', 1)->count();
        $saleProperties = Property::where('type', 'venta')->count();
        $rentProperties = Property::where('type', 'arriendo')->count();
        
        return view('admin.dashboard', compact('totalProperties', 'activeProperties', 'saleProperties', 'rentProperties'));
    }
}
