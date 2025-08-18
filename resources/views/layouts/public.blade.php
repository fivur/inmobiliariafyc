{{--
/**
 * Layout Público - Venta Directa Quindío
 * 
 * Layout base para todas las páginas públicas del sitio web inmobiliario.
 * Proporciona estructura HTML5 semántica, optimizaciones SEO avanzadas,
 * meta tags dinámicos, y diseño responsive con Bootstrap 5.3.
 * 
 * CARACTERÍSTICAS PRINCIPALES:
 * - SEO optimizado con meta tags dinámicos por página
 * - Open Graph y Twitter Cards para redes sociales
 * - Structured Data (JSON-LD) para motores de búsqueda
 * - Preload de recursos críticos para mejor performance
 * - Diseño responsive mobile-first
 * - Navbar con navegación principal y contacto directo
 * - Footer con información corporativa y enlaces legales
 * - Widget de WhatsApp flotante con opciones dinámicas
 * - Calculadora de gastos notariales integrada
 * - Integración con Font Awesome 6.0 y Bootstrap 5.3
 * 
 * SECCIONES YIELD DISPONIBLES:
 * @yield('title') - Título de la página (requerido)
 * @yield('description') - Meta descripción SEO
 * @yield('keywords') - Palabras clave SEO
 * @yield('og_title') - Título para Open Graph
 * @yield('og_description') - Descripción para Open Graph
 * @yield('content') - Contenido principal de la página
 * @yield('scripts') - Scripts adicionales al final del body
 * @push('head') - Contenido adicional en el head
 * 
 * FUNCIONALIDADES JAVASCRIPT:
 * - Hero slider automático con transiciones suaves
 * - Calculadora de gastos notariales con normativa 2024
 * - Widget de WhatsApp con mensajes dinámicos por página
 * - Formateo de moneda colombiana
 * - Animaciones y efectos hover en tarjetas de propiedades
 * 
 * @package Resources\Views\Layouts
 * @author Faiver Clavijo <faiver@example.com>
 * @version 2.0.0
 * @since 2024-01-01
 * @updated 2024-12-01
 */
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Tags -->
    <title>@yield('title', 'F&C Cobranzas e Inmobiliaria - Propiedades en Armenia, Calarcá, Montenegro | Inmobiliaria')</title>
    <meta name="description" content="@yield('description', 'Encuentra casas, apartamentos, fincas y lotes en venta y arriendo en el Quindío. Armenia, Calarcá, Montenegro, Circasia. Venta directa sin intermediarios. Asesoría jurídica especializada.')">
    <meta name="keywords" content="@yield('keywords', 'propiedades Quindío, casas Armenia, apartamentos Calarcá, fincas Montenegro, lotes venta, arriendo Quindío, inmobiliaria Armenia, venta directa, asesoría jurídica inmobiliaria')">
    <meta name="author" content="F&C Cobranzas e Inmobiliaria">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'F&C Cobranzas e Inmobiliaria - Propiedades en el Eje Cafetero')">
    <meta property="og:description" content="@yield('og_description', 'Encuentra tu hogar ideal en el Quindío. Casas, apartamentos, fincas y lotes con venta directa y asesoría jurídica especializada.')">
    <meta property="og:image" content="{{ asset('images/logo.png.png') }}">
    <meta property="og:site_name" content="F&C Cobranzas e Inmobiliaria">
    <meta property="og:locale" content="es_CO">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('twitter_title', 'F&C Cobranzas e Inmobiliaria - Propiedades en el Eje Cafetero')">
    <meta property="twitter:description" content="@yield('twitter_description', 'Encuentra tu hogar ideal en el Quindío con venta directa y asesoría jurídica.')">
    <meta property="twitter:image" content="{{ asset('images/logo.png.png') }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo.png.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo.png.png') }}">
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    @stack('head')
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "RealEstateAgent",
        "name": "F&C Cobranzas e Inmobiliaria",
        "description": "Inmobiliaria especializada en venta directa de propiedades en el Quindío con asesoría jurídica",
        "url": "{{ url('/') }}",
        "telephone": "+57 3164088777",
        "email": "inmobiliaria@fccobranzaseinmobiliaria-sas.com",
        "address": {
            "@type": "PostalAddress",
            "addressRegion": "Quindío",
            "addressCountry": "CO"
        },
        "areaServed": [
            "Armenia", "Calarcá", "Circasia", "Córdoba", "Filandia", 
            "Génova", "La Tebaida", "Montenegro", "Pijao", "Quimbaya", 
            "Salento", "Buenavista"
        ],
        "serviceType": ["Venta de propiedades", "Arriendo de propiedades", "Asesoría jurídica inmobiliaria"]
    }
    </script>
    
    <style>
        .hero-section {
            min-height: 80vh;
            position: relative;
            overflow: hidden;
        }
        .hero-slider {
            position: relative;
            height: 80vh;
        }
        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }
        .hero-slide.active {
            opacity: 1;
        }
        .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6));
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .property-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            padding: 0.5rem 0;
            margin-right: 2rem;
        }
        .navbar-brand img {
            transition: opacity 0.3s ease;
            filter: brightness(1.1);
        }
        .navbar-brand:hover img {
            opacity: 0.8;
        }
        .navbar-nav {
            font-weight: 500;
        }
        .nav-link {
            font-size: 1.05rem;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: #90EE90 !important;
        }
        .search-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        
        /* Aplicar color verde a todos los botones primarios */
        .btn-primary {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
        }
        .btn-primary:hover {
            background-color: #218838 !important;
            border-color: #1e7e34 !important;
        }
        .btn-primary:focus, .btn-primary.focus {
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.5) !important;
        }
        .btn-primary:not(:disabled):not(.disabled):active,
        .btn-primary:not(:disabled):not(.disabled).active {
            background-color: #1e7e34 !important;
            border-color: #1c7430 !important;
        }
        
        /* Aplicar color verde a botones outline-primary */
        .btn-outline-primary {
            color: #28a745 !important;
            border-color: #28a745 !important;
        }
        .btn-outline-primary:hover {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
            color: #fff !important;
        }
        .btn-outline-primary:focus, .btn-outline-primary.focus {
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.5) !important;
        }
        
        /* Color verde para elementos de texto primary */
        .text-primary {
            color: #28a745 !important;
        }
        
        /* WhatsApp Float Button */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 20px;
            right: 20px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 1000;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        
        .whatsapp-float:hover {
            background-color: #128c7e;
            color: #FFF;
            transform: scale(1.1);
            text-decoration: none;
        }
        
        .whatsapp-float i {
            margin-top: 16px;
        }
        
        /* WhatsApp Chat Widget */
        .whatsapp-chat {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 300px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 999;
            display: none;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .whatsapp-chat-header {
            background: #25d366;
            color: white;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            display: flex;
            align-items: center;
        }
        
        .whatsapp-chat-header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .whatsapp-chat-body {
            padding: 20px;
        }
        
        .whatsapp-message {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .whatsapp-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .whatsapp-option {
            background: #e7f3ff;
            border: 1px solid #25d366;
            color: #25d366;
            padding: 8px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .whatsapp-option:hover {
            background: #25d366;
            color: white;
            text-decoration: none;
        }
        
        .whatsapp-close {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .whatsapp-chat {
                width: 280px;
                right: 10px;
            }
            
            .whatsapp-float {
                right: 15px;
                bottom: 15px;
            }
        }
    </style>
</head>
<body>
    {{-- 
    NAVBAR PRINCIPAL
    - Navegación responsive con colapso en móviles
    - Logo corporativo con enlace al inicio
    - Menú principal: Inicio, Propiedades, Venta, Arriendo, Nosotros, Contacto
    - Dropdown para propiedades (venta/arriendo)
    - Autenticación condicional para administradores
    - Diseño fijo en la parte superior
    --}}
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png.png') }}" alt="F&C Cobranzas e Inmobiliaria" style="height: 50px; max-width: 200px; object-fit: contain;" class="me-2">
                <span class="fw-bold text-white">Cobranzas e Inmobiliaria s.a.s</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-bold text-white" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-3 fw-bold text-white" href="#" role="button" data-bs-toggle="dropdown">
                            Propiedades
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('properties.sale') }}">En Venta</a></li>
                            <li><a class="dropdown-item" href="{{ route('properties.rent') }}">En Arriendo</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-bold text-white" href="{{ route('about') }}">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-bold text-white" href="{{ route('services') }}">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-bold text-white" href="{{ route('cobranza') }}">Cobranza</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-bold text-white" href="{{ route('contact') }}">Contacto</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="padding-top: 76px;">
        @yield('content')
    </main>

    {{-- 
    FOOTER CORPORATIVO
    - Información de contacto: teléfono, email, dirección
    - Enlaces rápidos a secciones principales
    - Servicios destacados: venta, arriendo, asesoría legal
    - Enlaces legales: términos, privacidad
    - Redes sociales con enlaces directos
    - Copyright y créditos del desarrollador
    - Diseño responsive con columnas adaptables
    - Ciudades atendidas en el Quindío
    --}}


    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ asset('images/logo.png.png') }}" alt="F&C Cobranzas e Inmobiliaria" style="height: 35px; max-width: 120px; object-fit: contain;" class="me-2">
                                <h5 class="mb-0 text-warning">Cobranzas e Inmobiliaria s.a.s</h5>
                            </div>
                            <p class="text-light">Especialistas en venta directa de propiedades en el Quindío. Tu socio de confianza para encontrar el hogar perfecto.</p>
                            
                            <div class="mb-3">
                                <h6 class="text-warning mb-2">Contacto</h6>
                                <p class="mb-1"><i class="fas fa-phone me-2"></i><a href="tel:+573164088777" class="text-white text-decoration-none">+57 3164088777</a></p>
                                <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>Quindío, Colombia</p>
                            </div>
                            
                            <div class="d-flex gap-3">
                                <a href="#" class="text-white-50 fs-5"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="text-white-50 fs-5"><i class="fab fa-instagram"></i></a>
                                <a href="https://wa.me/573164088777" class="text-success fs-5"><i class="fab fa-whatsapp"></i></a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <h6 class="text-warning fw-bold mb-3">Propiedades</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="{{ route('properties.index') }}" class="text-white-50 text-decoration-none">Ver Todas</a></li>
                                <li class="mb-2"><a href="{{ route('properties.sale') }}" class="text-white-50 text-decoration-none">En Venta</a></li>
                                <li class="mb-2"><a href="{{ route('properties.rent') }}" class="text-white-50 text-decoration-none">En Arriendo</a></li>
                                <li class="mb-2"><a href="{{ route('client-property.create') }}" class="text-white-50 text-decoration-none">Publicar</a></li>
                            </ul>
                            
                            <h6 class="text-warning fw-bold mb-3 mt-4">Ciudades</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="/ciudad/armenia" class="text-white-50 text-decoration-none small">Armenia</a>
                                <a href="/ciudad/calarca" class="text-white-50 text-decoration-none small">Calarcá</a>
                                <a href="/ciudad/montenegro" class="text-white-50 text-decoration-none small">Montenegro</a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <h6 class="text-warning fw-bold mb-3">Servicios</h6>
                            <ul class="list-unstyled small">
                                <li class="mb-2 text-white-50"><i class="fas fa-gavel me-2 text-success"></i>Litigios</li>
                                <li class="mb-2 text-white-50"><i class="fas fa-unlock me-2 text-success"></i>Gravámenes</li>
                                <li class="mb-2 text-white-50"><i class="fas fa-file-contract me-2 text-success"></i>Contratos</li>
                                <li class="mb-2 text-white-50"><i class="fas fa-stamp me-2 text-success"></i>Notariales</li>
                            </ul>
                            
                            <h6 class="text-warning fw-bold mb-3 mt-4">Empresa</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">Nosotros</a></li>
                                <li class="mb-2"><a href="{{ route('services') }}" class="text-white-50 text-decoration-none">Servicios</a></li>
                                <li class="mb-2"><a href="{{ route('cobranza') }}" class="text-white-50 text-decoration-none">Cobranza</a></li>
                                <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contacto</a></li>
                            </ul>
                        </div>
                        
                        <div class="col-lg-2 col-md-6 mb-4">
                            <h6 class="text-warning fw-bold mb-3">Legal</h6>
                            <ul class="list-unstyled small">
                                <li class="mb-2"><a href="{{ route('terms') }}" class="text-white-50 text-decoration-none">Términos</a></li>
                                <li class="mb-2"><a href="{{ route('privacy') }}" class="text-white-50 text-decoration-none">Privacidad</a></li>
                            </ul>
                            
                            <h6 class="text-warning fw-bold mb-2 mt-3">Departamentos</h6>
                            <div class="small">
                                <p class="mb-1"><i class="fas fa-home me-1 text-success"></i>Inmobiliaria</p>
                                <p class="mb-2 text-white-50" style="font-size: 0.7rem;">inmobiliaria@fccobranzaseinmobiliaria-sas.com</p>
                                
                                <p class="mb-1"><i class="fas fa-balance-scale me-1 text-warning"></i>Jurídico</p>
                                <p class="mb-2 text-white-50" style="font-size: 0.7rem;">juridico@fccobranzaseinmobiliaria-sas.com</p>
                                
                                <p class="mb-1"><i class="fas fa-file-invoice-dollar me-1 text-info"></i>Cobranza</p>
                                <p class="mb-0 text-white-50" style="font-size: 0.7rem;">cobranza@fccobranzaseinmobiliaria-sas.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} F&C Cobranzas e Inmobiliaria S.A.S. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    {{-- 
    WIDGET DE WHATSAPP FLOTANTE
    - Botón flotante fijo en esquina inferior derecha
    - Chat desplegable con opciones dinámicas por página
    - Mensajes personalizados según el contexto
    - Integración con API de mensajes de WhatsApp
    - Auto-cierre después de 15 segundos sin interacción
    - Animación de pulso para llamar la atención
    - Responsive para móviles y escritorio
    --}}
    <!-- WhatsApp Float Widget -->
    <div class="whatsapp-float" id="whatsappFloat">
        <i class="fab fa-whatsapp"></i>
    </div>
    
    <div class="whatsapp-chat" id="whatsappChat">
        <div class="whatsapp-chat-header">
            <img src="{{ asset('images/logo.png.png') }}" alt="F&C Cobranzas e Inmobiliaria">
            <div>
                <div style="font-weight: bold;">F&C Cobranzas e Inmobiliaria</div>
                <div style="font-size: 12px; opacity: 0.8;">En línea</div>
            </div>
            <button class="whatsapp-close" onclick="closeWhatsAppChat()">&times;</button>
        </div>
        <div class="whatsapp-chat-body">
            <div class="whatsapp-message">
                ¡Hola! 👋 Bienvenido/a a F&C Cobranzas e Inmobiliaria. ¿En qué puedo ayudarte hoy?
            </div>
            <div class="whatsapp-options" id="whatsappOptions">
                <!-- Options will be loaded dynamically -->
            </div>
        </div>
    </div>

    {{-- 
    SCRIPTS PRINCIPALES
    - Bootstrap 5.3 JS para componentes interactivos
    - Hero slider automático con cambio cada 5 segundos
    - Calculadora de gastos notariales con normativa 2024
    - Widget de WhatsApp con carga dinámica de opciones
    - Formateo de moneda colombiana
    - Manejo de eventos y animaciones
    --}}
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Hero Slider Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            let currentSlide = 0;
            
            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }
            
            // Cambiar slide cada 5 segundos
            if (slides.length > 1) {
                setInterval(nextSlide, 5000);
            }
        });
        
        // Calculadora de Gastos Notariales
        function calculateNotarialCosts() {
            const propertyValue = parseFloat(document.getElementById('propertyValue').value.replace(/\./g, '')) || 0;
            const acquisitionCost = parseFloat(document.getElementById('acquisitionCost').value.replace(/\./g, '')) || 0;
            const isMainResidence = document.getElementById('isMainResidence').checked;
            
            if (!propertyValue || propertyValue < 1000000) {
                alert('Por favor ingrese un valor válido para la propiedad (mínimo $1.000.000)');
                return;
            }
            
            // 1. Retención en la Fuente (1%)
            const withholdingTax = propertyValue * 0.01;
            
            // 2. Impuesto de Registro (1%)
            const registryTax = propertyValue * 0.01;
            
            // 3. Ganancia Ocasional (10%)
            let occasionalGain = 0;
            if (!isMainResidence) {
                if (acquisitionCost > 0) {
                    const gain = propertyValue - acquisitionCost;
                    occasionalGain = Math.max(gain * 0.10, 0);
                } else {
                    // Sin soporte de costos: 20% del precio de venta × 10%
                    occasionalGain = (propertyValue * 0.20) * 0.10;
                }
            }
            
            // 4. Honorarios Notariales (Tarifa Escalonada)
            const uvt2024 = {{ App\Models\SiteSetting::get('uvt_value', 47931) }}; // Valor UVT dinámico
            const propertyUVT = propertyValue / uvt2024;
            let notarialFees = 0;
            
            // Tramo 1: 0-3,000 UVT × 0.5%
            if (propertyUVT > 0) {
                const tramo1 = Math.min(propertyUVT, 3000) * uvt2024;
                notarialFees += tramo1 * 0.005;
            }
            
            // Tramo 2: 3,001-6,000 UVT × 0.4%
            if (propertyUVT > 3000) {
                const tramo2 = Math.min(propertyUVT - 3000, 3000) * uvt2024;
                notarialFees += tramo2 * 0.004;
            }
            
            // Tramo 3: 6,001-10,000 UVT × 0.3%
            if (propertyUVT > 6000) {
                const tramo3 = Math.min(propertyUVT - 6000, 4000) * uvt2024;
                notarialFees += tramo3 * 0.003;
            }
            
            // Tramo 4: 10,001+ UVT × 0.2%
            if (propertyUVT > 10000) {
                const tramo4 = (propertyUVT - 10000) * uvt2024;
                notarialFees += tramo4 * 0.002;
            }
            
            // 5. Derechos de Inscripción (0.3%)
            const inscriptionRights = propertyValue * 0.003;
            
            const totalCost = withholdingTax + registryTax + occasionalGain + notarialFees + inscriptionRights;
            
            // Mostrar resultados
            document.getElementById('withholdingTax').textContent = formatCurrency(withholdingTax);
            document.getElementById('registryTax').textContent = formatCurrency(registryTax);
            document.getElementById('occasionalGain').textContent = formatCurrency(occasionalGain);
            document.getElementById('notarialFees').textContent = formatCurrency(notarialFees);
            document.getElementById('inscriptionRights').textContent = formatCurrency(inscriptionRights);
            document.getElementById('totalCost').textContent = formatCurrency(totalCost);
            
            document.getElementById('calculatorResult').style.display = 'block';
            document.getElementById('calculatorResult').scrollIntoView({ behavior: 'smooth' });
        }
        
        function formatCurrency(amount) {
            return '$' + amount.toLocaleString('es-CO', { 
                maximumFractionDigits: 0,
                useGrouping: true
            }).replace(/,/g, '.');
        }
        
        // WhatsApp Chat Widget Functions
        let whatsappChatOpen = false;
        
        document.getElementById('whatsappFloat').addEventListener('click', function() {
            const chat = document.getElementById('whatsappChat');
            if (!whatsappChatOpen) {
                loadWhatsAppOptions();
                chat.style.display = 'block';
                whatsappChatOpen = true;
                
                // Auto-hide after 15 seconds if no interaction
                setTimeout(() => {
                    if (whatsappChatOpen) {
                        closeWhatsAppChat();
                    }
                }, 15000);
            } else {
                closeWhatsAppChat();
            }
        });
        
        async function loadWhatsAppOptions() {
            const currentPath = window.location.pathname;
            const optionsContainer = document.getElementById('whatsappOptions');
            
            // Determinar tipo de página
            let pageType = 'general';
            let propertyTitle = '';
            
            if (currentPath === '/' || currentPath === '') {
                pageType = 'home';
            } else if (currentPath.includes('propiedades-venta')) {
                pageType = 'sale';
            } else if (currentPath.includes('propiedades-arriendo')) {
                pageType = 'rent';
            } else if (currentPath.includes('propiedades/')) {
                pageType = 'property';
                propertyTitle = document.querySelector('h1')?.textContent || '';
            } else if (currentPath.includes('publicar-propiedad')) {
                pageType = 'publish';
            }
            
            try {
                // Cargar mensajes desde la API
                const response = await fetch(`/api/whatsapp-messages?page_type=${pageType}&property_title=${encodeURIComponent(propertyTitle)}`);
                const options = await response.json();
                
                if (options.length > 0) {
                    // Generate HTML for options from database
                    optionsContainer.innerHTML = options.map(option => 
                        `<a href="https://wa.me/573164088777?text=${encodeURIComponent(option.message)}" class="whatsapp-option" target="_blank">
                            ${option.text}
                        </a>`
                    ).join('');
                } else {
                    // Fallback options if no messages in database
                    loadFallbackOptions(optionsContainer);
                }
            } catch (error) {
                console.error('Error loading WhatsApp messages:', error);
                // Fallback options on error
                loadFallbackOptions(optionsContainer);
            }
        }
        
        function loadFallbackOptions(container) {
            const fallbackOptions = [
                {
                    text: '🏠 Ver propiedades en venta',
                    message: 'Hola, quiero información sobre propiedades en venta'
                },
                {
                    text: '🔑 Ver propiedades en arriendo',
                    message: 'Hola, busco propiedades en arriendo'
                },
                {
                    text: '💰 Vender mi propiedad',
                    message: 'Hola, quiero vender mi propiedad'
                },
                {
                    text: '💬 Consulta general',
                    message: 'Hola, tengo una consulta general'
                }
            ];
            
            container.innerHTML = fallbackOptions.map(option => 
                `<a href="https://wa.me/573164088777?text=${encodeURIComponent(option.message)}" class="whatsapp-option" target="_blank">
                    ${option.text}
                </a>`
            ).join('');
        }
        
        function closeWhatsAppChat() {
            document.getElementById('whatsappChat').style.display = 'none';
            whatsappChatOpen = false;
        }
        
        // Close chat when clicking outside
        document.addEventListener('click', function(event) {
            const chat = document.getElementById('whatsappChat');
            const floatBtn = document.getElementById('whatsappFloat');
            
            if (whatsappChatOpen && !chat.contains(event.target) && !floatBtn.contains(event.target)) {
                closeWhatsAppChat();
            }
        });
        
        // Show welcome animation after 3 seconds
        setTimeout(() => {
            const floatBtn = document.getElementById('whatsappFloat');
            floatBtn.style.animation = 'pulse 2s infinite';
        }, 3000);
        
        // Formateo de precios en calculadora
        const calculatorPriceInputs = document.querySelectorAll('#propertyValue, #acquisitionCost');
        
        calculatorPriceInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = formatCurrency(parseInt(value) || 0);
            });
        });
        
        function formatCurrency(amount) {
            if (!amount) return '';
            return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        
        // Add pulse animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);
    </script>
    
    @yield('scripts')
</body>
</html>