@extends('layouts.admin')

@section('title', 'Nueva Cita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-calendar-plus text-success me-2"></i>Agendar Nueva Cita</h1>
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.appointments.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="client_name" class="form-label fw-bold">
                                <i class="fas fa-user me-1"></i>Nombre del Cliente
                            </label>
                            <input type="text" class="form-control @error('client_name') is-invalid @enderror" 
                                   id="client_name" name="client_name" value="{{ old('client_name') }}" required>
                            @error('client_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="client_phone" class="form-label fw-bold">
                                <i class="fas fa-phone me-1"></i>Teléfono
                            </label>
                            <input type="tel" class="form-control @error('client_phone') is-invalid @enderror" 
                                   id="client_phone" name="client_phone" value="{{ old('client_phone') }}" required>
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
                               id="client_email" name="client_email" value="{{ old('client_email') }}" required>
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
                                <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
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
                                <i class="fas fa-calendar me-1"></i>Fecha
                            </label>
                            <input type="date" class="form-control @error('appointment_date') is-invalid @enderror" 
                                   id="appointment_date" name="appointment_date" 
                                   value="{{ old('appointment_date') }}" 
                                   min="{{ date('Y-m-d') }}" required>
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label fw-bold">
                                <i class="fas fa-clock me-1"></i>Hora
                            </label>
                            <select class="form-select" id="appointment_time" required>
                                <option value="">Seleccionar hora</option>
                                <option value="08:00">08:00 AM</option>
                                <option value="09:00">09:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="14:00">02:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="16:00">04:00 PM</option>
                                <option value="17:00">05:00 PM</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-bold">
                            <i class="fas fa-sticky-note me-1"></i>Notas Adicionales
                        </label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Información adicional sobre la cita...">{{ old('notes') }}</textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-calendar-check me-2"></i>Agendar Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-success">
                    <i class="fas fa-info-circle me-2"></i>Información
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Se enviará notificación automática
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        El cliente recibirá confirmación por email
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Podrás contactar directamente por WhatsApp
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Horarios disponibles de 8 AM a 5 PM
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('appointment_date');
    const timeSelect = document.getElementById('appointment_time');
    
    // Combinar fecha y hora en un campo oculto
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const date = dateInput.value;
        const time = timeSelect.value;
        
        if (date && time) {
            const datetime = date + ' ' + time + ':00';
            
            // Crear campo oculto con la fecha completa
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'appointment_date';
            hiddenInput.value = datetime;
            form.appendChild(hiddenInput);
            
            // Remover el name del campo de fecha original
            dateInput.removeAttribute('name');
        }
    });
});
</script>
@endsection