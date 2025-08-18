@extends('layouts.admin')

@section('title', 'Alertas de Propiedades')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-bell me-2 text-warning"></i>Alertas de Propiedades</h1>
    <div class="badge bg-info fs-6">{{ $alerts->total() }} alertas</div>
</div>

<div class="card">
    <div class="card-body">
        @if($alerts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Estado</th>
                            <th>Usuario</th>
                            <th>Criterios</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alerts as $alert)
                        <tr>
                            <td>
                                @if($alert->active)
                                    <span class="badge bg-success">Activa</span>
                                @else
                                    <span class="badge bg-secondary">Inactiva</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $alert->name }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-envelope me-1"></i>{{ $alert->email }}
                                    @if($alert->phone)
                                        <br><i class="fas fa-phone me-1"></i>{{ $alert->phone }}
                                    @endif
                                </small>
                            </td>
                            <td>
                                <div class="small">
                                    @if($alert->location)
                                        <span class="badge bg-light text-dark me-1">{{ $alert->location }}</span>
                                    @endif
                                    @if($alert->type)
                                        <span class="badge bg-light text-dark me-1">{{ ucfirst($alert->type) }}</span>
                                    @endif
                                    @if($alert->modality)
                                        <span class="badge bg-light text-dark me-1">{{ ucfirst($alert->modality) }}</span>
                                    @endif
                                    <br>
                                    @if($alert->min_price || $alert->max_price)
                                        <small class="text-muted">
                                            Precio: 
                                            @if($alert->min_price)${{ number_format($alert->min_price, 0, ',', '.') }}@endif
                                            @if($alert->min_price && $alert->max_price) - @endif
                                            @if($alert->max_price)${{ number_format($alert->max_price, 0, ',', '.') }}@endif
                                        </small><br>
                                    @endif
                                    @if($alert->min_bedrooms)
                                        <small class="text-muted">Min. {{ $alert->min_bedrooms }} hab.</small><br>
                                    @endif
                                    @if($alert->min_area)
                                        <small class="text-muted">Min. {{ $alert->min_area }}m²</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{ $alert->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $alert->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <form action="{{ route('admin.alerts.toggle', $alert) }}" method="POST" class="d-inline">
                                    @csrf
                                    @if($alert->active)
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" 
                                                title="Desactivar alerta">
                                            <i class="fas fa-pause"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-success" 
                                                title="Activar alerta">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    @endif
                                </form>
                                
                                <a href="mailto:{{ $alert->email }}?subject=Sobre tu alerta de propiedades&cc=gerencia@ventadirectaquindio.com" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $alerts->links() }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-bell fa-3x text-muted mb-3"></i>
                <h4>No hay alertas</h4>
                <p class="text-muted">Las alertas de usuarios aparecerán aquí</p>
            </div>
        @endif
    </div>
</div>
@endsection