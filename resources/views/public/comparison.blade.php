@extends('layouts.public')

@section('title', 'Comparar Propiedades - Venta Directa Quindío')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1><i class="fas fa-balance-scale me-2"></i>Comparar Propiedades</h1>
        <p class="text-muted">Compara las características de estas propiedades lado a lado</p>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th style="width: 200px;">Característica</th>
                    @foreach($properties as $property)
                    <th class="text-center">
                        <div class="mb-2">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ asset('storage/' . $property->images[0]) }}" 
                                     class="rounded" style="width: 100px; height: 80px; object-fit: cover;">
                            @endif
                        </div>
                        <h6>{{ Str::limit($property->title, 30) }}</h6>
                        <small class="text-muted">{{ $property->location }}</small>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Precio</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">
                        @if($property->modality === 'arriendo y venta')
                            <div class="text-primary">${{ number_format($property->price, 0, ',', '.') }}</div>
                            <div class="text-info">${{ number_format($property->rent_price, 0, ',', '.') }}/mes</div>
                        @elseif($property->modality === 'arriendo')
                            <div class="text-info">${{ number_format($property->rent_price ?? $property->price, 0, ',', '.') }}/mes</div>
                        @else
                            <div class="text-primary">${{ number_format($property->price, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    @endforeach
                </tr>
                
                <tr>
                    <td><strong>Tipo</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">{{ ucfirst($property->type) }}</td>
                    @endforeach
                </tr>
                
                <tr>
                    <td><strong>Modalidad</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">
                        <span class="badge bg-secondary">{{ ucfirst($property->modality) }}</span>
                    </td>
                    @endforeach
                </tr>
                
                <tr>
                    <td><strong>Habitaciones</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">{{ $property->bedrooms ?? 'N/A' }}</td>
                    @endforeach
                </tr>
                
                <tr>
                    <td><strong>Baños</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">{{ $property->bathrooms ?? 'N/A' }}</td>
                    @endforeach
                </tr>
                
                <tr>
                    <td><strong>Área (m²)</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">{{ $property->area ? $property->area . ' m²' : 'N/A' }}</td>
                    @endforeach
                </tr>
                
                @if($properties->where('parking')->count() > 0)
                <tr>
                    <td><strong>Parqueadero</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">
                        @if($property->parking)
                            <i class="fas fa-check text-success"></i> {{ ucfirst($property->parking) }}
                            @if($property->parking_spaces)
                                ({{ $property->parking_spaces }})
                            @endif
                        @else
                            <i class="fas fa-times text-danger"></i>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endif
                
                @if($properties->where('stratum')->count() > 0)
                <tr>
                    <td><strong>Estrato</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">{{ $property->stratum ?? 'N/A' }}</td>
                    @endforeach
                </tr>
                @endif
                
                @if($properties->where('admin_fee')->count() > 0)
                <tr>
                    <td><strong>Administración</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">
                        {{ $property->admin_fee ? '$' . number_format($property->admin_fee, 0, ',', '.') : 'N/A' }}
                    </td>
                    @endforeach
                </tr>
                @endif
                
                <tr>
                    <td><strong>Acciones</strong></td>
                    @foreach($properties as $property)
                    <td class="text-center">
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-primary btn-sm mb-1">
                            <i class="fas fa-eye"></i> Ver Detalle
                        </a>
                        <br>
                        <a href="https://wa.me/573164088777?text=Hola, me interesa la propiedad: {{ $property->title }}" 
                           class="btn btn-success btn-sm" target="_blank">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('properties.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver a Propiedades
        </a>
    </div>
</div>
@endsection