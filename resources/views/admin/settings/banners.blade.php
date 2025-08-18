@extends('layouts.admin')

@section('title', 'Gestión de Banners')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-images me-2"></i>Gestión de Banners
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.banners.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Banner Inicio - Ver Propiedades -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">Banner "Ver Propiedades"</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($settings['banner_home']->value ?? '')
                                            <img src="{{ asset('storage/' . $settings['banner_home']->value) }}" 
                                                 class="img-fluid rounded mb-3" style="max-height: 150px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 150px;">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="banner_home" accept="image/*">
                                        <small class="text-muted">Slide 1 - Botón "Ver Propiedades" (1920x800px)</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Banner Publicar Propiedad -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">Banner "Publicar Propiedad"</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($settings['banner_publish']->value ?? '')
                                            <img src="{{ asset('storage/' . $settings['banner_publish']->value) }}" 
                                                 class="img-fluid rounded mb-3" style="max-height: 150px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 150px;">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="banner_publish" accept="image/*">
                                        <small class="text-muted">Slide 2 - Botón "Publicar Propiedad" (1920x800px)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Banner Propiedades -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">Banner Página Propiedades</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($settings['banner_properties']->value ?? '')
                                            <img src="{{ asset('storage/' . $settings['banner_properties']->value) }}" 
                                                 class="img-fluid rounded mb-3" style="max-height: 150px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 150px;">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="banner_properties" accept="image/*">
                                        <small class="text-muted">Tamaño recomendado: 1920x800px</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Banner Publicar -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-warning">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0">Banner Publicar Propiedad</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($settings['banner_publish']->value ?? '')
                                            <img src="{{ asset('storage/' . $settings['banner_publish']->value) }}" 
                                                 class="img-fluid rounded mb-3" style="max-height: 150px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 150px;">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="banner_publish" accept="image/*">
                                        <small class="text-muted">Tamaño recomendado: 1920x800px</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Banner Contacto -->
                            <div class="col-md-6 mb-4">
                                <div class="card border-secondary">
                                    <div class="card-header bg-secondary text-white">
                                        <h6 class="mb-0">Banner Página Contacto</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($settings['banner_contact']->value ?? '')
                                            <img src="{{ asset('storage/' . $settings['banner_contact']->value) }}" 
                                                 class="img-fluid rounded mb-3" style="max-height: 150px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 150px;">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="banner_contact" accept="image/*">
                                        <small class="text-muted">Tamaño recomendado: 1920x800px</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6><i class="fas fa-info-circle me-2"></i>Especificaciones Técnicas</h6>
                                <ul class="mb-0">
                                    <li><strong>Tamaño recomendado:</strong> 1920x800px (proporción 12:5)</li>
                                    <li><strong>Formatos aceptados:</strong> JPG, JPEG, PNG</li>
                                    <li><strong>Peso máximo:</strong> 2MB por imagen</li>
                                    <li><strong>Optimización:</strong> Comprimir antes de subir para mejor rendimiento</li>
                                </ul>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Volver
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-2"></i>Actualizar Banners
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection