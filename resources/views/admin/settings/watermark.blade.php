@extends('layouts.admin')

@section('title', 'Configuración Marca de Agua')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-image me-2"></i>Configuración de Marca de Agua
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.watermark.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Estado de Marca de Agua</h5>
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="watermark_enabled" 
                                                   name="watermark_enabled" value="1" 
                                                   {{ ($settings['watermark_enabled']->value ?? '0') == '1' ? 'checked' : '' }}
                                                   style="transform: scale(1.5);">
                                            <label class="form-check-label ms-3" for="watermark_enabled">
                                                <span id="statusText">
                                                    {{ ($settings['watermark_enabled']->value ?? '0') == '1' ? 'Activada' : 'Desactivada' }}
                                                </span>
                                            </label>
                                        </div>
                                        <small class="text-muted">
                                            Aplica marca de agua a todas las imágenes de propiedades
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <h5 class="card-title text-center">Imagen Actual</h5>
                                        @if($settings['watermark_image']->value ?? '')
                                            <div class="text-center">
                                                <img src="{{ asset('storage/' . $settings['watermark_image']->value) }}" 
                                                     class="img-fluid rounded border" 
                                                     style="max-height: 100px; opacity: {{ ($settings['watermark_opacity']->value ?? 50) / 100 }};">
                                                <div class="mt-2">
                                                    <button type="submit" name="remove_watermark" value="1" 
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('¿Eliminar marca de agua?')">
                                                        <i class="fas fa-trash me-1"></i>Eliminar
                                                    </button>
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-image fa-3x mb-2"></i>
                                                <p>No hay marca de agua configurada</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-upload me-2"></i>Subir Nueva Marca de Agua
                                </label>
                                <input type="file" class="form-control @error('watermark_image') is-invalid @enderror" 
                                       name="watermark_image" accept=".png">
                                <small class="text-muted">
                                    <strong>Especificaciones:</strong><br>
                                    • Formato: PNG (con transparencia)<br>
                                    • Tamaño recomendado: 200x80px<br>
                                    • Peso máximo: 1MB
                                </small>
                                @error('watermark_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-adjust me-2"></i>Opacidad ({{ $settings['watermark_opacity']->value ?? 50 }}%)
                                </label>
                                <input type="range" class="form-range" 
                                       name="watermark_opacity" 
                                       min="10" max="100" step="5"
                                       value="{{ $settings['watermark_opacity']->value ?? 50 }}"
                                       oninput="document.getElementById('opacityValue').textContent = this.value + '%'">
                                <div class="d-flex justify-content-between">
                                    <small>10%</small>
                                    <span id="opacityValue" class="fw-bold">{{ $settings['watermark_opacity']->value ?? 50 }}%</span>
                                    <small>100%</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-crosshairs me-2"></i>Posición de la Marca de Agua
                            </label>
                            <div class="row">
                                @php
                                    $positions = [
                                        'top-left' => 'Superior Izquierda',
                                        'top-right' => 'Superior Derecha', 
                                        'center' => 'Centro',
                                        'bottom-left' => 'Inferior Izquierda',
                                        'bottom-right' => 'Inferior Derecha'
                                    ];
                                    $currentPosition = $settings['watermark_position']->value ?? 'bottom-right';
                                @endphp
                                @foreach($positions as $value => $label)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" 
                                               name="watermark_position" value="{{ $value }}"
                                               id="pos_{{ $value }}"
                                               {{ $currentPosition == $value ? 'checked' : '' }}>
                                        <label class="form-check-label" for="pos_{{ $value }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="card bg-light mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Información Importante
                                </h6>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><strong>Formato PNG:</strong> Permite transparencias para mejor integración</li>
                                    <li><strong>Tamaño óptimo:</strong> 200x80px se adapta bien a las imágenes</li>
                                    <li><strong>Aplicación automática:</strong> Se aplica a todas las imágenes nuevas</li>
                                    <li><strong>Imágenes existentes:</strong> No se modifican automáticamente</li>
                                </ul>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Volver
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('watermark_enabled').addEventListener('change', function() {
    document.getElementById('statusText').textContent = this.checked ? 'Activada' : 'Desactivada';
});
</script>
@endsection