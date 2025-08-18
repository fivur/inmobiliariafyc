<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');              // Título de la propiedad
            $table->text('description');          // Descripción
            $table->decimal('price', 10, 2);      // Precio
            $table->string('location');           // Ubicación
            $table->string('type');               // Tipo de propiedad (apartamento, casa, etc.)
            $table->integer('area');              // Área en metros cuadrados
            $table->integer('bedrooms');          // Habitaciones
            $table->integer('bathrooms');         // Baños
            $table->integer('kitchens');          // Cocinas
            $table->integer('living_rooms');      // Salas
            $table->integer('dining_rooms');      // Comedores
            $table->integer('toilets');           // Baños de visita
            $table->integer('balconies');         // Balcón
            $table->integer('terraces');          // Terraza
            $table->integer('gardens')->nullable(); // Jardín
            $table->integer('swimming_pools')->nullable(); // Piscina
            $table->integer('floors')->nullable(); // Número de pisos
            $table->integer('construction_year')->nullable(); // Año de construcción
            $table->integer('renovation_year')->nullable(); // Año de renovación
            $table->integer('garage')->nullable(); // Espacios de garaje
            $table->integer('floor')->nullable();  // Piso
            $table->string('image')->nullable();   // Imagen principal
            $table->boolean('status')->default(1); // Estado de la propiedad (1 = activa, 0 = inactiva)
            $table->timestamps();

            // Aquí agregamos la columna user_id
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relación con el usuario
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
