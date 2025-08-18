@extends('layouts.public')

@section('title', 'Nosotros - F&C Cobranzas e Inmobiliaria')

@section('content')
<div class="hero-section" style="background-image: url('{{ asset('images/Nosotros.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 500px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center" style="min-height: 500px;">
            <div class="col-lg-6 text-white">
                <h1 class="display-3 fw-bold mb-4">F&C Cobranzas e Inmobiliaria</h1>
                <p class="lead fs-4 mb-4">Conectamos sueños con realidades inmobiliarias en el corazón del Quindío, brindando confianza, transparencia y asesoría especializada en cada transacción</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- Nuestra Historia -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-success mb-4">Nuestra Historia</h2>
                <p class="lead text-muted fs-5">F&C Cobranzas e Inmobiliaria nació con la visión de revolucionar el mercado inmobiliario del Quindío, eliminando intermediarios innecesarios y brindando un servicio integral que combina venta directa con asesoría jurídica especializada.</p>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6 text-center">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-calendar-alt fa-2x text-success"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-2">15+</h3>
                    <h5 class="fw-bold mb-2">Años de Experiencia</h5>
                    <p class="text-muted mb-0">Consolidados en el mercado inmobiliario del Quindío</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 text-center">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-2">500+</h3>
                    <h5 class="fw-bold mb-2">Familias Satisfechas</h5>
                    <p class="text-muted mb-0">Clientes que han confiado en nuestro servicio</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 text-center">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-balance-scale fa-2x text-warning"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-2">100%</h3>
                    <h5 class="fw-bold mb-2">Respaldo Legal</h5>
                    <p class="text-muted mb-0">Asesoría jurídica especializada incluida</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 text-center">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-handshake fa-2x text-info"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-2">0%</h3>
                    <h5 class="fw-bold mb-2">Intermediarios</h5>
                    <p class="text-muted mb-0">Venta directa sin comisiones ocultas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Misión y Visión -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-bullseye fa-2x text-success"></i>
                        </div>
                        <h3 class="fw-bold text-success mb-0">Nuestra Misión</h3>
                    </div>
                    <p class="text-muted fs-6">Facilitar transacciones inmobiliarias directas en el Quindío, brindando transparencia total, asesoría jurídica especializada y un proceso eficiente que beneficie tanto a compradores como vendedores, eliminando intermediarios innecesarios.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-eye fa-2x text-primary"></i>
                        </div>
                        <h3 class="fw-bold text-primary mb-0">Nuestra Visión</h3>
                    </div>
                    <p class="text-muted fs-6">Ser la empresa líder en venta directa de propiedades en el Quindío, reconocida por nuestra integridad, innovación tecnológica y excelencia en el servicio, transformando la experiencia inmobiliaria tradicional.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Valores y Diferenciadores -->
    <div class="bg-light rounded-4 p-5 mb-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark mb-3">¿Por qué elegir F&C Cobranzas e Inmobiliaria?</h3>
            <p class="text-muted">Nuestros valores y diferenciadores nos posicionan como líderes en el mercado</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 text-center">
                <div class="bg-white rounded-3 p-4 h-100 shadow-sm">
                    <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold mb-2">Confianza</h5>
                    <p class="text-muted small mb-0">Transparencia total en cada transacción</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="bg-white rounded-3 p-4 h-100 shadow-sm">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold mb-2">Agilidad</h5>
                    <p class="text-muted small mb-0">Procesos optimizados y rápidos</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="bg-white rounded-3 p-4 h-100 shadow-sm">
                    <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold mb-2">Seguridad</h5>
                    <p class="text-muted small mb-0">Respaldo jurídico en cada paso</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="bg-white rounded-3 p-4 h-100 shadow-sm">
                    <i class="fas fa-star fa-3x text-info mb-3"></i>
                    <h5 class="fw-bold mb-2">Excelencia</h5>
                    <p class="text-muted small mb-0">Servicio personalizado de calidad</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center">
        <div class="bg-success rounded-4 p-5 text-white">
            <h3 class="fw-bold mb-3">Comienza tu experiencia inmobiliaria con nosotros</h3>
            <p class="fs-5 mb-4">Descubre la diferencia de trabajar con verdaderos especialistas</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('properties.index') }}" class="btn btn-light btn-lg px-4">
                    <i class="fas fa-search me-2"></i>Ver Propiedades
                </a>
                <a href="{{ route('contact') }}" class="btn btn-warning btn-lg px-4">
                    <i class="fas fa-phone me-2"></i>Contactar Ahora
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}
</style>
@endsection