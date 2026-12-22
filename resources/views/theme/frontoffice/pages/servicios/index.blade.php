@extends('theme.frontoffice.layouts.template')

@section('title', 'Servicios Inmobiliarios, Avalúos R.A.A. y Asesoría Legal 2026 | ' . config('app.name'))
@section('meta_description', 'Portafolio integral de servicios inmobiliarios en Ibagué, el Tolima y Colombia con respaldo legal vigente: administración de arriendos (Ley 820/2003), propiedad horizontal (Ley 675/2001), avalúos certificados R.A.A. (Ley 1673/2013), derecho inmobiliario y compraventa.')
@section('meta_keywords', 'servicios inmobiliarios Ibagué, avalúos certificados RAA Colombia, administración de arriendos Ley 820, propiedad horizontal Ley 675, derecho inmobiliario Tolima, corretaje inmobiliario, pólizas de arrendamiento, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-servicios.jpg')
@section('meta_image_alt', 'Servicios Inmobiliarios Certificados y Asesoría Legal — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-srv-trust-strip {
            display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px;
        }
        .cmi-srv-trust-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,0.10); border: 1px solid rgba(255,255,255,0.22);
            color: #ecfdf5; padding: 5px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
        }
        .cmi-srv-trust-pill i { color: #fde047; }
        .cmi-srv-toolbar {
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            flex-wrap: wrap; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 14px 16px; margin-bottom: 22px; box-shadow: 0 3px 12px rgba(15,23,42,.04);
        }
        .cmi-srv-filter-pills { display: flex; flex-wrap: wrap; gap: 7px; }
        .cmi-srv-filter-btn {
            border: 1.5px solid #cbd5e1; background: #f8fafc; color: #334155;
            border-radius: 999px; padding: 6px 13px; font-size: 12.2px; font-weight: 700;
            cursor: pointer; transition: all .16s ease;
        }
        .cmi-srv-filter-btn:hover { border-color: #1b5e20; color: #1b5e20; background: #f0fdf4; }
        .cmi-srv-filter-btn.is-active { background: #1b5e20; border-color: #1b5e20; color: #fff; }
        .cmi-srv-search-wrap { position: relative; min-width: 230px; flex: 0 1 280px; }
        .cmi-srv-search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 13px; }
        .cmi-srv-search {
            width: 100%; border: 1.5px solid #cbd5e1; border-radius: 999px;
            padding: 7px 14px 7px 34px; font-size: 13px; color: #0f172a; background: #fff; outline: none;
        }
        .cmi-srv-search:focus { border-color: #1b5e20; box-shadow: 0 0 0 3px rgba(27,94,32,.12); }

        /* Creative Editorial Photo Frame for Service Cards */
        .cmi-srv-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;
            display: flex; flex-direction: column; height: 100%;
            box-shadow: 0 5px 18px rgba(15,23,42,.06);
            transition: transform .22s ease, box-shadow .24s ease, border-color .22s ease;
        }
        .cmi-srv-card:hover { transform: translateY(-5px); box-shadow: 0 18px 36px rgba(15,23,42,.13); border-color: #86efac; }
        .cmi-srv-media {
            position: relative; aspect-ratio: 16 / 9; overflow: hidden; background: #0f172a; display: block;
        }
        .cmi-srv-media img {
            width: 100%; height: 100%; object-fit: cover; display: block;
            transition: transform .45s cubic-bezier(.22,.61,.36,1), filter .3s ease;
        }
        .cmi-srv-card:hover .cmi-srv-media img { transform: scale(1.06); filter: saturate(1.08); }
        .cmi-srv-media-overlay {
            position: absolute; inset: 0; display: flex; flex-direction: column;
            justify-content: space-between; padding: 12px 14px; pointer-events: none;
        }
        .cmi-srv-media-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
        .cmi-srv-legal-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800;
            box-shadow: 0 4px 12px rgba(0,0,0,.28); backdrop-filter: blur(4px);
        }
        .cmi-srv-cat-chip {
            background: rgba(255,255,255,.92); color: #0f172a; padding: 3px 9px;
            border-radius: 999px; font-size: 10.5px; font-weight: 800;
        }
        .cmi-srv-media-caption {
            color: #fff; font-size: 11.8px; font-weight: 600; line-height: 1.35;
            text-shadow: 0 2px 8px rgba(0,0,0,.6);
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .cmi-srv-body { padding: 18px 20px 20px; display: flex; flex-direction: column; flex: 1 1 auto; }
        .cmi-srv-laws-strip { display: flex; flex-wrap: wrap; gap: 6px; margin: 10px 0 12px; }
        .cmi-srv-law-pill {
            display: inline-flex; align-items: center; gap: 4px;
            background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;
            padding: 3px 8px; border-radius: 7px; font-size: 11px; font-weight: 700;
        }
        .cmi-srv-meta-row {
            display: flex; flex-wrap: wrap; gap: 10px; font-size: 11.8px; color: #475569;
            padding: 9px 11px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 14px;
        }
        .cmi-srv-meta-row span { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; }
        .cmi-srv-meta-row i { color: #1b5e20; }
    </style>
@endsection

@section('content')
@php
    $categoryNames = isset($allServiceCategories)
        ? $allServiceCategories
        : collect($services->items() ?? $services)
            ->map(fn($s) => optional($s->type_service)->name)
            ->filter()
            ->unique()
            ->sort()
            ->values();
    $totalServicesCount = $totalActiveServices ?? (method_exists($services, 'total') ? $services->total() : count($services));
    $curCat = $selectedCat ?? request('categoria', '');
    $curSearch = $searchTerm ?? request('q', '');
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Servicios</span>
                    </nav>
                    <h1>Servicios Inmobiliarios con Respaldo Legal</h1>
                    <p class="cmi-mod-hero-sub">Soluciones integrales respaldadas por normatividad colombiana vigente, peritos inscritos en el R.A.A. / A.N.A., contratos blindados y acompañamiento de principio a fin.</p>
                    <div class="cmi-srv-trust-strip">
                        <span class="cmi-srv-trust-pill"><i class="fa fa-gavel"></i> Ley 820 de 2003 · Arriendos</span>
                        <span class="cmi-srv-trust-pill"><i class="fa fa-building"></i> Ley 675 de 2001 · Propiedad Horizontal</span>
                        <span class="cmi-srv-trust-pill"><i class="fa fa-certificate"></i> Ley 1673/2013 · Avalúos R.A.A.</span>
                        <span class="cmi-srv-trust-pill"><i class="fa fa-shield"></i> Ley 1581/2012 &amp; Ley 2300/2023</span>
                    </div>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" target="_blank" rel="noopener" class="cmi-hero-chip cmi-hero-chip-gold">
                        <i class="fa fa-book"></i> Catálogo 3D (Flipbook)
                    </a>
                    <a href="{{ url('/contactanos') }}" class="cmi-hero-chip"><i class="fa fa-envelope-o"></i> Solicitar Cotización</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, deseo asesoría y cotización sobre sus servicios inmobiliarios.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> WhatsApp Directo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    @if(isset($services) && count($services) > 0)
                        <div class="cmi-srv-toolbar">
                            <div class="cmi-srv-filter-pills" id="cmiSrvCatPills">
                                <a href="{{ route('frontoffice.servicios.index', $curSearch ? ['q' => $curSearch] : []) }}"
                                    class="cmi-srv-filter-btn {{ ($curCat === '' || $curCat === 'all') ? 'is-active' : '' }}"
                                    style="text-decoration:none;">
                                    Todos ({{ $totalServicesCount }})
                                </a>
                                @foreach($categoryNames as $catName)
                                    @php $cSlug = \Illuminate\Support\Str::slug($catName); @endphp
                                    <a href="{{ route('frontoffice.servicios.index', array_filter(['categoria' => $cSlug, 'q' => $curSearch])) }}"
                                        class="cmi-srv-filter-btn {{ $curCat === $cSlug ? 'is-active' : '' }}"
                                        style="text-decoration:none;">
                                        {{ $catName }}
                                    </a>
                                @endforeach
                            </div>
                            <form method="GET" action="{{ route('frontoffice.servicios.index') }}" class="cmi-srv-search-wrap" style="margin:0;">
                                @if($curCat !== '' && $curCat !== 'all')
                                    <input type="hidden" name="categoria" value="{{ $curCat }}">
                                @endif
                                <i class="fa fa-search"></i>
                                <input type="text" id="cmiSrvSearch" name="q" value="{{ $curSearch }}" class="cmi-srv-search" placeholder="Buscar servicio o ley (ej. 820, R.A.A.)...">
                            </form>
                        </div>

                        @if(method_exists($services, 'total'))
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:16px;font-size:13px;color:#475569;font-weight:600;">
                                <span>Mostrando <strong style="color:#0f172a;">{{ $services->firstItem() }}–{{ $services->lastItem() }}</strong> de <strong style="color:#1b5e20;">{{ $services->total() }}</strong> servicios</span>
                                <span>Página <strong style="color:#0f172a;">{{ $services->currentPage() }}</strong> de {{ $services->lastPage() }}</span>
                            </div>
                        @endif

                        <div class="cmi-ed-grid" id="cmiSrvGrid">
                            @foreach ($services as $service)
                                @php
                                    $p = $service->legalProfile();
                                    $styleMeta = $p['image_style_meta'] ?? \App\Services\ServiceLegalCatalogService::IMAGE_STYLES['editorial-emerald'];
                                    $srvImg = $service->imageUrl();
                                    $typeName = optional($service->type_service)->name ?: 'Servicio Inmobiliario';
                                    $catSlug = \Illuminate\Support\Str::slug($typeName);
                                    $laws = $p['legal_framework'] ?? [];
                                    $searchHaystack = mb_strtolower($service->name . ' ' . $typeName . ' ' . ($p['badge'] ?? '') . ' ' . ($p['subtitle'] ?? '') . ' ' . implode(' ', array_column($laws, 'law')), 'UTF-8');
                                @endphp
                                <article class="cmi-srv-card" data-cat="{{ $catSlug }}" data-search="{{ e($searchHaystack) }}">
                                    <a href="{{ url('detalle-de-servicio/' . $service->slug) }}" class="cmi-srv-media">
                                        <img src="{{ $srvImg }}" loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';"
                                            alt="{{ $service->name }} — Consulta Mis Inmuebles">
                                        <div class="cmi-srv-media-overlay" style="background:{{ $styleMeta['overlay'] }};">
                                            <div class="cmi-srv-media-top">
                                                <span class="cmi-srv-legal-badge" style="background:{{ $styleMeta['badge_bg'] }};color:{{ $styleMeta['badge_color'] }};">
                                                    <i class="fa fa-balance-scale"></i> {{ $p['badge'] }}
                                                </span>
                                                <span class="cmi-srv-cat-chip">{{ $typeName }}</span>
                                            </div>
                                            @if(!empty($p['image_caption']))
                                                <div class="cmi-srv-media-caption">{{ $p['image_caption'] }}</div>
                                            @endif
                                        </div>
                                    </a>

                                    <div class="cmi-srv-body">
                                        <h2 class="cmi-ed-title">
                                            <a href="{{ url('detalle-de-servicio/' . $service->slug) }}">{{ $service->name }}</a>
                                        </h2>
                                        <p class="cmi-ed-excerpt" style="margin-bottom:6px;">
                                            {{ \Illuminate\Support\Str::limit($p['subtitle'] ?: trim(strip_tags(html_entity_decode((string) $service->description))), 155) }}
                                        </p>

                                        @if(!empty($laws))
                                            <div class="cmi-srv-laws-strip">
                                                @foreach(array_slice($laws, 0, 2) as $lawItem)
                                                    <span class="cmi-srv-law-pill">
                                                        <i class="fa fa-gavel"></i> {{ \Illuminate\Support\Str::limit($lawItem['law'], 30) }}
                                                    </span>
                                                @endforeach
                                                @if(count($laws) > 2)
                                                    <span class="cmi-srv-law-pill" style="background:#fefce8;color:#854d0e;border-color:#fde047;">
                                                        +{{ count($laws) - 2 }} normas
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="cmi-srv-meta-row">
                                            <span><i class="fa fa-check-circle"></i> {{ count($p['deliverables'] ?? []) }} entregables</span>
                                            <span><i class="fa fa-clock-o"></i> {{ \Illuminate\Support\Str::limit($p['estimated_time'], 34) }}</span>
                                        </div>

                                        @php
                                            $cardChannels = \App\Support\AppraisalContact::resolveChannels($service);
                                            $cardIsAppraisal = !empty($cardChannels['is_appraisal']);
                                            $cardWaHref = 'https://wa.me/' . $cardChannels['whatsapp_e164'] . '?text=' . rawurlencode(
                                                ($cardIsAppraisal ? 'Hola Avaluador Fernando Pérez, me interesa el servicio: ' : 'Hola Consulta Mis Inmuebles, me interesa el servicio: ')
                                                . $service->name . ' (' . url('detalle-de-servicio/' . $service->slug) . ')'
                                            );
                                        @endphp
                                        @if($cardIsAppraisal)
                                            <div style="margin-bottom:12px;padding:8px 10px;border-radius:9px;background:#faf5ff;border:1px solid #d8b4fe;font-size:11.5px;color:#4c1d95;line-height:1.5;">
                                                <strong><i class="fa fa-certificate"></i> Contacto Directo Avalúos:</strong>
                                                <a href="{{ $cardWaHref }}" target="_blank" rel="noopener noreferrer" style="color:#15803d;font-weight:800;">+57 310 867 7862</a> ·
                                                <a href="mailto:avaluadorfernandoperez@gmail.com" style="color:#581c87;font-weight:700;">avaluadorfernandoperez@gmail.com</a> ·
                                                <a href="https://www.avaluadorfernandoperez.com" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;font-weight:800;">www.avaluadorfernandoperez.com</a>
                                            </div>
                                        @endif

                                        <div class="cmi-ed-actions">
                                            <a href="{{ url('detalle-de-servicio/' . $service->slug) }}" class="cmi-btn-emerald">
                                                Ver marco legal y detalle <i class="fa fa-arrow-right"></i>
                                            </a>
                                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                                <a href="{{ route('frontoffice.catalogo.servicio', $service->slug ?: $service->id) }}#page/1" target="_blank" rel="noopener" class="cmi-btn-wa-soft"
                                                    style="background:#fefce8;border-color:#fde047;color:#854d0e !important;">
                                                    <i class="fa fa-book"></i> 3D
                                                </a>
                                                <a href="{{ $cardWaHref }}"
                                                    target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft">
                                                    <i class="fa fa-whatsapp"></i> {{ $cardIsAppraisal ? '310 867 7862' : 'Cotizar' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div id="cmiSrvNoMatch" style="display:none;text-align:center;padding:34px 16px;background:#fff;border:1px dashed #cbd5e1;border-radius:14px;margin-top:16px;">
                            <i class="fa fa-search" style="font-size:28px;color:#1b5e20;"></i>
                            <h4 style="margin:8px 0 4px;font-weight:800;color:#0f172a;">No encontramos servicios con ese filtro</h4>
                            <p style="margin:0;color:#64748b;font-size:13.5px;">Prueba con otra palabra clave o selecciona "Todos".</p>
                        </div>

                        <div class="cmi-mod-pagination">
                            {!! $services->links('pagination::bootstrap-4') !!}
                        </div>

                        {{-- Banner AdSense horizontal no intrusivo al pie de servicios --}}
                        @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 4px'])
                    @else
                        <div class="cmi-empty-state">
                            <i class="fa fa-briefcase"></i>
                            <h4>{{ ($curSearch !== '' || ($curCat !== '' && $curCat !== 'all')) ? 'No encontramos servicios con ese filtro' : 'Próximamente nuevos servicios' }}</h4>
                            <p>{{ ($curSearch !== '' || ($curCat !== '' && $curCat !== 'all')) ? 'Prueba con otro criterio o vuelve a ver el portafolio completo.' : 'Escríbenos por WhatsApp para recibir asesoría personalizada.' }}</p>
                            @if($curSearch !== '' || ($curCat !== '' && $curCat !== 'all'))
                                <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-btn-emerald" style="margin-top:12px;">
                                    Ver todos los servicios
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, estoy viendo la sección de Servicios y quiero asesoría.',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
<script>
    (function() {
        function restoreSelects() {
            if (!window.jQuery || !jQuery.fn.selectpicker) return;
            jQuery('.cmi-native-select').each(function() {
                var $el = jQuery(this);
                if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
            });
        }
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(restoreSelects, 60);

            var activeCat = 'all';
            var searchInput = document.getElementById('cmiSrvSearch');
            var cards = Array.prototype.slice.call(document.querySelectorAll('#cmiSrvGrid .cmi-srv-card'));
            var noMatch = document.getElementById('cmiSrvNoMatch');

            function filterCards() {
                var term = (searchInput ? searchInput.value : '').trim().toLowerCase();
                var visible = 0;
                cards.forEach(function (card) {
                    var cat = card.getAttribute('data-cat') || '';
                    var hay = card.getAttribute('data-search') || '';
                    var okCat = (activeCat === 'all' || cat === activeCat);
                    var okTerm = (!term || hay.indexOf(term) !== -1);
                    var show = okCat && okTerm;
                    card.style.display = show ? 'flex' : 'none';
                    if (show) visible++;
                });
                if (noMatch) noMatch.style.display = visible === 0 ? 'block' : 'none';
            }

            document.querySelectorAll('#cmiSrvCatPills .cmi-srv-filter-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeCat = btn.getAttribute('data-cat') || 'all';
                    document.querySelectorAll('#cmiSrvCatPills .cmi-srv-filter-btn').forEach(function (b) {
                        b.classList.toggle('is-active', b === btn);
                    });
                    filterCards();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', filterCards);
            }
        });
        if (window.jQuery) jQuery(window).on('load', restoreSelects);
    })();
</script>
@endsection
