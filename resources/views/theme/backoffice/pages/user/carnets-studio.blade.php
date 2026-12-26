@extends('theme.backoffice.layouts.admin')

@section('title', 'Centro de Carnets Corporativos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cmi-cs-toolbar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 15px 18px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        .cmi-cs-search-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex: 1 1 360px;
        }
        .cmi-cs-input, .cmi-cs-select, .cmi-cs-textarea {
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            padding: 7px 11px !important;
            font-size: 13px !important;
            color: #0f172a !important;
            background: #ffffff !important;
            height: 38px !important;
            margin: 0 !important;
            box-sizing: border-box !important;
        }
        .cmi-cs-textarea {
            height: 70px !important;
            width: 100% !important;
            resize: vertical;
            line-height: 1.4;
        }

        /* Panel de configuración firma y legales */
        .cmi-cs-cfg-drawer {
            display: none;
            background: #ffffff;
            border: 1px solid #bbf7d0;
            border-left: 5px solid #1b5e20;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 18px;
            box-shadow: 0 6px 22px rgba(20, 83, 45, 0.08);
        }
        .cmi-cs-cfg-drawer.is-open { display: block; }
        .cmi-cs-cfg-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 960px) { .cmi-cs-cfg-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .cmi-cs-cfg-grid { grid-template-columns: minmax(0, 1fr); } }
        .cmi-cs-field label {
            display: block;
            font-size: 11.8px;
            font-weight: 800;
            color: #14532d;
            margin-bottom: 4px;
        }
        .cmi-cs-sig-canvas {
            width: 100%;
            max-width: 340px;
            height: 92px;
            border: 1.5px dashed #6eb04f;
            border-radius: 10px;
            background: #ffffff;
            cursor: crosshair;
            touch-action: none;
            display: block;
        }

        /* Galería de carnets frente + reverso */
        .cmi-cs-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        @media (max-width: 1260px) {
            .cmi-cs-grid { grid-template-columns: minmax(0, 1fr); }
        }
        .cmi-cs-user-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-cs-user-card.is-selected {
            border-color: #1b5e20;
            box-shadow: 0 10px 28px rgba(27, 94, 32, 0.16);
        }
        .cmi-cs-user-head {
            padding: 12px 16px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .cmi-cs-stage {
            padding: 20px 14px;
            background: linear-gradient(135deg, #ecfdf5 0%, #dcfce7 50%, #e7f6d5 100%);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* Porta-carnet estilo lanyard (inspirado en el diseño adjunto) */
        .cmi-holder-shell {
            background: linear-gradient(180deg, #b8e6a3 0%, #9ad983 100%);
            padding: 14px 9px 10px 9px;
            border-radius: 14px;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.18), inset 0 1px 0 rgba(255, 255, 255, 0.65);
            position: relative;
        }
        .cmi-holder-slot {
            width: 48px;
            height: 7px;
            border-radius: 999px;
            background: rgba(20, 83, 45, 0.28);
            margin: 0 auto 9px auto;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.25);
        }
        .cmi-cs-stage.is-plain .cmi-holder-shell {
            background: transparent;
            padding: 0;
            box-shadow: none;
        }
        .cmi-cs-stage.is-plain .cmi-holder-slot {
            display: none;
        }

        /* Tarjeta visual (proporción exacta 64x102mm => 242x386px) */
        .cmi-web-card {
            position: relative;
            width: 242px;
            height: 386px;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            text-align: left;
            color: #0f172a;
        }
        .cmi-wc-front-bg {
            position: absolute;
            top: 0; left: 0; width: 242px; height: 117px;
            z-index: 1;
            pointer-events: none;
        }
        .cmi-wc-brand {
            position: absolute;
            top: 10px; left: 10px; right: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 3;
        }
        .cmi-wc-logo {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #a3d95c;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            padding: 3px;
            box-sizing: border-box;
        }
        .cmi-wc-logo img { width: 100%; height: 100%; object-fit: contain; }
        .cmi-wc-cname { font-size: 8.3px; font-weight: 800; color: #ffffff; line-height: 1.15; letter-spacing: 0.15px; }
        .cmi-wc-ctag { font-size: 6.4px; font-weight: 800; color: #fde047; margin-top: 2px; }
        .cmi-wc-cnit { font-size: 6.3px; color: #dcfce7; margin-top: 1px; }

        .cmi-wc-avatar {
            position: absolute;
            top: 59px; left: 50%; transform: translateX(-50%);
            width: 86px; height: 86px;
            border-radius: 50%;
            background: #a3d95c;
            padding: 4.5px;
            box-sizing: border-box;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.22);
            z-index: 4;
        }
        .cmi-wc-avatar-in {
            width: 100%; height: 100%;
            border-radius: 50%;
            background: #ffffff;
            padding: 2.5px;
            box-sizing: border-box;
        }
        .cmi-wc-avatar-in img {
            width: 100%; height: 100%;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }

        .cmi-wc-identity {
            position: absolute;
            top: 152px; left: 10px; right: 10px;
            text-align: center;
            z-index: 3;
        }
        .cmi-wc-name {
            font-size: 12.2px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            line-height: 1.15;
        }
        .cmi-wc-name.is-long { font-size: 10.6px; }
        .cmi-wc-title {
            font-size: 8.6px;
            font-weight: 800;
            color: #1b5e20;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-top: 3px;
        }
        .cmi-wc-role-pill {
            display: inline-block;
            margin-top: 4px;
            padding: 1.5px 8px;
            border-radius: 999px;
            background: #ecfdf5;
            border: 1px solid #86efac;
            color: #14532d;
            font-size: 6.8px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .cmi-wc-front-body {
            position: absolute;
            top: 204px; left: 11px; right: 11px;
            border-top: 1px solid #e2e8f0;
            padding-top: 7px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            z-index: 3;
        }
        .cmi-wc-info { flex: 1 1 auto; min-width: 0; }
        .cmi-wc-row { margin-bottom: 6px; line-height: 1.18; }
        .cmi-wc-lbl { font-size: 6.4px; font-weight: 800; color: #1b5e20; text-transform: uppercase; display: block; }
        .cmi-wc-val { font-size: 7.7px; font-weight: 700; color: #1e293b; word-break: break-word; overflow-wrap: anywhere; }
        .cmi-wc-qr {
            width: 74px;
            flex-shrink: 0;
            background: #ffffff;
            border: 1.5px solid #6eb04f;
            border-radius: 7px;
            padding: 4px;
            text-align: center;
            box-sizing: border-box;
        }
        .cmi-wc-qr img { width: 63px; height: 63px; display: block; margin: 0 auto; }
        .cmi-wc-qr span { display: block; font-size: 5.8px; font-weight: 800; color: #14532d; margin-top: 3px; text-transform: uppercase; }
        .cmi-wc-email-full {
            position: absolute;
            top: 300px; left: 11px; right: 11px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 4px 7px;
            z-index: 4;
        }
        .cmi-wc-email-full .cmi-wc-val { font-size: 7.4px; }

        .cmi-wc-webstrip {
            position: absolute;
            bottom: 10px; left: 0; right: 0;
            height: 24px;
            background: #f0fdf4;
            border-top: 1px solid #bbf7d0;
            display: flex; align-items: center; justify-content: center;
            font-size: 7.5px; font-weight: 800; color: #14532d;
            z-index: 3;
        }
        .cmi-wc-bottombar {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 10px;
            background: #14532d;
            border-top: 2.5px solid #6eb04f;
            z-index: 4;
        }

        /* Reverso web */
        .cmi-wc-back-top {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 23px;
            background: #14532d;
            border-top: 3px solid #d4a62a;
            display: flex; align-items: center; justify-content: center;
            font-size: 6.8px; font-weight: 800; color: #ffffff;
            letter-spacing: 0.4px; text-transform: uppercase;
            z-index: 3;
        }
        .cmi-wc-legal {
            position: absolute;
            top: 28px; left: 13px; right: 13px;
            font-size: 6.5px; line-height: 1.28; color: #334155;
            z-index: 3;
        }
        .cmi-wc-legal ul { margin: 0; padding: 0; list-style: none; }
        .cmi-wc-legal li { position: relative; padding-left: 9px; margin-bottom: 4px; text-align: justify; }
        .cmi-wc-legal li::before { content: "•"; position: absolute; left: 0; top: 0; color: #1b5e20; font-weight: 900; }

        .cmi-wc-meta {
            position: absolute;
            top: 142px; left: 13px; right: 13px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 7px;
            padding: 5px 8px;
            text-align: center;
            font-size: 7px; color: #14532d; line-height: 1.38;
            z-index: 3;
        }
        .cmi-wc-meta strong { color: #0f172a; }

        .cmi-wc-sig {
            position: absolute;
            top: 180px; left: 12px; right: 12px;
            text-align: center;
            z-index: 3;
        }
        .cmi-wc-sig img { max-width: 185px; max-height: 54px; display: block; margin: 0 auto 2px auto; object-fit: contain; }
        .cmi-wc-sig-rule { width: 170px; border-top: 1.2px solid #475569; margin: 0 auto 3px auto; }
        .cmi-wc-sig-name { font-size: 8.6px; font-weight: 800; color: #14532d; }
        .cmi-wc-sig-role { font-size: 6.5px; color: #475569; }

        .cmi-wc-barcode {
            position: absolute;
            top: 264px; left: 14px; right: 14px;
            text-align: center;
            z-index: 4;
        }
        .cmi-wc-barcode img { width: 168px; height: 29px; display: block; margin: 0 auto; }
        .cmi-wc-barcode span { display: block; font-size: 6.8px; font-weight: 800; color: #0f172a; letter-spacing: 1.3px; margin-top: 2px; }

        .cmi-wc-back-bg {
            position: absolute;
            bottom: 0; left: 0; width: 242px; height: 83px;
            z-index: 1;
            pointer-events: none;
        }
        .cmi-wc-back-ft {
            position: absolute;
            bottom: 8px; left: 8px; right: 8px;
            text-align: center;
            z-index: 3;
        }
        .cmi-wc-back-ft-b { font-size: 8.4px; font-weight: 800; color: #ffffff; }
        .cmi-wc-back-ft-s { font-size: 6.4px; font-weight: 800; color: #fde047; margin-top: 2px; }

        .cmi-cs-user-foot {
            padding: 11px 16px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Carnets Corporativos</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.carnets') }}" target="_blank">Descargar Todos en PDF</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="javascript:void(0);" onclick="cmiToggleCarnetCfg()">Configurar Firma y Legales</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.index') }}">Listado de Usuarios</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'badge',
        'title' => 'Centro de Carnets Corporativos',
        'subtitle' => 'Genera e imprime credenciales profesionales frente y reverso con logo, código QR de verificación en vivo, firma autorizada, información legal y código de barras.',
        'actions' => [
            ['url' => route('backoffice.user.carnets'), 'label' => 'Descargar Todos (PDF)', 'icon' => 'picture_as_pdf', 'primary' => true, 'blank' => true],
            ['url' => route('backoffice.user.index'), 'label' => 'Volver a Usuarios', 'icon' => 'arrow_back'],
        ],
    ])

    {{-- KPIs --}}
    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">badge</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $cards->count() }}</div>
                <div class="cmi-kpi-lbl">Carnets Listos (Activos)</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">photo_camera</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $withPhotoCount }}</div>
                <div class="cmi-kpi-lbl">Con Fotografía Propia</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">qr_code_2</i></div>
            <div>
                <div class="cmi-kpi-val">QR + 128</div>
                <div class="cmi-kpi-lbl">Verificación QR y Barras</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">verified</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $config['validity_months'] }} meses</div>
                <div class="cmi-kpi-lbl">Vigencia Configurada</div>
            </div>
        </div>
    </div>

    {{-- BARRA DE FILTROS Y ACCIONES EN LOTE --}}
    <div class="cmi-cs-toolbar">
        <div class="cmi-cs-search-group">
            <input type="text" id="carnetSearchInput" class="cmi-cs-input browser-default" style="min-width:230px;flex:1 1 230px;"
                placeholder="Buscar por nombre, documento, cargo, código o correo...">
            <select id="carnetRoleFilter" class="cmi-cs-select browser-default" style="min-width:160px;">
                <option value="">Todos los roles</option>
                @foreach($roles as $r)
                    <option value="{{ mb_strtolower($r->name, 'UTF-8') }}">{{ $r->name }}</option>
                @endforeach
            </select>
            <select id="carnetPosFilter" class="cmi-cs-select browser-default" style="min-width:170px;">
                <option value="">Todos los cargos</option>
                @foreach($positions ?? [] as $p)
                    <option value="{{ mb_strtolower($p->name, 'UTF-8') }}">{{ $p->name }}</option>
                @endforeach
            </select>
            <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;font-size:12.5px;font-weight:700;color:#14532d;margin:0;">
                <input type="checkbox" id="toggleLanyardFrame" checked style="position:static;opacity:1;pointer-events:auto;width:16px;height:16px;accent-color:#1b5e20;">
                <span>Vista porta-carnet</span>
            </label>
        </div>

        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <button type="button" class="btn btn-small grey darken-3 white-text" style="border-radius:9px;" onclick="cmiSelectVisibleCarnets()">
                <i class="material-icons left" style="font-size:17px;margin-right:4px;">select_all</i>Sel. visibles
            </button>
            <button type="button" id="btnDownloadSelected" class="btn btn-small blue darken-2 white-text" style="border-radius:9px;" onclick="cmiDownloadSelectedPdf()">
                <i class="material-icons left" style="font-size:17px;margin-right:4px;">picture_as_pdf</i>PDF Seleccionados (<span id="selCountSpan">0</span>)
            </button>
            <button type="button" class="btn btn-small green darken-3 white-text" style="border-radius:9px;" onclick="cmiToggleCarnetCfg()">
                <i class="material-icons left" style="font-size:17px;margin-right:4px;">draw</i>Firma y Legales
            </button>
        </div>
    </div>

    {{-- DRAWER DE CONFIGURACIÓN DE FIRMA AUTORIZADA Y TEXTOS LEGALES --}}
    <div class="cmi-cs-cfg-drawer" id="carnetConfigDrawer">
        <form method="POST" action="{{ route('backoffice.user.carnets_config') }}" enctype="multipart/form-data" id="carnetConfigForm">
            @csrf
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <div>
                    <h6 style="margin:0;font-weight:800;color:#14532d;">Configuración Corporativa del Carnet (Firma del Gerente General, Vigencia e Información Legal)</h6>
                    <small style="color:#64748b;">La firma del reverso corresponde siempre al Gerente General (<strong>Fernando Pérez</strong>) y se sincroniza automáticamente con <a href="{{ route('backoffice.juridica.firmas.index') }}" style="color:#15803d;font-weight:700;text-decoration:underline;">Firmas Electrónicas</a> y <a href="{{ route('backoffice.cashreceipt.index') }}" style="color:#15803d;font-weight:700;text-decoration:underline;">Recibos de Caja</a>.</small>
                </div>
                <button type="button" class="btn-flat" onclick="cmiToggleCarnetCfg()" style="color:#475569;font-weight:700;">Cerrar ✕</button>
            </div>

            <div class="cmi-cs-cfg-grid">
                <div class="cmi-cs-field">
                    <label>Firmante Institucional (Gerente General · Fijo)</label>
                    <input type="text" name="signer_name" class="cmi-cs-input browser-default" style="width:100%;background:#f1f5f9 !important;font-weight:700;" value="{{ \App\Services\CorporateSignatureService::MANAGER_NAME }}" readonly>
                </div>
                <div class="cmi-cs-field">
                    <label>Cargo del Firmante</label>
                    <input type="text" name="signer_title" class="cmi-cs-input browser-default" style="width:100%;" value="{{ $config['signer_title'] }}" required>
                </div>
                <div class="cmi-cs-field">
                    <label>Vigencia del Carnet (meses)</label>
                    <input type="number" name="validity_months" min="1" max="60" class="cmi-cs-input browser-default" style="width:100%;" value="{{ $config['validity_months'] }}" required>
                </div>
                <div class="cmi-cs-field">
                    <label>Teléfono / WhatsApp Corporativo</label>
                    <input type="text" name="company_phone" class="cmi-cs-input browser-default" style="width:100%;" value="{{ $config['company_phone'] }}">
                </div>
                <div class="cmi-cs-field">
                    <label>Página Web Oficial</label>
                    <input type="text" name="website" class="cmi-cs-input browser-default" style="width:100%;" value="{{ $config['website'] }}">
                </div>
                <div class="cmi-cs-field">
                    <label>Correo Corporativo por Defecto</label>
                    <input type="email" name="company_email" class="cmi-cs-input browser-default" style="width:100%;" value="{{ $config['company_email'] }}">
                </div>
                <div class="cmi-cs-field">
                    <label>Dirección Corporativa</label>
                    <input type="text" name="company_address" class="cmi-cs-input browser-default" style="width:100%;" value="{{ $config['company_address'] }}">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;margin-top:12px;">
                <div class="cmi-cs-field">
                    <label>Cláusula Legal 1 (Propiedad y uso)</label>
                    <textarea name="legal_bullet_1" class="cmi-cs-textarea browser-default">{{ $config['legal_bullet_1'] }}</textarea>
                </div>
                <div class="cmi-cs-field">
                    <label>Cláusula Legal 2 (Devolución / pérdida)</label>
                    <textarea name="legal_bullet_2" class="cmi-cs-textarea browser-default">{{ $config['legal_bullet_2'] }}</textarea>
                </div>
                <div class="cmi-cs-field">
                    <label>Cláusula Legal 3 (Ley 1581 y verificación QR)</label>
                    <textarea name="legal_bullet_3" class="cmi-cs-textarea browser-default">{{ $config['legal_bullet_3'] }}</textarea>
                </div>
            </div>

            <div style="margin-top:14px;padding-top:14px;border-top:1px dashed #cbd5e1;display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;align-items:start;">
                <div class="cmi-cs-field">
                    <label>Firma Actual en el Reverso</label>
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px;text-align:center;">
                        <img src="{{ $sharedAssets['signature_data_uri'] }}" alt="Firma actual" style="max-height:58px;max-width:210px;display:block;margin:0 auto;">
                    </div>
                    <label style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;cursor:pointer;font-weight:700;color:#b91c1c;">
                        <input type="checkbox" name="clear_signature" value="1" style="position:static;opacity:1;pointer-events:auto;width:15px;height:15px;">
                        <span>Restaurar firma caligráfica por defecto</span>
                    </label>
                </div>

                <div class="cmi-cs-field">
                    <label>Opción 1: Subir imagen de firma (.png transparente, .jpg, .webp, .dng)</label>
                    <input type="file" name="signature_file" accept=".png,.jpg,.jpeg,.webp,.gif,.dng" class="browser-default" style="font-size:12.5px;padding:6px 0;">
                </div>

                <div class="cmi-cs-field">
                    <label>Opción 2: Dibujar firma a mano alzada</label>
                    <canvas id="cmiSigCanvas" class="cmi-cs-sig-canvas" width="340" height="92"></canvas>
                    <input type="hidden" name="signature_drawn" id="cmiSigDrawnInput">
                    <div style="margin-top:6px;">
                        <button type="button" class="btn btn-small grey lighten-3 black-text" style="border-radius:7px;height:28px;line-height:28px;font-size:11.5px;" onclick="cmiClearSigCanvas()">Limpiar trazo</button>
                    </div>
                </div>
            </div>

            <div style="margin-top:14px;text-align:right;">
                <button type="submit" class="btn green darken-3 white-text" style="border-radius:9px;">
                    <i class="material-icons left">save</i>Guardar Configuración de Carnets
                </button>
            </div>
        </form>
    </div>

    {{-- GALERÍA DE CARNETS (FRENTE + REVERSO) --}}
    <div class="cmi-cs-grid" id="carnetCardsGrid">
        @foreach($cards as $card)
            @php
                $isLongName = mb_strlen($card['fullname'], 'UTF-8') > 21;
                $rolesSearch = mb_strtolower(implode(' ', $card['roles_list']), 'UTF-8');
                $posSearch = mb_strtolower(implode(' | ', $card['positions_list'] ?? []), 'UTF-8');
                $searchHaystack = mb_strtolower($card['fullname'] . ' ' . $card['doc_number'] . ' ' . $card['emp_code'] . ' ' . $card['email'] . ' ' . $card['primary_title'] . ' ' . $rolesSearch . ' ' . $posSearch, 'UTF-8');
            @endphp
            <div class="cmi-cs-user-card" data-search="{{ $searchHaystack }}" data-roles="{{ $rolesSearch }}" data-positions="{{ $posSearch }}" data-uid="{{ $card['id'] }}">
                <div class="cmi-cs-user-head">
                    <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;margin:0;">
                        <input type="checkbox" class="cmi-carnet-chk" value="{{ $card['id'] }}" style="position:static;opacity:1;pointer-events:auto;width:17px;height:17px;accent-color:#1b5e20;">
                        <div>
                            <strong style="color:#0f172a;font-size:13.5px;display:block;line-height:1.2;">{{ $card['fullname'] }}</strong>
                            <small style="color:#64748b;">{{ $card['doc_display'] }} · {{ $card['emp_code'] }} · {{ $card['primary_title'] }}</small>
                        </div>
                    </label>
                    <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:#dcfce7;color:#15803d;">Activo</span>
                </div>

                <div class="cmi-cs-stage">
                    {{-- ANVERSO --}}
                    <div class="cmi-holder-shell">
                        <div class="cmi-holder-slot"></div>
                        <div class="cmi-web-card">
                            <img src="{{ $card['assets']['front_header_svg'] }}" class="cmi-wc-front-bg" alt="">
                            <div class="cmi-wc-brand">
                                <div class="cmi-wc-logo">
                                    @if(!empty($card['assets']['logo_data_uri']))
                                        <img src="{{ $card['assets']['logo_data_uri'] }}" alt="Logo">
                                    @endif
                                </div>
                                <div>
                                    <div class="cmi-wc-cname">{{ $card['config']['company_name'] }}</div>
                                    <div class="cmi-wc-ctag">{{ $card['config']['tagline'] }}</div>
                                    <div class="cmi-wc-cnit">{{ $card['config']['nit'] }}</div>
                                </div>
                            </div>

                            <div class="cmi-wc-avatar">
                                <div class="cmi-wc-avatar-in">
                                    <img src="{{ $card['photo_data_uri'] }}" alt="{{ $card['fullname'] }}">
                                </div>
                            </div>

                            <div class="cmi-wc-identity">
                                <div class="cmi-wc-name {{ $isLongName ? 'is-long' : '' }}">{{ $card['fullname'] }}</div>
                                <div class="cmi-wc-title">{{ $card['primary_title'] }}</div>
                                @if(!empty($card['secondary_badge']))
                                    <span class="cmi-wc-role-pill">{{ $card['secondary_badge'] }}</span>
                                @endif
                            </div>

                            <div class="cmi-wc-front-body">
                                <div class="cmi-wc-info">
                                    <div class="cmi-wc-row">
                                        <span class="cmi-wc-lbl">Identificación / ID</span>
                                        <span class="cmi-wc-val">{{ $card['doc_display'] }} · {{ $card['emp_code'] }}</span>
                                    </div>
                                    <div class="cmi-wc-row">
                                        <span class="cmi-wc-lbl">Celular Corporativo</span>
                                        <span class="cmi-wc-val">{{ $card['phone'] }}</span>
                                    </div>
                                    <div class="cmi-wc-row" style="margin-bottom:0;">
                                        <span class="cmi-wc-lbl">Sede / Ciudad</span>
                                        <span class="cmi-wc-val">{{ $card['location'] }}</span>
                                    </div>
                                </div>
                                <div class="cmi-wc-qr">
                                    @if(!empty($card['qr_data_uri']))
                                        <img src="{{ $card['qr_data_uri'] }}" alt="QR">
                                    @endif
                                    <span>Verificar ID</span>
                                </div>
                            </div>

                            <div class="cmi-wc-email-full">
                                <span class="cmi-wc-lbl">Correo Corporativo</span>
                                <span class="cmi-wc-val">{{ $card['email'] }}</span>
                            </div>

                            <div class="cmi-wc-webstrip">{{ $card['website'] }}</div>
                            <div class="cmi-wc-bottombar"></div>
                        </div>
                    </div>

                    {{-- REVERSO --}}
                    <div class="cmi-holder-shell">
                        <div class="cmi-holder-slot"></div>
                        <div class="cmi-web-card">
                            <div class="cmi-wc-back-top">Credencial Oficial · {{ $card['config']['nit'] }}</div>

                            <div class="cmi-wc-legal">
                                <ul>
                                    <li>{{ $card['config']['legal_bullet_1'] }}</li>
                                    <li>{{ $card['config']['legal_bullet_2'] }}</li>
                                    <li>{{ $card['config']['legal_bullet_3'] }}</li>
                                </ul>
                            </div>

                            <div class="cmi-wc-meta">
                                Expedición: <strong>{{ $card['issued_date'] }}</strong> | Vigencia: <strong>{{ $card['expire_date'] }}</strong><br>
                                Código: <strong>{{ $card['emp_code'] }}</strong> | Estado: <strong style="color:#15803d;">ACTIVO</strong>
                            </div>

                            <div class="cmi-wc-sig">
                                @if(!empty($card['assets']['signature_data_uri']))
                                    <img src="{{ $card['assets']['signature_data_uri'] }}" alt="Firma">
                                @endif
                                <div class="cmi-wc-sig-rule"></div>
                                <div class="cmi-wc-sig-name">{{ $card['config']['signer_name'] }}</div>
                                <div class="cmi-wc-sig-role">{{ $card['config']['signer_title'] }}</div>
                            </div>

                            <div class="cmi-wc-barcode">
                                @if(!empty($card['barcode_data_uri']))
                                    <img src="{{ $card['barcode_data_uri'] }}" alt="Código de barras">
                                @endif
                                <span>{{ $card['emp_code'] }} · {{ $card['doc_number'] }}</span>
                            </div>

                            <img src="{{ $card['assets']['back_footer_svg'] }}" class="cmi-wc-back-bg" alt="">
                            <div class="cmi-wc-back-ft">
                                <div class="cmi-wc-back-ft-b">{{ $card['config']['company_name'] }}</div>
                                <div class="cmi-wc-back-ft-s">{{ $card['config']['website'] }} | {{ $card['config']['company_phone'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cmi-cs-user-foot">
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a href="{{ route('backoffice.user.carnet', $card['user']) }}" target="_blank" class="btn btn-small green darken-3 white-text" style="border-radius:8px;padding:0 11px;">
                            <i class="material-icons left" style="font-size:16px;margin-right:4px;">picture_as_pdf</i>Ver PDF
                        </a>
                        <a href="{{ route('backoffice.user.carnet', ['user' => $card['user'], 'download' => 1]) }}" class="btn btn-small blue darken-2 white-text" style="border-radius:8px;padding:0 11px;">
                            <i class="material-icons left" style="font-size:16px;margin-right:4px;">download</i>Descargar
                        </a>
                        <a href="{{ $card['verify_url'] }}" target="_blank" rel="noopener" class="btn btn-small teal darken-2 white-text" style="border-radius:8px;padding:0 11px;">
                            <i class="material-icons left" style="font-size:16px;margin-right:4px;">qr_code_scanner</i>Probar QR
                        </a>
                    </div>
                    <a href="{{ route('backoffice.user.edit', $card['user']) }}" class="btn-flat" style="color:#1d4ed8;font-weight:700;padding:0 8px;">Editar datos</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('foot')
<script>
(function () {
    var batchPdfBase = @json(route('backoffice.user.carnets'));

    window.cmiToggleCarnetCfg = function () {
        var el = document.getElementById('carnetConfigDrawer');
        if (el) el.classList.toggle('is-open');
    };

    function updateSelectedCount() {
        var chks = document.querySelectorAll('.cmi-carnet-chk:checked');
        var span = document.getElementById('selCountSpan');
        if (span) span.textContent = String(chks.length);
        document.querySelectorAll('.cmi-cs-user-card').forEach(function (card) {
            var c = card.querySelector('.cmi-carnet-chk');
            card.classList.toggle('is-selected', !!(c && c.checked));
        });
    }

    window.cmiSelectVisibleCarnets = function () {
        var visibleChks = [];
        document.querySelectorAll('.cmi-cs-user-card').forEach(function (card) {
            if (card.style.display !== 'none') {
                var c = card.querySelector('.cmi-carnet-chk');
                if (c) visibleChks.push(c);
            }
        });
        var allChecked = visibleChks.length > 0 && visibleChks.every(function (c) { return c.checked; });
        visibleChks.forEach(function (c) { c.checked = !allChecked; });
        updateSelectedCount();
    };

    window.cmiDownloadSelectedPdf = function () {
        var ids = Array.prototype.slice.call(document.querySelectorAll('.cmi-carnet-chk:checked')).map(function (c) { return c.value; });
        if (ids.length === 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'info', title: 'Selecciona al menos un carnet', text: 'Marca la casilla de uno o más usuarios (o usa "Descargar Todos (PDF)" arriba).', confirmButtonColor: '#1b5e20' });
            } else {
                alert('Selecciona al menos un usuario para descargar.');
            }
            return;
        }
        window.open(batchPdfBase + '?ids=' + encodeURIComponent(ids.join(',')), '_blank');
    };

    function filterCards() {
        var q = (document.getElementById('carnetSearchInput').value || '').trim().toLowerCase();
        var role = (document.getElementById('carnetRoleFilter').value || '').trim().toLowerCase();
        var pos = (document.getElementById('carnetPosFilter') ? document.getElementById('carnetPosFilter').value : '').trim().toLowerCase();
        document.querySelectorAll('.cmi-cs-user-card').forEach(function (card) {
            var hay = card.getAttribute('data-search') || '';
            var roles = card.getAttribute('data-roles') || '';
            var poss = card.getAttribute('data-positions') || '';
            var okQ = !q || hay.indexOf(q) !== -1;
            var okR = !role || roles.indexOf(role) !== -1;
            var okP = !pos || poss.indexOf(pos) !== -1;
            card.style.display = (okQ && okR && okP) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var searchEl = document.getElementById('carnetSearchInput');
        var roleEl = document.getElementById('carnetRoleFilter');
        var posEl = document.getElementById('carnetPosFilter');
        var frameEl = document.getElementById('toggleLanyardFrame');

        if (searchEl) searchEl.addEventListener('input', filterCards);
        if (roleEl) roleEl.addEventListener('change', filterCards);
        if (posEl) posEl.addEventListener('change', filterCards);
        if (frameEl) {
            frameEl.addEventListener('change', function () {
                document.querySelectorAll('.cmi-cs-stage').forEach(function (st) {
                    st.classList.toggle('is-plain', !frameEl.checked);
                });
            });
        }
        document.querySelectorAll('.cmi-carnet-chk').forEach(function (c) {
            c.addEventListener('change', updateSelectedCount);
        });

        // Pad de firma interactivo
        var canvas = document.getElementById('cmiSigCanvas');
        if (canvas && canvas.getContext) {
            var ctx = canvas.getContext('2d');
            ctx.strokeStyle = '#0f172a';
            ctx.lineWidth = 3.6;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            var drawing = false;
            var hasStrokes = false;

            function getPos(e) {
                var r = canvas.getBoundingClientRect();
                var pt = e.touches ? e.touches[0] : e;
                return {
                    x: (pt.clientX - r.left) * (canvas.width / r.width),
                    y: (pt.clientY - r.top) * (canvas.height / r.height)
                };
            }
            function start(e) {
                drawing = true;
                var p = getPos(e);
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                e.preventDefault();
            }
            function move(e) {
                if (!drawing) return;
                var p = getPos(e);
                ctx.lineTo(p.x, p.y);
                ctx.stroke();
                hasStrokes = true;
                e.preventDefault();
            }
            function end() {
                drawing = false;
                if (hasStrokes) {
                    var inp = document.getElementById('cmiSigDrawnInput');
                    if (inp) inp.value = canvas.toDataURL('image/png');
                }
            }
            canvas.addEventListener('mousedown', start);
            canvas.addEventListener('mousemove', move);
            window.addEventListener('mouseup', end);
            canvas.addEventListener('touchstart', start, { passive: false });
            canvas.addEventListener('touchmove', move, { passive: false });
            canvas.addEventListener('touchend', end);

            window.cmiClearSigCanvas = function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasStrokes = false;
                var inp = document.getElementById('cmiSigDrawnInput');
                if (inp) inp.value = '';
            };
        }
    });
})();
</script>
@endsection
