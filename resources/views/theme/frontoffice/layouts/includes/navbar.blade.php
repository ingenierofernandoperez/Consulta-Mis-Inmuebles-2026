@php
    // Garantiza SIEMPRE el listado completo de todos los servicios activos en TODAS las páginas
    // (sin verse truncado jamás por paginadores como paginate(4) en /servicios ni ausente en auth/detalles)
    $menuServices = (isset($navServices) && $navServices instanceof \Illuminate\Support\Collection)
        ? $navServices
        : collect();

    if ($menuServices->isEmpty()) {
        try {
            $menuServices = \App\Models\Service::with('type_service')
                ->where('active', 'Si')
                ->orderBy('name', 'ASC')
                ->get();
        } catch (\Throwable $e) {
            try {
                $menuServices = \App\Models\Service::where('active', 'Si')
                    ->orderBy('name', 'ASC')
                    ->get();
            } catch (\Throwable $e2) {
                $menuServices = collect();
            }
        }
    }

    $counts = (isset($navCounts) && is_array($navCounts))
        ? $navCounts
        : ['all' => 0, 'sale' => 0, 'rent' => 0, 'services' => $menuServices->count()];

    $isHome = request()->is('/');
    $isAbout = request()->is('nosotros*');
    $isProps = request()->is('inmuebles*') || request()->is('detalle-de-inmueble*') || request()->is('consulta-de-inmuebles*') || request()->is('catalogo/arriendos*') || request()->is('catalogo/ventas*');
    $isServices = request()->is('servicios*') || request()->is('detalle-de-servicio*') || request()->is('catalogo/servicio*');
    $isNews = request()->is('noticias*') || request()->is('detalle-de-noticia*') || request()->is('blog*');
    $isContact = request()->is('contactanos*');
    $isPayments = request()->is('pagos*');

    $pickServiceIcon = function ($name) {
        $n = \Illuminate\Support\Str::lower((string) $name);
        if (str_contains($n, 'avalú') || str_contains($n, 'avalu')) return 'fa-certificate';
        if (str_contains($n, 'arriend') || str_contains($n, 'admin')) return 'fa-key';
        if (str_contains($n, 'vent') || str_contains($n, 'compra') || str_contains($n, 'inmueble')) return 'fa-home';
        if (str_contains($n, 'juríd') || str_contains($n, 'jurid') || str_contains($n, 'legal') || str_contains($n, 'estudio')) return 'fa-balance-scale';
        if (str_contains($n, 'horizontal') || str_contains($n, 'propiedad') || str_contains($n, 'edificio')) return 'fa-building-o';
        if (str_contains($n, 'crédit') || str_contains($n, 'credit') || str_contains($n, 'financ') || str_contains($n, 'hipotec')) return 'fa-line-chart';
        if (str_contains($n, 'seguro') || str_contains($n, 'póliza') || str_contains($n, 'poliza')) return 'fa-shield';
        if (str_contains($n, 'foto') || str_contains($n, 'video') || str_contains($n, 'marketing') || str_contains($n, 'dron')) return 'fa-camera';
        if (str_contains($n, 'pintor') || str_contains($n, 'pintura')) return 'fa-paint-brush';
        if (str_contains($n, 'capacitac') || str_contains($n, 'curso') || str_contains($n, 'diplomado')) return 'fa-graduation-cap';
        if (str_contains($n, 'manten') || str_contains($n, 'remodel') || str_contains($n, 'obra')) return 'fa-wrench';
        return 'fa-briefcase';
    };

    $has3dArriendos = \Illuminate\Support\Facades\Route::has('frontoffice.catalogo.arriendos');
    $has3dVentas = \Illuminate\Support\Facades\Route::has('frontoffice.catalogo.ventas');
    $has3dServicios = \Illuminate\Support\Facades\Route::has('frontoffice.catalogo.servicios');
@endphp

<nav class="collapse navbar-collapse bs-navbar-collapse navbar-right" role="navigation" aria-label="Menú principal">
    <ul class="nav navbar-nav cmi-main-nav">
        <li class="{{ $isHome ? 'active' : '' }}">
            <a href="{{ url('/') }}">
                <i class="fa fa-home cmi-nav-ico" aria-hidden="true"></i>
                <span>Inicio</span>
            </a>
        </li>

        <li class="{{ $isAbout ? 'active' : '' }}">
            <a href="{{ url('nosotros') }}">
                <i class="fa fa-users cmi-nav-ico" aria-hidden="true"></i>
                <span>Nosotros</span>
            </a>
        </li>

        {{-- INMUEBLES MEGA-DROPDOWN --}}
        <li class="has-child cmi-has-dd {{ $isProps ? 'active' : '' }}">
            <a href="{{ url('inmuebles') }}" class="cmi-dd-trigger" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-building cmi-nav-ico" aria-hidden="true"></i>
                <span>Inmuebles</span>
                <i class="fa fa-chevron-down cmi-nav-caret" aria-hidden="true"></i>
            </a>
            <div class="cmi-dropdown is-props" role="menu">
                <div class="cmi-dd-head">
                    <span class="cmi-dd-head-title"><i class="fa fa-home"></i> Portafolio Inmobiliario</span>
                </div>
                <div class="cmi-dd-list">
                    <a href="{{ url('inmuebles-en-venta') }}" class="cmi-dd-item {{ request()->is('inmuebles-en-venta*') ? 'is-current' : '' }}">
                        <span class="cmi-dd-ico"><i class="fa fa-tag"></i></span>
                        <span class="cmi-dd-text">
                            <strong>En Venta</strong>
                            <small>Casas, apartamentos, lotes y fincas</small>
                        </span>
                        @if(($counts['sale'] ?? 0) > 0)
                            <span class="cmi-dd-count">{{ $counts['sale'] }}</span>
                        @endif
                    </a>
                    <a href="{{ url('inmuebles-en-arriendo') }}" class="cmi-dd-item {{ request()->is('inmuebles-en-arriendo*') ? 'is-current' : '' }}">
                        <span class="cmi-dd-ico"><i class="fa fa-key"></i></span>
                        <span class="cmi-dd-text">
                            <strong>En Arriendo</strong>
                            <small>Residenciales y comerciales verificados</small>
                        </span>
                        @if(($counts['rent'] ?? 0) > 0)
                            <span class="cmi-dd-count">{{ $counts['rent'] }}</span>
                        @endif
                    </a>
                    <a href="{{ url('inmuebles') }}" class="cmi-dd-item {{ request()->is('inmuebles') ? 'is-current' : '' }}">
                        <span class="cmi-dd-ico is-gold"><i class="fa fa-th-large"></i></span>
                        <span class="cmi-dd-text">
                            <strong>Todos los Inmuebles</strong>
                            <small>Incluye modalidad dual Vendo y Arriendo</small>
                        </span>
                        @if(($counts['all'] ?? 0) > 0)
                            <span class="cmi-dd-count">{{ $counts['all'] }}</span>
                        @endif
                    </a>
                </div>
                @if($has3dVentas || $has3dArriendos)
                    <div class="cmi-dd-footer">
                        @if($has3dArriendos)
                            <a href="{{ route('frontoffice.catalogo.arriendos') }}" class="cmi-dd-foot-link is-3d">
                                <i class="fa fa-book"></i> Revista 3D Arriendos
                            </a>
                        @endif
                        @if($has3dVentas)
                            <a href="{{ route('frontoffice.catalogo.ventas') }}" class="cmi-dd-foot-link is-primary">
                                <i class="fa fa-book"></i> Revista 3D Ventas
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </li>

        {{-- SERVICIOS MEGA-DROPDOWN (TODOS LOS SERVICIOS ACTIVOS EN TODAS LAS PÁGINAS) --}}
        <li class="has-child cmi-has-dd {{ $isServices ? 'active' : '' }}">
            <a href="{{ url('servicios') }}" class="cmi-dd-trigger" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-cogs cmi-nav-ico" aria-hidden="true"></i>
                <span>Servicios</span>
                @if($menuServices->count() > 0)
                    <span class="cmi-nav-badge">{{ $menuServices->count() }}</span>
                @endif
                <i class="fa fa-chevron-down cmi-nav-caret" aria-hidden="true"></i>
            </a>
            <div class="cmi-dropdown is-services" role="menu">
                <div class="cmi-dd-head">
                    <span class="cmi-dd-head-title">
                        <i class="fa fa-star"></i> Nuestros Servicios ({{ $menuServices->count() }})
                    </span>
                    @if($menuServices->count() >= 5)
                        <div class="cmi-dd-search">
                            <i class="fa fa-search" aria-hidden="true"></i>
                            <input type="text" id="cmiNavSvcSearch" placeholder="Filtrar servicio..." autocomplete="off" aria-label="Filtrar servicios">
                        </div>
                    @endif
                </div>

                <div class="cmi-dd-grid-2" id="cmiNavSvcList">
                    @foreach ($menuServices as $navService)
                        @php
                            $svcSlug = $navService->slug ?? $navService->id;
                            $svcType = optional($navService->type_service)->name;
                            $svcIsCurrent = request()->is('detalle-de-servicio/' . $svcSlug);
                            $svcIcon = $pickServiceIcon($navService->name);
                        @endphp
                        <a href="{{ url('detalle-de-servicio/' . $svcSlug) }}"
                           class="cmi-dd-item {{ $svcIsCurrent ? 'is-current' : '' }}"
                           data-svc-name="{{ \Illuminate\Support\Str::lower($navService->name . ' ' . ($svcType ?? '')) }}">
                            <span class="cmi-dd-ico"><i class="fa {{ $svcIcon }}" aria-hidden="true"></i></span>
                            <span class="cmi-dd-text">
                                <strong>{{ $navService->name }}</strong>
                                @if($svcType && strcasecmp($svcType, $navService->name) !== 0)
                                    <small>{{ $svcType }}</small>
                                @endif
                            </span>
                        </a>
                    @endforeach
                </div>
                <div class="cmi-dd-empty" id="cmiNavSvcEmpty">
                    No encontramos un servicio con ese término.
                </div>

                <div class="cmi-dd-footer">
                    <a href="{{ url('servicios') }}" class="cmi-dd-foot-link is-primary">
                        Ver todos los servicios <i class="fa fa-arrow-right"></i>
                    </a>
                    <a href="{{ url('cursos-y-capacitaciones') }}" class="cmi-dd-foot-link is-primary">
                        <i class="fa fa-graduation-cap"></i> Cursos y Capacitaciones
                    </a>
                    <a href="{{ url('entidades') }}" class="cmi-dd-foot-link is-3d">
                        <i class="fa fa-university"></i> Directorio de Entidades
                    </a>
                    @if(\Illuminate\Support\Facades\Route::has('frontoffice.catalogo.entidades'))
                        <a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" class="cmi-dd-foot-link is-3d">
                            <i class="fa fa-book"></i> Catálogo 3D Entidades
                        </a>
                    @endif
                    @if($has3dServicios)
                        <a href="{{ route('frontoffice.catalogo.servicios') }}" class="cmi-dd-foot-link is-3d">
                            <i class="fa fa-book"></i> Catálogo 3D de Servicios
                        </a>
                    @endif
                </div>
            </div>
        </li>

        <li class="{{ $isNews ? 'active' : '' }}">
            <a href="{{ url('noticias') }}">
                <i class="fa fa-newspaper-o cmi-nav-ico" aria-hidden="true"></i>
                <span>Noticias</span>
            </a>
        </li>

        <li class="{{ $isContact ? 'active' : '' }}">
            <a href="{{ url('contactanos') }}">
                <i class="fa fa-envelope cmi-nav-ico" aria-hidden="true"></i>
                <span>Contáctanos</span>
            </a>
        </li>

        <li class="cmi-nav-pagos {{ $isPayments ? 'active' : '' }}">
            <a href="{{ url('pagos') }}">
                <i class="fa fa-credit-card cmi-nav-ico" aria-hidden="true"></i>
                <span>Pagos</span>
            </a>
        </li>
    </ul>
</nav>
