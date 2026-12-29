@extends('theme.backoffice.layouts.admin')

@section('title', 'Inmueble #' . $property->code)

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">
    <style>
        .pshow-hero {
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 65%, #388e3c 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 18px;
            display: grid;
            grid-template-columns: 160px 1fr auto;
            gap: 20px;
            align-items: center;
            box-shadow: 0 6px 20px rgba(27, 94, 32, 0.18);
        }
        @media (max-width: 900px) {
            .pshow-hero { grid-template-columns: 1fr; text-align: left; }
        }
        .pshow-thumb {
            width: 160px;
            height: 125px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid rgba(255, 255, 255, 0.35);
            background: #ffffff;
        }
        .pshow-hero h5 {
            margin: 0 0 6px;
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
        }
        .pshow-meta-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }
        .pshow-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }
        .pshow-badge-danger { background: #dc2626; }
        .pshow-badge-warn { background: #f59e0b; color: #1e293b; }
        .pshow-hero-link {
            font-size: 0.85rem;
            color: #dcfce7;
            word-break: break-all;
        }
        .pshow-hero-link a { color: #ffffff; text-decoration: underline; }
        .pshow-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 170px;
        }
        @media (max-width: 900px) {
            .pshow-actions { flex-direction: row; flex-wrap: wrap; }
        }
        .pshow-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .pshow-btn i { font-size: 17px; }
        .pshow-btn-white { background: #ffffff; color: #1b5e20 !important; }
        .pshow-btn-ghost { background: rgba(255, 255, 255, 0.18); color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.35); }
        .pshow-btn-danger { background: #dc2626; color: #ffffff !important; }
        .pshow-btn-success { background: #16a34a; color: #ffffff !important; }

        .pshow-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 18px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .pshow-card-head {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 13px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .pshow-card-head h6 {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pshow-card-head i { color: #2e7d32; font-size: 20px; }
        .pshow-card-body { padding: 18px; color: #1e293b; }

        .pshow-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .pshow-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 960px) {
            .pshow-grid-3, .pshow-grid-2 { grid-template-columns: 1fr; }
        }
        .pshow-kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        .pshow-kv-table tr { border-bottom: 1px solid #f1f5f9; }
        .pshow-kv-table tr:last-child { border-bottom: none; }
        .pshow-kv-table td {
            padding: 8px 6px;
            font-size: 0.88rem;
            color: #1e293b !important;
            vertical-align: top;
        }
        .pshow-kv-table td:first-child {
            font-weight: 700;
            color: #166534 !important;
            width: 44%;
        }

        .pshow-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pshow-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #14532d;
            font-size: 0.82rem;
            font-weight: 600;
        }
        .pshow-chip i { font-size: 15px; color: #2e7d32; }

        .pshow-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }
        .pshow-gallery a {
            display: block;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            aspect-ratio: 4 / 3;
        }
        .pshow-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pshow-map-wrap iframe {
            width: 100% !important;
            min-height: 320px;
            border: 0;
            border-radius: 8px;
        }
        .pshow-doc-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .pshow-doc-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0f172a !important;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
        }
        .pshow-doc-pill:hover { background: #e2e8f0; }
        .pshow-empty { color: #64748b; font-size: 0.88rem; margin: 0; }
        .pshow-richtext { line-height: 1.65; color: #1e293b; }

        .pshow-ps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 14px;
        }
        .pshow-ps-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }
        .pshow-ps-head {
            padding: 10px 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .pshow-ps-head-left {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }
        .pshow-ps-ico {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pshow-ps-ico i { font-size: 19px; }
        .pshow-ps-type {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .pshow-ps-prov {
            display: block;
            font-size: 0.88rem;
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .pshow-ps-status {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 800;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .pshow-ps-body {
            padding: 12px 13px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            flex: 1;
        }
        .pshow-ps-codebox {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 9px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }
        .pshow-ps-codebox small {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            color: #166534;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .pshow-ps-codebox code {
            display: block;
            font-size: 0.96rem;
            font-weight: 800;
            color: #0f172a;
            word-break: break-all;
        }
        .pshow-ps-copy {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 9px;
            border-radius: 7px;
            background: #14532d;
            color: #ffffff !important;
            border: none;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
        }
        .pshow-ps-copy:hover { opacity: .9; }
        .pshow-ps-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px 10px;
            font-size: 0.78rem;
            color: #334155;
        }
        .pshow-ps-meta div strong {
            display: block;
            font-size: 0.69rem;
            color: #64748b;
            font-weight: 700;
        }
        .pshow-ps-foot {
            padding: 8px 13px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 0.75rem;
        }
        .pshow-ps-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 7px;
            background: #1d4ed8;
            color: #ffffff !important;
            font-weight: 700;
            text-decoration: none !important;
            font-size: 0.73rem;
        }
        .pshow-ps-link:hover { opacity: .92; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" class="black-text">Inmuebles</a></li>
    <li class="breadcrumb-item active">Código {{ $property->code }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Nuevo Inmueble</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.edit', $property) }}">Editar Inmueble</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.catalog', $property) }}" target="_blank">Ficha PDF</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.index') }}">Listar Inmuebles</a></li>
@endsection

@section('content')
@php
    $defaultImg = asset('properties/images/main_photo/image_default.png');
    $mainPhotoUrl = !empty($property->main_photo)
        ? asset('properties/photos/' . $property->code . '/main/' . $property->main_photo)
        : $defaultImg;
    $neighborhoodObj = $property->resolvedNeighborhood();
    $publicUrl = route('frontoffice.detalle-de-inmueble.show', $property);
    $galleryPhotos = $property->photoList();
    $docsList = $property->mediaList('documents');
    $plansList = $property->mediaList('plans');
    $videosList = $property->mediaList('videos');
    $audiosList = $property->mediaList('audios');
    $currencySymbol = optional($property->currency)->symbol ?? '$';
    $currencyIso = optional($property->currency)->iso ?? 'COP';
    $areaSymbol = optional($property->type_area)->symbol ?? 'm²';
@endphp

<div class="section cmi-show-card">
    {{-- HERO --}}
    <div class="pshow-hero">
        <img src="{{ $mainPhotoUrl }}" onerror="this.onerror=null;this.src='{{ $defaultImg }}';" class="pshow-thumb" alt="{{ $property->title }}" />

        <div>
            <div class="pshow-meta-badges">
                <span class="pshow-badge">Código: {{ $property->code }}</span>
                @if($property->trashed())
                    <span class="pshow-badge pshow-badge-danger">EN PAPELERA</span>
                @elseif($property->active === 'Si')
                    <span class="pshow-badge">ACTIVO</span>
                @else
                    <span class="pshow-badge pshow-badge-warn">INACTIVO</span>
                @endif
                @if($property->status)
                    <span class="pshow-badge" style="{{ $property->isDualOperation() ? 'background:#eab308;color:#0f172a;' : '' }}">
                        {{ $property->isDualOperation() ? '★ ' : '' }}{{ $property->status->name }}
                    </span>
                @endif
                @if($property->category) <span class="pshow-badge">{{ $property->category->name }}</span> @endif
                @if($property->exclusive === 'Si') <span class="pshow-badge">Exclusivo</span> @endif
                @if($property->featured === 'Si') <span class="pshow-badge">Destacado</span> @endif
            </div>
            @php
                $heroAgents = $property->resolvedAgents();
            @endphp
            <h5>{{ $property->title }}</h5>
            <div class="pshow-hero-link">
                <strong>{{ $heroAgents->count() > 1 ? 'Agentes a Cargo (' . $heroAgents->count() . '):' : 'Agente:' }}</strong>
                @if($heroAgents->isNotEmpty())
                    @foreach($heroAgents as $haIdx => $ha)
                        <a href="{{ route('backoffice.user.show', $ha) }}" style="color:#ffffff;font-weight:700;">{{ $ha->fullname ?: $ha->name }}</a>@if($haIdx < $heroAgents->count() - 1)<span style="opacity:.8;"> · </span>@endif
                    @endforeach
                @else
                    {{ optional($property->agent)->fullname ?? 'Sin asignar' }}
                @endif
                <br>
                <strong>URL Pública:</strong>
                <a href="{{ $publicUrl }}" target="_blank" rel="noopener">{{ $publicUrl }}</a>
                <button type="button" id="btnCopyPublicUrl" data-copy="{{ $publicUrl }}" style="margin-left:6px;background:rgba(255,255,255,0.2);color:#fff;border:1px solid rgba(255,255,255,0.4);border-radius:5px;padding:2px 8px;font-size:0.75rem;cursor:pointer;">Copiar</button>
            </div>
        </div>

        <div class="pshow-actions">
            @can('update', $property)
                <a href="{{ route('backoffice.property.edit', $property) }}" class="pshow-btn pshow-btn-white">
                    <i class="material-icons">edit</i> Editar
                </a>
            @endcan
            <a href="{{ route('backoffice.novedades.create', ['property_id' => $property->id]) }}" class="pshow-btn pshow-btn-ghost" style="background:rgba(234,179,8,0.22);border-color:rgba(254,240,138,0.55);">
                <i class="material-icons">assignment_late</i> + Novedad
            </a>
            <a href="{{ route('backoffice.juridica.constancias.create', ['property_id' => $property->id]) }}" class="pshow-btn pshow-btn-ghost" style="background:rgba(34,197,94,0.22);border-color:rgba(134,239,172,0.55);">
                <i class="material-icons">verified_user</i> + Constancia / Paz y Salvo
            </a>
            <a href="{{ route('backoffice.property.catalog', $property) }}" target="_blank" class="pshow-btn pshow-btn-ghost">
                <i class="material-icons">picture_as_pdf</i> Ficha PDF
            </a>
            @if($property->trashed())
                @can('restore', $property)
                    <button type="button" id="btnRestorePropertyShow" data-url="{{ route('backoffice.property.restore', $property) }}" class="pshow-btn pshow-btn-success">
                        <i class="material-icons">restore</i> Restaurar
                    </button>
                @endcan
            @else
                @can('delete', $property)
                    <button type="button" id="btnDeletePropertyShow" data-url="{{ route('backoffice.property.destroy', $property) }}" class="pshow-btn pshow-btn-danger">
                        <i class="material-icons">delete</i> Eliminar
                    </button>
                @endcan
            @endif
        </div>
    </div>

    {{-- INFORMACIÓN GENERAL Y PRECIOS --}}
    <div class="pshow-card">
        <div class="pshow-card-head">
            <h6><i class="material-icons">home</i> Información del Inmueble y Precios</h6>
            <small style="color:#64748b;">Creado: {{ $property->createdData() }} | Editado: {{ $property->updatedData() }}</small>
        </div>
        <div class="pshow-card-body">
            <div class="pshow-grid-3">
                <table class="pshow-kv-table">
                    <tr><td>Código:</td><td><strong>{{ $property->code }}</strong></td></tr>
                    <tr><td>Categoría:</td><td>{{ optional($property->category)->name ?? '-' }}</td></tr>
                    <tr><td>Matrícula:</td><td>{{ $property->enrollment ?: '-' }}</td></tr>
                    <tr><td>Pisos:</td><td>{{ $property->floors ?? 0 }}</td></tr>
                    <tr><td>Habitaciones:</td><td>{{ $property->bedrooms ?? 0 }}</td></tr>
                    <tr><td>Baños:</td><td>{{ $property->bathrooms ?? 0 }}</td></tr>
                    <tr><td>Garajes:</td><td>{{ $property->garages ?? 0 }}</td></tr>
                    @php $rawAntiquityShow = $property->getAttributes()['antiquity'] ?? null; @endphp
                    <tr><td>Año Construcción:</td><td>{{ !empty($rawAntiquityShow) ? $rawAntiquityShow : '-' }} ({{ $property->antiquity() }})</td></tr>
                </table>

                <table class="pshow-kv-table">
                    <tr><td>Estado:</td><td>{{ optional($property->status)->name ?? '-' }}</td></tr>
                    <tr><td>Condición:</td><td>{{ optional($property->condition)->name ?? '-' }}</td></tr>
                    <tr><td>Zona:</td><td>{{ optional($property->zone)->name ?? '-' }}</td></tr>
                    <tr><td>Estrato:</td><td>{{ optional($property->stratum)->name ?? '-' }}</td></tr>
                    <tr><td>Exclusivo:</td><td>{{ $property->exclusive ?? 'No' }}</td></tr>
                    <tr><td>Destacado:</td><td>{{ $property->featured ?? 'No' }}</td></tr>
                    <tr><td>Negociable:</td><td>{{ $property->negotiable ?? 'No' }}</td></tr>
                    <tr><td>Amoblado:</td><td>{{ $property->furnished ?? 'No' }}</td></tr>
                    @if($property->isRentalOperation())
                        <tr><td>Admon Incluida:</td><td>{{ $property->admin_included ?? 'No' }}</td></tr>
                    @endif
                </table>

                <table class="pshow-kv-table">
                    <tr><td>Área Terreno:</td><td>{{ $property->area !== null ? $property->area . ' ' . $areaSymbol : '-' }}</td></tr>
                    <tr><td>Área Construida:</td><td>{{ $property->built_area !== null ? $property->built_area . ' ' . $areaSymbol : '-' }}</td></tr>
                    <tr><td>Área Total:</td><td><strong>{{ $property->total_area !== null ? $property->total_area . ' ' . $areaSymbol : '-' }}</strong></td></tr>
                    @if($property->isSaleOperation() || $property->operationMode() === 'other' || $property->operationMode() === 'swap')
                        @if(!empty($property->sale_price_old))
                            <tr><td>Venta Anterior:</td><td><strike>{{ $currencySymbol }} {{ $property->money_sale_price_old() }} {{ $currencyIso }}</strike></td></tr>
                        @endif
                        <tr><td>Precio Venta:</td><td><strong>{{ $property->sale_price ? ($currencySymbol . ' ' . $property->money_sale_price() . ' ' . $currencyIso) : 'Indefinido' }}</strong></td></tr>
                    @endif
                    @if($property->isRentalOperation() || $property->operationMode() === 'other')
                        @if(!empty($property->rental_price_old))
                            <tr><td>Arriendo Anterior:</td><td><strike>{{ $currencySymbol }} {{ $property->money_rental_price_old() }} {{ $currencyIso }}</strike></td></tr>
                        @endif
                        <tr><td>Precio Arriendo:</td><td><strong>{{ $property->rental_price ? ($currencySymbol . ' ' . $property->money_rental_price() . ' ' . $currencyIso . ' / mes') : 'Indefinido' }}</strong></td></tr>
                    @endif
                    <tr><td>Administración:</td><td>{{ $property->administration_price ? ($currencySymbol . ' ' . $property->money_administration_price() . ' ' . $currencyIso) : 'Indefinido' }}</td></tr>
                    @if($property->isSaleOperation() || $property->operationMode() === 'swap')
                        <tr><td>Permuta:</td><td>{{ $property->swap_price ? ($currencySymbol . ' ' . $property->money_swap_price() . ' ' . $currencyIso) : 'Indefinido' }}</td></tr>
                    @endif
                </table>
            </div>

            @php
                $extOptions = \App\Models\Property::commercialOptionsMeta();
            @endphp
            <div style="margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0;">
                <div style="font-size:0.84rem;font-weight:700;color:#166534;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                    <i class="material-icons" style="font-size:18px;color:#2e7d32;">tune</i>
                    Opciones Comerciales, Convivencia y Servicios
                </div>
                <div class="pshow-chips">
                    @foreach($extOptions as $optKey => $optInfo)
                        @if(!$property->optionAppliesToOperation($optInfo['scope'] ?? 'both'))
                            @continue
                        @endif
                        @php $isYes = ($property->{$optKey} ?? 'No') === 'Si'; @endphp
                        <span class="pshow-chip" style="{{ $isYes ? '' : 'background:#f8fafc;border-color:#e2e8f0;color:#64748b;' }}" title="{{ $optInfo['hint'] }}">
                            <i class="material-icons" style="{{ $isYes ? '' : 'color:#94a3b8;' }}">{{ $optInfo['mat_icon'] }}</i>
                            {{ $optInfo['label'] }}: <strong>{{ $isYes ? 'Sí' : 'No' }}</strong>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- UBICACIÓN, PRIVACIDAD Y PERSONAS --}}
    <div class="pshow-grid-2">
        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">location_on</i> Ubicación y Privacidad</h6>
            </div>
            <div class="pshow-card-body">
                <table class="pshow-kv-table">
                    <tr><td>País:</td><td>{{ optional($property->country)->country_name ?? '-' }}</td></tr>
                    <tr><td>Departamento:</td><td>{{ optional($property->state)->state_name ?? '-' }}</td></tr>
                    <tr><td>Ciudad:</td><td>{{ optional($property->city)->city_name ?? '-' }}</td></tr>
                    <tr><td>Barrio:</td><td>{{ optional($neighborhoodObj)->neighborhood_name ?? '-' }}</td></tr>
                    <tr><td>Complejo:</td><td>{{ trim((optional($property->type_complex)->name ?? '') . ' ' . (optional($property->complex)->complex_name ?? '')) ?: '-' }}</td></tr>
                    <tr><td>Dirección:</td><td>{{ $property->address ?: '-' }}</td></tr>
                    <tr><td>Código Postal:</td><td>{{ $property->zipcode ?: '-' }}</td></tr>
                    <tr><td>Coordenadas:</td><td>{{ ($property->latitude || $property->longitude) ? ($property->latitude . ', ' . $property->longitude) : '-' }}</td></tr>
                    @if(!empty($property->map_link))
                        <tr><td>Google Maps:</td><td><a href="{{ $property->map_link }}" target="_blank" rel="noopener" style="color:#1565c0;font-weight:700;">Abrir en Google Maps</a></td></tr>
                    @endif
                    @if(!empty($property->map_code))
                        <tr>
                            <td>Código Mapa:</td>
                            <td>
                                <span id="enlace" style="display:none;">{{ $property->map_code }}</span>
                                <button type="button" id="copiador" style="background:#e8f5e9;color:#1b5e20;border:1px solid #86efac;border-radius:6px;padding:4px 10px;font-weight:700;cursor:pointer;">Copiar iframe</button>
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">people</i> Agentes y Partes Vinculadas</h6>
                <span style="font-size:0.72rem;font-weight:800;padding:3px 9px;border-radius:999px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;">Propietarios · Arrendatarios · Deudores (Solo Backend)</span>
            </div>
            <div class="pshow-card-body">
                @php
                    $peopleRolesShow = [
                        ['key' => 'agent', 'label' => 'Agente(s) a Cargo:', 'people' => $property->resolvedPeople('agent'), 'public' => true],
                        ['key' => 'owner', 'label' => 'Propietario(s):', 'people' => $property->resolvedPeople('owner'), 'public' => false],
                        ['key' => 'tenant', 'label' => 'Arrendatario(s):', 'people' => $property->resolvedPeople('tenant'), 'public' => false],
                        ['key' => 'debtor', 'label' => 'Deudor(es) / Codeudor(es):', 'people' => $property->resolvedPeople('debtor'), 'public' => false],
                        ['key' => 'referer', 'label' => 'Referente(s):', 'people' => $property->resolvedPeople('referer'), 'public' => false],
                    ];
                @endphp
                <table class="pshow-kv-table">
                    @foreach($peopleRolesShow as $pr)
                        <tr>
                            <td>
                                {{ $pr['label'] }}
                                @if(!$pr['public'])
                                    <div style="font-size:0.68rem;font-weight:600;color:#92400e;">Confidencial</div>
                                @endif
                            </td>
                            <td>
                                @if($pr['people']->isNotEmpty())
                                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                        @foreach($pr['people'] as $pIdx => $person)
                                            @php
                                                $pName = $person->fullname ?: trim(($person->name ?? '') . ' ' . ($person->last_name ?? ''));
                                                $pPhoto = !empty($person->photo) ? asset('images/users/photos/' . $person->photo) : '';
                                                $pPhone = $person->phone_two ?: ($person->phone ?? '');
                                                $pEmail = $person->email_two ?: ($person->email ?? '');
                                            @endphp
                                            <a href="{{ route('backoffice.user.show', $person) }}" title="Ver perfil de {{ $pName }}" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px;background:{{ $pr['public'] ? '#f0fdf4' : '#f8fafc' }};border:1px solid {{ $pr['public'] ? '#86efac' : '#cbd5e1' }};border-radius:10px;padding:4px 10px 4px 5px;font-size:0.8rem;color:#0f172a !important;">
                                                @if($pPhoto)
                                                    <img src="{{ $pPhoto }}" onerror="this.style.display='none';" style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:1px solid #86efac;" alt="{{ $pName }}">
                                                @else
                                                    <span style="width:24px;height:24px;border-radius:50%;background:{{ $pr['public'] ? '#1b5e20' : '#475569' }};color:#fff;font-size:0.65rem;font-weight:700;display:inline-flex;align-items:center;justify-content:center;">{{ mb_strtoupper(mb_substr($pName, 0, 2, 'UTF-8'), 'UTF-8') }}</span>
                                                @endif
                                                <span style="line-height:1.25;">
                                                    <strong>{{ $pName }}</strong>
                                                    @if($pIdx === 0 && $pr['people']->count() > 1)
                                                        <span style="background:#dcfce7;color:#166534;font-size:0.66rem;font-weight:700;padding:1px 6px;border-radius:999px;margin-left:3px;">Principal</span>
                                                    @elseif($pIdx > 0 && $pr['key'] === 'agent')
                                                        <span style="background:#e0f2fe;color:#0369a1;font-size:0.66rem;font-weight:700;padding:1px 6px;border-radius:999px;margin-left:3px;">Co-Agente</span>
                                                    @endif
                                                    <span style="display:block;font-size:0.71rem;color:#475569;">
                                                        @if(!empty($person->document))Doc: {{ $person->document }}@endif
                                                        @if($pPhone) · Tel: {{ $pPhone }}@endif
                                                        @if($pEmail) · {{ $pEmail }}@endif
                                                    </span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr><td>Creado por:</td><td>{{ optional($property->creator)->fullname ?? '-' }} ({{ $property->createdData() }})</td></tr>
                    <tr><td>Última edición:</td><td>{{ optional($property->editor)->fullname ?? '-' }} ({{ $property->updatedData() }})</td></tr>
                    @if($property->trashed())
                        <tr><td>Eliminado por:</td><td style="color:#b91c1c !important;">{{ optional($property->deleter)->fullname ?? '-' }} ({{ $property->deletedData() }})</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- COPROPIEDAD / PROPIEDAD HORIZONTAL (LEY 675 DE 2001) --}}
    @php
        $linkedCop = method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null;
    @endphp
    @if($linkedCop)
        @php $copWa = $linkedCop->adminWhatsappUrl('Hola, consulto sobre el inmueble Código ' . $property->code . ' ubicado en ' . $linkedCop->complex_name . '.'); @endphp
        <div class="pshow-card" style="margin-bottom:20px;border-left:4px solid #0369a1;">
            <div class="pshow-card-head" style="background:#f0f9ff;">
                <h6 style="color:#0369a1 !important;"><i class="material-icons" style="color:#0369a1;">domain</i> Copropiedad / Propiedad Horizontal (Ley 675 de 2001)</h6>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="{{ route('backoffice.complex.show', $linkedCop->id) }}" style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:8px;background:#ffffff;border:1px solid #bae6fd;color:#0369a1;font-size:0.76rem;font-weight:700;text-decoration:none;">
                        <i class="material-icons" style="font-size:14px;">visibility</i> Ver Expediente P.H.
                    </a>
                    <a href="{{ route('backoffice.juridica.constancias.create', ['type' => 'paz_salvo_arriendo_con_ph', 'property_id' => $property->id, 'copropiedad_id' => $linkedCop->id]) }}" style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:8px;background:#1b5e20;color:#ffffff;font-size:0.76rem;font-weight:700;text-decoration:none;">
                        <i class="material-icons" style="font-size:14px;">verified_user</i> Emitir Paz y Salvo P.H.
                    </a>
                </div>
            </div>
            <div class="pshow-card-body">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:#64748b;text-transform:uppercase;">Copropiedad</div>
                        <div style="font-size:1rem;font-weight:800;color:#0f291e;margin:2px 0;">{{ $linkedCop->complex_name }}</div>
                        <div style="font-size:0.8rem;color:#334155;">
                            @if($linkedCop->nit)<span style="background:#e0f2fe;color:#0369a1;padding:1px 7px;border-radius:999px;font-weight:700;margin-right:4px;">NIT {{ $linkedCop->nit }}</span>@endif
                            <span style="background:#dcfce7;color:#166534;padding:1px 7px;border-radius:999px;font-weight:700;">{{ $linkedCop->ph_regime ?: 'Residencial' }}</span>
                        </div>
                        @if($linkedCop->address)
                            <div style="font-size:0.8rem;color:#475569;margin-top:4px;">{{ $linkedCop->address }} · {{ $linkedCop->formattedLocation() }}</div>
                        @endif
                    </div>
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:#64748b;text-transform:uppercase;">Administrador(a) Actual P.H.</div>
                        <div style="font-size:0.95rem;font-weight:800;color:#0f172a;margin:2px 0;">{{ $linkedCop->admin_name ?: 'Pendiente por actualizar' }}</div>
                        <div style="font-size:0.8rem;color:#334155;">
                            @if($copWa)
                                <a href="{{ $copWa }}" target="_blank" rel="noopener" style="color:#15803d;font-weight:700;text-decoration:none;margin-right:8px;">WhatsApp: {{ $linkedCop->admin_phone }}</a>
                            @elseif($linkedCop->admin_phone)
                                <span style="margin-right:8px;">Tel: {{ $linkedCop->admin_phone }}</span>
                            @endif
                            @if($linkedCop->admin_email)
                                <a href="mailto:{{ $linkedCop->admin_email }}" style="color:#0369a1;text-decoration:none;">{{ $linkedCop->admin_email }}</a>
                            @endif
                        </div>
                        @if($linkedCop->admin_office_hours)
                            <div style="font-size:0.75rem;color:#64748b;margin-top:3px;">Horario: {{ $linkedCop->admin_office_hours }}</div>
                        @endif
                    </div>
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:#64748b;text-transform:uppercase;">Cuota y Gobierno P.H.</div>
                        <div style="font-size:0.82rem;color:#0f172a;margin-top:2px;">
                            <strong>Cuota Admon. ref.:</strong> {{ $linkedCop->admin_fee_approx ? '$ ' . number_format((float) $linkedCop->admin_fee_approx, 0, ',', '.') : 'N/D' }}<br>
                            @if($linkedCop->pets_policy)<strong>Mascotas:</strong> {{ $linkedCop->pets_policy }}<br>@endif
                            @if($linkedCop->bank_info)<strong>Cuenta Admon.:</strong> {{ $linkedCop->bank_info }}@endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- SERVICIOS PÚBLICOS DOMICILIARIOS --}}
    @php
        $psList = $propertyPublicServices ?? \App\Models\PropertyPublicService::forProperty((int) $property->id);
        $psSummaryText = \App\Models\PropertyPublicService::formatSummaryForDocuments((int) $property->id);
    @endphp
    <div class="pshow-card">
        <div class="pshow-card-head" style="flex-wrap:wrap;">
            <h6>
                <i class="material-icons">flash_on</i>
                Servicios Públicos Domiciliarios ({{ $psList->count() }})
                <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:#fef3c7;border:1px solid #fde68a;color:#92400e;font-size:0.7rem;font-weight:700;">
                    <i class="material-icons" style="font-size:13px;color:#b45309;">lock</i> Uso Interno
                </span>
            </h6>
            <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                @if($psList->isNotEmpty())
                    <button type="button" id="btnCopyPublicServicesSummary" class="pshow-btn" style="background:#0f172a;color:#ffffff !important;padding:6px 11px;font-size:0.77rem;">
                        <i class="material-icons" style="font-size:15px;">content_copy</i> Copiar Resumen
                    </button>
                    <textarea id="psSummaryPayload" style="position:absolute;left:-9999px;top:-9999px;" readonly>{{ "SERVICIOS PÚBLICOS — INMUEBLE " . $property->code . "\n" . $psSummaryText }}</textarea>
                @endif
                <a href="{{ route('backoffice.inventory.create', ['property_id' => $property->id]) }}" class="pshow-btn" style="background:#eff6ff;color:#1d4ed8 !important;border:1px solid #bfdbfe;padding:6px 11px;font-size:0.77rem;">
                    <i class="material-icons" style="font-size:15px;">assignment</i> Acta Inventario
                </a>
                @can('update', $property)
                    <a href="{{ route('backoffice.property.edit', $property) }}#sec-servicios-publicos" class="pshow-btn" style="background:#15803d;color:#ffffff !important;padding:6px 11px;font-size:0.77rem;">
                        <i class="material-icons" style="font-size:15px;">add_circle_outline</i> Gestionar Servicios
                    </a>
                @endcan
            </div>
        </div>
        <div class="pshow-card-body">
            @if($psList->isNotEmpty())
                <div class="pshow-ps-grid">
                    @foreach($psList as $svc)
                        @php
                            $meta = \App\Models\PropertyPublicService::serviceTypeMeta($svc->service_type);
                            $stCol = $svc->statusBadgeColors();
                            $avgCost = $svc->formattedAverageCost();
                        @endphp
                        <div class="pshow-ps-card" style="border-color:{{ $meta['border'] }};">
                            <div class="pshow-ps-head" style="background:{{ $meta['bg'] }};border-bottom-color:{{ $meta['border'] }};">
                                <div class="pshow-ps-head-left">
                                    <span class="pshow-ps-ico" style="color:{{ $meta['color'] }};border:1px solid {{ $meta['border'] }};">
                                        <i class="material-icons">{{ $meta['icon'] }}</i>
                                    </span>
                                    <div style="min-width:0;">
                                        <span class="pshow-ps-type" style="color:{{ $meta['color'] }};">{{ $meta['short'] }}</span>
                                        <span class="pshow-ps-prov" title="{{ $svc->provider_name }}">{{ $svc->provider_name ?: 'Empresa sin definir' }}</span>
                                    </div>
                                </div>
                                <span class="pshow-ps-status" style="background:{{ $stCol['bg'] }};color:{{ $stCol['color'] }};border:1px solid {{ $stCol['border'] }};">
                                    {{ $svc->payment_status ?: 'Al día' }}
                                </span>
                            </div>

                            <div class="pshow-ps-body">
                                <div class="pshow-ps-codebox">
                                    <div style="min-width:0;">
                                        <small>{{ $meta['code_label'] }}</small>
                                        <code>{{ $svc->account_code ?: 'Sin código registrado' }}</code>
                                    </div>
                                    @if(!empty($svc->account_code))
                                        <button type="button" class="pshow-ps-copy js-copy-ps-code" data-code="{{ $svc->account_code }}">
                                            <i class="material-icons" style="font-size:14px;">content_copy</i> Copiar
                                        </button>
                                    @endif
                                </div>

                                <div class="pshow-ps-meta">
                                    <div>
                                        <strong>Medidor / Contador</strong>
                                        <span>{{ $svc->meter_number ?: '—' }}@if(!empty($svc->meter_type)) ({{ $svc->meter_type }})@endif</span>
                                    </div>
                                    <div>
                                        <strong>Responsable Pago</strong>
                                        <span>{{ $svc->responsible_party ?: '—' }}</span>
                                    </div>
                                    <div>
                                        <strong>Última Lectura</strong>
                                        <span>{{ $svc->last_reading ?: '—' }}</span>
                                    </div>
                                    <div>
                                        <strong>Estrato / Tarifa</strong>
                                        <span>{{ $svc->stratum_or_tariff ?: '—' }}</span>
                                    </div>
                                    @if(!empty($svc->holder_name))
                                        <div style="grid-column:1 / -1;">
                                            <strong>Titular en Factura</strong>
                                            <span>{{ $svc->holder_name }}</span>
                                        </div>
                                    @endif
                                    @if(!empty($svc->billing_cycle) || !empty($svc->due_day) || $avgCost)
                                        <div>
                                            <strong>Ciclo / Día Pago</strong>
                                            <span>{{ trim(implode(' · ', array_filter([$svc->billing_cycle, $svc->due_day]))) ?: '—' }}</span>
                                        </div>
                                        <div>
                                            <strong>Promedio Mensual</strong>
                                            <span>{{ $avgCost ?: '—' }}</span>
                                        </div>
                                    @endif
                                    @if(!empty($svc->notes))
                                        <div style="grid-column:1 / -1;background:#f8fafc;padding:7px 9px;border-radius:7px;border:1px solid #e2e8f0;">
                                            <strong>Observaciones / Ubicación Medidor</strong>
                                            <span>{{ $svc->notes }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if(!empty($svc->provider_phone) || !empty($svc->payment_portal_url))
                                <div class="pshow-ps-foot">
                                    <span style="color:#475569;font-weight:600;">
                                        @if(!empty($svc->provider_phone))
                                            <i class="material-icons" style="font-size:14px;vertical-align:middle;color:#15803d;">phone</i> {{ $svc->provider_phone }}
                                        @endif
                                    </span>
                                    @if(!empty($svc->payment_portal_url))
                                        <a href="{{ $svc->payment_portal_url }}" target="_blank" rel="noopener" class="pshow-ps-link">
                                            <i class="material-icons" style="font-size:14px;">open_in_new</i> Portal / Factura
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:14px 16px;border-radius:10px;border:1.5px dashed #cbd5e1;background:#f8fafc;">
                    <div>
                        <strong style="display:block;color:#0f172a;font-size:0.9rem;">No hay servicios públicos relacionados a este inmueble</strong>
                        <small style="color:#64748b;">Registra agua, energía, gas, aseo, internet o administración con empresa, código de contrato y medidor para usarlos en contratos e inventarios.</small>
                    </div>
                    @can('update', $property)
                        <a href="{{ route('backoffice.property.edit', $property) }}#sec-servicios-publicos" class="pshow-btn" style="background:#15803d;color:#ffffff !important;">
                            <i class="material-icons">add_circle_outline</i> Agregar Servicios Públicos
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>

    {{-- MAPA EMBED --}}
    @if(!empty($property->map_code))
        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">map</i> Mapa de Ubicación</h6>
            </div>
            <div class="pshow-card-body pshow-map-wrap">
                {!! $property->map_code !!}
            </div>
        </div>
    @endif

    {{-- DESCRIPCIÓN, INVENTARIO, REQUISITOS Y NOTAS PRIVADAS --}}
    <div class="pshow-card">
        <div class="pshow-card-head">
            <h6><i class="material-icons">description</i> Descripción, Inventario, Requisitos y Notas Privadas</h6>
        </div>
        <div class="pshow-card-body">
            <div class="pshow-grid-2">
                <div>
                    <strong style="color:#166534;">Descripción Pública:</strong>
                    <div class="pshow-richtext" style="margin-top:6px;">{!! $property->description ?: '<p class="pshow-empty">Sin descripción registrada.</p>' !!}</div>
                </div>
                <div>
                    <strong style="color:#166534;">Inventario Manual:</strong>
                    <div class="pshow-richtext" style="margin-top:6px;">{!! $property->inventory ?: '<p class="pshow-empty">Sin inventario registrado.</p>' !!}</div>
                </div>
            </div>

            @if(!empty($property->requirements))
                <hr style="margin:16px 0;border:0;border-top:1px solid #e2e8f0;">
                <strong style="color:#166534;">Requisitos:</strong>
                <div class="pshow-richtext" style="margin-top:6px;">{!! $property->requirements !!}</div>
            @endif

            @if(!empty($property->private_notes))
                <hr style="margin:16px 0;border:0;border-top:1px solid #fecaca;">
                <strong style="color:#b91c1c;"><i class="material-icons" style="font-size:16px;vertical-align:middle;">lock</i> Notas Privadas (Absoluta Reserva):</strong>
                <div class="pshow-richtext" style="margin-top:6px;background:#fef2f2;padding:12px 14px;border-radius:8px;border:1px solid #fecaca;">{!! $property->private_notes !!}</div>
            @endif
        </div>
    </div>

    {{-- ATRIBUTOS Y ENTIDADES --}}
    <div class="pshow-grid-2">
        @php
            $attrSections = [
                ['title' => 'Atributos Internos', 'icon' => 'weekend', 'all' => $internal_attributes, 'selected' => is_array($property->internal_attributes) ? array_map('strval', $property->internal_attributes) : [], 'empty' => 'No se seleccionaron atributos internos.'],
                ['title' => 'Atributos Externos', 'icon' => 'nature_people', 'all' => $external_attributes, 'selected' => is_array($property->external_attributes) ? array_map('strval', $property->external_attributes) : [], 'empty' => 'No se seleccionaron atributos externos.'],
                ['title' => 'Atributos del Sector', 'icon' => 'location_city', 'all' => $industry_attributes, 'selected' => is_array($property->industry_attributes) ? array_map('strval', $property->industry_attributes) : [], 'empty' => 'No se seleccionaron atributos del sector.'],
                ['title' => 'Entidades Cercanas', 'icon' => 'store', 'all' => $entities, 'selected' => is_array($property->entities) ? array_map('strval', $property->entities) : [], 'empty' => 'No se seleccionaron entidades cercanas.'],
            ];
        @endphp
        @foreach($attrSections as $sec)
            @php
                $matched = $sec['all']->filter(function ($item) use ($sec) {
                    return in_array((string) $item->id, $sec['selected'], true);
                });
            @endphp
            <div class="pshow-card">
                <div class="pshow-card-head">
                    <h6><i class="material-icons">{{ $sec['icon'] }}</i> {{ $sec['title'] }} ({{ $matched->count() }})</h6>
                </div>
                <div class="pshow-card-body">
                    @if($matched->isNotEmpty())
                        <div class="pshow-chips">
                            @foreach($matched as $m)
                                <span class="pshow-chip"><i class="material-icons">check</i> {{ $m->name }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="pshow-empty">{{ $sec['empty'] }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- GALERÍA DE FOTOS --}}
    <div class="pshow-card">
        <div class="pshow-card-head">
            <h6><i class="material-icons">photo_library</i> Galería de Fotos ({{ count($galleryPhotos) }})</h6>
        </div>
        <div class="pshow-card-body">
            @if(!empty($galleryPhotos))
                <div class="pshow-gallery popup-gallery">
                    @foreach($galleryPhotos as $photo)
                        <a href="{{ asset('properties/photos/' . $property->code . '/others/' . $photo) }}" title="{{ $property->title }}">
                            <img src="{{ asset('properties/photos/' . $property->code . '/others/' . $photo) }}" alt="{{ $property->code }}" onerror="this.onerror=null;this.src='{{ $defaultImg }}';" />
                        </a>
                    @endforeach
                </div>
            @else
                <p class="pshow-empty">No se adjuntaron fotos adicionales.</p>
            @endif
        </div>
    </div>

    {{-- PLANOS, DOCUMENTOS, VIDEOS Y AUDIOS --}}
    <div class="pshow-grid-2">
        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">layers</i> Planos</h6>
            </div>
            <div class="pshow-card-body">
                @if(!empty($property->main_plan))
                    <p style="margin-top:0;"><strong>Plano Principal:</strong></p>
                    <a href="{{ asset('properties/plans/' . $property->code . '/main/' . $property->main_plan) }}" target="_blank">
                        <img src="{{ asset('properties/plans/' . $property->code . '/main/' . $property->main_plan) }}" style="max-width:100%;max-height:260px;border-radius:8px;border:1px solid #e2e8f0;" alt="Plano principal" />
                    </a>
                @endif
                @if(!empty($plansList))
                    <div class="pshow-gallery" style="margin-top:12px;">
                        @foreach($plansList as $pFile)
                            <a href="{{ asset('properties/plans/' . $property->code . '/others/' . $pFile) }}" target="_blank">
                                <img src="{{ asset('properties/plans/' . $property->code . '/others/' . $pFile) }}" alt="{{ $pFile }}" />
                            </a>
                        @endforeach
                    </div>
                @endif
                @if(empty($property->main_plan) && empty($plansList))
                    <p class="pshow-empty">No se adjuntaron planos del inmueble.</p>
                @endif
            </div>
        </div>

        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">attach_file</i> Documentos</h6>
            </div>
            <div class="pshow-card-body">
                <div class="pshow-doc-list">
                    @if(!empty($property->main_document))
                        <a class="pshow-doc-pill" href="{{ asset('properties/documents/' . $property->code . '/main/' . $property->main_document) }}" target="_blank">
                            <i class="material-icons" style="color:#2e7d32;">description</i> Principal: {{ $property->main_document }}
                        </a>
                    @endif
                    @foreach($docsList as $dFile)
                        <a class="pshow-doc-pill" href="{{ asset('properties/documents/' . $property->code . '/others/' . $dFile) }}" target="_blank">
                            <i class="material-icons" style="color:#1565c0;">attachment</i> {{ $dFile }}
                        </a>
                    @endforeach
                </div>
                @if(empty($property->main_document) && empty($docsList))
                    <p class="pshow-empty">No se adjuntaron documentos del inmueble.</p>
                @endif
            </div>
        </div>

        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">videocam</i> Videos y Enlaces</h6>
            </div>
            <div class="pshow-card-body">
                @if(!empty($property->main_video))
                    <video controls preload="metadata" poster="{{ $mainPhotoUrl }}" style="width:100%;max-height:280px;border-radius:8px;background:#000;">
                        <source src="{{ asset('properties/videos/' . $property->code . '/main/' . $property->main_video) }}" type="video/mp4">
                    </video>
                @endif
                @if(!empty($videosList))
                    <div class="pshow-doc-list" style="margin-top:10px;">
                        @foreach($videosList as $vFile)
                            <a class="pshow-doc-pill" href="{{ asset('properties/videos/' . $property->code . '/others/' . $vFile) }}" target="_blank">
                                <i class="material-icons" style="color:#7e22ce;">ondemand_video</i> {{ $vFile }}
                            </a>
                        @endforeach
                    </div>
                @endif
                @if(!empty($property->link_youtube) || !empty($property->link_facebook))
                    <div class="pshow-doc-list" style="margin-top:10px;">
                        @if(!empty($property->link_youtube))
                            <a class="pshow-doc-pill" href="{{ $property->link_youtube }}" target="_blank" rel="noopener">
                                <i class="material-icons" style="color:#dc2626;">play_circle_filled</i> Ver en YouTube
                            </a>
                        @endif
                        @if(!empty($property->link_facebook))
                            <a class="pshow-doc-pill" href="{{ $property->link_facebook }}" target="_blank" rel="noopener">
                                <i class="material-icons" style="color:#1d4ed8;">ondemand_video</i> Ver en Facebook
                            </a>
                        @endif
                    </div>
                @endif
                @if(empty($property->main_video) && empty($videosList) && empty($property->link_youtube) && empty($property->link_facebook))
                    <p class="pshow-empty">No se adjuntaron videos ni enlaces multimedia.</p>
                @endif
            </div>
        </div>

        <div class="pshow-card">
            <div class="pshow-card-head">
                <h6><i class="material-icons">audiotrack</i> Audios</h6>
            </div>
            <div class="pshow-card-body">
                @if(!empty($property->main_audio))
                    <p style="margin-top:0;"><strong>Audio Principal:</strong></p>
                    <audio controls style="width:100%;">
                        <source src="{{ asset('properties/audios/' . $property->code . '/main/' . $property->main_audio) }}">
                    </audio>
                @endif
                @if(!empty($audiosList))
                    @foreach($audiosList as $aFile)
                        <div style="margin-top:10px;">
                            <small style="color:#475569;display:block;margin-bottom:4px;">{{ $aFile }}</small>
                            <audio controls style="width:100%;">
                                <source src="{{ asset('properties/audios/' . $property->code . '/others/' . $aFile) }}">
                            </audio>
                        </div>
                    @endforeach
                @endif
                @if(empty($property->main_audio) && empty($audiosList))
                    <p class="pshow-empty">No se adjuntaron audios del inmueble.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- CÓDIGOS QR Y DE BARRAS --}}
    @php
        $propQrSrc = (!empty($property->qrcode) && is_file(public_path('properties/codes/qrcodes/' . $property->qrcode)))
            ? asset('properties/codes/qrcodes/' . $property->qrcode)
            : \App\Support\BarcodeService::makeQrDataUri(route('frontoffice.detalle-de-inmueble.show', $property), 200);
        $propBarcodeData = \App\Support\BarcodeService::resolveForProperty($property);
    @endphp
    <div class="pshow-card">
        <div class="pshow-card-head">
            <h6><i class="material-icons">code</i> Códigos QR y de Barras (Code 128)</h6>
        </div>
        <div class="pshow-card-body">
            <div class="pshow-grid-2" style="align-items:center;text-align:center;">
                <div>
                    <p style="margin:0 0 8px;font-weight:700;color:#166534;">Código QR (Enlace Directo)</p>
                    @if(!empty($propQrSrc))
                        <img src="{{ $propQrSrc }}" style="width:180px;height:180px;border:1px solid #e2e8f0;border-radius:10px;padding:6px;background:#fff;" alt="QR Inmueble {{ $property->code }}" />
                    @else
                        <p class="pshow-empty">Código QR no disponible.</p>
                    @endif
                </div>
                <div>
                    <p style="margin:0 0 8px;font-weight:700;color:#166534;">Código de Barras ({{ $propBarcodeData['code'] }})</p>
                    @if(!empty($propBarcodeData['src']))
                        <div style="display:inline-block;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px;max-width:100%;">
                            <img src="{{ $propBarcodeData['src'] }}" style="max-width:100%;height:auto;display:block;margin:0 auto;" alt="Código de barras {{ $propBarcodeData['code'] }}" />
                        </div>
                        @if(!empty($propBarcodeData['url']))
                            <div style="margin-top:8px;">
                                <a href="{{ $propBarcodeData['url'] }}" download="codigo-barras-{{ $propBarcodeData['code'] }}.png" style="font-size:0.8rem;font-weight:700;color:#15803d;text-decoration:none;">
                                    <i class="material-icons" style="font-size:15px;vertical-align:middle;">download</i> Descargar PNG HD
                                </a>
                            </div>
                        @endif
                    @else
                        <p class="pshow-empty">Código de barras no disponible.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- BITÁCORA DE NOVEDADES DEL INMUEBLE --}}
    @php
        $propNovelties = collect();
        try {
            \App\Services\PropertyNoveltyService::ensureSchemaReady();
            $propNovelties = \App\Models\PropertyNovelty::with(['evidences'])
                ->where('property_id', $property->id)
                ->orderByDesc('occurred_at')
                ->limit(10)
                ->get();
        } catch (\Throwable $e) {
            $propNovelties = collect();
        }
        $novCats = \App\Services\PropertyNoveltyService::CATEGORIES;
        $novSts = \App\Services\PropertyNoveltyService::STATUSES;
    @endphp
    <div class="pshow-card">
        <div class="pshow-card-head" style="flex-wrap:wrap;">
            <h6><i class="material-icons">assignment_late</i> Novedades y Evidencias del Inmueble ({{ $propNovelties->count() }})</h6>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <a href="{{ route('backoffice.novedades.create', ['property_id' => $property->id]) }}" class="pshow-btn pshow-btn-success" style="padding:6px 12px;font-size:0.78rem;">
                    <i class="material-icons">add_circle</i> Registrar Novedad
                </a>
                <a href="{{ route('backoffice.novedades.reports', ['property_id' => $property->id, 'group_by' => 'month']) }}" class="pshow-btn" style="padding:6px 12px;font-size:0.78rem;background:#1d4ed8;color:#ffffff !important;">
                    <i class="material-icons">assessment</i> Reportes (Día/Sem/Mes/Año)
                </a>
                <a href="{{ route('backoffice.novedades.index', ['property_id' => $property->id]) }}" class="pshow-btn" style="padding:6px 12px;font-size:0.78rem;background:#334155;color:#ffffff !important;">
                    <i class="material-icons">list</i> Ver Todas
                </a>
            </div>
        </div>
        <div class="pshow-card-body">
            @if($propNovelties->isNotEmpty())
                <div style="overflow-x:auto;">
                    <table class="striped" style="width:100%;font-size:0.84rem;">
                        <thead>
                            <tr>
                                <th>Código / Fecha</th>
                                <th>Asunto y Categoría</th>
                                <th>Propietario</th>
                                <th>Evidencias</th>
                                <th>Estado</th>
                                <th>Envío Manual</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($propNovelties as $pn)
                                <tr>
                                    <td style="white-space:nowrap;">
                                        <a href="{{ route('backoffice.novedades.show', $pn->id) }}" style="font-family:monospace;font-weight:800;color:#14532d;">{{ $pn->code }}</a>
                                        <div style="font-size:0.75rem;color:#64748b;">{{ optional($pn->event_date)->format('d/m/Y') }} {{ $pn->event_time }}</div>
                                    </td>
                                    <td>
                                        <strong>{{ $pn->title }}</strong>
                                        <div style="font-size:0.74rem;color:#475569;">{{ $novCats[$pn->category]['label'] ?? $pn->category }}</div>
                                    </td>
                                    <td>{{ $pn->owner_name ?: '—' }}</td>
                                    <td>{{ $pn->evidences->count() }} archivo(s)</td>
                                    <td>{{ $novSts[$pn->status]['label'] ?? $pn->status }}</td>
                                    <td style="font-size:0.75rem;">
                                        Inmob: <strong>{{ $pn->agency_sent_at ? 'Enviado' : 'Pendiente' }}</strong> ·
                                        Prop: <strong>{{ $pn->owner_sent_at ? 'Enviado' : 'Pendiente' }}</strong>
                                    </td>
                                    <td>
                                        <a href="{{ route('backoffice.novedades.show', $pn->id) }}" class="pshow-btn pshow-btn-success" style="padding:5px 10px;font-size:0.76rem;">
                                            Abrir / Enviar
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align:center;padding:18px;color:#64748b;">
                    No hay novedades registradas aún para este inmueble. Haz clic en <strong>Registrar Novedad</strong> para cargar fotos, documentos, evidencias o chats.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('foot')
