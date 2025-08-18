@extends('layouts.admin')

@section('title', 'Nuevo Mensaje WhatsApp')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fab fa-whatsapp text-success me-2"></i>Nuevo Mensaje WhatsApp</h1>
    <a href="{{ route('admin.whatsapp-messages.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Configurar Mensaje</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.whatsapp-messages.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Identificador Único *</label>
                            <input type="text" class="form-control @error('key') is-invalid @enderror" 
                                   name="key" value="{{ old('key') }}" 
                                   placeholder="ej: sale_consult_property">
                            @error('key')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Identificador único para el mensaje</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo de Página *</label>
                            <select class="form-select @error('page_type') is-invalid @enderror" name="page_type">
                                <option value="">Seleccionar tipo</option>
                                <option value="general" {{ old('page_type') == 'general' ? 'selected' : '' }}>General (Todas las páginas)</option>
                                <option value="home" {{ old('page_type') == 'home' ? 'selected' : '' }}>Página de Inicio</option>
                                <option value="sale" {{ old('page_type') == 'sale' ? 'selected' : '' }}>Propiedades en Venta</option>
                                <option value="rent" {{ old('page_type') == 'rent' ? 'selected' : '' }}>Propiedades en Arriendo</option>
                                <option value="property" {{ old('page_type') == 'property' ? 'selected' : '' }}>Detalle de Propiedad</option>
                                <option value="publish" {{ old('page_type') == 'publish' ? 'selected' : '' }}>Publicar Propiedad</option>
                            </select>
                            @error('page_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Texto del Botón *</label>
                            <input type="text" class="form-control @error('button_text') is-invalid @enderror" 
                                   name="button_text" value="{{ old('button_text') }}" 
                                   placeholder="ej: Consultar propiedades en venta">
                            @error('button_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Icono/Emoji</label>
                            <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                   name="icon" value="{{ old('icon') }}" 
                                   placeholder="🏠">
                            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                   name="order" value="{{ old('order', 0) }}" min="0">
                            @error('order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mensaje para WhatsApp *</label>
                        <textarea class="form-control @error('message_text') is-invalid @enderror" 
                                  name="message_text" rows="4" 
                                  placeholder="Hola, me interesa información sobre las propiedades en venta">{{ old('message_text') }}</textarea>
                        @error('message_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Este es el mensaje que se enviará automáticamente por WhatsApp</small>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="active" value="1" 
                               {{ old('active', true) ? 'checked' : '' }}>
                        <label class="form-check-label">
                            Mensaje activo
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-save me-2"></i>Guardar Mensaje
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-info">
                    <i class="fas fa-info-circle me-2"></i>Vista Previa
                </h5>
                
                <div class="border rounded p-3 bg-white mb-3" style="max-width: 250px;">
                    <div class="d-flex align-items-center mb-2" style="background: #25d366; color: white; padding: 10px; border-radius: 5px; margin: -12px -12px 10px -12px;">
                        <img src="{{ asset('images/logo.png.png') }}" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 8px;">
                        <div>
                            <div style="font-weight: bold; font-size: 14px;">FyC Venta Directa</div>
                            <div style="font-size: 11px; opacity: 0.8;">En línea</div>
                        </div>
                    </div>
                    
                    <div style="background: #f0f0f0; padding: 8px; border-radius: 8px; font-size: 13px; margin-bottom: 10px;">
                        ¡Hola! 😊 Soy tu asistente virtual. ¿En qué puedo ayudarte hoy?
                    </div>
                    
                    <div id="preview-button" style="background: #e7f3ff; border: 1px solid #25d366; color: #25d366; padding: 6px 10px; border-radius: 15px; text-align: center; font-size: 12px;">
                        <span id="preview-icon">🏠</span> <span id="preview-text">Texto del botón</span>
                    </div>
                </div>
                
                <h6 class="text-success">Ejemplos de Emojis:</h6>
                <div class="mb-3">
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('🏠')">🏠 Casa</span>
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('🔑')">🔑 Llave</span>
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('💰')">💰 Dinero</span>
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('📞')">📞 Teléfono</span>
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('📅')">📅 Calendario</span>
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('⚖️')">⚖️ Justicia</span>
                    <span class="badge bg-light text-dark me-1 mb-1" style="cursor: pointer;" onclick="setIcon('💬')">💬 Chat</span>
                </div>
                
                <h6 class="text-warning">Consejos:</h6>
                <ul class="small">
                    <li>Usa mensajes claros y directos</li>
                    <li>Incluye información específica</li>
                    <li>Mantén un tono amigable</li>
                    <li>Ordena por importancia</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function setIcon(emoji) {
    document.querySelector('input[name="icon"]').value = emoji;
    updatePreview();
}

function updatePreview() {
    const icon = document.querySelector('input[name="icon"]').value || '🏠';
    const text = document.querySelector('input[name="button_text"]').value || 'Texto del botón';
    
    document.getElementById('preview-icon').textContent = icon;
    document.getElementById('preview-text').textContent = text;
}

// Update preview on input change
document.querySelector('input[name="icon"]').addEventListener('input', updatePreview);
document.querySelector('input[name="button_text"]').addEventListener('input', updatePreview);
</script>
@endsection