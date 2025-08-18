<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Campos de descripción
            $table->string('topography')->nullable();
            $table->text('access_roads')->nullable();
            $table->string('zone')->nullable();
            $table->text('services')->nullable();
            $table->string('enclosed_in')->nullable();
            $table->string('climate')->nullable();
            $table->boolean('has_well')->default(false);
            $table->boolean('in_perimeter')->default(false);
            
            // Campos otros
            $table->text('licenses')->nullable();
            $table->decimal('taxes', 15, 2)->nullable();
            $table->decimal('total_area', 10, 2)->nullable();
            $table->integer('stratum')->nullable();
            $table->string('affectation')->nullable();
            $table->string('accepts_fund')->nullable();
            $table->text('suitable_crops')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'topography', 'access_roads', 'zone', 'services', 'enclosed_in', 
                'climate', 'has_well', 'in_perimeter', 'licenses', 'taxes', 
                'total_area', 'stratum', 'affectation', 'accepts_fund', 'suitable_crops'
            ]);
        });
    }
};