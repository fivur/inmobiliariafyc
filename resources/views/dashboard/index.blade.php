{{--
/**
 * Vista Dashboard Principal - Panel Administrativo FyC Venta Directa
 * 
 * Dashboard principal del sistema administrativo que proporciona una vista
 * general del estado del sistema y accesos rápidos a las funciones principales.
 * 
 * @package Resources\Views\Dashboard
 * @author Faiver Clavijo <faiver@example.com>
 * @version 1.0.0
 * @since 2024-01-01
 * 
 * Funcionalidades:
 * - Tarjetas de acceso rápido a secciones principales
 * - Enlaces directos a funciones más utilizadas
 * - Diseño responsivo con Bootstrap 5.3
 * - Gradiente verde corporativo
 * 
 * Secciones incluidas:
 * - Gestión de Propiedades
 * - Agenda de Citas
 * - Estadísticas y SEO
 * - Enlace al sitio web público
 * - Accesos rápidos (Nueva propiedad, Nueva cita, Contacto)
 * 
 * Layout: layouts.admin
 * Ruta: /admin/dashboard
 * Controlador: AdminController@index
 */
--}}
@extends('layouts.admin')

@section('title', 'Dashboard Principal')

@section('content')
{{-- Sección de bienvenida con gradiente corporativo --}}
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body bg-gradient" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                <div class="text-white text-center py-3">
                    <h1 class="display-6 fw-bold mb-2">
                        <i class="fas fa-user-shield me-3"></i>Bienvenido al Panel Administrativo
                    </h1>
                    <p class="lead mb-0">Gestiona propiedades, citas y estadísticas desde un solo lugar</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Configuraciones del Sitio --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-primary shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Configuraciones del Sitio</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="/admin/settings/calculator" class="btn btn-warning btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center text-decoration-none" style="min-height: 120px;">
                            <i class="fas fa-calculator fa-2x mb-2"></i>
                            <strong>Calculadora</strong>
                            <small>Configurar calculadora notarial</small>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="/admin/settings/watermark" class="btn btn-info btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center text-decoration-none" style="min-height: 120px;">
                            <i class="fas fa-image fa-2x mb-2"></i>
                            <strong>Marca de Agua</strong>
                            <small>Gestionar marcas de agua</small>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="/admin/settings/banners" class="btn btn-success btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center text-decoration-none" style="min-height: 120px;">
                            <i class="fas fa-images fa-2x mb-2"></i>
                            <strong>Banners</strong>
                            <small>Cambiar banners principales</small>
                        </a>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <a href="/admin/property-consult" class="btn btn-dark btn-lg w-100 d-flex align-items-center justify-content-center mb-3" style="min-height: 80px;">
                            <i class="fas fa-database fa-2x me-3"></i>
                            <div class="text-start">
                                <strong>Base de Datos de Propiedades</strong>
                                <small class="d-block">Consultar información completa de todas las propiedades</small>
                            </div>
                        </a>
                        
                        <a href="/admin/users" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center mb-3" style="min-height: 80px;">
                            <i class="fas fa-users fa-2x me-3"></i>
                            <div class="text-start">
                                <strong>Gestionar Asesores</strong>
                                <small class="d-block">Crear y administrar cuentas de asesores</small>
                            </div>
                        </a>
                        
                        <a href="/admin/partners" class="btn btn-info btn-lg w-100 d-flex align-items-center justify-content-center" style="min-height: 80px;">
                            <i class="fas fa-handshake fa-2x me-3"></i>
                            <div class="text-start">
                                <strong>Empresas Aliadas</strong>
                                <small class="d-block">Gestionar empresas y conjuntos aliados</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tarjetas principales de acceso rápido --}}
<div class="row">
    {{-- Gestión de Propiedades - CRUD completo de inmuebles --}}
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-home fa-3x text-success"></i>
                </div>
                <h5 class="card-title">Propiedades</h5>
                <p class="card-text text-muted">Gestiona el inventario de propiedades disponibles</p>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i>Ir a Propiedades
                </a>
            </div>
        </div>
    </div>
    
    {{-- Sistema de Citas - Agendamiento y seguimiento --}}
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-calendar-alt fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Agenda de Citas</h5>
                <p class="card-text text-muted">Programa y gestiona citas con clientes</p>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right me-1"></i>Ver Agenda
                </a>
            </div>
        </div>
    </div>
    
    {{-- Analytics y SEO - Métricas y optimización --}}
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-chart-line fa-3x text-info"></i>
                </div>
                <h5 class="card-title">Estadísticas y SEO</h5>
                <p class="card-text text-muted">Analiza el rendimiento y posicionamiento</p>
                <a href="{{ route('admin.analytics') }}" class="btn btn-info">
                    <i class="fas fa-arrow-right me-1"></i>Ver Estadísticas
                </a>
            </div>
        </div>
    </div>
    
    {{-- Acceso al Sitio Público - Vista previa del frontend --}}
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-globe fa-3x text-warning"></i>
                </div>
                <h5 class="card-title">Sitio Web</h5>
                <p class="card-text text-muted">Visita el sitio web público</p>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-warning">
                    <i class="fas fa-external-link-alt me-1"></i>Ver Sitio
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Sección de accesos rápidos para funciones frecuentes --}}
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle text-success me-2"></i>Accesos Rápidos
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- Acceso rápido para crear nueva propiedad --}}
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <i class="fas fa-plus-circle text-success fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">Nueva Propiedad</h6>
                                <a href="{{ route('admin.properties.create') }}" class="btn btn-sm btn-outline-success">Agregar</a>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Acceso rápido para agendar nueva cita --}}
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <i class="fas fa-calendar-plus text-primary fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">Nueva Cita</h6>
                                <a href="{{ route('admin.appointments.create') }}" class="btn btn-sm btn-outline-primary">Agendar</a>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Acceso rápido para contacto telefónico --}}
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <i class="fas fa-envelope text-info fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">Contacto</h6>
                                <a href="tel:+573164088777" class="btn btn-sm btn-outline-info">Llamar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
