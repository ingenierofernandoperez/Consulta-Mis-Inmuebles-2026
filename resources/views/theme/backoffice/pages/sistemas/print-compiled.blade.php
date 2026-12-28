@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', $docTitle . ' · ' . $reportCode)
@section('toolbar_title', $docTitle . ' · ' . $reportCode)

@section('toolbar_actions')
    <a href="{{ route('backoffice.sistemas.variables', ['tab' => 'compiler']) }}" class="cmi-doc-btn">Volver al Compilador</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">{{ strtoupper($docTitle) }}</div>

<div style="font-family:Georgia,'Times New Roman',serif;font-size:11.5pt;line-height:1.7;color:#111827;text-align:justify;margin:14px 0 22px;">
    {!! $compiledHtml !!}
</div>

<div class="cmi-seal-bar">
    <div>
        <strong>Generado desde el Motor Universal de Variables Dinámicas · Consulta Mis Inmuebles S.A.S.</strong><br>
        Radicado: <strong>{{ $reportCode }}</strong> · Fecha: {{ date('d/m/Y H:i') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
