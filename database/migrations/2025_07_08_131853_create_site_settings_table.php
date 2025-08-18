<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text');
            $table->string('group')->default('general');
            $table->timestamps();
        });
        
        // Insertar configuraciones por defecto
        DB::table('site_settings')->insert([
            [
                'key' => 'calculator_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'calculator',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'calculator_title',
                'value' => 'Calculadora de Gastos Notariales Quindío',
                'type' => 'text',
                'group' => 'calculator',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'calculator_description',
                'value' => 'Calcula los costos notariales para compra y venta de propiedades en Armenia, Calarcá, Montenegro y todo el Quindío. Normativa vigente 2024.',
                'type' => 'textarea',
                'group' => 'calculator',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'uvt_value',
                'value' => '47931',
                'type' => 'number',
                'group' => 'calculator',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'watermark_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'watermark',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'watermark_image',
                'value' => '',
                'type' => 'file',
                'group' => 'watermark',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'watermark_opacity',
                'value' => '50',
                'type' => 'number',
                'group' => 'watermark',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'watermark_position',
                'value' => 'bottom-right',
                'type' => 'select',
                'group' => 'watermark',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'banner_home',
                'value' => 'images/banner 1.jpg',
                'type' => 'file',
                'group' => 'banners',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'banner_properties',
                'value' => 'images/propiedades en venta.jpg',
                'type' => 'file',
                'group' => 'banners',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'banner_publish',
                'value' => 'images/banner_2.jpg',
                'type' => 'file',
                'group' => 'banners',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'banner_contact',
                'value' => 'images/Contacto.jpg',
                'type' => 'file',
                'group' => 'banners',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};