<script src="{{ asset('assets/backoffice/vendors/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
<script>
$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    if ($.fn.magnificPopup) {
        $('.popup-gallery').magnificPopup({
            delegate: 'a',
            type: 'image',
            gallery: { enabled: true }
        });
    }

    function copyText(text, successMsg) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function () {
                if (window.Swal) Swal.fire({ icon: 'success', text: successMsg, timer: 1600, showConfirmButton: false });
                else alert(successMsg);
            });
        } else {
            var temp = document.createElement('textarea');
            temp.value = text;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            alert(successMsg);
        }
    }

    $('#btnCopyPublicUrl').on('click', function () {
        copyText($(this).data('copy'), 'Enlace público copiado al portapapeles.');
    });

    $('#copiador').on('click', function () {
        copyText($('#enlace').text(), 'Código del mapa copiado al portapapeles.');
    });

    $('.js-copy-ps-code').on('click', function () {
        copyText($(this).data('code'), 'Código de servicio público copiado al portapapeles.');
    });

    $('#btnCopyPublicServicesSummary').on('click', function () {
        var txt = $('#psSummaryPayload').val() || '';
        if (txt) {
            copyText(txt, 'Resumen completo de servicios públicos copiado para compartir.');
        }
    });

    $('#btnDeletePropertyShow').on('click', function () {
        var url = $(this).data('url');
        Swal.fire({
            title: '¿Eliminar inmueble?',
            text: 'El inmueble pasará a la papelera y dejará de mostrarse en el portal.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#c62828',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function (res) {
            if (res.isConfirmed || res.value) {
                $.ajax({
                    url: url,
                    method: 'DELETE',
                    dataType: 'json',
                    success: function (resp) {
                        Swal.fire({ icon: 'success', text: resp.message || 'Inmueble eliminado.' }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({ icon: 'error', text: xhr.responseJSON?.message || 'No se pudo eliminar el inmueble.' });
                    }
                });
            }
        });
    });

    $('#btnRestorePropertyShow').on('click', function () {
        var url = $(this).data('url');
        Swal.fire({
            title: '¿Restaurar inmueble?',
            text: 'El inmueble volverá a estar activo en la plataforma.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2e7d32',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(function (res) {
            if (res.isConfirmed || res.value) {
                $.ajax({
                    url: url,
                    method: 'POST',
                    dataType: 'json',
                    success: function (resp) {
                        Swal.fire({ icon: 'success', text: resp.message || 'Inmueble restaurado.' }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({ icon: 'error', text: xhr.responseJSON?.message || 'No se pudo restaurar el inmueble.' });
                    }
                });
            }
        });
    });
});
</script>
@endsection
