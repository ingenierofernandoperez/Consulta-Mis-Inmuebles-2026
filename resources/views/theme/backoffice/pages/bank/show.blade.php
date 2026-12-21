@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle del Banco: ' . $bank->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .bk-show-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; align-items: start; }
        @media (max-width: 991px) { .bk-show-grid { grid-template-columns: 1fr; } }
        .bk-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px; margin-bottom: 18px; box-shadow: 0 3px 12px rgba(15,23,42,.04); }
        .bk-card h6 { margin: 0 0 14px; padding-bottom: 10px; border-bottom: 2px solid #f1f5f9; font-weight: 800; color: #14532d; display: flex; align-items: center; gap: 8px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.bank.index') }}" class="black-text">Bancos</a></li>
    <li class="breadcrumb-item active">{{ $bank->name }}</li>
@endsection

@section('content')
@php
    $badge = $bank->entityBadge();
    $logoUrl = $bank->logoUrl();
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'account_balance',
        'title' => $bank->name,
        'subtitle' => ($bank->entity_type ?: 'Banco') . ($bank->code ? (' · Código ACH/PSE ' . $bank->code) : ''),
        'actions' => [
            ['label' => 'Editar Entidad', 'url' => route('backoffice.bank.edit', $bank), 'icon' => 'edit', 'primary' => true],
            ['label' => 'Pasarelas de Pago', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'credit_card'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.bank.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="bk-show-grid">
        <div>
            <div class="bk-card">
                <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:16px;">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $bank->name }}" style="width:80px;height:80px;border-radius:14px;object-fit:contain;background:#fff;border:1px solid #e2e8f0;padding:6px;">
                    @else
                        <span style="width:80px;height:80px;border-radius:14px;background:{{ $bank->brandColor() }};color:#fff;font-size:26px;font-weight:900;display:inline-flex;align-items:center;justify-content:center;">
                            {{ $bank->initials() }}
                        </span>
                    @endif
                    <div>
                        <span style="display:inline-flex;align-items:center;gap:5px;background:{{ $badge['bg'] }};color:{{ $badge['color'] }};padding:4px 11px;border-radius:999px;font-size:11.5px;font-weight:800;">
                            <i class="material-icons" style="font-size:14px;">{{ $badge['icon'] }}</i> {{ $bank->entity_type ?: 'Banco' }}
                        </span>
                        <h5 style="margin:6px 0 4px;font-weight:900;color:#0f172a;">{{ $bank->name }}</h5>
                        @if(!empty($bank->website))
                            <a href="{{ $bank->website }}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-size:13px;font-weight:700;">{{ $bank->website }} ↗</a>
                        @endif
                    </div>
                </div>

                <table class="striped black-text" style="font-size:13.5px;">
                    <tbody>
                        <tr><td><strong>Código ACH / PSE:</strong></td><td>{{ $bank->code ?: 'No asignado' }}</td></tr>
                        <tr><td><strong>Slug:</strong></td><td><code>{{ $bank->slug ?: '—' }}</code></td></tr>
                        <tr><td><strong>Estado:</strong></td><td><span class="chip {{ ($bank->active === 'Si' && !$bank->trashed()) ? 'green lighten-5 green-text' : 'red lighten-5 red-text' }}">{{ $bank->trashed() ? 'En Papelera' : ($bank->active === 'Si' ? 'Activo' : 'Inactivo') }}</span></td></tr>
                        <tr><td><strong>Descripción:</strong></td><td>{{ $bank->description ?: 'Sin observaciones adicionales.' }}</td></tr>
                        <tr><td><strong>Registrado:</strong></td><td>{{ $bank->createdData() }}</td></tr>
                        <tr><td><strong>Última actualización:</strong></td><td>{{ $bank->updatedData() }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="bk-card">
                <h6><i class="material-icons">credit_card</i> Pasarelas / Canales Vinculados ({{ $relatedGateways->count() }})</h6>
                @if($relatedGateways->isEmpty())
                    <p style="font-size:13px;color:#64748b;margin:0 0 10px;">Aún no hay pasarelas configuradas con esta entidad.</p>
                @else
                    @foreach($relatedGateways as $gw)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 11px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:8px;">
                            <div>
                                <strong style="color:#0f172a;font-size:13px;">{{ $gw->name }}</strong>
                                <div style="font-size:11.5px;color:#64748b;">{{ $gw->account_type ?: $gw->type }} {{ $gw->account_id ? ('· ' . $gw->account_id) : '' }}</div>
                            </div>
                            <a href="{{ route('backoffice.paymentgateway.edit', $gw) }}" class="btn-small green darken-2 white-text" style="border-radius:8px;text-transform:none;">Configurar</a>
                        </div>
                    @endforeach
                @endif
                <a href="{{ route('backoffice.paymentgateway.create') }}" class="btn-small grey lighten-3 black-text" style="border-radius:8px;box-shadow:none;text-transform:none;font-weight:700;">
                    <i class="material-icons left">add</i>Vincular en Pasarelas de Pago
                </a>
            </div>

            <div class="bk-card">
                <h6><i class="material-icons">store</i> Agencias Asociadas ({{ $bank->agencies->count() }})</h6>
                @if($bank->agencies->isEmpty())
                    <p style="font-size:13px;color:#64748b;margin:0;">Ninguna agencia tiene asignado este banco actualmente.</p>
                @else
                    @foreach($bank->agencies as $ag)
                        <div style="padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:7px;font-size:13px;">
                            <strong style="color:#0f172a;">{{ $ag->name }}</strong>
                            @if(!empty($ag->account_number))
                                <div style="font-size:11.5px;color:#475569;">Cuenta: {{ $ag->account_number }}</div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
