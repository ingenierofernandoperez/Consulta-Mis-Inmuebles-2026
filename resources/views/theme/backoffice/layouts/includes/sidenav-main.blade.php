@php
    $__isAdmin = auth()->check() && auth()->user()->has_role(config('app.administrador_role'));
    $__isSecretario = !$__isAdmin && auth()->check() && auth()->user()->has_role(config('app.secretario_role'));
    $__isAgente = !$__isAdmin && !$__isSecretario && auth()->check() && auth()->user()->has_role(config('app.agente_role'));

    $__r = function ($patterns): bool {
        foreach ((array) $patterns as $p) {
            if (request()->routeIs($p)) return true;
        }
        return false;
    };
@endphp

@if(auth()->check())
<aside class="sidenav-main cmi-sidenav nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded">
    <div class="brand-sidebar">
        <h1 class="logo-wrapper">
            <a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}">
                <span class="cmi-brand-img-box">
                    <img src="{{ asset('assets/logo.png') }}" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles">
                </span>
                <span class="cmi-brand-stack hide-on-med-and-down">
                    <span class="logo-text">Inmobiliaria</span>
                    <span class="cmi-brand-sub">Consulta Mis Inmuebles</span>
                </span>
            </a>
            <a class="navbar-toggler" href="javascript:void(0);" title="Contraer / fijar menú">
                <i class="material-icons iconosGrandes">radio_button_checked</i>
            </a>
        </h1>
    </div>

    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li class="cmi-side-filter-wrap">
            <div class="cmi-side-filter-box">
                <i class="material-icons">filter_list</i>
                <input type="text" id="cmiSidebarFilter" class="cmi-side-filter-input browser-default" placeholder="Filtrar menú..." autocomplete="off">
            </div>
        </li>

        {{-- ==================== ADMINISTRADOR ==================== --}}
        @if($__isAdmin)
            <li class="cmi-nav-header">Principal</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.administracion.*') ? 'active' : '' }}" href="{{ route('backoffice.administracion.show') }}">
                    <i class="material-icons">dashboard</i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}" href="{{ route('backoffice.notification.inbox') }}">
                    <i class="material-icons">inbox</i>
                    <span class="menu-title">Mis Notificaciones</span>
                </a>
            </li>

            <li class="cmi-nav-header">Operación Inmobiliaria</li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.property.*') ? 'active' : '' }}" href="{{ route('backoffice.property.index') }}">
                    <i class="material-icons">location_city</i>
                    <span class="menu-title">Inmuebles</span>
                </a>
            </li>
            @php $__opActive = $__r(['backoffice.management.*', 'backoffice.lease.*', 'backoffice.sale.*', 'backoffice.swap.*']); @endphp
            <li class="bold {{ $__opActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">real_estate_agent</i>
                    <span class="menu-title">Gestión Comercial</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.management.*') ? 'active' : '' }}"><a href="{{ route('backoffice.management.index') }}"><i class="material-icons">tune</i><span>Gestión</span></a></li>
                        <li class="{{ $__r('backoffice.lease.*') ? 'active' : '' }}"><a href="{{ route('backoffice.lease.index') }}"><i class="material-icons">vpn_key</i><span>Arrendamientos</span></a></li>
                        <li class="{{ $__r('backoffice.sale.*') ? 'active' : '' }}"><a href="{{ route('backoffice.sale.index') }}"><i class="material-icons">sell</i><span>Ventas</span></a></li>
                        <li class="{{ $__r('backoffice.swap.*') ? 'active' : '' }}"><a href="{{ route('backoffice.swap.index') }}"><i class="material-icons">swap_horiz</i><span>Permutas</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__catActive = $__r(['backoffice.category.*', 'backoffice.status.*', 'backoffice.stratum.*', 'backoffice.condition.*', 'backoffice.tag.*', 'backoffice.zone.*', 'backoffice.currency.*', 'backoffice.typearea.*', 'backoffice.internalattribute.*', 'backoffice.externalattribute.*', 'backoffice.industryattribute.*', 'backoffice.inventory.*', 'backoffice.typeinventory.*', 'backoffice.commission.*', 'backoffice.typecommission.*', 'backoffice.publication.*', 'backoffice.typepublication.*']); @endphp
            <li class="bold {{ $__catActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">category</i>
                    <span class="menu-title">Catálogos &amp; Atributos</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.category.*') ? 'active' : '' }}"><a href="{{ route('backoffice.category.index') }}"><i class="material-icons">chevron_right</i><span>Categorías</span></a></li>
                        <li class="{{ $__r('backoffice.status.*') ? 'active' : '' }}"><a href="{{ route('backoffice.status.index') }}"><i class="material-icons">chevron_right</i><span>Estados</span></a></li>
                        <li class="{{ $__r('backoffice.stratum.*') ? 'active' : '' }}"><a href="{{ route('backoffice.stratum.index') }}"><i class="material-icons">chevron_right</i><span>Estratos</span></a></li>
                        <li class="{{ $__r('backoffice.condition.*') ? 'active' : '' }}"><a href="{{ route('backoffice.condition.index') }}"><i class="material-icons">chevron_right</i><span>Condiciones</span></a></li>
                        <li class="{{ $__r('backoffice.tag.*') ? 'active' : '' }}"><a href="{{ route('backoffice.tag.index') }}"><i class="material-icons">chevron_right</i><span>Etiquetas</span></a></li>
                        <li class="{{ $__r('backoffice.zone.*') ? 'active' : '' }}"><a href="{{ route('backoffice.zone.index') }}"><i class="material-icons">chevron_right</i><span>Zonas</span></a></li>
                        <li class="{{ $__r('backoffice.currency.*') ? 'active' : '' }}"><a href="{{ route('backoffice.currency.index') }}"><i class="material-icons">chevron_right</i><span>Monedas</span></a></li>
                        <li class="{{ $__r('backoffice.typearea.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typearea.index') }}"><i class="material-icons">chevron_right</i><span>Tipo de Áreas</span></a></li>
                        <li class="{{ $__r('backoffice.internalattribute.*') ? 'active' : '' }}"><a href="{{ route('backoffice.internalattribute.index') }}"><i class="material-icons">chevron_right</i><span>Atributos Internos</span></a></li>
                        <li class="{{ $__r('backoffice.externalattribute.*') ? 'active' : '' }}"><a href="{{ route('backoffice.externalattribute.index') }}"><i class="material-icons">chevron_right</i><span>Atributos Externos</span></a></li>
                        <li class="{{ $__r('backoffice.industryattribute.*') ? 'active' : '' }}"><a href="{{ route('backoffice.industryattribute.index') }}"><i class="material-icons">chevron_right</i><span>Atributos del Sector</span></a></li>
                        <li class="{{ $__r('backoffice.inventory.*') ? 'active' : '' }}"><a href="{{ route('backoffice.inventory.index') }}"><i class="material-icons">chevron_right</i><span>Inventarios</span></a></li>
                        <li class="{{ $__r('backoffice.typeinventory.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeinventory.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Inventario</span></a></li>
                        <li class="{{ $__r('backoffice.commission.*') ? 'active' : '' }}"><a href="{{ route('backoffice.commission.index') }}"><i class="material-icons">chevron_right</i><span>Comisiones</span></a></li>
                        <li class="{{ $__r('backoffice.typecommission.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typecommission.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Comisión</span></a></li>
                        <li class="{{ $__r('backoffice.publication.*') ? 'active' : '' }}"><a href="{{ route('backoffice.publication.index') }}"><i class="material-icons">chevron_right</i><span>Publicaciones</span></a></li>
                        <li class="{{ $__r('backoffice.typepublication.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typepublication.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Publicación</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="cmi-nav-header">Jurídica &amp; LegalTech</li>
            <li class="bold {{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}" href="{{ route('backoffice.juridica.documentos.index') }}">
                    <i class="material-icons">description</i>
                    <span class="menu-title">Modelos Dinámicos</span>
                    <span class="cmi-nav-badge">PRO</span>
                </a>
            </li>
            @php $__jurCtrActive = $__r('backoffice.juridica.contrataciones.*'); @endphp
            <li class="bold {{ $__jurCtrActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">gavel</i>
                    <span class="menu-title">Contrataciones</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__jurCtrActive && !request('type') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index') }}"><i class="material-icons">assignment_turned_in</i><span>Todas las Contrataciones</span></a></li>
                        <li class="{{ request('type') === 'venta' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'venta']) }}"><i class="material-icons">home_work</i><span>Ventas / Promesas</span></a></li>
                        <li class="{{ request('type') === 'arriendo' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'arriendo']) }}"><i class="material-icons">vpn_key</i><span>Arrendamientos</span></a></li>
                        <li class="{{ request('type') === 'corretaje' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'corretaje']) }}"><i class="material-icons">handshake</i><span>Corretajes</span></a></li>
                        <li class="{{ request('type') === 'avaluo' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'avaluo']) }}"><i class="material-icons">verified</i><span>Avalúos R.A.A.</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="cmi-nav-header">Financiero</li>
            @php $__finActive = $__r(['backoffice.bank.*', 'backoffice.paymentgateway.*', 'backoffice.payment.*', 'backoffice.cashreceipt.*']); @endphp
            <li class="bold {{ $__finActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">account_balance_wallet</i>
                    <span class="menu-title">Tesorería &amp; Pagos</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.bank.*') ? 'active' : '' }}"><a href="{{ route('backoffice.bank.index') }}"><i class="material-icons">account_balance</i><span>Bancos Colombia</span></a></li>
                        <li class="{{ $__r('backoffice.paymentgateway.*') ? 'active' : '' }}"><a href="{{ route('backoffice.paymentgateway.index') }}"><i class="material-icons">payment</i><span>Pasarelas de Pago</span></a></li>
                        <li class="{{ $__r('backoffice.payment.*') ? 'active' : '' }}"><a href="{{ route('backoffice.payment.index') }}"><i class="material-icons">payments</i><span>Recaudos</span></a></li>
                        <li class="{{ $__r('backoffice.cashreceipt.*') ? 'active' : '' }}"><a href="{{ route('backoffice.cashreceipt.index') }}"><i class="material-icons">receipt</i><span>Recibos de Caja</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="cmi-nav-header">Equipo &amp; Servicios</li>
            @php $__perActive = $__r(['backoffice.user.*', 'backoffice.role.*', 'backoffice.permission.*', 'backoffice.position.*', 'backoffice.speciality.*']); @endphp
            <li class="bold {{ $__perActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">groups</i>
                    <span class="menu-title">Personas &amp; Accesos</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Usuarios</span></a></li>
                        <li class="{{ $__r('backoffice.role.*') ? 'active' : '' }}"><a href="{{ route('backoffice.role.index') }}"><i class="material-icons">security</i><span>Roles</span></a></li>
                        <li class="{{ $__r('backoffice.permission.*') ? 'active' : '' }}"><a href="{{ route('backoffice.permission.index') }}"><i class="material-icons">verified_user</i><span>Permisos</span></a></li>
                        <li class="{{ $__r('backoffice.position.*') ? 'active' : '' }}"><a href="{{ Route::has('backoffice.position.index') ? route('backoffice.position.index') : url('/administracion/position') }}"><i class="material-icons">badge</i><span>Cargos</span></a></li>
                        <li class="{{ $__r('backoffice.speciality.*') ? 'active' : '' }}"><a href="{{ route('backoffice.speciality.index') }}"><i class="material-icons">school</i><span>Especialidades</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__srvActive = $__r(['backoffice.service.*', 'backoffice.typeservice.*']); @endphp
            <li class="bold {{ $__srvActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">star</i>
                    <span class="menu-title">Servicios</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.service.*') ? 'active' : '' }}"><a href="{{ route('backoffice.service.index') }}"><i class="material-icons">star</i><span>Catálogo de Servicios</span></a></li>
                        <li class="{{ $__r('backoffice.typeservice.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeservice.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Servicios</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__agActive = $__r(['backoffice.agency.*', 'backoffice.typeagency.*']); @endphp
            <li class="bold {{ $__agActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">apartment</i>
                    <span class="menu-title">Agencias</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.agency.*') ? 'active' : '' }}"><a href="{{ route('backoffice.agency.index') }}"><i class="material-icons">store</i><span>Listado de Agencias</span></a></li>
                        <li class="{{ $__r('backoffice.typeagency.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeagency.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Agencia</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="cmi-nav-header">Contenido &amp; Marketing</li>
            @php $__banActive = $__r(['backoffice.popup_banner.*', 'backoffice.banner.*', 'backoffice.typebanner.*']); @endphp
            <li class="bold {{ $__banActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">campaign</i>
                    <span class="menu-title">Banners &amp; Emergente</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.popup_banner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.popup_banner.index') }}"><i class="material-icons">campaign</i><span>Ventana Emergente</span></a></li>
                        <li class="{{ $__r('backoffice.banner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.banner.index') }}"><i class="material-icons">panorama</i><span>Banners</span></a></li>
                        <li class="{{ $__r('backoffice.typebanner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typebanner.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Banner</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__postActive = $__r(['backoffice.post.*', 'backoffice.categorypost.*', 'backoffice.attributepost.*', 'backoffice.tagpost.*', 'backoffice.commentpost.*']); @endphp
            <li class="bold {{ $__postActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">dvr</i>
                    <span class="menu-title">Noticias &amp; Blog</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.post.*') ? 'active' : '' }}"><a href="{{ route('backoffice.post.index') }}"><i class="material-icons">article</i><span>Noticias</span></a></li>
                        <li class="{{ $__r('backoffice.categorypost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.categorypost.index') }}"><i class="material-icons">chevron_right</i><span>Categorías</span></a></li>
                        <li class="{{ $__r('backoffice.attributepost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.attributepost.index') }}"><i class="material-icons">chevron_right</i><span>Atributos</span></a></li>
                        <li class="{{ $__r('backoffice.tagpost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.tagpost.index') }}"><i class="material-icons">chevron_right</i><span>Etiquetas</span></a></li>
                        <li class="{{ $__r('backoffice.commentpost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.commentpost.index') }}"><i class="material-icons">chevron_right</i><span>Comentarios</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__comActive = $__r(['backoffice.pqrsf.*', 'backoffice.survey.*', 'backoffice.notification.*', 'backoffice.typenotification.*', 'backoffice.glossary.*', 'backoffice.typeglossary.*', 'backoffice.faq.*', 'backoffice.subscription.*', 'backoffice.socialnetwork.*']); @endphp
            <li class="bold {{ $__comActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">support_agent</i>
                    <span class="menu-title">Atención &amp; Comunidad</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.pqrsf.*') ? 'active' : '' }}"><a href="{{ route('backoffice.pqrsf.index') }}"><i class="material-icons">support_agent</i><span>Atención al Cliente (PQRSF)</span></a></li>
                        <li class="{{ $__r('backoffice.notification.index') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.index') }}"><i class="material-icons">notifications_active</i><span>Gestionar Notificaciones</span></a></li>
                        <li class="{{ $__r('backoffice.notification.create') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.create') }}"><i class="material-icons">add_alert</i><span>Nueva Notificación</span></a></li>
                        <li class="{{ $__r('backoffice.typenotification.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typenotification.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Notificación</span></a></li>
                        <li class="{{ $__r('backoffice.survey.*') ? 'active' : '' }}"><a href="{{ route('backoffice.survey.index') }}"><i class="material-icons">assignment</i><span>Encuestas</span></a></li>
                        <li class="{{ $__r('backoffice.glossary.*') ? 'active' : '' }}"><a href="{{ route('backoffice.glossary.index') }}"><i class="material-icons">menu_book</i><span>Glosario</span></a></li>
                        <li class="{{ $__r('backoffice.typeglossary.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeglossary.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Glosario</span></a></li>
                        <li class="{{ $__r('backoffice.faq.*') ? 'active' : '' }}"><a href="{{ route('backoffice.faq.index') }}"><i class="material-icons">help_outline</i><span>Preguntas Frecuentes</span></a></li>
                        <li class="{{ $__r('backoffice.subscription.*') ? 'active' : '' }}"><a href="{{ route('backoffice.subscription.index') }}"><i class="material-icons">mail_outline</i><span>Suscripciones</span></a></li>
                        <li class="{{ $__r('backoffice.socialnetwork.*') ? 'active' : '' }}"><a href="{{ route('backoffice.socialnetwork.index') }}"><i class="material-icons">share</i><span>Redes Sociales</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__shopActive = $__r(['backoffice.product.*', 'backoffice.typeproduct.*']); @endphp
            <li class="bold {{ $__shopActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">shopping_bag</i>
                    <span class="menu-title">Tienda / Enseres</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.product.*') ? 'active' : '' }}"><a href="{{ route('backoffice.product.index') }}"><i class="material-icons">inventory_2</i><span>Productos</span></a></li>
                        <li class="{{ $__r('backoffice.typeproduct.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeproduct.index') }}"><i class="material-icons">chevron_right</i><span>Categorías</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="cmi-nav-header">Sistema &amp; Parámetros</li>
            @php $__parActive = $__r(['backoffice.country.*', 'backoffice.state.*', 'backoffice.city.*', 'backoffice.inspection.*', 'backoffice.neighborhood.*', 'backoffice.complex.*', 'backoffice.typecomplex.*', 'backoffice.typedirection.*', 'backoffice.entity.*', 'backoffice.typeentity.*', 'backoffice.form.*', 'backoffice.typeform.*', 'backoffice.gender.*', 'backoffice.typeperiod.*']); @endphp
            <li class="bold {{ $__parActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">settings</i>
                    <span class="menu-title">Parámetros &amp; Zonas</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.country.*') ? 'active' : '' }}"><a href="{{ route('backoffice.country.index') }}"><i class="material-icons">flag</i><span>Países</span></a></li>
                        <li class="{{ $__r('backoffice.state.*') ? 'active' : '' }}"><a href="{{ route('backoffice.state.index') }}"><i class="material-icons">map</i><span>Departamentos</span></a></li>
                        <li class="{{ $__r('backoffice.city.*') ? 'active' : '' }}"><a href="{{ route('backoffice.city.index') }}"><i class="material-icons">location_city</i><span>Ciudades</span></a></li>
                        <li class="{{ $__r('backoffice.inspection.*') ? 'active' : '' }}"><a href="{{ route('backoffice.inspection.index') }}"><i class="material-icons">chevron_right</i><span>Corregimientos</span></a></li>
                        <li class="{{ $__r('backoffice.neighborhood.*') ? 'active' : '' }}"><a href="{{ route('backoffice.neighborhood.index') }}"><i class="material-icons">explore</i><span>Barrios</span></a></li>
                        <li class="{{ $__r('backoffice.complex.*') ? 'active' : '' }}"><a href="{{ route('backoffice.complex.index') }}"><i class="material-icons">domain</i><span>Complejos / Conjuntos</span></a></li>
                        <li class="{{ $__r('backoffice.typecomplex.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typecomplex.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Complejo</span></a></li>
                        <li class="{{ $__r('backoffice.typedirection.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typedirection.index') }}"><i class="material-icons">location_searching</i><span>Tipos de Dirección</span></a></li>
                        <li class="{{ $__r('backoffice.entity.*') ? 'active' : '' }}"><a href="{{ route('backoffice.entity.index') }}"><i class="material-icons">place</i><span>Entidades Cercanas</span></a></li>
                        <li class="{{ $__r('backoffice.typeentity.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeentity.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Entidad</span></a></li>
                        <li class="{{ $__r('backoffice.form.*') ? 'active' : '' }}"><a href="{{ route('backoffice.form.index') }}"><i class="material-icons">storage</i><span>Formularios</span></a></li>
                        <li class="{{ $__r('backoffice.typeform.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeform.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Formulario</span></a></li>
                        <li class="{{ $__r('backoffice.gender.*') ? 'active' : '' }}"><a href="{{ route('backoffice.gender.index') }}"><i class="material-icons">wc</i><span>Géneros</span></a></li>
                        <li class="{{ $__r('backoffice.typeperiod.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeperiod.index') }}"><i class="material-icons">schedule</i><span>Tipos de Período</span></a></li>
                    </ul>
                </div>
            </li>
            <li class="bold">
                <a class="waves-effect waves-green" href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank">
                    <i class="material-icons">import_contacts</i>
                    <span class="menu-title">Manual Operativo 3D</span>
                </a>
            </li>
            <li class="bold">
                <a class="waves-effect waves-green" href="{{ url('/') }}" target="_blank">
                    <i class="material-icons">public</i>
                    <span class="menu-title">Ver Sitio Web</span>
                </a>
            </li>
            <li class="bold">
                <a class="waves-effect waves-green" href="{{ url('/depurar') }}">
                    <i class="material-icons">cached</i>
                    <span class="menu-title">Depurar Caché</span>
                </a>
            </li>

        {{-- ==================== SECRETARIO ==================== --}}
        @elseif($__isSecretario)
            <li class="cmi-nav-header">Panel Administrativo</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}"><a href="{{ route('backoffice.administracion.show') }}"><i class="material-icons">dashboard</i><span>Panel Principal</span></a></li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}"><a href="{{ route('backoffice.property.index') }}"><i class="material-icons">location_city</i><span>Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Usuarios</span></a></li>
            <li class="cmi-nav-header">Jurídica</li>
            <li class="bold {{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.documentos.index') }}"><i class="material-icons">description</i><span>Modelos Dinámicos</span></a></li>
            <li class="bold {{ $__r('backoffice.juridica.contrataciones.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index') }}"><i class="material-icons">gavel</i><span>Contrataciones</span></a></li>
            <li class="cmi-nav-header">Comunicación</li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">inbox</i><span>Mis Notificaciones</span></a></li>
            <li class="bold {{ $__r('backoffice.notification.index') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.index') }}"><i class="material-icons">notifications_active</i><span>Gestionar Notificaciones</span></a></li>
            <li class="bold {{ $__r('backoffice.popup_banner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.popup_banner.index') }}"><i class="material-icons">campaign</i><span>Banner Emergente</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual Operativo 3D</span></a></li>

        {{-- ==================== AGENTE ==================== --}}
        @elseif($__isAgente)
            <li class="cmi-nav-header">Panel de Agente</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}"><a href="{{ route('backoffice.administracion.show') }}"><i class="material-icons">dashboard</i><span>Panel Principal</span></a></li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}"><a href="{{ route('backoffice.property.index') }}"><i class="material-icons">location_city</i><span>Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Contactos / Usuarios</span></a></li>
            <li class="cmi-nav-header">Jurídica</li>
            <li class="bold {{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.documentos.index') }}"><i class="material-icons">description</i><span>Modelos Dinámicos</span></a></li>
            <li class="bold {{ $__r('backoffice.juridica.contrataciones.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index') }}"><i class="material-icons">gavel</i><span>Contrataciones</span></a></li>
            <li class="cmi-nav-header">Utilidades</li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">notifications_active</i><span>Mis Notificaciones</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual Operativo 3D</span></a></li>

        {{-- ==================== OTROS ROLES ==================== --}}
        @else
            <li class="cmi-nav-header">Mi Cuenta</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}"><a href="{{ route('backoffice.administracion.show') }}"><i class="material-icons">dashboard</i><span>Panel Principal</span></a></li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">notifications_active</i><span>Mis Notificaciones</span></a></li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}"><a href="{{ route('backoffice.property.index') }}"><i class="material-icons">location_city</i><span>Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Mi Perfil / Usuarios</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual Operativo 3D</span></a></li>
        @endif
    </ul>
    <div class="navigation-background"></div>
    <a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only green darken-3" href="javascript:void(0);" data-target="slide-out">
        <i class="material-icons">menu</i>
    </a>
</aside>

<script>
(function () {
    var input = document.getElementById('cmiSidebarFilter');
    var nav = document.getElementById('slide-out');
    if (!input || !nav) return;

    input.addEventListener('input', function () {
        var q = (this.value || '').toLowerCase().trim();
        var topItems = nav.querySelectorAll(':scope > li');
        topItems.forEach(function (li) {
            if (li.classList.contains('cmi-side-filter-wrap')) return;
            if (li.classList.contains('cmi-nav-header')) {
                li.style.display = q === '' ? '' : 'none';
                return;
            }
            var body = li.querySelector('.collapsible-body');
            if (!body) {
                var txt = (li.textContent || '').toLowerCase();
                li.style.display = (!q || txt.indexOf(q) !== -1) ? '' : 'none';
            } else {
                var subItems = body.querySelectorAll('li');
                var anyMatch = false;
                var headerTxt = (li.querySelector('.collapsible-header')?.textContent || '').toLowerCase();
                var headerMatches = q !== '' && headerTxt.indexOf(q) !== -1;

                subItems.forEach(function (sub) {
                    var match = !q || headerMatches || (sub.textContent || '').toLowerCase().indexOf(q) !== -1;
                    sub.style.display = match ? '' : 'none';
                    if (match) anyMatch = true;
                });

                li.style.display = (!q || anyMatch) ? '' : 'none';
                if (q !== '' && anyMatch) {
                    li.classList.add('active');
                    body.style.display = 'block';
                } else if (q === '') {
                    body.style.display = '';
                }
            }
        });
    });
})();
</script>
@endif
