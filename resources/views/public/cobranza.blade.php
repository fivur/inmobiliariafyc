@extends('layouts.public')

@section('title', 'Cobranza - Recuperación de Cartera | F&C Cobranzas e Inmobiliaria')
@section('description', 'Servicios especializados en recuperación de cartera para conjuntos residenciales, centros comerciales y empresas. Cobranza pre-jurídica y jurídica con resultados garantizados.')

@section('content')
<!-- Hero Section -->
<div class="hero-section" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 600px; position: relative;">
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center" style="min-height: 600px;">
            <div class="col-lg-8 text-white">
                <h1 class="display-3 fw-bold mb-4">Recuperación de Cartera: Confianza y Resultados</h1>
                <p class="lead fs-4 mb-4">Transformamos su cartera morosa en flujo de caja efectivo con métodos profesionales y empáticos</p>
                <a href="#contacto" class="btn btn-success btn-lg px-5 py-3">
                    <i class="fas fa-phone me-2"></i>Consulta Gratuita
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Introducción -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold text-success mb-4">Su Solución en Recuperación de Cartera</h2>
                    <p class="lead text-muted fs-5">¿Está la cartera de su conjunto residencial, centro comercial o empresa afectando su liquidez y operación? En F&C Cobranzas e Inmobiliaria S.A.S., entendemos los desafíos que enfrenta. Nos especializamos en la recuperación de cartera de manera profesional y empática, transformando el problema en una solución sostenible para usted.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Servicios -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-dark mb-3">Nuestros Servicios</h2>
            <p class="text-muted">Soluciones integrales para la recuperación efectiva de su cartera</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-search-dollar fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Diagnóstico de Cartera</h4>
                        <p class="text-muted">Analizamos la situación de la cartera morosa para entender las causas y definir la mejor estrategia de recuperación.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-balance-scale fa-2x text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Cobranza Pre-jurídica y Jurídica</h4>
                        <p class="text-muted">Utilizamos métodos efectivos de contacto y negociación, priorizando el diálogo para llegar a acuerdos de pago. Si es necesario, contamos con un equipo legal para llevar el proceso a instancias judiciales.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-handshake fa-2x text-warning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Negociación y Acuerdos de Pago</h4>
                        <p class="text-muted">Facilitamos la comunicación entre las partes para estructurar acuerdos de pago justos y viables, asegurando el cumplimiento de los compromisos.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-chart-line fa-2x text-info"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Reportes y Seguimiento</h4>
                        <p class="text-muted">Mantenemos a nuestros clientes informados en tiempo real con reportes detallados y acceso a nuestra plataforma de seguimiento, garantizando total transparencia.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Clientes -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-dark mb-3">Nuestros Clientes</h2>
            <p class="text-muted">Confianza de diferentes sectores</p>
        </div>
        
        <div class="row text-center g-4">
            <div class="col-lg-4 col-md-6">
                <div class="p-4">
                    <i class="fas fa-building fa-4x text-primary mb-3"></i>
                    <h5 class="fw-bold">Conjuntos Residenciales</h5>
                    <p class="text-muted">Administración de cuotas de mantenimiento y servicios comunes</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="p-4">
                    <i class="fas fa-store fa-4x text-success mb-3"></i>
                    <h5 class="fw-bold">Centros Comerciales</h5>
                    <p class="text-muted">Recuperación de cánones de arrendamiento y servicios</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="p-4">
                    <i class="fas fa-industry fa-4x text-warning mb-3"></i>
                    <h5 class="fw-bold">Empresas</h5>
                    <p class="text-muted">Cobranza de facturas vencidas y obligaciones comerciales</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nuestros Aliados Estratégicos -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-dark mb-3">Nuestros Aliados Estratégicos</h2>
            <p class="text-muted">Trabajamos con las mejores empresas y conjuntos residenciales del Quindío</p>
        </div>
        
        @php
            $partners = App\Models\PartnerCompany::active()->ordered()->get();
        @endphp
        
        @if($partners->count() > 0)
        <div class="row justify-content-center align-items-center g-4">
            @foreach($partners as $partner)
            <div class="col-6 col-md-3 col-lg-2 text-center">
                <div class="partner-item p-3">
                    @if($partner->logo)
                        <div class="partner-logo mb-2">
                            <img src="{{ asset('storage/' . $partner->logo) }}" 
                                 alt="{{ $partner->name }}" 
                                 class="rounded-circle" 
                                 style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #e9ecef;">
                        </div>
                    @endif
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.85rem;">{{ $partner->name }}</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">{{ Str::limit($partner->description, 50) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<!-- FAQ -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h2 class="display-6 fw-bold text-dark mb-3">Preguntas Frecuentes</h2>
                    <p class="text-muted">Resolvemos sus dudas sobre nuestros servicios</p>
                </div>
                
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                ¿Cuál es la diferencia entre cobranza pre-jurídica y jurídica?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                La cobranza pre-jurídica se basa en contacto directo, negociación y acuerdos de pago voluntarios. La cobranza jurídica involucra procesos legales cuando los métodos amigables no son efectivos.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                ¿Qué tipo de clientes manejan?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Trabajamos con conjuntos residenciales, centros comerciales, empresas de servicios, instituciones educativas y cualquier organización que requiera recuperación de cartera.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                ¿Cuánto tiempo tarda el proceso?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                El tiempo varía según cada caso. La cobranza pre-jurídica puede tomar de 30 a 90 días, mientras que los procesos jurídicos pueden extenderse de 6 meses a 2 años dependiendo de la complejidad.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                ¿Cómo garantizan la transparencia del proceso?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Proporcionamos reportes periódicos detallados, acceso a nuestra plataforma de seguimiento en línea y comunicación constante sobre el progreso de cada caso.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-success text-white" id="contacto">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-4">Recupere sus activos con confianza</h2>
                <p class="lead mb-4">No permita que la cartera morosa afecte su operación. Contáctenos hoy para una evaluación gratuita y personalizada.</p>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-4 text-center">
                        <i class="fas fa-phone fa-2x mb-3"></i>
                        <h6 class="fw-bold">Teléfono</h6>
                        <p class="mb-0">+57 3164088777</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-envelope fa-2x mb-3"></i>
                        <h6 class="fw-bold">Email Cobranza</h6>
                        <p class="mb-0 small">cobranza@fccobranzaseinmobiliaria-sas.com</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-clock fa-2x mb-3"></i>
                        <h6 class="fw-bold">Horario</h6>
                        <p class="mb-0">Lun - Vie: 8:00 AM - 6:00 PM</p>
                    </div>
                </div>
                
                <a href="https://wa.me/573164088777?text=Hola, necesito información sobre servicios de recuperación de cartera" class="btn btn-warning btn-lg px-5 py-3 me-3" target="_blank">
                    <i class="fab fa-whatsapp me-2"></i>WhatsApp
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                    <i class="fas fa-envelope me-2"></i>Contáctenos
                </a>
            </div>
        </div>
    </div>
</section>
@endsection