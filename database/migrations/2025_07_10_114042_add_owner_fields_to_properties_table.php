<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('owner_name')->nullable()->after('images');
            $table->string('owner_id_number')->nullable()->after('owner_name');
            $table->text('owner_address')->nullable()->after('owner_id_number');
            $table->string('owner_phone')->nullable()->after('owner_address');
            $table->string('owner_email')->nullable()->after('owner_phone');
            $table->text('owner_notes')->nullable()->after('owner_email');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'owner_name',
                'owner_id_number', 
                'owner_address',
                'owner_phone',
                'owner_email',
                'owner_notes'
            ]);
        });
    }
};