@extends('layouts.admin')

@section('title', 'Gestión de Propiedades')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Propiedades</h1>
    <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nueva Propiedad
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Ubicación</th>
                        <th>Tipo</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td>{{ $property->title }}</td>
                            <td>{{ $property->location }}</td>
                            <td>
                                <span class="badge bg-{{ $property->type == 'venta' ? 'success' : 'info' }}">
                                    {{ ucfirst($property->type) }}
                                </span>
                            </td>
                            <td>${{ number_format($property->price) }}</td>
                            <td>
                                <span class="badge bg-{{ $property->status ? 'success' : 'danger' }}">
                                    {{ $property->status ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.properties.edit', $property) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.properties.technical-sheet', $property->id) }}" class="btn btn-sm btn-outline-success" title="Generar Ficha Técnica PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar propiedad?')" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay propiedades registradas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $properties->links() }}
    </div>
</div>
@endsection