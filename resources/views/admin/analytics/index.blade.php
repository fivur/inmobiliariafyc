@extends('layouts.admin')

@section('title', 'Estadísticas y SEO')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-chart-line text-success me-2"></i>Estadísticas y SEO</h1>
    <div class="text-muted">
        <i class="fas fa-sync-alt me-1"></i>Actualizado: {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

<!-- Estadísticas Generales -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $stats['total_properties'] }}</h4>
                        <p class="mb-0">Total Propiedades</p>
                    </div>
                    <i class="fas fa-home fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $stats['active_properties'] }}</h4>
                        <p class="mb-0">Propiedades Activas</p>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ number_format($analytics['monthly_visits']) }}</h4>
                        <p class="mb-0">Visitas Mensuales</p>
                    </div>
                    <i class="fas fa-users fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $analytics['bounce_rate'] }}%</h4>
                        <p class="mb-0">Tasa de Rebote</p>
                    </div>
                    <i class="fas fa-chart-bar fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Analíticas Web -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-analytics me-2"></i>Analíticas Web</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-success">Páginas Más Visitadas</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Página</th>
                                        <th>Visitas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($analytics['top_pages'] as $page)
                                    <tr>
                                        <td>{{ $page['page'] }}</td>
                                        <td><span class="badge bg-success">{{ number_format($page['visits']) }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-success">Posicionamiento Keywords</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Palabra Clave</th>
                                        <th>Posición</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($analytics['top_keywords'] as $keyword)
                                    <tr>
                                        <td>{{ $keyword['keyword'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $keyword['position'] <= 3 ? 'success' : ($keyword['position'] <= 10 ? 'warning' : 'danger') }}">
                                                #{{ $keyword['position'] }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recomendaciones SEO -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Recomendaciones SEO</h5>
            </div>
            <div class="card-body">
                @foreach($seo_recommendations as $recommendation)
                <div class="alert alert-{{ $recommendation['type'] }} alert-sm mb-3">
                    <h6 class="alert-heading mb-1">{{ $recommendation['title'] }}</h6>
                    <p class="mb-1 small">{{ $recommendation['description'] }}</p>
                    @if(isset($recommendation['action']))
                    <small class="text-muted">
                        <i class="fas fa-arrow-right me-1"></i>{{ $recommendation['action'] }}
                    </small>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Herramientas SEO -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Herramientas SEO</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="fas fa-sitemap fa-2x text-success mb-2"></i>
                                <h6>Sitemap</h6>
                                <a href="/sitemap.xml" target="_blank" class="btn btn-outline-success btn-sm">Ver Sitemap</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <i class="fas fa-robot fa-2x text-info mb-2"></i>
                                <h6>Robots.txt</h6>
                                <a href="/robots.txt" target="_blank" class="btn btn-outline-info btn-sm">Ver Robots</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="fas fa-search fa-2x text-warning mb-2"></i>
                                <h6>Google Search</h6>
                                <a href="https://search.google.com/search-console" target="_blank" class="btn btn-outline-warning btn-sm">Search Console</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                                <h6>Analytics</h6>
                                <a href="https://analytics.google.com" target="_blank" class="btn btn-outline-primary btn-sm">Google Analytics</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection