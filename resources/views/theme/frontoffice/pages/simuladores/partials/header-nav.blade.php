@php
    $__law = config('colombia_real_estate');
    $__active = $active ?? '';
    $__simLinks = [
        ['key' => 'hipotecario', 'route' => 'frontoffice.simulador-hipotecario', 'icon' => 'fa-home', 'label' => 'Crédito Hipotecario'],
        ['key' => 'leasing', 'route' => 'frontoffice.simulador-leasing', 'icon' => 'fa-building', 'label' => 'Leasing Habitacional'],
        ['key' => 'cartera', 'route' => 'frontoffice.simulador-cartera', 'icon' => 'fa-exchange', 'label' => 'Compra de Cartera'],
        ['key' => 'capacidad', 'route' => 'frontoffice.simulador-capacidad', 'icon' => 'fa-pie-chart', 'label' => 'Capacidad de Compra'],
        ['key' => 'gastos', 'route' => 'frontoffice.simulador-gastos', 'icon' => 'fa-file-text-o', 'label' => 'Gastos Notariales y Timbre'],
        ['key' => 'ganancia', 'route' => 'frontoffice.simulador-ganancia', 'icon' => 'fa-line-chart', 'label' => 'Ganancia Ocasional Venta'],
        ['key' => 'incremento', 'route' => 'frontoffice.simulador-incremento-arriendo', 'icon' => 'fa-percent', 'label' => 'Incremento Arriendo 5,10%'],
        ['key' => 'canon', 'route' => 'frontoffice.simulador-canon-arriendo', 'icon' => 'fa-key', 'label' => 'Canon, Prorrateo y Ley 820'],
        ['key' => 'requisitos', 'route' => 'frontoffice.simulador-requisitos-arriendo', 'icon' => 'fa-check-square-o', 'label' => 'Requisitos y Póliza Arriendo'],
        ['key' => 'rentabilidad', 'route' => 'frontoffice.simulador-rentabilidad', 'icon' => 'fa-bar-chart', 'label' => 'ROI / Comprar vs Arrendar'],
    ];
@endphp

<div class="cmi-sim-hero">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="{{ url('/') }}">Inicio</a></li>
            <li><a href="{{ url('/#tipos-de-credito') }}">Simuladores Inmobiliarios</a></li>
            <li class="active">{{ $breadcrumb ?? 'Simulador' }}</li>
        </ol>

        <div class="cmi-sim-hero-top">
            <div>
                <span class="cmi-sim-hero-pill">
                    <i class="fa fa-balance-scale"></i> {{ $lawBadge ?? 'Actualizado Normatividad Colombia ' . $__law['year'] }}
                </span>
                <h1>{{ $heading ?? 'Simulador Inmobiliario' }}</h1>
                <p class="cmi-sim-lead">{{ $lead ?? '' }}</p>
            </div>
        </div>

        <div class="cmi-law-bar">
            <span class="cmi-law-chip">SMMLV {{ $__law['year'] }}: <strong>${{ number_format($__law['smmlv'], 0, ',', '.') }}</strong></span>
            <span class="cmi-law-chip">UVT {{ $__law['year'] }} (DIAN): <strong>${{ number_format($__law['uvt'], 0, ',', '.') }}</strong></span>
            <span class="cmi-law-chip">IPC Arriendos {{ $__law['year'] }} (DANE): <strong>{{ number_format($__law['ipc_arriendo'], 2, ',', '.') }}%</strong></span>
            <span class="cmi-law-chip">Tope VIS (135 SMMLV): <strong>${{ number_format($__law['smmlv'] * $__law['vis_smmlv'], 0, ',', '.') }}</strong></span>
            <span class="cmi-law-chip">Umbral Timbre (20.000 UVT): <strong>${{ number_format($__law['uvt'] * $__law['timbre_tramo1_uvt'], 0, ',', '.') }}</strong></span>
        </div>
    </div>
</div>

<div class="container">
    <nav class="cmi-sim-switcher" aria-label="Navegación entre simuladores inmobiliarios">
        <div class="cmi-sim-switcher-row">
            <span class="cmi-sim-switcher-label"><i class="fa fa-th-large"></i> Herramientas:</span>
            @foreach($__simLinks as $item)
                @if(Route::has($item['route']))
                    <a href="{{ route($item['route']) }}" class="cmi-sim-pill-link {{ $__active === $item['key'] ? 'active' : '' }}">
                        <i class="fa {{ $item['icon'] }}"></i> {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </div>
    </nav>
</div>
