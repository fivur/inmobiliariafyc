@extends('layouts.admin')

@section('title', 'Mensajes WhatsApp')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fab fa-whatsapp text-success me-2"></i>Mensajes del Chatbot WhatsApp</h1>
    <a href="{{ route('admin.whatsapp-messages.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Nuevo Mensaje
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Gestión de Mensajes por Página</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Página</th>
                        <th>Botón</th>
                        <th>Mensaje</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                    <tr>
                        <td>
                            <span class="badge bg-{{ $message->page_type == 'general' ? 'secondary' : 'primary' }}">
                                {{ ucfirst($message->page_type) }}
                            </span>
                        </td>
                        <td>
                            @if($message->icon)
                                {{ $message->icon }}
                            @endif
                            {{ $message->button_text }}
                        </td>
                        <td>
                            <small>{{ Str::limit($message->message_text, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $message->order }}</span>
                        </td>
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       {{ $message->active ? 'checked' : '' }}
                                       onchange="toggleActive({{ $message->id }})">
                                <label class="form-check-label">
                                    {{ $message->active ? 'Activo' : 'Inactivo' }}
                                </label>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.whatsapp-messages.edit', $message) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.whatsapp-messages.destroy', $message) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Estás seguro de eliminar este mensaje?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No hay mensajes configurados</p>
                            <a href="{{ route('admin.whatsapp-messages.create') }}" class="btn btn-success">
                                Crear primer mensaje
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-info">
                    <i class="fas fa-info-circle me-2"></i>Tipos de Página
                </h5>
                <ul class="list-unstyled">
                    <li><strong>General:</strong> Mensajes por defecto para todas las páginas</li>
                    <li><strong>Home:</strong> Página de inicio</li>
                    <li><strong>Sale:</strong> Página de propiedades en venta</li>
                    <li><strong>Rent:</strong> Página de propiedades en arriendo</li>
                    <li><strong>Property:</strong> Página de detalle de propiedad</li>
                    <li><strong>Publish:</strong> Página de publicar propiedad</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-success">
                    <i class="fas fa-lightbulb me-2"></i>Consejos
                </h5>
                <ul class="list-unstyled">
                    <li>• Usa emojis para hacer los botones más atractivos</li>
                    <li>• Mantén los mensajes cortos y claros</li>
                    <li>• Ordena los mensajes por importancia</li>
                    <li>• Usa mensajes específicos para cada página</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function toggleActive(messageId) {
    fetch(`/admin/whatsapp-messages/${messageId}/toggle`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endsection