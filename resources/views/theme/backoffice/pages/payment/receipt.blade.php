<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Pago {{ $payment->reference ?: '#' . $payment->id }} — Consulta Mis Inmuebles S.A.S.</title>
    <style>
        body { font-family: 'Segoe UI', Roboto, Arial, sans-serif; background: #f1f5f9; color: #0f172a; margin: 0; padding: 24px; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; border-radius: 16px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 12px 32px rgba(15,23,42,.08); }
        .top-bar { height: 6px; background: linear-gradient(90deg, #1b5e20, #6eb04f, #f5c451); }
        .head { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 24px 28px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
        .head img { max-height: 56px; }
        .agency { text-align: right; font-size: 12px; color: #475569; line-height: 1.5; }
        .agency strong { color: #0f172a; font-size: 14px; }
        .body { padding: 24px 28px; }
        .hero-box { display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px; }
        .amount { font-size: 28px; font-weight: 900; color: #14532d; }
        .pill { display: inline-block; padding: 5px 14px; border-radius: 999px; font-size: 12px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-size: 13.5px; }
        th { width: 35%; color: #475569; font-weight: 700; }
        td { color: #0f172a; font-weight: 600; }
        .foot { padding: 16px 28px; background: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 11.5px; color: #64748b; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .actions { max-width: 780px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 9px 18px; border-radius: 10px; border: none; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-green { background: #1b5e20; color: #fff; }
        .btn-gray { background: #e2e8f0; color: #0f172a; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none !important; }
            .sheet { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>
@php
    $st = $payment->statusMeta();
    $ref = $payment->reference ?: ('PAG-' . str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT));
@endphp
<div class="actions">
    <button type="button" onclick="window.print()" class="btn btn-green">Imprimir / Guardar PDF</button>
    <button type="button" onclick="window.close()" class="btn btn-gray">Cerrar</button>
</div>
<div class="sheet">
    <div class="top-bar"></div>
    <div class="head">
        <img src="{{ url('images/agencies/long_logo/' . (optional($agency)->long_logo ?: '901575056-8.png')) }}" alt="Consulta Mis Inmuebles S.A.S.">
        <div class="agency">
            <strong>{{ optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.' }}</strong><br>
            NIT: {{ optional($agency)->nit ?: '901.575.056-8' }}<br>
            {{ optional($agency)->address ?: 'Cra 3 # 8-39 Edificio Escorial Of. T6, Ibagué - Tolima' }}<br>
            WhatsApp: +57 320 305 2255 · {{ optional($agency)->email ?: 'info@consultamisinmuebles.com' }}
        </div>
    </div>
    <div class="body">
        <div class="hero-box">
            <div>
                <div style="font-size:11.5px;color:#64748b;font-weight:700;text-transform:uppercase;">Comprobante de Pago Electrónico / Recaudo</div>
                <div style="font-size:17px;font-weight:800;font-family:monospace;margin-top:2px;">Ref: {{ $ref }}</div>
            </div>
            <div style="text-align:right;">
                <span class="pill" style="background:{{ $st['badge_bg'] }};color:{{ $st['badge_color'] }};">{{ $st['label'] }}</span>
                <div class="amount">{{ $payment->formattedAmount() }}</div>
            </div>
        </div>
        <table>
            <tbody>
                <tr><th>Recibido de</th><td>{{ $payment->name }}</td></tr>
                <tr><th>Documento</th><td>{{ trim(($payment->type_document ? $payment->type_document . ' ' : '') . ($payment->document_number ?: '—')) }}</td></tr>
                <tr><th>Correo / Teléfono</th><td>{{ $payment->email ?: '—' }} · {{ $payment->phone ?: '—' }}</td></tr>
                <tr><th>Concepto</th><td>{{ $payment->concept }}</td></tr>
                <tr><th>Pasarela / Medio de Pago</th><td>{{ optional($payment->gateway)->name ?: ucfirst((string) ($payment->gateway_code ?: 'Manual')) }} @if($payment->payment_method) ({{ $payment->payment_method }}) @endif</td></tr>
                @if($payment->gateway_reference)
                    <tr><th>Referencia de Pasarela</th><td style="font-family:monospace;">{{ $payment->gateway_reference }}</td></tr>
                @endif
                @if($payment->property)
                    <tr><th>Inmueble</th><td>[{{ $payment->property->code }}] {{ $payment->property->title }}</td></tr>
                @endif
                <tr><th>Fecha de Pago</th><td>{{ $payment->payment_date ?: optional($payment->created_at)->format('Y-m-d') }}</td></tr>
                @if($payment->paid_at)
                    <tr><th>Fecha de Aprobación</th><td>{{ $payment->paid_at->format('d/m/Y h:i A') }}</td></tr>
                @endif
                @if($payment->observations)
                    <tr><th>Observaciones</th><td>{{ $payment->observations }}</td></tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="foot">
        <span>Documento generado electrónicamente por Consulta Mis Inmuebles S.A.S.</span>
        <span>Impreso: {{ date('d/m/Y H:i') }}</span>
    </div>
</div>
</body>
</html>
