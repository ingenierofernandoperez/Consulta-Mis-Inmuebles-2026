@php
    $__quickSearchItems = [
        ['title' => 'Panel Principal / Dashboard', 'cat' => 'Inicio', 'icon' => 'dashboard', 'url' => route('backoffice.administracion.show')],
        ['title' => 'Inmuebles · Listado General', 'cat' => 'Inmobiliaria', 'icon' => 'location_city', 'url' => route('backoffice.property.index')],
        ['title' => 'Ingresar Nuevo Inmueble', 'cat' => 'Inmobiliaria', 'icon' => 'add_home', 'url' => route('backoffice.property.create')],
        ['title' => 'Jurídica · Documentos (Modelos Dinámicos)', 'cat' => 'Jurídica', 'icon' => 'description', 'url' => route('backoffice.juridica.documentos.index')],
        ['title' => 'Jurídica · Contrataciones (Venta, Arriendo, Corretaje, Avalúos)', 'cat' => 'Jurídica', 'icon' => 'gavel', 'url' => route('backoffice.juridica.contrataciones.index')],
        ['title' => 'Nueva Contratación Jurídica', 'cat' => 'Jurídica', 'icon' => 'post_add', 'url' => route('backoffice.juridica.contrataciones.create')],
        ['title' => 'Especialidades Profesionales', 'cat' => 'Personas', 'icon' => 'school', 'url' => route('backoffice.speciality.index')],
        ['title' => 'Usuarios y Agentes', 'cat' => 'Personas', 'icon' => 'face', 'url' => route('backoffice.user.index')],
        ['title' => 'Roles y Permisos', 'cat' => 'Personas', 'icon' => 'security', 'url' => route('backoffice.role.index')],
        ['title' => 'Cargos', 'cat' => 'Personas', 'icon' => 'badge', 'url' => Route::has('backoffice.position.index') ? route('backoffice.position.index') : url('/administracion/position')],
        ['title' => 'Servicios Inmobiliarios', 'cat' => 'Servicios', 'icon' => 'star', 'url' => route('backoffice.service.index')],
        ['title' => 'Agencias', 'cat' => 'Empresa', 'icon' => 'store', 'url' => route('backoffice.agency.index')],
        ['title' => 'Bancos y Billeteras Colombia', 'cat' => 'Financiero', 'icon' => 'account_balance', 'url' => route('backoffice.bank.index')],
        ['title' => 'Pasarelas de Pago Colombia', 'cat' => 'Financiero', 'icon' => 'payment', 'url' => route('backoffice.paymentgateway.index')],
        ['title' => 'Recaudos y Pagos', 'cat' => 'Financiero', 'icon' => 'account_balance_wallet', 'url' => route('backoffice.payment.index')],
        ['title' => 'Recibos de Caja', 'cat' => 'Financiero', 'icon' => 'receipt', 'url' => route('backoffice.cashreceipt.index')],
        ['title' => 'Banner Ventana Emergente (Popup)', 'cat' => 'Marketing', 'icon' => 'campaign', 'url' => route('backoffice.popup_banner.index')],
        ['title' => 'Noticias y Blog', 'cat' => 'Contenido', 'icon' => 'dvr', 'url' => route('backoffice.post.index')],
        ['title' => 'Encuestas', 'cat' => 'Comunidad', 'icon' => 'assignment', 'url' => route('backoffice.survey.index')],
        ['title' => 'Notificaciones del Sistema', 'cat' => 'Sistema', 'icon' => 'notifications_active', 'url' => route('backoffice.notification.index')],
        ['title' => 'Atención al Cliente (PQRSF)', 'cat' => 'Soporte', 'icon' => 'support_agent', 'url' => route('backoffice.pqrsf.index')],
        ['title' => 'Glosario Inmobiliario', 'cat' => 'Contenido', 'icon' => 'menu_book', 'url' => route('backoffice.glossary.index')],
        ['title' => 'Preguntas Frecuentes (FAQ)', 'cat' => 'Contenido', 'icon' => 'help_outline', 'url' => route('backoffice.faq.index')],
        ['title' => 'Depurar Caché del Sistema', 'cat' => 'Sistema', 'icon' => 'cached', 'url' => url('/depurar')],
    ];
@endphp
<header class="page-topbar" id="header">
    <div class="navbar navbar-fixed">
        <nav class="navbar-main navbar-color nav-collapsible sideNav-lock navbar-dark">
            <div class="nav-wrapper">
                <div class="cmi-top-search-wrap">
                    <div class="cmi-top-search-box">
                        <i class="material-icons">search</i>
                        <input type="text" id="cmiQuickSearchInput" autocomplete="off" placeholder="Ir rápido a un módulo (Ej: Jurídica, Especialidades, Inmuebles, Bancos)...">
                        <span class="cmi-top-kbd">Ctrl+K</span>
                    </div>
                    <div class="cmi-top-search-results" id="cmiQuickSearchResults"></div>
                </div>

                <div class="cmi-top-quick-actions hide-on-med-and-down">
                    <a href="{{ route('backoffice.property.create') }}" class="cmi-top-pill-btn is-accent" title="Registrar nuevo inmueble">
                        <i class="material-icons">add_home</i><span>+ Inmueble</span>
                    </a>
                    <a href="{{ route('backoffice.juridica.contrataciones.create') }}" class="cmi-top-pill-btn" title="Nueva contratación jurídica">
                        <i class="material-icons">gavel</i><span>+ Contrato</span>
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
