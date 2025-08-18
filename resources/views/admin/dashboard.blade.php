@extends('layouts.admin')

@section('title', 'Dashboard - Estadísticas')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="fas fa-chart-line me-2"></i>Dashboard - Estadísticas</h1>
        <p class="text-muted">Panel de control con métricas del sistema</p>
    </div>
</div>

<!-- Configuraciones del Sitio -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Configuraciones del Sitio</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.settings.calculator') }}" class="btn btn-warning btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                            <i class="fas fa-calculator fa-2x mb-2"></i>
                            <strong>Calculadora</strong>
                            <small>Configurar calculadora notarial</small>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.settings.watermark') }}" class="btn btn-info btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                            <i class="fas fa-image fa-2x mb-2"></i>
                            <strong>Marca de Agua</strong>
                            <small>Gestionar marcas de agua</small>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.settings.banners') }}" class="btn btn-success btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                            <i class="fas fa-images fa-2x mb-2"></i>
                            <strong>Banners</strong>
                            <small>Cambiar banners principales</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_properties'] }}</h4>
                        <p class="mb-0">Total Propiedades</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-home fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['active_properties'] }}</h4>
                        <p class="mb-0">Propiedades Activas</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_inquiries'] }}</h4>
                        <p class="mb-0">Total Consultas</p>
                        <small>({{ $stats['pending_inquiries'] }} pendientes)</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-envelope fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_favorites'] }}</h4>
                        <p class="mb-0">Favoritos</p>
                        <small>{{ $stats['active_alerts'] }} alertas activas</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-heart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Propiedades más populares -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-star me-2"></i>Propiedades Más Populares</h5>
            </div>
            <div class="card-body">
                @if($popularProperties->count() > 0)
                    @foreach($popularProperties as $property)
                    <div class="d-flex align-items-center mb-3">
                        @if($property->images && count($property->images) > 0)
                            <img src="{{ asset('storage/' . $property->images[0]) }}" 
                                 class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-home text-muted"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ Str::limit($property->title, 30) }}</h6>
                            <small class="text-muted">{{ $property->location }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary">{{ $property->favorites_count }} ❤️</span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted">No hay datos de popularidad aún</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Gráfico de consultas por mes -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar me-2"></i>Consultas por Mes</h5>
            </div>
            <div class="card-body">
                <canvas id="inquiriesChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Propiedades por tipo -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-pie me-2"></i>Propiedades por Tipo</h5>
            </div>
            <div class="card-body">
                <canvas id="typeChart" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Propiedades por modalidad -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-doughnut me-2"></i>Propiedades por Modalidad</h5>
            </div>
            <div class="card-body">
                <canvas id="modalityChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico de consultas por mes
const inquiriesData = @json($inquiriesByMonth);
const inquiriesCtx = document.getElementById('inquiriesChart').getContext('2d');
new Chart(inquiriesCtx, {
    type: 'line',
    data: {
        labels: inquiriesData.map(item => `${item.month}/${item.year}`),
        datasets: [{
            label: 'Consultas',
            data: inquiriesData.map(item => item.count),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Gráfico de propiedades por tipo
const typeData = @json($propertiesByType);
const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'doughnut',
    data: {
        labels: typeData.map(item => item.type.charAt(0).toUpperCase() + item.type.slice(1)),
        datasets: [{
            data: typeData.map(item => item.count),
            backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14', '#20c997', '#6c757d']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Gráfico de propiedades por modalidad
const modalityData = @json($propertiesByModality);
const modalityCtx = document.getElementById('modalityChart').getContext('2d');
new Chart(modalityCtx, {
    type: 'pie',
    data: {
        labels: modalityData.map(item => item.modality.charAt(0).toUpperCase() + item.modality.slice(1)),
        datasets: [{
            data: modalityData.map(item => item.count),
            backgroundColor: ['#28a745', '#007bff', '#ffc107']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
@endsection