@extends('layouts.public')

@section('title', 'Propiedades en Venta - Quindío | Armenia, Calarcá, Montenegro')

@push('head')
<link rel="preload" href="{{ asset('images/propiedades en venta.jpg') }}" as="image">
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background-image: url('{{ asset('images/propiedades en venta.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 400px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row justify-content-center align-items-center" style="min-height: 400px;">
            <div class="col-lg-8 text-center text-white">
                <h1 class="display-3 fw-bold mb-4">Propiedades en Venta</h1>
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
                    <i class="fas fa-search text-success me-2"></i>Filtra Propiedades en Venta
                </h3>
                <p class="text-muted">Encuentra exactamente lo que buscas</p>
            </div>
            
            <form method="GET" action="{{ route('properties.sale') }}">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold text-success">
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
                        <label class="form-label fw-bold text-success">
                            <i class="fas fa-dollar-sign me-1"></i>Precio Mín.
                        </label>
                        <input type="text" class="form-control price-input" name="min_price" placeholder="Ej: 100.000.000" value="{{ request('min_price') }}">
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-success">
                            <i class="fas fa-dollar-sign me-1"></i>Precio Máx.
                        </label>
                        <input type="text" class="form-control price-input" name="max_price" placeholder="Ej: 1.000.000.000" value="{{ request('max_price') }}">
                    </div>
                    
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-success">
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
                        <label class="form-label fw-bold text-success">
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
                        <button type="submit" class="btn btn-success w-100 fw-bold" style="height: 38px;">
                            <i class="fas fa-search me-1"></i>Buscar
                        </button>
                    </div>
                </div>
                
                @if(request()->hasAny(['search', 'min_price', 'max_price', 'bedrooms', 'bathrooms']))
                    <div class="text-center mt-3">
                        <a href="{{ route('properties.sale') }}" class="btn btn-outline-secondary btn-sm">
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
                <h2>Propiedades en Venta</h2>
                <p class="text-muted">{{ $properties->total() }} propiedades encontradas</p>
            </div>
            <div class="col-md-6 text-end">
                @if(request()->hasAny(['search', 'min_price', 'max_price', 'bedrooms', 'bathrooms']))
                    <a href="{{ route('properties.sale') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Limpiar filtros
                    </a>
                @endif
            </div>
        </div>

        @if($properties->total() > 0)
            <div class="row">
                @foreach($properties as $property)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <article class="card property-card h-100">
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
                                <h3 class="card-title h5">{{ $property->title }}</h3>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $property->location }}, Quindío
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
                                
                                <p class="card-text">{{ Str::limit($property->description, 100) }}</p>
                                
                                <div class="mt-auto">
                                    @if($property->modality === 'arriendo y venta')
                                        <div class="text-center mb-2">
                                            <h5 class="text-primary mb-1">Venta: ${{ number_format($property->price, 0, ',', '.') }}</h5>
                                            <h6 class="text-info mb-0">También en arriendo: ${{ number_format($property->rent_price, 0, ',', '.') }}/mes</h6>
                                            <span class="badge bg-success mt-1">VENTA Y ARRIENDO</span>
                                        </div>
                                    @else
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="text-primary mb-0">${{ number_format($property->price, 0, ',', '.') }}</h4>
                                            <span class="badge bg-success">VENTA</span>
                                        </div>
                                    @endif
                                    <a href="{{ route('properties.show', $property) }}" class="btn btn-primary w-100 mt-3">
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
                <h3>No se encontraron propiedades en venta</h3>
                <p class="text-muted">Intenta ajustar tus filtros de búsqueda</p>
                <a href="{{ route('properties.sale') }}" class="btn btn-primary">Ver todas las propiedades en venta</a>
            </div>
        @endif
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