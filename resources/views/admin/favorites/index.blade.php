@extends('layouts.admin')

@section('title', 'Favoritos de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-heart me-2 text-danger"></i>Favoritos de Usuarios</h1>
    <div class="badge bg-info fs-6">{{ $favorites->total() }} favoritos</div>
</div>

<div class="card">
    <div class="card-body">
        @if($favorites->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Propiedad</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($favorites as $favorite)
                        <tr>
                            <td>
                                <strong>{{ $favorite->name }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-envelope me-1"></i>{{ $favorite->email }}
                                    @if($favorite->phone)
                                        <br><i class="fas fa-phone me-1"></i>{{ $favorite->phone }}
                                    @endif
                                </small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($favorite->property->images && count($favorite->property->images) > 0)
                                        <img src="{{ asset('storage/' . $favorite->property->images[0]) }}" 
                                             class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-home text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ Str::limit($favorite->property->title, 30) }}</strong><br>
                                        <small class="text-muted">{{ $favorite->property->location }}</small><br>
                                        <span class="badge bg-primary">${{ number_format($favorite->property->price, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ $favorite->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $favorite->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <a href="{{ route('properties.show', $favorite->property) }}" 
                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                                <a href="mailto:{{ $favorite->email }}?subject=Consulta sobre {{ $favorite->property->title }}&cc=gerencia@ventadirectaquindio.com" 
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $favorites->links() }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                <h4>No hay favoritos</h4>
                <p class="text-muted">Los favoritos de usuarios aparecerán aquí</p>
            </div>
        @endif
    </div>
</div>
@endsection