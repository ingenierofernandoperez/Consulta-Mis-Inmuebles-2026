@php
    $__hu = auth()->user();
    $__hIsRealSuper = $__hu ? \App\Services\AccessMatrixService::realUserIsSuperAdmin($__hu) : false;
    $__hIsPreview = $__hu ? \App\Services\AccessMatrixService::isPreviewActive($__hu) : false;

    $__allQuickSearchItems = [
        // 1. GERENCIA
        ['mod' => 'dashboard', 'title' => 'Dashboard y Analítica Gerencial', 'cat' => '1 · Gerencia', 'icon' => 'dashboard', 'url' => route('backoffice.administracion.show')],
        ['mod' => 'agencias', 'title' => 'Agencias (Nosotros / Inmobiliaria)', 'cat' => '1 · Gerencia', 'icon' => 'business', 'url' => route('backoffice.agency.index')],
        ['mod' => 'juridica_modelos', 'title' => 'Jurídica · Documentos (658 Modelos Dinámicos)', 'cat' => '1 · Gerencia', 'icon' => 'description', 'url' => route('backoffice.juridica.documentos.index')],
        ['mod' => 'juridica_contrataciones', 'title' => 'Jurídica · Central de Contrataciones', 'cat' => '1 · Gerencia', 'icon' => 'gavel', 'url' => route('backoffice.juridica.contrataciones.index')],
        ['mod' => 'juridica_contrataciones', 'title' => 'Contrataciones · Ventas y Promesas', 'cat' => '1 · Gerencia', 'icon' => 'home', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'venta'])],
        ['mod' => 'juridica_contrataciones', 'title' => 'Contrataciones · Arrendamientos', 'cat' => '1 · Gerencia', 'icon' => 'vpn_key', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'arriendo'])],
        ['mod' => 'juridica_contrataciones', 'title' => 'Contrataciones · Corretajes', 'cat' => '1 · Gerencia', 'icon' => 'business_center', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'corretaje'])],
        ['mod' => 'juridica_contrataciones', 'title' => 'Contrataciones · Avalúos Certificados R.A.A.', 'cat' => '1 · Gerencia', 'icon' => 'verified_user', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'avaluo'])],
        ['mod' => 'juridica_contrataciones', 'title' => 'Contrataciones · Servicios Profesionales', 'cat' => '1 · Gerencia', 'icon' => 'work', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'servicios_profesionales'])],
        ['mod' => 'juridica_constancias', 'title' => 'Jurídica · Constancias, Certificados y Paz y Salvos', 'cat' => '1 · Gerencia', 'icon' => 'verified_user', 'url' => route('backoffice.juridica.constancias.index')],
        ['mod' => 'juridica_firmas', 'title' => 'Firmas Electrónicas y Evidencia Forense', 'cat' => '1 · Gerencia', 'icon' => 'border_color', 'url' => route('backoffice.juridica.firmas.index')],
        ['mod' => 'agenda', 'title' => 'Agenda y Calendario de Visitas / Citas', 'cat' => '1 · Gerencia', 'icon' => 'event', 'url' => route('backoffice.agenda.index')],
        ['mod' => 'notificaciones_propias', 'title' => 'Mis Notificaciones Recibidas', 'cat' => '1 · Gerencia', 'icon' => 'inbox', 'url' => route('backoffice.notification.inbox')],

        // 2. ADMINISTRACIÓN
        ['mod' => 'inmuebles', 'title' => 'Inmuebles (Propiedades)', 'cat' => '2 · Administración', 'icon' => 'location_city', 'url' => route('backoffice.property.index')],
        ['mod' => 'inmuebles', 'act' => 'create', 'title' => 'Ingresar Nuevo Inmueble', 'cat' => '2 · Administración', 'icon' => 'add_circle', 'url' => route('backoffice.property.create')],
        ['mod' => 'novedades', 'title' => 'Novedades en Inmuebles (Evidencias y Envío Manual)', 'cat' => '2 · Administración', 'icon' => 'assignment_late', 'url' => route('backoffice.novedades.index')],
        ['mod' => 'novedades', 'act' => 'create', 'title' => 'Registrar Nueva Novedad de Inmueble', 'cat' => '2 · Administración', 'icon' => 'add_a_photo', 'url' => route('backoffice.novedades.create')],
        ['mod' => 'novedades', 'title' => 'Reportes de Novedades (Día, Semana, Mes y Año)', 'cat' => '2 · Administración', 'icon' => 'assessment', 'url' => route('backoffice.novedades.reports', ['group_by' => 'month'])],
        ['mod' => 'catalogos_inmuebles', 'title' => 'Categorías y Estados de Inmuebles', 'cat' => '2 · Administración', 'icon' => 'label', 'url' => route('backoffice.category.index')],
        ['mod' => 'catalogos_inmuebles', 'title' => 'Atributos Internos / Externos / Sector', 'cat' => '2 · Administración', 'icon' => 'playlist_add_check', 'url' => route('backoffice.internalattribute.index')],
        ['mod' => 'catalogos_inmuebles', 'title' => 'Entidades Cercanas y Conjuntos', 'cat' => '2 · Administración', 'icon' => 'place', 'url' => route('backoffice.entity.index')],
        ['mod' => 'inventarios_portales', 'title' => 'Inventarios de Inmuebles', 'cat' => '2 · Administración', 'icon' => 'assignment_turned_in', 'url' => route('backoffice.inventory.index')],
        ['mod' => 'servicios_enseres', 'title' => 'Catálogo de Servicios Profesionales', 'cat' => '2 · Administración', 'icon' => 'star', 'url' => route('backoffice.service.index')],
        ['mod' => 'servicios_enseres', 'title' => 'Tienda de Enseres / Productos', 'cat' => '2 · Administración', 'icon' => 'shopping_basket', 'url' => route('backoffice.product.index')],
        ['mod' => 'cursos_academia', 'title' => 'Cursos y Capacitaciones (Academia CMI)', 'cat' => '2 · Administración', 'icon' => 'school', 'url' => route('backoffice.cursos.index')],
        ['mod' => 'inmuebles', 'title' => 'Revistas y Catálogos 3D (Arriendos / Ventas / Servicios)', 'cat' => '2 · Administración', 'icon' => 'import_contacts', 'url' => route('frontoffice.catalogo.arriendos')],
        ['mod' => 'crm_pqrsf', 'title' => 'Atención al Cliente (PQRSF)', 'cat' => '2 · Administración', 'icon' => 'headset_mic', 'url' => route('backoffice.pqrsf.index')],
        ['mod' => 'crm_pqrsf', 'title' => 'Gestionar Notificaciones Internas', 'cat' => '2 · Administración', 'icon' => 'notifications_active', 'url' => route('backoffice.notification.index')],
        ['mod' => 'crm_pqrsf', 'title' => 'Encuestas Inmobiliarias y Suscripciones', 'cat' => '2 · Administración', 'icon' => 'assignment', 'url' => route('backoffice.survey.index')],
        ['mod' => 'marketing_web', 'title' => 'Reseñas y Testimonios (Google Reviews)', 'cat' => '2 · Administración', 'icon' => 'star_rate', 'url' => route('backoffice.review.index')],
        ['mod' => 'marketing_web', 'title' => 'Ventana Emergente (Popup) y Banners', 'cat' => '2 · Administración', 'icon' => 'announcement', 'url' => route('backoffice.popup_banner.index')],
        ['mod' => 'marketing_web', 'title' => 'Noticias, Blog SEO, Glosario y FAQ', 'cat' => '2 · Administración', 'icon' => 'dvr', 'url' => route('backoffice.post.index')],

        // 3. CONTABILIDAD
        ['mod' => 'contabilidad_puc', 'title' => 'Panel Contable (PUC NIIF Colombia)', 'cat' => '3 · Contabilidad', 'icon' => 'account_balance_wallet', 'url' => route('backoffice.contabilidad.index')],
        ['mod' => 'contabilidad_puc', 'title' => 'Plan Único de Cuentas (PUC)', 'cat' => '3 · Contabilidad', 'icon' => 'account_tree', 'url' => route('backoffice.contabilidad.puc')],
        ['mod' => 'contabilidad_puc', 'title' => 'Libro Diario y Asientos (Partida Doble)', 'cat' => '3 · Contabilidad', 'icon' => 'menu_book', 'url' => route('backoffice.contabilidad.entries')],
        ['mod' => 'contabilidad_puc', 'title' => 'Facturas, CxC y Gastos CxP (IVA / Rete)', 'cat' => '3 · Contabilidad', 'icon' => 'receipt_long', 'url' => route('backoffice.contabilidad.vouchers')],
        ['mod' => 'contabilidad_puc', 'title' => 'Estados Financieros (P&G, Balance General)', 'cat' => '3 · Contabilidad', 'icon' => 'assessment', 'url' => route('backoffice.contabilidad.reports')],
        ['mod' => 'recaudos_pagos', 'title' => 'Recaudos y Pagos en Línea', 'cat' => '3 · Contabilidad', 'icon' => 'payment', 'url' => route('backoffice.payment.index')],
        ['mod' => 'recibos_caja', 'title' => 'Recibos de Caja (PDF)', 'cat' => '3 · Contabilidad', 'icon' => 'receipt', 'url' => route('backoffice.cashreceipt.index')],
        ['mod' => 'bancos_comisiones', 'title' => 'Pasarelas de Pago y Bancos Colombia', 'cat' => '3 · Contabilidad', 'icon' => 'account_balance', 'url' => route('backoffice.bank.index')],
        ['mod' => 'bancos_comisiones', 'title' => 'Comisiones Inmobiliarias', 'cat' => '3 · Contabilidad', 'icon' => 'trending_up', 'url' => route('backoffice.commission.index')],

        // 4. NÓMINA
        ['mod' => 'rrhh_nomina', 'title' => 'Panel Nómina y RRHH (Cartilla 2026 · Ley 2466)', 'cat' => '4 · Nómina', 'icon' => 'badge', 'url' => route('backoffice.rrhh.index')],
        ['mod' => 'rrhh_nomina', 'title' => 'Contratos de Trabajo (8 Clases Ley 2466)', 'cat' => '4 · Nómina', 'icon' => 'assignment', 'url' => route('backoffice.rrhh.contracts')],
        ['mod' => 'rrhh_nomina', 'title' => 'Liquidación de Nómina y Costos Laborales 2026', 'cat' => '4 · Nómina', 'icon' => 'payments', 'url' => route('backoffice.rrhh.payrolls')],
        ['mod' => 'rrhh_nomina', 'title' => 'Licencias Remuneradas (Ley 2466/2025)', 'cat' => '4 · Nómina', 'icon' => 'event_available', 'url' => route('backoffice.rrhh.leaves')],
        ['mod' => 'rrhh_nomina', 'title' => 'Procesos Disciplinarios Obligatorios (Art. 115)', 'cat' => '4 · Nómina', 'icon' => 'gavel', 'url' => route('backoffice.rrhh.disciplinary')],
        ['mod' => 'rrhh_nomina', 'title' => 'Reglamento Interno de Trabajo (RIT)', 'cat' => '4 · Nómina', 'icon' => 'menu_book', 'url' => route('backoffice.rrhh.regulations')],
        ['mod' => 'rrhh_nomina', 'title' => 'Simulador Costos Laborales, Recargos y SENA', 'cat' => '4 · Nómina', 'icon' => 'calculate', 'url' => route('backoffice.rrhh.simulator')],
        ['mod' => 'personal_usuarios', 'title' => 'Usuarios y Agentes', 'cat' => '4 · Nómina', 'icon' => 'face', 'url' => route('backoffice.user.index')],
        ['mod' => 'personal_usuarios', 'title' => 'Carnets Corporativos (QR y Código de Barras)', 'cat' => '4 · Nómina', 'icon' => 'badge', 'url' => route('backoffice.user.carnets_studio')],
        ['mod' => 'personal_usuarios', 'title' => 'Cargos y Especialidades Profesionales', 'cat' => '4 · Nómina', 'icon' => 'work', 'url' => Route::has('backoffice.position.index') ? route('backoffice.position.index') : url('/administracion/position')],

        // 5. SISTEMAS
        ['mod' => 'sistemas_infra', 'title' => 'Sistemas · Salud e Infraestructura TI', 'cat' => '5 · Sistemas', 'icon' => 'memory', 'url' => route('backoffice.sistemas.index')],
        ['mod' => 'sistemas_infra', 'title' => 'Activos TI, Licencias, Dominios y SSL (CMDB)', 'cat' => '5 · Sistemas', 'icon' => 'devices', 'url' => route('backoffice.sistemas.assets')],
        ['mod' => 'sistemas_infra', 'title' => 'Mesa de Ayuda TI (Tickets y SLA)', 'cat' => '5 · Sistemas', 'icon' => 'support_agent', 'url' => route('backoffice.sistemas.tickets')],
        ['mod' => 'sistemas_infra', 'title' => 'Bitácora de Auditoría y Logs (laravel.log)', 'cat' => '5 · Sistemas', 'icon' => 'security', 'url' => route('backoffice.sistemas.audit')],
        ['mod' => 'sistemas_parametros', 'title' => 'Parámetros Globales Colombia 2020–2026 (SMMLV, UVT, UVB, IPC)', 'cat' => '5 · Sistemas', 'icon' => 'tune', 'url' => route('backoffice.sistemas.settings')],
        ['mod' => 'sistemas_parametros', 'title' => 'Centro de Variables Dinámicas ({{clave}}) · Todos los Módulos', 'cat' => '5 · Sistemas', 'icon' => 'code', 'url' => route('backoffice.sistemas.variables')],
        ['mod' => 'sistemas_parametros', 'title' => 'Compilador Universal Multi-Módulo (PDF y Word)', 'cat' => '5 · Sistemas', 'icon' => 'auto_fix_high', 'url' => route('backoffice.sistemas.variables', ['tab' => 'compiler'])],
        ['mod' => 'seguridad_roles', 'title' => 'Matriz RBAC, Roles, Cargos y Probar Acceso por Rol', 'cat' => '5 · Sistemas', 'icon' => 'admin_panel_settings', 'url' => route('backoffice.sistemas.access_matrix')],
        ['mod' => 'seguridad_roles', 'title' => 'Roles y Permisos del Sistema', 'cat' => '5 · Sistemas', 'icon' => 'verified_user', 'url' => route('backoffice.role.index')],
        ['mod' => 'maestros_geografia', 'title' => 'Maestros de Geografía (Países, Deptos, Ciudades, Barrios)', 'cat' => '5 · Sistemas', 'icon' => 'map', 'url' => route('backoffice.neighborhood.index')],
        ['mod' => 'sistemas_parametros', 'title' => 'Regenerar Códigos de Barras (Code 128)', 'cat' => '5 · Sistemas', 'icon' => 'qr_code_scanner', 'url' => route('backoffice.barcodes.regenerate')],
        ['mod' => 'sistemas_infra', 'title' => 'Depurar y Limpiar Caché', 'cat' => '5 · Sistemas', 'icon' => 'cached', 'url' => url('/depurar')],
    ];

    $__quickSearchItems = [];
    foreach ($__allQuickSearchItems as $__qIt) {
        if (!$__hu) continue;
        $__qAct = $__qIt['act'] ?? 'view';
        if (\App\Services\AccessMatrixService::canPerformAction($__hu, $__qIt['mod'], $__qAct)) {
            $__quickSearchItems[] = [
                'title' => $__qIt['title'],
                'cat' => $__qIt['cat'],
                'icon' => $__qIt['icon'],
                'url' => $__qIt['url'],
            ];
        }
    }
@endphp
<header class="page-topbar" id="header">
    <div class="navbar navbar-fixed">
        <nav class="navbar-main navbar-color nav-collapsible sideNav-lock navbar-dark">
            <div class="nav-wrapper">
                <div class="cmi-top-mobile-left">
                    <button type="button" id="cmiMobileMenuBtn" class="cmi-mobile-menu-btn" aria-label="Abrir menú de navegación" aria-expanded="false" title="Abrir menú">
                        <i class="material-icons">menu</i>
                    </button>
                    <a href="{{ route('backoffice.administracion.show') }}" class="cmi-mobile-brand" title="Consulta Mis Inmuebles · Panel">
                        <img src="{{ asset('assets/logo.png') }}" alt="CMI">
                    </a>
                </div>

                <div class="cmi-top-search-wrap">
                    <div class="cmi-top-search-box">
                        <i class="material-icons">search</i>
                        <input type="text" id="cmiQuickSearchInput" autocomplete="off" placeholder="Buscar módulo habilitado para tu rol...">
                        <span class="cmi-top-kbd">Ctrl+K</span>
                    </div>
                    <div class="cmi-top-search-results" id="cmiQuickSearchResults"></div>
                </div>

                <div class="cmi-top-quick-actions hide-on-med-and-down">
                    @if($__hu && \App\Services\AccessMatrixService::canAccessModule($__hu, 'agenda'))
                    <a href="{{ route('backoffice.agenda.index') }}" class="cmi-top-pill-btn" title="Calendario de Visitas y Citas">
                        <i class="material-icons">event</i><span>Agenda</span>
                    </a>
                    @endif
                    @if($__hu && \App\Services\AccessMatrixService::canPerformAction($__hu, 'inmuebles', 'create'))
                    <a href="{{ route('backoffice.property.create') }}" class="cmi-top-pill-btn is-accent" title="Registrar nuevo inmueble">
                        <i class="material-icons">add_circle</i><span>Inmueble</span>
                    </a>
                    @endif
                    @if($__hu && \App\Services\AccessMatrixService::canPerformAction($__hu, 'juridica_contrataciones', 'create'))
                    <a href="{{ route('backoffice.juridica.contrataciones.create') }}" class="cmi-top-pill-btn" title="Nueva contratación jurídica">
                        <i class="material-icons">gavel</i><span>Contrato</span>
                    </a>
                    @endif
                    @if($__hIsRealSuper)
                        @if($__hIsPreview)
                            <a href="{{ route('backoffice.sistemas.access_matrix.preview_stop') }}" class="cmi-top-pill-btn" style="background:#d97706 !important;color:#fff !important;border-color:#fde68a !important;" title="Salir del Modo Prueba y volver a tu rol real">
                                <i class="material-icons">logout</i><span>Salir Prueba</span>
                            </a>
                        @else
                            <a href="{{ route('backoffice.sistemas.access_matrix') }}" class="cmi-top-pill-btn" title="Matriz de Roles y Simulador de Acceso por Rol">
                                <i class="material-icons">admin_panel_settings</i><span>Probar Rol</span>
                            </a>
                        @endif
                    @endif
                    <a href="{{ url('/') }}" target="_blank" class="cmi-top-pill-btn" title="Abrir sitio web público">
                        <i class="material-icons">open_in_new</i><span>Sitio Web</span>
                    </a>
                </div>

                @include('theme.backoffice.layouts.includes.navbar-list-right')
                @include('theme.backoffice.layouts.includes.notifications-dropdown')
                @include('theme.backoffice.layouts.includes.profile-dropdown')
            </div>
        </nav>
    </div>
</header>

<script>
(function () {
    var items = @json($__quickSearchItems);
    var input = document.getElementById('cmiQuickSearchInput');
    var box = document.getElementById('cmiQuickSearchResults');
    if (!input || !box) return;

    var activeIdx = -1;
    var filtered = [];

    function norm(str) {
        return (str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }

    function render(query) {
        var q = norm(query);
        filtered = q === ''
            ? items.slice(0, 8)
            : items.filter(function (it) {
                return norm(it.title + ' ' + it.cat).indexOf(q) !== -1;
            }).slice(0, 12);

        activeIdx = filtered.length > 0 ? 0 : -1;
        if (filtered.length === 0) {
            box.innerHTML = '<div style="padding:12px;text-align:center;color:#64748b;font-size:12.5px;">No se encontraron módulos para "' + query.replace(/</g, '&lt;') + '"</div>';
        } else {
            box.innerHTML = filtered.map(function (it, idx) {
                return '<a href="' + it.url + '" class="cmi-top-res-item' + (idx === 0 ? ' is-focused' : '') + '" data-idx="' + idx + '">'
                    + '<i class="material-icons">' + it.icon + '</i>'
                    + '<span style="font-size:13px;font-weight:600;">' + it.title + '</span>'
                    + '<span class="cmi-top-res-cat">' + it.cat + '</span>'
                    + '</a>';
            }).join('');
        }
        box.classList.add('open');
    }

    input.addEventListener('focus', function () { render(this.value); });
    input.addEventListener('input', function () { render(this.value); });

    input.addEventListener('keydown', function (e) {
        if (!box.classList.contains('open')) return;
        var links = box.querySelectorAll('.cmi-top-res-item');
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIdx = Math.min(activeIdx + 1, links.length - 1);
            links.forEach(function (el, i) { el.classList.toggle('is-focused', i === activeIdx); });
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIdx = Math.max(activeIdx - 1, 0);
            links.forEach(function (el, i) { el.classList.toggle('is-focused', i === activeIdx); });
        } else if (e.key === 'Enter' && activeIdx >= 0 && links[activeIdx]) {
            e.preventDefault();
            window.location.href = links[activeIdx].getAttribute('href');
        } else if (e.key === 'Escape') {
            box.classList.remove('open');
            input.blur();
        }
    });

    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !box.contains(e.target)) {
            box.classList.remove('open');
        }
    });

    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            input.focus();
            input.select();
        }
    });
})();
</script>
