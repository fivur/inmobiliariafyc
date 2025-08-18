@extends('layouts.admin')

@section('title', 'Redes Sociales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fab fa-facebook text-primary me-2"></i>Configuración de Redes Sociales</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i>Enlaces de Redes Sociales</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.social-media.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fab fa-facebook text-primary me-1"></i>Facebook
                            </label>
                            <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" 
                                   name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}" 
                                   placeholder="https://facebook.com/tu-pagina">
                            @error('facebook_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fab fa-instagram text-danger me-1"></i>Instagram
                            </label>
                            <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" 
                                   name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" 
                                   placeholder="https://instagram.com/tu-cuenta">
                            @error('instagram_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fab fa-tiktok text-dark me-1"></i>TikTok
                            </label>
                            <input type="url" class="form-control @error('tiktok_url') is-invalid @enderror" 
                                   name="tiktok_url" value="{{ old('tiktok_url', $settings->tiktok_url) }}" 
                                   placeholder="https://tiktok.com/@tu-cuenta">
                            @error('tiktok_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fab fa-youtube text-danger me-1"></i>YouTube
                            </label>
                            <input type="url" class="form-control @error('youtube_url') is-invalid @enderror" 
                                   name="youtube_url" value="{{ old('youtube_url', $settings->youtube_url) }}" 
                                   placeholder="https://youtube.com/c/tu-canal">
                            @error('youtube_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fab fa-whatsapp text-success me-1"></i>WhatsApp
                        </label>
                        <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" 
                               name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" 
                               placeholder="573164088777">
                        <small class="text-muted">Número con código de país (ej: 573164088777)</small>
                        @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-success mb-3">Opciones de Visualización</h6>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="show_on_properties" value="1" 
                               {{ $settings->show_on_properties ? 'checked' : '' }}>
                        <label class="form-check-label">
                            Mostrar redes sociales en las páginas de propiedades
                        </label>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="auto_share_properties" value="1" 
                               {{ $settings->auto_share_properties ? 'checked' : '' }}>
                        <label class="form-check-label">
                            Generar enlaces automáticos para compartir propiedades
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Guardar Configuración
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-info">
                    <i class="fas fa-info-circle me-2"></i>Vista Previa
                </h5>
                
                <div class="mb-3">
                    <h6>Redes Sociales:</h6>
                    <div class="d-flex gap-2">
                        @if($settings->facebook_url)
                            <a href="{{ $settings->facebook_url }}" target="_blank" class="btn btn-primary btn-sm">
                                <i class="fab fa-facebook"></i>
                            </a>
                        @endif
                        @if($settings->instagram_url)
                            <a href="{{ $settings->instagram_url }}" target="_blank" class="btn btn-danger btn-sm">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if($settings->tiktok_url)
                            <a href="{{ $settings->tiktok_url }}" target="_blank" class="btn btn-dark btn-sm">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        @endif
                        @if($settings->youtube_url)
                            <a href="{{ $settings->youtube_url }}" target="_blank" class="btn btn-danger btn-sm">
                                <i class="fab fa-youtube"></i>
                            </a>
                        @endif
                        @if($settings->whatsapp_number)
                            <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                    </div>
                </div>
                
                <hr>
                
                <h6 class="text-success">Funcionalidades:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Enlaces aparecen en propiedades
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-share text-info me-2"></i>
                        Botones de compartir automáticos
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-mobile text-warning me-2"></i>
                        WhatsApp directo desde propiedades
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection