@extends('layouts.app') <!-- Asumiendo que el layout principal es app -->

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard de Analytics (GA4)</h2>
        <span class="badge bg-secondary">Esqueleto / Vista Previa</span>
    </div>

    @if(isset($usuarios[0]['error']) || isset($usuarios[0]['warning']))
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            {{ $usuarios[0]['error'] ?? $usuarios[0]['warning'] }}
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    Usuarios y Sesiones (Últimos 7 días)
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Usuarios Activos</th>
                                <th>Sesiones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usuarios as $row)
                                <tr>
                                    <td>{{ $row['activeUsers'] ?? '0' }}</td>
                                    <td>{{ $row['sessions'] ?? '0' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2">No hay datos disponibles.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    Páginas Más Vistas (Últimos 30 días)
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Página (Ruta)</th>
                                <th>Vistas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paginas as $row)
                                <tr>
                                    <td>{{ $row['pagePath'] ?? '-' }}</td>
                                    <td>{{ $row['screenPageViews'] ?? '0' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2">No hay datos disponibles.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    Navegadores Principales (Últimos 14 días)
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Navegador</th>
                                <th>Sesiones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($navegadores as $row)
                                <tr>
                                    <td>{{ $row['browser'] ?? '-' }}</td>
                                    <td>{{ $row['sessions'] ?? '0' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2">No hay datos disponibles.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-dark text-white">
                    Países Principales (Últimos 14 días)
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>País</th>
                                <th>Sesiones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paises as $row)
                                <tr>
                                    <td>{{ $row['country'] ?? '-' }}</td>
                                    <td>{{ $row['sessions'] ?? '0' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2">No hay datos disponibles.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h5>Instrucciones de Configuración:</h5>
        <ul>
            <li>Configura tu <code>GA4_PROPERTY_ID</code> en el archivo <code>.env</code></li>
            <li>Coloca el archivo JSON de credenciales de Google Cloud en <code>storage/app/analytics/credentials.json</code></li>
        </ul>
    </div>
</div>
@endsection
