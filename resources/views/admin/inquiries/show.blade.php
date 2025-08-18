@extends('layouts.admin')

@section('title', 'Detalle de Consulta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-envelope-open me-2"></i>Detalle de Consulta</h1>
    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-comment me-2"></i>Mensaje del Cliente</h5>
            </div>
            <div class="card-body">
                <p>{{ $inquiry->message }}</p>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Fecha:</strong> {{ $inquiry->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        @if($inquiry->status === 'pending')
                            <span class="badge bg-warning">Pendiente</span>
                        @elseif($inquiry->status === 'read')
                            <span class="badge bg-info">Leída</span>
                        @else
                            <span class="badge bg-success">Respondida</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="fas fa-user me-2"></i>Datos del Cliente</h6>
            </div>
            <div class="card-body">
                <p><strong>Nombre:</strong><br>{{ $inquiry->name }}</p>
                <p><strong>Teléfono:</strong><br>
                    <a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a>
                </p>
                <p><strong>Email:</strong><br>
                    <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>
                </p>
                
                <div class="d-grid gap-2">
                    <a href="https://wa.me/57{{ ltrim($inquiry->phone, '+57') }}?text={{ urlencode('Hola ' . $inquiry->name . ', gracias por tu consulta sobre la propiedad ' . $inquiry->property->title . '. Te contactamos para brindarte más información.') }}" 
                       class="btn btn-success btn-sm" target="_blank">
                        <i class="fab fa-whatsapp me-1"></i>WhatsApp
                    </a>
                    <a href="mailto:{{ $inquiry->email }}?subject={{ urlencode('Re: Consulta sobre ' . $inquiry->property->title) }}" 
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-envelope me-1"></i>Responder Email
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-home me-2"></i>Propiedad Consultada</h6>
            </div>
            <div class="card-body">
                <h6>{{ $inquiry->property->title }}</h6>
                <p class="text-muted">{{ $inquiry->property->location }}</p>
                <p><strong>Código:</strong> FYC-{{ str_pad($inquiry->property->id, 4, '0', STR_PAD_LEFT) }}</p>
                <p><strong>Precio:</strong> ${{ number_format($inquiry->property->price, 0, ',', '.') }}</p>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('properties.show', $inquiry->property) }}" 
                       class="btn btn-outline-primary btn-sm" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i>Ver Propiedad
                    </a>
                    
                    @if($inquiry->status !== 'replied')
                    <form action="{{ route('admin.inquiries.replied', $inquiry) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="fas fa-check me-1"></i>Marcar como Respondida
                        </button>
                    </form>
                    @endif
                    
                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta consulta?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i>Eliminar Consulta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection