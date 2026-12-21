@extends('theme.frontoffice.layouts.template')

@section('title', 'Glosario Inmobiliario, Jurídico y de Avalúos Colombia | ' . config('app.name'))
@section('meta_description', 'Consulta definiciones claras de términos inmobiliarios, jurídicos y financieros en Colombia: avalúo R.A.A., hipoteca, plusvalía, canon de arriendo, matrícula inmobiliaria, propiedad horizontal y más.')
@section('meta_keywords', 'glosario inmobiliario Colombia, diccionario bienes raíces, qué es matrícula inmobiliaria, qué es avalúo comercial, términos hipoteca UVR VIS, Ley 820, propiedad horizontal, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-glosario.jpg')
@section('meta_image_alt', 'Glosario Inmobiliario y de Avalúos — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    @php
        $glossarySchemaItems = [];
        foreach ($glossaries as $gl) {
            $glossarySchemaItems[] = [
                '@type' => 'DefinedTerm',
                'name' => (string) $gl->name,
                'description' => trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $gl->description)))),
            ];
        }
        $glossarySchema = [
            '@context' => 'https://schema.org',
            '@type' => 'DefinedTermSet',
            'name' => 'Glosario Inmobiliario — Consulta Mis Inmuebles S.A.S.',
            'url' => 'https://consultamisinmuebles.com/glosario',
            'hasDefinedTerm' => $glossarySchemaItems,
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($glossarySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <style>
        .cmi-kb-toolbar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 16px 18px;
            margin-bottom: 18px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .cmi-kb-search-wrap { position: relative; margin-bottom: 12px; }
        .cmi-kb-search-wrap i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: #1b5e20; font-size: 16px;
        }
        .cmi-kb-search {
            width: 100%; height: 46px; border-radius: 11px; border: 1.5px solid #cbd5e1;
            padding: 0 16px 0 44px; font-size: 14px; color: #0f172a; background: #f8fafc;
            transition: all 0.18s ease;
        }
        .cmi-kb-search:focus {
            outline: none; border-color: #1b5e20; background: #ffffff;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12);
        }
        .cmi-kb-pills { display: flex; flex-wrap: wrap; gap: 6px; }
        .cmi-kb-pill {
            border: 1px solid #e2e8f0; background: #f8fafc; color: #334155;
            padding: 5px 11px; border-radius: 999px; font-size: 12px; font-weight: 700;
            cursor: pointer; transition: all 0.15s ease;
        }
        .cmi-kb-pill:hover { border-color: #6eb04f; color: #1b5e20; background: #f0fdf4; }
        .cmi-kb-pill.active { background: #1b5e20; border-color: #1b5e20; color: #ffffff; }

        .cmi-gl-list { display: flex; flex-direction: column; gap: 14px; }
        .cmi-gl-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #6eb04f;
            border-radius: 14px; padding: 20px 22px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-gl-card:hover { transform: translateY(-2px); box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08); }
        .cmi-gl-head {
            display: flex; align-items: flex-start; justify-content: space-between;
            gap: 12px; flex-wrap: wrap; margin-bottom: 10px;
        }
        .cmi-gl-title-wrap { display: flex; align-items: center; gap: 11px; }
        .cmi-gl-letter {
            width: 38px; height: 38px; border-radius: 11px;
            background: linear-gradient(135deg, #0f2d1d, #1b5e20); color: #fde047;
            font-size: 17px; font-weight: 900; display: inline-flex; align-items: center;
            justify-content: center; flex-shrink: 0;
        }
        .cmi-gl-title { margin: 0 !important; font-size: 19px !important; font-weight: 800 !important; color: #0f172a !important; line-height: 1.25; }
        .cmi-gl-cat {
            display: inline-flex; align-items: center; gap: 5px;
            background: #ecfdf5; color: #166534; border: 1px solid #bbf7d0;
            padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 800;
        }
        .cmi-gl-desc { font-size: 14.2px; line-height: 1.7; color: #334155; margin-bottom: 14px; }
        .cmi-gl-foot {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #f1f5f9;
            font-size: 12.5px; color: #64748b;
        }
        .cmi-vote-group { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .cmi-vote-btn {
            display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px;
            border-radius: 999px; border: 1px solid #cbd5e1; background: #f8fafc;
            color: #1e293b !important; font-size: 12px; font-weight: 700; text-decoration: none !important;
            transition: all 0.15s ease;
        }
        .cmi-vote-btn:hover { border-color: #1b5e20; background: #ecfdf5; color: #1b5e20 !important; }
        .cmi-vote-btn .vbadge {
            padding: 1px 7px; border-radius: 999px; font-size: 11px; font-weight: 800; color: #ffffff;
        }
        .cmi-vote-btn.yes .vbadge { background: #16a34a; }
        .cmi-vote-btn.no .vbadge { background: #dc2626; }
    </style>
@endsection

@section('content')
@php
    $glCategories = collect($glossaries->items())->pluck('type_glossary')->filter()->unique()->sort()->values();
    $glLetters = collect($glossaries->items())->map(function ($g) {
        return mb_strtoupper(mb_substr(trim((string) $g->name), 0, 1, 'UTF-8'), 'UTF-8');
    })->filter()->unique()->sort()->values();
    $glTotal = method_exists($glossaries, 'total') ? $glossaries->total() : count($glossaries);
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Glosario Inmobiliario</span>
                    </nav>
                    <h1>Glosario Inmobiliario</h1>
                    <p class="cmi-mod-hero-sub">
                        Diccionario práctico con <strong>{{ $glTotal }}</strong> términos clave de finca raíz, contratos, avalúos, propiedad horizontal y trámites notariales en Colombia.
                    </p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.preguntas-frecuentes.index') }}" class="cmi-hero-chip"><i class="fa fa-question-circle"></i> Preguntas Frecuentes</a>
                    <a href="{{ route('frontoffice.encuestas.index') }}" class="cmi-hero-chip"><i class="fa fa-check-square-o"></i> Encuestas</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, tengo una duda sobre un término inmobiliario del glosario.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> Consultar Asesor
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    {{-- Buscador + Filtros por Letra y Categoría --}}
                    <div class="cmi-kb-toolbar">
                        <div class="cmi-kb-search-wrap">
                            <i class="fa fa-search"></i>
                            <input type="text" id="search-glossary" class="cmi-kb-search"
                                placeholder="Buscar término o definición (ej: avalúo, hipoteca, canon, plusvalía)..." autocomplete="off">
                        </div>

                        @if($glLetters->count() > 1)
                            <div class="cmi-kb-pills" style="margin-bottom:8px;" id="glossaryLetters">
                                <button type="button" class="cmi-kb-pill active" data-letter="">Todas ({{ count($glossaries) }})</button>
                                @foreach($glLetters as $lt)
                                    <button type="button" class="cmi-kb-pill" data-letter="{{ $lt }}">{{ $lt }}</button>
                                @endforeach
                            </div>
                        @endif

                        @if($glCategories->count() > 1)
                            <div class="cmi-kb-pills" id="glossaryCategories">
                                <button type="button" class="cmi-kb-pill active" data-cat="">Todas las categorías</button>
                                @foreach($glCategories as $cat)
                                    <button type="button" class="cmi-kb-pill" data-cat="{{ mb_strtolower($cat, 'UTF-8') }}">{{ $cat }}</button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Listado de Términos --}}
                    <div id="glossaries" class="cmi-gl-list">
                        @forelse ($glossaries as $glossary)
                            @php
                                $firstChar = mb_strtoupper(mb_substr(trim((string) $glossary->name), 0, 1, 'UTF-8'), 'UTF-8') ?: 'A';
                                $catName = $glossary->type_glossary ?: 'Término Inmobiliario';
                            @endphp
                            <article class="cmi-gl-card glossary-item" id="{{ $glossary->slug }}"
                                data-letter="{{ $firstChar }}"
                                data-cat="{{ mb_strtolower($catName, 'UTF-8') }}">
                                <div class="cmi-gl-head">
                                    <div class="cmi-gl-title-wrap">
                                        <span class="cmi-gl-letter">{{ $firstChar }}</span>
                                        <h2 class="cmi-gl-title glossary-title">{{ $glossary->name }}</h2>
                                    </div>
                                    <span class="cmi-gl-cat"><i class="fa fa-bookmark-o"></i> {{ $catName }}</span>
                                </div>

                                <div class="cmi-gl-desc cmi-richtext glossary-desc">
                                    {!! $glossary->description !!}
                                </div>

                                <footer class="cmi-gl-foot" id="glossary-vote-{{ $glossary->id }}">
                                    <div class="cmi-vote-group">
                                        <span style="font-weight:700;color:#475569;">¿Te resultó útil?</span>
                                        <a href="#" class="cmi-vote-btn yes btn-glossary-vote" data-id="{{ $glossary->id }}" data-type="yes">
                                            <i class="fa fa-thumbs-o-up"></i> Sí
                                            <span class="vbadge" id="vote-yes-{{ $glossary->id }}">{{ (int) ($glossary->useful_yes ?? 0) }}</span>
                                        </a>
                                        <a href="#" class="cmi-vote-btn no btn-glossary-vote" data-id="{{ $glossary->id }}" data-type="no">
                                            <i class="fa fa-thumbs-o-down"></i> No
                                            <span class="vbadge" id="vote-no-{{ $glossary->id }}">{{ (int) ($glossary->useful_no ?? 0) }}</span>
                                        </a>
                                    </div>

                                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                        @if(!empty($glossary->font))
                                            <span>
                                                Fuente:
                                                @if(!empty($glossary->link))
                                                    <a href="{{ $glossary->link }}" target="_blank" rel="noopener noreferrer" style="color:#1b5e20;font-weight:800;">{{ $glossary->font }}</a>
                                                @else
                                                    <strong style="color:#1b5e20;">{{ $glossary->font }}</strong>
                                                @endif
                                            </span>
                                        @endif
                                        <a href="https://api.whatsapp.com/send?text={{ urlencode('*'.$glossary->name."*\n\n".strip_tags(html_entity_decode((string) $glossary->description))."\n\n- Consulta Mis Inmuebles S.A.S.\n".url('glosario').'#'.$glossary->slug) }}"
                                            target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft" style="padding:5px 11px;font-size:12px;">
                                            <i class="fa fa-whatsapp"></i> Compartir
                                        </a>
                                    </div>
                                </footer>
                            </article>
                        @empty
                            <div class="cmi-empty-state">
                                <i class="fa fa-book"></i>
                                <h4>Próximamente nuevos términos en el glosario</h4>
                                <p>Estamos ampliando nuestro diccionario inmobiliario para resolver todas tus inquietudes.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="cmi-empty-state" id="glossaryEmptyFilter" style="display:none;margin-top:16px;">
                        <i class="fa fa-search"></i>
                        <h4>No encontramos términos con ese filtro</h4>
                        <p>Prueba otra palabra clave o limpia los filtros activos.</p>
                    </div>

                    @if(method_exists($glossaries, 'links'))
                        <div class="cmi-mod-pagination">
                            {!! $glossaries->links('pagination::bootstrap-4') !!}
                        </div>
                    @endif

                    {{-- Banner AdSense horizontal no intrusivo al pie del glosario --}}
                    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 4px'])
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, estoy consultando el Glosario Inmobiliario y necesito asesoría.',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
<script>
(function() {
    function restoreNativeSelects() {
        if (!window.jQuery || !jQuery.fn.selectpicker) return;
        jQuery('.cmi-native-select').each(function() {
            var $el = jQuery(this);
            if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(restoreNativeSelects, 60);

        var searchInput = document.getElementById('search-glossary');
        var items = Array.prototype.slice.call(document.querySelectorAll('.glossary-item'));
        var emptyBox = document.getElementById('glossaryEmptyFilter');
        var activeLetter = '';
        var activeCat = '';

        function applyFilters() {
            var raw = (searchInput ? searchInput.value : '').trim();
            var words = raw ? raw.split(/\s+/).map(function(w) { return w.toLowerCase(); }) : [];
            var visible = 0;

            items.forEach(function(item) {
                var text = (item.textContent || '').toLowerCase();
                var matchText = words.every(function(w) { return text.indexOf(w) !== -1; });
                var matchLetter = !activeLetter || item.getAttribute('data-letter') === activeLetter;
                var matchCat = !activeCat || item.getAttribute('data-cat') === activeCat;
                var show = matchText && matchLetter && matchCat;
                item.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (emptyBox) emptyBox.style.display = (items.length > 0 && visible === 0) ? 'block' : 'none';
        }

        if (searchInput) searchInput.addEventListener('input', applyFilters);

        document.querySelectorAll('#glossaryLetters .cmi-kb-pill').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('#glossaryLetters .cmi-kb-pill').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                activeLetter = this.getAttribute('data-letter') || '';
                applyFilters();
            });
        });

        document.querySelectorAll('#glossaryCategories .cmi-kb-pill').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('#glossaryCategories .cmi-kb-pill').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                activeCat = this.getAttribute('data-cat') || '';
                applyFilters();
            });
        });

        // Votación AJAX conservada
        document.querySelectorAll('.btn-glossary-vote').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.dataset.voted === '1') return;
                var id = this.getAttribute('data-id');
                var type = this.getAttribute('data-type');
                var parent = document.getElementById('glossary-vote-' + id);
                var selfBtn = this;

                var fd = new FormData();
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('type', type);

                fetch("{{ url('glosario') }}/" + id + "/vote", {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function(r) { return r.json(); })
                .then(function(response) {
                    if (response && response.success) {
                        var badge = selfBtn.querySelector('.vbadge');
                        if (badge) badge.textContent = (parseInt(badge.textContent || '0', 10) + 1);
                        if (parent) {
                            parent.querySelectorAll('.btn-glossary-vote').forEach(function(b) {
                                b.dataset.voted = '1';
                                b.style.pointerEvents = 'none';
                                if (b !== selfBtn) b.style.opacity = '0.5';
                            });
                            var thanks = document.createElement('strong');
                            thanks.style.color = '#15803d';
                            thanks.style.fontSize = '12px';
                            thanks.textContent = '¡Gracias por tu voto!';
                            parent.querySelector('.cmi-vote-group').appendChild(thanks);
                        }
                    }
                });
            });
        });
    });
})();
</script>
@endsection
