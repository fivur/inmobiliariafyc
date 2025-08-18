@extends('layouts.public')

@section('title', $property->title . ' - Inmobiliaria FYC')
@section('description', Str::limit($property->description, 160))

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show m-3" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container py-5">


    <div class="row">
        <!-- Property Image -->
        <div class="col-lg-8">
            @if($property->images && count($property->images) > 0)
                <div id="propertyCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner rounded">
                        @foreach(($property->images ?? []) as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="position-relative">
                                    <img src="{{ asset('storage/' . $image) }}" class="d-block w-100" alt="{{ $property->title }}" style="height: 400px; object-fit: cover; cursor: pointer;" onclick="openImageGallery({{ $index }})">
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <button class="btn btn-dark btn-sm rounded-circle" onclick="openImageGallery({{ $index }})" title="Ampliar imagen">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(count($property->images ?? []) > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @elseif($property->image)
                <img src="{{ asset('storage/' . $property->image) }}" class="img-fluid rounded mb-4" alt="{{ $property->title }}" style="width: 100%; height: 400px; object-fit: cover;">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-4" style="height: 400px;">
                    <i class="fas fa-home fa-5x text-muted"></i>
                </div>
            @endif

            <!-- Multimedia Section -->
            @if($property->video || $property->panoramic || ($property->blueprints && count($property->blueprints) > 0))
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-play-circle text-primary me-2"></i>Multimedia
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($property->video)
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary mb-2">
                                <i class="fas fa-video me-2"></i>Video de la Propiedad
                            </h6>
                            <div class="ratio ratio-16x9">
                                <video controls class="rounded">
                                    <source src="{{ asset('storage/' . $property->video) }}" type="video/mp4">
                                    Tu navegador no soporta videos HTML5.
                                </video>
                            </div>
                        </div>
                        @endif
                        
                        @if($property->panoramic)
                        <div class="col-md-6 mb-3">
                            <h6 class="text-success mb-2">
                                <i class="fas fa-globe me-2"></i>Vista Panorámica
                            </h6>
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $property->panoramic) }}" 
                                     class="img-fluid rounded" 
                                     alt="Vista panorámica de {{ $property->title }}" 
                                     style="height: 200px; width: 100%; object-fit: cover; cursor: pointer;"
                                     onclick="openPanoramicModal('{{ asset('storage/' . $property->panoramic) }}')">
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <i class="fas fa-expand-arrows-alt fa-2x text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.7);"></i>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    @if($property->blueprints && count($property->blueprints) > 0)
                    <div class="mt-3">
                        <h6 class="text-warning mb-3">
                            <i class="fas fa-drafting-compass me-2"></i>Planos y Diseños
                        </h6>
                        <div class="row">
                            @foreach($property->blueprints as $index => $blueprint)
                            <div class="col-md-4 col-sm-6 mb-3">
                                <div class="card border-0 shadow-sm">
                                    @if(Str::endsWith($blueprint, '.pdf'))
                                        <div class="card-body text-center p-3">
                                            <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                            <h6 class="card-title small">Plano {{ $index + 1 }}</h6>
                                            <a href="{{ asset('storage/' . $blueprint) }}" 
                                               target="_blank" 
                                               class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-download me-1"></i>Ver PDF
                                            </a>
                                        </div>
                                    @else
                                        <img src="{{ asset('storage/' . $blueprint) }}" 
                                             class="card-img-top" 
                                             alt="Plano {{ $index + 1 }}" 
                                             style="height: 150px; object-fit: cover; cursor: pointer;"
                                             onclick="openImageModal('{{ asset('storage/' . $blueprint) }}', 'Plano {{ $index + 1 }}')">
                                        <div class="card-body p-2 text-center">
                                            <small class="text-muted">Plano {{ $index + 1 }}</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Property Details -->
            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="card-title h2">{{ $property->title }}</h1>
                    <p class="text-muted mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>{{ $property->location }}
                    </p>
                    
                    <div class="row mb-4">
                        <div class="col-md-3 col-6 text-center border-end">
                            <div class="h4 text-primary"><i class="fas fa-bed"></i></div>
                            <div class="fw-bold">{{ $property->bedrooms }}</div>
                            <small class="text-muted">Habitaciones</small>
                        </div>
                        <div class="col-md-3 col-6 text-center border-end">
                            <div class="h4 text-primary"><i class="fas fa-bath"></i></div>
                            <div class="fw-bold">{{ $property->bathrooms }}</div>
                            <small class="text-muted">Baños</small>
                        </div>
                        <div class="col-md-3 col-6 text-center border-end">
                            <div class="h4 text-primary"><i class="fas fa-ruler-combined"></i></div>
                            <div class="fw-bold">{{ $property->area }}</div>
                            <small class="text-muted">m² construidos</small>
                        </div>
                        <div class="col-md-3 col-6 text-center">
                            <div class="h4 text-primary"><i class="fas fa-car"></i></div>
                            <div class="fw-bold">{{ $property->garage ?? 0 }}</div>
                            <small class="text-muted">Garajes</small>
                        </div>
                    </div>

                    <h3>Descripción</h3>
                    <p class="lead">{{ $property->description }}</p>
                </div>
            </div>

            <!-- Additional Features -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0">Características Adicionales</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-utensils text-primary me-2"></i>Cocinas: {{ $property->kitchens }}</li>
                                <li><i class="fas fa-couch text-primary me-2"></i>Salas: {{ $property->living_rooms }}</li>
                                <li><i class="fas fa-chair text-primary me-2"></i>Comedores: {{ $property->dining_rooms }}</li>
                                <li><i class="fas fa-toilet text-primary me-2"></i>Baños de visita: {{ $property->toilets }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-building text-primary me-2"></i>Balcones: {{ $property->balconies }}</li>
                                <li><i class="fas fa-home text-primary me-2"></i>Terrazas: {{ $property->terraces }}</li>
                                @if($property->gardens)
                                    <li><i class="fas fa-seedling text-primary me-2"></i>Jardines: {{ $property->gardens }}</li>
                                @endif
                                @if($property->swimming_pools)
                                    <li><i class="fas fa-swimming-pool text-primary me-2"></i>Piscinas: {{ $property->swimming_pools }}</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    
                    @if($property->construction_year || $property->renovation_year || $property->floors)
                        <hr>
                        <div class="row">
                            @if($property->construction_year)
                                <div class="col-md-4">
                                    <strong>Año de construcción:</strong> {{ $property->construction_year }}
                                </div>
                            @endif
                            @if($property->renovation_year)
                                <div class="col-md-4">
                                    <strong>Año de renovación:</strong> {{ $property->renovation_year }}
                                </div>
                            @endif
                            @if($property->floors)
                                <div class="col-md-4">
                                    <strong>Número de pisos:</strong> {{ $property->floors }}
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Price Card -->
            <div class="card mb-4 border-primary">
                <div class="card-body text-center">
                    @if($property->modality === 'arriendo y venta')
                        <div class="mb-3">
                            <h3 class="text-primary mb-1">Venta: ${{ number_format($property->price, 0, ',', '.') }}</h3>
                            <h3 class="text-info mb-2">Arriendo: ${{ number_format($property->rent_price, 0, ',', '.') }}/mes</h3>
                        </div>
                    @elseif($property->modality === 'arriendo')
                        <h2 class="text-info mb-3">${{ number_format($property->rent_price ?? $property->price, 0, ',', '.') }}/mes</h2>
                    @else
                        <h2 class="text-primary mb-3">${{ number_format($property->price, 0, ',', '.') }}</h2>
                    @endif
                    <span class="badge bg-secondary fs-6 mb-3">{{ ucfirst($property->modality) }}</span>
                    
                    <!-- Contact Buttons -->
                    <div class="d-grid gap-2">
                        <a href="https://wa.me/573164088777?text=Hola, estoy interesado en la propiedad: {{ urlencode($property->title) }} - Código: FYC-{{ str_pad($property->id, 4, '0', STR_PAD_LEFT) }}. ¿Podrían darme más información?" 
                           class="btn btn-success btn-lg" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Contactar por WhatsApp
                        </a>
                        <a href="tel:+573164088777" class="btn btn-primary">
                            <i class="fas fa-phone me-2"></i>Llamar ahora
                        </a>
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#contactModal">
                            <i class="fas fa-envelope me-2"></i>Enviar email
                        </button>
                        
                        <button type="button" class="btn btn-outline-warning" onclick="toggleFavorite({{ $property->id }})" id="favoriteBtn">
                            <i class="fas fa-heart me-2"></i>Agregar a Favoritos
                        </button>
                    </div>
                </div>
            </div>

            <!-- Property Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Información de la Propiedad</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-6"><strong>Código:</strong></div>
                        <div class="col-6">FYC-{{ str_pad($property->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-6"><strong>Tipo:</strong></div>
                        <div class="col-6">{{ ucfirst($property->type) }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-6"><strong>Estado:</strong></div>
                        <div class="col-6">
                            <span class="badge bg-success">Disponible</span>
                        </div>
                    </div>
                    @if($property->floor)
                        <div class="row mb-2">
                            <div class="col-6"><strong>Piso:</strong></div>
                            <div class="col-6">{{ $property->floor }}</div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-6"><strong>Publicado:</strong></div>
                        <div class="col-6">{{ $property->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Properties -->
    @if($relatedProperties->count() > 0)
        <div class="mt-5">
            <h3 class="mb-4">Propiedades Similares</h3>
            <div class="row">
                @foreach($relatedProperties as $related)
                    <div class="col-md-4 mb-4">
                        <div class="card property-card h-100">
                            @if($related->images && count($related->images) > 0)
                                <img src="{{ asset('storage/' . $related->images[0]) }}" class="card-img-top" alt="{{ $related->title }}" style="height: 200px; object-fit: cover;">
                            @elseif($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top" alt="{{ $related->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-home fa-2x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="card-body">
                                <h6 class="card-title">{{ $related->title }}</h6>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $related->location }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="text-primary mb-0">${{ number_format($related->price, 0, ',', '.') }}</h6>
                                    <a href="{{ route('properties.show', $related) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Modal para imagen panorámica -->
<div class="modal fade" id="panoramicModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-globe me-2"></i>Vista Panorámica - {{ $property->title }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img id="panoramicImage" src="" class="img-fluid w-100" alt="Vista panorámica">
            </div>
        </div>
    </div>
</div>

<!-- Modal para galería de imágenes -->
<div class="modal fade" id="imageGalleryModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">
                    <i class="fas fa-images me-2"></i>Galería de Imágenes - {{ $property->title }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="galleryCarousel" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach(($property->images ?? []) as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
                                    <img src="{{ asset('storage/' . $image) }}" class="img-fluid" alt="{{ $property->title }} - Imagen {{ $index + 1 }}" style="max-height: 80vh; max-width: 100%; object-fit: contain;">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(count($property->images ?? []) > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" style="filter: invert(1);"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" style="filter: invert(1);"></span>
                        </button>
                    @endif
                </div>
                
                <!-- Thumbnails -->
                @if(count($property->images ?? []) > 1)
                <div class="p-3 bg-secondary">
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        @foreach(($property->images ?? []) as $index => $image)
                            <img src="{{ asset('storage/' . $image) }}" 
                                 class="img-thumbnail gallery-thumb {{ $index === 0 ? 'active' : '' }}" 
                                 alt="Miniatura {{ $index + 1 }}" 
                                 style="width: 80px; height: 60px; object-fit: cover; cursor: pointer; opacity: 0.7;" 
                                 onclick="goToSlide({{ $index }})" 
                                 data-index="{{ $index }}">
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer border-0 bg-dark">
                <div class="text-white small">
                    <span id="currentImageNumber">1</span> de {{ count($property->images ?? []) }} imágenes
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para planos -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Plano</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img id="modalImage" src="" class="img-fluid w-100" alt="Plano">
            </div>
        </div>
    </div>
</div>

<!-- Modal de contacto -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-envelope me-2"></i>Consultar sobre esta propiedad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('property.inquiry') }}" method="POST">
                @csrf
                <input type="hidden" name="property_id" value="{{ $property->id }}">
                <input type="hidden" name="property_title" value="{{ $property->title }}">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Propiedad:</strong> {{ $property->title }}<br>
                        <strong>Código:</strong> FYC-{{ str_pad($property->id, 4, '0', STR_PAD_LEFT) }}<br>
                        <strong>Precio:</strong> ${{ number_format($property->price, 0, ',', '.') }}
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre completo *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mensaje</label>
                        <textarea class="form-control" name="message" rows="4" placeholder="Escriba su consulta sobre esta propiedad...">Hola, estoy interesado en esta propiedad. ¿Podrían proporcionarme más información?</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Enviar consulta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para crear alerta -->
<div class="modal fade" id="alertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-bell me-2"></i>Crear Alerta de Propiedades
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="alertForm">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Te notificaremos por email cuando aparezcan propiedades que coincidan con tus criterios.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" name="phone">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ciudad</label>
                            <select class="form-select" name="location">
                                <option value="">Cualquier ciudad</option>
                                <option value="Armenia">Armenia</option>
                                <option value="Calarcá">Calarcá</option>
                                <option value="Montenegro">Montenegro</option>
                                <option value="Circasia">Circasia</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="type">
                                <option value="">Cualquier tipo</option>
                                <option value="casa">Casa</option>
                                <option value="apartamento">Apartamento</option>
                                <option value="finca">Finca</option>
                                <option value="lote">Lote</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Modalidad</label>
                            <select class="form-select" name="modality">
                                <option value="">Venta o Arriendo</option>
                                <option value="venta">Solo Venta</option>
                                <option value="arriendo">Solo Arriendo</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Precio Mínimo</label>
                            <input type="number" class="form-control" name="min_price" placeholder="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Precio Máximo</label>
                            <input type="number" class="form-control" name="max_price" placeholder="Sin límite">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mínimo Habitaciones</label>
                            <select class="form-select" name="min_bedrooms">
                                <option value="">Cualquier cantidad</option>
                                <option value="1">1+</option>
                                <option value="2">2+</option>
                                <option value="3">3+</option>
                                <option value="4">4+</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mínimo Área (m²)</label>
                            <input type="number" class="form-control" name="min_area" placeholder="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-bell me-2"></i>Crear Alerta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Botón flotante para crear alerta -->
<div class="position-fixed" style="bottom: 100px; right: 20px; z-index: 1000;">
    <button class="btn btn-warning rounded-circle" style="width: 60px; height: 60px;" 
            data-bs-toggle="modal" data-bs-target="#alertModal" 
            title="Crear alerta de propiedades">
        <i class="fas fa-bell fa-lg"></i>
    </button>
</div>

<script>
let userEmail = localStorage.getItem('userEmail');
let userName = localStorage.getItem('userName');

function toggleFavorite(propertyId) {
    if (!userEmail) {
        const email = prompt('Ingresa tu email para guardar en favoritos:');
        const name = prompt('Ingresa tu nombre:');
        if (!email || !name) return;
        
        localStorage.setItem('userEmail', email);
        localStorage.setItem('userName', name);
        userEmail = email;
        userName = name;
    }
    
    const btn = document.getElementById('favoriteBtn');
    const isFavorite = btn.classList.contains('btn-warning');
    
    const url = isFavorite ? '/favorites' : '/favorites';
    const method = isFavorite ? 'DELETE' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            email: userEmail,
            name: userName,
            property_id: propertyId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.is_favorite) {
                btn.className = 'btn btn-warning';
                btn.innerHTML = '<i class="fas fa-heart me-2"></i>En Favoritos';
            } else {
                btn.className = 'btn btn-outline-warning';
                btn.innerHTML = '<i class="fas fa-heart me-2"></i>Agregar a Favoritos';
            }
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    });
}

// Manejar formulario de alertas
document.getElementById('alertForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/property-alerts', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('alertModal')).hide();
            this.reset();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al crear la alerta');
    });
});

function openPanoramicModal(imageSrc) {
    document.getElementById('panoramicImage').src = imageSrc;
    new bootstrap.Modal(document.getElementById('panoramicModal')).show();
}

function openImageGallery(startIndex = 0) {
    const modal = new bootstrap.Modal(document.getElementById('imageGalleryModal'));
    modal.show();
    
    // Ir a la imagen seleccionada
    if (startIndex > 0) {
        const carousel = new bootstrap.Carousel(document.getElementById('galleryCarousel'));
        carousel.to(startIndex);
    }
    
    updateImageCounter(startIndex);
    updateActiveThumbnail(startIndex);
}

function goToSlide(index) {
    const carousel = new bootstrap.Carousel(document.getElementById('galleryCarousel'));
    carousel.to(index);
    updateImageCounter(index);
    updateActiveThumbnail(index);
}

function updateImageCounter(index) {
    document.getElementById('currentImageNumber').textContent = index + 1;
}

function updateActiveThumbnail(index) {
    // Remover clase active de todas las miniaturas
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.classList.remove('active');
        thumb.style.opacity = '0.7';
    });
    
    // Agregar clase active a la miniatura actual
    const activeThumb = document.querySelector(`[data-index="${index}"]`);
    if (activeThumb) {
        activeThumb.classList.add('active');
        activeThumb.style.opacity = '1';
    }
}

// Escuchar cambios en el carousel
document.getElementById('galleryCarousel').addEventListener('slide.bs.carousel', function(e) {
    updateImageCounter(e.to);
    updateActiveThumbnail(e.to);
});

function openImageModal(imageSrc, title) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

function openVirtualTour(imageSrc) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-street-view me-2"></i>Tour Virtual 360°
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 d-flex align-items-center justify-content-center">
                    <div class="position-relative w-100 h-100">
                        <img src="${imageSrc}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Tour 360°">
                        <div class="position-absolute top-50 start-50 translate-middle text-white text-center">
                            <i class="fas fa-mouse fa-2x mb-2"></i>
                            <p>Imagen panorámica 360°</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}
</script>
@endsection