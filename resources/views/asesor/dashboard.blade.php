@extends('layouts.asesor')

@section('title', 'Panel Asesor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">
                    <i class="fas fa-home me-2"></i>Crear Nueva Propiedad
                </h4>
            </div>
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-plus-circle fa-4x text-success mb-3"></i>
                    <h3>Agregar Propiedad</h3>
                    <p class="text-muted">Completa el formulario para agregar una nueva propiedad</p>
                </div>
                
                <a href="{{ route('asesor.properties.create') }}" class="btn btn-success btn-lg px-5 py-3">
                    <i class="fas fa-plus me-2"></i>Crear Nueva Propiedad
                </a>
                
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Importante:</strong> Todas las propiedades que crees serán revisadas por el administrador antes de su publicación.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection