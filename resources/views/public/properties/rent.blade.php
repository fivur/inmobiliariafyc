@extends('layouts.public')

@section('title', 'Propiedades en Arriendo - Quindío | Armenia, Calarcá, Montenegro')

@push('head')
<link rel="preload" href="{{ asset('images/propiedades en arriendo.jpg') }}" as="image">
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background-image: url('{{ asset('images/propiedades en arriendo.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 450px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center" style="min-height: 450px;">
            <div class="col-lg-6">
                <div class="text-white">
                    <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.7);">
                        Propiedades en Arriendo
                    </h1>
                    <p class="lead mb-4 fs-4" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.7);">
                        Encuentra el lugar perfecto para vivir en el Quindío
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="fas fa-key me-2"></i>{{ $properties->total() }} Disponibles
                        </span>
                        <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                            <i class="fas fa-calendar-alt me-2"></i>Arriendo Inmediato
                        </span>
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="fas fa-handshake me-2"></i>Sin Intermediarios
                        </span>
                    </div>
                    <a href="#propiedades" class="btn btn-primary btn-lg px-4 py-3">
                        <i class="fas fa-search me-2"></i>Ver Propiedades
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Espacio para que la imagen se vea completa -->
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-5 bg-light" id="propiedades">
    <div class="container">
        <div class="search-form">
            <div class="text-center mb-4">
                <h3 class="text-dark fw-bold mb-2">
                    <i class="fas fa-search text-primary me-2"></i>Filtra Propiedades en Arriendo
                </h3>
                <p class="text-muted">Encuentra tu próximo hogar</p>
            </div>
            
            <form method="GET" action="{{ route('properties.rent') }}">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-map-marker-alt me-1"></i>Ciudad
                        </label>
                        <select class="form-select" name="search">
                            <option value="">Todas las ciudades</option>
                            <option value="Armenia" {{ request('search') == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                            <option value="Calarcá" {{ request('search') == 'Calarcá' ? 'selected' : '' }}>Calarcá</option>
                            <option value="Circasia" {{ request('search') == 'Circasia' ? 'selected' : '' }}>Circasia</option>
                            <option value="Córdoba" {{ request('search') == 'Córdoba' ? 'selected' : '' }}>Córdoba</option>
                            <option value="Filandia" {{ request('search') == 'Filandia' ? 'selected' : '' }}>Filandia</option>
                            <option value="Génova" {{ request('search') == 'Génova' ? 'selected' : '' }}>Génova</option>
                            <option value="La Tebaida" {{ request('search') == 'La Tebaida' ? 'selected' : '' }}>La Tebaida</option>
                            <option value="Montenegro" {{ request('search') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                            <option value="Pijao" {{ request('search') == 'Pijao' ? 'selected' : '' }}>Pijao</option>
                            <option value="Quimbaya" {{ request('search') == 'Quimbaya' ? 'selected' : '' }}>Quimbaya</option>
                            <option value="Salento" {{ request('search') == 'Salento' ? 'selected' : '' }}>Salento</option>
                            <option value="Buenavista" {{ request('search') == 'Buenavista' ? 'selected' : '' }}>Buenavista</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-dollar-sign me-1"></i>Precio Mín.
                        </label>
                        <input type="text" class="form-control price-input" name="min_price" placeholder="Ej: 500.000" value="{{ request('min_price') }}">
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-dollar-sign me-1"></i>Precio Máx.
                        </label>
                        <input type="text" class="form-control price-input" name="max_price" placeholder="Ej: 5.000.000" value="{{ request('max_price') }}">
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-bed me-1"></i>Habitaciones
                        </label>
                        <select class="form-select" name="bedrooms">
                            <option value="">Cualquier cantidad</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ request('bedrooms') == $i ? 'selected' : '' }}>{{ $i }}{{ $i == 5 ? '+' : '' }} habitación{{ $i > 1 ? 'es' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-bath me-1"></i>Baños
                        </label>
                        <select class="form-select" name="bathrooms">
                            <option value="">Cualquier cantidad</option>
                            @for($i = 1; $i <= 4; $i++)
                                <option value="{{ $i }}" {{ request('bathrooms') == $i ? 'selected' : '' }}>{{ $i }}{{ $i == 4 ? '+' : '' }} baño{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="col-lg-1 col-md-6">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100 fw-bold" style="height: 38px;">
                            <i class="fas fa-search me-1"></i>Buscar
                        </button>
                    </div>
                </div>
                
                @if(request()->hasAny(['search', 'min_price', 'max_price', 'bedrooms', 'bathrooms']))
                    <div class="text-center mt-3">
                        <a href="{{ route('properties.rent') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>Limpiar Filtros
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</section>

<!-- Properties Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2>Propiedades en Arriendo</h2>
                <p class="text-muted">{{ $properties->total() }} propiedades disponibles para arriendo</p>
            </div>
            <div class="col-md-6 text-end">
                @if(request()->hasAny(['search', 'min_price', 'max_price', 'bedrooms', 'bathrooms']))
                    <a href="{{ route('properties.rent') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Limpiar filtros
                    </a>
                @endif
            </div>
        </div>

        @if($properties->total() > 0)
            <div class="row">
                @foreach($properties as $property)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <article class="card property-card h-100 shadow-sm">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ asset('storage/' . $property->images[0]) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 250px; object-fit: cover;">
                            @elseif($property->image)
                                <img src="{{ asset('storage/' . $property->image) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 250px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-home fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-primary mb-2">ARRIENDO</span>
                                    @if($property->admin_fee)
                                        <span class="badge bg-info">+ Admin: ${{ number_format($property->admin_fee, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                                
                                <h3 class="card-title h5">{{ $property->title }}</h3>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $property->location }}, Quindío
                                    @if($property->neighborhood)
                                        <br><small>{{ $property->neighborhood }}</small>
                                    @endif
                                </p>
                                
                                <div class="row text-center mb-3">
                                    @if($property->bedrooms)
                                    <div class="col-4">
                                        <small class="text-muted">Habitaciones</small>
                                        <div><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }}</div>
                                    </div>
                                    @endif
                                    @if($property->bathrooms)
                                    <div class="col-4">
                                        <small class="text-muted">Baños</small>
                                        <div><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }}</div>
                                    </div>
                                    @endif
                                    @if($property->area)
                                    <div class="col-4">
                                        <small class="text-muted">Área</small>
                                        <div><i class="fas fa-ruler-combined me-1"></i>{{ $property->area }}m²</div>
                                    </div>
                                    @endif
                                </div>
                                
                                @if($property->furnished || $property->pets_allowed || $property->parking)
                                <div class="mb-3">
                                    @if($property->furnished)
                                        <span class="badge bg-success me-1"><i class="fas fa-couch me-1"></i>Amoblado</span>
                                    @endif
                                    @if($property->pets_allowed)
                                        <span class="badge bg-warning text-dark me-1"><i class="fas fa-paw me-1"></i>Mascotas OK</span>
                                    @endif
                                    @if($property->parking)
                                        <span class="badge bg-secondary me-1"><i class="fas fa-car me-1"></i>Parqueadero</span>
                                    @endif
                                </div>
                                @endif
                                
                                <p class="card-text">{{ Str::limit($property->description, 100) }}</p>
                                
                                <div class="mt-auto">
                                    <div class="text-center mb-3">
                                        <h4 class="text-primary mb-1">${{ number_format($property->rent_price ?? $property->price, 0, ',', '.') }}/mes</h4>
                                        @if($property->admin_fee)
                                            <small class="text-muted">+ Administración: ${{ number_format($property->admin_fee, 0, ',', '.') }}</small>
                                        @endif
                                    </div>
                                    <a href="{{ route('properties.show', $property) }}" class="btn btn-primary w-100">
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
                <h3>No se encontraron propiedades en arriendo</h3>
                <p class="text-muted">Intenta ajustar tus filtros de búsqueda</p>
                <a href="{{ route('properties.rent') }}" class="btn btn-primary">Ver todas las propiedades en arriendo</a>
            </div>
        @endif
    </div>
</section>

<!-- Info Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h3 class="mb-4">¿Por qué elegir nuestras propiedades en arriendo?</h3>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="p-3">
                            <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                            <h5>Sin Intermediarios</h5>
                            <p class="text-muted">Trato directo con propietarios</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3">
                            <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                            <h5>Asesoría Legal</h5>
                            <p class="text-muted">Contratos seguros y respaldados</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3">
                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                            <h5>Disponibilidad Inmediata</h5>
                            <p class="text-muted">Propiedades listas para habitar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Formatear campos de precio con puntos de miles
document.addEventListener('DOMContentLoaded', function() {
    const priceInputs = document.querySelectorAll('.price-input');
    
    priceInputs.forEach(input => {
        // Formatear al cargar si ya tiene valor
        if (input.value) {
            input.value = formatNumber(input.value);
        }
        
        // Formatear mientras se escribe
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // Solo números
            e.target.value = formatNumber(value);
        });
        
        // Limpiar formato al enviar formulario
        input.closest('form').addEventListener('submit', function() {
            input.value = input.value.replace(/\./g, '');
        });
    });
    
    function formatNumber(num) {
        if (!num) return '';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
});
</script>
@endsection