@extends('layouts.admin')

@section('title', 'Consulta de Propiedades')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-search me-2"></i>Consulta de Propiedades
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Filtros -->
                    <form method="GET" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Buscar por título, ubicación..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="type">
                                    <option value="">Todos los tipos</option>
                                    <option value="casa" {{ request('type') == 'casa' ? 'selected' : '' }}>Casa</option>
                                    <option value="apartamento" {{ request('type') == 'apartamento' ? 'selected' : '' }}>Apartamento</option>
                                    <option value="finca" {{ request('type') == 'finca' ? 'selected' : '' }}>Finca</option>
                                    <option value="lote" {{ request('type') == 'lote' ? 'selected' : '' }}>Lote</option>
                                    <option value="local" {{ request('type') == 'local' ? 'selected' : '' }}>Local</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="modality">
                                    <option value="">Todas las modalidades</option>
                                    <option value="venta" {{ request('modality') == 'venta' ? 'selected' : '' }}>Venta</option>
                                    <option value="arriendo" {{ request('modality') == 'arriendo' ? 'selected' : '' }}>Arriendo</option>
                                    <option value="arriendo y venta" {{ request('modality') == 'arriendo y venta' ? 'selected' : '' }}>Ambas</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="location">
                                    <option value="">Todas las ciudades</option>
                                    <option value="Armenia" {{ request('location') == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                                    <option value="Calarcá" {{ request('location') == 'Calarcá' ? 'selected' : '' }}>Calarcá</option>
                                    <option value="Montenegro" {{ request('location') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                                    <option value="Circasia" {{ request('location') == 'Circasia' ? 'selected' : '' }}>Circasia</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-info me-2">
                                    <i class="fas fa-search me-1"></i>Buscar
                                </button>
                                <a href="{{ route('admin.property-consult.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>Limpiar
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Resultados -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Ubicación</th>
                                    <th>Tipo</th>
                                    <th>Modalidad</th>
                                    <th>Precio</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($properties as $property)
                                <tr>
                                    <td><strong>{{ $property->id }}</strong></td>
                                    <td>{{ Str::limit($property->title, 30) }}</td>
                                    <td>
                                        {{ $property->location }}
                                        @if($property->neighborhood)
                                            <br><small class="text-muted">{{ $property->neighborhood }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($property->type) }}</span>
                                    </td>
                                    <td>
                                        @if($property->modality == 'venta')
                                            <span class="badge bg-primary">Venta</span>
                                        @elseif($property->modality == 'arriendo')
                                            <span class="badge bg-info">Arriendo</span>
                                        @else
                                            <span class="badge bg-success">Ambas</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>${{ number_format($property->price, 0, ',', '.') }}</strong>
                                        @if($property->rent_price)
                                            <br><small class="text-info">${{ number_format($property->rent_price, 0, ',', '.') }}/mes</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($property->status)
                                            <span class="badge bg-success">Activa</span>
                                        @else
                                            <span class="badge bg-danger">Inactiva</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.property-consult.show', $property) }}" 
                                           class="btn btn-sm btn-outline-info" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-search fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No se encontraron propiedades</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $properties->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection