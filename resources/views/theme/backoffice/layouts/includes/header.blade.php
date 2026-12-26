@php
    $__quickSearchItems = [
        // 1. Inicio
        ['title' => 'Dashboard y Analítica', 'cat' => '1 · Inicio', 'icon' => 'dashboard', 'url' => route('backoffice.administracion.show')],
        ['title' => 'Agenda y Calendario de Visitas / Citas', 'cat' => '1 · Inicio', 'icon' => 'event', 'url' => route('backoffice.agenda.index')],
        ['title' => 'Mis Notificaciones Recibidas', 'cat' => '1 · Inicio', 'icon' => 'inbox', 'url' => route('backoffice.notification.inbox')],
        // 2. Portafolio Inmobiliario
        ['title' => 'Inmuebles (Propiedades)', 'cat' => '2 · Portafolio', 'icon' => 'location_city', 'url' => route('backoffice.property.index')],
        ['title' => 'Ingresar Nuevo Inmueble', 'cat' => '2 · Portafolio', 'icon' => 'add_circle', 'url' => route('backoffice.property.create')],
        ['title' => 'Categorías de Inmuebles', 'cat' => '2 · Portafolio', 'icon' => 'label', 'url' => route('backoffice.category.index')],
        ['title' => 'Estados de Gestión (Venta / Arriendo / Dual)', 'cat' => '2 · Portafolio', 'icon' => 'flag', 'url' => route('backoffice.status.index')],
        ['title' => 'Atributos Internos / Externos / Sector', 'cat' => '2 · Portafolio', 'icon' => 'playlist_add_check', 'url' => route('backoffice.internalattribute.index')],
        ['title' => 'Entidades Cercanas y Conjuntos', 'cat' => '2 · Portafolio', 'icon' => 'place', 'url' => route('backoffice.entity.index')],
        ['title' => 'Inventarios de Inmuebles', 'cat' => '2 · Portafolio', 'icon' => 'assignment_turned_in', 'url' => route('backoffice.inventory.index')],
        ['title' => 'Revista 3D · Arriendos (Flipbook)', 'cat' => '2 · Portafolio', 'icon' => 'import_contacts', 'url' => route('frontoffice.catalogo.arriendos')],
        ['title' => 'Revista 3D · Ventas (Flipbook)', 'cat' => '2 · Portafolio', 'icon' => 'import_contacts', 'url' => route('frontoffice.catalogo.ventas')],
        ['title' => 'Manual Operativo 3D · Inmuebles', 'cat' => '2 · Portafolio', 'icon' => 'import_contacts', 'url' => route('frontoffice.manual.ingresar-inmueble')],
        // 3. Jurídica y Contrataciones
        ['title' => 'Jurídica · Documentos (658 Modelos Dinámicos)', 'cat' => '3 · Jurídica', 'icon' => 'description', 'url' => route('backoffice.juridica.documentos.index')],
        ['title' => 'Jurídica · Central de Contrataciones', 'cat' => '3 · Jurídica', 'icon' => 'gavel', 'url' => route('backoffice.juridica.contrataciones.index')],
        ['title' => 'Contrataciones · Ventas y Promesas', 'cat' => '3 · Jurídica', 'icon' => 'home', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'venta'])],
        ['title' => 'Contrataciones · Arrendamientos', 'cat' => '3 · Jurídica', 'icon' => 'vpn_key', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'arriendo'])],
        ['title' => 'Contrataciones · Corretajes', 'cat' => '3 · Jurídica', 'icon' => 'business_center', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'corretaje'])],
        ['title' => 'Contrataciones · Avalúos Certificados R.A.A.', 'cat' => '3 · Jurídica', 'icon' => 'verified_user', 'url' => route('backoffice.juridica.contrataciones.index', ['type' => 'avaluo'])],
        ['title' => 'Nueva Contratación Jurídica', 'cat' => '3 · Jurídica', 'icon' => 'note_add', 'url' => route('backoffice.juridica.contrataciones.create')],
        ['title' => 'Firmas Electrónicas y Evidencia Forense', 'cat' => '3 · Jurídica', 'icon' => 'border_color', 'url' => route('backoffice.juridica.firmas.index')],
        ['title' => 'Nuevo Sobre de Firma Electrónica', 'cat' => '3 · Jurídica', 'icon' => 'send', 'url' => route('backoffice.juridica.firmas.create')],
        // 4. Servicios y Tienda
        ['title' => 'Catálogo de Servicios Profesionales', 'cat' => '4 · Servicios', 'icon' => 'star', 'url' => route('backoffice.service.index')],
        ['title' => 'Catálogo 3D · Servicios (Flipbook)', 'cat' => '4 · Servicios', 'icon' => 'import_contacts', 'url' => route('frontoffice.catalogo.servicios')],
        ['title' => 'Tienda de Enseres / Productos', 'cat' => '4 · Servicios', 'icon' => 'shopping_basket', 'url' => route('backoffice.product.index')],
        // 5. Tesorería y Financiero
        ['title' => 'Recaudos y Pagos en Línea', 'cat' => '5 · Financiero', 'icon' => 'payment', 'url' => route('backoffice.payment.index')],
        ['title' => 'Recibos de Caja (PDF)', 'cat' => '5 · Financiero', 'icon' => 'receipt', 'url' => route('backoffice.cashreceipt.index')],
        ['title' => 'Pasarelas de Pago Colombia', 'cat' => '5 · Financiero', 'icon' => 'credit_card', 'url' => route('backoffice.paymentgateway.index')],
        ['title' => 'Bancos y Billeteras Colombia', 'cat' => '5 · Financiero', 'icon' => 'account_balance', 'url' => route('backoffice.bank.index')],
        ['title' => 'Comisiones Inmobiliarias', 'cat' => '5 · Financiero', 'icon' => 'trending_up', 'url' => route('backoffice.commission.index')],
        // 6. CRM y Comunicación
        ['title' => 'Atención al Cliente (PQRSF)', 'cat' => '6 · CRM', 'icon' => 'headset_mic', 'url' => route('backoffice.pqrsf.index')],
        ['title' => 'Gestionar Notificaciones Internas', 'cat' => '6 · CRM', 'icon' => 'notifications_active', 'url' => route('backoffice.notification.index')],
        ['title' => 'Encuestas Inmobiliarias', 'cat' => '6 · CRM', 'icon' => 'assignment', 'url' => route('backoffice.survey.index')],
        ['title' => 'Suscripciones / Boletín', 'cat' => '6 · CRM', 'icon' => 'mail_outline', 'url' => route('backoffice.subscription.index')],
        // 7. Portal Web y Marketing
        ['title' => 'Reseñas y Testimonios (Google Reviews)', 'cat' => '7 · Portal Web', 'icon' => 'star_rate', 'url' => route('backoffice.review.index')],
        ['title' => 'Ventana Emergente Inicio (Popup)', 'cat' => '7 · Portal Web', 'icon' => 'announcement', 'url' => route('backoffice.popup_banner.index')],
        ['title' => 'Banners del Sitio', 'cat' => '7 · Portal Web', 'icon' => 'panorama', 'url' => route('backoffice.banner.index')],
        ['title' => 'Noticias y Blog SEO', 'cat' => '7 · Portal Web', 'icon' => 'dvr', 'url' => route('backoffice.post.index')],
        ['title' => 'Glosario Inmobiliario', 'cat' => '7 · Portal Web', 'icon' => 'import_contacts', 'url' => route('backoffice.glossary.index')],
        ['title' => 'Preguntas Frecuentes (FAQ)', 'cat' => '7 · Portal Web', 'icon' => 'help_outline', 'url' => route('backoffice.faq.index')],
        // 8. Organización y Sistema
        ['title' => 'Agencias (Nosotros)', 'cat' => '8 · Organización', 'icon' => 'business', 'url' => route('backoffice.agency.index')],
        ['title' => 'Usuarios y Agentes', 'cat' => '8 · Organización', 'icon' => 'face', 'url' => route('backoffice.user.index')],
        ['title' => 'Carnets Corporativos (QR y Barras)', 'cat' => '8 · Organización', 'icon' => 'badge', 'url' => route('backoffice.user.carnets_studio')],
        ['title' => 'Roles y Permisos', 'cat' => '8 · Organización', 'icon' => 'security', 'url' => route('backoffice.role.index')],
        ['title' => 'Cargos', 'cat' => '8 · Organización', 'icon' => 'work', 'url' => Route::has('backoffice.position.index') ? route('backoffice.position.index') : url('/administracion/position')],
        ['title' => 'Especialidades Profesionales', 'cat' => '8 · Organización', 'icon' => 'school', 'url' => route('backoffice.speciality.index')],
        ['title' => 'Barrios, Ciudades y Departamentos', 'cat' => '8 · Organización', 'icon' => 'map', 'url' => route('backoffice.neighborhood.index')],
        ['title' => 'Depurar y Limpiar Caché', 'cat' => '8 · Sistema', 'icon' => 'cached', 'url' => url('/depurar')],
    ];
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
                        <input type="text" id="cmiQuickSearchInput" autocomplete="off" placeholder="Ir rápido a un módulo (Ej: Inmuebles, Jurídica, Inventarios)...">
                        <span class="cmi-top-kbd">Ctrl+K</span>
                    </div>
                    <div class="cmi-top-search-results" id="cmiQuickSearchResults"></div>
                </div>

                <div class="cmi-top-quick-actions hide-on-med-and-down">
                    <a href="{{ route('backoffice.agenda.index') }}" class="cmi-top-pill-btn" title="Calendario de Visitas y Citas">
                        <i class="material-icons">event</i><span>Agenda</span>
                    </a>
                    <a href="{{ route('backoffice.property.create') }}" class="cmi-top-pill-btn is-accent" title="Registrar nuevo inmueble">
                        <i class="material-icons">add_circle</i><span>Inmueble</span>
                    </a>
                    <a href="{{ route('backoffice.juridica.contrataciones.create') }}" class="cmi-top-pill-btn" title="Nueva contratación jurídica">
                        <i class="material-icons">gavel</i><span>Contrato</span>
                    </a>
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

    function render(query) {
        var q = (query || '').toLowerCase().trim();
        filtered = q === ''
            ? items.slice(0, 8)
            : items.filter(function (it) {
                return (it.title + ' ' + it.cat).toLowerCase().indexOf(q) !== -1;
            }).slice(0, 10);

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
