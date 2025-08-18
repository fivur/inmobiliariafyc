{{--
/**
 * Vista Principal de Propiedades - Página de Inicio
 * 
 * Página principal del sitio web que muestra propiedades destacadas,
 * secciones diferenciadas por modalidad (venta/arriendo), formulario de búsqueda,
 * calculadora notarial y servicios jurídicos especializados.
 * 
 * FUNCIONALIDADES PRINCIPALES:
 * - Hero section con slider automático de imágenes
 * - Propiedades destacadas (2 propiedades grandes)
 * - Sección de venta con 4 propiedades rotativas
 * - Sección de arriendo con 4 propiedades rotativas
 * - Formulario de búsqueda avanzada con filtros
 * - Calculadora de gastos notariales interactiva
 * - Sección de servicios jurídicos especializados
 * 
 * VARIABLES RECIBIDAS DEL CONTROLADOR:
 * @var $featuredProperties - Propiedades destacadas (2 máximo)
 * @var $saleProperties - Propiedades en venta (4 rotativas cada 3 días)
 * @var $rentProperties - Propiedades en arriendo (4 rotativas cada 3 días)
 * @var $properties - Propiedades paginadas (solo en listados)
 * @var $propertyTypes - Tipos de propiedades disponibles
 * 
 * RESPONSIVE DESIGN:
 * - Desktop: 4 propiedades por fila (col-lg-3)
 * - Tablet: 2 propiedades por fila (col-md-6)
 * - Móvil: 1 propiedad por fila
 * 
 * SEO OPTIMIZADO:
 * - Meta tags específicos para inmobiliaria
 * - Keywords relevantes para Quindío
 * - Structured data para propiedades
 * 
 * @package Resources\Views\Public\Properties
 * @author Faiver Clavijo <faiver@example.com>
 * @version 2.0.0
 * @since 2024-01-01
 * @updated 2024-12-01
 */
--}}
@extends('layouts.public')

@section('title', 'Propiedades en Venta y Arriendo Quindío | Inmobiliaria Armenia, Calarcá, Montenegro')
@section('description', 'Encuentra las mejores propiedades en Quindío: casas, apartamentos, fincas y lotes en Armenia, Calarcá, Montenegro. Venta directa sin intermediarios. Asesoría jurídica especializada. Más de 500 transacciones exitosas en el Eje Cafetero.')
@section('keywords', 'propiedades Quindío, inmobiliaria Armenia, casas venta Armenia, apartamentos arriendo Calarcá, fincas Montenegro, lotes Quindío, venta directa propiedades, inmobiliaria Eje Cafetero, propiedades sin intermediarios')
@section('og_title', 'Propiedades Quindío - Venta Directa Armenia, Calarcá, Montenegro')
@section('og_description', 'Descubre las mejores propiedades del Quindío. Casas, apartamentos, fincas y lotes en venta y arriendo. Venta directa con asesoría jurídica especializada.')

@section('content')
{{-- 
HERO SECTION - SLIDER PRINCIPAL
- Solo se muestra en la página de inicio
- Slider automático con 2 slides
- Slide 1: Promoción de propiedades disponibles
- Slide 2: Invitación a publicar propiedades
- Overlay oscuro para mejor legibilidad del texto
- Botones de acción principales
- Responsive con altura adaptable
--}}
<!-- Hero Section -->
@if(request()->route()->getName() === 'home')
<section class="hero-section">
    <div class="hero-slider">
        <!-- Slide 1 -->
        <div class="hero-slide active" style="background-image: url('{{ asset(App\Models\SiteSetting::get('banner_home', 'images/banner 1.jpg')) }}');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center text-white hero-content">
                        <h1 class="display-3 fw-bold mb-4">Tu Nuevo Hogar te Está Esperando</h1>
                        <p class="lead mb-5 fs-4">Explora propiedades únicas en el corazón del Eje Cafetero con la confianza de una venta directa</p>
                        <a href="{{ route('properties.index') }}" class="btn btn-primary btn-lg px-5 py-3">
                            Ver Propiedades <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="hero-slide" style="background-image: url('{{ asset(App\Models\SiteSetting::get('banner_publish', 'images/banner_2.jpg')) }}');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center text-white hero-content">
                        <h1 class="display-3 fw-bold mb-4">Publique su Propiedad Gratis</h1>
                        <p class="lead mb-5 fs-4">Consigne su propiedad con nosotros y llegue a más compradores potenciales</p>
                        <a href="{{ route('client-property.create') }}" class="btn btn-success btn-lg px-5 py-3">
                            Publicar mi Propiedad <i class="fas fa-upload ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif



{{-- 
SECCIÓN DE PROPIEDADES DESTACADAS
- Solo visible en la página de inicio
- Máximo 2 propiedades destacadas
- Tarjetas grandes con información completa
- Badge "DESTACADA" para identificación visual
- Información: título, ubicación, precio, características
- Imágenes optimizadas con fallback
- Enlaces directos a detalle de propiedad
- Diseño en 2 columnas (col-lg-6)
--}}
<!-- Featured Properties Section (Solo en home) -->
@if(request()->route()->getName() === 'home' && isset($featuredProperties) && $featuredProperties->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-success">
                Propiedades Destacadas
            </h2>
            <p class="text-muted fs-5">Las mejores oportunidades del momento</p>
        </div>
        
        <div class="row">
            @foreach($featuredProperties as $featured)
            <div class="col-lg-6 mb-4">
                <div class="card property-card shadow-lg h-100">
                    <div class="position-relative">
                        @if($featured->images && count($featured->images) > 0)
                            <img src="{{ asset('storage/' . $featured->images[0]) }}" class="card-img-top" alt="{{ $featured->title }}" style="height: 250px; object-fit: cover;">
                        @elseif($featured->image)
                            <img src="{{ asset('storage/' . $featured->image) }}" class="card-img-top" alt="{{ $featured->title }}" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="fas fa-home fa-4x text-muted"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                DESTACADA
                            </span>
                        </div>
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-success fs-6 px-3 py-2">{{ strtoupper($featured->type) }}</span>
                        </div>
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title text-success">{{ $featured->title }}</h4>
                        <p class="text-muted mb-3">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $featured->location }}, Quindío
                        </p>
                        
                        <div class="row text-center mb-3">
                            @if($featured->bedrooms)
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <i class="fas fa-bed text-success"></i>
                                    <div class="fw-bold">{{ $featured->bedrooms }}</div>
                                    <small class="text-muted">Habitaciones</small>
                                </div>
                            </div>
                            @endif
                            @if($featured->bathrooms)
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <i class="fas fa-bath text-success"></i>
                                    <div class="fw-bold">{{ $featured->bathrooms }}</div>
                                    <small class="text-muted">Baños</small>
                                </div>
                            </div>
                            @endif
                            @if($featured->area)
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <i class="fas fa-ruler-combined text-success"></i>
                                    <div class="fw-bold">{{ $featured->area }}</div>
                                    <small class="text-muted">m²</small>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <p class="card-text flex-grow-1">{{ Str::limit($featured->description, 120) }}</p>
                        
                        <div class="mt-auto">
                            <h3 class="text-success mb-3">${{ number_format($featured->price, 0, ',', '.') }}</h3>
                            <a href="{{ route('properties.show', $featured) }}" class="btn btn-success btn-lg w-100">
                                Ver Detalles <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 
SECCIÓN DE PROPIEDADES EN VENTA
- Solo visible en la página de inicio
- 4 propiedades con rotación cada 3 días
- Incluye propiedades con modalidad 'venta' y 'arriendo y venta'
- Tarjetas compactas con información esencial
- Badge identificativo de modalidad
- Grid responsive: 4 columnas desktop, 2 tablet, 1 móvil
- Enlace a página completa de propiedades en venta
--}}
<!-- Sale Properties Section (Solo en home) -->
@if(request()->route()->getName() === 'home' && isset($saleProperties) && $saleProperties->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary">
                <i class="fas fa-home me-2"></i>Propiedades en Venta
            </h2>
            <p class="text-muted">Encuentra tu hogar ideal</p>
        </div>
        
        <div class="row">
            @foreach($saleProperties as $property)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card property-card h-100 shadow">
                    <div class="position-relative">
                        @if($property->images && count($property->images) > 0)
                            <img src="{{ asset('storage/' . $property->images[0]) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                        @elseif($property->image)
                            <img src="{{ asset('storage/' . $property->image) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-home fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-2">
                            @if($property->modality === 'arriendo y venta')
                                <span class="badge bg-success">VENTA Y ARRIENDO</span>
                            @else
                                <span class="badge bg-primary">VENTA</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $property->title }}</h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $property->location }}
                        </p>
                        
                        <div class="row text-center mb-3 small">
                            @if($property->bedrooms)
                            <div class="col-4">
                                <i class="fas fa-bed me-1"></i>{{ $property->bedrooms }}
                            </div>
                            @endif
                            @if($property->bathrooms)
                            <div class="col-4">
                                <i class="fas fa-bath me-1"></i>{{ $property->bathrooms }}
                            </div>
                            @endif
                            @if($property->area)
                            <div class="col-4">
                                <i class="fas fa-ruler-combined me-1"></i>{{ $property->area }}m²
                            </div>
                            @endif
                        </div>
                        
                        <p class="card-text flex-grow-1">{{ Str::limit($property->description, 80) }}</p>
                        
                        <div class="mt-auto">
                            @if($property->modality === 'arriendo y venta')
                                <div class="text-center mb-2">
                                    <h6 class="text-primary mb-1">Venta: ${{ number_format($property->price, 0, ',', '.') }}</h6>
                                    <h6 class="text-info mb-0">Arriendo: ${{ number_format($property->rent_price, 0, ',', '.') }}/mes</h6>
                                </div>
                            @elseif($property->modality === 'arriendo')
                                <h5 class="text-info mb-2">${{ number_format($property->rent_price ?? $property->price, 0, ',', '.') }}/mes</h5>
                            @else
                                <h5 class="text-primary mb-2">${{ number_format($property->price, 0, ',', '.') }}</h5>
                            @endif
                            <div class="d-flex gap-1">
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-primary flex-grow-1">
                                    Ver Detalles
                                </a>
                                <button class="btn btn-outline-secondary" onclick="toggleComparison({{ $property->id }})" 
                                        id="compare-{{ $property->id }}" title="Comparar">
                                    <i class="fas fa-balance-scale"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('properties.sale') }}" class="btn btn-outline-primary btn-lg">
                Ver Todas las Propiedades en Venta <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- 
SECCIÓN DE PROPIEDADES EN ARRIENDO
- Solo visible en la página de inicio
- 4 propiedades con rotación cada 3 días
- Incluye propiedades con modalidad 'arriendo' y 'arriendo y venta'
- Precio mostrado como mensual (/mes)
- Badge identificativo de modalidad
- Mismo diseño responsive que sección de venta
- Enlace a página completa de propiedades en arriendo
--}}
<!-- Rent Properties Section (Solo en home) -->
@if(request()->route()->getName() === 'home' && isset($rentProperties) && $rentProperties->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-info">
                <i class="fas fa-key me-2"></i>Propiedades en Arriendo
            </h2>
            <p class="text-muted">Tu próximo hogar te espera</p>
        </div>
        
        <div class="row">
            @foreach($rentProperties as $property)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card property-card h-100 shadow">
                    <div class="position-relative">
                        @if($property->images && count($property->images) > 0)
                            <img src="{{ asset('storage/' . $property->images[0]) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                        @elseif($property->image)
                            <img src="{{ asset('storage/' . $property->image) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-home fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-2">
                            @if($property->modality === 'arriendo y venta')
                                <span class="badge bg-success">VENTA Y ARRIENDO</span>
                            @else
                                <span class="badge bg-info">ARRIENDO</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $property->title }}</h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $property->location }}
                        </p>
                        
                        <div class="row text-center mb-3 small">
                            @if($property->bedrooms)
                            <div class="col-4">
                                <i class="fas fa-bed me-1"></i>{{ $property->bedrooms }}
                            </div>
                            @endif
                            @if($property->bathrooms)
                            <div class="col-4">
                                <i class="fas fa-bath me-1"></i>{{ $property->bathrooms }}
                            </div>
                            @endif
                            @if($property->area)
                            <div class="col-4">
                                <i class="fas fa-ruler-combined me-1"></i>{{ $property->area }}m²
                            </div>
                            @endif
                        </div>
                        
                        <p class="card-text flex-grow-1">{{ Str::limit($property->description, 80) }}</p>
                        
                        <div class="mt-auto">
                            @if($property->modality === 'arriendo y venta')
                                <div class="text-center mb-2">
                                    <h6 class="text-primary mb-1">Venta: ${{ number_format($property->price, 0, ',', '.') }}</h6>
                                    <h6 class="text-info mb-0">Arriendo: ${{ number_format($property->rent_price, 0, ',', '.') }}/mes</h6>
                                </div>
                            @else
                                <h5 class="text-info mb-2">${{ number_format($property->rent_price ?? $property->price, 0, ',', '.') }}/mes</h5>
                            @endif
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-info w-100">
                                Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('properties.rent') }}" class="btn btn-outline-info btn-lg">
                Ver Todas las Propiedades en Arriendo <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Hero Section for Properties Page -->
@if(request()->route()->getName() !== 'home')
<section class="hero-section" style="background-image: url('{{ asset('storage/' . (App\Models\SiteSetting::get('banner_properties', 'images/propiedades en venta.jpg'))) }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 400px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row justify-content-center align-items-center" style="min-height: 400px;">
            <div class="col-lg-8 text-center text-white">
                <h1 class="display-3 fw-bold mb-4">Propiedades Disponibles</h1>
                <p class="lead mb-4 fs-4">Encuentra tu hogar ideal en el corazón del Eje Cafetero</p>
                <div class="d-flex justify-content-center gap-3">
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="fas fa-home me-2"></i>{{ $properties->total() }} Propiedades
                    </span>
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                        <i class="fas fa-map-marker-alt me-2"></i>Todo el Quindío
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="search-form">
            <div class="text-center mb-4">
                <h3 class="text-dark fw-bold mb-2">
                    <i class="fas fa-search text-success me-2"></i>Encuentra tu Propiedad Ideal
                </h3>
                <p class="text-muted">Filtra por ubicación, precio y características</p>
            </div>
            
            <form method="GET" action="{{ route('properties.index') }}">
                <div class="row g-2 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold text-success small">
                            <i class="fas fa-map-marker-alt me-1"></i>Ciudad
                        </label>
                        <select class="form-select form-select-sm" name="search">
                            <option value="">Todas las ciudades</option>
                            <option value="Armenia" {{ request('search') == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                            <option value="Calarca" {{ request('search') == 'Calarca' ? 'selected' : '' }}>Calarca</option>
                            <option value="Circasia" {{ request('search') == 'Circasia' ? 'selected' : '' }}>Circasia</option>
                            <option value="Cordoba" {{ request('search') == 'Cordoba' ? 'selected' : '' }}>Córdoba</option>
                            <option value="Filandia" {{ request('search') == 'Filandia' ? 'selected' : '' }}>Filandia</option>
                            <option value="Genova" {{ request('search') == 'Genova' ? 'selected' : '' }}>Génova</option>
                            <option value="La Tebaida" {{ request('search') == 'La Tebaida' ? 'selected' : '' }}>La Tebaida</option>
                            <option value="Montenegro" {{ request('search') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                            <option value="Pijao" {{ request('search') == 'Pijao' ? 'selected' : '' }}>Pijao</option>
                            <option value="Quimbaya" {{ request('search') == 'Quimbaya' ? 'selected' : '' }}>Quimbaya</option>
                            <option value="Salento" {{ request('search') == 'Salento' ? 'selected' : '' }}>Salento</option>
                            <option value="Buenavista" {{ request('search') == 'Buenavista' ? 'selected' : '' }}>Buenavista</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-success small">
                            <i class="fas fa-home me-1"></i>Tipo
                        </label>
                        <select class="form-select form-select-sm" name="type">
                            <option value="">Todos</option>
                            <option value="finca" {{ request('type') == 'finca' ? 'selected' : '' }}>Finca</option>
                            <option value="apartamento" {{ request('type') == 'apartamento' ? 'selected' : '' }}>Apartamento</option>
                            <option value="casa" {{ request('type') == 'casa' ? 'selected' : '' }}>Casa</option>
                            <option value="local" {{ request('type') == 'local' ? 'selected' : '' }}>Local</option>
                            <option value="casa lote" {{ request('type') == 'casa lote' ? 'selected' : '' }}>Casa Lote</option>
                            <option value="lote" {{ request('type') == 'lote' ? 'selected' : '' }}>Lote</option>
                            <option value="chalet" {{ request('type') == 'chalet' ? 'selected' : '' }}>Chalet</option>
                            <option value="edificio" {{ request('type') == 'edificio' ? 'selected' : '' }}>Edificio</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-success small">
                            <i class="fas fa-tag me-1"></i>Modalidad
                        </label>
                        <select class="form-select form-select-sm" name="modality">
                            <option value="">Todas</option>
                            <option value="venta" {{ request('modality') == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="arriendo" {{ request('modality') == 'arriendo' ? 'selected' : '' }}>Arriendo</option>
                            <option value="arriendo y venta" {{ request('modality') == 'arriendo y venta' ? 'selected' : '' }}>Ambas</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-success small">
                            <i class="fas fa-dollar-sign me-1"></i>Precio Mín.
                        </label>
                        <input type="text" class="form-control form-control-sm price-input" name="min_price" placeholder="100.000.000" value="{{ request('min_price') }}">
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-success small">
                            <i class="fas fa-dollar-sign me-1"></i>Precio Máx.
                        </label>
                        <input type="text" class="form-control form-control-sm price-input" name="max_price" placeholder="500.000.000" value="{{ request('max_price') }}">
                    </div>
                    
                    <div class="col-lg-1 col-md-6">
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                @if(request()->hasAny(['search', 'type', 'min_price', 'max_price', 'modality']))
                    <div class="text-center mt-3">
                        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>Limpiar Filtros
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</section>
@endif

<!-- Properties Section (Solo para páginas que no son home) -->
@if(request()->route()->getName() !== 'home')
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2>Propiedades Disponibles</h2>
                <p class="text-muted">{{ $properties->total() }} propiedades encontradas</p>
            </div>
            <div class="col-md-6 text-end">
                @if(request()->hasAny(['search', 'type', 'min_price', 'max_price', 'modality']))
                    <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Limpiar filtros
                    </a>
                @endif
            </div>
        </div>

        @if($properties->total() > 0)
            <div class="row">
                @foreach($properties as $property)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <article class="card property-card h-100" itemscope itemtype="https://schema.org/RealEstateListing">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ asset('storage/' . $property->images[0]) }}" class="card-img-top" alt="{{ $property->type }} en {{ $property->location }} - {{ $property->title }}" style="height: 250px; object-fit: cover;" itemprop="image">
                            @elseif($property->image)
                                <img src="{{ asset('storage/' . $property->image) }}" class="card-img-top" alt="{{ $property->type }} en {{ $property->location }} - {{ $property->title }}" style="height: 250px; object-fit: cover;" itemprop="image">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-home fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h3 class="card-title h5" itemprop="name">{{ $property->title }}</h3>
                                <p class="text-muted mb-2" itemprop="address">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $property->location }}, Quindío
                                </p>
                                
                                <div class="row text-center mb-3">
                                    <div class="col-4">
                                        <small class="text-muted">Habitaciones</small>
                                        <div><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }}</div>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Baños</small>
                                        <div><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }}</div>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Área</small>
                                        <div><i class="fas fa-ruler-combined me-1"></i>{{ $property->area }}m²</div>
                                    </div>
                                </div>
                                
                                <p class="card-text" itemprop="description">{{ Str::limit($property->description, 100) }}</p>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="text-primary mb-0" itemprop="price">${{ number_format($property->price, 0, ',', '.') }} COP</h4>
                                        <span class="badge bg-secondary" itemprop="category">{{ ucfirst($property->type) }}</span>
                                    </div>
                                    <a href="{{ route('properties.show', $property) }}" class="btn btn-primary w-100 mt-3" aria-label="Ver detalles de {{ $property->title }} en {{ $property->location }}">
                                        Ver Detalles <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $properties->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h3>No se encontraron propiedades</h3>
                <p class="text-muted">Intenta ajustar tus filtros de búsqueda</p>
                <a href="{{ route('properties.index') }}" class="btn btn-primary">Ver todas las propiedades</a>
            </div>
        @endif
    </div>
