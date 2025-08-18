<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class CityController extends Controller
{
    private $cities = [
        'armenia' => [
            'name' => 'Armenia',
            'description' => 'Capital del Quindío, centro económico y cultural del Eje Cafetero',
            'population' => '300,000',
            'neighborhoods' => ['Centro', 'Modelo', 'La Castellana', 'Bosques de Pinares', 'Villa del Prado']
        ],
        'calarca' => [
            'name' => 'Calarcá', 
            'description' => 'Puerta de oro del Quindío, famosa por su arquitectura colonial',
            'population' => '80,000',
            'neighborhoods' => ['Centro', 'La Estación', 'Villa Nohemí', 'Los Naranjos']
        ],
        'montenegro' => [
            'name' => 'Montenegro',
            'description' => 'Ciudad jardín del Quindío, conocida por su clima y tranquilidad',
            'population' => '45,000', 
            'neighborhoods' => ['Centro', 'La Pradera', 'Villa Marcela', 'Los Fundadores']
        ]
    ];

    public function show($city)
    {
        if (!isset($this->cities[$city])) {
            abort(404);
        }

        $cityData = $this->cities[$city];
        $properties = Property::where('status', 1)
            ->where('location', 'like', '%' . $cityData['name'] . '%')
            ->latest()
            ->paginate(12);

        $stats = [
            'total' => $properties->total(),
            'venta' => Property::where('status', 1)
                ->where('location', 'like', '%' . $cityData['name'] . '%')
                ->where('modality', 'like', '%venta%')
                ->count(),
            'arriendo' => Property::where('status', 1)
                ->where('location', 'like', '%' . $cityData['name'] . '%')
                ->where('modality', 'like', '%arriendo%')
                ->count()
        ];

        return view('public.cities.show', compact('city', 'cityData', 'properties', 'stats'));
    }
}