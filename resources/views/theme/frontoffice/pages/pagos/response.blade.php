@extends('theme.frontoffice.layouts.template')

@section('title', 'Comprobante y Estado de Pago | ' . config('app.name'))
@section('meta_description', 'Comprobante y confirmación de transacción de pago en línea — Consulta Mis Inmuebles S.A.S.')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-pagos.jpg')
@section('meta_robots', 'noindex, nofollow')
@section('disable_adsense', '1')
@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-res-wrap { max-width: 740px; margin: 34px auto 56px; padding: 0 16px; }
        .cmi-res-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden;
            box-shadow: 0 18px 42px rgba(15,23,42,.08);
        }
        .cmi-res-top {
            padding: 28px 26px; text-align: center; color: #fff;
            background: linear-gradient(135deg, #071910, #14532d 55%, #1b5e20);
        }
        .cmi-res-ico {
            width: 66px; height: 66px; border-radius: 50%; margin: 0 auto 12px;
            display: inline-flex; align-items: center; justify-content: center; font-size: 32px;
            background: rgba(255,255,255,.16); border: 2px solid rgba(255,255,255,.35);
        }
        .cmi-res-body { padding: 26px 28px; }
        .cmi-res-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .cmi-res-table th, .cmi-res-table td { padding: 10px 12px; border-bottom: 1px solid #eef2f6; font-size: 13.5px; text-align: left; }
        .cmi-res-table th { color: #64748b; font-weight: 700; width: 38%; }
        .cmi-res-table td { color: #0f172a; font-weight: 700; }
        .cmi-res-actions { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-top: 18px; }
        @media print {
            .navigation, #page-footer, .floatWapp, .cmi-res-actions { display: none !important; }
            .cmi-res-card { box-shadow: none; border: 1px solid #cbd5e1; }
        }
    </style>
@endsection

@section('content')
@php
    $st = $payment ? $payment->statusMeta() : ['label' => 'Recibido', 'badge_bg' => '#dbeafe', 'badge_color' => '#1e40af', 'fa' => 'fa-info-circle'];
    $refText = $payment ? ($payment->reference ?: ('PAG-' . $payment->id)) : ($externalRef ?: 'N/A');
    $waText = $payment
        ? "Hola Consulta Mis Inmuebles S.A.S., comparto el soporte de mi pago Ref. {$refText} por {$payment->formattedAmount()} ({$payment->concept}) - Estado: {$st['label']}."
        : "Hola Consulta Mis Inmuebles S.A.S., deseo confirmar el estado de mi pago Ref. {$refText}.";
@endphp
<div class="cmi-mod-page">
    <div class="cmi-res-wrap">
        <div class="cmi-res-card">
            <div class="cmi-res-top">
                <div class="cmi-res-ico">
                    <i class="fa {{ $st['fa'] ?? 'fa-check-circle' }}"></i>
                </div>
                <div style="margin-bottom:8px;">
                    <span style="display:inline-block;padding:4px 14px;border-radius:999px;background:{{ $st['badge_bg'] }};color:{{ $st['badge_color'] }};font-size:12px;font-weight:800;text-transform:uppercase;">
                        {{ $st['label'] }}
                    </span>
                </div>
                <h1 style="margin:0 0 6px;font-size:25px;font-weight:900;color:#ffffff;">
                    @if($payment && $payment->status === 'approved')
                        ¡Pago Aprobado con Éxito!
                    @elseif($payment && $payment->status === 'in_review')
                        Pago Reportado — En Verificación
                    @elseif($payment && $payment->status === 'rejected')
                        Transacción No Aprobada
                    @else
                        Registro de Pago Recibido
                    @endif
                </h1>
                <p style="margin:0;font-size:13.5px;color:rgba(255,255,255,.88);">
                    Referencia: <strong style="font-family:monospace;color:#fde68a;">{{ $refText }}</strong>
                </p>
            </div>

            <div class="cmi-res-body">
                @if($payment)
                    <div style="text-align:center;margin-bottom:18px;">
                        <div style="font-size:12px;color:#64748b;font-weight:700;text-transform:uppercase;">Valor del Pago</div>
                        <div style="font-size:30px;font-weight:900;color:#14532d;">{{ $payment->formattedAmount() }}</div>
                    </div>

                    <table class="cmi-res-table">
                        <tbody>
                            <tr><th>Pagador / Titular</th><td>{{ $payment->name }}</td></tr>
                            <tr><th>Documento</th><td>{{ trim(($payment->type_document ? $payment->type_document . ' ' : '') . ($payment->document_number ?: '—')) }}</td></tr>
                            <tr><th>Concepto</th><td>{{ $payment->concept }}</td></tr>
                            <tr><th>Pasarela / Medio</th><td>{{ optional($payment->gateway)->name ?: ($providerMeta['name'] ?? ucfirst($provider)) }}</td></tr>
                            @if($payment->gateway_reference || $externalRef)
                                <tr><th>Ref. Pasarela / Banco</th><td style="font-family:monospace;">{{ $payment->gateway_reference ?: $externalRef }}</td></tr>
                            @endif
                            <tr><th>Fecha</th><td>{{ $payment->payment_date ?: optional($payment->created_at)->format('Y-m-d') }}</td></tr>
                            @if($payment->observations)
                                <tr><th>Observaciones</th><td>{{ $payment->observations }}</td></tr>
                            @endif
                        </tbody>
                    </table>
                @else
                    <p style="text-align:center;font-size:14.5px;color:#334155;">
                        Hemos recibido el retorno desde <strong>{{ $providerMeta['name'] ?? ucfirst($provider) }}</strong>.
                        @if($externalRef) Referencia reportada: <strong>{{ $externalRef }}</strong>. @endif
                        Si realizaste el pago, nuestro sistema actualizará el estado en pocos minutos.
                    </p>
                @endif

                <div class="cmi-res-actions">
                    <button type="button" onclick="window.print()" class="cmi-btn-emerald" style="padding:11px 22px;">
                        <i class="fa fa-print"></i> Imprimir Comprobante
                    </button>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode($waText) }}" target="_blank" rel="noopener noreferrer" class="cmi-btn-emerald" style="background:#25d366;padding:11px 22px;">
                        <i class="fa fa-whatsapp"></i> Confirmar por WhatsApp
                    </a>
                    <a href="{{ route('frontoffice.pagos.index') }}" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;background:#f8fafc;color:#334155 !important;padding:11px 18px;">
                        <i class="fa fa-arrow-left"></i> Volver a Pagos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
