@extends('layouts.admin')

@section('title', 'Editar Propiedad')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Editar Propiedad</h1>
    <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.properties.update', $property) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $property->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4" required>{{ old('description', $property->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ubicación *</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" name="location" value="{{ old('location', $property->location) }}" required>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tipo *</label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                            <option value="">Seleccionar</option>
                            <option value="finca" {{ old('type', $property->type) == 'finca' ? 'selected' : '' }}>Finca</option>
                            <option value="apartamento" {{ old('type', $property->type) == 'apartamento' ? 'selected' : '' }}>Apartamento</option>
                            <option value="casa" {{ old('type', $property->type) == 'casa' ? 'selected' : '' }}>Casa</option>
                            <option value="local" {{ old('type', $property->type) == 'local' ? 'selected' : '' }}>Local</option>
                            <option value="casa lote" {{ old('type', $property->type) == 'casa lote' ? 'selected' : '' }}>Casa Lote</option>
                            <option value="lote" {{ old('type', $property->type) == 'lote' ? 'selected' : '' }}>Lote</option>
                            <option value="chalet" {{ old('type', $property->type) == 'chalet' ? 'selected' : '' }}>Chalet</option>
                            <option value="edificio" {{ old('type', $property->type) == 'edificio' ? 'selected' : '' }}>Edificio</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modalidad *</label>
                        <select class="form-select @error('modality') is-invalid @enderror" name="modality" required>
                            <option value="">Seleccionar</option>
                            <option value="venta" {{ old('modality', $property->modality) == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="arriendo" {{ old('modality', $property->modality) == 'arriendo' ? 'selected' : '' }}>Arriendo</option>
                            <option value="arriendo y venta" {{ old('modality', $property->modality) == 'arriendo y venta' ? 'selected' : '' }}>Arriendo y Venta</option>
                        </select>
                        @error('modality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3" id="salePrice">
                        <label class="form-label">Precio de Venta</label>
                        <input type="text" class="form-control price-input @error('price') is-invalid @enderror" name="price" value="{{ old('price', number_format($property->price, 0, ',', '.')) }}" placeholder="Precio en COP">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3" id="rentPrice" style="display: none;">
                        <label class="form-label">Precio de Arriendo Mensual</label>
                        <input type="text" class="form-control price-input @error('rent_price') is-invalid @enderror" name="rent_price" value="{{ old('rent_price', $property->rent_price ? number_format($property->rent_price, 0, ',', '.') : '') }}" placeholder="Arriendo mensual en COP">
                        @error('rent_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Habitaciones</label>
                                <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}">
                                @error('bedrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Baños</label>
                                <input type="number" class="form-control @error('bathrooms') is-invalid @enderror" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}">
                                @error('bathrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Área (m²)</label>
                        <input type="number" step="0.01" class="form-control @error('area') is-invalid @enderror" name="area" value="{{ old('area', $property->area) }}" placeholder="Ej: 85.50">
                        @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" name="status">
                            <option value="1" {{ $property->status ? 'selected' : '' }}>Activa</option>
                            <option value="0" {{ !$property->status ? 'selected' : '' }}>Inactiva</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($property->images && count($property->images) > 0)
                <div class="mb-3">
                    <label class="form-label">Imágenes actuales</label>
                    <div class="row">
                        @foreach($property->images as $image)
                            <div class="col-md-3 mb-2">
                                <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded" alt="Imagen">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Agregar más imágenes</label>
                <input type="file" class="form-control @error('images.*') is-invalid @enderror" name="images[]" multiple accept="image/*">
                @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Actualizar
                </button>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalitySelect = document.querySelector('select[name="modality"]');
    const salePrice = document.getElementById('salePrice');
    const rentPrice = document.getElementById('rentPrice');
    
    function togglePriceFields() {
        const modality = modalitySelect.value;
        
        if (modality === 'venta') {
            salePrice.style.display = 'block';
            rentPrice.style.display = 'none';
            salePrice.querySelector('input').required = true;
            rentPrice.querySelector('input').required = false;
        } else if (modality === 'arriendo') {
            salePrice.style.display = 'none';
            rentPrice.style.display = 'block';
            salePrice.querySelector('input').required = false;
            rentPrice.querySelector('input').required = true;
        } else if (modality === 'arriendo y venta') {
            salePrice.style.display = 'block';
            rentPrice.style.display = 'block';
            salePrice.querySelector('input').required = true;
            rentPrice.querySelector('input').required = true;
        } else {
            salePrice.style.display = 'block';
            rentPrice.style.display = 'none';
            salePrice.querySelector('input').required = true;
            rentPrice.querySelector('input').required = false;
        }
    }
    
    modalitySelect.addEventListener('change', togglePriceFields);
    
    // Verificar al cargar la página
    togglePriceFields();
});
    
    // Formateo de precios
    const priceInputs = document.querySelectorAll('.price-input');
    
    priceInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = formatNumber(value);
        });
        
        document.querySelector('form').addEventListener('submit', function() {
            priceInputs.forEach(priceInput => {
                priceInput.value = priceInput.value.replace(/\./g, '');
            });
        });
    });
    
    function formatNumber(num) {
        if (!num) return '';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
</script>
@endsection