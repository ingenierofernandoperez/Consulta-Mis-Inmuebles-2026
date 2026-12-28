@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Comprobante Contable ' . $entry->code)
@section('toolbar_title', 'Comprobante Contable · ' . $entry->code)

@section('toolbar_actions')
    <a href="{{ route('backoffice.contabilidad.entries') }}" class="cmi-doc-btn">Volver al Libro Diario</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">COMPROBANTE CONTABLE DE {{ strtoupper($entry->entry_type) }} · {{ $entry->code }}</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Número</th><td><strong>{{ $entry->code }}</strong></td>
        <th>Fecha</th><td>{{ optional($entry->entry_date)->format('d/m/Y') }}</td>
        <th>Estado</th><td><strong>{{ strtoupper($entry->status) }}</strong></td>
    </tr>
    <tr>
        <th>Tercero</th><td colspan="3">{{ $entry->third_party_name ?: 'Operación Interna' }} {{ $entry->third_party_doc ? ('· Doc/NIT ' . $entry->third_party_doc) : '' }}</td>
        <th>Origen / Ref.</th><td>{{ $entry->source_module }} {{ $entry->reference ? ('· ' . $entry->reference) : '' }}</td>
    </tr>
    <tr>
        <th>Concepto</th><td colspan="5">{{ $entry->description }}</td>
    </tr>
</table>

<table class="cmi-inv-grid-table">
    <thead>
        <tr>
            <th>Código PUC</th>
            <th>Cuenta Contable</th>
            <th>Detalle</th>
            <th style="text-align:right;">Débito (COP)</th>
            <th style="text-align:right;">Crédito (COP)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($entry->lines as $ln)
            <tr>
                <td style="font-family:monospace;font-weight:bold;">{{ $ln->account_code }}</td>
                <td>{{ optional($ln->account)->name }}</td>
                <td>{{ $ln->detail }}</td>
                <td style="text-align:right;">${{ number_format($ln->debit, 2, ',', '.') }}</td>
                <td style="text-align:right;">${{ number_format($ln->credit, 2, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr class="cmi-inv-sec-row">
            <td colspan="3" style="text-align:right !important;">SUMAS IGUALES:</td>
            <td style="text-align:right !important;">${{ number_format($entry->total_debit, 2, ',', '.') }}</td>
            <td style="text-align:right !important;">${{ number_format($entry->total_credit, 2, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<table class="cmi-sig-official-table" style="margin-top:20px;">
    <thead><tr><th>ELABORADO POR</th><th>CONTABILIDAD / REVISORÍA</th><th>APROBADO GERENCIA</th></tr></thead>
    <tbody>
        <tr><td class="sig-area"></td><td class="sig-area"></td><td class="sig-area"></td></tr>
        <tr>
            <td>{{ optional($entry->creator)->fullname ?: 'Sistema Contable CMI' }}</td>
            <td>Departamento Contable</td>
            <td>Fernando Andrés Pérez Alarcón</td>
        </tr>
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Comprobante en Partida Doble · PUC Colombia (NIIF Pymes)</strong><br>
        Código: <strong>{{ $entry->code }}</strong> · SHA-256: <span style="font-family:monospace;">{{ $entry->verification_hash }}</span>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        @if(!empty($barcodeUri))
            <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
        @endif
        @if(!empty($qrUri))
            <img src="{{ $qrUri }}" style="width:58px;height:58px;border:1px solid #cbd5e1;background:#fff;padding:2px;" alt="QR">
        @endif
    </div>
</div>
@endsection
