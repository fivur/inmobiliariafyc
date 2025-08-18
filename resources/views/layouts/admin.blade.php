{{--
/**
 * Layout Administrativo - Panel de Control FyC Venta Directa
 * 
 * Este layout proporciona la estructura base para todas las páginas del panel administrativo.
 * Incluye sidebar de navegación, navbar superior y área de contenido principal.
 * 
 * @package Resources\Views\Layouts
 * @author Faiver Clavijo <faiver@example.com>
 * @version 1.0.0
 * @since 2024-01-01
 * 
 * Características:
 * - Sidebar responsivo con navegación principal
 * - Navbar superior con información del usuario
 * - Diseño Bootstrap 5.3 con estilos personalizados
 * - Gradiente verde corporativo en sidebar
 * - Iconos Font Awesome 6.0
 * - Soporte para secciones yield: title, content, scripts
 * 
 * Secciones del panel:
 * - Dashboard principal
 * - Gestión de propiedades
 * - Agenda de citas
 * - Estadísticas y SEO
 * - Propiedades de clientes
 * - Configuración de redes sociales
 * - Mensajes de WhatsApp
 * 
 * Uso:
 * @extends('layouts.admin')
 * @section('title', 'Título de la página')
 * @section('content') ... @endsection
 */
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Administrativo') - F&C Cobranzas e Inmobiliaria</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    {{-- Estilos personalizados para el panel administrativo --}}
    <style>
        /* Sidebar principal con gradiente verde corporativo */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .navbar-admin {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .logo-admin {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar de navegación principal --}}
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3">
                    {{-- Logo y título del panel --}}
                    <div class="text-center mb-4">
                        <div class="logo-admin text-white">
                            <i class="fas fa-home me-2"></i>
                            F&C Cobranzas e Inmobiliaria
                        </div>
                        <small class="text-white-50">Panel Administrativo</small>
                    </div>
                    
                    {{-- Menú de navegación principal --}}
                    <nav class="nav flex-column">
                        {{-- Dashboard principal con estadísticas generales --}}
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                        
                        {{-- Gestión CRUD de propiedades inmobiliarias --}}
                        <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}" href="{{ route('admin.properties.index') }}">
                            <i class="fas fa-home"></i>Propiedades
                        </a>
                        
                        {{-- Sistema de citas y agendamiento --}}
                        <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}">
                            <i class="fas fa-calendar-alt"></i>Agenda de Citas
                        </a>
                        
                        {{-- Estadísticas del sitio y configuración SEO --}}
                        <a class="nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">
                            <i class="fas fa-chart-line"></i>Estadísticas y SEO
                        </a>
                        
                        {{-- Propiedades enviadas por clientes para aprobación --}}
                        <a class="nav-link {{ request()->routeIs('admin.client-properties.*') ? 'active' : '' }}" href="{{ route('admin.client-properties.index') }}">
                            <i class="fas fa-user-plus"></i>Propiedades de Clientes
                        </a>
                        
                        {{-- Consultas de propiedades de clientes --}}
                        <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}" href="{{ route('admin.inquiries.index') }}">
                            <i class="fas fa-envelope"></i>Consultas de Propiedades
                        </a>
                        
                        {{-- Favoritos de usuarios --}}
                        <a class="nav-link {{ request()->routeIs('admin.favorites.*') ? 'active' : '' }}" href="{{ route('admin.favorites.index') }}">
                            <i class="fas fa-heart"></i>Favoritos de Usuarios
                        </a>
                        
                        {{-- Alertas de propiedades --}}
                        <a class="nav-link {{ request()->routeIs('admin.alerts.*') ? 'active' : '' }}" href="{{ route('admin.alerts.index') }}">
                            <i class="fas fa-bell"></i>Alertas de Propiedades
                        </a>
                        
                        {{-- Documentos administrativos --}}
                        <a class="nav-link {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}">
                            <i class="fas fa-file-alt"></i>Documentos Administrativos
                        </a>
                        
                        {{-- Configuración de redes sociales --}}
                        <a class="nav-link {{ request()->routeIs('admin.social-media.*') ? 'active' : '' }}" href="{{ route('admin.social-media.index') }}">
                            <i class="fab fa-facebook"></i>Redes Sociales
                        </a>
                        
                        {{-- Gestión de mensajes del chatbot WhatsApp --}}
                        <a class="nav-link {{ request()->routeIs('admin.whatsapp-messages.*') ? 'active' : '' }}" href="{{ route('admin.whatsapp-messages.index') }}">
                            <i class="fab fa-whatsapp"></i>Mensajes WhatsApp
                        </a>
                        
                        <hr class="text-white-50">
                        
                        <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
                            <i class="fas fa-user-cog"></i>Mi Perfil
                        </a>
                        
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="fas fa-external-link-alt"></i>Ver Sitio Web
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start" style="color: rgba(255,255,255,0.8);">
                                <i class="fas fa-sign-out-alt"></i>Cerrar Sesión
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
            
            {{-- Área de contenido principal --}}
            <div class="col-md-9 col-lg-10 px-0 main-content">
                {{-- Navbar superior con información del usuario --}}
                <nav class="navbar navbar-expand-lg navbar-admin">
                    <div class="container-fluid">
                        {{-- Título de la página actual y botón de menú móvil --}}
                        <div class="d-flex align-items-center">
                            <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h5 class="mb-0 text-muted">@yield('title', 'Panel Administrativo')</h5>
                        </div>
                        
                        {{-- Información del usuario autenticado --}}
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-3">
                                <i class="fas fa-user-circle me-1"></i>
                                {{ Auth::user()->name }}
                            </span>
                            <span class="badge bg-success">Administrador</span>
                        </div>
                    </div>
                </nav>
                
                {{-- Contenido principal de cada página --}}
                <div class="p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>