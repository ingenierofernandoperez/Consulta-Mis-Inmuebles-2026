@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Servicio: ' . $service->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .srv-show-grid { display: grid; grid-template-columns: 1.55fr 1fr; gap: 20px; align-items: start; }
        @media (max-width: 991px) { .srv-show-grid { grid-template-columns: 1fr; } }
        .srv-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px; margin-bottom: 18px; box-shadow: 0 3px 12px rgba(15,23,42,.04); }
        .srv-card h6 { margin: 0 0 14px; padding-bottom: 10px; border-bottom: 2px solid #f1f5f9; font-weight: 800; color: #14532d; display: flex; align-items: center; gap: 8px; }
        .srv-law-box { background: #f8fafc; border-left: 4px solid #1b5e20; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; }
        .srv-law-tag { display: inline-block; background: #0f172a; color: #fde047; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; margin-bottom: 5px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" class="black-text">Servicios</a></li>
    <li class="breadcrumb-item active">{{ $service->name }}</li>
@endsection

@section('content')
@php
    $p = $legalProfile ?? $service->legalProfile();
    $styleMeta = $p['image_style_meta'] ?? \App\Services\ServiceLegalCatalogService::IMAGE_STYLES['editorial-emerald'];
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'verified_user',
        'title' => $service->name,
        'subtitle' => $p['subtitle'] ?: 'Ficha administrativa completa del servicio con respaldo legal y multimedia.',
        'actions' => [
            ['label' => 'Editar Servicio', 'url' => route('backoffice.service.edit', $service), 'icon' => 'edit', 'primary' => true],
            ['label' => 'Crear Contrato de Servicio', 'url' => route('backoffice.juridica.contrataciones.create', ['type' => 'servicios_profesionales', 'service_id' => $service->id]), 'icon' => 'gavel'],
            ['label' => 'Ver en Web', 'url' => url('detalle-de-servicio/' . $service->slug), 'icon' => 'public', 'blank' => true],
            ['label' => 'Brochure 3D', 'url' => route('frontoffice.catalogo.servicio', $service->slug ?: $service->id) . '#page/1', 'icon' => 'import_contacts', 'blank' => true],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.service.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="srv-show-grid">
        <div>
            {{-- Portada Editorial --}}
            <div class="srv-card" style="padding:0;overflow:hidden;">
                <div style="position:relative;height:300px;background:#0f172a;">
                    <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}" style="width:100%;height:100%;object-fit:cover;display:block;">
                    <div style="position:absolute;inset:0;background:{{ $styleMeta['overlay'] }};display:flex;flex-direction:column;justify-content:space-between;padding:18px 20px;">
                        <span style="align-self:flex-start;background:{{ $styleMeta['badge_bg'] }};color:{{ $styleMeta['badge_color'] }};padding:5px 12px;border-radius:999px;font-size:12px;font-weight:800;">
                            {{ $p['badge'] }}
                        </span>
                        <div style="color:#fff;">
                            <div style="font-size:21px;font-weight:900;">{{ $service->name }}</div>
                            @if(!empty($p['image_caption']))
                                <div style="font-size:13px;color:rgba(255,255,255,.88);margin-top:4px;">{{ $p['image_caption'] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                <div style="padding:20px 22px;color:#1e293b;line-height:1.7;">
                    {!! $p['description'] !!}
                </div>
            </div>

            {{-- Marco Legal --}}
            <div class="srv-card">
                <h6><i class="material-icons">gavel</i> Marco Legal Colombiano Vigente (Rev. {{ $p['legal_updated_at'] }})</h6>
                @foreach($p['legal_framework'] as $law)
                    <div class="srv-law-box">
                        <span class="srv-law-tag">{{ $law['law'] ?? '' }}</span>
                        <div style="font-weight:800;color:#0f172a;font-size:14px;">{{ $law['title'] ?? '' }}</div>
                        <p style="margin:4px 0 0;color:#475569;font-size:13px;line-height:1.55;">{{ $law['summary'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Entregables & Requisitos --}}
            <div class="srv-card">
                <h6><i class="material-icons">playlist_add_check</i> Entregables y Requisitos</h6>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                    <div>
                        <strong style="color:#166534;font-size:13px;display:block;margin-bottom:8px;">✓ Entregables incluidos</strong>
                        <ul style="margin:0;padding-left:18px;color:#334155;font-size:13px;line-height:1.6;">
                            @foreach($p['deliverables'] as $d)
                                <li style="list-style:disc;margin-bottom:5px;">{{ $d }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <strong style="color:#1d4ed8;font-size:13px;display:block;margin-bottom:8px;">📋 Requisitos del cliente</strong>
                        <ul style="margin:0;padding-left:18px;color:#334155;font-size:13px;line-height:1.6;">
                            @foreach($p['requirements'] as $r)
                                <li style="list-style:disc;margin-bottom:5px;">{{ $r }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- FAQs --}}
            @if(!empty($p['faqs']))
                <div class="srv-card">
                    <h6><i class="material-icons">help_outline</i> Preguntas Frecuentes ({{ count($p['faqs']) }})</h6>
                    @foreach($p['faqs'] as $fq)
                        <div style="padding:10px 12px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:9px;background:#f8fafc;">
                            <strong style="color:#0f172a;display:block;font-size:13.5px;">{{ $fq['q'] }}</strong>
                            <p style="margin:4px 0 0;color:#475569;font-size:13px;line-height:1.55;">{{ $fq['a'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <div class="srv-card">
                <h6><i class="material-icons">info</i> Ficha Técnica y Estado</h6>
                <table class="striped" style="font-size:13px;color:#1e293b;">
                    <tbody>
                        <tr><td><strong>Código:</strong></td><td>{{ $service->code ?: ('cmi-' . $service->id) }}</td></tr>
                        <tr><td><strong>Slug SEO:</strong></td><td><code>{{ $service->slug }}</code></td></tr>
                        <tr><td><strong>Categoría:</strong></td><td>{{ optional($service->type_service)->name ?: 'General' }}</td></tr>
                        <tr><td><strong>Período:</strong></td><td>{{ optional($service->type_period)->name ?: 'Según servicio' }}</td></tr>
                        <tr><td><strong>Tarifa:</strong></td><td><strong style="color:#166534;">{{ $service->sale_price() }}</strong></td></tr>
                        <tr><td><strong>Modalidad:</strong></td><td>{{ $p['price_note'] }}</td></tr>
                        <tr><td><strong>Cobertura:</strong></td><td>{{ $p['coverage'] }}</td></tr>
                        <tr><td><strong>Tiempo Est.:</strong></td><td>{{ $p['estimated_time'] }}</td></tr>
                        <tr><td><strong>Público:</strong></td><td>{{ $p['target_audience'] }}</td></tr>
                        <tr><td><strong>Estado:</strong></td><td><span class="chip {{ $service->active === 'Si' ? 'green lighten-5 green-text' : 'red lighten-5 red-text' }}">{{ $service->active === 'Si' ? 'Activo en Web' : 'Oculto' }}</span></td></tr>
                        <tr><td><strong>Estilo Foto:</strong></td><td>{{ $styleMeta['label'] }}</td></tr>
                    </tbody>
                </table>
            </div>

            @if(!empty($p['process_steps']))
                <div class="srv-card">
                    <h6><i class="material-icons">timeline</i> Etapas del Proceso</h6>
                    @foreach($p['process_steps'] as $st)
                        <div style="display:flex;gap:10px;margin-bottom:10px;align-items:flex-start;">
                            <span style="width:24px;height:24px;border-radius:50%;background:#1b5e20;color:#fff;font-size:12px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $st['step'] ?? $loop->iteration }}</span>
                            <div>
                                <strong style="color:#0f172a;font-size:13px;">{{ $st['title'] ?? '' }}</strong>
                                <div style="font-size:12.5px;color:#475569;line-height:1.45;">{{ $st['detail'] ?? '' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($service->fileUrl())
                <div class="srv-card">
                    <h6><i class="material-icons">picture_as_pdf</i> Brochure PDF Adjunto</h6>
                    <a href="{{ $service->fileUrl() }}" target="_blank" class="btn green darken-3 white-text" style="width:100%;border-radius:10px;text-transform:none;font-weight:700;">
                        <i class="material-icons left">file_download</i>Abrir / Descargar PDF
                    </a>
                </div>
            @endif

            @php
                $srvBarcodeData = \App\Support\BarcodeService::resolveForService($service);
                $srvQrDataUri = \App\Support\BarcodeService::makeQrDataUri(url('detalle-de-servicio/' . ($service->slug ?: $service->id)), 150);
            @endphp
            <div class="srv-card" style="text-align:center;">
                <h6><i class="material-icons">qr_code_2</i> Identificación Digital (QR y Código de Barras)</h6>
                @if(!empty($srvQrDataUri))
                    <div style="margin-bottom:12px;">
                        <img src="{{ $srvQrDataUri }}" alt="QR {{ $service->name }}" style="width:130px;height:130px;border:1px solid #e2e8f0;border-radius:10px;padding:5px;background:#fff;">
                    </div>
                @endif
                @if(!empty($srvBarcodeData['src']))
                    <div style="display:inline-block;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:8px 10px;max-width:100%;">
                        <img src="{{ $srvBarcodeData['src'] }}" alt="Código de barras {{ $srvBarcodeData['code'] }}" style="max-width:100%;height:auto;display:block;margin:0 auto;">
                    </div>
                    @if(!empty($srvBarcodeData['url']))
                        <div style="margin-top:8px;">
                            <a href="{{ $srvBarcodeData['url'] }}" download="codigo-barras-{{ $srvBarcodeData['code'] }}.png" style="font-size:12px;font-weight:700;color:#15803d;text-decoration:none;">
                                <i class="material-icons" style="font-size:14px;vertical-align:middle;">download</i> Descargar Código de Barras
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
