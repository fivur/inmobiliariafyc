<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Campos adicionales para completar todos los tipos
            $table->integer('total_floors')->nullable(); // Para edificios y chalets
            $table->integer('floor_number')->nullable(); // Piso específico para apartamentos
            $table->boolean('elevator')->default(false); // Para edificios
            $table->boolean('security')->default(false); // Seguridad/portería
            $table->text('common_areas')->nullable(); // Áreas comunes para edificios
            $table->boolean('furnished')->default(false); // Amoblado
            $table->text('included_furniture')->nullable(); // Muebles incluidos
            $table->boolean('pets_allowed')->default(false); // Permite mascotas
            $table->text('restrictions')->nullable(); // Restricciones específicas
            $table->decimal('hoa_fee', 10, 2)->nullable(); // Cuota de administración/HOA
            $table->text('nearby_places')->nullable(); // Lugares cercanos
            $table->text('transportation')->nullable(); // Transporte público cercano
            $table->boolean('commercial_use')->default(false); // Uso comercial permitido
            $table->text('zoning')->nullable(); // Zonificación
            $table->boolean('pool')->default(false); // Piscina
            $table->boolean('gym')->default(false); // Gimnasio
            $table->boolean('social_area')->default(false); // Área social
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'total_floors', 'floor_number', 'elevator', 'security', 'common_areas',
                'furnished', 'included_furniture', 'pets_allowed', 'restrictions', 'hoa_fee',
                'nearby_places', 'transportation', 'commercial_use', 'zoning',
                'pool', 'gym', 'social_area'
            ]);
        });
    }
};