</section>
@endif

{{-- 
SECCIÓN DE SERVICIOS JURÍDICOS ESPECIALIZADOS
- Solo visible en la página de inicio
- Información sobre servicios legales disponibles
- Área Legal: litigios, liberación de gravámenes, cobranza
- Asesoría Inmobiliaria: contratos, estudios de títulos, trámites
- Estadísticas de experiencia: casos resueltos, años, confiabilidad
- Imagen profesional y diseño atractivo
- Botón de contacto directo
- Fondo oscuro para contraste
--}}
<!-- Legal Services Section -->
@if(request()->route()->getName() === 'home')
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-4 text-center">Servicios Jurídicos Especializados</h2>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="p-4 bg-white bg-opacity-10 rounded-3 h-100">
                            <h4 class="text-warning mb-3">
                                <i class="fas fa-balance-scale me-2"></i>Área Legal Especializada
                            </h4>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-gavel text-success me-2"></i><strong>Litigios de Propiedad y Sucesiones</strong></li>
                                <li class="mb-3 small text-light ps-4">Resolución de conflictos hereditarios y disputas de propiedad</li>
                                
                                <li class="mb-2"><i class="fas fa-unlock text-success me-2"></i><strong>Liberación Judicial de Gravámenes</strong></li>
                                <li class="mb-3 small text-light ps-4">Eliminación de hipotecas, embargos y restricciones legales</li>
                                
                                <li class="mb-2"><i class="fas fa-file-invoice-dollar text-success me-2"></i><strong>Cobranza Ejecutiva Especializada</strong></li>
                                <li class="mb-2 small text-light ps-4">Recuperación efectiva de obligaciones inmobiliarias, propiedad horizontal, administraciones y cuotas de mantenimiento</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="p-4 bg-white bg-opacity-10 rounded-3 h-100">
                            <h4 class="text-info mb-3">
                                <i class="fas fa-handshake me-2"></i>Asesoría Inmobiliaria
                            </h4>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-file-contract text-success me-2"></i><strong>Asesoría en Contratos y Conflictos</strong></li>
                                <li class="mb-3 small text-light ps-4">Redacción, revisión y resolución de disputas contractuales</li>
                                
                                <li class="mb-2"><i class="fas fa-search text-success me-2"></i><strong>Estudios de Títulos y Due Diligence</strong></li>
                                <li class="mb-3 small text-light ps-4">Verificación legal completa de propiedades</li>
                                
                                <li class="mb-2"><i class="fas fa-stamp text-success me-2"></i><strong>Trámites Notariales Completos</strong></li>
                                <li class="mb-2 small text-light ps-4">Escrituración, registro y legalización de documentos</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="{{ route('contact') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-handshake me-2"></i>Consultar Ahora
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4 text-center">
                <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Servicios Jurídicos FyC" 
                     class="img-fluid rounded-3 shadow-lg mb-4" 
                     style="max-height: 400px; object-fit: cover;">
                <h4 class="text-warning">Respaldo Legal Especializado</h4>
                <p class="text-light">Solucionamos conflictos de propiedad, liberamos gravámenes y brindamos asesoría jurídica integral para transacciones inmobiliarias seguras.</p>
                
                <div class="mt-4 p-3 bg-success bg-opacity-20 rounded-3">
                    <h6 class="text-success fw-bold mb-2">
                        <i class="fas fa-award me-2"></i>Experiencia Comprobada
                    </h6>
                    <div class="row text-center">
                        <div class="col-4">
                            <i class="fas fa-users text-warning fa-2x mb-1"></i>
                            <small class="text-light d-block"><strong>Amplia</strong><br>Experiencia</small>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-clock text-warning fa-2x mb-1"></i>
                            <small class="text-light d-block"><strong>Trayectoria</strong><br>Comprobada</small>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-shield-alt text-warning fa-2x mb-1"></i>
                            <small class="text-light d-block"><strong>Total</strong><br>Confianza</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 
CALCULADORA DE GASTOS NOTARIALES
- Solo visible en la página de inicio
- Calculadora interactiva con normativa 2025
- Campos: valor de venta, costo de adquisición, vivienda principal
- Cálculos automáticos: retención, registro, ganancia ocasional, honorarios
- Tarifas escalonadas según UVT 2025
- Resultados detallados con desglose completo
- Información educativa sobre cada concepto
- Diseño en 2 columnas: calculadora + guía
- JavaScript integrado para cálculos en tiempo real
--}}
@if(App\Models\SiteSetting::getBool('calculator_enabled', true))
<!-- Notarial Calculator Section -->
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-dark mb-3">
                <i class="fas fa-calculator text-success me-3"></i>{{ App\Models\SiteSetting::get('calculator_title', 'Calculadora de Gastos Notariales Quindío') }}
            </h2>
            <p class="lead text-muted">{{ App\Models\SiteSetting::get('calculator_description', 'Calcula los costos notariales para compra y venta de propiedades en Armenia, Calarcá, Montenegro y todo el Quindío. Normativa vigente 2025.') }}</p>
        </div>
        
        <div class="row align-items-stretch">
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="card-body p-4 text-white d-flex flex-column">
                        <div class="text-center mb-4">
                            <i class="fas fa-file-invoice-dollar fa-3x mb-3 text-warning"></i>
                            <h4 class="fw-bold">Calculadora Inteligente</h4>
                            <p class="mb-0">Resultados precisos basados en normativa 2025</p>
                        </div>
                        
                        <form id="notarialCalculator">
                            <div class="mb-3">
                                <label for="propertyValue" class="form-label fw-bold text-white">
                                    <i class="fas fa-home me-2"></i>Valor de Venta de la Propiedad
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-warning text-dark fw-bold">$</span>
                                    <input type="text" class="form-control border-0 shadow-sm price-input" id="propertyValue" 
                                           placeholder="Ej: 500.000.000" min="1000000" required 
                                           style="font-size: 1.1rem; font-weight: 500;">
                                </div>
                                <small class="text-light"><i class="fas fa-info-circle me-1"></i>Valor por el cual se vende la propiedad</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="acquisitionCost" class="form-label fw-bold text-white">
                                    <i class="fas fa-tag me-2"></i>Costo de Adquisición (Opcional)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-warning text-dark fw-bold">$</span>
                                    <input type="text" class="form-control border-0 shadow-sm price-input" id="acquisitionCost" 
                                           placeholder="Ej: 300.000.000" min="0" 
                                           style="font-size: 1.1rem; font-weight: 500;">
                                </div>
                                <small class="text-light"><i class="fas fa-info-circle me-1"></i>Valor de compra original (para ganancia ocasional)</small>
                            </div>
                            
                            <div class="mb-4">
                                <div class="bg-white bg-opacity-20 rounded-3 p-3">
                                    <div class="d-flex align-items-start">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" id="isMainResidence" style="transform: scale(1.3);">
                                        </div>
                                        <div class="flex-grow-1">
                                            <label class="form-check-label fw-bold text-white d-block" for="isMainResidence">
                                                <i class="fas fa-house-user me-2 text-warning"></i>Es mi vivienda principal
                                            </label>
                                            <small class="text-light d-block mt-1">
                                                <i class="fas fa-info-circle me-1"></i>Vivo aquí hace más de 2 años
                                            </small>
                                            <div class="mt-2 p-2 bg-success bg-opacity-25 rounded-2">
                                                <small class="text-white">
                                                    <i class="fas fa-check-circle text-success me-1"></i>
                                                    <strong>Beneficio:</strong> Sin ganancia ocasional (ahorro hasta 10%)
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="button" class="btn btn-warning btn-lg w-100 fw-bold shadow-lg" 
                                    onclick="calculateNotarialCosts()" 
                                    style="font-size: 1.2rem; padding: 15px;">
                                <i class="fas fa-calculator me-2"></i>Calcular Gastos Notariales
                            </button>
                        </form>
                        
                        <!-- Información sobre la importancia de la calculadora -->
                        <div class="mt-auto">
                            <div class="bg-dark bg-opacity-25 rounded-3 p-3 mb-3">
                                <h6 class="text-warning fw-bold mb-3">
                                    <i class="fas fa-lightbulb me-2"></i>¿Por qué usar esta calculadora?
                                </h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-shield-alt text-warning me-2"></i>
                                            <small class="text-white"><strong>Evita sorpresas</strong></small>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-piggy-bank text-warning me-2"></i>
                                            <small class="text-white"><strong>Planifica presupuesto</strong></small>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-handshake text-warning me-2"></i>
                                            <small class="text-white"><strong>Negocia mejor</strong></small>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-clock text-warning me-2"></i>
                                            <small class="text-white"><strong>Ahorra tiempo</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-warning bg-opacity-20 rounded-3 p-3 text-center">
                                <h6 class="text-white fw-bold mb-2">
                                    <i class="fas fa-star text-warning me-2"></i>Cálculos Precisos 2025
                                </h6>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <i class="fas fa-chart-pie text-warning fa-lg mb-1"></i>
                                        <p class="small text-white mb-0"><strong>Desglose</strong><br><small>detallado</small></p>
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-calculator text-warning fa-lg mb-1"></i>
                                        <p class="small text-white mb-0"><strong>Normativa</strong><br><small>vigente</small></p>
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-file-pdf text-warning fa-lg mb-1"></i>
                                        <p class="small text-white mb-0"><strong>Resultados</strong><br><small>instantáneos</small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="calculatorResult" class="mt-4" style="display: none;">
                            <div class="card border-0 shadow-lg bg-white">
                                <div class="card-header bg-dark text-white text-center py-3">
                                    <h5 class="mb-0 fw-bold">
                                        <i class="fas fa-file-invoice-dollar me-2 text-warning"></i>
                                        Preliquidación de Gastos Notariales
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row mb-3 p-2 bg-light rounded-3">
                                        <div class="col-7">
                                            <i class="fas fa-percentage text-danger me-2"></i>
                                            <strong>1. Retención en la Fuente (1%)</strong>
                                        </div>
                                        <div class="col-5 text-end fw-bold text-success" id="withholdingTax" style="font-size: 0.9rem; word-break: break-all;">$0</div>
                                    </div>
                                    <div class="row mb-3 p-2">
                                        <div class="col-7">
                                            <i class="fas fa-file-contract text-warning me-2"></i>
                                            <strong>2. Impuesto de Registro (1%)</strong>
                                        </div>
                                        <div class="col-5 text-end fw-bold text-success" id="registryTax" style="font-size: 0.9rem; word-break: break-all;">$0</div>
                                    </div>
                                    <div class="row mb-3 p-2 bg-light rounded-3">
                                        <div class="col-7">
                                            <i class="fas fa-chart-line text-info me-2"></i>
                                            <strong>3. Ganancia Ocasional (10%)</strong>
                                        </div>
                                        <div class="col-5 text-end fw-bold text-success" id="occasionalGain" style="font-size: 0.9rem; word-break: break-all;">$0</div>
                                    </div>
                                    <div class="row mb-3 p-2">
                                        <div class="col-7">
                                            <i class="fas fa-stamp text-primary me-2"></i>
                                            <strong>4. Honorarios Notariales</strong>
                                        </div>
                                        <div class="col-5 text-end fw-bold text-success" id="notarialFees" style="font-size: 0.9rem; word-break: break-all;">$0</div>
                                    </div>
                                    <div class="row mb-4 p-2 bg-light rounded-3">
                                        <div class="col-7">
                                            <i class="fas fa-clipboard-list text-secondary me-2"></i>
                                            <strong>5. Derechos de Inscripción (0.3%)</strong>
                                        </div>
                                        <div class="col-5 text-end fw-bold text-success" id="inscriptionRights" style="font-size: 0.9rem; word-break: break-all;">$0</div>
                                    </div>
                                    
                                    <div class="border-top pt-3">
                                        <div class="p-3 bg-success bg-opacity-10 rounded-3 text-center">
                                            <h5 class="mb-2 text-success fw-bold">
                                                <i class="fas fa-calculator me-2"></i>TOTAL APROXIMADO
                                            </h5>
                                            <h3 class="mb-0 text-success fw-bold" id="totalCost" style="font-size: 1.8rem; word-break: break-all;">$0</h3>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 p-3 bg-warning bg-opacity-10 rounded-3 border border-warning">
                                        <div class="d-flex align-items-start">
                                            <i class="fas fa-exclamation-triangle text-warning me-2 mt-1"></i>
                                            <div>
                                                <strong class="text-warning">Importante:</strong>
                                                <small class="text-muted d-block mt-1">
                                                    Cálculos basados en normativa vigente 2025. Los valores son aproximados y pueden variar según la notaría y circunstancias específicas.
                                                    <br><strong>UVT 2025:</strong> $47,931 COP
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="mb-0 fw-bold">
                            <i class="fas fa-info-circle text-warning me-2"></i>Guía de Gastos Notariales
                        </h4>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-4 p-3 border-start border-danger border-4 bg-light">
                            <h6 class="fw-bold text-danger mb-2">
                                <i class="fas fa-percentage me-2"></i>1. Retención en la Fuente (1%)
                            </h6>
                            <p class="text-muted small mb-0">Retención obligatoria que el comprador aplica al vendedor. Es declarable en la DIAN.</p>
                        </div>
                        
                        <div class="mb-4 p-3 border-start border-warning border-4 bg-light">
                            <h6 class="fw-bold text-warning mb-2">
                                <i class="fas fa-file-contract me-2"></i>2. Impuesto de Registro (1%)
                            </h6>
                            <p class="text-muted small mb-0">Tributo pagado al registrar la escritura en la Oficina de Registro de Instrumentos Públicos.</p>
                        </div>
                        
                        <div class="mb-4 p-3 border-start border-info border-4 bg-light">
                            <h6 class="fw-bold text-info mb-2">
                                <i class="fas fa-chart-line me-2"></i>3. Ganancia Ocasional (10%)
                            </h6>
                            <p class="text-muted small mb-0">Impuesto sobre la utilidad del vendedor. No aplica para vivienda principal con +2 años.</p>
                        </div>
                        
                        <div class="mb-4 p-3 border-start border-primary border-4 bg-light">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="fas fa-stamp me-2"></i>4. Honorarios Notariales
                            </h6>
                            <p class="text-muted small mb-0">Pago al notario por elaborar la escritura. Tarifa escalonada según Decreto 0190 de 2019.</p>
                        </div>
                        
                        <div class="mb-4 p-3 border-start border-secondary border-4 bg-light">
                            <h6 class="fw-bold text-secondary mb-2">
                                <i class="fas fa-clipboard-list me-2"></i>5. Derechos de Inscripción (0.3%)
                            </h6>
                            <p class="text-muted small mb-0">Costo por inscribir el documento en el Registro Público.</p>
                        </div>
                        
                        <div class="mt-auto">
                            <div class="alert alert-success border-0 shadow-sm mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-tie fa-2x text-success me-3"></i>
                                    <div>
                                        <h6 class="fw-bold text-success mb-1">¿Necesitas asesoría especializada?</h6>
                                        <p class="small mb-2">Nuestros expertos pueden ayudarte con una cotización exacta y asesoría legal completa.</p>
                                        <a href="{{ route('contact') }}" class="btn btn-success btn-sm fw-bold">
                                            <i class="fas fa-phone me-1"></i>Contactar Asesor Jurídico
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-light p-3 rounded-3 text-center">
                                <h6 class="text-dark fw-bold mb-2">
                                    <i class="fas fa-award text-warning me-2"></i>Respaldo Profesional
                                </h6>
                                <div class="row">
                                    <div class="col-4 text-center">
                                        <i class="fas fa-certificate text-success fa-2x mb-1"></i>
                                        <p class="small text-muted mb-0"><strong>Confianza</strong><br>Garantizada</p>
                                    </div>
                                    <div class="col-4 text-center">
                                        <i class="fas fa-users text-primary fa-2x mb-1"></i>
                                        <p class="small text-muted mb-0"><strong>Equipo</strong><br>Especializado</p>
                                    </div>
                                    <div class="col-4 text-center">
                                        <i class="fas fa-clock text-warning fa-2x mb-1"></i>
                                        <p class="small text-muted mb-0"><strong>24/7</strong><br>Disponible</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Banner de Servicios de Cobranza -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <a href="{{ route('cobranza') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="card-body p-4 text-white">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center mb-3 mb-md-0">
                                    <i class="fas fa-building fa-4x text-warning"></i>
                                </div>
                                <div class="col-md-8">
                                    <h3 class="fw-bold mb-2">Servicios de Cobranza</h3>
                                    <p class="mb-0 fs-5">Le ayudamos a recuperar su cartera de forma profesional. Haga clic para saber más.</p>
                                </div>
                                <div class="col-md-2 text-center">
                                    <i class="fas fa-arrow-right fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endif
<!-- Panel flotante de comparación -->
<div id="comparisonPanel" class="position-fixed" style="bottom: 20px; left: 20px; z-index: 1000; display: none;">
    <div class="card shadow">
        <div class="card-body">
            <h6><i class="fas fa-balance-scale me-2"></i>Comparar (<span id="compareCount">0</span>/3)</h6>
            <div id="compareList"></div>
            <button class="btn btn-primary btn-sm w-100 mt-2" onclick="compareProperties()" disabled id="compareBtn">
                Comparar Propiedades
            </button>
        </div>
    </div>
</div>

<script>
let compareList = [];

function toggleComparison(propertyId) {
    const btn = document.getElementById(`compare-${propertyId}`);
    const index = compareList.indexOf(propertyId);
    
    if (index > -1) {
        compareList.splice(index, 1);
        btn.classList.remove('btn-warning');
        btn.classList.add('btn-outline-secondary');
    } else {
        if (compareList.length >= 3) {
            alert('Máximo 3 propiedades para comparar');
            return;
        }
        compareList.push(propertyId);
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-warning');
    }
    
    updateComparisonPanel();
}

function updateComparisonPanel() {
    const panel = document.getElementById('comparisonPanel');
    const count = document.getElementById('compareCount');
    const compareBtn = document.getElementById('compareBtn');
    
    count.textContent = compareList.length;
    
    if (compareList.length > 0) {
        panel.style.display = 'block';
        compareBtn.disabled = compareList.length < 2;
    } else {
        panel.style.display = 'none';
    }
}

function compareProperties() {
    if (compareList.length < 2) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/compare';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
    form.appendChild(csrfToken);
    
    compareList.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'properties[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection