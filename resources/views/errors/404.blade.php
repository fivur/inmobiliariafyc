@extends('layouts.public')

@section('title', 'Página no encontrada - Venta Directa Quindio')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <div class="py-5">
                <i class="fas fa-home fa-5x text-muted mb-4"></i>
                <h1 class="display-1 fw-bold text-primary">404</h1>
                <h2 class="mb-4">¡Oops! Página no encontrada</h2>
                <p class="lead text-muted mb-5">
                    La página que buscas no existe o ha sido movida. 
                    Pero no te preocupes, tenemos muchas propiedades esperándote.
                </p>
                
                <div class="row g-3 justify-content-center">
                    <div class="col-auto">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Ir al Inicio
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('properties.index') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-search me-2"></i>Ver Propiedades
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('contact') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-phone me-2"></i>Contactar
                        </a>
                    </div>
                </div>
                
                <div class="mt-5">
                    <h4>¿Buscabas algo específico?</h4>
                    <div class="row g-2 justify-content-center mt-3">
                        <div class="col-auto">
                            <a href="{{ route('properties.sale') }}" class="btn btn-outline-secondary">Propiedades en Venta</a>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('properties.rent') }}" class="btn btn-outline-secondary">Propiedades en Arriendo</a>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('about') }}" class="btn btn-outline-secondary">Nosotros</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection