@extends('layouts.admin')

@section('title', 'Configuración Calculadora')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>Configuración de Calculadora Notarial
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.calculator.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Estado de la Calculadora</h5>
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="calculator_enabled" 
                                                   name="calculator_enabled" value="1" 
                                                   {{ ($settings['calculator_enabled']->value ?? '1') == '1' ? 'checked' : '' }}
                                                   style="transform: scale(1.5);">
                                            <label class="form-check-label ms-3" for="calculator_enabled">
                                                <span id="statusText">
                                                    {{ ($settings['calculator_enabled']->value ?? '1') == '1' ? 'Activada' : 'Desactivada' }}
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Valor UVT 2024</h5>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control text-center fw-bold" 
                                                   name="uvt_value" 
                                                   value="{{ $settings['uvt_value']->value ?? '47931' }}" 
                                                   required min="1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Título de la Calculadora</label>
                            <input type="text" class="form-control" 
                                   name="calculator_title" 
                                   value="{{ old('calculator_title', $settings['calculator_title']->value ?? 'Calculadora de Gastos Notariales Quindío') }}" 
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea class="form-control" 
                                      name="calculator_description" 
                                      rows="3" 
                                      required>{{ old('calculator_description', $settings['calculator_description']->value ?? 'Calcula los costos notariales para compra y venta de propiedades en Armenia, Calarcá, Montenegro y todo el Quindío. Normativa vigente 2024.') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Volver
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('calculator_enabled').addEventListener('change', function() {
    document.getElementById('statusText').textContent = this.checked ? 'Activada' : 'Desactivada';
});
</script>
@endsection