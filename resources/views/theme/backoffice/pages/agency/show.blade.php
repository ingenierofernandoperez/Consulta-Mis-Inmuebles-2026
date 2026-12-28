@extends('theme.backoffice.layouts.admin')

@section('title', 'Agencia: ' . ($agency->name ?: '#' . $agency->id))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cmi-ag-logo-frame {
            background: linear-gradient(135deg, #f8fafc 0%, #f0fdf4 100%);
            border: 1.5px solid #dcfce7;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            margin-bottom: 14px;
        }
        .cmi-ag-logo-frame img {
            max-width: 100%;
            max-height: 96px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .cmi-ag-slogan {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #14532d;
            font-size: 0.78rem;
            font-weight: 700;
            font-style: italic;
            margin: 6px 0 12px;
        }
        .cmi-ag-person-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 10px;
            text-align: left;
            transition: border-color .15s ease, background .15s ease;
        }
        .cmi-ag-person-card:hover {
            border-color: #86efac;
            background: #f0fdf4;
        }
        .cmi-ag-person-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #bbf7d0;
            flex-shrink: 0;
            background: #e2e8f0;
        }
        .cmi-ag-person-info {
            min-width: 0;
            flex: 1;
        }
        .cmi-ag-person-role {
            display: block;
            font-size: 0.69rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #15803d;
        }
        .cmi-ag-person-name {
            display: block;
            font-size: 0.86rem;
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-ag-person-sub {
            display: block;
            font-size: 0.74rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-ag-quick-btns {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin: 14px 0;
        }
        a.cmi-ag-btn, button.cmi-ag-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px;
            padding: 9px 12px !important;
            border-radius: 10px !important;
            font-size: 0.78rem !important;
            font-weight: 700 !important;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            line-height: 1.2 !important;
            transition: transform .15s ease, opacity .15s ease;
        }
        a.cmi-ag-btn:hover, button.cmi-ag-btn:hover {
            transform: translateY(-1px);
            opacity: .92;
        }
        a.cmi-ag-btn i.material-icons, button.cmi-ag-btn i.material-icons {
            font-size: 16px !important;
        }
        .cmi-ag-btn.is-wa { background: #15803d !important; color: #ffffff !important; }
        .cmi-ag-btn.is-mail { background: #1d4ed8 !important; color: #ffffff !important; }
        .cmi-ag-btn.is-web { background: #0f172a !important; color: #ffffff !important; }
        .cmi-ag-btn.is-copy { background: #334155 !important; color: #ffffff !important; }
        .cmi-ag-btn.is-amber { background: #b45309 !important; color: #ffffff !important; }

        .cmi-ag-bank-box {
            padding: 14px 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%);
            border: 1px solid #bfdbfe;
            margin-top: 14px;
        }
        .cmi-ag-bank-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }
        .cmi-ag-bank-head strong {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.84rem;
            color: #1e3a8a;
        }
        .cmi-ag-media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        .cmi-ag-media-tile {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .cmi-ag-media-preview {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }
        .cmi-ag-media-preview img {
            max-width: 100%;
            max-height: 118px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .cmi-ag-media-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #334155;
        }
        .cmi-ag-rut-box {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            background: #f8fafc;
        }
        .cmi-ag-rut-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 16px;
            background: #0f172a;
            color: #ffffff;
        }
        .cmi-ag-rut-bar strong {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.84rem;
            color: #ffffff;
        }
        .cmi-ag-rut-frame {
            width: 100%;
            height: 420px;
            border: 0;
            display: block;
            background: #ffffff;
        }
        .cmi-ag-map-box {
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .cmi-ag-map-box iframe {
            width: 100% !important;
            height: 340px !important;
            border: 0 !important;
            display: block !important;
        }
        .cmi-kpi-box.is-link {
            text-decoration: none;
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }
        .cmi-kpi-box.is-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
            border-color: #86efac;
        }
        @media (max-width: 640px) {
            .cmi-ag-quick-btns { grid-template-columns: 1fr; }
            .cmi-ag-rut-frame { height: 300px; }
        }
        @media print {
            .cmi-ag-quick-btns, .cmi-hero-actions, .cmi-ag-rut-bar a { display: none !important; }
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" style="color:#0f172a;">Agencias</a></li>
    <li class="breadcrumb-item active">{{ $agency->name ?: '#' . $agency->id }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.create') }}">Nueva Agencia</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.edit', $agency) }}">Editar Agencia</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.export') }}">Exportar Excel</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print()">Imprimir Ficha</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.restore') }}">Papelera / Restaurar</a></li>
@endsection

@section('content')
@php
    $fallbackLogo = url('assets/frontoffice/img/logo.png');
    $fallbackUserPhoto = url('images/users/photos/photo_default.jpg');

    $shortLogoUrl = !empty($agency->short_logo) ? url('images/agencies/short_logo/' . $agency->short_logo) : null;
    $longLogoUrl  = !empty($agency->long_logo)  ? url('images/agencies/long_logo/' . $agency->long_logo)   : null;
    $heroLogoUrl  = $longLogoUrl ?: ($shortLogoUrl ?: $fallbackLogo);

    $rawPhone = trim((string) ($agency->phone ?: ($agency->movil ?? '')));
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    if (strlen($cleanPhone) === 10 && str_starts_with($cleanPhone, '3')) {
        $cleanPhone = '57' . $cleanPhone;
    }
    $waUrl = $cleanPhone !== '' ? ('https://wa.me/' . $cleanPhone) : null;

    $rawWeb = trim((string) ($agency->url ?? ''));
    $webUrl = null;
    if ($rawWeb !== '') {
        $webUrl = preg_match('/^https?:\/\//i', $rawWeb) ? $rawWeb : ('https://' . $rawWeb);
    }

    $fullAddress = trim(implode(' ', array_filter([
        optional($agency->type_direction)->name,
        $agency->complement,
        $agency->numeral,
        $agency->stripe,
        $agency->address,
    ])));

    $locationLabel = implode(', ', array_filter([
        optional($agency->city)->city_name,
        optional($agency->state)->state_name,
        optional($agency->country)->country_name,
    ]));

    $hasCoords = is_numeric($agency->latitude) && is_numeric($agency->longitude) && (float) $agency->latitude != 0 && (float) $agency->longitude != 0;
    $mapsLink = !empty($agency->map_link)
        ? $agency->map_link
        : ($hasCoords ? ('https://www.google.com/maps?q=' . $agency->latitude . ',' . $agency->longitude) : ($fullAddress !== '' ? ('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($fullAddress . ', ' . $locationLabel)) : null));

    $rutUrl = !empty($agency->rut) ? url('archives/agencies/rut/' . $agency->rut) : null;
    $rutExt = !empty($agency->rut) ? strtolower(pathinfo((string) $agency->rut, PATHINFO_EXTENSION)) : '';
    $rutIsImage = in_array($rutExt, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);

    $st = $stats ?? [
        'properties_active' => 0,
        'properties_total' => 0,
        'contracts_total' => 0,
        'signatures_total' => 0,
        'inventories_total' => 0,
        'gateways_active' => 0,
        'agents_active' => 0,
    ];

    $copyData = trim(implode("\n", array_filter([
        $agency->name,
        $agency->nit ? ('NIT: ' . $agency->nit) : null,
        $rawPhone ? ('Teléfono: ' . $rawPhone) : null,
        $agency->email ? ('Email: ' . $agency->email) : null,
        $fullAddress ? ('Dirección: ' . $fullAddress . ($locationLabel ? (' · ' . $locationLabel) : '')) : null,
        $webUrl ? ('Web: ' . $webUrl) : null,
        optional($agency->bank)->name ? ('Banco: ' . optional($agency->bank)->name . ' · ' . (optional($agency->type_account_bank)->name ?: 'Cuenta') . ' ' . ($agency->account_number ?: '')) : null,
    ])));
@endphp

<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'business',
        'title' => $agency->name ?: 'Agencia Inmobiliaria #' . $agency->id,
        'subtitle' => trim(implode(' · ', array_filter([
            $agency->nit ? ('NIT ' . $agency->nit) : null,
            optional($agency->type_agency)->name ?: 'Agencia Inmobiliaria',
            $locationLabel ?: null,
        ]))),
        'actions' => [
            ['label' => 'Editar Agencia', 'url' => route('backoffice.agency.edit', $agency), 'icon' => 'edit', 'primary' => true],
            ['label' => 'Ver Nosotros (Web)', 'url' => route('frontoffice.nosotros.index'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Imprimir Ficha', 'url' => 'javascript:window.print()', 'icon' => 'print'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.agency.index'), 'icon' => 'arrow_back'],
        ],
    ])

    {{-- Indicadores corporativos reales --}}
    <div class="cmi-kpi-grid">
        <a href="{{ route('backoffice.property.index') }}" class="cmi-kpi-box is-link">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">domain</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $st['properties_active'] }}</div>
                <div class="cmi-kpi-lbl">Inmuebles Activos ({{ $st['properties_total'] }} total)</div>
            </div>
        </a>
        <a href="{{ route('backoffice.user.index') }}" class="cmi-kpi-box is-link">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">groups</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $st['agents_active'] }}</div>
                <div class="cmi-kpi-lbl">Agentes Inmobiliarios Activos</div>
            </div>
        </a>
        <a href="{{ route('backoffice.juridica.contrataciones.index') }}" class="cmi-kpi-box is-link">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">gavel</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $st['contracts_total'] }}</div>
                <div class="cmi-kpi-lbl">Contrataciones ({{ $st['signatures_total'] }} firmas)</div>
            </div>
        </a>
        <a href="{{ route('backoffice.paymentgateway.index') }}" class="cmi-kpi-box is-link">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">account_balance</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $st['gateways_active'] }}</div>
                <div class="cmi-kpi-lbl">Pasarelas Activas ({{ $st['inventories_total'] }} inventarios)</div>
            </div>
        </a>
    </div>

    <div class="cmi-detail-grid">
        {{-- COLUMNA IZQUIERDA: Identidad, Liderazgo y Acciones Rápidas --}}
        <div class="card">
            <div class="card-content" style="text-align:center;">
                <div class="cmi-ag-logo-frame">
                    <img src="{{ $heroLogoUrl }}" onerror="this.onerror=null;this.src='{{ $fallbackLogo }}';" alt="{{ $agency->name }}">
                </div>

                <h6 style="margin:0;font-weight:800;color:#0f172a;font-size:1.08rem;">{{ $agency->name }}</h6>

                @if(!empty($agency->slogan))
                    <div class="cmi-ag-slogan">“{{ $agency->slogan }}”</div>
                @endif

                <div style="margin:8px 0 14px;">
                    @if($agency->deleted_at)
                        <span class="cmi-badge-red">En Papelera</span>
                    @elseif(($agency->active ?? 'Si') === 'Si')
                        <span class="cmi-badge-green">Agencia Activa</span>
                    @else
                        <span class="cmi-badge-amber">Inactiva</span>
                    @endif
                    @if(!empty($agency->nit))
                        <span class="cmi-badge-blue">NIT {{ $agency->nit }}</span>
                    @endif
                    @if(!empty($agency->code))
                        <span class="cmi-badge-slate">Cód. {{ $agency->code }}</span>
                    @endif
                </div>

                {{-- Botones rápidos de contacto --}}
                <div class="cmi-ag-quick-btns">
                    @if($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="cmi-ag-btn is-wa">
                            <i class="material-icons">chat</i> WhatsApp
                        </a>
                    @endif
                    @if(!empty($agency->email))
                        <a href="mailto:{{ $agency->email }}" class="cmi-ag-btn is-mail">
                            <i class="material-icons">mail</i> Correo
                        </a>
                    @endif
                    @if($webUrl)
                        <a href="{{ $webUrl }}" target="_blank" rel="noopener" class="cmi-ag-btn is-web">
                            <i class="material-icons">language</i> Sitio Web
                        </a>
                    @endif
                    <button type="button" id="cmiCopyAgencyBtn" onclick="cmiCopyAgencyInfo()" class="cmi-ag-btn is-copy">
                        <i class="material-icons">content_copy</i> Copiar Datos
                    </button>
                </div>
                <textarea id="cmiAgencyCopyPayload" style="position:absolute;left:-9999px;top:-9999px;" readonly>{{ $copyData }}</textarea>

                {{-- Representación Legal y Contacto Principal --}}
                <div style="margin-top:16px;padding-top:14px;border-top:1px solid #f1f5f9;">
                    <strong style="display:block;text-align:left;font-size:0.74rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;margin-bottom:10px;">
                        Dirección y Contacto Interno
                    </strong>

                    @if($agency->ceo)
                        @php
                            $ceoPhoto = !empty($agency->ceo->photo) ? url('images/users/photos/' . $agency->ceo->photo) : $fallbackUserPhoto;
                        @endphp
                        <a href="{{ route('backoffice.user.show', $agency->ceo->slug ?: $agency->ceo->id) }}" class="cmi-ag-person-card" style="text-decoration:none;">
                            <img src="{{ $ceoPhoto }}" onerror="this.onerror=null;this.src='{{ $fallbackUserPhoto }}';" alt="{{ $agency->ceo->fullname }}" class="cmi-ag-person-avatar">
                            <span class="cmi-ag-person-info">
                                <span class="cmi-ag-person-role">Gerente General / CEO</span>
                                <span class="cmi-ag-person-name">{{ $agency->ceo->fullname ?: trim($agency->ceo->name . ' ' . $agency->ceo->last_name) }}</span>
                                <span class="cmi-ag-person-sub">{{ $agency->ceo->email ?: ($agency->ceo->phone ?: 'Ver ficha') }}</span>
                            </span>
                            <i class="material-icons" style="font-size:18px;color:#15803d;">chevron_right</i>
                        </a>
                    @endif

                    @if($agency->contact_user && optional($agency->contact_user)->id !== optional($agency->ceo)->id)
                        @php
                            $ctPhoto = !empty($agency->contact_user->photo) ? url('images/users/photos/' . $agency->contact_user->photo) : $fallbackUserPhoto;
                        @endphp
                        <a href="{{ route('backoffice.user.show', $agency->contact_user->slug ?: $agency->contact_user->id) }}" class="cmi-ag-person-card" style="text-decoration:none;">
                            <img src="{{ $ctPhoto }}" onerror="this.onerror=null;this.src='{{ $fallbackUserPhoto }}';" alt="{{ $agency->contact_user->fullname }}" class="cmi-ag-person-avatar">
                            <span class="cmi-ag-person-info">
                                <span class="cmi-ag-person-role">Contacto Principal</span>
                                <span class="cmi-ag-person-name">{{ $agency->contact_user->fullname ?: trim($agency->contact_user->name . ' ' . $agency->contact_user->last_name) }}</span>
                                <span class="cmi-ag-person-sub">{{ $agency->contact_user->email ?: ($agency->contact_user->phone ?: 'Ver ficha') }}</span>
                            </span>
                            <i class="material-icons" style="font-size:18px;color:#15803d;">chevron_right</i>
                        </a>
                    @elseif(!$agency->ceo)
                        <p class="cmi-muted" style="font-size:0.82rem;text-align:left;margin:0 0 10px;">Sin gerente ni contacto asignado.</p>
                    @endif
                </div>

                <table class="cmi-kv-table" style="text-align:left;margin-top:14px;">
                    <tr><th>ID</th><td><strong>#{{ $agency->id }}</strong></td></tr>
                    <tr><th>Prefijo (Slug)</th><td><code>{{ $agency->slug ?: '—' }}</code></td></tr>
                    <tr><th>Registrado</th><td>{{ $agency->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $agency->updatedData() }}</td></tr>
                    @if($agency->deleted_at)
                        <tr><th>Eliminado</th><td>{{ $agency->deletedData() }}</td></tr>
                    @endif
                </table>

                @php
                    $agencyBarcodeData = \App\Support\BarcodeService::resolveForAgency($agency);
                @endphp
                @if(!empty($agencyBarcodeData['src']))
                    <div style="margin-top:16px;padding-top:14px;border-top:1px solid #f1f5f9;">
                        <small class="cmi-muted" style="display:block;margin-bottom:8px;font-weight:700;">Código de Barras (Code 128)</small>
                        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:8px;display:inline-block;max-width:100%;">
                            <img src="{{ $agencyBarcodeData['src'] }}" alt="Código de barras {{ $agencyBarcodeData['code'] }}" style="max-width:100%;height:auto;display:block;margin:0 auto;">
                        </div>
                        @if(!empty($agencyBarcodeData['url']))
                            <div style="margin-top:6px;">
                                <a href="{{ $agencyBarcodeData['url'] }}" download="codigo-barras-{{ $agencyBarcodeData['code'] }}.png" style="font-size:0.75rem;font-weight:700;color:#15803d;text-decoration:none;">
                                    <i class="material-icons" style="font-size:14px;vertical-align:middle;">download</i> Descargar PNG
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- COLUMNA DERECHA: Datos Corporativos, Bancarios, Logos, RUT y Mapa --}}
        <div>
            {{-- 1. Datos Corporativos, Domicilio y Cuenta Bancaria --}}
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">apartment</i>
                        <div>
                            <h6>Información Corporativa y de Contacto</h6>
                            <p>Identificación tributaria, canales oficiales de atención y domicilio registrado.</p>
                        </div>
                    </div>

                    <div class="cmi-form-grid cols-2">
                        <table class="cmi-kv-table">
                            <tr><th>Razón Social</th><td><strong>{{ $agency->name }}</strong></td></tr>
                            <tr><th>NIT</th><td><strong>{{ $agency->nit ?: 'No registrado' }}</strong></td></tr>
                            <tr><th>Tipo de Agencia</th><td>{{ optional($agency->type_agency)->name ?: 'Sin definir' }}</td></tr>
                            <tr><th>Sede</th><td>{{ $agency->headquarters ?: 'Sede Principal' }}</td></tr>
                            <tr>
                                <th>Teléfono / Celular</th>
                                <td>
                                    @if($rawPhone !== '')
                                        <a href="tel:+{{ $cleanPhone }}" style="color:#14532d;font-weight:700;">{{ $rawPhone }}</a>
                                    @else
                                        <span class="cmi-muted">No registrado</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Correo Oficial</th>
                                <td>
                                    @if(!empty($agency->email))
                                        <a href="mailto:{{ $agency->email }}" style="color:#14532d;font-weight:700;">{{ $agency->email }}</a>
                                    @else
                                        <span class="cmi-muted">No registrado</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Sitio Web</th>
                                <td>
                                    @if($webUrl)
                                        <a href="{{ $webUrl }}" target="_blank" rel="noopener" style="color:#1d4ed8;font-weight:700;">{{ $agency->url }} ↗</a>
                                    @else
                                        <span class="cmi-muted">No registrado</span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <table class="cmi-kv-table">
                            <tr><th>País</th><td>{{ optional($agency->country)->country_name ?: 'Colombia' }}</td></tr>
                            <tr><th>Departamento</th><td>{{ optional($agency->state)->state_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Ciudad</th><td>{{ optional($agency->city)->city_name ?: 'No registrada' }}</td></tr>
                            <tr><th>Dirección Completa</th><td>{{ $fullAddress ?: 'No registrada' }}</td></tr>
                            <tr><th>Código Postal</th><td>{{ $agency->zipcode ?: '—' }}</td></tr>
                            <tr><th>Coordenadas</th><td>@if($hasCoords)<code>{{ $agency->latitude }}, {{ $agency->longitude }}</code>@else <span class="cmi-muted">No registradas</span> @endif</td></tr>
                            <tr>
                                <th>Enlace Google Maps</th>
                                <td>
                                    @if($mapsLink)
                                        <a href="{{ $mapsLink }}" target="_blank" rel="noopener" style="color:#15803d;font-weight:700;">Abrir ubicación en mapa ↗</a>
                                    @else
                                        <span class="cmi-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- Cuentas Bancarias Corporativas (Múltiples con Predeterminada) --}}
                    <div style="margin-top:18px;padding-top:16px;border-top:1px solid #f1f5f9;">
                        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px;">
                            <strong style="display:inline-flex;align-items:center;gap:6px;font-size:0.9rem;color:#0f172a;">
                                <i class="material-icons" style="font-size:20px;color:#15803d;">account_balance</i>
                                Cuentas Bancarias Corporativas ({{ ($bankAccounts ?? collect())->count() }})
                            </strong>
                            <a href="{{ route('backoffice.agency.edit', $agency) }}#cmi-bank-accounts" class="cmi-ag-btn is-wa" style="padding:6px 12px !important;font-size:0.75rem !important;">
                                <i class="material-icons" style="font-size:15px !important;">add_circle_outline</i> Gestionar Cuentas
                            </a>
                        </div>

                        @include('theme.backoffice.layouts.includes.bank-accounts-show-cards', [
                            'bankAccounts' => $bankAccounts ?? collect(),
                            'editUrl' => route('backoffice.agency.edit', $agency) . '#cmi-bank-accounts',
                            'defaultRouteName' => 'backoffice.agency.bank_account_default',
                            'ownerRouteParam' => $agency->id,
                        ])
                    </div>

                    @if(!empty(trim(strip_tags((string) $agency->description))))
                        <div style="margin-top:16px;padding:15px 18px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
                            <strong style="display:block;font-size:0.78rem;text-transform:uppercase;letter-spacing:.04em;color:#475569;margin-bottom:6px;">
                                Descripción Institucional
                            </strong>
                            <div style="color:#1e293b;font-size:0.9rem;line-height:1.65;">{!! $agency->description !!}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 2. Identidad Visual (Logotipos) y Documento RUT --}}
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">verified</i>
                        <div>
                            <h6>Identidad Visual y Documentación Tributaria (RUT)</h6>
                            <p>Logotipos oficiales usados en documentos, PDFs y sitio web, junto con el RUT corporativo.</p>
                        </div>
                    </div>

                    <div class="cmi-ag-media-grid">
                        <div class="cmi-ag-media-tile">
                            <div class="cmi-ag-media-preview">
                                <img src="{{ $longLogoUrl ?: $fallbackLogo }}" onerror="this.onerror=null;this.src='{{ $fallbackLogo }}';" alt="Logo Horizontal {{ $agency->name }}">
                            </div>
                            <div class="cmi-ag-media-foot">
                                <span>Logo Principal / Horizontal</span>
                                @if($longLogoUrl)
                                    <a href="{{ $longLogoUrl }}" target="_blank" rel="noopener" class="cmi-ag-btn is-wa" style="padding:4px 9px !important;font-size:0.72rem !important;">Ver Full</a>
                                @else
                                    <span class="cmi-badge-slate">Por defecto</span>
                                @endif
                            </div>
                        </div>

                        <div class="cmi-ag-media-tile">
                            <div class="cmi-ag-media-preview">
                                <img src="{{ $shortLogoUrl ?: $fallbackLogo }}" onerror="this.onerror=null;this.src='{{ $fallbackLogo }}';" alt="Logo Corto {{ $agency->name }}">
                            </div>
                            <div class="cmi-ag-media-foot">
                                <span>Logo Corto / Isotipo</span>
                                @if($shortLogoUrl)
                                    <a href="{{ $shortLogoUrl }}" target="_blank" rel="noopener" class="cmi-ag-btn is-wa" style="padding:4px 9px !important;font-size:0.72rem !important;">Ver Full</a>
                                @else
                                    <span class="cmi-badge-slate">Por defecto</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($rutUrl)
                        <div class="cmi-ag-rut-box">
                            <div class="cmi-ag-rut-bar">
                                <strong><i class="material-icons" style="font-size:18px;color:#86efac;">picture_as_pdf</i> Registro Único Tributario (RUT) · {{ $agency->rut }}</strong>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                    <a href="{{ $rutUrl }}" target="_blank" rel="noopener" class="cmi-ag-btn is-wa" style="padding:6px 11px !important;">
                                        <i class="material-icons">open_in_new</i> Abrir RUT
                                    </a>
                                    <a href="{{ $rutUrl }}" download class="cmi-ag-btn is-mail" style="padding:6px 11px !important;">
                                        <i class="material-icons">download</i> Descargar
                                    </a>
                                </div>
                            </div>
                            @if($rutIsImage)
                                <div style="padding:16px;text-align:center;background:#fff;">
                                    <img src="{{ $rutUrl }}" alt="RUT {{ $agency->name }}" style="max-width:100%;max-height:460px;border-radius:8px;border:1px solid #e2e8f0;">
                                </div>
                            @else
                                <iframe src="{{ $rutUrl }}" class="cmi-ag-rut-frame" title="Documento RUT {{ $agency->name }}"></iframe>
                            @endif
                        </div>
                    @else
                        <div style="padding:20px;border-radius:12px;border:1px dashed #cbd5e1;background:#f8fafc;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                            <div>
                                <strong style="color:#0f172a;font-size:0.88rem;display:block;">Aún no se ha cargado el archivo RUT</strong>
                                <small class="cmi-muted">Puedes adjuntar el PDF o imagen del RUT editando la ficha de la agencia.</small>
                            </div>
                            <a href="{{ route('backoffice.agency.edit', $agency) }}" class="cmi-ag-btn is-amber">
                                <i class="material-icons">upload_file</i> Cargar RUT
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 3. Ubicación Geográfica y Mapa Interactivo --}}
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head" style="justify-content:space-between;flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <i class="material-icons">location_on</i>
                            <div>
                                <h6>Ubicación Geográfica de la Sede</h6>
                                <p>{{ $fullAddress ?: 'Dirección no registrada' }}{{ $locationLabel ? (' · ' . $locationLabel) : '' }}</p>
                            </div>
                        </div>
                        @if($mapsLink)
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener" class="cmi-ag-btn is-wa">
                                <i class="material-icons">map</i> Abrir en Google Maps
                            </a>
                        @endif
                    </div>

                    @if(!empty(trim((string) $agency->map_code)))
                        <div class="cmi-ag-map-box">
                            {!! $agency->map_code !!}
                        </div>
                    @elseif($hasCoords)
                        <div class="cmi-ag-map-box">
                            <iframe
                                src="https://maps.google.com/maps?q={{ $agency->latitude }},{{ $agency->longitude }}&z=16&output=embed"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Mapa de {{ $agency->name }}"></iframe>
                        </div>
                    @elseif($fullAddress !== '')
                        <div class="cmi-ag-map-box">
                            <iframe
                                src="https://maps.google.com/maps?q={{ rawurlencode($fullAddress . ', ' . $locationLabel) }}&z=15&output=embed"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Mapa de {{ $agency->name }}"></iframe>
                        </div>
                    @else
                        <p class="cmi-muted" style="margin:0;font-size:0.86rem;">No se ha configurado dirección ni código de mapa para esta sede.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
function cmiCopyText(text, btnEl) {
    var done = function() {
        if (btnEl) {
            var orig = btnEl.innerHTML;
            btnEl.innerHTML = '<i class="material-icons">check</i> ¡Copiado!';
            setTimeout(function() { btnEl.innerHTML = orig; }, 2000);
        }
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(function() {});
    } else {
        var tmp = document.createElement('textarea');
        tmp.value = text;
        document.body.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        document.body.removeChild(tmp);
        done();
    }
}
function cmiCopyAgencyInfo() {
    var ta = document.getElementById('cmiAgencyCopyPayload');
    var btn = document.getElementById('cmiCopyAgencyBtn');
    if (ta) cmiCopyText(ta.value, btn);
}
</script>
@endsection
