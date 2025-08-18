<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('living_rooms')->default(1)->change();
            $table->integer('dining_rooms')->default(0)->change();
            $table->integer('toilets')->default(0)->change();
            $table->integer('balconies')->default(0)->change();
            $table->integer('terraces')->default(0)->change();
            $table->integer('gardens')->default(0)->change();
            $table->integer('swimming_pools')->default(0)->change();
            $table->integer('floors')->default(1)->change();
            $table->integer('garage')->default(0)->change();
            $table->integer('floor')->default(1)->change();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('living_rooms')->default(null)->change();
            $table->integer('dining_rooms')->default(null)->change();
            $table->integer('toilets')->default(null)->change();
            $table->integer('balconies')->default(null)->change();
            $table->integer('terraces')->default(null)->change();
            $table->integer('gardens')->default(null)->change();
            $table->integer('swimming_pools')->default(null)->change();
            $table->integer('floors')->default(null)->change();
            $table->integer('garage')->default(null)->change();
            $table->integer('floor')->default(null)->change();
        });
    }
};