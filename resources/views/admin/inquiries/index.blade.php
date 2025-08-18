@extends('layouts.admin')

@section('title', 'Consultas de Propiedades')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-envelope me-2"></i>Consultas de Propiedades</h1>
</div>

<div class="card">
    <div class="card-body">
        @if($inquiries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Propiedad</th>
                            <th>Contacto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inquiries as $inquiry)
                        <tr>
                            <td>
                                @if($inquiry->status === 'pending')
                                    <span class="badge bg-warning">Pendiente</span>
                                @elseif($inquiry->status === 'read')
                                    <span class="badge bg-info">Leída</span>
                                @else
                                    <span class="badge bg-success">Respondida</span>
                                @endif
                            </td>
                            <td>{{ $inquiry->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $inquiry->name }}</strong><br>
                                <small class="text-muted">{{ Str::limit($inquiry->message, 50) }}</small>
                            </td>
                            <td>
                                <a href="{{ route('properties.show', $inquiry->property) }}" target="_blank">
                                    {{ Str::limit($inquiry->property->title, 30) }}
                                </a><br>
                                <small class="text-muted">FYC-{{ str_pad($inquiry->property->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>
                                <i class="fas fa-phone me-1"></i>{{ $inquiry->phone }}<br>
                                <i class="fas fa-envelope me-1"></i>{{ $inquiry->email }}
                            </td>
                            <td>
                                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-sm btn-primary me-1">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta consulta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $inquiries->links() }}
        @else
            <div class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h4>No hay consultas</h4>
                <p class="text-muted">Las consultas de propiedades aparecerán aquí</p>
            </div>
        @endif
    </div>
</div>
@endsection