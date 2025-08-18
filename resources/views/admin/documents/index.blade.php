@extends('layouts.admin')

@section('title', 'Documentos Administrativos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-file-alt me-2"></i>Documentos Administrativos</h1>
    <div>
        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#sendEmailModal">
            <i class="fas fa-envelope me-1"></i>Enviar por Email
        </button>
        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Subir Documento
        </a>
    </div>
</div>

<div class="row">
    @foreach(['venta' => 'Venta', 'arriendo' => 'Arriendo', 'administracion' => 'Administración'] as $type => $label)
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header bg-{{ $type === 'venta' ? 'primary' : ($type === 'arriendo' ? 'info' : 'success') }} text-white">
                <h5 class="mb-0">
                    <i class="fas fa-{{ $type === 'venta' ? 'home' : ($type === 'arriendo' ? 'key' : 'cogs') }} me-2"></i>
                    {{ $label }}
                </h5>
            </div>
            <div class="card-body">
                @php $typeDocuments = $documents->where('type', $type) @endphp
                @if($typeDocuments->count() > 0)
                    @foreach($typeDocuments as $document)
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                        <div class="flex-grow-1">
                            <div class="form-check">
                                <input class="form-check-input document-checkbox" type="checkbox" 
                                       value="{{ $document->id }}" id="doc{{ $document->id }}">
                                <label class="form-check-label" for="doc{{ $document->id }}">
                                    <strong>{{ $document->name }}</strong>
                                    @if($document->description)
                                        <br><small class="text-muted">{{ $document->description }}</small>
                                    @endif
                                </label>
                            </div>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ asset('storage/' . $document->file_path) }}" 
                               class="btn btn-outline-primary" target="_blank" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.documents.destroy', $document) }}" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar documento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-3">
                        <i class="fas fa-inbox fa-2x mb-2"></i><br>
                        No hay documentos de {{ strtolower($label) }}
                    </p>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal para enviar por email -->
<div class="modal fade" id="sendEmailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-envelope me-2"></i>Enviar Documentos por Email
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="emailForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Cliente *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email del Cliente *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Documentos Seleccionados</label>
                        <div id="selectedDocuments" class="border rounded p-2 bg-light">
                            <small class="text-muted">Selecciona documentos marcando las casillas</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mensaje Adicional</label>
                        <textarea class="form-control" name="message" rows="3" 
                                  placeholder="Mensaje personalizado para el cliente..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane me-1"></i>Enviar Documentos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.document-checkbox');
    const selectedDiv = document.getElementById('selectedDocuments');
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedDocuments);
    });
    
    function updateSelectedDocuments() {
        const selected = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.nextElementSibling.textContent.trim());
        
        if (selected.length > 0) {
            selectedDiv.innerHTML = selected.map(doc => 
                `<span class="badge bg-primary me-1 mb-1">${doc}</span>`
            ).join('');
        } else {
            selectedDiv.innerHTML = '<small class="text-muted">Selecciona documentos marcando las casillas</small>';
        }
    }
    
    document.getElementById('emailForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const selectedIds = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);
        
        if (selectedIds.length === 0) {
            alert('Selecciona al menos un documento');
            return;
        }
        
        const formData = new FormData(this);
        selectedIds.forEach(id => formData.append('documents[]', id));
        
        fetch('{{ route("admin.documents.send-email") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Documentos enviados exitosamente');
                bootstrap.Modal.getInstance(document.getElementById('sendEmailModal')).hide();
                this.reset();
                updateSelectedDocuments();
            } else {
                alert('Error al enviar documentos');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al enviar documentos');
        });
    });
});
</script>
@endsection