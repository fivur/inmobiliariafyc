<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('bedrooms')->default(0)->change();
            $table->integer('bathrooms')->default(0)->change();
            $table->decimal('price', 15, 2)->default(0)->change();
            $table->integer('construction_year')->nullable()->change();
            $table->integer('renovation_year')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('bedrooms')->nullable()->change();
            $table->integer('bathrooms')->nullable()->change();
            $table->decimal('price', 15, 2)->nullable()->change();
            $table->integer('construction_year')->nullable()->change();
            $table->integer('renovation_year')->nullable()->change();
        });
    }
};