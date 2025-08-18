<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Campos multimedia
            $table->json('images')->nullable()->after('status');
            $table->string('panoramic')->nullable()->after('images');
            $table->string('video')->nullable()->after('panoramic');
            $table->json('blueprints')->nullable()->after('video');
            $table->json('private_documents')->nullable()->after('blueprints');
            
            // Campos de parqueadero
            $table->enum('parking', ['privado', 'publico', 'comunal'])->nullable()->after('private_documents');
            $table->integer('parking_spaces')->default(0)->after('parking');
            
            // Campo modalidad
            $table->enum('modality', ['venta', 'arriendo', 'arriendo y venta'])->default('venta')->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'images',
                'panoramic', 
                'video',
                'blueprints',
                'private_documents',
                'parking',
                'parking_spaces',
                'modality'
            ]);
        });
    }
};