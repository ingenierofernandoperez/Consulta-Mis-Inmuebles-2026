<aside id="right-sidebar-nav">
    <div id="slide-out-right" class="slide-out-right-sidenav sidenav rightside-navigation">
        <div class="cmi-rs-head">
            <div>
                <div style="font-size:14.5px;font-weight:800;display:flex;align-items:center;gap:7px;line-height:1.2;">
                    <i class="material-icons" style="color:#86efac;font-size:20px;float:none;margin:0;height:auto;line-height:1;">widgets</i>
                    <span>Centro Rápido CMI</span>
                </div>
                <div style="font-size:11.5px;color:#bbf7d0;margin-top:3px;line-height:1.25;">Accesos directos y mantenimiento</div>
            </div>
            <a href="javascript:void(0);" class="sidenav-close cmi-rs-close" aria-label="Cerrar panel rápido">
                <i class="material-icons">close</i>
            </a>
        </div>

        <div class="cmi-rs-body">
            <div class="cmi-rs-sec-lbl">Creación Rápida</div>
            <div class="cmi-rs-grid">
                <a href="{{ route('backoffice.property.create') }}" class="cmi-rs-tile">
                    <span class="cmi-rs-tile-ico" style="background:#dcfce7;color:#15803d;">
                        <i class="material-icons" style="color:#15803d !important;">add_circle</i>
                    </span>
                    <span class="cmi-rs-tile-txt">Nuevo Inmueble</span>
                </a>
                <a href="{{ route('backoffice.juridica.contrataciones.create') }}" class="cmi-rs-tile">
                    <span class="cmi-rs-tile-ico" style="background:#fef3c7;color:#b45309;">
                        <i class="material-icons" style="color:#b45309 !important;">gavel</i>
                    </span>
                    <span class="cmi-rs-tile-txt">Nueva Contratación</span>
                </a>
                <a href="{{ route('backoffice.juridica.documentos.index') }}" class="cmi-rs-tile">
                    <span class="cmi-rs-tile-ico" style="background:#dbeafe;color:#1d4ed8;">
                        <i class="material-icons" style="color:#1d4ed8 !important;">description</i>
                    </span>
                    <span class="cmi-rs-tile-txt">Modelos Jurídicos</span>
                </a>
                <a href="{{ route('backoffice.juridica.firmas.create') }}" class="cmi-rs-tile">
                    <span class="cmi-rs-tile-ico" style="background:#ccfbf1;color:#0f766e;">
                        <i class="material-icons" style="color:#0f766e !important;">border_color</i>
                    </span>
                    <span class="cmi-rs-tile-txt">Solicitar Firma</span>
                </a>
                <a href="{{ route('backoffice.inventory.create') }}" class="cmi-rs-tile">
                    <span class="cmi-rs-tile-ico" style="background:#ecfccb;color:#3f6212;">
                        <i class="material-icons" style="color:#3f6212 !important;">assignment_turned_in</i>
                    </span>
                    <span class="cmi-rs-tile-txt">Nuevo Inventario</span>
                </a>
                <a href="{{ route('backoffice.notification.create') }}" class="cmi-rs-tile">
                    <span class="cmi-rs-tile-ico" style="background:#ede9fe;color:#6d28d9;">
                        <i class="material-icons" style="color:#6d28d9 !important;">add_alert</i>
                    </span>
                    <span class="cmi-rs-tile-txt">Notificación</span>
                </a>
            </div>

            <div class="cmi-rs-sec-lbl">Revistas y Catálogos 3D</div>
            <div class="cmi-rs-list">
                <a href="{{ route('frontoffice.catalogo.arriendos') }}" target="_blank" class="cmi-rs-link">
                    <i class="material-icons" style="color:#15803d !important;">import_contacts</i>
                    <span>Revista 3D · Arriendos</span>
                </a>
                <a href="{{ route('frontoffice.catalogo.ventas') }}" target="_blank" class="cmi-rs-link">
                    <i class="material-icons" style="color:#1d4ed8 !important;">import_contacts</i>
                    <span>Revista 3D · Ventas</span>
                </a>
                <a href="{{ route('frontoffice.catalogo.servicios') }}" target="_blank" class="cmi-rs-link">
                    <i class="material-icons" style="color:#d97706 !important;">star</i>
                    <span>Catálogo 3D · Servicios</span>
                </a>
                @if(\Illuminate\Support\Facades\Route::has('frontoffice.catalogo.entidades'))
                    <a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" target="_blank" class="cmi-rs-link">
                        <i class="material-icons" style="color:#0369a1 !important;">account_balance</i>
                        <span>Catálogo 3D · Entidades</span>
                    </a>
                @endif
                <a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank" class="cmi-rs-link">
                    <i class="material-icons" style="color:#6d28d9 !important;">menu_book</i>
                    <span>Manual 3D · Ingresar Inmueble</span>
                </a>
            </div>

            <div class="cmi-rs-sec-lbl">Accesos por Área</div>
            <div class="cmi-rs-list">
                <a href="{{ route('backoffice.contabilidad.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#15803d !important;">account_balance_wallet</i>
                    <span>Contabilidad (PUC NIIF)</span>
                </a>
                <a href="{{ route('backoffice.rrhh.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#1d4ed8 !important;">badge</i>
                    <span>Recursos Humanos 2026</span>
                </a>
                @if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
                    <a href="{{ route('backoffice.sistemas.index') }}" class="cmi-rs-link">
                        <i class="material-icons" style="color:#7c3aed !important;">memory</i>
                        <span>Sistemas y Auditoría TI</span>
                    </a>
                @endif
                <a href="{{ route('backoffice.property.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#15803d !important;">location_city</i>
                    <span>Portafolio de Inmuebles</span>
                </a>
                <a href="{{ route('backoffice.entity.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#0f766e !important;">place</i>
                    <span>Entidades Inmobiliarias</span>
                </a>
                <a href="{{ route('backoffice.speciality.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#15803d !important;">school</i>
                    <span>Especialidades</span>
                </a>
                <a href="{{ route('backoffice.bank.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#1d4ed8 !important;">account_balance</i>
                    <span>Bancos Colombia</span>
                </a>
                <a href="{{ route('backoffice.paymentgateway.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#0369a1 !important;">credit_card</i>
                    <span>Pasarelas de Pago</span>
                </a>
                <a href="{{ route('backoffice.popup_banner.index') }}" class="cmi-rs-link">
                    <i class="material-icons" style="color:#7c3aed !important;">announcement</i>
                    <span>Banner Emergente</span>
                </a>
            </div>

            <div class="cmi-rs-sec-lbl">Sistema y Soporte</div>
            <div class="cmi-rs-cta-stack">
                @if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
                    <a href="{{ route('backoffice.barcodes.regenerate') }}" class="cmi-rs-cta is-amber" title="Regenerar todos los códigos de barras Code 128 de usuarios, inmuebles, enseres, servicios, inventarios y agencias">
                        <i class="material-icons">qr_code_scanner</i>
                        <span>Regenerar Códigos de Barras</span>
                    </a>
                @endif
                <a href="{{ url('/depurar') }}" class="cmi-rs-cta is-amber">
                    <i class="material-icons">cached</i>
                    <span>Limpiar y Depurar Caché</span>
                </a>
                <a href="https://wa.me/573203052255?text=Hola%2C%20necesito%20soporte%20en%20el%20panel%20administrativo%20de%20Consulta%20Mis%20Inmuebles." target="_blank" rel="noopener" class="cmi-rs-cta is-green">
                    <i class="material-icons">headset_mic</i>
                    <span>Soporte WhatsApp (+57 320 305 2255)</span>
                </a>
            </div>
        </div>
    </div>
</aside>
