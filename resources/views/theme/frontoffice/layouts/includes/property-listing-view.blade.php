@php
    $isPaginator = is_object($items) && method_exists($items, 'total');
    $itemsCollection = $isPaginator ? collect($items->items()) : collect($items ?? []);
    $totalCount = $isPaginator ? $items->total() : $itemsCollection->count();

    $listCategories = $itemsCollection
        ->map(function ($p) {
            return trim((string) optional($p->category)->name);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $listCities = $itemsCollection
        ->map(function ($p) {
            return trim((string) optional($p->city)->city_name);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $activeTab = $activeTab ?? 'all';
    $priceMode = $priceMode ?? 'auto';
    $selectedStatusId = request('status_id', $defaultStatusId ?? '');
    $selectedCategoryId = request('category_id', '');
    $selectedCityId = request('city_id', '');
    $selectedStateId = request('state_id', '');
    $selectedStratumId = request('stratum_id', '');
    $selectedSearch = request('search', request('code', ''));
    $defaultPhoto = url('properties/images/main_photo/image_default.png');
@endphp

<div class="cmi-listing-page">
    {{-- HERO FULL-ANCHO DEL LISTADO --}}
    <section class="cmi-list-hero">
        <div class="cmi-fluid">
            <div class="cmi-list-hero-inner">
                <div>
                    <nav class="cmi-breadcrumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>{{ $breadcrumbLabel ?? $pageHeading }}</span>
                    </nav>
                    <div class="cmi-list-title-row">
                        <h1>{{ $pageHeading }}</h1>
                        <span class="cmi-list-hero-count" id="cmiListTotalBadge">
                            {{ $totalCount }} {{ $totalCount === 1 ? 'inmueble' : 'inmuebles' }}
                        </span>
                    </div>
                    @if(!empty($pageSubtitle))
                        <p class="cmi-list-subtitle">{{ $pageSubtitle }}</p>
                    @endif
                </div>

                <div class="cmi-list-tabs" role="navigation" aria-label="Categorías de listado">
                    <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}"
                        class="cmi-list-tab {{ $activeTab === 'rental' ? 'active' : '' }}">
                        <i class="fa fa-key"></i> En Arriendo
                        @if(isset($renta_properties))
                            <span class="cmi-tab-num">{{ $renta_properties->count() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}"
                        class="cmi-list-tab {{ $activeTab === 'sale' ? 'active' : '' }}">
                        <i class="fa fa-home"></i> En Venta
                        @if(isset($sale_properties))
                            <span class="cmi-tab-num">{{ $sale_properties->count() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('frontoffice.inmuebles.index') }}"
                        class="cmi-list-tab {{ $activeTab === 'all' ? 'active' : '' }}">
                        <i class="fa fa-th-large"></i> Todos
                        @if(isset($properties))
                            <span class="cmi-tab-num">{{ $properties->count() }}</span>
                        @endif
                    </a>
                    @if($activeTab === 'rental')
                        <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" target="_blank" rel="noopener"
                            class="cmi-list-tab cmi-list-tab-gold" style="background:linear-gradient(135deg,#fde047,#eab308);color:#0f172a !important;border-color:#fde047;font-weight:800;">
                            <i class="fa fa-book"></i> Revista 3D Arriendos
                        </a>
                    @elseif($activeTab === 'sale')
                        <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" target="_blank" rel="noopener"
                            class="cmi-list-tab cmi-list-tab-gold" style="background:linear-gradient(135deg,#fde047,#eab308);color:#0f172a !important;border-color:#fde047;font-weight:800;">
                            <i class="fa fa-book"></i> Revista 3D Ventas
                        </a>
                    @else
                        <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" target="_blank" rel="noopener"
                            class="cmi-list-tab cmi-list-tab-gold-soft" style="background:rgba(253,224,71,0.16);color:#fde047 !important;border-color:rgba(253,224,71,0.45);font-weight:800;">
                            <i class="fa fa-book"></i> Arriendos 3D
                        </a>
                        <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" target="_blank" rel="noopener"
                            class="cmi-list-tab cmi-list-tab-gold-soft" style="background:rgba(253,224,71,0.16);color:#fde047 !important;border-color:rgba(253,224,71,0.45);font-weight:800;">
                            <i class="fa fa-book"></i> Ventas 3D
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CONTENIDO FULL-ANCHO (GRILLA + BARRA LATERAL) --}}
    <section class="cmi-list-body">
        <div class="cmi-fluid">
            <div class="cmi-list-layout">
                {{-- COLUMNA PRINCIPAL DE RESULTADOS --}}
                <div class="cmi-list-main">
                    <div class="cmi-list-toolbar">
                        <div class="cmi-list-search-box">
                            <i class="fa fa-search"></i>
                            <input type="text" id="cmiInstantSearch" placeholder="Filtrar rápido por código, barrio, ciudad o título..."
                                autocomplete="off">
                        </div>
                        <div class="cmi-list-toolbar-right">
                            @if($listCategories->count() > 1)
                                <div class="cmi-select-wrap">
                                    <select id="cmiInstantCat" class="cmi-list-select cmi-native-select" aria-label="Filtrar por tipo">
                                        <option value="">Todos los tipos</option>
                                        @foreach($listCategories as $catName)
                                            <option value="{{ mb_strtolower($catName, 'UTF-8') }}">{{ $catName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            @if($listCities->count() > 1)
                                <div class="cmi-select-wrap">
                                    <select id="cmiInstantCity" class="cmi-list-select cmi-native-select" aria-label="Filtrar por ciudad">
                                        <option value="">Todas las ciudades</option>
                                        @foreach($listCities as $cityName)
                                            <option value="{{ mb_strtolower($cityName, 'UTF-8') }}">{{ $cityName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="cmi-select-wrap">
                                <select id="cmiInstantSort" name="sorting" class="cmi-list-select cmi-native-select" aria-label="Ordenar inmuebles">
                                    <option value="newest">Más recientes</option>
                                    <option value="price-asc">Precio: menor a mayor</option>
                                    <option value="price-desc">Precio: mayor a menor</option>
                                    <option value="area-desc">Mayor área</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    @if($itemsCollection->isNotEmpty())
                        <div class="cmi-pgrid-3" id="cmiListingGrid">
                            @foreach ($itemsCollection as $inmueble)
                                @include('theme.frontoffice.layouts.includes.property-card', [
                                    'inmueble' => $inmueble,
                                    'priceMode' => $priceMode,
                                ])
                            @endforeach
                        </div>

                        <div class="cmi-empty-state" id="cmiInstantEmpty" style="display:none; margin-top:20px;">
                            <i class="fa fa-filter"></i>
                            <h4>Ningún inmueble coincide con tu filtro rápido</h4>
                            <p>Limpia el filtro o prueba una búsqueda más amplia en el panel lateral.</p>
                            <button type="button" id="cmiInstantReset" class="cmi-list-btn-outline">
                                <i class="fa fa-refresh"></i> Limpiar filtros
                            </button>
                        </div>

                        @if($isPaginator && $items->hasPages())
                            <div class="cmi-pagination-wrap">
                                {{ $items->links() }}
                            </div>
                        @endif

                        {{-- Banner AdSense horizontal no intrusivo al pie del listado --}}
                        @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 4px'])
                    @else
                        <div class="cmi-empty-state">
                            <i class="fa fa-home"></i>
                            <h4>No encontramos inmuebles con los criterios seleccionados</h4>
                            <p>Intenta ampliar los filtros o revisa todo nuestro portafolio disponible en arriendo y venta.</p>
                            <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
                                <a href="{{ route('frontoffice.inmuebles.index') }}" class="cmi-list-btn-primary">
                                    <i class="fa fa-th-large"></i> Ver todos los inmuebles
                                </a>
                                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, estoy buscando un inmueble y quiero asesoría.') }}"
                                    target="_blank" rel="noopener noreferrer" class="cmi-list-btn-wa">
                                    <i class="fa fa-whatsapp"></i> Pedir ayuda por WhatsApp
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- BARRA LATERAL DERECHA --}}
                <aside class="cmi-list-sidebar">
                    {{-- Buscador Avanzado Funcional --}}
                    <div class="cmi-side-card">
                        <h3 class="cmi-side-title"><i class="fa fa-search"></i> Consultar Inmuebles</h3>
                        <form role="form" id="form-sidebar" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET"
                            class="cmi-side-form">
                            <div class="cmi-side-field">
                                <label for="side_search">Código o Palabra Clave</label>
                                <input type="text" id="side_search" name="search" value="{{ $selectedSearch }}"
                                    class="cmi-side-input" placeholder="Ej: 00125, Casa, Salado..." autocomplete="off">
                            </div>

                            <div class="cmi-side-field cmi-select-wrap">
                                <label for="side_status_id">Operación</label>
                                <select id="side_status_id" name="status_id" class="cmi-side-select cmi-native-select">
                                    <option value="">Arriendo o Venta</option>
                                    @foreach ($status ?? [] as $statu)
                                        <option value="{{ $statu->id }}" {{ (string) $selectedStatusId === (string) $statu->id ? 'selected' : '' }}>
                                            {{ $statu->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-side-field cmi-select-wrap">
                                <label for="side_category_id">Categoría</label>
                                <select id="side_category_id" name="category_id" class="cmi-side-select cmi-native-select">
                                    <option value="">Todas las categorías</option>
                                    @foreach ($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-side-field cmi-select-wrap">
                                <label for="side_state_id">Departamento</label>
                                <select id="side_state_id" name="state_id" class="cmi-side-select cmi-native-select"
                                    data-placeholder="Todos los departamentos"
                                    data-selected="{{ $selectedStateId }}">
                                    <option value="">Todos los departamentos</option>
                                    @foreach ($states ?? [] as $state)
                                        <option value="{{ $state->state_code }}" {{ (string) $selectedStateId === (string) $state->state_code ? 'selected' : '' }}>
                                            {{ $state->state_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-side-field cmi-select-wrap">
                                <label for="side_city_id">Ciudad</label>
                                <select id="side_city_id" name="city_id" class="cmi-side-select cmi-native-select"
                                    data-placeholder-empty="Selecciona un departamento..."
                                    data-placeholder-loaded="Todas las ciudades"
                                    data-selected="{{ $selectedCityId }}">
                                    @if(!empty($selectedStateId))
                                        <option value="">Todas las ciudades</option>
                                        @foreach ($cities ?? [] as $city)
                                            @if((string) ($city->state_code ?? '') === (string) $selectedStateId)
                                                <option value="{{ $city->city_code }}" {{ (string) $selectedCityId === (string) $city->city_code ? 'selected' : '' }}>
                                                    {{ $city->city_name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    @else
                                        <option value="">Selecciona un departamento...</option>
                                    @endif
                                </select>
                            </div>

                            @if(isset($stratums) && count($stratums) > 0)
                                <div class="cmi-side-field cmi-select-wrap">
                                    <label for="side_stratum_id">Estrato</label>
                                    <select id="side_stratum_id" name="stratum_id" class="cmi-side-select cmi-native-select">
                                        <option value="">Cualquier estrato</option>
                                        @foreach ($stratums as $stratum)
                                            <option value="{{ $stratum->id }}" {{ (string) $selectedStratumId === (string) $stratum->id ? 'selected' : '' }}>
                                                {{ $stratum->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <button type="submit" class="cmi-side-submit">
                                <i class="fa fa-search"></i> Buscar Inmuebles
                            </button>
                            @if($activeTab === 'search')
                                <a href="{{ route('frontoffice.consulta-de-inmuebles.search') }}" class="cmi-side-clear">
                                    Limpiar búsqueda
                                </a>
                            @endif
                        </form>
                    </div>

                    {{-- Tarjeta WhatsApp Directo --}}
                    <div class="cmi-side-wa-card">
                        <div class="cmi-side-wa-icon"><i class="fa fa-whatsapp"></i></div>
                        <h4>¿No encuentras lo que buscas?</h4>
                        <p>Cuéntanos qué inmueble necesitas y un asesor te enviará opciones disponibles hoy mismo.</p>
                        <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, estoy viendo el listado de ' . ($pageHeading ?? 'inmuebles') . ' y necesito asesoría personalizada.') }}"
                            target="_blank" rel="noopener noreferrer" class="cmi-side-wa-btn">
                            <i class="fa fa-whatsapp"></i> Escribir al +57 320 305 2255
                        </a>
                    </div>

                    {{-- Inmuebles Destacados (100% null-safe) --}}
                    @if(isset($featuredProperties) && $featuredProperties->isNotEmpty())
                        <div class="cmi-side-card">
                            <h3 class="cmi-side-title"><i class="fa fa-star"></i> Inmuebles Destacados</h3>
                            <div class="cmi-mini-list">
                                @foreach($featuredProperties->take(4) as $feat)
                                    @php
                                        $fImg = !empty($feat->main_photo)
                                            ? url('properties/photos/' . $feat->code . '/main/' . $feat->main_photo)
                                            : $defaultPhoto;
                                        $fCur = optional($feat->currency)->symbol ?: '$';
                                        $fPrice = method_exists($feat, 'formattedPriceSummary')
                                            ? $feat->formattedPriceSummary('auto', $fCur)
                                            : (((float) ($feat->rental_price ?? 0) > 0) ? ($fCur . $feat->money_rental_price() . '/mes') : (((float) ($feat->sale_price ?? 0) > 0) ? ($fCur . $feat->money_sale_price()) : 'Consultar'));
                                        $fTitle = trim((optional($feat->status)->name ?? '') . ' ' . (optional($feat->category)->name ?? '')) ?: ($feat->title ?: 'Inmueble');
                                        $fCity = implode(', ', array_filter([
                                            optional($feat->city)->city_name,
                                            optional($feat->state)->state_name,
                                        ]));
                                    @endphp
                                    <a href="{{ url('detalle-de-inmueble', $feat) }}" class="cmi-mini-item">
                                        <img src="{{ $fImg }}" loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ $defaultPhoto }}';"
                                            alt="{{ $fTitle }}">
                                        <div class="cmi-mini-info">
                                            <strong>{{ $fTitle }}</strong>
                                            <span><i class="fa fa-map-marker"></i> {{ $fCity ?: 'Colombia' }}</span>
                                            <em>{{ $fPrice }}</em>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Espacio publicitario lateral armonizado --}}
                    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'sidebar', 'margin' => '0 0 20px'])

                    {{-- Facebook FanPage conservada --}}
                    <div class="cmi-side-card">
                        <h3 class="cmi-side-title"><i class="fa fa-facebook-official"></i> Nuestra FanPage</h3>
                        <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/"
                            data-tabs="timeline" data-width="" data-height="360" data-small-header="true"
                            data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                            <blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore">
                                <a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a>
                            </blockquote>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>
