@extends('theme.backoffice.layouts.admin')

@section('title', 'Parámetros Globales 2026 · Sistemas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Parámetros Globales 2026</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'tune',
        'title' => 'Centro de Parámetros Globales (Laboral 2026 · Tributario · Seguridad)',
        'subtitle' => 'Los valores modificados aquí se aplican en tiempo real al motor de Nómina RRHH (Ley 2466/2025) y al módulo de Contabilidad PUC',
        'actions' => [
            ['url' => route('backoffice.sistemas.index'), 'label' => 'Panel Sistemas', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    <form method="POST" action="{{ route('backoffice.sistemas.settings.update') }}">
        @csrf
        @php
            $groupLabels = [
                'laboral_2026' => 'Parámetros Laborales Colombia 2026 (Cartilla del Trabajo · Ley 2466/2025)',
                'tributario_2026' => 'Parámetros Tributarios y Contables 2026 (DIAN / PUC)',
                'seguridad' => 'Seguridad, Logs y Alertas Administrativas',
                'general' => 'Configuración General de Plataforma',
            ];
        @endphp
        @foreach($settingsByGroup as $group => $items)
            <div class="cmi-erp-card">
                <div class="cmi-erp-card-head">
                    <h6><i class="material-icons">settings</i> {{ $groupLabels[$group] ?? strtoupper($group) }}</h6>
                </div>
                <div class="cmi-erp-card-body">
                    <div class="cmi-erp-form-grid">
                        @foreach($items as $st)
                            <div class="cmi-erp-field">
                                <label>{{ $st->label }}</label>
                                <input type="{{ $st->value_type === 'number' ? 'number' : 'text' }}"
                                    step="any"
                                    name="settings[{{ $st->setting_key }}]"
                                    class="cmi-erp-inp browser-default"
                                    value="{{ $st->setting_value }}">
                                @if($st->description)
                                    <small style="color:#64748b;font-size:0.72rem;">{{ $st->description }}</small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
            <button type="submit" class="cmi-erp-btn is-green">
                <i class="material-icons">save</i> Guardar Todos los Parámetros Globales
            </button>
        </div>
    </form>
</div>
@endsection
