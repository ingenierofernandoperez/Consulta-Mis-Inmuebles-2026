@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', $rit->title . ' · v' . $rit->version)
@section('toolbar_title', 'Reglamento Interno de Trabajo · ' . $rit->code . ' (v' . $rit->version . ')')

@section('toolbar_actions')
    <a href="{{ route('backoffice.rrhh.regulations') }}" class="cmi-doc-btn">Volver a Reglamento</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">{{ $rit->title }}</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Código</th><td><strong>{{ $rit->code }}</strong></td>
        <th>Versión</th><td><strong>v{{ $rit->version }}</strong></td>
        <th>Vigencia</th><td>{{ optional($rit->effective_date)->format('d/m/Y') }}</td>
        <th>Estado</th><td><strong>{{ strtoupper($rit->status) }}</strong></td>
    </tr>
    <tr>
        <th>Acto de Aprobación</th><td colspan="3">{{ $rit->approval_act ?: 'Resolución de Gerencia General' }}</td>
        <th>Marco Normativo</th><td colspan="3">{{ $rit->legal_framework }}</td>
    </tr>
</table>

<div class="cmi-legal-prose">
    {!! $rit->content_html !!}
</div>

<div class="cmi-seal-bar">
    <div>
        <strong>Publicación Oficial Art. 119 CST · Actualizado Ley 2466 de 2025</strong><br>
        Documento: <strong>{{ $rit->code }} (v{{ $rit->version }})</strong> · Emitido: {{ date('d/m/Y') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
