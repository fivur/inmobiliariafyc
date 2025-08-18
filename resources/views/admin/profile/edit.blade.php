@extends('layouts.admin')

@section('title', 'Mi Perfil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user-cog me-2"></i>Mi Perfil</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-edit me-2"></i>Información Personal</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-warning mb-3">
                        <i class="fas fa-lock me-2"></i>Cambiar Contraseña (Opcional)
                    </h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Contraseña actual</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               name="current_password">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Solo requerida si deseas cambiar la contraseña</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input type="password" class="form-control" name="password_confirmation">
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Guardar Cambios
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-info-circle me-2"></i>Información de la Cuenta</h6>
            </div>
            <div class="card-body">
                <p><strong>Rol:</strong> Administrador</p>
                <p><strong>Cuenta creada:</strong><br>{{ auth()->user()->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Última actualización:</strong><br>{{ auth()->user()->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6><i class="fas fa-shield-alt me-2"></i>Seguridad</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Recomendaciones:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Usa una contraseña segura</li>
                        <li>Cambia tu contraseña regularmente</li>
                        <li>No compartas tus credenciales</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection