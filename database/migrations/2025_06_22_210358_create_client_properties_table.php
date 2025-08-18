<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_properties', function (Blueprint $table) {
            $table->id();
            
            // Datos del propietario
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->string('owner_email');
            $table->string('owner_id_number');
            $table->text('owner_address');
            
            // Datos básicos de la propiedad
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('type');
            $table->string('modality'); // venta o arriendo
            $table->decimal('price', 15, 2);
            $table->decimal('area', 10, 2)->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            
            // Campos específicos según tipo (JSON para flexibilidad)
            $table->json('specific_data')->nullable();
            
            // Imágenes
            $table->json('images')->nullable();
            
            // Estado de aprobación
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            
            $table->timestamps();
            
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_properties');
    }
};