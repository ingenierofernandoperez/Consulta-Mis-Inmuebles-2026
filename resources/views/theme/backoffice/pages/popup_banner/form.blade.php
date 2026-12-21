@extends('theme.backoffice.layouts.admin')

@section('title', ($isEdit ? 'Editar' : 'Nuevo') . ' Banner Ventana Emergente')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .pbf-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(320px, 0.95fr); gap: 20px; align-items: start; }
        @media (max-width: 1120px) { .pbf-grid { grid-template-columns: 1fr; } }

        .pbf-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px;
            margin-bottom: 18px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .pbf-card-title {
            display: flex; align-items: center; gap: 9px; margin: 0 0 14px; padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9; font-size: 14.5px; font-weight: 800; color: #0f172a;
        }
        .pbf-card-title .step-num {
            width: 26px; height: 26px; border-radius: 8px; background: #1b5e20; color: #fff;
            display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 900;
        }
        .pbf-mod-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 9px; }
        @media (max-width: 780px) { .pbf-mod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .pbf-mod-opt {
            border: 2px solid #e2e8f0; border-radius: 11px; padding: 10px; cursor: pointer;
            background: #f8fafc; transition: all 0.16s ease; text-align: left; display: block;
        }
        .pbf-mod-opt:hover { border-color: #6eb04f; background: #f0fdf4; }
        .pbf-mod-opt.active { border-color: #1b5e20; background: #ecfdf5; box-shadow: 0 4px 12px rgba(27, 94, 32, 0.14); }
        .pbf-mod-opt input { display: none; }
        .pbf-mod-opt i { color: #1b5e20; font-size: 20px; display: block; margin-bottom: 4px; }
        .pbf-mod-opt strong { display: block; font-size: 12px; color: #0f172a; font-weight: 800; line-height: 1.25; }
        .pbf-mod-opt span { display: block; font-size: 10.5px; color: #64748b; margin-top: 3px; line-height: 1.3; }

        .pbf-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 12px; }
        @media (max-width: 680px) { .pbf-row { grid-template-columns: 1fr; } }
        .pbf-field { margin-bottom: 12px; }
        .pbf-field label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        .pbf-input, .pbf-select, .pbf-textarea {
            width: 100% !important; box-sizing: border-box !important; border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important; padding: 9px 12px !important; font-size: 13px !important;
            color: #0f172a !important; background: #ffffff !important; height: auto !important;
            margin: 0 !important; box-shadow: none !important; display: block !important;
        }
        .pbf-input:focus, .pbf-select:focus, .pbf-textarea:focus {
            border-color: #1b5e20 !important; outline: none; box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12) !important;
        }
        .pbf-textarea { min-height: 88px; resize: vertical; }
        .pbf-help { display: block; font-size: 11px; color: #64748b; margin-top: 4px; }

        .pbf-theme-row { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }
        @media (max-width: 680px) { .pbf-theme-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .pbf-theme-opt {
            border: 2px solid #e2e8f0; border-radius: 10px; padding: 8px; cursor: pointer; text-align: center; background: #fff;
        }
        .pbf-theme-opt.active { border-color: #1b5e20; background: #f0fdf4; }
        .pbf-theme-opt input { display: none; }
        .pbf-theme-swatch { height: 28px; border-radius: 7px; margin-bottom: 5px; border: 1px solid rgba(15,23,42,0.12); }
        .pbf-theme-opt span { display: block; font-size: 10.5px; font-weight: 700; color: #1e293b; line-height: 1.2; }

        .pbf-switches { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        @media (max-width: 680px) { .pbf-switches { grid-template-columns: 1fr; } }
        .pbf-sw-box {
            display: flex; align-items: center; gap: 10px; padding: 10px 12px;
            border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; cursor: pointer;
        }
        .pbf-sw-box input[type="checkbox"] {
            position: static !important; opacity: 1 !important; pointer-events: auto !important;
            width: 18px; height: 18px; accent-color: #1b5e20; flex-shrink: 0;
        }
        .pbf-sw-box strong { display: block; font-size: 12px; color: #0f172a; }
        .pbf-sw-box small { display: block; font-size: 10.5px; color: #64748b; }

        /* Sticky Live Preview */
        .pbf-preview-sticky { position: sticky; top: 82px; }
        .pbf-stage {
            background: radial-gradient(circle at 50% 30%, #1e293b, #090d16);
            border-radius: 16px; padding: 20px; border: 1px solid #334155;
            box-shadow: 0 18px 46px rgba(15, 23, 42, 0.25);
        }
        .pbf-stage-head {
            display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;
            color: #cbd5e1; font-size: 11.5px; font-weight: 700;
        }
        .pbf-live-card { border-radius: 14px; overflow: hidden; box-shadow: 0 18px 44px rgba(0, 0, 0, 0.45); position: relative; }
        .pbf-live-img-wrap { position: relative; background: #0f172a; overflow: hidden; }
        .pbf-live-img-wrap img { width: 100%; height: 190px; object-fit: cover; display: block; }
        .pbf-live-body { padding: 18px; display: flex; flex-direction: column; gap: 8px; }
        .pbf-live-btns { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 6px; }
        .pbf-live-btn {
            padding: 8px 13px; border-radius: 9px; font-size: 11.5px; font-weight: 800;
            display: inline-flex; align-items: center; gap: 5px;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.popup_banner.index') }}" style="color:black;">Banner Ventana Emergente</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Editar' : 'Nuevo' }}</li>
@endsection

@section('content')
@php
    $selModule = old('module_type', $popup->module_type ?: 'property_sale');
    $selTargetId = old('target_id', $popup->target_id);
    $selTargetKey = old('target_key', $popup->target_key ?: 'arriendos');
    $selTheme = old('theme_style', $popup->theme_style ?: 'emerald');
    $selLayout = old('layout_style', $popup->layout_style ?: 'split');
    $selFreq = old('frequency', $popup->frequency ?: 'once_day');
    $defaultImg = asset('properties/images/main_photo/image_default.png');
    $currentCustomImg = !empty($popup->image) ? asset('images/popups/' . $popup->image) : '';
@endphp
<div class="cmi-bo-wrap">
    <div class="cmi-bo-hero">
        <div class="cmi-bo-hero-left">
            <div class="cmi-bo-hero-icon"><i class="material-icons">{{ $isEdit ? 'tune' : 'add_circle' }}</i></div>
            <div>
                <h5>{{ $isEdit ? 'Editar Banner Ventana Emergente' : 'Crear Banner Ventana Emergente' }}</h5>
                <p>Selecciona el módulo o evento a promocionar, personaliza el estilo, programa la periodicidad y define los botones de participación.</p>
            </div>
        </div>
        <div class="cmi-bo-actions">
            <a href="{{ route('backoffice.popup_banner.index') }}" class="cmi-bo-btn"><i class="material-icons">arrow_back</i> Volver al Listado</a>
        </div>
    </div>

    @if($errors->any())
        <div class="card-panel red lighten-5 red-text text-darken-4" style="border:1px solid #fecaca !important;margin-bottom:16px;">
            <strong>Por favor corrige los siguientes campos:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('backoffice.popup_banner.update', $popup->id) : route('backoffice.popup_banner.store') }}"
        method="POST" enctype="multipart/form-data" id="popupBannerForm">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="pbf-grid">
            {{-- COLUMNA IZQUIERDA: CONFIGURACIÓN --}}
            <div>
                {{-- 1. SELECCIÓN DE MÓDULO / EVENTO --}}
                <div class="pbf-card">
                    <h6 class="pbf-card-title"><span class="step-num">1</span> ¿Qué Módulo o Evento deseas mostrar en la ventana emergente?</h6>
                    <div class="pbf-mod-grid" id="modulePicker">
                        @foreach($moduleOptions as $mKey => $mInfo)
                            <label class="pbf-mod-opt {{ $selModule === $mKey ? 'active' : '' }}" data-module="{{ $mKey }}">
                                <input type="radio" name="module_type" value="{{ $mKey }}" {{ $selModule === $mKey ? 'checked' : '' }}>
                                <i class="material-icons">{{ $mInfo['icon'] }}</i>
                                <strong>{{ $mInfo['label'] }}</strong>
                                <span>{{ $mInfo['desc'] }}</span>
                            </label>
                        @endforeach
                    </div>

                    {{-- Selector dinámico de elemento según el módulo elegido --}}
                    <div id="targetSelectorWrap" style="margin-top:16px;padding:14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:11px;">
                        <div class="pbf-field" style="margin-bottom:0;" id="targetIdBox">
                            <label for="target_id" id="targetIdLabel">Selecciona el registro específico a mostrar *</label>
                            <select name="target_id" id="target_id" class="pbf-select browser-default"></select>
                            <small class="pbf-help">Si dejas el título, descripción o imagen en blanco, el sistema tomará automáticamente los datos actualizados y fotos de este registro.</small>
                        </div>

                        <div class="pbf-field" style="margin-bottom:0;display:none;" id="targetKeyBox">
                            <label for="target_key">Selecciona el Catálogo 3D Interactivo</label>
                            <select name="target_key" id="target_key" class="pbf-select browser-default">
                                @foreach($catalogTargets as $cKey => $cInfo)
                                    <option value="{{ $cKey }}" {{ $selTargetKey === $cKey ? 'selected' : '' }}>{{ $cInfo['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- 2. CONTENIDO EDITORIAL Y MULTIMEDIA --}}
                <div class="pbf-card">
                    <h6 class="pbf-card-title"><span class="step-num">2</span> Identificación, Textos e Imagen</h6>
                    <div class="pbf-row">
                        <div class="pbf-field">
                            <label for="name">Nombre interno de la campaña *</label>
                            <input type="text" id="name" name="name" class="pbf-input" value="{{ old('name', $popup->name) }}"
                                placeholder="Ej: Lanzamiento Apartamento La Pola — Dic 2026" required>
                        </div>
                        <div class="pbf-field">
                            <label for="badge">Etiqueta superior (Badge)</label>
                            <input type="text" id="badge" name="badge" class="pbf-input" value="{{ old('badge', $popup->badge) }}"
                                placeholder="Ej: OPORTUNIDAD EXCLUSIVA · EVENTO ESPECIAL">
                            <small class="pbf-help">Opcional: se autogenera según el módulo elegido si se deja vacío.</small>
                        </div>
                    </div>

                    <div class="pbf-row">
                        <div class="pbf-field">
                            <label for="title">Título Principal (Opcional si enlaza a un registro)</label>
                            <input type="text" id="title" name="title" class="pbf-input" value="{{ old('title', $popup->title) }}"
                                placeholder="Se tomará del inmueble/servicio/noticia si lo dejas vacío">
                        </div>
                        <div class="pbf-field">
                            <label for="subtitle">Subtítulo / Ubicación / Fecha del Evento</label>
                            <input type="text" id="subtitle" name="subtitle" class="pbf-input" value="{{ old('subtitle', $popup->subtitle) }}"
                                placeholder="Ej: Barrio La Pola, Ibagué · Sábado 10:00 AM">
                        </div>
                    </div>

                    <div class="pbf-field">
                        <label for="description">Descripción o Mensaje al Visitante</label>
                        <textarea id="description" name="description" class="pbf-textarea"
                            placeholder="Texto atractivo que invita al visitante a participar, agendar visita o conocer la oferta...">{{ old('description', $popup->description) }}</textarea>
                    </div>

                    <div class="pbf-field" style="margin-bottom:0;">
                        <label for="image_file">Imagen Personalizada (Opcional — reemplaza la foto automática)</label>
                        <input type="file" id="image_file" name="image_file" accept="image/*,.dng,.DNG" class="pbf-input">
                        @if($currentCustomImg)
                            <div style="margin-top:8px;display:flex;align-items:center;gap:12px;">
                                <img src="{{ $currentCustomImg }}" alt="Imagen actual" style="height:56px;border-radius:8px;border:1px solid #cbd5e1;">
                                <label style="display:inline-flex;align-items:center;gap:6px;margin:0;cursor:pointer;">
                                    <input type="checkbox" name="remove_image" value="1" style="position:static;opacity:1;pointer-events:auto;"> Quitar imagen personalizada y usar foto automática
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 3. ESTILO, ELEGANCIA Y DISPOSICIÓN --}}
                <div class="pbf-card">
                    <h6 class="pbf-card-title"><span class="step-num">3</span> Estilo Visual y Elegancia</h6>
                    <div class="pbf-field">
                        <label>Paleta de Tema</label>
                        <div class="pbf-theme-row" id="themePicker">
                            @foreach($themeOptions as $tKey => $tInfo)
                                <label class="pbf-theme-opt {{ $selTheme === $tKey ? 'active' : '' }}" data-theme="{{ $tKey }}">
                                    <input type="radio" name="theme_style" value="{{ $tKey }}" {{ $selTheme === $tKey ? 'checked' : '' }}>
                                    <div class="pbf-theme-swatch" style="background:{{ $tInfo['swatch'] }};"></div>
                                    <span>{{ $tInfo['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pbf-field" style="margin-bottom:0;">
                        <label for="layout_style">Disposición Visual de la Ventana</label>
                        <select name="layout_style" id="layout_style" class="pbf-select browser-default">
                            @foreach($layoutOptions as $lKey => $lLabel)
                                <option value="{{ $lKey }}" {{ $selLayout === $lKey ? 'selected' : '' }}>{{ $lLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- 4. BOTONES DE PARTICIPACIÓN AL VISITANTE --}}
                <div class="pbf-card">
                    <h6 class="pbf-card-title"><span class="step-num">4</span> Botones de Participación e Interacción</h6>
                    <div class="pbf-row">
                        <div class="pbf-field">
                            <label for="primary_btn_text">Texto Botón Principal</label>
                            <input type="text" id="primary_btn_text" name="primary_btn_text" class="pbf-input"
                                value="{{ old('primary_btn_text', $popup->primary_btn_text) }}" placeholder="Auto según módulo (Ej: Ver Inmueble)">
                        </div>
                        <div class="pbf-field">
                            <label for="primary_btn_url">Enlace Botón Principal (Opcional si enlaza módulo)</label>
                            <input type="text" id="primary_btn_url" name="primary_btn_url" class="pbf-input"
                                value="{{ old('primary_btn_url', $popup->primary_btn_url) }}" placeholder="https://consultamisinmuebles.com/...">
                        </div>
                    </div>

                    <div class="pbf-row">
                        <div class="pbf-field">
                            <label for="secondary_btn_text">Texto Botón Secundario (Opcional)</label>
                            <input type="text" id="secondary_btn_text" name="secondary_btn_text" class="pbf-input"
                                value="{{ old('secondary_btn_text', $popup->secondary_btn_text) }}" placeholder="Ej: Ver Revista 3D / Agendar Cita">
                        </div>
                        <div class="pbf-field">
                            <label for="secondary_btn_url">Enlace Botón Secundario (Opcional)</label>
                            <input type="text" id="secondary_btn_url" name="secondary_btn_url" class="pbf-input"
                                value="{{ old('secondary_btn_url', $popup->secondary_btn_url) }}" placeholder="Auto-enlaza Revista 3D si aplica">
                        </div>
                    </div>

                    <div class="pbf-field">
                        <label for="whatsapp_text">Mensaje prellenado de WhatsApp (+57 320 305 2255)</label>
                        <input type="text" id="whatsapp_text" name="whatsapp_text" class="pbf-input"
                            value="{{ old('whatsapp_text', $popup->whatsapp_text) }}" placeholder="Opcional: se genera automáticamente con el código/título del elemento">
                    </div>

                    <div class="pbf-switches">
                        <label class="pbf-sw-box">
                            <input type="checkbox" name="show_flipbook_btn" id="show_flipbook_btn" value="1" {{ old('show_flipbook_btn', $popup->show_flipbook_btn) ? 'checked' : '' }}>
                            <div><strong>Botón Revista / Brochure 3D</strong><small>Agrega enlace automático al flipbook 3D del inmueble o servicio.</small></div>
                        </label>
                        <label class="pbf-sw-box">
                            <input type="checkbox" name="show_whatsapp_btn" id="show_whatsapp_btn" value="1" {{ old('show_whatsapp_btn', $popup->show_whatsapp_btn) ? 'checked' : '' }}>
                            <div><strong>Botón WhatsApp Directo</strong><small>Participación inmediata a +57 320 305 2255.</small></div>
                        </label>
                        <label class="pbf-sw-box">
                            <input type="checkbox" name="show_subscription_form" id="show_subscription_form" value="1" {{ old('show_subscription_form', $popup->show_subscription_form) ? 'checked' : '' }}>
                            <div><strong>Formulario de Suscripción</strong><small>Permite al visitante registrarse a noticias desde el popup.</small></div>
                        </label>
                        <label class="pbf-sw-box">
                            <input type="checkbox" name="show_dismiss_today" id="show_dismiss_today" value="1" {{ old('show_dismiss_today', $popup->show_dismiss_today) ? 'checked' : '' }}>
                            <div><strong>Opción "No mostrar más hoy"</strong><small>Mejora la experiencia permitiendo silenciar el anuncio 24h.</small></div>
                        </label>
                    </div>
                </div>

                {{-- 5. PERIODICIDAD, RETARDO Y PROGRAMACIÓN --}}
                <div class="pbf-card">
                    <h6 class="pbf-card-title"><span class="step-num">5</span> Periodicidad, Programación y Prioridad</h6>
                    <div class="pbf-row">
                        <div class="pbf-field">
                            <label for="frequency">Periodicidad de aparición por visitante *</label>
                            <select name="frequency" id="frequency" class="pbf-select browser-default">
                                @foreach($frequencyOptions as $fKey => $fLabel)
                                    <option value="{{ $fKey }}" {{ $selFreq === $fKey ? 'selected' : '' }}>{{ $fLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pbf-field">
                            <label for="delay_seconds">Retardo antes de mostrarse (segundos: <strong id="delayVal">{{ old('delay_seconds', $popup->delay_seconds ?? 3) }}s</strong>)</label>
                            <input type="range" name="delay_seconds" id="delay_seconds" min="0" max="20" step="1"
                                value="{{ old('delay_seconds', $popup->delay_seconds ?? 3) }}" style="width:100%;accent-color:#1b5e20;margin-top:8px;">
                            <small class="pbf-help">Recomendado: 2–4 segundos para no afectar el rendimiento inicial de la página.</small>
                        </div>
                    </div>

                    <div class="pbf-row">
                        <div class="pbf-field">
                            <label for="starts_at">Fecha y hora de inicio (Opcional)</label>
                            <input type="datetime-local" id="starts_at" name="starts_at" class="pbf-input"
                                value="{{ old('starts_at', $popup->starts_at ? $popup->starts_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        <div class="pbf-field">
                            <label for="ends_at">Fecha y hora de finalización (Opcional)</label>
                            <input type="datetime-local" id="ends_at" name="ends_at" class="pbf-input"
                                value="{{ old('ends_at', $popup->ends_at ? $popup->ends_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>

                    <div class="pbf-row" style="margin-bottom:0;">
                        <div class="pbf-field">
                            <label for="priority">Prioridad (mayor número = se muestra primero)</label>
                            <input type="number" id="priority" name="priority" min="0" max="999" class="pbf-input"
                                value="{{ old('priority', $popup->priority ?? 10) }}">
                        </div>
                        <div class="pbf-field">
                            <label for="active">Estado de Publicación *</label>
                            <select name="active" id="active" class="pbf-select browser-default">
                                <option value="Si" {{ old('active', $popup->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo (Visible según vigencia)</option>
                                <option value="No" {{ old('active', $popup->active ?: 'Si') === 'No' ? 'selected' : '' }}>Inactivo (Borrador)</option>
                            </select>
                        </div>
                    </div>

                    <label class="pbf-sw-box" style="margin-top:12px;">
                        <input type="checkbox" name="show_countdown" id="show_countdown" value="1" {{ old('show_countdown', $popup->show_countdown) ? 'checked' : '' }}>
                        <div><strong>Mostrar cuenta regresiva en vivo</strong><small>Muestra días, horas y minutos restantes si defines una Fecha de finalización.</small></div>
                    </label>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-bottom:24px;">
                    <a href="{{ route('backoffice.popup_banner.index') }}" class="btn grey lighten-3 black-text" style="border-radius:10px;font-weight:700;">Cancelar</a>
                    <button type="submit" class="btn green darken-3 white-text" style="border-radius:10px;font-weight:800;padding:0 26px;">
                        <i class="material-icons left">save</i> {{ $isEdit ? 'Guardar Cambios' : 'Publicar Banner Emergente' }}
                    </button>
                </div>
            </div>

            {{-- COLUMNA DERECHA: VISTA PREVIA EN VIVO --}}
            <div class="pbf-preview-sticky">
                <div class="pbf-stage">
                    <div class="pbf-stage-head">
                        <span><i class="material-icons tiny" style="vertical-align:middle;color:#86efac;">visibility</i> VISTA PREVIA EN VIVO</span>
                        <span id="prevFreqChip" style="background:rgba(255,255,255,0.12);padding:3px 9px;border-radius:999px;font-size:10.5px;"></span>
                    </div>
                    <div id="livePreviewMount"></div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script>
(function() {
    var datasets = {
        property_sale: @json($saleProperties),
        property_rental: @json($rentalProperties),
        service: @json($services),
        post: @json($posts),
        survey: @json($surveys)
    };
    var catalogs = @json($catalogTargets);
    var defaultImg = @json($defaultImg);
    var currentCustomImg = @json($currentCustomImg);
    var initialTargetId = @json((string) $selTargetId);
    var uploadedPreviewUrl = '';

    var themes = {
        emerald: { bg: 'linear-gradient(145deg,#0b192c,#113a23,#1b5e20)', text: '#ffffff', sub: '#bbf7d0', desc: 'rgba(255,255,255,0.88)', badgeBg: 'rgba(110,176,79,0.28)', badgeColor: '#dcfce7' },
        midnight: { bg: 'linear-gradient(145deg,#090d16,#1e293b)', text: '#ffffff', sub: '#fde047', desc: 'rgba(255,255,255,0.85)', badgeBg: 'rgba(253,224,71,0.18)', badgeColor: '#fde047' },
        sapphire: { bg: 'linear-gradient(145deg,#091829,#0e3a52,#1d4ed8)', text: '#ffffff', sub: '#bae6fd', desc: 'rgba(255,255,255,0.88)', badgeBg: 'rgba(56,189,248,0.22)', badgeColor: '#e0f2fe' },
        gold: { bg: 'linear-gradient(145deg,#1c1917,#451a03,#854d0e)', text: '#ffffff', sub: '#fef08a', desc: 'rgba(255,255,255,0.88)', badgeBg: 'rgba(253,224,71,0.22)', badgeColor: '#fef08a' },
        light: { bg: '#ffffff', text: '#0f172a', sub: '#1b5e20', desc: '#475569', badgeBg: '#ecfdf5', badgeColor: '#166534' }
    };

    var labelsByModule = {
        property_sale: 'Escoge el Inmueble en Venta a promocionar:',
        property_rental: 'Escoge el Inmueble en Arriendo a promocionar:',
        service: 'Escoge el Servicio a promocionar:',
        post: 'Escoge la Noticia / Artículo a destacar:',
        survey: 'Escoge la Encuesta Interactiva a promocionar:'
    };

    var targetWrap = document.getElementById('targetSelectorWrap');
    var targetIdBox = document.getElementById('targetIdBox');
    var targetKeyBox = document.getElementById('targetKeyBox');
    var targetSelect = document.getElementById('target_id');
    var targetLabel = document.getElementById('targetIdLabel');
    var targetKeySelect = document.getElementById('target_key');

    function getSelectedModule() {
        var r = document.querySelector('input[name="module_type"]:checked');
        return r ? r.value : 'custom';
    }
    function getSelectedTheme() {
        var r = document.querySelector('input[name="theme_style"]:checked');
        return r ? r.value : 'emerald';
    }

    function populateTargets(mod, keepValue) {
        if (datasets[mod]) {
            targetWrap.style.display = 'block';
            targetIdBox.style.display = 'block';
            targetKeyBox.style.display = 'none';
            targetLabel.textContent = labelsByModule[mod] || 'Selecciona el elemento:';
            var list = datasets[mod] || [];
            targetSelect.innerHTML = '<option value="">— Selecciona un elemento (' + list.length + ' disponibles) —</option>';
            list.forEach(function(item) {
                var opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.label;
                if (keepValue && String(item.id) === String(keepValue)) opt.selected = true;
                targetSelect.appendChild(opt);
            });
        } else if (mod === 'catalog') {
            targetWrap.style.display = 'block';
            targetIdBox.style.display = 'none';
            targetKeyBox.style.display = 'block';
        } else {
            targetWrap.style.display = 'none';
        }
    }

    function esc(s) {
        return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function renderPreview() {
        var mod = getSelectedModule();
        var themeKey = getSelectedTheme();
        var t = themes[themeKey] || themes.emerald;
        var item = null;
        if (datasets[mod] && targetSelect.value) {
            item = datasets[mod].find(function(x) { return String(x.id) === String(targetSelect.value); }) || null;
        }
        var catInfo = (mod === 'catalog') ? (catalogs[targetKeySelect.value] || catalogs.arriendos) : null;

        var badge = document.getElementById('badge').value.trim() || (catInfo ? catInfo.badge : (mod === 'property_sale' ? 'DESTACADO EN VENTA' : (mod === 'property_rental' ? 'DESTACADO EN ARRIENDO' : (mod === 'service' ? 'SERVICIO CERTIFICADO' : (mod === 'post' ? 'NOTICIA INMOBILIARIA' : (mod === 'survey' ? 'ENCUESTA ACTIVA' : (mod === 'glossary' ? '¿SABÍAS QUÉ? · GLOSARIO' : 'EVENTO ESPECIAL')))))));
        var title = document.getElementById('title').value.trim() || (item ? item.title : (catInfo ? catInfo.label : (document.getElementById('name').value.trim() || 'Título de tu ventana emergente')));
        var subtitle = document.getElementById('subtitle').value.trim() || (item ? item.subtitle : 'Consulta Mis Inmuebles S.A.S. · Ibagué');
        var desc = document.getElementById('description').value.trim() || (item ? item.excerpt : (catInfo ? catInfo.desc : 'Aquí aparecerá la descripción del evento, inmueble o servicio configurado.'));
        var price = item && item.price ? item.price : '';
        var img = uploadedPreviewUrl || currentCustomImg || (item && item.image ? item.image : defaultImg);

        var pBtn = document.getElementById('primary_btn_text').value.trim() || (mod === 'property_sale' || mod === 'property_rental' ? 'Ver Ficha del Inmueble' : (mod === 'service' ? 'Conocer Servicio' : (mod === 'post' ? 'Leer Noticia' : (mod === 'survey' ? 'Participar Ahora' : (mod === 'catalog' ? 'Abrir Revista 3D' : 'Ver Más Información')))));
        var sBtn = document.getElementById('secondary_btn_text').value.trim();
        var showFlip = document.getElementById('show_flipbook_btn').checked;
        if (!sBtn && showFlip && (mod === 'property_sale' || mod === 'property_rental' || mod === 'service')) {
            sBtn = mod === 'service' ? 'Ver Brochure 3D' : 'Ver Revista 3D';
        }
        var showWa = document.getElementById('show_whatsapp_btn').checked;
        var showSub = document.getElementById('show_subscription_form').checked;
        var showCountdown = document.getElementById('show_countdown').checked && document.getElementById('ends_at').value;

        var freqSel = document.getElementById('frequency');
        var delayVal = document.getElementById('delay_seconds').value;
        document.getElementById('delayVal').textContent = delayVal + 's';
        document.getElementById('prevFreqChip').textContent = (freqSel.options[freqSel.selectedIndex]?.text || '').split('(')[0].trim() + ' · ' + delayVal + 's';

        var html =
            '<div class="pbf-live-card" style="background:' + t.bg + ';color:' + t.text + ';">' +
                '<div class="pbf-live-img-wrap">' +
                    '<img src="' + esc(img) + '" alt="Vista previa" onerror="this.src=\'' + esc(defaultImg) + '\'">' +
                    (price ? '<span style="position:absolute;bottom:10px;left:10px;background:#fde047;color:#0f172a;padding:4px 11px;border-radius:8px;font-weight:900;font-size:14px;">' + esc(price) + '</span>' : '') +
                    (showCountdown ? '<span style="position:absolute;top:10px;left:10px;background:rgba(15,23,42,0.86);color:#fde047;padding:4px 9px;border-radius:8px;font-size:10.5px;font-weight:800;">⏱ Cuenta regresiva activa</span>' : '') +
                '</div>' +
                '<div class="pbf-live-body">' +
                    '<span style="align-self:flex-start;padding:3px 10px;border-radius:999px;font-size:10px;font-weight:800;background:' + t.badgeBg + ';color:' + t.badgeColor + ';">' + esc(badge) + '</span>' +
                    '<div style="font-size:17px;font-weight:900;line-height:1.2;color:' + t.text + ';">' + esc(title) + '</div>' +
                    '<div style="font-size:11.5px;font-weight:700;color:' + t.sub + ';">' + esc(subtitle) + '</div>' +
                    '<div style="font-size:12px;line-height:1.5;color:' + t.desc + ';">' + esc(desc) + '</div>' +
                    (showSub ? '<div style="margin-top:4px;padding:8px 10px;border-radius:8px;background:rgba(255,255,255,0.1);border:1px dashed rgba(255,255,255,0.3);font-size:11px;">✉ Formulario rápido de suscripción activo</div>' : '') +
                    '<div class="pbf-live-btns">' +
                        '<span class="pbf-live-btn" style="background:#6eb04f;color:#fff;">' + esc(pBtn) + '</span>' +
                        (sBtn ? '<span class="pbf-live-btn" style="background:rgba(255,255,255,0.16);border:1px solid rgba(148,163,184,0.4);color:' + t.text + ';">' + esc(sBtn) + '</span>' : '') +
                        (showWa ? '<span class="pbf-live-btn" style="background:#25d366;color:#fff;">WhatsApp</span>' : '') +
                    '</div>' +
                '</div>' +
            '</div>';
        document.getElementById('livePreviewMount').innerHTML = html;
    }

    document.querySelectorAll('#modulePicker .pbf-mod-opt').forEach(function(el) {
        el.addEventListener('click', function() {
            document.querySelectorAll('#modulePicker .pbf-mod-opt').forEach(function(x) { x.classList.remove('active'); });
            el.classList.add('active');
            var mod = el.getAttribute('data-module');
            el.querySelector('input').checked = true;
            populateTargets(mod, '');
            renderPreview();
        });
    });

    document.querySelectorAll('#themePicker .pbf-theme-opt').forEach(function(el) {
        el.addEventListener('click', function() {
            document.querySelectorAll('#themePicker .pbf-theme-opt').forEach(function(x) { x.classList.remove('active'); });
            el.classList.add('active');
            el.querySelector('input').checked = true;
            renderPreview();
        });
    });

    ['name','badge','title','subtitle','description','primary_btn_text','secondary_btn_text','layout_style','frequency','delay_seconds','ends_at','target_id','target_key','show_flipbook_btn','show_whatsapp_btn','show_subscription_form','show_countdown'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', renderPreview);
            el.addEventListener('change', renderPreview);
        }
    });

    var fileInput = document.getElementById('image_file');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(ev) { uploadedPreviewUrl = ev.target.result; renderPreview(); };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    populateTargets(getSelectedModule(), initialTargetId);
    renderPreview();
})();
</script>
@endsection
