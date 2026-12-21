@extends('theme.frontoffice.layouts.template')

@section('title', 'Encuestas Inmobiliarias, Avalúos y Propiedad Horizontal | ' . config('app.name'))
@section('meta_description', 'Participa en más de 100 encuestas especializadas sobre gestión inmobiliaria, inmuebles en arriendo y venta, avalúos certificados R.A.A. / A.N.A. y Propiedad Horizontal (Ley 675).')
@section('meta_keywords', 'encuestas inmobiliarias Colombia, estudios mercado inmobiliario Ibagué, encuestas propiedad horizontal Ley 675, encuestas avalúos certificados, participación ciudadana inmobiliaria, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-encuestas.jpg')
@section('meta_image_alt', 'Encuestas y Estudios del Mercado Inmobiliario — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-sv-toolbar {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 15px;
            padding: 16px 18px; margin-bottom: 20px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .cmi-sv-search-form { display: flex; gap: 10px; align-items: center; margin-bottom: 12px; flex-wrap: wrap; }
        .cmi-sv-search-wrap { position: relative; flex: 1 1 260px; }
        .cmi-sv-search-wrap i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: #1b5e20; font-size: 16px;
        }
        .cmi-sv-search-input {
            width: 100%; height: 44px; border-radius: 11px; border: 1.5px solid #cbd5e1;
            padding: 0 14px 0 42px; font-size: 14px; color: #0f172a; background: #f8fafc;
        }
        .cmi-sv-search-input:focus { outline: none; border-color: #1b5e20; background: #ffffff; box-shadow: 0 0 0 3px rgba(27,94,32,0.12); }

        .cmi-sv-pillars { display: flex; flex-wrap: wrap; gap: 7px; }
        .cmi-sv-pillar-tab {
            display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px;
            border-radius: 999px; border: 1px solid #cbd5e1; background: #f8fafc;
            color: #334155 !important; font-size: 12.5px; font-weight: 700; text-decoration: none !important;
            transition: all 0.16s ease;
        }
        .cmi-sv-pillar-tab:hover { border-color: #6eb04f; background: #f0fdf4; color: #1b5e20 !important; }
        .cmi-sv-pillar-tab.active {
            background: #1b5e20; border-color: #1b5e20; color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(27, 94, 32, 0.22);
        }
        .cmi-sv-pillar-tab .cnt {
            padding: 1px 7px; border-radius: 999px; font-size: 11px; font-weight: 800;
            background: rgba(15, 23, 42, 0.08);
        }
        .cmi-sv-pillar-tab.active .cnt { background: rgba(255, 255, 255, 0.2); color: #fde047; }

        .cmi-sv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        @media (max-width: 820px) { .cmi-sv-grid { grid-template-columns: 1fr; } }

        .cmi-sv-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px;
            overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .cmi-sv-card:hover {
            transform: translateY(-3px); border-color: #6eb04f;
            box-shadow: 0 14px 32px rgba(27, 94, 32, 0.12);
        }
        .cmi-sv-card-top {
            background: linear-gradient(135deg, #0f2d1d 0%, #1b5e20 100%);
            padding: 15px 18px; color: #ffffff; display: flex; align-items: center;
            justify-content: space-between; gap: 10px;
        }
        .cmi-sv-card-top.tone-inmuebles { background: linear-gradient(135deg, #0e3a52 0%, #1d4ed8 100%); }
        .cmi-sv-card-top.tone-avaluos { background: linear-gradient(135deg, #3b2406 0%, #a16207 100%); }
        .cmi-sv-card-top.tone-ph { background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%); }

        .cmi-sv-badge-num {
            width: 38px; height: 38px; border-radius: 11px;
            background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fde047; font-size: 14.5px; font-weight: 900;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .cmi-sv-top-pills { display: flex; flex-wrap: wrap; gap: 5px; justify-content: flex-end; }
        .cmi-sv-top-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 9px; border-radius: 999px; font-size: 10.8px; font-weight: 800;
            background: rgba(255, 255, 255, 0.16); color: #ffffff;
        }
        .cmi-sv-card-body { padding: 18px 20px; display: flex; flex-direction: column; gap: 10px; flex: 1 1 auto; }
        .cmi-sv-pillar-chip {
            display: inline-flex; align-items: center; gap: 5px; align-self: flex-start;
            padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 800;
            background: #ecfdf5; color: #166534; border: 1px solid #bbf7d0;
        }
        .cmi-sv-title { margin: 0 !important; font-size: 16.5px !important; font-weight: 800 !important; line-height: 1.3 !important; color: #0f172a !important; }
        .cmi-sv-title a { color: inherit !important; text-decoration: none !important; }
        .cmi-sv-title a:hover { color: #1b5e20 !important; }
        .cmi-sv-desc { margin: 0; font-size: 13.2px; line-height: 1.56; color: #475569; flex: 1 1 auto; }
        .cmi-sv-actions {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #f1f5f9;
        }
    </style>
@endsection

@section('content')
@php
    $filteredTotal = method_exists($surveys, 'total') ? $surveys->total() : count($surveys);
    $allTotal = $totalActiveSurveys ?? $filteredTotal;
    $startIdx = method_exists($surveys, 'firstItem') && $surveys->firstItem() ? $surveys->firstItem() : 1;
    $activeTema = $selectedTema ?? '';
    $qVal = $searchQuery ?? '';
    $pillarsMeta = [
        'Inmobiliaria' => ['icon' => 'fa-building-o', 'tone' => ''],
        'Inmuebles' => ['icon' => 'fa-home', 'tone' => 'tone-inmuebles'],
        'Avalúos' => ['icon' => 'fa-certificate', 'tone' => 'tone-avaluos'],
        'Propiedad Horizontal' => ['icon' => 'fa-users', 'tone' => 'tone-ph'],
    ];

    $detectPillar = function ($sv) {
        $blob = (string) ($sv->description . ' ' . $sv->name);
        if (stripos($blob, 'Propiedad Horizontal') !== false || stripos($blob, 'Ley 675') !== false) return 'Propiedad Horizontal';
        if (stripos($blob, 'Eje temático: Avalúos') !== false || stripos($sv->name, 'Avalúo') !== false) return 'Avalúos';
        if (stripos($blob, 'Eje temático: Inmuebles') !== false || stripos($sv->name, 'Vivienda') !== false || stripos($sv->name, 'Arriendo') !== false) return 'Inmuebles';
        return 'Inmobiliaria';
    };
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Encuestas Especializadas</span>
                    </nav>
                    <h1>Encuestas del Sector Inmobiliario</h1>
                    <p class="cmi-mod-hero-sub">
                        Explora nuestras <strong>{{ $allTotal }}</strong> encuestas activas sobre <strong>Inmobiliaria, Inmuebles, Avalúos Certificados y Propiedad Horizontal</strong>. ¡Participa y ayúdanos a construir mejores soluciones!
                    </p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.atencion-al-cliente.index') }}" class="cmi-hero-chip"><i class="fa fa-headphones"></i> PQRSF</a>
                    <a href="{{ route('frontoffice.preguntas-frecuentes.index') }}" class="cmi-hero-chip"><i class="fa fa-question-circle"></i> FAQ</a>
                    <a href="{{ route('frontoffice.glosario.index') }}" class="cmi-hero-chip"><i class="fa fa-book"></i> Glosario</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, estoy viendo la sección de Encuestas y quiero compartir una sugerencia.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    {{-- Buscador Global + Filtros por Eje Temático --}}
                    <div class="cmi-sv-toolbar">
                        <form action="{{ route('frontoffice.encuestas.index') }}" method="GET" class="cmi-sv-search-form">
                            @if($activeTema !== '')
                                <input type="hidden" name="tema" value="{{ $activeTema }}">
                            @endif
                            <div class="cmi-sv-search-wrap">
                                <i class="fa fa-search"></i>
                                <input type="text" name="q" id="search-survey" value="{{ $qVal }}" class="cmi-sv-search-input"
                                    placeholder="Buscar entre {{ $allTotal }} encuestas (ej: Ley 675, NIIF, mascotas, arriendo, R.A.A., asambleas)..." autocomplete="off">
                            </div>
                            <button type="submit" class="cmi-btn-emerald" style="height:44px;padding:0 18px;">
                                <i class="fa fa-search"></i> Buscar
                            </button>
                            @if($qVal !== '' || $activeTema !== '')
                                <a href="{{ route('frontoffice.encuestas.index') }}" class="cmi-btn-wa-soft" style="height:44px;border-color:#cbd5e1;background:#f8fafc;color:#334155 !important;">
                                    <i class="fa fa-times"></i> Limpiar
                                </a>
                            @endif
                        </form>

                        <div class="cmi-sv-pillars" role="navigation" aria-label="Filtrar encuestas por eje temático">
                            <a href="{{ route('frontoffice.encuestas.index', $qVal !== '' ? ['q' => $qVal] : []) }}"
                                class="cmi-sv-pillar-tab {{ $activeTema === '' ? 'active' : '' }}">
                                <i class="fa fa-th-large"></i> Todas <span class="cnt">{{ $allTotal }}</span>
                            </a>
                            @foreach($pillarsMeta as $pName => $pInfo)
                                <a href="{{ route('frontoffice.encuestas.index', array_filter(['tema' => $pName, 'q' => $qVal])) }}"
                                    class="cmi-sv-pillar-tab {{ $activeTema === $pName ? 'active' : '' }}">
                                    <i class="fa {{ $pInfo['icon'] }}"></i> {{ $pName }}
                                    @if(isset($pillarCounts[$pName]))
                                        <span class="cnt">{{ $pillarCounts[$pName] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @if($activeTema !== '' || $qVal !== '')
                        <p style="font-size:13px;color:#475569;font-weight:700;margin:0 0 14px;">
                            Mostrando <strong>{{ $filteredTotal }}</strong> {{ $filteredTotal === 1 ? 'encuesta' : 'encuestas' }}
                            @if($activeTema !== '') en <strong>{{ $activeTema }}</strong>@endif
                            @if($qVal !== '') para "<em>{{ $qVal }}</em>"@endif.
                        </p>
                    @endif

                    @if(count($surveys) > 0)
                        <div class="cmi-sv-grid" id="surveysGrid">
                            @foreach($surveys as $idx => $survey)
                                @php
                                    $qCount = (int) ($survey->questions_count ?? $survey->questions()->count());
                                    $rCount = (int) ($survey->responses_count ?? 0);
                                    $estMin = max(1, (int) ceil($qCount * 0.35));
                                    $plainDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $survey->description)))), 165);
                                    $surveyUrl = url('encuestas/' . $survey->slug);
                                    $pillarName = $detectPillar($survey);
                                    $pillarTone = $pillarsMeta[$pillarName]['tone'] ?? '';
                                    $pillarIco = $pillarsMeta[$pillarName]['icon'] ?? 'fa-check-square-o';
                                @endphp
                                <article class="cmi-sv-card survey-card-item" id="survey-{{ $survey->id }}">
                                    <div class="cmi-sv-card-top {{ $pillarTone }}">
                                        <span class="cmi-sv-badge-num">{{ sprintf('%02d', $startIdx + $idx) }}</span>
                                        <div class="cmi-sv-top-pills">
                                            <span class="cmi-sv-top-pill"><i class="fa fa-list-ul"></i> {{ $qCount }} preg.</span>
                                            <span class="cmi-sv-top-pill"><i class="fa fa-clock-o"></i> ~{{ $estMin }} min</span>
                                            @if($rCount > 0)
                                                <span class="cmi-sv-top-pill" style="background:rgba(253,224,71,0.22);color:#fde047;"><i class="fa fa-users"></i> {{ $rCount }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="cmi-sv-card-body">
                                        <span class="cmi-sv-pillar-chip"><i class="fa {{ $pillarIco }}"></i> {{ $pillarName }}</span>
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

                        @if(method_exists($surveys, 'links'))
                            <div class="cmi-mod-pagination">
                                {!! $surveys->links('pagination::bootstrap-4') !!}
                            </div>
                        @endif

                        {{-- Banner AdSense horizontal no intrusivo al pie de encuestas --}}
                        @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 4px'])
                    @else
                        <div class="cmi-empty-state">
                            <i class="fa fa-search"></i>
                            <h4>No encontramos encuestas con ese criterio</h4>
                            <p>Limpia el filtro o prueba otro eje temático para ver todas nuestras encuestas activas.</p>
                            <a href="{{ route('frontoffice.encuestas.index') }}" class="cmi-btn-emerald" style="margin-top:10px;">
                                Ver todas las encuestas
                            </a>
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
    });
})();
</script>
@endsection
