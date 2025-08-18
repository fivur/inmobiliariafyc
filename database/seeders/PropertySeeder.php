<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        // Crear un usuario admin si no existe
        $user = User::firstOrCreate(
            ['email' => 'admin@inmobiliariafyc.com'],
            [
                'name' => 'Administrador FYC',
                'password' => bcrypt('password'),
                'phone' => '+57 315 602 1949'
            ]
        );

        $properties = [
            [
                'title' => 'Casa Moderna en Zona Residencial',
                'description' => 'Hermosa casa de dos pisos con acabados de primera calidad, ubicada en exclusivo sector residencial. Cuenta con amplios espacios, jardín privado y excelente iluminación natural.',
                'price' => 450000000,
                'location' => 'Zona Norte, Bogotá',
                'type' => 'casa',
                'area' => 180,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'kitchens' => 1,
                'living_rooms' => 2,
                'dining_rooms' => 1,
                'toilets' => 1,
                'balconies' => 2,
                'terraces' => 1,
                'gardens' => 1,
                'swimming_pools' => 0,
                'floors' => 2,
                'construction_year' => 2020,
                'garage' => 2,
                'floor' => null,
                'status' => 1,
                'user_id' => $user->id
            ],
            [
                'title' => 'Apartamento Ejecutivo Centro',
                'description' => 'Moderno apartamento en el corazón de la ciudad, ideal para ejecutivos. Excelente conectividad y cerca de centros comerciales y transporte público.',
                'price' => 280000000,
                'location' => 'Centro, Bogotá',
                'type' => 'apartamento',
                'area' => 85,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'kitchens' => 1,
                'living_rooms' => 1,
                'dining_rooms' => 1,
                'toilets' => 0,
                'balconies' => 1,
                'terraces' => 0,
                'gardens' => 0,
                'swimming_pools' => 1,
                'floors' => 1,
                'construction_year' => 2019,
                'garage' => 1,
                'floor' => 8,
                'status' => 1,
                'user_id' => $user->id
            ],
            [
                'title' => 'Casa Campestre con Piscina',
                'description' => 'Espectacular casa campestre con amplios jardines, piscina y zona BBQ. Perfecta para descanso familiar y entretenimiento. Ubicada en conjunto cerrado.',
                'price' => 650000000,
                'location' => 'La Calera, Cundinamarca',
                'type' => 'casa',
                'area' => 250,
                'bedrooms' => 5,
                'bathrooms' => 4,
                'kitchens' => 1,
                'living_rooms' => 2,
                'dining_rooms' => 1,
                'toilets' => 2,
                'balconies' => 3,
                'terraces' => 2,
                'gardens' => 2,
                'swimming_pools' => 1,
                'floors' => 2,
                'construction_year' => 2018,
                'garage' => 3,
                'floor' => null,
                'status' => 1,
                'user_id' => $user->id
            ],
            [
                'title' => 'Apartamento Familiar Chapinero',
                'description' => 'Cómodo apartamento familiar en una de las zonas más tradicionales de Bogotá. Cerca de colegios, universidades y centros comerciales.',
                'price' => 320000000,
                'location' => 'Chapinero, Bogotá',
                'type' => 'apartamento',
                'area' => 95,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'kitchens' => 1,
                'living_rooms' => 1,
                'dining_rooms' => 1,
                'toilets' => 1,
                'balconies' => 1,
                'terraces' => 0,
                'gardens' => 0,
                'swimming_pools' => 0,
                'floors' => 1,
                'construction_year' => 2015,
                'garage' => 1,
                'floor' => 5,
                'status' => 1,
                'user_id' => $user->id
            ],
            [
                'title' => 'Penthouse de Lujo',
                'description' => 'Exclusivo penthouse con vista panorámica de la ciudad. Acabados de lujo, terraza privada y amenidades de primer nivel en el edificio.',
                'price' => 850000000,
                'location' => 'Zona Rosa, Bogotá',
                'type' => 'apartamento',
                'area' => 150,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'kitchens' => 1,
                'living_rooms' => 2,
                'dining_rooms' => 1,
                'toilets' => 1,
                'balconies' => 2,
                'terraces' => 1,
                'gardens' => 0,
                'swimming_pools' => 1,
                'floors' => 1,
                'construction_year' => 2021,
                'garage' => 2,
                'floor' => 15,
                'status' => 1,
                'user_id' => $user->id
            ],
            [
                'title' => 'Casa Tradicional Barrio Residencial',
                'description' => 'Casa tradicional en excelente estado, ubicada en barrio residencial consolidado. Ideal para familia que busca tranquilidad y seguridad.',
                'price' => 380000000,
                'location' => 'Suba, Bogotá',
                'type' => 'casa',
                'area' => 120,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'kitchens' => 1,
                'living_rooms' => 1,
                'dining_rooms' => 1,
                'toilets' => 1,
                'balconies' => 0,
                'terraces' => 1,
                'gardens' => 1,
                'swimming_pools' => 0,
                'floors' => 2,
                'construction_year' => 2010,
                'garage' => 1,
                'floor' => null,
                'status' => 1,
                'user_id' => $user->id
            ]
        ];

        foreach ($properties as $propertyData) {
            Property::create($propertyData);
        }
    }
}