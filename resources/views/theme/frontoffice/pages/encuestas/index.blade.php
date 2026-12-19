@extends('theme.frontoffice.layouts.template')

@section('title', 'Encuestas Inmobiliarias y Opinión del Cliente | ' . config('app.name'))
@section('meta_description', 'Participa en nuestras encuestas inmobiliarias de satisfacción, preferencias de vivienda en arriendo y compra, avalúos certificados y experiencia digital en Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-sv-search-bar {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 15px;
            padding: 14px 18px; margin-bottom: 20px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            position: relative;
        }
        .cmi-sv-search-bar i {
            position: absolute; left: 32px; top: 50%; transform: translateY(-50%);
            color: #1b5e20; font-size: 16px;
        }
        .cmi-sv-search-input {
            width: 100%; height: 44px; border-radius: 11px; border: 1.5px solid #cbd5e1;
            padding: 0 16px 0 42px; font-size: 14px; color: #0f172a; background: #f8fafc;
        }
        .cmi-sv-search-input:focus { outline: none; border-color: #1b5e20; background: #ffffff; box-shadow: 0 0 0 3px rgba(27,94,32,0.12); }

        .cmi-sv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        @media (max-width: 820px) { .cmi-sv-grid { grid-template-columns: 1fr; } }

        .cmi-sv-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .cmi-sv-card:hover {
            transform: translateY(-3px);
            border-color: #6eb04f;
            box-shadow: 0 14px 32px rgba(27, 94, 32, 0.12);
        }
        .cmi-sv-card-top {
            background: linear-gradient(135deg, #0f2d1d 0%, #1b5e20 100%);
            padding: 18px 20px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .cmi-sv-badge-num {
            width: 40px; height: 40px; border-radius: 12px;
            background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fde047; font-size: 16px; font-weight: 900;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .cmi-sv-top-pills { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
        .cmi-sv-top-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 800;
            background: rgba(255, 255, 255, 0.15); color: #ecfdf5;
        }
        .cmi-sv-card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 11px;
            flex: 1 1 auto;
        }
        .cmi-sv-title {
            margin: 0 !important;
            font-size: 17.5px !important;
            font-weight: 800 !important;
            line-height: 1.3 !important;
            color: #0f172a !important;
        }
        .cmi-sv-title a { color: inherit !important; text-decoration: none !important; }
        .cmi-sv-title a:hover { color: #1b5e20 !important; }
        .cmi-sv-desc {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.58;
            color: #475569;
            flex: 1 1 auto;
        }
        .cmi-sv-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }
    </style>
@endsection

@section('content')
@php
    $totalSurveys = method_exists($surveys, 'total') ? $surveys->total() : count($surveys);
    $startIdx = method_exists($surveys, 'firstItem') && $surveys->firstItem() ? $surveys->firstItem() : 1;
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Encuestas Inmobiliarias</span>
                    </nav>
                    <h1>Encuestas y Participación Ciudadana</h1>
                    <p class="cmi-mod-hero-sub">
                        Tu opinión construye un mejor servicio inmobiliario. Participa en nuestras <strong>{{ $totalSurveys }}</strong> encuestas activas sobre arriendos, ventas, avalúos certificados y atención al cliente.
                    </p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.atencion-al-cliente.index') }}" class="cmi-hero-chip"><i class="fa fa-headphones"></i> Radicar PQRSF</a>
                    <a href="{{ route('frontoffice.preguntas-frecuentes.index') }}" class="cmi-hero-chip"><i class="fa fa-question-circle"></i> FAQ</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, estoy viendo la sección de Encuestas y quiero compartir una sugerencia.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> Escribir por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    <div class="cmi-sv-search-bar">
                        <i class="fa fa-search"></i>
                        <input type="text" id="search-survey" class="cmi-sv-search-input"
                            placeholder="Buscar encuesta por tema (ej: arriendo, compra, avalúos, satisfacción, propietarios)..." autocomplete="off">
                    </div>

                    @if(count($surveys) > 0)
                        <div class="cmi-sv-grid" id="surveysGrid">
                            @foreach($surveys as $idx => $survey)
                                @php
                                    $qCount = (int) ($survey->questions_count ?? $survey->questions()->count());
                                    $rCount = (int) ($survey->responses_count ?? 0);
                                    $estMin = max(1, (int) ceil($qCount * 0.35));
                                    $plainDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $survey->description)))), 170);
                                    $surveyUrl = url('encuestas/' . $survey->slug);
                                @endphp
                                <article class="cmi-sv-card survey-card-item" id="survey-{{ $survey->id }}">
                                    <div class="cmi-sv-card-top">
                                        <span class="cmi-sv-badge-num">{{ sprintf('%02d', $startIdx + $idx) }}</span>
                                        <div class="cmi-sv-top-pills">
                                            <span class="cmi-sv-top-pill"><i class="fa fa-list-ul"></i> {{ $qCount }} {{ $qCount === 1 ? 'pregunta' : 'preguntas' }}</span>
                                            <span class="cmi-sv-top-pill"><i class="fa fa-clock-o"></i> ~{{ $estMin }} min</span>
                                            @if($rCount > 0)
                                                <span class="cmi-sv-top-pill" style="background:rgba(253,224,71,0.2);color:#fde047;"><i class="fa fa-users"></i> {{ $rCount }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="cmi-sv-card-body">
                                        <h2 class="cmi-sv-title">
                                            <a href="{{ $surveyUrl }}">{{ $survey->name }}</a>
                                        </h2>
                                        <p class="cmi-sv-desc">
                                            {{ $plainDesc ?: 'Comparte tu experiencia y ayúdanos a seguir elevando la calidad de nuestros servicios inmobiliarios.' }}
                                        </p>
                                        <div class="cmi-sv-actions">
                                            <a href="{{ $surveyUrl }}" class="cmi-btn-emerald">
                                                Responder Encuesta <i class="fa fa-arrow-right"></i>
                                            </a>
                                            <a href="https://api.whatsapp.com/send?text={{ rawurlencode('Te invito a responder esta encuesta de Consulta Mis Inmuebles S.A.S.: ' . $survey->name . ' — ' . $surveyUrl) }}"
                                                target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft" style="padding:7px 11px;font-size:12px;">
                                                <i class="fa fa-whatsapp"></i> Compartir
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="cmi-empty-state" id="surveyEmptyFilter" style="display:none;margin-top:18px;">
                            <i class="fa fa-search"></i>
                            <h4>Ninguna encuesta coincide con tu búsqueda</h4>
                            <p>Limpia el campo de búsqueda para ver todas las encuestas disponibles.</p>
                        </div>

                        @if(method_exists($surveys, 'links'))
                            <div class="cmi-mod-pagination">
                                {!! $surveys->links('pagination::bootstrap-4') !!}
                            </div>
                        @endif
                    @else
                        <div class="cmi-empty-state">
                            <i class="fa fa-check-square-o"></i>
                            <h4>Próximamente nuevas encuestas</h4>
                            <p>Muy pronto publicaremos nuevas encuestas para escuchar tu opinión.</p>
                        </div>
                    @endif
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, quiero compartir una sugerencia desde la sección de Encuestas.',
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
        var search = document.getElementById('search-survey');
        var cards = Array.prototype.slice.call(document.querySelectorAll('.survey-card-item'));
        var emptyBox = document.getElementById('surveyEmptyFilter');
        if (search) {
            search.addEventListener('input', function() {
                var raw = this.value.trim();
                var words = raw ? raw.split(/\s+/).map(function(w) { return w.toLowerCase(); }) : [];
                var visible = 0;
                cards.forEach(function(card) {
                    var txt = (card.textContent || '').toLowerCase();
                    var ok = words.every(function(w) { return txt.indexOf(w) !== -1; });
                    card.style.display = ok ? '' : 'none';
                    if (ok) visible++;
                });
                if (emptyBox) emptyBox.style.display = (cards.length > 0 && visible === 0) ? 'block' : 'none';
            });
        }
    });
})();
</script>
@endsection
