@extends('layouts.public')

@section('title', 'Contacto - F&C Cobranzas e Inmobiliaria')

@section('content')
<div class="hero-section position-relative text-white py-5" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/Contacto.jpg') }}') center center/cover no-repeat; min-height: 500px; background-attachment: fixed;">
    <div class="container h-100">
        <div class="row align-items-center h-100">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Contáctanos</h1>
                <p class="lead mb-4">Estamos aquí para ayudarte a encontrar la propiedad perfecta. ¡Ponte en contacto con nosotros!</p>
                <div class="d-flex flex-wrap gap-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-phone me-2"></i>
                        <span>+57 3164088777</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-envelope me-2"></i>
                        <span>Contacto por departamentos</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="mb-4">Envíanos un mensaje</h3>
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nombre completo</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">Asunto</label>
                                <select class="form-select @error('subject') is-invalid @enderror" id="subject" name="subject" required>
                                    <option value="">Selecciona un asunto</option>
                                    <option value="compra" {{ old('subject') == 'compra' ? 'selected' : '' }}>Compra de propiedad</option>
                                    <option value="venta" {{ old('subject') == 'venta' ? 'selected' : '' }}>Venta de propiedad</option>
                                    <option value="arriendo" {{ old('subject') == 'arriendo' ? 'selected' : '' }}>Arriendo de propiedad</option>
                                    <option value="consulta" {{ old('subject') == 'consulta' ? 'selected' : '' }}>Consulta general</option>
                                    <option value="otro" {{ old('subject') == 'otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Mensaje</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required placeholder="Cuéntanos cómo podemos ayudarte...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Enviar mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="mb-4">Información de contacto</h4>
                    
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-map-marker-alt text-primary me-3 fa-lg"></i>
                        <div>
                            <strong>Dirección</strong><br>
                            <span class="text-muted">Armenia, Quindío<br>Colombia</span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-phone text-primary me-3 fa-lg"></i>
                        <div>
                            <strong>Teléfono</strong><br>
                            <span class="text-muted">+57 3164088777</span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="text-primary fw-bold mb-3"><i class="fas fa-envelope me-2"></i>Correos por Departamento</h6>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block"><i class="fas fa-home me-1 text-success"></i><strong>Inmobiliaria</strong></small>
                            <span class="small">inmobiliaria@fccobranzaseinmobiliaria-sas.com</span>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block"><i class="fas fa-balance-scale me-1 text-warning"></i><strong>Jurídico</strong></small>
                            <span class="small">juridico@fccobranzaseinmobiliaria-sas.com</span>
                        </div>
                        
                        <div class="mb-0">
                            <small class="text-muted d-block"><i class="fas fa-file-invoice-dollar me-1 text-info"></i><strong>Cobranza</strong></small>
                            <span class="small">cobranza@fccobranzaseinmobiliaria-sas.com</span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <i class="fas fa-clock text-primary me-3 fa-lg"></i>
                        <div>
                            <strong>Horarios</strong><br>
                            <span class="text-muted">Lun - Vie: 8:00 AM - 6:00 PM<br>Sáb: 9:00 AM - 2:00 PM</span>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">Síguenos</h5>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                    <h5>¿Necesitas ayuda inmediata?</h5>
                    <p class="text-muted">Llámanos ahora y te atenderemos de inmediato</p>
                    <a href="tel:+573164088777" class="btn btn-success">
                        <i class="fas fa-phone me-2"></i>Llamar ahora
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-12">
                <h3 class="mb-4">Ubicación</h3>
                <div class="ratio ratio-21x9">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.9654458!2d-74.0817!3d4.6097!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNMKwMzYnMzUuMCJOIDc0wrAwNCc1NC4wIlc!5e0!3m2!1ses!2sco!4v1234567890"
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection