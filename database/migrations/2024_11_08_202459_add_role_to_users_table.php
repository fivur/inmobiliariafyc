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
        // Verifica si la columna 'role' no existe
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                // Agrega la columna 'role' con un valor por defecto de 'user'
                $table->string('role')->default('user');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Elimina la columna 'role' en caso de revertir la migración
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
