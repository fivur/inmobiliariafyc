@extends('layouts.admin')

@section('title', 'Subir Documento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-upload me-2"></i>Subir Documento Administrativo</h1>
    <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre del Documento *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name') }}" required
                               placeholder="Ej: Contrato de Arrendamiento">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tipo de Documento *</label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                            <option value="">Seleccionar tipo</option>
                            <option value="venta" {{ old('type') === 'venta' ? 'selected' : '' }}>
                                Documentos de Venta
                            </option>
                            <option value="arriendo" {{ old('type') === 'arriendo' ? 'selected' : '' }}>
                                Documentos de Arriendo
                            </option>
                            <option value="administracion" {{ old('type') === 'administracion' ? 'selected' : '' }}>
                                Contratos de Administración
                            </option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  name="description" rows="3" 
                                  placeholder="Descripción opcional del documento">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Archivo *</label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               name="file" accept=".pdf,.doc,.docx" required>
                        <div class="form-text">
                            Formatos permitidos: PDF, DOC, DOCX. Tamaño máximo: 10MB
                        </div>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Guardar Documento
                        </button>
                        <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h6><i class="fas fa-info-circle me-2"></i>Información</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-home fa-2x text-primary mb-2"></i>
                            <h6>Documentos de Venta</h6>
                            <small class="text-muted">Contratos, promesas de compraventa, etc.</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-key fa-2x text-info mb-2"></i>
                            <h6>Documentos de Arriendo</h6>
                            <small class="text-muted">Contratos de arrendamiento, inventarios, etc.</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-cogs fa-2x text-success mb-2"></i>
                            <h6>Contratos de Administración</h6>
                            <small class="text-muted">Contratos de administración de propiedades</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection