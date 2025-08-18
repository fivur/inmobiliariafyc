<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('on_road');
            $table->enum('road_type', ['via_peatonal', 'via_principal', 'via_semi_vehicular'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('road_type');
            $table->boolean('on_road')->default(false);
        });
    }
};