@extends('layouts.public')

@section('title', 'Propiedades en ' . $cityData['name'] . ' Quindío - Casas y Apartamentos en Venta y Arriendo')
@section('description', 'Encuentra las mejores propiedades en ' . $cityData['name'] . ', Quindío. Casas, apartamentos, fincas y lotes en venta y arriendo. ' . $cityData['description'] . '. Venta directa sin intermediarios.')
@section('keywords', 'propiedades ' . $cityData['name'] . ', casas ' . $cityData['name'] . ', apartamentos ' . $cityData['name'] . ', inmobiliaria ' . $cityData['name'] . ', venta ' . $cityData['name'] . ' Quindío, arriendo ' . $cityData['name'])

@section('content')
<!-- Hero Section -->
<section class="hero-section position-relative text-white py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/banner 1.jpg') }}') center center/cover no-repeat; min-height: 400px;">
    <div class="container">
        <div class="row align-items-center" style="min-height: 400px;">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Propiedades en {{ $cityData['name'] }}</h1>
                <p class="lead mb-4">{{ $cityData['description'] }}</p>
                
                <div class="row text-center mb-4">
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-20 rounded p-3">
                            <h3 class="text-warning">{{ $stats['total'] }}</h3>
                            <small>Propiedades Disponibles</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-20 rounded p-3">
                            <h3 class="text-success">{{ $stats['venta'] }}</h3>
                            <small>En Venta</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-20 rounded p-3">
                            <h3 class="text-info">{{ $stats['arriendo'] }}</h3>
                            <small>En Arriendo</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- City Info Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2>¿Por qué invertir en {{ $cityData['name'] }}?</h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h5><i class="fas fa-users text-primary me-2"></i>Población</h5>
                                <p>{{ $cityData['population'] }} habitantes aproximadamente</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h5><i class="fas fa-map-marker-alt text-success me-2"></i>Ubicación</h5>
                                <p>{{ $cityData['description'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h3>Barrios y Sectores de {{ $cityData['name'] }}</h3>
                <div class="row">
                    @foreach($cityData['neighborhoods'] as $neighborhood)
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card border-0 bg-light text-center p-3">
                            <i class="fas fa-map-marker-alt text-primary mb-2"></i>
                            <h6 class="mb-0">{{ $neighborhood }}</h6>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-home fa-2x text-primary mb-2"></i>
                            <h5>Casas</h5>
                            <p class="text-muted small">Desde $80,000,000</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-building fa-2x text-info mb-2"></i>
                            <h5>Apartamentos</h5>
                            <p class="text-muted small">Desde $60,000,000</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-tree fa-2x text-success mb-2"></i>
                            <h5>Fincas</h5>
                            <p class="text-muted small">Desde $150,000,000</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Properties Section -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Propiedades Disponibles en {{ $cityData['name'] }}</h2>
        
        @if($properties->count() > 0)
            <div class="row">
                @foreach($properties as $property)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card property-card h-100 shadow-sm">
                        @if($property->images && count($property->images) > 0)
                            <img src="{{ asset('storage/' . $property->images[0]) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-home fa-3x text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $property->title }}</h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ $property->neighborhood ?? $property->location }}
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
                                
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-primary w-100">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            {{ $properties->links() }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-home fa-3x text-muted mb-3"></i>
                <h4>Próximamente propiedades en {{ $cityData['name'] }}</h4>
                <p class="text-muted">Estamos trabajando para traerte las mejores opciones</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Contactar Asesor</a>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h2>¿Tienes una propiedad en {{ $cityData['name'] }}?</h2>
        <p class="lead">Consígnala con nosotros y llega a más compradores</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('client-property.create') }}" class="btn btn-success btn-lg">
                <i class="fas fa-upload me-2"></i>Publicar mi Propiedad
            </a>
            <a href="https://wa.me/573164088777?text=Hola, quiero información sobre propiedades en {{ $cityData['name'] }}" class="btn btn-outline-light btn-lg">
                <i class="fab fa-whatsapp me-2"></i>WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection