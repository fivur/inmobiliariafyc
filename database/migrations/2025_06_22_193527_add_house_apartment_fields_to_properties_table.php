<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Campos específicos para casas y apartamentos (evitando duplicados)
            $table->boolean('living_dining_room')->default(false);
            $table->boolean('laundry_area')->default(false);
            $table->string('floor_type')->nullable();
            $table->boolean('water_heater')->default(false);
            $table->boolean('with_store')->default(false);
            $table->decimal('admin_fee', 10, 2)->nullable();
            $table->boolean('on_road')->default(false);
            $table->enum('corner_or_middle', ['esquinera', 'medianera'])->nullable();
            $table->decimal('lot_area', 10, 2)->nullable();
            $table->boolean('for_remodeling')->default(false);
            $table->text('property_advantages')->nullable();
            $table->text('environment_advantages')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'living_dining_room', 'laundry_area', 'floor_type',
                'water_heater', 'with_store', 'admin_fee',
                'on_road', 'corner_or_middle', 'lot_area',
                'for_remodeling', 'property_advantages', 'environment_advantages'
            ]);
        });
    }
};