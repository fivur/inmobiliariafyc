<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyInquiry;
use App\Models\Favorite;
use App\Models\PropertyAlert;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'admin') {
                return redirect('/dashboard');
            }
            return $next($request);
        });
    }
    
    public function index()
    {
        
        $stats = [
            'total_properties' => Property::count(),
            'active_properties' => Property::where('status', 1)->count(),
            'total_inquiries' => PropertyInquiry::count(),
            'pending_inquiries' => PropertyInquiry::where('status', 'pending')->count(),
            'total_favorites' => Favorite::count(),
            'active_alerts' => PropertyAlert::where('active', true)->count(),
        ];

        // Propiedades más vistas (simulado por favoritos)
        $popularProperties = Property::withCount('favorites')
            ->orderBy('favorites_count', 'desc')
            ->limit(5)
            ->get();

        // Consultas por mes (últimos 6 meses)
        $inquiriesByMonth = PropertyInquiry::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->get();

        // Propiedades por tipo
        $propertiesByType = Property::select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        // Propiedades por modalidad
        $propertiesByModality = Property::select('modality', DB::raw('COUNT(*) as count'))
            ->groupBy('modality')
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'popularProperties', 'inquiriesByMonth', 
            'propertiesByType', 'propertiesByModality'
        ));
    }
}