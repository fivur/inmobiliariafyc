<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Identificador único del mensaje
            $table->string('page_type'); // home, sale, rent, property, publish, general
            $table->string('button_text'); // Texto del botón
            $table->text('message_text'); // Mensaje que se envía por WhatsApp
            $table->string('icon')->nullable(); // Emoji o icono
            $table->integer('order')->default(0); // Orden de aparición
            $table->boolean('active')->default(true); // Activo/Inactivo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};