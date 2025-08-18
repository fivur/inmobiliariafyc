@extends('layouts.admin')

@section('title', 'Editar Cita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-calendar-edit text-warning me-2"></i>Editar Cita</h1>
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="client_name" class="form-label fw-bold">
                                <i class="fas fa-user me-1"></i>Nombre del Cliente
                            </label>
                            <input type="text" class="form-control @error('client_name') is-invalid @enderror" 
                                   id="client_name" name="client_name" value="{{ old('client_name', $appointment->client_name) }}" required>
                            @error('client_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="client_phone" class="form-label fw-bold">
                                <i class="fas fa-phone me-1"></i>Teléfono
                            </label>
                            <input type="tel" class="form-control @error('client_phone') is-invalid @enderror" 
                                   id="client_phone" name="client_phone" value="{{ old('client_phone', $appointment->client_phone) }}" required>
                            @error('client_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="client_email" class="form-label fw-bold">
                            <i class="fas fa-envelope me-1"></i>Email del Cliente
                        </label>
                        <input type="email" class="form-control @error('client_email') is-invalid @enderror" 
                               id="client_email" name="client_email" value="{{ old('client_email', $appointment->client_email) }}" required>
                        @error('client_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="property_id" class="form-label fw-bold">
                            <i class="fas fa-home me-1"></i>Propiedad
                        </label>
                        <select class="form-select @error('property_id') is-invalid @enderror" 
                                id="property_id" name="property_id" required>
                            <option value="">Seleccionar propiedad</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ old('property_id', $appointment->property_id) == $property->id ? 'selected' : '' }}>
                                    {{ $property->title }} - {{ $property->location }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="appointment_date" class="form-label fw-bold">
                                <i class="fas fa-calendar me-1"></i>Fecha y Hora
                            </label>
                            <input type="datetime-local" class="form-control @error('appointment_date') is-invalid @enderror" 
                                   id="appointment_date" name="appointment_date" 
                                   value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d\TH:i')) }}" required>
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-flag me-1"></i>Estado
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status', $appointment->status) == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="confirmed" {{ old('status', $appointment->status) == 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                                <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Completada</option>
                                <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-bold">
                            <i class="fas fa-sticky-note me-1"></i>Notas Adicionales
                        </label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Información adicional sobre la cita...">{{ old('notes', $appointment->notes) }}</textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="fas fa-save me-2"></i>Actualizar Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-info">
                    <i class="fas fa-info-circle me-2"></i>Información de la Cita
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <strong>Creada:</strong> {{ $appointment->created_at->format('d/m/Y H:i') }}
                    </li>
                    <li class="mb-2">
                        <strong>Última actualización:</strong> {{ $appointment->updated_at->format('d/m/Y H:i') }}
                    </li>
                    <li class="mb-2">
                        <strong>Estado actual:</strong> 
                        <span class="badge bg-{{ $appointment->status == 'pending' ? 'warning' : ($appointment->status == 'confirmed' ? 'success' : ($appointment->status == 'completed' ? 'info' : 'danger')) }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </li>
                </ul>
                
                <hr>
                
                <h6 class="text-success">Contacto Rápido</h6>
                <div class="d-grid gap-2">
                    <a href="tel:{{ $appointment->client_phone }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-phone me-1"></i>Llamar
                    </a>
                    <a href="https://wa.me/57{{ $appointment->client_phone }}" target="_blank" class="btn btn-outline-success btn-sm">
                        <i class="fab fa-whatsapp me-1"></i>WhatsApp
                    </a>
                    <a href="mailto:{{ $appointment->client_email }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-envelope me-1"></i>Email
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection