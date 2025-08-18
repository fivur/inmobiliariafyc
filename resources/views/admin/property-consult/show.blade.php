@extends('layouts.admin')

@section('title', 'Detalle de Propiedad - Consulta')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información Completa - ID: {{ $property->id }}
                    </h4>
                    <a href="{{ route('admin.property-consult.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Volver
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información Básica -->
                        <div class="col-md-8">
                            <h5 class="text-primary mb-3">{{ $property->title }}</h5>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Ubicación:</strong> {{ $property->location }}
                                    @if($property->neighborhood)
                                        <br><small class="text-muted">Barrio: {{ $property->neighborhood }}</small>
                                    @endif
                                    @if($property->property_address)
                                        <br><span class="badge bg-danger"><i class="fas fa-lock me-1"></i>Dirección: {{ $property->property_address }}</span>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <strong>Tipo:</strong> {{ ucfirst($property->type) }}<br>
                                    <strong>Modalidad:</strong> {{ ucfirst($property->modality) }}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Descripción:</strong>
                                <p class="mt-2">{{ $property->description }}</p>
                            </div>
                        </div>
                        
                        <!-- Precios -->
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Precios</h6>
                                    <h4 class="text-success">${{ number_format($property->price, 0, ',', '.') }}</h4>
                                    @if($property->rent_price)
                                        <p class="text-info mb-0">Arriendo: ${{ number_format($property->rent_price, 0, ',', '.') }}/mes</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Características -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-secondary mb-3">Características</h6>
                            <div class="row">
                                @if($property->bedrooms)
                                <div class="col-md-2 mb-2">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-bed text-primary"></i>
                                        <div><strong>{{ $property->bedrooms }}</strong></div>
                                        <small>Habitaciones</small>
                                    </div>
                                </div>
                                @endif
                                @if($property->bathrooms)
                                <div class="col-md-2 mb-2">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-bath text-info"></i>
                                        <div><strong>{{ $property->bathrooms }}</strong></div>
                                        <small>Baños</small>
                                    </div>
                                </div>
                                @endif
                                @if($property->area)
                                <div class="col-md-2 mb-2">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-ruler-combined text-success"></i>
                                        <div><strong>{{ $property->area }}</strong></div>
                                        <small>m² construidos</small>
                                    </div>
                                </div>
                                @endif
                                @if($property->lot_area)
                                <div class="col-md-2 mb-2">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-expand-arrows-alt text-warning"></i>
                                        <div><strong>{{ $property->lot_area }}</strong></div>
                                        <small>m² lote</small>
                                    </div>
                                </div>
                                @endif
                                @if($property->stratum)
                                <div class="col-md-2 mb-2">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-layer-group text-secondary"></i>
                                        <div><strong>{{ $property->stratum }}</strong></div>
                                        <small>Estrato</small>
                                    </div>
                                </div>
                                @endif
                                @if($property->admin_fee)
                                <div class="col-md-2 mb-2">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-dollar-sign text-danger"></i>
                                        <div><strong>${{ number_format($property->admin_fee, 0, ',', '.') }}</strong></div>
                                        <small>Administración</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Datos del Propietario -->
                    @if($property->owner_name)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-warning bg-opacity-10 border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0">
                                        <i class="fas fa-user-lock me-2"></i>Datos del Propietario (Confidencial)
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td><strong>Nombre:</strong></td>
                                                    <td>{{ $property->owner_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Cédula:</strong></td>
                                                    <td>{{ $property->owner_id_number }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Teléfono:</strong></td>
                                                    <td>
                                                        <a href="tel:{{ $property->owner_phone }}" class="text-decoration-none">
                                                            {{ $property->owner_phone }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td><strong>Email:</strong></td>
                                                    <td>
                                                        <a href="mailto:{{ $property->owner_email }}" class="text-decoration-none">
                                                            {{ $property->owner_email }}
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Dirección:</strong></td>
                                                    <td>{{ $property->owner_address }}</td>
                                                </tr>
                                                @if($property->owner_notes)
                                                <tr>
                                                    <td><strong>Notas:</strong></td>
                                                    <td>{{ $property->owner_notes }}</td>
                                                </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Información Adicional -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-secondary mb-3">Información Adicional</h6>
                            <table class="table table-sm">
                                @if($property->construction_year)
                                <tr>
                                    <td><strong>Año de construcción:</strong></td>
                                    <td>{{ $property->construction_year }}</td>
                                </tr>
                                @endif
                                @if($property->floor_type)
                                <tr>
                                    <td><strong>Tipo de piso:</strong></td>
                                    <td>{{ $property->floor_type }}</td>
                                </tr>
                                @endif
                                @if($property->taxes)
                                <tr>
                                    <td><strong>Impuestos anuales:</strong></td>
                                    <td>${{ number_format($property->taxes, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Estado:</strong></td>
                                    <td>
                                        @if($property->status)
                                            <span class="badge bg-success">Activa</span>
                                        @else
                                            <span class="badge bg-danger">Inactiva</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha de creación:</strong></td>
                                    <td>{{ $property->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- Imágenes -->
                        <div class="col-md-6">
                            <h6 class="text-secondary mb-3">Imágenes ({{ count($property->images ?? []) }})</h6>
                            @if($property->images && count($property->images) > 0)
                                <div class="row">
                                    @foreach(array_slice($property->images, 0, 4) as $image)
                                    <div class="col-6 mb-2">
                                        <img src="{{ asset('storage/' . $image) }}" 
                                             class="img-fluid rounded" 
                                             style="height: 80px; width: 100%; object-fit: cover;">
                                    </div>
                                    @endforeach
                                </div>
                                @if(count($property->images) > 4)
                                    <small class="text-muted">Y {{ count($property->images) - 4 }} imágenes más...</small>
                                @endif
                            @else
                                <p class="text-muted">Sin imágenes</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection