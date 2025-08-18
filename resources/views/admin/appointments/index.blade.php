@extends('layouts.admin')

@section('title', 'Agenda de Citas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-calendar-alt text-success me-2"></i>Agenda de Citas</h1>
    <a href="{{ route('admin.appointments.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-1"></i>Nueva Cita
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3>{{ $appointments->where('status', 'pending')->count() }}</h3>
                <p class="mb-0">Pendientes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>{{ $appointments->where('status', 'confirmed')->count() }}</h3>
                <p class="mb-0">Confirmadas</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $appointments->where('status', 'completed')->count() }}</h3>
                <p class="mb-0">Completadas</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3>{{ $appointments->where('status', 'cancelled')->count() }}</h3>
                <p class="mb-0">Canceladas</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Propiedad</th>
                        <th>Fecha/Hora</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        <tr>
                            <td>
                                <strong>{{ $appointment->client_name }}</strong><br>
                                <small class="text-muted">{{ $appointment->client_email }}</small>
                            </td>
                            <td>{{ $appointment->property->title }}</td>
                            <td>
                                <strong>{{ $appointment->appointment_date->format('d/m/Y') }}</strong><br>
                                <small>{{ $appointment->appointment_date->format('H:i') }}</small>
                            </td>
                            <td>
                                <a href="tel:{{ $appointment->client_phone }}" class="text-decoration-none">
                                    {{ $appointment->client_phone }}
                                </a><br>
                                <a href="https://wa.me/57{{ $appointment->client_phone }}" target="_blank" class="btn btn-success btn-sm mt-1">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-{{ $appointment->status == 'pending' ? 'warning' : ($appointment->status == 'confirmed' ? 'success' : ($appointment->status == 'completed' ? 'info' : 'danger')) }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar cita?')" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay citas agendadas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $appointments->links() }}
    </div>
</div>
@endsection