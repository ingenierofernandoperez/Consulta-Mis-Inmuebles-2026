@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Pasarela: ' . $paymentgateway->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.paymentgateway.index') }}" style="color:black;">Pasarelas de Pago</a></li>
    <li class="breadcrumb-item active">{{ $paymentgateway->name }}</li>
@endsection

@section('content')
@php
    $maskSecret = function ($val) {
        $v = trim((string) $val);
        if ($v === '') return '— No configurada —';
        if (strlen($v) <= 10) return str_repeat('•', strlen($v));
        return substr($v, 0, 6) . str_repeat('•', 8) . substr($v, -4);
    };
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $meta['material_icon'] ?? 'credit_card',
        'title' => $paymentgateway->name,
        'subtitle' => $paymentgateway->description ?: ($meta['description'] ?? ''),
        'actions' => [
            ['label' => 'Configurar Llaves', 'url' => route('backoffice.paymentgateway.edit', $paymentgateway), 'icon' => 'settings', 'primary' => true],
            ['label' => 'Listado de Pasarelas', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="row">
        <div class="col s12 l7">
            <div class="card" style="border-radius:14px;">
                <div class="card-content">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
                        <h5 style="margin:0;font-weight:800;color:#0f172a;">Configuración Activa</h5>
                        @if($readiness['ready'])
                            <span style="background:#dcfce7;color:#166534;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:800;">✓ Lista para recibir pagos</span>
                        @else
                            <span style="background:#fef3c7;color:#92400e;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:800;">⚠ Falta: {{ implode(', ', $readiness['missing']) }}</span>
                        @endif
                    </div>

                    <table class="striped">
                        <tbody>
                            <tr><th style="width:38%;">Proveedor / Código</th><td><strong>{{ strtoupper($paymentgateway->resolvedCode()) }}</strong> ({{ $paymentgateway->type }})</td></tr>
                            <tr><th>Estado en Web</th><td>{{ $paymentgateway->active === 'Si' ? 'Activa en /pagos' : 'Inactiva' }}</td></tr>
                            <tr><th>Entorno</th><td>{{ $paymentgateway->isManualGateway() ? 'Canal Directo' : ($paymentgateway->test_mode === 'Si' ? 'Modo Pruebas (Sandbox)' : 'Producción (Live)') }}</td></tr>
                            <tr><th>Medios Soportados</th><td>{{ implode(' · ', $paymentgateway->methodsList()) }}</td></tr>
                            @if($paymentgateway->isOnlineGateway())
                                <tr><th>Llave Pública / API</th><td style="font-family:monospace;">{{ $paymentgateway->public_key ?: '—' }}</td></tr>
                                <tr><th>Llave Privada / Token</th><td style="font-family:monospace;">{{ $maskSecret($paymentgateway->private_key) }}</td></tr>
                                <tr><th>Merchant / Cust ID</th><td style="font-family:monospace;">{{ $paymentgateway->merchant_id ?: '—' }}</td></tr>
                                <tr><th>Account ID</th><td style="font-family:monospace;">{{ $paymentgateway->account_id ?: '—' }}</td></tr>
                                <tr><th>Secreto Integridad</th><td style="font-family:monospace;">{{ $maskSecret($paymentgateway->integrity_secret) }}</td></tr>
                                <tr><th>Secreto Webhook / P_KEY</th><td style="font-family:monospace;">{{ $maskSecret($paymentgateway->events_secret ?: $paymentgateway->extra_key) }}</td></tr>
                            @else
                                <tr><th>Banco / Billetera</th><td>{{ $paymentgateway->bank_name ?: '—' }}</td></tr>
                                <tr><th>Tipo de Cuenta</th><td>{{ $paymentgateway->account_type ?: '—' }}</td></tr>
                                <tr><th>Número / Celular / Bre-B</th><td><strong>{{ $paymentgateway->account_id ?: '—' }}</strong></td></tr>
                                <tr><th>Titular</th><td>{{ $paymentgateway->account_holder ?: '—' }}</td></tr>
                            @endif
                            @if($paymentgateway->payment_url)
                                <tr><th>Link de Pago Directo</th><td><a href="{{ $paymentgateway->payment_url }}" target="_blank" rel="noopener">{{ $paymentgateway->payment_url }}</a></td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col s12 l5">
            @if($paymentgateway->isOnlineGateway())
                <div class="card" style="border-radius:14px;">
                    <div class="card-content">
                        <h6 style="font-weight:800;color:#14532d;margin-top:0;">URLs de Integración ({{ strtoupper($paymentgateway->resolvedCode()) }})</h6>
                        <p style="font-size:12px;color:#64748b;">Copia estas URLs en el panel de desarrolladores de tu pasarela:</p>
                        <div style="margin-bottom:10px;">
                            <small style="font-weight:700;color:#334155;">URL de Confirmación (Webhook POST):</small>
                            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:8px 10px;font-family:monospace;font-size:11.5px;word-break:break-all;margin-top:4px;">{{ $paymentgateway->webhookUrl() }}</div>
                        </div>
                        <div>
                            <small style="font-weight:700;color:#334155;">URL de Respuesta (Retorno GET):</small>
                            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:8px 10px;font-family:monospace;font-size:11.5px;word-break:break-all;margin-top:4px;">{{ $paymentgateway->responseUrl() }}</div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card" style="border-radius:14px;">
                <div class="card-content">
                    <h6 style="font-weight:800;color:#0f172a;margin-top:0;">Últimos pagos con esta pasarela</h6>
                    @forelse ($recentPayments as $rp)
                        @php $rm = $rp->statusMeta(); @endphp
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 0;border-bottom:1px solid #f1f5f9;">
                            <div>
                                <a href="{{ route('backoffice.payment.show', $rp) }}" style="font-weight:700;color:#0f172a;">{{ $rp->reference ?: ('#' . $rp->id) }}</a>
                                <div style="font-size:11.5px;color:#64748b;">{{ $rp->name }} · {{ $rp->formattedAmount() }}</div>
                            </div>
                            <span style="background:{{ $rm['badge_bg'] }};color:{{ $rm['badge_color'] }};padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;">{{ $rm['label'] }}</span>
                        </div>
                    @empty
                        <p style="font-size:12.5px;color:#64748b;margin:0;">Aún no se han registrado pagos por este canal.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
