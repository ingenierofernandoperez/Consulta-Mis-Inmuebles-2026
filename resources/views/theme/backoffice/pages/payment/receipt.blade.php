@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Comprobante de Pago ' . ($payment->reference ?: ('#' . $payment->id)) . ' — Consulta Mis Inmuebles S.A.S.')
@section('toolbar_title', 'Comprobante Oficial de Pago · ' . ($payment->reference ?: ('PAG-' . $payment->id)))

@section('toolbar_actions')
    <button type="button" onclick="window.close()" class="cmi-doc-btn">Cerrar</button>
@endsection

@section('doc_body')
@php
    $st = $payment->statusMeta();
    $ref = $payment->reference ?: ('PAG-' . str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT));
@endphp

<div class="cmi-doc-heading">
    COMPROBANTE OFICIAL DE PAGO ELECTRÓNICO / RECAUDO<br>
    <span style="font-size:9.5pt;color:#4d7c3f;">REFERENCIA No. {{ $ref }}</span>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;background:rgba(226,239,218,0.65);border:1px solid #111827;padding:12px 16px;margin-bottom:14px;">
    <div>
        <div style="font-size:8.5pt;color:#334155;font-weight:700;text-transform:uppercase;">Referencia de Transacción</div>
        <div style="font-size:13pt;font-weight:900;font-family:monospace;color:#0f172a;">{{ $ref }}</div>
    </div>
    <div style="text-align:right;">
        <span style="display:inline-block;padding:3px 11px;border-radius:999px;font-size:8.5pt;font-weight:800;text-transform:uppercase;background:{{ $st['badge_bg'] }};color:{{ $st['badge_color'] }};">{{ $st['label'] }}</span>
        <div style="font-size:18pt;font-weight:900;color:#14532d;margin-top:2px;">{{ $payment->formattedAmount() }}</div>
    </div>
</div>

<table class="cmi-inv-meta-table">
    <tr><th style="width:32%;">RECIBIDO DE</th><td><strong>{{ $payment->name }}</strong></td></tr>
    <tr><th>DOCUMENTO DE IDENTIDAD</th><td>{{ trim(($payment->type_document ? $payment->type_document . ' ' : '') . ($payment->document_number ?: '—')) }}</td></tr>
    <tr><th>CORREO / TELÉFONO</th><td>{{ $payment->email ?: '—' }} · {{ $payment->phone ?: '—' }}</td></tr>
    <tr><th>CONCEPTO DEL PAGO</th><td>{{ $payment->concept }}</td></tr>
    <tr><th>PASARELA / MEDIO DE PAGO</th><td>{{ optional($payment->gateway)->name ?: ucfirst((string) ($payment->gateway_code ?: 'Manual')) }} @if($payment->payment_method) ({{ $payment->payment_method }}) @endif</td></tr>
    @if($payment->gateway_reference)
        <tr><th>REFERENCIA PASARELA</th><td style="font-family:monospace;">{{ $payment->gateway_reference }}</td></tr>
    @endif
    @if($payment->property)
        <tr><th>INMUEBLE ASOCIADO</th><td>[{{ $payment->property->code }}] {{ $payment->property->title }}</td></tr>
    @endif
    <tr><th>FECHA DE PAGO</th><td>{{ $payment->payment_date ?: optional($payment->created_at)->format('Y-m-d') }}</td></tr>
    @if($payment->paid_at)
        <tr><th>FECHA DE APROBACIÓN</th><td>{{ $payment->paid_at->format('d/m/Y h:i A') }}</td></tr>
    @endif
    @if($payment->observations)
        <tr><th>OBSERVACIONES</th><td>{{ $payment->observations }}</td></tr>
    @endif
</table>

<div class="cmi-seal-bar">
    <div style="flex:1;">
        <strong>Documento generado electrónicamente — Consulta Mis Inmuebles S.A.S.</strong><br>
        Referencia {{ $ref }} · Impreso el {{ date('d/m/Y H:i') }} · NIT 901575056-8
    </div>
</div>
@endsection
