<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\PublicPropertyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|---------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Aquí es donde puedes registrar las rutas web para tu aplicación.
| Estas rutas se cargan por el RouteServiceProvider y todas ellas
| serán asignadas al grupo de middleware "web".
*/

// API pública para WhatsApp
Route::get('/api/whatsapp-messages', [App\Http\Controllers\Admin\WhatsAppMessageController::class, 'getMessages'])->name('api.whatsapp-messages');

// Rutas públicas
Route::get('/', [PublicPropertyController::class, 'index'])->name('home');
Route::get('/nosotros', [PublicPropertyController::class, 'about'])->name('about');
Route::get('/servicios', [PublicPropertyController::class, 'services'])->name('services');
Route::get('/cobranza', [PublicPropertyController::class, 'cobranza'])->name('cobranza');
Route::get('/contacto', [PublicPropertyController::class, 'contact'])->name('contact');
Route::post('/contacto', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');
Route::get('/terminos', [PublicPropertyController::class, 'terms'])->name('terms');
Route::get('/privacidad', [PublicPropertyController::class, 'privacy'])->name('privacy');
Route::get('/propiedades', [PublicPropertyController::class, 'index'])->name('properties.index');
Route::get('/propiedades-venta', [PublicPropertyController::class, 'sale'])->name('properties.sale');
Route::get('/propiedades-arriendo', [PublicPropertyController::class, 'rent'])->name('properties.rent');
Route::get('/propiedades/{property}', [PublicPropertyController::class, 'show'])->name('properties.show');
Route::post('/property-inquiry', [PublicPropertyController::class, 'sendInquiry'])->name('property.inquiry');

// Rutas para favoritos y alertas
Route::post('/favorites', [App\Http\Controllers\FavoriteController::class, 'store'])->name('favorites.store');
Route::delete('/favorites', [App\Http\Controllers\FavoriteController::class, 'destroy'])->name('favorites.destroy');
Route::post('/property-alerts', [App\Http\Controllers\FavoriteController::class, 'createAlert'])->name('alerts.create');
Route::post('/compare', [App\Http\Controllers\ComparisonController::class, 'compare'])->name('properties.compare');

// Rutas para páginas de ciudades (SEO)
Route::get('/ciudad/armenia', [App\Http\Controllers\CityController::class, 'show'])->defaults('city', 'armenia')->name('city.armenia');
Route::get('/ciudad/calarca', [App\Http\Controllers\CityController::class, 'show'])->defaults('city', 'calarca')->name('city.calarca');
Route::get('/ciudad/montenegro', [App\Http\Controllers\CityController::class, 'show'])->defaults('city', 'montenegro')->name('city.montenegro');
Route::get('/ciudad/{city}', [App\Http\Controllers\CityController::class, 'show'])->name('city.show')->where('city', 'armenia|calarca|montenegro|circasia|filandia|genova|la-tebaida|pijao|quimbaya|salento|buenavista|cordoba');

// Rutas para consignación de propiedades por clientes
Route::get('/publicar-propiedad', [App\Http\Controllers\ClientPropertyController::class, 'create'])->name('client-property.create');
Route::post('/publicar-propiedad', [App\Http\Controllers\ClientPropertyController::class, 'store'])->name('client-property.store');

// Grupo de rutas para el panel de administración, accesible solo para administradores autenticados y verificados
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard específico para administradores (solo admin)
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Rutas de propiedades para el panel de administración (solo admin)
    Route::get('properties', [PropertyController::class, 'index'])
        ->name('admin.properties.index');
    Route::get('properties/{property}', [PropertyController::class, 'show'])
        ->name('admin.properties.show');
    Route::get('properties/{property}/edit', [PropertyController::class, 'edit'])
        ->name('admin.properties.edit');
    Route::put('properties/{property}', [PropertyController::class, 'update'])
        ->name('admin.properties.update');
    Route::delete('properties/{property}', [PropertyController::class, 'destroy'])
        ->name('admin.properties.destroy');
    
    // Ruta para generar ficha técnica PDF
    Route::get('properties/{id}/technical-sheet', [PropertyController::class, 'generateTechnicalSheet'])
        ->name('admin.properties.technical-sheet');
    
    // Ruta para estadísticas y SEO
    Route::get('analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])
        ->name('admin.analytics');
    
    // Rutas para sistema de citas
    Route::resource('appointments', App\Http\Controllers\Admin\AppointmentController::class, [
        'as' => 'admin'
    ]);
    
    // Rutas para propiedades de clientes
    Route::get('client-properties', [App\Http\Controllers\Admin\ClientPropertyController::class, 'index'])
        ->name('admin.client-properties.index');
    Route::get('client-properties/{clientProperty}', [App\Http\Controllers\Admin\ClientPropertyController::class, 'show'])
        ->name('admin.client-properties.show');
    Route::post('client-properties/{clientProperty}/approve', [App\Http\Controllers\Admin\ClientPropertyController::class, 'approve'])
        ->name('admin.client-properties.approve');
    Route::post('client-properties/{clientProperty}/reject', [App\Http\Controllers\Admin\ClientPropertyController::class, 'reject'])
        ->name('admin.client-properties.reject');
    Route::delete('client-properties/{clientProperty}', [App\Http\Controllers\Admin\ClientPropertyController::class, 'destroy'])
        ->name('admin.client-properties.destroy');
    
    // Rutas para redes sociales
    Route::get('social-media', [App\Http\Controllers\Admin\SocialMediaController::class, 'index'])
        ->name('admin.social-media.index');
    Route::put('social-media', [App\Http\Controllers\Admin\SocialMediaController::class, 'update'])
        ->name('admin.social-media.update');
    
    // Rutas para mensajes WhatsApp
    Route::resource('whatsapp-messages', App\Http\Controllers\Admin\WhatsAppMessageController::class, [
        'as' => 'admin'
    ]);
    Route::post('whatsapp-messages/{whatsappMessage}/toggle', [App\Http\Controllers\Admin\WhatsAppMessageController::class, 'toggleActive'])
        ->name('admin.whatsapp-messages.toggle');
    
    // Rutas para consultas de propiedades
    Route::get('inquiries', [App\Http\Controllers\Admin\PropertyInquiryController::class, 'index'])
        ->name('admin.inquiries.index');
    Route::get('inquiries/{inquiry}', [App\Http\Controllers\Admin\PropertyInquiryController::class, 'show'])
        ->name('admin.inquiries.show');
    Route::post('inquiries/{inquiry}/replied', [App\Http\Controllers\Admin\PropertyInquiryController::class, 'markAsReplied'])
        ->name('admin.inquiries.replied');
    Route::delete('inquiries/{inquiry}', [App\Http\Controllers\Admin\PropertyInquiryController::class, 'destroy'])
        ->name('admin.inquiries.destroy');
    
    // Rutas para perfil de administrador
    Route::get('profile', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])
        ->name('admin.profile.edit');
    Route::put('profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])
        ->name('admin.profile.update');
    
    // Rutas para favoritos y alertas
    Route::get('favorites', [App\Http\Controllers\Admin\FavoriteController::class, 'favorites'])
        ->name('admin.favorites.index');
    Route::get('alerts', [App\Http\Controllers\Admin\FavoriteController::class, 'alerts'])
        ->name('admin.alerts.index');
    Route::post('alerts/{alert}/toggle', [App\Http\Controllers\Admin\FavoriteController::class, 'toggleAlert'])
        ->name('admin.alerts.toggle');
    
    // Rutas para documentos administrativos
    Route::get('documents', [App\Http\Controllers\Admin\AdminDocumentController::class, 'index'])
        ->name('admin.documents.index');
    Route::get('documents/create', [App\Http\Controllers\Admin\AdminDocumentController::class, 'create'])
        ->name('admin.documents.create');
    Route::post('documents', [App\Http\Controllers\Admin\AdminDocumentController::class, 'store'])
        ->name('admin.documents.store');
    Route::delete('documents/{document}', [App\Http\Controllers\Admin\AdminDocumentController::class, 'destroy'])
        ->name('admin.documents.destroy');
    Route::post('documents/send-email', [App\Http\Controllers\Admin\AdminDocumentController::class, 'sendEmail'])
        ->name('admin.documents.send-email');
    
    // Configuraciones del sitio
    Route::get('settings/calculator', [App\Http\Controllers\Admin\SettingsController::class, 'calculator'])
        ->name('admin.settings.calculator');
    Route::put('settings/calculator', [App\Http\Controllers\Admin\SettingsController::class, 'updateCalculator'])
        ->name('admin.settings.calculator.update');
    Route::get('settings/watermark', [App\Http\Controllers\Admin\SettingsController::class, 'watermark'])
        ->name('admin.settings.watermark');
    Route::put('settings/watermark', [App\Http\Controllers\Admin\SettingsController::class, 'updateWatermark'])
        ->name('admin.settings.watermark.update');
    Route::get('settings/banners', [App\Http\Controllers\Admin\SettingsController::class, 'banners'])
        ->name('admin.settings.banners');
    Route::put('settings/banners', [App\Http\Controllers\Admin\SettingsController::class, 'updateBanners'])
        ->name('admin.settings.banners.update');
    
    // Consulta de propiedades
    Route::get('property-consult', [App\Http\Controllers\Admin\PropertyConsultController::class, 'index'])
        ->name('admin.property-consult.index');
    Route::get('property-consult/{property}', [App\Http\Controllers\Admin\PropertyConsultController::class, 'show'])
        ->name('admin.property-consult.show');
    
    // Gestión de usuarios asesores
    Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index'])
        ->name('admin.users.index');
    Route::get('users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])
        ->name('admin.users.create');
    Route::post('users', [App\Http\Controllers\Admin\UserController::class, 'store'])
        ->name('admin.users.store');
    Route::delete('users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])
        ->name('admin.users.destroy');
    
    // Empresas aliadas
    Route::get('partners', [App\Http\Controllers\Admin\PartnerCompanyController::class, 'index'])
        ->name('admin.partners.index');
    Route::get('partners/create', [App\Http\Controllers\Admin\PartnerCompanyController::class, 'create'])
        ->name('admin.partners.create');
    Route::post('partners', [App\Http\Controllers\Admin\PartnerCompanyController::class, 'store'])
        ->name('admin.partners.store');
    Route::delete('partners/{partner}', [App\Http\Controllers\Admin\PartnerCompanyController::class, 'destroy'])
        ->name('admin.partners.destroy');
    
    // Rutas accesibles para asesores y administradores
    Route::get('properties/create', [PropertyController::class, 'create'])
        ->name('admin.properties.create');
    Route::post('properties', [PropertyController::class, 'store'])
        ->name('admin.properties.store');
});

// Rutas específicas para asesores
Route::prefix('asesor')->middleware(['auth'])->group(function () {
    Route::get('properties/create', [PropertyController::class, 'createAsesor'])
        ->name('asesor.properties.create');
    Route::post('properties', [PropertyController::class, 'store'])
        ->name('asesor.properties.store');
});

// Rutas de perfil, accesibles solo para usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación manejadas por auth.php
// Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [LoginController::class, 'login']);
// Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Ruta para el Dashboard de usuario, accesible solo para usuarios autenticados
Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Cargar rutas adicionales de autenticación, si están definidas en auth.php
require __DIR__.'/auth.php';
