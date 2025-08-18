<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Estadísticas básicas
        $stats = [
            'total_properties' => Property::count(),
            'active_properties' => Property::where('status', 1)->count(),
            'properties_for_sale' => Property::where('type', 'venta')->count(),
            'properties_for_rent' => Property::where('type', 'arriendo')->count(),
        ];

        // Simulación de datos de analíticas (en producción conectarías con Google Analytics API)
        $analytics = [
            'monthly_visits' => rand(1500, 3000),
            'daily_visits' => rand(50, 150),
            'bounce_rate' => rand(35, 65),
            'avg_session_duration' => rand(120, 300),
            'top_pages' => [
                ['page' => '/', 'visits' => rand(500, 1000)],
                ['page' => '/propiedades', 'visits' => rand(300, 800)],
                ['page' => '/contacto', 'visits' => rand(100, 300)],
            ],
            'top_keywords' => [
                ['keyword' => 'propiedades Armenia', 'position' => rand(1, 10)],
                ['keyword' => 'casas Quindío', 'position' => rand(1, 15)],
                ['keyword' => 'apartamentos Calarcá', 'position' => rand(1, 20)],
                ['keyword' => 'fincas Montenegro', 'position' => rand(1, 25)],
            ]
        ];

        // Recomendaciones SEO
        $seo_recommendations = [
            [
                'type' => 'success',
                'title' => 'Sitemap configurado',
                'description' => 'El sitemap.xml está correctamente configurado y actualizado.'
            ],
            [
                'type' => 'warning',
                'title' => 'Velocidad de carga',
                'description' => 'Considera optimizar las imágenes para mejorar la velocidad de carga.',
                'action' => 'Comprimir imágenes de propiedades'
            ],
            [
                'type' => 'info',
                'title' => 'Contenido local',
                'description' => 'Agrega más contenido específico sobre cada ciudad del Quindío.',
                'action' => 'Crear páginas por ciudad'
            ],
            [
                'type' => 'danger',
                'title' => 'Google Analytics',
                'description' => 'Configura Google Analytics para obtener datos reales de visitantes.',
                'action' => 'Instalar código de seguimiento'
            ]
        ];

        return view('admin.analytics.index', compact('stats', 'analytics', 'seo_recommendations'));
    }
}