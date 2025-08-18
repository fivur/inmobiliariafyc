@extends('layouts.public')

@section('title', 'Publicar mi Propiedad - Venta Directa Quindío')

@section('content')
<div class="hero-section text-white py-5" style="background-image: url('{{ asset('storage/' . (App\Models\SiteSetting::get('banner_publish', 'images/banner_2.jpg'))) }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 400px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center" style="min-height: 400px;">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Publique su Propiedad</h1>
                <p class="lead mb-4">Consigne su propiedad con nosotros y llegue a más compradores potenciales</p>
                <div class="d-flex gap-3">
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="fas fa-upload me-2"></i>Proceso Gratuito
                    </span>
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                        <i class="fas fa-users me-2"></i>Mayor Alcance
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-left: 5px solid #28a745;">
            <div class="d-flex align-items-start">
                <i class="fas fa-check-circle text-success fa-2x me-3 mt-1"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">¡Envío Exitoso!</h5>
                    <p class="mb-0">{{ session('success') }}</p>
                    <hr class="my-2">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Puede seguir publicando más propiedades o <a href="{{ route('contact') }}" class="text-decoration-none">contactarnos</a> si tiene alguna pregunta.
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <form action="{{ route('client-property.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Datos del Propietario -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-user me-2"></i>Datos del Propietario</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre Completo *</label>
                        <input type="text" class="form-control @error('owner_name') is-invalid @enderror" name="owner_name" value="{{ old('owner_name') }}" required>
                        @error('owner_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono *</label>
                        <input type="tel" class="form-control @error('owner_phone') is-invalid @enderror" name="owner_phone" value="{{ old('owner_phone') }}" required>
                        @error('owner_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control @error('owner_email') is-invalid @enderror" name="owner_email" value="{{ old('owner_email') }}" required>
                        @error('owner_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Número de Cédula *</label>
                        <input type="text" class="form-control @error('owner_id_number') is-invalid @enderror" name="owner_id_number" value="{{ old('owner_id_number') }}" required>
                        @error('owner_id_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Dirección de Residencia *</label>
                    <textarea class="form-control @error('owner_address') is-invalid @enderror" name="owner_address" rows="2" required>{{ old('owner_address') }}</textarea>
                    @error('owner_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <!-- Datos de la Propiedad -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-home me-2"></i>Datos de la Propiedad</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Título de la Propiedad *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio *</label>
                        <input type="text" class="form-control price-input @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Descripción *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4" required>{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ubicación *</label>
                        <select class="form-select @error('location') is-invalid @enderror" name="location" required>
                            <option value="">Seleccionar ciudad</option>
                            <option value="Armenia" {{ old('location') == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                            <option value="Calarcá" {{ old('location') == 'Calarcá' ? 'selected' : '' }}>Calarcá</option>
                            <option value="Circasia" {{ old('location') == 'Circasia' ? 'selected' : '' }}>Circasia</option>
                            <option value="Córdoba" {{ old('location') == 'Córdoba' ? 'selected' : '' }}>Córdoba</option>
                            <option value="Filandia" {{ old('location') == 'Filandia' ? 'selected' : '' }}>Filandia</option>
                            <option value="Génova" {{ old('location') == 'Génova' ? 'selected' : '' }}>Génova</option>
                            <option value="La Tebaida" {{ old('location') == 'La Tebaida' ? 'selected' : '' }}>La Tebaida</option>
                            <option value="Montenegro" {{ old('location') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                            <option value="Pijao" {{ old('location') == 'Pijao' ? 'selected' : '' }}>Pijao</option>
                            <option value="Quimbaya" {{ old('location') == 'Quimbaya' ? 'selected' : '' }}>Quimbaya</option>
                            <option value="Salento" {{ old('location') == 'Salento' ? 'selected' : '' }}>Salento</option>
                            <option value="Buenavista" {{ old('location') == 'Buenavista' ? 'selected' : '' }}>Buenavista</option>
                        </select>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Barrio</label>
                        <select class="form-select" name="neighborhood">
                            <option value="">Seleccionar barrio</option>
                        </select>
                        <small class="text-muted">Seleccione primero la ciudad</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tipo de Propiedad *</label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                            <option value="">Seleccionar tipo</option>
                            <option value="finca" {{ old('type') == 'finca' ? 'selected' : '' }}>Finca</option>
                            <option value="apartamento" {{ old('type') == 'apartamento' ? 'selected' : '' }}>Apartamento</option>
                            <option value="casa" {{ old('type') == 'casa' ? 'selected' : '' }}>Casa</option>
                            <option value="local" {{ old('type') == 'local' ? 'selected' : '' }}>Local</option>
                            <option value="casa lote" {{ old('type') == 'casa lote' ? 'selected' : '' }}>Casa Lote</option>
                            <option value="lote" {{ old('type') == 'lote' ? 'selected' : '' }}>Lote</option>
                            <option value="chalet" {{ old('type') == 'chalet' ? 'selected' : '' }}>Chalet</option>
                            <option value="edificio" {{ old('type') == 'edificio' ? 'selected' : '' }}>Edificio</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Modalidad *</label>
                        <select class="form-select @error('modality') is-invalid @enderror" name="modality" required>
                            <option value="">Seleccionar</option>
                            <option value="venta" {{ old('modality') == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="arriendo" {{ old('modality') == 'arriendo' ? 'selected' : '' }}>Arriendo</option>
                        </select>
                        @error('modality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Dirección Exacta *</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" required 
                               placeholder="Ej: Carrera 15 # 20-30, Barrio Centro">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Solo visible para el administrador, no se publica
                        </small>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Área (m²)</label>
                        <input type="text" class="form-control number-input" name="area" value="{{ old('area') }}" placeholder="120">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Habitaciones</label>
                        <input type="number" class="form-control" name="bedrooms" value="{{ old('bedrooms') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Baños</label>
                        <input type="number" class="form-control" name="bathrooms" value="{{ old('bathrooms') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Imágenes -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="fas fa-images me-2"></i>Imágenes de la Propiedad</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Subir Imágenes</label>
                    <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                    <small class="text-muted">Puede seleccionar múltiples imágenes (máximo 2MB cada una)</small>
                </div>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg px-5" id="submitBtn">
                <span id="submitText">
                    <i class="fas fa-paper-plane me-2"></i>Enviar Propiedad para Revisión
                </span>
                <span id="loadingText" style="display: none;">
                    <i class="fas fa-spinner fa-spin me-2"></i>Enviando...
                </span>
            </button>
        </div>
    </form>
</div>

<script src="{{ asset('js/neighborhoods.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const loadingText = document.getElementById('loadingText');
    
    form.addEventListener('submit', function() {
        // Deshabilitar botón y mostrar estado de carga
        submitBtn.disabled = true;
        submitText.style.display = 'none';
        loadingText.style.display = 'inline';
        
        // Scroll hacia arriba para ver la alerta cuando se recargue
        setTimeout(() => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }, 100);
    });
    
    // Si hay mensaje de éxito, hacer scroll hacia arriba y limpiar formulario
    @if(session('success'))
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Limpiar formulario después de mostrar el mensaje
        setTimeout(() => {
            form.reset();
        }, 1000);
    @endif
    
    // Formateo de precios y números
    const priceInputs = document.querySelectorAll('.price-input');
    const numberInputs = document.querySelectorAll('.number-input');
    
    // Formatear precios
    priceInputs.forEach(input => {
        if (input.value) {
            input.value = formatNumber(input.value.replace(/\./g, ''));
        }
        
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = formatNumber(value);
        });
        
        form.addEventListener('submit', function() {
            priceInputs.forEach(priceInput => {
                priceInput.value = priceInput.value.replace(/\./g, '');
            });
        });
    });
    
    // Formatear campos numéricos (como área)
    numberInputs.forEach(input => {
        if (input.value) {
            input.value = formatNumber(input.value.replace(/\./g, ''));
        }
        
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9.]/g, ''); // Permitir punto decimal
            if (value.includes('.')) {
                let parts = value.split('.');
                parts[0] = formatNumber(parts[0]);
                e.target.value = parts.join('.');
            } else {
                e.target.value = formatNumber(value);
            }
        });
        
        form.addEventListener('submit', function() {
            numberInputs.forEach(numberInput => {
                numberInput.value = numberInput.value.replace(/\./g, '');
            });
        });
    });
    
    function formatNumber(num) {
        if (!num) return '';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
});
</script>
@endsection