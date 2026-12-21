@extends('theme.frontoffice.layouts.template')

@section('title', $survey->name . ' | Encuesta — ' . config('app.name'))
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode((string) $survey->description))), 155) ?: ('Participa en la encuesta: ' . $survey->name))
@section('meta_keywords', $survey->name . ', encuesta inmobiliaria Colombia, estudios de propiedad raíz, avalúos, propiedad horizontal, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-encuestas.jpg')
@section('meta_image_alt', $survey->name . ' — Encuesta Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-sv-progress-sticky {
            position: sticky;
            top: 76px;
            z-index: 20;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 13px;
            padding: 12px 16px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
        }
        .cmi-sv-prog-meta {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12.5px; font-weight: 800; color: #0f172a; margin-bottom: 7px;
        }
        .cmi-sv-prog-track {
            height: 8px; border-radius: 999px; background: #e2e8f0; overflow: hidden;
        }
        .cmi-sv-prog-fill {
            height: 100%; width: 0%; border-radius: 999px;
            background: linear-gradient(90deg, #1b5e20, #6eb04f);
            transition: width 0.25s ease;
        }

        .cmi-sv-section-banner {
            margin: 24px 0 14px;
            padding: 11px 16px;
            border-radius: 11px;
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            border-left: 4px solid #1b5e20;
            font-size: 15.5px;
            font-weight: 800;
            color: #14532d;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-sv-q-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 14px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-sv-q-card.is-answered { border-color: #86efac; }
        .cmi-sv-q-card.is-error { border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12); }
        .cmi-sv-q-label {
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 12px; line-height: 1.4;
        }
        .cmi-sv-q-num {
            width: 26px; height: 26px; border-radius: 8px; background: #1b5e20; color: #ffffff;
            font-size: 12px; font-weight: 900; display: inline-flex; align-items: center;
            justify-content: center; flex-shrink: 0; margin-top: 1px;
        }

        .cmi-sv-opts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }
        @media (max-width: 640px) { .cmi-sv-opts-grid { grid-template-columns: 1fr; } }

        .cmi-sv-opt-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 13px; border-radius: 11px;
            border: 1.5px solid #cbd5e1; background: #f8fafc;
            cursor: pointer; font-size: 13.5px; font-weight: 600; color: #1e293b;
            margin: 0; transition: all 0.16s ease;
        }
        .cmi-sv-opt-pill:hover { border-color: #6eb04f; background: #f0fdf4; }
        .cmi-sv-opt-pill.is-checked {
            border-color: #1b5e20; background: #ecfdf5; color: #14532d; font-weight: 700;
            box-shadow: 0 4px 12px rgba(27, 94, 32, 0.12);
        }
        .cmi-sv-opt-pill input {
            width: 17px; height: 17px; accent-color: #1b5e20; margin: 0; flex-shrink: 0; cursor: pointer;
        }
        .cmi-sv-err-msg {
            display: none; margin-top: 8px; font-size: 12px; font-weight: 700; color: #dc2626;
        }
        .cmi-sv-q-card.is-error .cmi-sv-err-msg { display: block; }
    </style>
@endsection

@section('content')
@php
    $totalQ = count($questions);
    $estMin = max(1, (int) ceil($totalQ * 0.35));
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <a href="{{ route('frontoffice.encuestas.index') }}">Encuestas</a>
                        <span>/</span>
                        <span>Participar</span>
                    </nav>
                    <h1>{{ $survey->name }}</h1>
                    <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:10px;font-size:13px;color:rgba(255,255,255,0.9);font-weight:700;">
                        <span><i class="fa fa-list-ul" style="color:#86efac;"></i> {{ $totalQ }} {{ $totalQ === 1 ? 'pregunta' : 'preguntas' }}</span>
                        <span><i class="fa fa-clock-o" style="color:#86efac;"></i> Tiempo estimado: ~{{ $estMin }} min</span>
                        <span><i class="fa fa-lock" style="color:#86efac;"></i> Respuestas confidenciales</span>
                    </div>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.encuestas.index') }}" class="cmi-hero-chip"><i class="fa fa-arrow-left"></i> Todas las Encuestas</a>
                    <a href="https://api.whatsapp.com/send?text={{ rawurlencode('Participa en esta encuesta de Consulta Mis Inmuebles S.A.S.: ' . $survey->name . ' — ' . url('encuestas', $survey->slug)) }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> Compartir
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    {{-- Barra de progreso en vivo --}}
                    <div class="cmi-sv-progress-sticky" id="svProgressBarBox">
                        <div class="cmi-sv-prog-meta">
                            <span><i class="fa fa-check-circle" style="color:#1b5e20;"></i> Progreso de tu encuesta</span>
                            <span id="svProgressText" style="color:#1b5e20;">0 / {{ $totalQ }} respondidas (0%)</span>
                        </div>
                        <div class="cmi-sv-prog-track">
                            <div class="cmi-sv-prog-fill" id="svProgressFill"></div>
                        </div>
                    </div>

                    <article class="cmi-surface">
                        @if(!empty(trim(strip_tags((string) $survey->description))))
                            <div class="cmi-richtext" style="padding:14px 16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:20px;">
                                {!! $survey->description !!}
                            </div>
                        @endif

                        <form action="{{ route('frontoffice.encuestas.store', $survey->id) }}" method="POST" id="form-survey" class="cmi-form-modern">
                            @csrf
                            @php $currentSection = null; @endphp
                            @foreach($questions as $qIdx => $question)
                                @if($question->section && $question->section !== $currentSection)
                                    <div class="cmi-sv-section-banner">
                                        <i class="fa fa-folder-open-o"></i> {{ $question->section }}
                                    </div>
                                    @php $currentSection = $question->section; @endphp
                                @endif

                                <div class="cmi-sv-q-card" data-q-card data-q-type="{{ $question->type }}" data-q-required="{{ $question->is_required ? '1' : '0' }}">
                                    <div class="cmi-sv-q-label">
                                        <span class="cmi-sv-q-num">{{ $qIdx + 1 }}</span>
                                        <div>
                                            {!! $question->question !!}
                                            @if($question->is_required)
                                                <span style="color:#dc2626;" title="Obligatoria">*</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($question->type === 'text')
                                        <input type="text" name="question_{{ $question->id }}" class="form-control sv-watch-input"
                                            placeholder="Escribe tu respuesta aquí..." {{ $question->is_required ? 'required' : '' }}>
                                    @elseif($question->type === 'textarea')
                                        <textarea name="question_{{ $question->id }}" class="form-control sv-watch-input" rows="4"
                                            placeholder="Comparte tus comentarios o sugerencias..." {{ $question->is_required ? 'required' : '' }}></textarea>
                                    @elseif($question->type === 'select')
                                        @php $options = array_filter(array_map('trim', explode(',', (string) $question->options))); @endphp
                                        <select name="question_{{ $question->id }}" class="form-control cmi-native-select sv-watch-input" {{ $question->is_required ? 'required' : '' }}>
                                            <option value="" disabled selected>Seleccione una opción...</option>
                                            @foreach($options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($question->type === 'radio')
                                        @php $options = array_filter(array_map('trim', explode(',', (string) $question->options))); @endphp
                                        <div class="cmi-sv-opts-grid">
                                            @foreach($options as $option)
                                                <label class="cmi-sv-opt-pill">
                                                    <input type="radio" class="sv-watch-input" name="question_{{ $question->id }}" value="{{ $option }}" {{ $question->is_required ? 'required' : '' }}>
                                                    <span>{{ $option }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @elseif($question->type === 'checkbox')
                                        @php $options = array_filter(array_map('trim', explode(',', (string) $question->options))); @endphp
                                        <div class="cmi-sv-opts-grid">
                                            @foreach($options as $option)
                                                <label class="cmi-sv-opt-pill">
                                                    <input type="checkbox" class="sv-watch-input" name="question_{{ $question->id }}[]" value="{{ $option }}">
                                                    <span>{{ $option }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @if($question->is_required)
                                            <small style="display:block;margin-top:6px;color:#64748b;font-size:11.5px;">Puedes seleccionar una o varias opciones.</small>
                                        @endif
                                    @endif

                                    <div class="cmi-sv-err-msg"><i class="fa fa-exclamation-triangle"></i> Por favor selecciona al menos una opción para continuar.</div>
                                </div>
                            @endforeach

                            <div style="margin:18px 0 6px;padding:12px 15px;border-radius:12px;background:#f8fafc;border:1.5px solid #cbd5e1;">
                                <label for="survey_accepted" style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:12.8px;color:#334155;line-height:1.5;font-weight:500;">
                                    <input type="checkbox" id="survey_accepted" name="accepted" value="Si" required style="width:17px;height:17px;margin-top:2px;accent-color:#1b5e20;flex-shrink:0;">
                                    <span>
                                        <em style="color:#dc2626;font-style:normal;font-weight:800;">*</em>
                                        Autorizo el tratamiento confidencial de mis respuestas y datos personales conforme a la
                                        <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" rel="noopener" style="color:#1b5e20;font-weight:700;text-decoration:underline;">Política de Protección de Datos (Ley 1581 de 2012)</a>
                                        y <a href="{{ url('politicas-de-privacidad') }}" target="_blank" rel="noopener" style="color:#1b5e20;font-weight:700;text-decoration:underline;">Políticas de Privacidad</a>.
                                    </span>
                                </label>
                                @error('accepted')
                                    <div style="margin-top:6px;font-size:12px;font-weight:700;color:#dc2626;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:16px;padding-top:16px;border-top:1px solid #e2e8f0;">
                                <a href="{{ route('frontoffice.encuestas.index') }}" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;background:#f8fafc;color:#334155 !important;">
                                    <i class="fa fa-arrow-left"></i> Volver a Encuestas
                                </a>
                                <button type="submit" class="cmi-btn-emerald" style="padding:13px 30px;font-size:15px;">
                                    <i class="fa fa-paper-plane"></i> Enviar mis Respuestas
                                </button>
                            </div>
                        </form>
                    </article>
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, acabo de revisar la encuesta: ' . $survey->name,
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

        var cards = Array.prototype.slice.call(document.querySelectorAll('[data-q-card]'));
        var total = cards.length;
        var progText = document.getElementById('svProgressText');
        var progFill = document.getElementById('svProgressFill');

        function isCardAnswered(card) {
            var type = card.getAttribute('data-q-type');
            if (type === 'radio' || type === 'checkbox') {
                return card.querySelectorAll('input:checked').length > 0;
            }
            var inp = card.querySelector('input, textarea, select');
            return inp && String(inp.value || '').trim() !== '';
        }

        function refreshState() {
            var answered = 0;
            cards.forEach(function(card) {
                card.querySelectorAll('.cmi-sv-opt-pill').forEach(function(pill) {
                    var inp = pill.querySelector('input');
                    pill.classList.toggle('is-checked', !!(inp && inp.checked));
                });
                var done = isCardAnswered(card);
                card.classList.toggle('is-answered', done);
                if (done) card.classList.remove('is-error');
                if (done) answered++;
            });
            var pct = total > 0 ? Math.round((answered / total) * 100) : 0;
            if (progText) progText.textContent = answered + ' / ' + total + ' respondidas (' + pct + '%)';
            if (progFill) progFill.style.width = pct + '%';
        }

        document.querySelectorAll('.sv-watch-input').forEach(function(el) {
            el.addEventListener('change', refreshState);
            el.addEventListener('input', refreshState);
        });

        var form = document.getElementById('form-survey');
        if (form) {
            form.addEventListener('submit', function(e) {
                var firstError = null;
                cards.forEach(function(card) {
                    if (card.getAttribute('data-q-type') === 'checkbox' && card.getAttribute('data-q-required') === '1') {
                        if (!isCardAnswered(card)) {
                            card.classList.add('is-error');
                            if (!firstError) firstError = card;
                        }
                    }
                });
                if (firstError) {
                    e.preventDefault();
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }

        refreshState();
    });
})();
</script>
@endsection
