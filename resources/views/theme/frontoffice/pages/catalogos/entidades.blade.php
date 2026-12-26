@extends('theme.frontoffice.layouts.flipbook-studio')

@php
    $agencyName = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi ?? null)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');

    $meses = [1=>'Ene',2=>'Feb',3=>'Mar',4=>'Abr',5=>'May',6=>'Jun',7=>'Jul',8=>'Ago',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dic'];
    $edicionLabel = ($meses[(int) date('n')] ?? date('M')) . ' ' . date('Y');
    $waNumber = '573203052255';

    $editionScope = 'Colombia';
    if ($selectedState) {
        $editionScope = $selectedState->state_name;
    }
    if ($selectedCategory) {
        $editionScope = $selectedCategory->name . ($selectedState ? (' · ' . $selectedState->state_name) : ' · Colombia');
    }

    // Construir páginas agrupadas por categoría (4 entidades por página para máxima nitidez)
    $perPage = 4;
    $contentPages = [];
    $tocEntries = [];

    // Página 1 = Portada, Página 2 = Índice Interactivo (si hay > 10 categorías, 2 páginas de índice)
    $tocPerPage = 10;
    $tocChunks = $groupedCategories->count() > 0 ? $groupedCategories->chunk($tocPerPage) : collect([collect()]);
    $nextPageNumber = 1 + $tocChunks->count() + 1;

    foreach ($groupedCategories as $catGroup) {
        $catStartPage = $nextPageNumber;
        $chunks = $catGroup['entities']->chunk($perPage);
        $totalCatPages = $chunks->count();

        $tocEntries[] = [
            'name' => $catGroup['name'],
            'fa' => $catGroup['fa'],
            'color' => $catGroup['color'],
            'count' => $catGroup['entities']->count(),
            'page' => $catStartPage,
            'pages_span' => $totalCatPages,
        ];

        foreach ($chunks as $pIdx => $chunkItems) {
            $contentPages[] = [
                'category_name' => $catGroup['name'],
                'category_fa' => $catGroup['fa'],
                'category_color' => $catGroup['color'],
                'category_desc' => $catGroup['description'],
                'part' => $pIdx + 1,
                'total_parts' => $totalCatPages,
                'items' => $chunkItems,
            ];
            $nextPageNumber++;
        }
    }

    $contentPagesCount = max(1, count($contentPages));
    $pagesBeforeBack = 1 + $tocChunks->count() + $contentPagesCount;
    $needGuidePage = (($pagesBeforeBack + 1) % 2) !== 0;
    $totalCatalogPages = $pagesBeforeBack + ($needGuidePage ? 1 : 0) + 1;

    $tocEntriesChunks = collect($tocEntries)->chunk($tocPerPage);
    if ($tocEntriesChunks->isEmpty()) {
        $tocEntriesChunks = collect([collect()]);
    }

    $waCatalogMsg = 'Hola ' . $agencyName . ', estoy consultando el Catálogo 3D de Entidades Inmobiliarias (' . $catalogUrl . ') y requiero asesoría con un trámite.';
    $pageCounter = 1;
@endphp

@section('fb_title', 'Catálogo 3D de Entidades Inmobiliarias (' . $editionScope . ') | ' . $agencyName)
@section('fb_topbar_title', 'Catálogo 3D · Entidades Inmobiliarias')
@section('fb_subtitle', $totalEntities . ' entidades verificadas · ' . $totalStates . ' deptos · ' . $edicionLabel)
@section('fb_meta_desc', 'Revista interactiva 3D del directorio oficial de Notarías con Notario titular, Curadurías Urbanas con Curador, ORIP, Casas de Justicia, Catastro IGAC, Lonjas y Servicios Públicos en Colombia.')
@section('fb_keywords', 'catálogo 3D entidades inmobiliarias Colombia, flipbook notarías Ibagué, curadurías urbanas Colombia, directorio ORIP, casas de justicia, IGAC catastro, Consulta Mis Inmuebles')
@section('fb_og_image', 'https://consultamisinmuebles.com/images/seo/og-servicios.jpg')
@section('fb_share_url', $catalogUrl)
@section('fb_share_text', 'Consulta el Catálogo Interactivo 3D de Entidades Inmobiliarias de Colombia (Notarías, Curadurías, ORIP, Casas de Justicia y más): ')
@section('fb_primary_url', route('frontoffice.entidades.index'))
@section('fb_primary_label', 'Abrir DataTable Web')
@section('fb_primary_icon', 'fa-table')
@section('fb_accent', 'sapphire')

@section('fb_extra_styles')
<style>
    .fb-cover-sapphire {
        background:
            radial-gradient(circle at 85% 15%, rgba(110, 176, 79, 0.30), transparent 46%),
            radial-gradient(circle at 12% 88%, rgba(56, 189, 248, 0.24), transparent 44%),
            linear-gradient(155deg, #071929 0%, #0b2d22 54%, #06131f 100%) !important;
    }
    .fb-cover-cat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
        margin: 6px 0;
    }
    .fb-cover-cat-chip {
        background: rgba(255, 255, 255, 0.085);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 10px;
        padding: 7px 9px;
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }
    .fb-cover-cat-ico {
        width: 28px; height: 28px; border-radius: 8px;
        background: rgba(110, 176, 79, 0.28);
        color: #fde68a;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12.5px; flex-shrink: 0;
    }
    .fb-cover-cat-chip strong {
        display: block; font-size: 10.6px; font-weight: 800; color: #ffffff;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .fb-cover-cat-chip span {
        display: block; font-size: 9.4px; color: #bae6fd; font-weight: 600;
    }

    /* Switcher de Edición dentro del Índice */
    .fb-ed-bar {
        display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 8px;
    }
    .fb-ed-chip {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 9px; border-radius: 999px;
        border: 1px solid #cbd5e1; background: #f8fafc;
        color: #1e293b; font-size: 10px; font-weight: 800;
        text-decoration: none;
    }
    .fb-ed-chip.is-active {
        background: #0f3d21; border-color: #0f3d21; color: #ffffff;
    }

    /* Stack de 4 fichas por página (compacto y 100% legible sin desbordar) */
    .fb-ent-stack {
        display: flex;
        flex-direction: column;
        gap: 7px;
        flex: 1 1 auto;
        min-height: 0;
    }
    .fb-ent-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 3.5px solid #15803d;
        border-radius: 10px;
        padding: 7px 9px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .fb-ent-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 6px;
    }
    .fb-ent-name {
        font-size: 11px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.22;
        margin: 0;
    }
    .fb-ent-loc {
        flex-shrink: 0;
        font-size: 9px;
        font-weight: 800;
        padding: 2px 6px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
        white-space: nowrap;
    }
    .fb-ent-rep {
        display: flex;
        align-items: center;
        gap: 5px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        padding: 2.5px 7px;
        font-size: 9.6px;
        color: #14532d;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .fb-ent-rep strong { color: #0f172a; font-weight: 800; }
    .fb-ent-addr {
        font-size: 9.4px;
        color: #475569;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .fb-ent-addr i { color: #15803d; margin-right: 3px; }
    .fb-ent-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding-top: 3px;
        border-top: 1px dashed #e2e8f0;
    }
    .fb-ent-contact {
        font-size: 9.2px;
        color: #334155;
        font-weight: 600;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .fb-ent-contact span { margin-right: 7px; }
    .fb-ent-btns {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
    }
    .fb-ent-chip-btn {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2.5px 6.5px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
    }
    .fb-ent-chip-btn.is-map { background: #0369a1; color: #ffffff !important; }
    .fb-ent-chip-btn.is-web { background: #0f3d21; color: #ffffff !important; }
    .fb-ent-chip-btn.is-wa { background: #16a34a; color: #ffffff !important; }

    /* Guía rápida de trámites (página paridad) */
    .fb-guide-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 7px;
        margin: 6px 0;
    }
    .fb-guide-step {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 9px;
    }
    .fb-guide-step h4 {
        margin: 0 0 3px;
        font-size: 10.6px;
        font-weight: 800;
        color: #0f3d21;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .fb-guide-step p {
        margin: 0;
        font-size: 9.5px;
        color: #475569;
        line-height: 1.38;
    }
</style>
@endsection

@section('fb_pages')
    {{-- ==================== PÁGINA 1: PORTADA DURA ==================== --}}
    <div class="fb-page fb-cover-front fb-cover-sapphire" data-density="hard" data-page-title="Portada · Catálogo 3D de Entidades">
        <div class="fb-cover-inner">
            <div class="fb-cover-top">
                <div class="fb-cover-logo-box">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                </div>
                <span class="fb-cover-edition">EDICIÓN {{ strtoupper($edicionLabel) }}</span>
            </div>

            <div class="fb-cover-hero">
                <span class="fb-cover-badge"><i class="fa fa-university"></i> DIRECTORIO OFICIAL · {{ strtoupper($editionScope) }}</span>
                <h1>Catálogo de Entidades Inmobiliarias</h1>
                <p class="fb-cover-lead">
                    Guía interactiva actualizada de Notarías con Notario titular, Curadurías Urbanas con Curador, Oficinas de Registro ORIP, Casas de Justicia, Catastro IGAC, Lonjas de Propiedad Raíz, Cámaras de Comercio y Servicios Públicos.
                </p>
            </div>

            <div class="fb-cover-cat-grid">
                @foreach($groupedCategories->take(6) as $covCat)
                    <div class="fb-cover-cat-chip">
                        <span class="fb-cover-cat-ico"><i class="fa {{ $covCat['fa'] }}"></i></span>
                        <div style="min-width:0;">
                            <strong>{{ $covCat['name'] }}</strong>
                            <span>{{ $covCat['entities']->count() }} {{ $covCat['entities']->count() === 1 ? 'entidad' : 'entidades' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="fb-cover-highlights">
                <div class="fb-cover-hl">
                    <strong>{{ $totalEntities }}</strong>
                    <span>Entidades</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>{{ $totalStates }}</strong>
                    <span>Departamentos</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>{{ $totalCatalogPages }}</strong>
                    <span>Páginas 3D</span>
                </div>
            </div>

            <div class="fb-cover-footer">
                <span class="fb-cover-url">consultamisinmuebles.com/entidades</span>
                <span class="fb-cover-cue">Abrir directorio 3D <i class="fa fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA(S) DE ÍNDICE INTERACTIVO ==================== --}}
    @foreach($tocEntriesChunks as $tIdx => $tocItems)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Índice de Categorías {{ $tocEntriesChunks->count() > 1 ? '(' . ($tIdx + 1) . '/' . $tocEntriesChunks->count() . ')' : '' }}">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">ÍNDICE INTERACTIVO {{ $tocEntriesChunks->count() > 1 ? '(' . ($tIdx + 1) . '/' . $tocEntriesChunks->count() . ')' : '' }}</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <h2 class="fb-p-title">Entidades por Categoría ({{ $editionScope }})</h2>
                <p class="fb-p-intro">Pulsa cualquier categoría para saltar directamente a su sección con representantes, teléfonos, correos y enlaces de mapa.</p>

                <div class="fb-ed-bar" data-no-flip>
                    <a href="{{ route('frontoffice.catalogo.entidades') }}#page/2" class="fb-ed-chip {{ !$selectedState && !$selectedCategory ? 'is-active' : '' }}">
                        <i class="fa fa-globe"></i> Todo Colombia
                    </a>
                    @if($tolimaState)
                        <a href="{{ route('frontoffice.catalogo.entidades', ['departamento' => $tolimaState->state_code]) }}#page/2" class="fb-ed-chip {{ $selectedState && $selectedState->state_code === $tolimaState->state_code ? 'is-active' : '' }}">
                            <i class="fa fa-map-marker"></i> Edición Tolima / Ibagué
                        </a>
                    @endif
                    <a href="{{ route('frontoffice.entidades.index') }}" class="fb-ed-chip">
                        <i class="fa fa-table"></i> Buscador DataTable Web
                    </a>
                </div>

                <div class="fb-toc-list">
                    @foreach($tocItems as $te)
                        <button type="button" class="fb-toc-row" data-goto-page="{{ $te['page'] }}">
                            <span style="display:flex;align-items:center;gap:8px;min-width:0;overflow:hidden;">
                                <span style="width:24px;height:24px;border-radius:7px;background:{{ $te['color'] }}1f;color:{{ $te['color'] }};display:inline-flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;">
                                    <i class="fa {{ $te['fa'] }}"></i>
                                </span>
                                <span style="min-width:0;overflow:hidden;">
                                    <span style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $te['name'] }}</span>
                                    <span class="toc-sub">{{ $te['count'] }} {{ $te['count'] === 1 ? 'entidad verificada' : 'entidades verificadas' }} · {{ $te['pages_span'] }} {{ $te['pages_span'] === 1 ? 'página' : 'páginas' }}</span>
                                </span>
                            </span>
                            <b>Pág. {{ $te['page'] }}</b>
                        </button>
                    @endforeach
                </div>

                @if($loop->last)
                    <div class="fb-callout fb-callout-green">
                        <div class="fb-callout-title"><i class="fa fa-check-circle"></i> Información actualizada y verificada</div>
                        Incluye Notarios titulares, Curadores Urbanos, Registradores ORIP, enlaces a Google Maps, WhatsApp y sitios oficiales.
                    </div>
                @endif

                <div class="fb-p-foot">
                    <span>Directorio Entidades · {{ $edicionLabel }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ==================== PÁGINAS DE CONTENIDO POR CATEGORÍA ==================== --}}
    @if(empty($contentPages))
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Directorio de Entidades">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-sec-tag">ENTIDADES</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:24px;">
                    <i class="fa fa-university" style="font-size:36px;color:#15803d;margin-bottom:10px;"></i>
                    <h3 style="margin:0 0 6px;font-size:16px;color:#0f172a;">No hay entidades publicadas para este filtro</h3>
                    <a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" class="fb-mini-btn primary" data-no-flip>Ver Catálogo Completo de Colombia</a>
                </div>
                <div class="fb-p-foot">
                    <span>{{ $agencyName }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @else
        @foreach($contentPages as $cp)
            @php
                $pageCounter++;
                $partLabel = $cp['total_parts'] > 1 ? (' (' . $cp['part'] . '/' . $cp['total_parts'] . ')') : '';
            @endphp
            <div class="fb-page" data-page-title="{{ $cp['category_name'] . $partLabel }}">
                <div class="fb-page-inner">
                    <div class="fb-p-head">
                        <span class="fb-sec-tag" style="background:{{ $cp['category_color'] }};">
                            <i class="fa {{ $cp['category_fa'] }}"></i> {{ $cp['category_name'] }}{{ $partLabel }}
                        </span>
                        <span class="fb-p-brand">{{ $agencyName }}</span>
                    </div>

                    <div class="fb-ent-stack">
                        @foreach($cp['items'] as $ent)
                            @php
                                $cityTxt = optional($ent->city)->city_name ?: 'Nacional';
                                $stateTxt = optional($ent->state)->state_name ?: 'Colombia';
                                $mapsUrl = $ent->google_maps_url;
                                $cleanUrl = $ent->clean_url;
                                $waUrl = $ent->whatsapp_url;
                            @endphp
                            <article class="fb-ent-card" style="border-left-color:{{ $cp['category_color'] }};">
                                <div class="fb-ent-top">
                                    <h3 class="fb-ent-name">{{ \Illuminate\Support\Str::limit($ent->name, 62) }}</h3>
                                    <span class="fb-ent-loc"><i class="fa fa-map-marker"></i> {{ $cityTxt }}, {{ \Illuminate\Support\Str::limit($stateTxt, 16) }}</span>
                                </div>

                                @if(!empty($ent->representative_name))
                                    <div class="fb-ent-rep">
                                        <i class="fa fa-id-badge" style="color:#15803d;flex-shrink:0;"></i>
                                        <span><strong>{{ $ent->representative_name }}</strong>@if(!empty($ent->representative_title)) · {{ $ent->representative_title }}@endif</span>
                                    </div>
                                @endif

                                <div class="fb-ent-addr" title="{{ $ent->plain_address }}">
                                    <i class="fa fa-location-arrow"></i>{{ $ent->plain_address ?: ($cityTxt . ', ' . $stateTxt) }}
                                </div>

                                <div class="fb-ent-bottom">
                                    <div class="fb-ent-contact">
                                        @if(!empty($ent->phone))
                                            <span><i class="fa fa-phone" style="color:#15803d;"></i> {{ \Illuminate\Support\Str::limit($ent->phone, 26) }}</span>
                                        @endif
                                        @if(!empty($ent->email))
                                            <span><i class="fa fa-envelope-o" style="color:#0369a1;"></i> {{ \Illuminate\Support\Str::limit($ent->email, 32) }}</span>
                                        @endif
                                    </div>
                                    <div class="fb-ent-btns" data-no-flip>
                                        @if($mapsUrl)
                                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="fb-ent-chip-btn is-map" title="Ver en Google Maps">
                                                <i class="fa fa-map-marker"></i> Mapa
                                            </a>
                                        @endif
                                        @if($waUrl)
                                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="fb-ent-chip-btn is-wa" title="WhatsApp">
                                                <i class="fa fa-whatsapp"></i>
                                            </a>
                                        @endif
                                        @if($cleanUrl)
                                            <a href="{{ $cleanUrl }}" target="_blank" rel="noopener noreferrer" class="fb-ent-chip-btn is-web" title="Sitio web oficial">
                                                <i class="fa fa-globe"></i> Web
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="fb-p-foot">
                        <span>{{ $cp['category_name'] }} · {{ $editionScope }}</span>
                        <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- ==================== PÁGINA GUÍA DE PARIDAD (SI ES NECESARIA) ==================== --}}
    @if($needGuidePage)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Guía de Trámites Inmobiliarios">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">RUTA JURÍDICA INMOBILIARIA</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <h2 class="fb-p-title">Guía de Trámites en Colombia</h2>
                <p class="fb-p-intro">Ruta esencial ante entidades oficiales para comprar, vender, construir o arrendar con total seguridad jurídica.</p>

                <div class="fb-guide-grid">
                    <div class="fb-guide-step">
                        <h4><i class="fa fa-file-text-o"></i> 1. Certificado en ORIP</h4>
                        <p>Verifica titularidad, embargos, hipotecas, patrimonio de familia y tradición de los últimos 20 años.</p>
                    </div>
                    <div class="fb-guide-step">
                        <h4><i class="fa fa-certificate"></i> 2. Avalúo R.A.A. / A.N.A.</h4>
                        <p>Determina el valor comercial real con avaluador certificado ante el Registro Abierto de Avaluadores.</p>
                    </div>
                    <div class="fb-guide-step">
                        <h4><i class="fa fa-compass"></i> 3. Curaduría y Planeación</h4>
                        <p>Valida licencias de construcción, uso de suelo POT, reglamento de propiedad horizontal y estratificación.</p>
                    </div>
                    <div class="fb-guide-step">
                        <h4><i class="fa fa-university"></i> 4. Hacienda y Predial</h4>
                        <p>Obtén paz y salvo del Impuesto Predial Unificado y valorización vigentes exigidos para escriturar.</p>
                    </div>
                    <div class="fb-guide-step">
                        <h4><i class="fa fa-gavel"></i> 5. Escritura en Notaría</h4>
                        <p>Firma de escritura pública de compraventa, hipoteca o cancelación ante Notario del círculo correspondiente.</p>
                    </div>
                    <div class="fb-guide-step">
                        <h4><i class="fa fa-tint"></i> 6. Servicios y Conciliación</h4>
                        <p>Verifica paz y salvos de agua, luz y gas; acude a Casas de Justicia o Centros de Conciliación ante conflictos.</p>
                    </div>
                </div>

                <div class="fb-callout fb-callout-green">
                    <div class="fb-callout-title"><i class="fa fa-table"></i> ¿Buscas filtrar por ciudad o exportar a Excel / PDF?</div>
                    Abre el <a href="{{ route('frontoffice.entidades.index') }}" style="color:#15803d;font-weight:800;" data-no-flip>Directorio Web Interactivo con DataTable</a> para filtrar instantáneamente por departamento, municipio o representante.
                </div>

                <div class="fb-p-foot">
                    <span>{{ $agencyName }} · NIT 901575056-8</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== CONTRAPORTADA DURA ==================== --}}
    @php $pageCounter++; @endphp
    <div class="fb-page fb-cover-back fb-cover-sapphire" data-density="hard" data-page-title="Contraportada y Asesoría">
        <div class="fb-back-inner">
            <div class="fb-cover-logo-box">
                <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
            </div>

            <div>
                <span class="fb-cover-badge"><i class="fa fa-shield"></i> ACOMPAÑAMIENTO JURÍDICO Y VALUATORIO</span>
                <h2 style="margin:6px 0;font-size:19px;font-weight:900;color:#fff;">¿Necesitas apoyo con tus trámites?</h2>
                <p style="margin:0;font-size:11.2px;color:rgba(255,255,255,0.88);line-height:1.48;max-width:345px;">
                    Nuestro equipo gestiona escrituración, estudio de títulos, avalúos R.A.A. / A.N.A. y trámites ante Notarías, ORIP y Curadurías en Ibagué, Tolima y Colombia.
                </p>
            </div>

            @if(!empty($qrSvg))
                <div class="fb-qr-box">
                    {!! $qrSvg !!}
                    <span>ESCANEA EL CATÁLOGO 3D</span>
                </div>
            @endif

            <div class="fb-back-actions">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waCatalogMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-back-btn wa" data-no-flip>
                    <i class="fa fa-whatsapp"></i> Asesoría por WhatsApp (+57 320 305 2255)
                </a>
                <a href="{{ route('frontoffice.entidades.index') }}" class="fb-back-btn primary" data-no-flip>
                    <i class="fa fa-table"></i> Abrir Directorio DataTable Web
                </a>
                <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-briefcase"></i> Catálogo 3D de Servicios
                </a>
                <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-key"></i> Catálogo 3D de Arriendos
                </a>
            </div>

            <button type="button" class="fb-back-replay" data-goto-page="1">
                <i class="fa fa-undo"></i> Volver a la portada
            </button>

            <div class="fb-back-meta">
                <strong>{{ $agencyName }}</strong> · NIT: 901575056-8<br>
                Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola · Ibagué, Tolima<br>
                info@consultamisinmuebles.com · www.consultamisinmuebles.com
            </div>
        </div>
    </div>
@endsection
