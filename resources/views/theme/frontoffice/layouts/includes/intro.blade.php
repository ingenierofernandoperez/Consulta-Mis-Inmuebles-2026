@php
    $activePopupModel = null;
    $popupData = null;

    try {
        $activePopupModel = \App\Models\PopupBanner::activeForHomepage();
        if ($activePopupModel) {
            $popupData = $activePopupModel->resolvePayload($cmi ?? null);
        }
    } catch (\Throwable $e) {
        $activePopupModel = null;
        $popupData = null;
    }

    // Respaldo elegante automático (Glosario "¿Sabías Qué?" + Suscripción) si no hay campaña personalizada activa
    if (!$popupData) {
        $randomGlossary = null;
        try {
            $randomGlossary = \App\Models\Glossary::where('active', 'Si')->inRandomOrder()->first();
        } catch (\Throwable $e) {
            $randomGlossary = null;
        }
        $agencyNameFallback = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
        $popupData = [
            'id' => null,
            'version_key' => 'default_glossary_v2',
            'module_type' => 'glossary',
            'module_label' => 'Glosario Inmobiliario',
            'module_fa' => 'fa-lightbulb-o',
            'badge' => '¿SABÍAS QUÉ? · GLOSARIO INMOBILIARIO',
            'title' => $randomGlossary ? ('¿Sabías qué es ' . $randomGlossary->name . '?') : ('Bienvenido a ' . $agencyNameFallback),
            'subtitle' => $agencyNameFallback . ' · Tu nuevo comienzo empieza hoy',
            'description' => $randomGlossary
                ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $randomGlossary->description)))), 260)
                : 'Explora inmuebles verificados en arriendo y venta, avalúos certificados R.A.A. / A.N.A. y revistas interactivas 3D.',
            'image' => isset($cmi) && !empty($cmi->long_logo) ? url('images/agencies/long_logo/' . $cmi->long_logo) : asset('properties/images/main_photo/image_default.png'),
            'is_logo_fallback' => true,
            'price_display' => null,
            'old_price_display' => null,
            'meta_pills' => [],
            'primary_btn_text' => $randomGlossary ? 'Explorar Glosario' : 'Ver Inmuebles',
            'primary_btn_url' => $randomGlossary ? (route('frontoffice.glosario.index') . '#' . $randomGlossary->slug) : route('frontoffice.inmuebles.index'),
            'secondary_btn_text' => 'Catálogo 3D Arriendos',
            'secondary_btn_url' => route('frontoffice.catalogo.arriendos') . '#page/1',
            'show_whatsapp_btn' => true,
            'whatsapp_url' => 'https://wa.me/573203052255?text=' . rawurlencode('Hola ' . $agencyNameFallback . ', estoy visitando su página inicial y deseo asesoría inmobiliaria.'),
            'show_subscription_form' => true,
            'show_dismiss_today' => true,
            'show_countdown' => false,
            'ends_at_iso' => null,
            'theme_style' => 'emerald',
            'layout_style' => 'hero_top',
            'frequency' => 'once_day',
            'delay_seconds' => 3,
        ];
    }

    $agencyLogoUrl = isset($cmi) && !empty($cmi->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $defaultFallbackImg = asset('properties/images/main_photo/image_default.png');
    $trackUrl = !empty($popupData['id']) ? route('frontoffice.popup_banner.track', $popupData['id']) : null;
@endphp

<style>
    .cmi-pop-overlay {
        position: fixed;
        inset: 0;
        background: rgba(6, 12, 24, 0.74);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 100050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        opacity: 0;
        transition: opacity 0.28s ease;
    }
    .cmi-pop-overlay.is-open {
        display: flex;
        opacity: 1;
    }
    .cmi-pop-dialog {
        position: relative;
        width: 100%;
        max-width: 820px;
        max-height: 92vh;
        overflow-y: auto;
        border-radius: 20px;
        box-shadow: 0 30px 90px rgba(0, 0, 0, 0.58);
        transform: translateY(18px) scale(0.97);
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }
    .cmi-pop-overlay.is-open .cmi-pop-dialog {
        transform: translateY(0) scale(1);
    }
    .cmi-pop-dialog.layout-hero_top { max-width: 640px; }
    .cmi-pop-dialog.layout-overlay { max-width: 680px; }

    /* Themes */
    .cmi-pop-theme-emerald { background: linear-gradient(145deg, #0b192c 0%, #123c24 54%, #1b5e20 100%); color: #ffffff; }
    .cmi-pop-theme-midnight { background: linear-gradient(145deg, #090d16 0%, #111827 55%, #1e293b 100%); color: #ffffff; }
    .cmi-pop-theme-sapphire { background: linear-gradient(145deg, #091829 0%, #0e3a52 52%, #1d4ed8 100%); color: #ffffff; }
    .cmi-pop-theme-gold { background: linear-gradient(145deg, #1c1917 0%, #451a03 55%, #854d0e 100%); color: #ffffff; }
    .cmi-pop-theme-light { background: #ffffff; color: #0f172a; border-color: #e2e8f0; }

    .cmi-pop-close {
        position: absolute;
        top: 13px;
        right: 13px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(15, 23, 42, 0.72);
        color: #ffffff;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 20;
        transition: all 0.18s ease;
    }
    .cmi-pop-close:hover { background: #dc2626; border-color: #dc2626; transform: rotate(90deg); }

    /* Layouts */
    .cmi-pop-grid-split {
        display: grid;
        grid-template-columns: 0.98fr 1.12fr;
        min-height: 410px;
    }
    @media (max-width: 767px) {
        .cmi-pop-grid-split { grid-template-columns: 1fr; min-height: auto; }
    }
    .cmi-pop-media {
        position: relative;
        background: #0f172a;
        overflow: hidden;
        min-height: 250px;
    }
    .layout-hero_top .cmi-pop-media { height: 220px; min-height: 180px; }
    .cmi-pop-media.is-logo-mode {
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        height: 145px;
        min-height: 145px;
    }
    .cmi-pop-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cmi-pop-media.is-logo-mode img {
        width: auto;
        max-width: 82%;
        max-height: 92px;
        object-fit: contain;
    }
    .cmi-pop-price-tag {
        position: absolute;
        bottom: 14px;
        left: 14px;
        background: #fde047;
        color: #0f172a;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 17px;
        font-weight: 900;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.38);
        display: inline-flex;
        align-items: baseline;
        gap: 7px;
    }
    .cmi-pop-price-tag del { font-size: 12px; font-weight: 700; opacity: 0.65; }

    .cmi-pop-overlay-bg {
        position: relative;
        background-size: cover;
        background-position: center;
        padding: 30px 26px 24px;
    }
    .cmi-pop-overlay-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(160deg, rgba(6, 12, 24, 0.84) 0%, rgba(15, 45, 29, 0.88) 100%);
    }
    .cmi-pop-overlay-bg > .cmi-pop-body { position: relative; z-index: 2; padding: 0; }

    .cmi-pop-body {
        padding: 28px 28px 22px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 11px;
    }
    @media (max-width: 600px) {
        .cmi-pop-body { padding: 20px 18px 18px; }
    }
    .cmi-pop-brand-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-right: 32px;
    }
    .cmi-pop-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        background: rgba(110, 176, 79, 0.25);
        border: 1px solid rgba(134, 239, 172, 0.42);
        color: #dcfce7;
    }
    .cmi-pop-theme-light .cmi-pop-badge {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #166534;
    }
    .cmi-pop-theme-midnight .cmi-pop-badge,
    .cmi-pop-theme-gold .cmi-pop-badge {
        background: rgba(253, 224, 71, 0.16);
        border-color: rgba(253, 224, 71, 0.45);
        color: #fef08a;
    }
    .cmi-pop-title {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        font-size: 23px !important;
        font-weight: 900 !important;
        line-height: 1.2 !important;
        color: inherit !important;
        letter-spacing: -0.02em;
    }
    @media (max-width: 600px) {
        .cmi-pop-title { font-size: 19px !important; }
    }
    .cmi-pop-subtitle {
        font-size: 13px;
        font-weight: 700;
        color: #bbf7d0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .cmi-pop-theme-light .cmi-pop-subtitle { color: #1b5e20; }
    .cmi-pop-theme-midnight .cmi-pop-subtitle,
    .cmi-pop-theme-gold .cmi-pop-subtitle { color: #fde047; }
    .cmi-pop-theme-sapphire .cmi-pop-subtitle { color: #bae6fd; }

    .cmi-pop-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .cmi-pop-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: inherit;
    }
    .cmi-pop-theme-light .cmi-pop-pill {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #1e293b;
    }
    .cmi-pop-desc {
        margin: 0;
        font-size: 13.5px;
        line-height: 1.58;
        opacity: 0.92;
    }

    /* Countdown */
    .cmi-pop-countdown {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid rgba(253, 224, 71, 0.4);
        border-radius: 10px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 800;
        color: #fde047;
        align-self: flex-start;
    }
    .cmi-pop-theme-light .cmi-pop-countdown {
        background: #fefce8;
        color: #854d0e;
        border-color: #fde047;
    }

    /* Buttons */
    .cmi-pop-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 4px;
    }
    .cmi-pop-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 18px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        border: none;
        transition: all 0.18s ease;
        line-height: 1.2;
    }
    .cmi-pop-btn:hover { transform: translateY(-2px); }
    .cmi-pop-btn-primary {
        background: linear-gradient(135deg, #6eb04f, #4d8f34);
        color: #ffffff !important;
        box-shadow: 0 8px 20px rgba(110, 176, 79, 0.38);
    }
    .cmi-pop-btn-secondary {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.34);
        color: #ffffff !important;
    }
    .cmi-pop-theme-light .cmi-pop-btn-secondary {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a !important;
    }
    .cmi-pop-btn-wa {
        background: #25d366;
        color: #ffffff !important;
        box-shadow: 0 8px 20px rgba(37, 211, 102, 0.32);
    }

    /* Inline Subscription */
    .cmi-pop-sub-box {
        margin-top: 4px;
        padding: 13px 14px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }
    .cmi-pop-theme-light .cmi-pop-sub-box {
        background: #f8fafc;
        border-color: #e2e8f0;
    }
    .cmi-pop-sub-row {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 8px;
    }
    @media (max-width: 600px) {
        .cmi-pop-sub-row { grid-template-columns: 1fr; }
    }
    .cmi-pop-sub-input {
        height: 40px !important;
        border-radius: 9px !important;
        border: 1px solid rgba(148, 163, 184, 0.45) !important;
        padding: 0 12px !important;
        font-size: 13px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        width: 100%;
    }
    .cmi-pop-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        font-size: 11.5px;
        opacity: 0.84;
    }
    .cmi-pop-theme-light .cmi-pop-footer { border-top-color: #e2e8f0; }
    .cmi-pop-dismiss-link {
        background: none;
        border: none;
        color: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: underline;
        padding: 0;
    }
</style>

<div class="cmi-pop-overlay" id="cmiPopupOverlay" role="dialog" aria-modal="true" aria-labelledby="cmiPopTitle">
    <div class="cmi-pop-dialog cmi-pop-theme-{{ $popupData['theme_style'] }} layout-{{ $popupData['layout_style'] }}">
        <button type="button" class="cmi-pop-close" id="cmiPopupCloseBtn" aria-label="Cerrar anuncio">&times;</button>

        @if($popupData['layout_style'] === 'overlay')
            <div class="cmi-pop-overlay-bg" style="background-image:url('{{ $popupData['image'] }}');">
        @elseif($popupData['layout_style'] === 'split')
            <div class="cmi-pop-grid-split">
                <div class="cmi-pop-media {{ !empty($popupData['is_logo_fallback']) ? 'is-logo-mode' : '' }}">
                    <img src="{{ $popupData['image'] }}" alt="{{ $popupData['title'] }}"
                        onerror="this.onerror=null;this.src='{{ $defaultFallbackImg }}';">
                    @if(!empty($popupData['price_display']))
                        <div class="cmi-pop-price-tag">
                            <span>{{ $popupData['price_display'] }}</span>
                            @if(!empty($popupData['old_price_display']))
                                <del>{{ $popupData['old_price_display'] }}</del>
                            @endif
                        </div>
                    @endif
                </div>
        @else
            <div>
                <div class="cmi-pop-media {{ !empty($popupData['is_logo_fallback']) ? 'is-logo-mode' : '' }}">
                    <img src="{{ $popupData['image'] }}" alt="{{ $popupData['title'] }}"
                        onerror="this.onerror=null;this.src='{{ $defaultFallbackImg }}';">
                    @if(!empty($popupData['price_display']))
                        <div class="cmi-pop-price-tag">
                            <span>{{ $popupData['price_display'] }}</span>
                            @if(!empty($popupData['old_price_display']))
                                <del>{{ $popupData['old_price_display'] }}</del>
                            @endif
                        </div>
                    @endif
                </div>
        @endif

            <div class="cmi-pop-body">
                <div class="cmi-pop-brand-row">
                    <span class="cmi-pop-badge">
                        <i class="fa {{ $popupData['module_fa'] ?? 'fa-star' }}"></i>
                        {{ $popupData['badge'] }}
                    </span>
                </div>

                <h3 class="cmi-pop-title" id="cmiPopTitle">{{ $popupData['title'] }}</h3>

                @if(!empty($popupData['subtitle']))
                    <div class="cmi-pop-subtitle">
                        <i class="fa fa-map-marker"></i>
                        <span>{{ $popupData['subtitle'] }}</span>
                    </div>
                @endif

                @if($popupData['layout_style'] === 'overlay' && !empty($popupData['price_display']))
                    <div style="display:inline-flex;align-self:flex-start;background:#fde047;color:#0f172a;padding:6px 14px;border-radius:10px;font-weight:900;font-size:17px;">
                        {{ $popupData['price_display'] }}
                    </div>
                @endif

                @if(!empty($popupData['meta_pills']))
                    <div class="cmi-pop-pills">
                        @foreach($popupData['meta_pills'] as $pill)
                            <span class="cmi-pop-pill">
                                <i class="fa {{ $pill['icon'] }}"></i> {{ $pill['text'] }}
                            </span>
                        @endforeach
                    </div>
                @endif

                @if(!empty($popupData['show_countdown']) && !empty($popupData['ends_at_iso']))
                    <div class="cmi-pop-countdown" id="cmiPopCountdown" data-ends="{{ $popupData['ends_at_iso'] }}">
                        <i class="fa fa-clock-o"></i>
                        <span id="cmiPopCountdownText">Calculando tiempo restante...</span>
                    </div>
                @endif

                @if(!empty($popupData['description']))
                    <p class="cmi-pop-desc">{{ $popupData['description'] }}</p>
                @endif

                {{-- Botones de Participación al Visitante --}}
                <div class="cmi-pop-actions">
                    @if(!empty($popupData['primary_btn_url']))
                        <a href="{{ $popupData['primary_btn_url'] }}" class="cmi-pop-btn cmi-pop-btn-primary cmi-pop-track-click"
                            @if(strpos($popupData['primary_btn_url'], '#page/') !== false) target="_blank" rel="noopener" @endif>
                            <i class="fa fa-arrow-right"></i> {{ $popupData['primary_btn_text'] }}
                        </a>
                    @endif

                    @if(!empty($popupData['secondary_btn_url']))
                        <a href="{{ $popupData['secondary_btn_url'] }}" target="_blank" rel="noopener" class="cmi-pop-btn cmi-pop-btn-secondary cmi-pop-track-click">
                            <i class="fa fa-book"></i> {{ $popupData['secondary_btn_text'] }}
                        </a>
                    @endif

                    @if(!empty($popupData['show_whatsapp_btn']) && !empty($popupData['whatsapp_url']))
                        <a href="{{ $popupData['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="cmi-pop-btn cmi-pop-btn-wa cmi-pop-track-click">
                            <i class="fa fa-whatsapp"></i> WhatsApp
                        </a>
                    @endif
                </div>

                {{-- Suscripción opcional integrada --}}
                @if(!empty($popupData['show_subscription_form']))
                    <div class="cmi-pop-sub-box">
                        <div style="font-size:12px;font-weight:700;margin-bottom:8px;">
                            <i class="fa fa-envelope-o"></i> Recibe oportunidades y noticias inmobiliarias en tu correo:
                        </div>
                        <form id="subscription-form" action="{{ route('frontoffice.subscription.store') }}" method="POST">
                            @csrf
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'subscription'])
                            <div id="subscription-message" style="display:none;margin-bottom:8px;padding:8px 10px;border-radius:8px;font-size:12px;font-weight:700;"></div>
                            <div class="cmi-pop-sub-row">
                                <input type="text" name="name" class="cmi-pop-sub-input" placeholder="Tu nombre" required>
                                <input type="email" name="email" class="cmi-pop-sub-input" placeholder="Tu correo electrónico" required>
                                <button type="submit" id="subscription-submit" class="cmi-pop-btn cmi-pop-btn-primary" style="padding:0 16px;height:40px;">
                                    Suscribirme
                                </button>
                            </div>
                            <label style="display:flex;align-items:flex-start;gap:7px;margin-top:8px;font-size:11.2px;line-height:1.4;cursor:pointer;opacity:0.95;">
                                <input type="checkbox" name="accepted" value="Si" required style="margin-top:2px;accent-color:#15803d;flex-shrink:0;">
                                <span>
                                    <em style="color:#dc2626;font-style:normal;font-weight:800;">*</em>
                                    Acepto la <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" rel="noopener" style="text-decoration:underline;font-weight:700;color:inherit;">Política de Protección de Datos Personales (Ley 1581 de 2012)</a> y <a href="{{ url('politicas-de-privacidad') }}" target="_blank" rel="noopener" style="text-decoration:underline;font-weight:700;color:inherit;">Privacidad</a>.
                                </span>
                            </label>
                        </form>
                    </div>
                @endif

                <div class="cmi-pop-footer">
                    <span><i class="fa fa-shield"></i> {{ optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.' }}</span>
                    @if(!empty($popupData['show_dismiss_today']))
                        <button type="button" class="cmi-pop-dismiss-link" id="cmiPopupDismissToday">
                            No volver a mostrar hoy
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var overlay = document.getElementById('cmiPopupOverlay');
    if (!overlay) return;

    var cfg = {
        versionKey: @json('cmi_popup_seen_' . ($popupData['version_key'] ?? 'default')),
        frequency: @json($popupData['frequency'] ?? 'once_day'),
        delayMs: {{ max(0, (int) ($popupData['delay_seconds'] ?? 3)) * 1000 }},
        trackUrl: @json($trackUrl),
        csrf: @json(csrf_token())
    };

    function shouldDisplayPopup() {
        try {
            var now = Date.now();
            var mutedUntil = parseInt(localStorage.getItem(cfg.versionKey + '_mute') || '0', 10);
            if (mutedUntil && now < mutedUntil) return false;

            if (cfg.frequency === 'always') return true;
            if (cfg.frequency === 'once_session') {
                return !sessionStorage.getItem(cfg.versionKey);
            }
            var lastSeen = parseInt(localStorage.getItem(cfg.versionKey) || '0', 10);
            if (!lastSeen) return true;
            if (cfg.frequency === 'once_ever') return false;
            var daysMap = { once_day: 1, every_3_days: 3, once_week: 7 };
            var days = daysMap[cfg.frequency] || 1;
            return (now - lastSeen) >= (days * 86400000);
        } catch (e) {
            return true;
        }
    }

    function markSeen() {
        try {
            var now = String(Date.now());
            sessionStorage.setItem(cfg.versionKey, now);
            localStorage.setItem(cfg.versionKey, now);
        } catch (e) {}
    }

    function trackEvent(eventType) {
        if (!cfg.trackUrl) return;
        try {
            var fd = new FormData();
            fd.append('_token', cfg.csrf);
            fd.append('event', eventType);
            if (navigator.sendBeacon) {
                navigator.sendBeacon(cfg.trackUrl, fd);
            } else {
                fetch(cfg.trackUrl, { method: 'POST', body: fd, keepalive: true }).catch(function() {});
            }
        } catch (e) {}
    }

    function closePopup() {
        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    function openPopup() {
        overlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        markSeen();
        trackEvent('view');
    }

    // Countdown timer
    var cdEl = document.getElementById('cmiPopCountdown');
    if (cdEl) {
        var endTs = new Date(cdEl.getAttribute('data-ends')).getTime();
        var cdTxt = document.getElementById('cmiPopCountdownText');
        function tickCountdown() {
            var diff = Math.max(0, endTs - Date.now());
            if (diff <= 0) {
                cdTxt.textContent = 'Últimas horas de esta campaña';
                return;
            }
            var d = Math.floor(diff / 86400000);
            var h = Math.floor((diff % 86400000) / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            cdTxt.textContent = 'Finaliza en: ' + (d > 0 ? d + 'd ' : '') + String(h).padStart(2,'0') + 'h ' + String(m).padStart(2,'0') + 'm ' + String(s).padStart(2,'0') + 's';
        }
        tickCountdown();
        setInterval(tickCountdown, 1000);
    }

    // Controls
    var closeBtn = document.getElementById('cmiPopupCloseBtn');
    if (closeBtn) closeBtn.addEventListener('click', closePopup);
    overlay.addEventListener('click', function(e) { if (e.target === overlay) closePopup(); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape' && overlay.classList.contains('is-open')) closePopup(); });

    var dismissToday = document.getElementById('cmiPopupDismissToday');
    if (dismissToday) {
        dismissToday.addEventListener('click', function() {
            try { localStorage.setItem(cfg.versionKey + '_mute', String(Date.now() + 86400000)); } catch (e) {}
            closePopup();
        });
    }

    overlay.querySelectorAll('.cmi-pop-track-click').forEach(function(el) {
        el.addEventListener('click', function() { trackEvent('click'); });
    });

    // Subscription AJAX inside popup
    var subForm = document.getElementById('subscription-form');
    if (subForm) {
        subForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var msgDiv = document.getElementById('subscription-message');
            var submitBtn = document.getElementById('subscription-submit');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Enviando...';
            trackEvent('click');
            fetch(subForm.action, {
                method: 'POST',
                body: new FormData(subForm),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json().then(function(d) { return { status: r.status, body: d }; }); })
            .then(function(res) {
                msgDiv.style.display = 'block';
                if (res.status === 200 && res.body.success) {
                    msgDiv.style.background = '#dcfce7';
                    msgDiv.style.color = '#14532d';
                    msgDiv.textContent = res.body.message || '¡Gracias por suscribirte!';
                    subForm.reset();
                } else {
                    msgDiv.style.background = '#fee2e2';
                    msgDiv.style.color = '#991b1b';
                    var firstErr = null;
                    if (res.body && res.body.errors) {
                        var errKeys = Object.keys(res.body.errors);
                        if (errKeys.length && Array.isArray(res.body.errors[errKeys[0]]) && res.body.errors[errKeys[0]].length) {
                            firstErr = res.body.errors[errKeys[0]][0];
                        }
                    }
                    msgDiv.textContent = firstErr || (res.body && res.body.message) || 'El correo ya está registrado o hubo un error.';
                }
                submitBtn.disabled = false;
                submitBtn.textContent = 'Suscribirme';
            })
            .catch(function() {
                msgDiv.style.display = 'block';
                msgDiv.style.background = '#fee2e2';
                msgDiv.style.color = '#991b1b';
                msgDiv.textContent = 'Ocurrió un error de red. Intenta nuevamente.';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Suscribirme';
            });
        });
    }

    if (shouldDisplayPopup()) {
        setTimeout(openPopup, cfg.delayMs);
    }
})();
</script>
