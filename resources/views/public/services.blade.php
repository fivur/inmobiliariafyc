@extends('layouts.public')

@section('title', 'Servicios - F&C Cobranzas e Inmobiliaria')

@section('content')
<div class="hero-section" style="background-image: url('{{ asset('images/Servicios.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 500px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6);"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center" style="min-height: 500px;">
            <div class="col-lg-6 text-white">
                <h1 class="display-3 fw-bold mb-4">Nuestros Servicios</h1>
                <p class="lead fs-4 mb-4">Ofrecemos una amplia gama de servicios inmobiliarios y jurídicos especializados para satisfacer todas tus necesidades en el Quindío</p>
                <div class="d-flex gap-3 flex-wrap">
                    <span class="badge bg-success fs-6 px-4 py-2">
                        <i class="fas fa-home me-2"></i>Servicios Inmobiliarios
                    </span>
                    <span class="badge bg-warning text-dark fs-6 px-4 py-2">
                        <i class="fas fa-balance-scale me-2"></i>Asesoría Jurídica
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="service-card bg-white p-4 rounded-3 shadow-sm h-100">
                <div class="text-center mb-3">
                    <i class="fas fa-home fa-3x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Venta de Propiedades</h4>
                <p class="text-muted">Te ayudamos a vender tu propiedad al mejor precio del mercado con estrategias de marketing efectivas.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Evaluación gratuita</li>
                    <li><i class="fas fa-check text-success me-2"></i>Marketing digital</li>
                    <li><i class="fas fa-check text-success me-2"></i>Asesoría legal</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card bg-white p-4 rounded-3 shadow-sm h-100">
                <div class="text-center mb-3">
                    <i class="fas fa-key fa-3x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Arriendo de Propiedades</h4>
                <p class="text-muted">Encuentra la propiedad perfecta para arrendar o arrienda tu propiedad de forma segura.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Verificación de inquilinos</li>
                    <li><i class="fas fa-check text-success me-2"></i>Contratos legales</li>
                    <li><i class="fas fa-check text-success me-2"></i>Administración</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card bg-white p-4 rounded-3 shadow-sm h-100">
                <div class="text-center mb-3">
                    <i class="fas fa-search fa-3x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Búsqueda Personalizada</h4>
                <p class="text-muted">Servicio personalizado para encontrar la propiedad que se ajuste exactamente a tus necesidades.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Búsqueda especializada</li>
                    <li><i class="fas fa-check text-success me-2"></i>Visitas programadas</li>
                    <li><i class="fas fa-check text-success me-2"></i>Asesoría completa</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card bg-white p-4 rounded-3 shadow-sm h-100">
                <div class="text-center mb-3">
                    <i class="fas fa-calculator fa-3x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Avalúos</h4>
                <p class="text-muted">Evaluaciones profesionales del valor de tu propiedad basadas en el mercado actual.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Avalúo comercial</li>
                    <li><i class="fas fa-check text-success me-2"></i>Análisis de mercado</li>
                    <li><i class="fas fa-check text-success me-2"></i>Informe detallado</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card bg-white p-4 rounded-3 shadow-sm h-100">
                <div class="text-center mb-3">
                    <i class="fas fa-file-contract fa-3x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Asesoría Legal</h4>
                <p class="text-muted">Acompañamiento legal completo en todos los procesos de compra, venta y arriendo.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Revisión de documentos</li>
                    <li><i class="fas fa-check text-success me-2"></i>Trámites notariales</li>
                    <li><i class="fas fa-check text-success me-2"></i>Registro de escrituras</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card bg-white p-4 rounded-3 shadow-sm h-100">
                <div class="text-center mb-3">
                    <i class="fas fa-tools fa-3x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Administración</h4>
                <p class="text-muted">Administramos tu propiedad para que no tengas que preocuparte por nada.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Cobro de arriendos</li>
                    <li><i class="fas fa-check text-success me-2"></i>Mantenimiento</li>
                    <li><i class="fas fa-check text-success me-2"></i>Reportes mensuales</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-8 mx-auto text-center">
            <div class="bg-light p-5 rounded-3">
                <h3 class="mb-4">¿Necesitas más información?</h3>
                <p class="lead mb-4">Contáctanos para una consulta gratuita y personalizada</p>
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-phone fa-2x text-primary mb-3"></i>
                        <h6 class="fw-bold">Teléfono</h6>
                        <p class="mb-0">+57 3164088777</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-balance-scale fa-2x text-primary mb-3"></i>
                        <h6 class="fw-bold">Email Jurídico</h6>
                        <p class="mb-0 small">juridico@fccobranzaseinmobiliaria-sas.com</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                        <h6 class="fw-bold">Oficina</h6>
                        <p class="mb-0">Armenia, Quindío</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection