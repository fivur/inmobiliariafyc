@extends('layouts.admin')

@section('title', 'Propiedades de Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user-plus text-warning me-2"></i>Propiedades Consignadas por Clientes</h1>
    <div class="text-muted">
        <i class="fas fa-clock me-1"></i>Pendientes de revisión
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h3>{{ $clientProperties->where('status', 'pending')->count() }}</h3>
                <p class="mb-0">Pendientes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>{{ $clientProperties->where('status', 'approved')->count() }}</h3>
                <p class="mb-0">Aprobadas</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3>{{ $clientProperties->where('status', 'rejected')->count() }}</h3>
                <p class="mb-0">Rechazadas</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $clientProperties->count() }}</h3>
                <p class="mb-0">Total</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Propiedad</th>
                        <th>Propietario</th>
                        <th>Tipo</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientProperties as $clientProperty)
                        <tr>
                            <td>
                                <strong>{{ $clientProperty->title }}</strong><br>
                                <small class="text-muted">{{ $clientProperty->location }}</small>
                            </td>
                            <td>
                                <strong>{{ $clientProperty->owner_name }}</strong><br>
                                <small class="text-muted">{{ $clientProperty->owner_phone }}</small><br>
                                <small class="text-muted">{{ $clientProperty->owner_email }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($clientProperty->type) }}</span><br>
                                <small class="text-muted">{{ ucfirst($clientProperty->modality) }}</small>
                            </td>
                            <td>
                                <strong>${{ number_format($clientProperty->price, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-{{ $clientProperty->status == 'pending' ? 'warning' : ($clientProperty->status == 'approved' ? 'success' : 'danger') }}">
                                    {{ ucfirst($clientProperty->status) }}
                                </span>
                            </td>
                            <td>
                                {{ $clientProperty->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $clientProperty->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.client-properties.show', $clientProperty) }}" class="btn btn-sm btn-outline-primary" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($clientProperty->status == 'pending')
                                        <form method="POST" action="{{ route('admin.client-properties.approve', $clientProperty) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('¿Aprobar esta propiedad?')" title="Aprobar">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <form method="POST" action="{{ route('admin.client-properties.destroy', $clientProperty) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta propiedad?')" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay propiedades consignadas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $clientProperties->links() }}
    </div>
</div>
@endsection