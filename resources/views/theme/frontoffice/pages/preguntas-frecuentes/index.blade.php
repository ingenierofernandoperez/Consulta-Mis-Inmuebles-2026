@extends('theme.frontoffice.layouts.template')

@section('title', 'Preguntas Frecuentes Inmobiliarias (FAQ) 2026 | ' . config('app.name'))
@section('meta_description', 'Resuelve tus dudas sobre arriendos (Ley 820), requisitos y pólizas, compra y venta de inmuebles, avalúos certificados R.A.A. y administración de propiedades en Consulta Mis Inmuebles S.A.S.')
@section('meta_keywords', 'preguntas frecuentes inmobiliaria, FAQ arriendos Colombia, requisitos para arrendar vivienda, cómo vender casa en Ibagué, cuánto cuesta un avalúo RAA, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-faq.jpg')
@section('meta_image_alt', 'Preguntas Frecuentes Inmobiliarias — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    @php
        $faqEntities = [];
        foreach ($faqs as $f) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => (string) $f->question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $f->answer)))),
                ],
            ];
        }
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <style>
        .cmi-faq-toolbar {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 15px;
            padding: 15px 18px; margin-bottom: 18px; display: flex; align-items: center;
            gap: 12px; flex-wrap: wrap; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .cmi-faq-search-wrap { position: relative; flex: 1 1 280px; }
        .cmi-faq-search-wrap i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: #1b5e20; font-size: 16px;
        }
        .cmi-faq-search {
            width: 100%; height: 44px; border-radius: 11px; border: 1.5px solid #cbd5e1;
            padding: 0 14px 0 42px; font-size: 14px; color: #0f172a; background: #f8fafc;
        }
        .cmi-faq-search:focus { outline: none; border-color: #1b5e20; background: #ffffff; box-shadow: 0 0 0 3px rgba(27,94,32,0.12); }
        .cmi-faq-toggle-all {
            height: 44px; padding: 0 16px; border-radius: 11px; border: 1px solid #cbd5e1;
            background: #ffffff; color: #0f172a; font-size: 13px; font-weight: 700;
            cursor: pointer; display: inline-flex; align-items: center; gap: 7px;
        }
        .cmi-faq-toggle-all:hover { border-color: #1b5e20; color: #1b5e20; background: #f0fdf4; }

        .cmi-faq-list { display: flex; flex-direction: column; gap: 12px; }
        .cmi-faq-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            overflow: hidden; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-faq-card.is-open { border-color: #6eb04f; box-shadow: 0 10px 26px rgba(27, 94, 32, 0.09); }
        .cmi-faq-trigger {
            width: 100%; border: none; background: transparent; padding: 18px 20px;
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            text-align: left; cursor: pointer;
        }
        .cmi-faq-trigger-left { display: flex; align-items: center; gap: 13px; min-width: 0; }
        .cmi-faq-num {
            width: 34px; height: 34px; border-radius: 10px; background: #ecfdf5; color: #1b5e20;
            border: 1px solid #bbf7d0; font-size: 13.5px; font-weight: 900;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .cmi-faq-card.is-open .cmi-faq-num { background: #1b5e20; color: #ffffff; border-color: #1b5e20; }
        .cmi-faq-q { margin: 0 !important; font-size: 16.5px !important; font-weight: 800 !important; color: #0f172a !important; line-height: 1.35; }
        .cmi-faq-chev {
            width: 30px; height: 30px; border-radius: 50%; background: #f1f5f9; color: #475569;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            transition: transform 0.22s ease, background 0.2s ease;
        }
        .cmi-faq-card.is-open .cmi-faq-chev { transform: rotate(180deg); background: #1b5e20; color: #ffffff; }

        .cmi-faq-panel { display: none; padding: 0 20px 18px 67px; }
        @media (max-width: 600px) { .cmi-faq-panel { padding: 0 18px 18px 18px; } }
        .cmi-faq-card.is-open .cmi-faq-panel { display: block; }
        .cmi-faq-answer { font-size: 14.2px; line-height: 1.72; color: #334155; margin-bottom: 14px; }
        .cmi-faq-foot {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #f1f5f9;
        }
        .cmi-vote-group { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 12.5px; color: #475569; }
        .cmi-vote-btn {
            display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px;
            border-radius: 999px; border: 1px solid #cbd5e1; background: #f8fafc;
            color: #1e293b !important; font-size: 12px; font-weight: 700; text-decoration: none !important;
        }
        .cmi-vote-btn:hover { border-color: #1b5e20; background: #ecfdf5; color: #1b5e20 !important; }
        .cmi-vote-btn .vbadge { padding: 1px 7px; border-radius: 999px; font-size: 11px; font-weight: 800; color: #ffffff; }
        .cmi-vote-btn.yes .vbadge { background: #16a34a; }
        .cmi-vote-btn.no .vbadge { background: #dc2626; }
    </style>
@endsection

@section('content')
@php
    $faqTotal = method_exists($faqs, 'total') ? $faqs->total() : count($faqs);
    $startIndex = method_exists($faqs, 'firstItem') && $faqs->firstItem() ? $faqs->firstItem() : 1;
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Preguntas Frecuentes (FAQ)</span>
                    </nav>
                    <h1>Preguntas Frecuentes</h1>
                    <p class="cmi-mod-hero-sub">
                        Respuestas claras y actualizadas sobre arriendos, requisitos de codeudores, ventas, avalúos certificados R.A.A. / A.N.A. y administración de propiedades.
                    </p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.glosario.index') }}" class="cmi-hero-chip"><i class="fa fa-book"></i> Glosario</a>
                    <a href="{{ route('frontoffice.atencion-al-cliente.index') }}" class="cmi-hero-chip"><i class="fa fa-headphones"></i> PQRSF</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, tengo una pregunta sobre sus servicios inmobiliarios.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> Preguntar por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    <div class="cmi-faq-toolbar">
                        <div class="cmi-faq-search-wrap">
                            <i class="fa fa-search"></i>
                            <input type="text" id="search-faq" class="cmi-faq-search"
                                placeholder="Buscar en {{ $faqTotal }} preguntas frecuentes (ej: requisitos, arriendo, avalúo)..." autocomplete="off">
                        </div>
                        <button type="button" id="toggleAllFaq" class="cmi-faq-toggle-all">
                            <i class="fa fa-expand"></i> <span>Expandir todas</span>
                        </button>
                    </div>

                    <div class="cmi-faq-list" id="faqList">
                        @forelse($faqs as $idx => $faq)
                            <article class="cmi-faq-card faq-item {{ $idx < 3 ? 'is-open' : '' }}" id="faq-{{ $faq->id }}">
                                <button type="button" class="cmi-faq-trigger" aria-expanded="{{ $idx < 3 ? 'true' : 'false' }}">
                                    <div class="cmi-faq-trigger-left">
                                        <span class="cmi-faq-num">{{ $startIndex + $idx }}</span>
                                        <h2 class="cmi-faq-q faq-title">{{ $faq->question }}</h2>
                                    </div>
                                    <span class="cmi-faq-chev"><i class="fa fa-chevron-down"></i></span>
                                </button>

                                <div class="cmi-faq-panel">
                                    <div class="cmi-faq-answer cmi-richtext faq-desc">{!! $faq->answer !!}</div>
                                    <footer class="cmi-faq-foot" id="faq-vote-{{ $faq->id }}">
                                        <div class="cmi-vote-group">
                                            <span style="font-weight:700;">¿Te resultó útil esta respuesta?</span>
                                            <a href="#" class="cmi-vote-btn yes btn-faq-vote" data-id="{{ $faq->id }}" data-type="yes">
                                                <i class="fa fa-thumbs-o-up"></i> Sí
                                                <span class="vbadge" id="vote-yes-{{ $faq->id }}">{{ (int) ($faq->useful_yes ?? 0) }}</span>
                                            </a>
                                            <a href="#" class="cmi-vote-btn no btn-faq-vote" data-id="{{ $faq->id }}" data-type="no">
                                                <i class="fa fa-thumbs-o-down"></i> No
                                                <span class="vbadge" id="vote-no-{{ $faq->id }}">{{ (int) ($faq->useful_no ?? 0) }}</span>
                                            </a>
                                        </div>
                                        <a href="https://api.whatsapp.com/send?text={{ urlencode('*'.$faq->question."*\n\n".strip_tags(html_entity_decode((string) $faq->answer))."\n\n- Consulta Mis Inmuebles S.A.S.\n".url('preguntas-frecuentes').'#faq-'.$faq->id) }}"
                                            target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft" style="padding:5px 11px;font-size:12px;">
                                            <i class="fa fa-whatsapp"></i> Compartir
                                        </a>
                                    </footer>
                                </div>
                            </article>
                        @empty
                            <div class="cmi-empty-state">
                                <i class="fa fa-question-circle"></i>
                                <h4>Aún no hay preguntas frecuentes registradas</h4>
                                <p>Escríbenos directamente por WhatsApp y resolvemos tus inquietudes al instante.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="cmi-empty-state" id="faqEmptyFilter" style="display:none;margin-top:16px;">
                        <i class="fa fa-search"></i>
                        <h4>No encontramos preguntas que coincidan</h4>
                        <p>Prueba con otras palabras o escríbenos directamente por WhatsApp.</p>
                    </div>

                    @if(method_exists($faqs, 'links'))
                        <div class="cmi-mod-pagination">
                            {!! $faqs->links('pagination::bootstrap-4') !!}
                        </div>
                    @endif

                    {{-- Banner AdSense horizontal no intrusivo al pie de preguntas frecuentes --}}
                    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 4px'])
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, estoy viendo Preguntas Frecuentes y tengo una consulta.',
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

        var cards = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));
        cards.forEach(function(card) {
            var trigger = card.querySelector('.cmi-faq-trigger');
            if (!trigger) return;
            trigger.addEventListener('click', function() {
                var open = card.classList.toggle('is-open');
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });

        var toggleBtn = document.getElementById('toggleAllFaq');
        var allOpen = false;
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                allOpen = !allOpen;
                cards.forEach(function(c) {
                    c.classList.toggle('is-open', allOpen);
                    var tr = c.querySelector('.cmi-faq-trigger');
                    if (tr) tr.setAttribute('aria-expanded', allOpen ? 'true' : 'false');
                });
                toggleBtn.querySelector('span').textContent = allOpen ? 'Contraer todas' : 'Expandir todas';
                toggleBtn.querySelector('i').className = allOpen ? 'fa fa-compress' : 'fa fa-expand';
            });
        }

        var searchInput = document.getElementById('search-faq');
        var emptyBox = document.getElementById('faqEmptyFilter');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                var raw = this.value.trim();
                var words = raw ? raw.split(/\s+/).map(function(w) { return w.toLowerCase(); }) : [];
                var visible = 0;
                cards.forEach(function(item) {
                    var text = (item.textContent || '').toLowerCase();
                    var match = words.every(function(w) { return text.indexOf(w) !== -1; });
                    item.style.display = match ? '' : 'none';
                    if (match) {
                        visible++;
                        if (raw) item.classList.add('is-open');
                    }
                });
                if (emptyBox) emptyBox.style.display = (cards.length > 0 && visible === 0) ? 'block' : 'none';
            });
        }

        // Votación AJAX conservada
        document.querySelectorAll('.btn-faq-vote').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.dataset.voted === '1') return;
                var id = this.getAttribute('data-id');
                var type = this.getAttribute('data-type');
                var parent = document.getElementById('faq-vote-' + id);
                var selfBtn = this;

                var fd = new FormData();
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('type', type);

                fetch("{{ url('preguntas-frecuentes') }}/" + id + "/vote", {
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
                            parent.querySelectorAll('.btn-faq-vote').forEach(function(b) {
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
