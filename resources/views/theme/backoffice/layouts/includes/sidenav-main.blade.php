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
        <li class="cmi-mobile-drawer-head">
            <div class="cmi-mobile-drawer-brand">
                <span class="cmi-brand-img-box">
                    <img src="{{ asset('assets/logo.png') }}" alt="Consulta Mis Inmuebles">
                </span>
                <div class="cmi-brand-stack">
                    <span class="logo-text">Inmobiliaria</span>
                    <span class="cmi-brand-sub">Consulta Mis Inmuebles</span>
                </div>
            </div>
            <button type="button" id="cmiMobileMenuClose" class="cmi-mobile-drawer-close" aria-label="Cerrar menú">
                <i class="material-icons">close</i>
            </button>
        </li>
        <li class="cmi-side-filter-wrap">
            <div class="cmi-side-filter-box">
                <i class="material-icons">filter_list</i>
                <input type="text" id="cmiSidebarFilter" class="cmi-side-filter-input browser-default" placeholder="Filtrar módulos..." autocomplete="off">
            </div>
        </li>

        {{-- ==================== ADMINISTRADOR (5 ÁREAS CORPORATIVAS) ==================== --}}
        @if($__isAdmin)
            {{-- 1. GERENCIA --}}
            <li class="cmi-nav-header is-first">1 · Gerencia</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.administracion.*') ? 'active' : '' }}" href="{{ route('backoffice.administracion.show') }}">
                    <i class="material-icons">dashboard</i>
                    <span class="menu-title">Dashboard y Analítica</span>
                </a>
            </li>
            @php $__orgActive = $__r(['backoffice.agency.*', 'backoffice.typeagency.*']); @endphp
            <li class="bold {{ $__orgActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">business</i>
                    <span class="menu-title">Agencias / Inmobiliaria</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.agency.*') ? 'active' : '' }}"><a href="{{ route('backoffice.agency.index') }}"><i class="material-icons">store</i><span>Agencias (Nosotros)</span></a></li>
                        <li class="{{ $__r('backoffice.typeagency.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeagency.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Agencia</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__jurAllActive = $__r(['backoffice.juridica.*', 'backoffice.management.*', 'backoffice.lease.*', 'backoffice.sale.*', 'backoffice.swap.*']); @endphp
            <li class="bold {{ $__jurAllActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">gavel</i>
                    <span class="menu-title">Jurídica y Contrataciones</span>
                    <span class="cmi-nav-badge">658</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.documentos.index') }}"><i class="material-icons">description</i><span>Modelos Dinámicos (658)</span></a></li>
                        <li class="{{ $__r('backoffice.sistemas.variables*') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.variables') }}"><i class="material-icons">code</i><span>Variables Dinámicas ({{'{'}}{{'{'}}...{{'}'}}{{'}'}})</span></a></li>
                        <li class="{{ $__r('backoffice.juridica.contrataciones.*') && !request('type') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index') }}"><i class="material-icons">assignment_turned_in</i><span>Central de Contratos</span></a></li>
                        <li class="{{ request('type') === 'venta' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'venta']) }}"><i class="material-icons">home</i><span>Ventas y Promesas</span></a></li>
                        <li class="{{ request('type') === 'arriendo' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'arriendo']) }}"><i class="material-icons">vpn_key</i><span>Arrendamientos</span></a></li>
                        <li class="{{ request('type') === 'corretaje' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'corretaje']) }}"><i class="material-icons">business_center</i><span>Corretajes</span></a></li>
                        <li class="{{ request('type') === 'avaluo' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'avaluo']) }}"><i class="material-icons">verified_user</i><span>Avalúos R.A.A.</span></a></li>
                        <li class="{{ request('type') === 'servicios_profesionales' ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index', ['type' => 'servicios_profesionales']) }}"><i class="material-icons">work</i><span>Servicios Profesionales</span></a></li>
                        <li class="{{ $__r('backoffice.juridica.constancias.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.constancias.index') }}"><i class="material-icons">verified_user</i><span>Constancias y Paz y Salvos</span></a></li>
                        <li class="{{ $__r('backoffice.juridica.firmas.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.firmas.index') }}"><i class="material-icons">border_color</i><span>Firmas Electrónicas</span></a></li>
                        <li class="{{ $__r('backoffice.management.*') ? 'active' : '' }}"><a href="{{ route('backoffice.management.index') }}"><i class="material-icons">tune</i><span>Gestión Comercial</span></a></li>
                        <li class="{{ $__r('backoffice.lease.*') ? 'active' : '' }}"><a href="{{ route('backoffice.lease.index') }}"><i class="material-icons">history</i><span>Arrendamientos (Hist.)</span></a></li>
                        <li class="{{ $__r('backoffice.sale.*') ? 'active' : '' }}"><a href="{{ route('backoffice.sale.index') }}"><i class="material-icons">local_offer</i><span>Ventas (Hist.)</span></a></li>
                        <li class="{{ $__r('backoffice.swap.*') ? 'active' : '' }}"><a href="{{ route('backoffice.swap.index') }}"><i class="material-icons">swap_horiz</i><span>Permutas</span></a></li>
                    </ul>
                </div>
            </li>
            <li class="bold {{ $__r('backoffice.agenda.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.agenda.*') ? 'active' : '' }}" href="{{ route('backoffice.agenda.index') }}">
                    <i class="material-icons">event</i>
                    <span class="menu-title">Agenda de Visitas y Citas</span>
                </a>
            </li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}" href="{{ route('backoffice.notification.inbox') }}">
                    <i class="material-icons">inbox</i>
                    <span class="menu-title">Mis Notificaciones</span>
                </a>
            </li>

            {{-- 2. ADMINISTRACIÓN --}}
            <li class="cmi-nav-header">2 · Administración</li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.property.*') ? 'active' : '' }}" href="{{ route('backoffice.property.index') }}">
                    <i class="material-icons">location_city</i>
                    <span class="menu-title">Inmuebles (Propiedades)</span>
                </a>
            </li>
            @php $__novActive = $__r('backoffice.novedades.*'); @endphp
            <li class="bold {{ $__novActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">assignment_late</i>
                    <span class="menu-title">Novedades de Inmuebles</span>
                    <span class="cmi-nav-badge">NEW</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.novedades.index') ? 'active' : '' }}"><a href="{{ route('backoffice.novedades.index') }}"><i class="material-icons">list_alt</i><span>Listado de Novedades</span></a></li>
                        <li class="{{ $__r('backoffice.novedades.create') ? 'active' : '' }}"><a href="{{ route('backoffice.novedades.create') }}"><i class="material-icons">add_circle</i><span>Registrar Novedad</span></a></li>
                        <li class="{{ $__r('backoffice.novedades.reports*') ? 'active' : '' }}"><a href="{{ route('backoffice.novedades.reports', ['group_by' => 'month']) }}"><i class="material-icons">assessment</i><span>Reportes (Día/Sem/Mes/Año)</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__propCatActive = $__r(['backoffice.category.*', 'backoffice.status.*', 'backoffice.condition.*', 'backoffice.stratum.*', 'backoffice.zone.*', 'backoffice.typearea.*', 'backoffice.tag.*']); @endphp
            <li class="bold {{ $__propCatActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">label</i>
                    <span class="menu-title">Catálogos de Inmuebles</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.category.*') ? 'active' : '' }}"><a href="{{ route('backoffice.category.index') }}"><i class="material-icons">chevron_right</i><span>Categorías de Inmuebles</span></a></li>
                        <li class="{{ $__r('backoffice.status.*') ? 'active' : '' }}"><a href="{{ route('backoffice.status.index') }}"><i class="material-icons">chevron_right</i><span>Estados de Gestión</span></a></li>
                        <li class="{{ $__r('backoffice.condition.*') ? 'active' : '' }}"><a href="{{ route('backoffice.condition.index') }}"><i class="material-icons">chevron_right</i><span>Condiciones</span></a></li>
                        <li class="{{ $__r('backoffice.stratum.*') ? 'active' : '' }}"><a href="{{ route('backoffice.stratum.index') }}"><i class="material-icons">chevron_right</i><span>Estratos</span></a></li>
                        <li class="{{ $__r('backoffice.zone.*') ? 'active' : '' }}"><a href="{{ route('backoffice.zone.index') }}"><i class="material-icons">chevron_right</i><span>Zonas</span></a></li>
                        <li class="{{ $__r('backoffice.typearea.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typearea.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Área</span></a></li>
                        <li class="{{ $__r('backoffice.tag.*') ? 'active' : '' }}"><a href="{{ route('backoffice.tag.index') }}"><i class="material-icons">chevron_right</i><span>Etiquetas</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__attrEntActive = $__r(['backoffice.internalattribute.*', 'backoffice.externalattribute.*', 'backoffice.industryattribute.*', 'backoffice.entity.*', 'backoffice.typeentity.*', 'backoffice.complex.*', 'backoffice.typecomplex.*']); @endphp
            <li class="bold {{ $__attrEntActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">playlist_add_check</i>
                    <span class="menu-title">Atributos y Entorno</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.internalattribute.*') ? 'active' : '' }}"><a href="{{ route('backoffice.internalattribute.index') }}"><i class="material-icons">weekend</i><span>Atributos Internos</span></a></li>
                        <li class="{{ $__r('backoffice.externalattribute.*') ? 'active' : '' }}"><a href="{{ route('backoffice.externalattribute.index') }}"><i class="material-icons">nature_people</i><span>Atributos Externos</span></a></li>
                        <li class="{{ $__r('backoffice.industryattribute.*') ? 'active' : '' }}"><a href="{{ route('backoffice.industryattribute.index') }}"><i class="material-icons">business</i><span>Atributos del Sector</span></a></li>
                        <li class="{{ $__r('backoffice.entity.*') ? 'active' : '' }}"><a href="{{ route('backoffice.entity.index') }}"><i class="material-icons">place</i><span>Entidades Cercanas</span></a></li>
                        <li class="{{ $__r('backoffice.typeentity.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeentity.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Entidades</span></a></li>
                        <li class="{{ $__r('backoffice.complex.*') ? 'active' : '' }}"><a href="{{ route('backoffice.complex.index') }}"><i class="material-icons">domain</i><span>Conjuntos / Complejos</span></a></li>
                        <li class="{{ $__r('backoffice.typecomplex.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typecomplex.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Complejo</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__invPubActive = $__r(['backoffice.inventory.*', 'backoffice.typeinventory.*', 'backoffice.publication.*', 'backoffice.typepublication.*']); @endphp
            <li class="bold {{ $__invPubActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">assignment</i>
                    <span class="menu-title">Inventarios y Portales</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.inventory.*') ? 'active' : '' }}"><a href="{{ route('backoffice.inventory.index') }}"><i class="material-icons">assignment_turned_in</i><span>Inventarios</span></a></li>
                        <li class="{{ $__r('backoffice.typeinventory.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeinventory.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Inventario</span></a></li>
                        <li class="{{ $__r('backoffice.publication.*') ? 'active' : '' }}"><a href="{{ route('backoffice.publication.index') }}"><i class="material-icons">publish</i><span>Publicaciones</span></a></li>
                        <li class="{{ $__r('backoffice.typepublication.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typepublication.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Publicación</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__srvShopActive = $__r(['backoffice.service.*', 'backoffice.typeservice.*', 'backoffice.product.*', 'backoffice.typeproduct.*']); @endphp
            <li class="bold {{ $__srvShopActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">star</i>
                    <span class="menu-title">Servicios y Enseres</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.service.*') ? 'active' : '' }}"><a href="{{ route('backoffice.service.index') }}"><i class="material-icons">star</i><span>Catálogo de Servicios</span></a></li>
                        <li class="{{ $__r('backoffice.typeservice.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeservice.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Servicios</span></a></li>
                        <li class="{{ $__r('backoffice.product.*') ? 'active' : '' }}"><a href="{{ route('backoffice.product.index') }}"><i class="material-icons">store</i><span>Tienda de Enseres</span></a></li>
                        <li class="{{ $__r('backoffice.typeproduct.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeproduct.index') }}"><i class="material-icons">chevron_right</i><span>Categorías de Enseres</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__coursesActive = $__r('backoffice.cursos.*'); @endphp
            <li class="bold {{ $__coursesActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">school</i>
                    <span class="menu-title">Cursos y Capacitaciones</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r(['backoffice.cursos.index', 'backoffice.cursos.show', 'backoffice.cursos.edit']) ? 'active' : '' }}"><a href="{{ route('backoffice.cursos.index') }}"><i class="material-icons">menu_book</i><span>Catálogo de Cursos</span></a></li>
                        <li class="{{ $__r('backoffice.cursos.create') ? 'active' : '' }}"><a href="{{ route('backoffice.cursos.create') }}"><i class="material-icons">add_circle_outline</i><span>Nuevo Curso / Taller</span></a></li>
                        <li class="{{ $__r('backoffice.cursos.enrollments') ? 'active' : '' }}"><a href="{{ route('backoffice.cursos.enrollments') }}"><i class="material-icons">people</i><span>Inscritos y Certificados</span></a></li>
                        <li><a href="{{ route('frontoffice.cursos.index') }}" target="_blank"><i class="material-icons">public</i><span>Portal Público Academia</span></a></li>
                    </ul>
                </div>
            </li>
            <li class="bold">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">import_contacts</i>
                    <span class="menu-title">Revistas y Catálogos 3D</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li><a href="{{ route('frontoffice.catalogo.arriendos') }}" target="_blank"><i class="material-icons">vpn_key</i><span>Revista 3D · Arriendos</span></a></li>
                        <li><a href="{{ route('frontoffice.catalogo.ventas') }}" target="_blank"><i class="material-icons">home</i><span>Revista 3D · Ventas</span></a></li>
                        <li><a href="{{ route('frontoffice.catalogo.servicios') }}" target="_blank"><i class="material-icons">star</i><span>Catálogo 3D · Servicios</span></a></li>
                        <li><a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" target="_blank"><i class="material-icons">account_balance</i><span>Catálogo 3D · Entidades</span></a></li>
                        <li><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual 3D · Inmuebles</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__crmAllActive = $__r(['backoffice.pqrsf.*', 'backoffice.notification.index', 'backoffice.notification.create', 'backoffice.notification.edit', 'backoffice.notification.show', 'backoffice.typenotification.*', 'backoffice.survey.*', 'backoffice.subscription.*', 'backoffice.form.*', 'backoffice.typeform.*']); @endphp
            <li class="bold {{ $__crmAllActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">headset_mic</i>
                    <span class="menu-title">CRM y Atención al Cliente</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.pqrsf.*') ? 'active' : '' }}"><a href="{{ route('backoffice.pqrsf.index') }}"><i class="material-icons">headset_mic</i><span>PQRSF</span></a></li>
                        <li class="{{ $__r('backoffice.notification.index') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.index') }}"><i class="material-icons">notifications_active</i><span>Gestionar Notificaciones</span></a></li>
                        <li class="{{ $__r('backoffice.notification.create') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.create') }}"><i class="material-icons">add_alert</i><span>Enviar Notificación</span></a></li>
                        <li class="{{ $__r('backoffice.typenotification.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typenotification.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Notificación</span></a></li>
                        <li class="{{ $__r('backoffice.survey.*') ? 'active' : '' }}"><a href="{{ route('backoffice.survey.index') }}"><i class="material-icons">assignment</i><span>Encuestas Inmobiliarias</span></a></li>
                        <li class="{{ $__r('backoffice.subscription.*') ? 'active' : '' }}"><a href="{{ route('backoffice.subscription.index') }}"><i class="material-icons">mail_outline</i><span>Suscripciones / Boletín</span></a></li>
                        <li class="{{ $__r('backoffice.form.*') ? 'active' : '' }}"><a href="{{ route('backoffice.form.index') }}"><i class="material-icons">storage</i><span>Formularios Web</span></a></li>
                        <li class="{{ $__r('backoffice.typeform.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeform.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Formulario</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__mktAllActive = $__r(['backoffice.review.*', 'backoffice.popup_banner.*', 'backoffice.banner.*', 'backoffice.typebanner.*', 'backoffice.post.*', 'backoffice.categorypost.*', 'backoffice.attributepost.*', 'backoffice.tagpost.*', 'backoffice.commentpost.*', 'backoffice.glossary.*', 'backoffice.typeglossary.*', 'backoffice.faq.*', 'backoffice.socialnetwork.*']); @endphp
            <li class="bold {{ $__mktAllActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">campaign</i>
                    <span class="menu-title">Portal Web y Marketing</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.review.*') ? 'active' : '' }}"><a href="{{ route('backoffice.review.index') }}"><i class="material-icons">star_rate</i><span>Reseñas y Testimonios</span></a></li>
                        <li class="{{ $__r('backoffice.popup_banner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.popup_banner.index') }}"><i class="material-icons">announcement</i><span>Ventana Emergente (Popup)</span></a></li>
                        <li class="{{ $__r('backoffice.banner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.banner.index') }}"><i class="material-icons">panorama</i><span>Banners Principales</span></a></li>
                        <li class="{{ $__r('backoffice.typebanner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typebanner.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Banner</span></a></li>
                        <li class="{{ $__r('backoffice.post.*') ? 'active' : '' }}"><a href="{{ route('backoffice.post.index') }}"><i class="material-icons">dvr</i><span>Noticias y Blog SEO</span></a></li>
                        <li class="{{ $__r('backoffice.categorypost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.categorypost.index') }}"><i class="material-icons">chevron_right</i><span>Categorías Blog</span></a></li>
                        <li class="{{ $__r('backoffice.attributepost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.attributepost.index') }}"><i class="material-icons">chevron_right</i><span>Atributos Blog</span></a></li>
                        <li class="{{ $__r('backoffice.tagpost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.tagpost.index') }}"><i class="material-icons">chevron_right</i><span>Etiquetas Blog</span></a></li>
                        <li class="{{ $__r('backoffice.commentpost.*') ? 'active' : '' }}"><a href="{{ route('backoffice.commentpost.index') }}"><i class="material-icons">chevron_right</i><span>Comentarios Blog</span></a></li>
                        <li class="{{ $__r('backoffice.glossary.*') ? 'active' : '' }}"><a href="{{ route('backoffice.glossary.index') }}"><i class="material-icons">import_contacts</i><span>Glosario Inmobiliario</span></a></li>
                        <li class="{{ $__r('backoffice.typeglossary.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeglossary.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Glosario</span></a></li>
                        <li class="{{ $__r('backoffice.faq.*') ? 'active' : '' }}"><a href="{{ route('backoffice.faq.index') }}"><i class="material-icons">help_outline</i><span>Preguntas Frecuentes</span></a></li>
                        <li class="{{ $__r('backoffice.socialnetwork.*') ? 'active' : '' }}"><a href="{{ route('backoffice.socialnetwork.index') }}"><i class="material-icons">share</i><span>Redes Sociales</span></a></li>
                    </ul>
                </div>
            </li>

            {{-- 3. CONTABILIDAD --}}
            <li class="cmi-nav-header">3 · Contabilidad</li>
            @php $__accActive = $__r('backoffice.contabilidad.*'); @endphp
            <li class="bold {{ $__accActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">account_balance_wallet</i>
                    <span class="menu-title">Contabilidad (PUC NIIF)</span>
                    <span class="cmi-nav-badge">PUC</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.contabilidad.index') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.index') }}"><i class="material-icons">dashboard</i><span>Panel Contable</span></a></li>
                        <li class="{{ $__r('backoffice.contabilidad.puc*') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.puc') }}"><i class="material-icons">account_tree</i><span>Plan Único de Cuentas (PUC)</span></a></li>
                        <li class="{{ $__r('backoffice.contabilidad.entries*') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.entries') }}"><i class="material-icons">menu_book</i><span>Libro Diario y Asientos</span></a></li>
                        <li class="{{ $__r('backoffice.contabilidad.vouchers*') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.vouchers') }}"><i class="material-icons">receipt_long</i><span>Facturas, CxC y Gastos CxP</span></a></li>
                        <li class="{{ $__r('backoffice.contabilidad.reports*') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.reports') }}"><i class="material-icons">assessment</i><span>Estados Financieros</span></a></li>
                    </ul>
                </div>
            </li>
            <li class="bold {{ $__r('backoffice.payment.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.payment.*') ? 'active' : '' }}" href="{{ route('backoffice.payment.index') }}">
                    <i class="material-icons">payment</i>
                    <span class="menu-title">Recaudos y Pagos</span>
                </a>
            </li>
            <li class="bold {{ $__r('backoffice.cashreceipt.*') ? 'active' : '' }}">
                <a class="waves-effect waves-green {{ $__r('backoffice.cashreceipt.*') ? 'active' : '' }}" href="{{ route('backoffice.cashreceipt.index') }}">
                    <i class="material-icons">receipt</i>
                    <span class="menu-title">Recibos de Caja</span>
                </a>
            </li>
            @php $__bankFinActive = $__r(['backoffice.paymentgateway.*', 'backoffice.bank.*', 'backoffice.commission.*', 'backoffice.typecommission.*', 'backoffice.currency.*', 'backoffice.typeperiod.*']); @endphp
            <li class="bold {{ $__bankFinActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">account_balance</i>
                    <span class="menu-title">Bancos, Pasarelas y Comis.</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.paymentgateway.*') ? 'active' : '' }}"><a href="{{ route('backoffice.paymentgateway.index') }}"><i class="material-icons">credit_card</i><span>Pasarelas Colombia</span></a></li>
                        <li class="{{ $__r('backoffice.bank.*') ? 'active' : '' }}"><a href="{{ route('backoffice.bank.index') }}"><i class="material-icons">account_balance</i><span>Bancos y Billeteras</span></a></li>
                        <li class="{{ $__r('backoffice.commission.*') ? 'active' : '' }}"><a href="{{ route('backoffice.commission.index') }}"><i class="material-icons">trending_up</i><span>Comisiones</span></a></li>
                        <li class="{{ $__r('backoffice.typecommission.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typecommission.index') }}"><i class="material-icons">chevron_right</i><span>Tipos de Comisión</span></a></li>
                        <li class="{{ $__r('backoffice.currency.*') ? 'active' : '' }}"><a href="{{ route('backoffice.currency.index') }}"><i class="material-icons">attach_money</i><span>Monedas</span></a></li>
                        <li class="{{ $__r('backoffice.typeperiod.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typeperiod.index') }}"><i class="material-icons">schedule</i><span>Tipos de Período</span></a></li>
                    </ul>
                </div>
            </li>

            {{-- 4. NÓMINA Y RECURSOS HUMANOS --}}
            <li class="cmi-nav-header">4 · Nómina</li>
            @php $__hrActive = $__r('backoffice.rrhh.*'); @endphp
            <li class="bold {{ $__hrActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">payments</i>
                    <span class="menu-title">Nómina y RRHH 2026</span>
                    <span class="cmi-nav-badge">2466</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.rrhh.index') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.index') }}"><i class="material-icons">dashboard</i><span>Panel Nómina (Cartilla 2026)</span></a></li>
                        <li class="{{ $__r('backoffice.rrhh.contracts*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.contracts') }}"><i class="material-icons">assignment</i><span>Contratos (8 Clases)</span></a></li>
                        <li class="{{ $__r('backoffice.rrhh.payrolls*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.payrolls') }}"><i class="material-icons">payments</i><span>Liquidación Nómina y Costos</span></a></li>
                        <li class="{{ $__r('backoffice.rrhh.leaves*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.leaves') }}"><i class="material-icons">event_available</i><span>Licencias Remuneradas</span></a></li>
                        <li class="{{ $__r('backoffice.rrhh.disciplinary*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.disciplinary') }}"><i class="material-icons">gavel</i><span>Disciplinarios (Art. 115)</span></a></li>
                        <li class="{{ $__r('backoffice.rrhh.regulations*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.regulations') }}"><i class="material-icons">menu_book</i><span>Reglamento de Trabajo (RIT)</span></a></li>
                        <li class="{{ $__r('backoffice.rrhh.simulator*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.simulator') }}"><i class="material-icons">calculate</i><span>Simulador Costos y SENA</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__teamActive = $__r(['backoffice.user.*', 'backoffice.position.*', 'backoffice.speciality.*', 'backoffice.gender.*']); @endphp
            <li class="bold {{ $__teamActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">group</i>
                    <span class="menu-title">Personal, Carnets y Cargos</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r(['backoffice.user.index', 'backoffice.user.create', 'backoffice.user.edit', 'backoffice.user.show']) ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Usuarios y Agentes</span></a></li>
                        <li class="{{ $__r(['backoffice.user.carnets_studio', 'backoffice.user.carnets']) ? 'active' : '' }}"><a href="{{ route('backoffice.user.carnets_studio') }}"><i class="material-icons">badge</i><span>Carnets Corporativos</span></a></li>
                        <li class="{{ $__r('backoffice.position.*') ? 'active' : '' }}"><a href="{{ Route::has('backoffice.position.index') ? route('backoffice.position.index') : url('/administracion/position') }}"><i class="material-icons">work</i><span>Cargos</span></a></li>
                        <li class="{{ $__r('backoffice.speciality.*') ? 'active' : '' }}"><a href="{{ route('backoffice.speciality.index') }}"><i class="material-icons">school</i><span>Especialidades</span></a></li>
                        <li class="{{ $__r('backoffice.gender.*') ? 'active' : '' }}"><a href="{{ route('backoffice.gender.index') }}"><i class="material-icons">wc</i><span>Géneros</span></a></li>
                    </ul>
                </div>
            </li>

            {{-- 5. SISTEMAS --}}
            <li class="cmi-nav-header">5 · Sistemas</li>
            @php $__sysActive = $__r('backoffice.sistemas.*'); @endphp
            <li class="bold {{ $__sysActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">memory</i>
                    <span class="menu-title">Sistemas y Auditoría TI</span>
                    <span class="cmi-nav-badge">TI</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.sistemas.index') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.index') }}"><i class="material-icons">dns</i><span>Salud e Infraestructura</span></a></li>
                        <li class="{{ $__r('backoffice.sistemas.assets*') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.assets') }}"><i class="material-icons">devices</i><span>Activos TI, Licencias y SSL</span></a></li>
                        <li class="{{ $__r('backoffice.sistemas.tickets*') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.tickets') }}"><i class="material-icons">support_agent</i><span>Mesa de Ayuda TI</span></a></li>
                        <li class="{{ $__r('backoffice.sistemas.audit*') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.audit') }}"><i class="material-icons">security</i><span>Auditoría y Logs</span></a></li>
                        <li class="{{ $__r('backoffice.sistemas.settings*') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.settings') }}"><i class="material-icons">tune</i><span>Parámetros Globales (2020–2026)</span></a></li>
                        <li class="{{ $__r('backoffice.sistemas.variables*') ? 'active' : '' }}"><a href="{{ route('backoffice.sistemas.variables') }}"><i class="material-icons">code</i><span>Variables Dinámicas (Multi-Módulo)</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__secActive = $__r(['backoffice.role.*', 'backoffice.permission.*']); @endphp
            <li class="bold {{ $__secActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">security</i>
                    <span class="menu-title">Seguridad, Roles y Permisos</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.role.*') ? 'active' : '' }}"><a href="{{ route('backoffice.role.index') }}"><i class="material-icons">security</i><span>Roles</span></a></li>
                        <li class="{{ $__r('backoffice.permission.*') ? 'active' : '' }}"><a href="{{ route('backoffice.permission.index') }}"><i class="material-icons">verified_user</i><span>Permisos</span></a></li>
                    </ul>
                </div>
            </li>
            @php $__geoActive = $__r(['backoffice.country.*', 'backoffice.state.*', 'backoffice.city.*', 'backoffice.inspection.*', 'backoffice.neighborhood.*', 'backoffice.typedirection.*']); @endphp
            <li class="bold {{ $__geoActive ? 'active' : '' }}">
                <a class="collapsible-header waves-effect waves-green" href="javascript:void(0);">
                    <i class="material-icons">map</i>
                    <span class="menu-title">Maestros y Geografía</span>
                </a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li class="{{ $__r('backoffice.country.*') ? 'active' : '' }}"><a href="{{ route('backoffice.country.index') }}"><i class="material-icons">flag</i><span>Países</span></a></li>
                        <li class="{{ $__r('backoffice.state.*') ? 'active' : '' }}"><a href="{{ route('backoffice.state.index') }}"><i class="material-icons">map</i><span>Departamentos</span></a></li>
                        <li class="{{ $__r('backoffice.city.*') ? 'active' : '' }}"><a href="{{ route('backoffice.city.index') }}"><i class="material-icons">location_city</i><span>Ciudades / Municipios</span></a></li>
                        <li class="{{ $__r('backoffice.inspection.*') ? 'active' : '' }}"><a href="{{ route('backoffice.inspection.index') }}"><i class="material-icons">chevron_right</i><span>Corregimientos</span></a></li>
                        <li class="{{ $__r('backoffice.neighborhood.*') ? 'active' : '' }}"><a href="{{ route('backoffice.neighborhood.index') }}"><i class="material-icons">explore</i><span>Barrios / Sectores</span></a></li>
                        <li class="{{ $__r('backoffice.typedirection.*') ? 'active' : '' }}"><a href="{{ route('backoffice.typedirection.index') }}"><i class="material-icons">location_searching</i><span>Tipos de Dirección</span></a></li>
                    </ul>
                </div>
            </li>
            <li class="bold">
                <a class="waves-effect waves-green" href="{{ route('backoffice.barcodes.regenerate') }}">
                    <i class="material-icons">qr_code_scanner</i>
                    <span class="menu-title">Regenerar Códigos Barras</span>
                </a>
            </li>
            <li class="bold">
                <a class="waves-effect waves-green" href="{{ url('/depurar') }}">
                    <i class="material-icons">cached</i>
                    <span class="menu-title">Depurar Caché</span>
                </a>
            </li>
            <li class="bold">
                <a class="waves-effect waves-green" href="{{ url('/') }}" target="_blank">
                    <i class="material-icons">public</i>
                    <span class="menu-title">Abrir Sitio Web</span>
                </a>
            </li>

        {{-- ==================== SECRETARIO ==================== --}}
        @elseif($__isSecretario)
            <li class="cmi-nav-header is-first">1 · Gerencia</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}"><a href="{{ route('backoffice.administracion.show') }}"><i class="material-icons">dashboard</i><span>Dashboard</span></a></li>
            <li class="bold {{ $__r('backoffice.agenda.*') ? 'active' : '' }}"><a href="{{ route('backoffice.agenda.index') }}"><i class="material-icons">event</i><span>Agenda de Visitas y Citas</span></a></li>
            <li class="bold {{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.documentos.index') }}"><i class="material-icons">description</i><span>Modelos Dinámicos</span></a></li>
            <li class="bold {{ $__r('backoffice.juridica.contrataciones.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index') }}"><i class="material-icons">gavel</i><span>Contrataciones</span></a></li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">inbox</i><span>Mis Notificaciones</span></a></li>
            <li class="cmi-nav-header">2 · Administración</li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}"><a href="{{ route('backoffice.property.index') }}"><i class="material-icons">location_city</i><span>Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.novedades.*') ? 'active' : '' }}"><a href="{{ route('backoffice.novedades.index') }}"><i class="material-icons">assignment_late</i><span>Novedades de Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.review.*') ? 'active' : '' }}"><a href="{{ route('backoffice.review.index') }}"><i class="material-icons">star_rate</i><span>Reseñas y Testimonios</span></a></li>
            <li class="bold {{ $__r('backoffice.notification.index') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.index') }}"><i class="material-icons">notifications_active</i><span>Gestionar Notificaciones</span></a></li>
            <li class="bold {{ $__r('backoffice.popup_banner.*') ? 'active' : '' }}"><a href="{{ route('backoffice.popup_banner.index') }}"><i class="material-icons">announcement</i><span>Ventana Emergente</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual Operativo 3D</span></a></li>
            <li class="cmi-nav-header">3 · Contabilidad</li>
            <li class="bold {{ $__r('backoffice.contabilidad.*') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.index') }}"><i class="material-icons">account_balance_wallet</i><span>Contabilidad (PUC)</span></a></li>
            <li class="cmi-nav-header">4 · Nómina</li>
            <li class="bold {{ $__r('backoffice.rrhh.*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.index') }}"><i class="material-icons">badge</i><span>Nómina y RRHH 2026</span></a></li>
            <li class="bold {{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Usuarios y Clientes</span></a></li>

        {{-- ==================== AGENTE ==================== --}}
        @elseif($__isAgente)
            <li class="cmi-nav-header is-first">1 · Gerencia</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}"><a href="{{ route('backoffice.administracion.show') }}"><i class="material-icons">dashboard</i><span>Panel Principal</span></a></li>
            <li class="bold {{ $__r('backoffice.agenda.*') ? 'active' : '' }}"><a href="{{ route('backoffice.agenda.index') }}"><i class="material-icons">event</i><span>Agenda de Visitas y Citas</span></a></li>
            <li class="bold {{ $__r('backoffice.juridica.documentos.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.documentos.index') }}"><i class="material-icons">description</i><span>Modelos Dinámicos</span></a></li>
            <li class="bold {{ $__r('backoffice.juridica.contrataciones.*') ? 'active' : '' }}"><a href="{{ route('backoffice.juridica.contrataciones.index') }}"><i class="material-icons">gavel</i><span>Contrataciones</span></a></li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">notifications_active</i><span>Mis Notificaciones</span></a></li>
            <li class="cmi-nav-header">2 · Administración</li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}"><a href="{{ route('backoffice.property.index') }}"><i class="material-icons">location_city</i><span>Mis Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.novedades.*') ? 'active' : '' }}"><a href="{{ route('backoffice.novedades.index') }}"><i class="material-icons">assignment_late</i><span>Novedades de Inmuebles</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.catalogo.arriendos') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Revista 3D Arriendos</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.catalogo.ventas') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Revista 3D Ventas</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" target="_blank"><i class="material-icons">account_balance</i><span>Catálogo 3D Entidades</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual 3D Inmuebles</span></a></li>
            <li class="cmi-nav-header">3 · Contabilidad</li>
            <li class="bold {{ $__r('backoffice.contabilidad.*') ? 'active' : '' }}"><a href="{{ route('backoffice.contabilidad.index') }}"><i class="material-icons">account_balance_wallet</i><span>Contabilidad (PUC)</span></a></li>
            <li class="cmi-nav-header">4 · Nómina</li>
            <li class="bold {{ $__r('backoffice.rrhh.*') ? 'active' : '' }}"><a href="{{ route('backoffice.rrhh.index') }}"><i class="material-icons">badge</i><span>Nómina y RRHH 2026</span></a></li>
            <li class="bold {{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.index') }}"><i class="material-icons">face</i><span>Propietarios y Clientes</span></a></li>

        {{-- ==================== OTROS ROLES ==================== --}}
        @else
            <li class="cmi-nav-header is-first">Mi Portal</li>
            <li class="bold {{ $__r('backoffice.administracion.*') ? 'active' : '' }}"><a href="{{ route('backoffice.administracion.show') }}"><i class="material-icons">dashboard</i><span>Panel Principal</span></a></li>
            <li class="bold {{ $__r('backoffice.property.*') ? 'active' : '' }}"><a href="{{ route('backoffice.property.index') }}"><i class="material-icons">location_city</i><span>Inmuebles</span></a></li>
            <li class="bold {{ $__r('backoffice.notification.inbox') ? 'active' : '' }}"><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">notifications_active</i><span>Mis Notificaciones</span></a></li>
            <li class="bold {{ $__r('backoffice.user.*') ? 'active' : '' }}"><a href="{{ route('backoffice.user.profile') }}"><i class="material-icons">person</i><span>Mi Perfil</span></a></li>
            <li class="bold"><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i><span>Manual Operativo 3D</span></a></li>
        @endif
    </ul>
    <div class="navigation-background"></div>
</aside>
<div id="cmiMobileBackdrop" class="cmi-mobile-backdrop" aria-hidden="true"></div>

<script>
(function () {
    // 1. Controlador profesional y 100% estable del menú responsivo móvil/tablet (<= 992px)
    var openBtn = document.getElementById('cmiMobileMenuBtn');
    var closeBtn = document.getElementById('cmiMobileMenuClose');
    var backdrop = document.getElementById('cmiMobileBackdrop');
    var nav = document.getElementById('slide-out');
    var body = document.body;

    function openMobileMenu() {
        if (window.innerWidth > 992) return;
        body.classList.add('cmi-mobile-nav-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
        // Evitar overlay duplicado si Materialize intentó abrir el suyo
        document.querySelectorAll('.sidenav-overlay').forEach(function (ov) {
            ov.style.display = 'none';
        });
    }

    function closeMobileMenu() {
        body.classList.remove('cmi-mobile-nav-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
    }

    if (openBtn) {
        openBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (body.classList.contains('cmi-mobile-nav-open')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            closeMobileMenu();
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', closeMobileMenu);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && body.classList.contains('cmi-mobile-nav-open')) {
            closeMobileMenu();
        }
    });

    if (nav) {
        nav.addEventListener('click', function (e) {
            var a = e.target.closest('a[href]');
            if (!a) return;
            var href = a.getAttribute('href') || '';
            if (href && href !== '#' && href.indexOf('javascript:') !== 0 && !a.classList.contains('collapsible-header')) {
                closeMobileMenu();
            }
        });
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) {
            closeMobileMenu();
            // Resetear cualquier transform inline que Materialize M.Sidenav haya aplicado al cambiar de tamaño
            if (nav) nav.style.transform = '';
        }
    });

    // 2. Filtro instantáneo de módulos y áreas (insensible a tildes)
    var input = document.getElementById('cmiSidebarFilter');
    if (!input || !nav) return;

    function norm(str) {
        return (str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }

    input.addEventListener('input', function () {
        var q = norm(this.value);
        var topItems = Array.prototype.slice.call(nav.querySelectorAll(':scope > li'));
        var currentHeader = null;
        var currentHeaderNorm = '';
        var headerVisibleMap = [];

        topItems.forEach(function (li) {
            if (li.classList.contains('cmi-side-filter-wrap') || li.classList.contains('cmi-mobile-drawer-head')) return;
            if (li.classList.contains('cmi-nav-header')) {
                currentHeader = li;
                currentHeaderNorm = norm(li.textContent);
                headerVisibleMap.push({ el: li, show: q === '' });
                return;
            }
            var areaMatches = q !== '' && currentHeaderNorm.indexOf(q) !== -1;
            var body = li.querySelector('.collapsible-body');
            var itemVisible = false;

            if (!body) {
                var txt = norm(li.textContent);
                itemVisible = !q || areaMatches || txt.indexOf(q) !== -1;
                li.style.display = itemVisible ? '' : 'none';
            } else {
                var subItems = body.querySelectorAll('li');
                var anyMatch = false;
                var hdrEl = li.querySelector('.collapsible-header');
                var headerTxt = norm(hdrEl ? hdrEl.textContent : '');
                var headerMatches = q !== '' && (areaMatches || headerTxt.indexOf(q) !== -1);

                subItems.forEach(function (sub) {
                    var match = !q || headerMatches || norm(sub.textContent).indexOf(q) !== -1;
                    sub.style.display = match ? '' : 'none';
                    if (match) anyMatch = true;
                });

                itemVisible = !q || anyMatch;
                li.style.display = itemVisible ? '' : 'none';
                if (q !== '' && anyMatch) {
                    li.classList.add('active');
                    body.style.display = 'block';
                } else if (q === '') {
                    body.style.display = '';
                }
            }

            if (itemVisible && headerVisibleMap.length > 0) {
                headerVisibleMap[headerVisibleMap.length - 1].show = true;
            }
        });

        headerVisibleMap.forEach(function (entry) {
            entry.el.style.display = entry.show ? '' : 'none';
        });
    });
})();
</script>
@endif
