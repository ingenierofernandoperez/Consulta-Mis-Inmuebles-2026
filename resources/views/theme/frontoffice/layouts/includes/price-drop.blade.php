@php
    $rentaCategories = collect($renta_properties ?? [])
        ->map(function ($p) {
            return trim((string) optional($p->category)->name);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $rentaCities = collect($renta_properties ?? [])
        ->map(function ($p) {
            return trim((string) optional($p->city)->city_name);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $saleCategories = collect($sale_properties ?? [])
        ->map(function ($p) {
            return trim((string) optional($p->category)->name);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $saleCities = collect($sale_properties ?? [])
        ->map(function ($p) {
            return trim((string) optional($p->city)->city_name);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $homeInitialLimit = 12;
@endphp

<section id="price-drop" class="cmi-showcase-wrapper">

    {{-- ==================== SECCIÓN 1: INMUEBLES EN ARRIENDO ==================== --}}
    <div id="seccion-arriendos" class="cmi-band cmi-band-soft" data-cmi-section="arriendos" data-initial-limit="{{ $homeInitialLimit }}">
        <div class="cmi-fluid">
            <div class="cmi-sec-header">
                <div class="cmi-sec-title-group">
                    <div class="cmi-sec-badge"><i class="fa fa-key"></i></div>
                    <div>
                        <div class="cmi-sec-heading-row">
                            <h2>Inmuebles en Arriendo</h2>
                            <span class="cmi-sec-count" data-section-count>{{ ($renta_properties ?? collect())->count() }} disponibles</span>
                        </div>
                        <p class="cmi-sec-sub">Casas, apartamentos, locales y bodegas verificadas listas para habitar.</p>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" target="_blank" rel="noopener" class="cmi-sec-link cmi-sec-link-dark"
                        style="background:linear-gradient(135deg,#0f2d1d,#1b5e20);color:#ffffff !important;border-color:#1b5e20;">
                        <i class="fa fa-book"></i> Revista 3D Arriendos
                    </a>
                    <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-sec-link">
                        Ver todos los arriendos <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            @if(isset($renta_properties) && $renta_properties->isNotEmpty())
                <div class="cmi-filter-toolbar">
                    <div class="cmi-filter-pills" role="tablist" aria-label="Filtrar arriendos por categoría">
                        <button type="button" class="cmi-pill active" data-filter-cat="">Todos</button>
                        @foreach($rentaCategories->take(8) as $catName)
                            <button type="button" class="cmi-pill" data-filter-cat="{{ mb_strtolower($catName, 'UTF-8') }}">
                                {{ $catName }}
                            </button>
                        @endforeach
                    </div>
                    <div class="cmi-filter-controls">
                        @if($rentaCities->count() > 1)
                            <div class="cmi-select-wrap">
                                <select class="cmi-ctrl-select cmi-native-select" data-filter-city aria-label="Filtrar arriendos por ciudad">
                                    <option value="">Todas las ciudades</option>
                                    @foreach($rentaCities as $cityName)
                                        <option value="{{ mb_strtolower($cityName, 'UTF-8') }}">{{ $cityName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="cmi-select-wrap">
                            <select class="cmi-ctrl-select cmi-native-select" data-filter-sort aria-label="Ordenar arriendos">
                                <option value="newest">Más recientes</option>
                                <option value="price-asc">Menor precio</option>
                                <option value="price-desc">Mayor precio</option>
                                <option value="area-desc">Mayor área</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="cmi-pgrid-4" data-section-grid>
                    @foreach ($renta_properties as $idx => $inmueble)
                        @include('theme.frontoffice.layouts.includes.property-card', [
                            'inmueble' => $inmueble,
                            'priceMode' => 'rental',
                            'extraClass' => $idx >= $homeInitialLimit ? 'cmi-collapsed-item' : '',
                        ])
                    @endforeach
                </div>

                <div class="cmi-empty-state" data-section-empty style="display:none; margin-top: 20px;">
                    <i class="fa fa-search"></i>
                    <h4>No encontramos arriendos con ese filtro</h4>
                    <p>Prueba seleccionando otra categoría o ciudad para ver todas las opciones disponibles.</p>
                    <button type="button" class="cmi-btn-outline" data-section-reset>
                        <i class="fa fa-refresh"></i> Mostrar todos los arriendos
                    </button>
                </div>

                @if($renta_properties->count() > $homeInitialLimit)
                    <div class="cmi-load-more-wrap" data-section-more-wrap>
                        <button type="button" class="cmi-btn-load-more" data-section-toggle
                            data-label-more="Mostrar todos los arriendos (+{{ $renta_properties->count() - $homeInitialLimit }} más)"
                            data-label-less="Mostrar menos arriendos">
                            <i class="fa fa-plus-circle"></i>
                            <span>Mostrar todos los arriendos (+{{ $renta_properties->count() - $homeInitialLimit }} más)</span>
                        </button>
                        <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-btn-outline">
                            Ir al catálogo completo <i class="fa fa-external-link"></i>
                        </a>
                    </div>
                @endif
            @else
                <div class="cmi-empty-state">
                    <i class="fa fa-home"></i>
                    <h4>Próximamente nuevos inmuebles en arriendo</h4>
                    <p>Contáctanos por WhatsApp y te ayudamos a encontrar la propiedad ideal.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- ==================== CTA INTERMEDIO FULL-ANCHO ==================== --}}
    @include('theme.frontoffice.layouts.includes.advertising')

    {{-- ==================== SECCIÓN 2: INMUEBLES EN VENTA ==================== --}}
    <div id="seccion-ventas" class="cmi-band cmi-band-white" data-cmi-section="ventas" data-initial-limit="{{ $homeInitialLimit }}">
        <div class="cmi-fluid">
            <div class="cmi-sec-header">
                <div class="cmi-sec-title-group">
                    <div class="cmi-sec-badge cmi-sec-badge-gold"><i class="fa fa-home"></i></div>
                    <div>
                        <div class="cmi-sec-heading-row">
                            <h2>Inmuebles en Venta</h2>
                            <span class="cmi-sec-count" data-section-count>{{ ($sale_properties ?? collect())->count() }} disponibles</span>
                        </div>
                        <p class="cmi-sec-sub">Inversión segura en vivienda, lotes, fincas y propiedades comerciales con respaldo inmobiliario.</p>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" target="_blank" rel="noopener" class="cmi-sec-link cmi-sec-link-dark"
                        style="background:linear-gradient(135deg,#0e3a52,#1b5e20);color:#ffffff !important;border-color:#1b5e20;">
                        <i class="fa fa-book"></i> Revista 3D Ventas
                    </a>
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-sec-link">
                        Ver todas las ventas <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            @if(isset($sale_properties) && $sale_properties->isNotEmpty())
                <div class="cmi-filter-toolbar">
                    <div class="cmi-filter-pills" role="tablist" aria-label="Filtrar ventas por categoría">
                        <button type="button" class="cmi-pill active" data-filter-cat="">Todos</button>
                        @foreach($saleCategories->take(8) as $catName)
                            <button type="button" class="cmi-pill" data-filter-cat="{{ mb_strtolower($catName, 'UTF-8') }}">
                                {{ $catName }}
                            </button>
                        @endforeach
                    </div>
                    <div class="cmi-filter-controls">
                        @if($saleCities->count() > 1)
                            <div class="cmi-select-wrap">
                                <select class="cmi-ctrl-select cmi-native-select" data-filter-city aria-label="Filtrar ventas por ciudad">
                                    <option value="">Todas las ciudades</option>
                                    @foreach($saleCities as $cityName)
                                        <option value="{{ mb_strtolower($cityName, 'UTF-8') }}">{{ $cityName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="cmi-select-wrap">
                            <select class="cmi-ctrl-select cmi-native-select" data-filter-sort aria-label="Ordenar ventas">
                                <option value="newest">Más recientes</option>
                                <option value="price-asc">Menor precio</option>
                                <option value="price-desc">Mayor precio</option>
                                <option value="area-desc">Mayor área</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="cmi-pgrid-4" data-section-grid>
                    @foreach ($sale_properties as $idx => $inmueble)
                        @include('theme.frontoffice.layouts.includes.property-card', [
                            'inmueble' => $inmueble,
                            'priceMode' => 'sale',
                            'extraClass' => $idx >= $homeInitialLimit ? 'cmi-collapsed-item' : '',
                        ])
                    @endforeach
                </div>

                <div class="cmi-empty-state" data-section-empty style="display:none; margin-top: 20px;">
                    <i class="fa fa-search"></i>
                    <h4>No encontramos inmuebles en venta con ese filtro</h4>
                    <p>Cambia la categoría o ciudad para descubrir todas las oportunidades de compra.</p>
                    <button type="button" class="cmi-btn-outline" data-section-reset>
                        <i class="fa fa-refresh"></i> Mostrar todas las ventas
                    </button>
                </div>

                @if($sale_properties->count() > $homeInitialLimit)
                    <div class="cmi-load-more-wrap" data-section-more-wrap>
                        <button type="button" class="cmi-btn-load-more" data-section-toggle
                            data-label-more="Mostrar todas las ventas (+{{ $sale_properties->count() - $homeInitialLimit }} más)"
                            data-label-less="Mostrar menos ventas">
                            <i class="fa fa-plus-circle"></i>
                            <span>Mostrar todas las ventas (+{{ $sale_properties->count() - $homeInitialLimit }} más)</span>
                        </button>
                        <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-btn-outline">
                            Ir al catálogo completo <i class="fa fa-external-link"></i>
                        </a>
                    </div>
                @endif
            @else
                <div class="cmi-empty-state">
                    <i class="fa fa-building"></i>
                    <h4>Próximamente nuevos inmuebles en venta</h4>
                    <p>Escríbenos y nuestro equipo comercial te presentará opciones según tu presupuesto.</p>
                </div>
            @endif

            {{-- Buscador Google Custom Search conservado --}}
            <div class="cmi-gcse-card">
                <div class="cmi-gcse-label"><i class="fa fa-google"></i> Búsqueda rápida en todo el portal</div>
                <script async src="https://cse.google.com/cse.js?cx=partner-pub-2525109382075091:3728696836"></script>
                <div class="gcse-search"></div>
            </div>
        </div>
    </div>
</section>
