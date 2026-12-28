@php
    $ftCmi = isset($cmi) && is_object($cmi) ? $cmi : null;
    if (!$ftCmi) {
        try {
            $ftCmi = \App\Models\Agency::with(['city', 'state', 'country'])
                ->where('active', 'Si')
                ->orWhere('id', 1)
                ->first();
        } catch (\Throwable $e) {
            $ftCmi = null;
        }
    }

    $ftPosts = collect();
    if (isset($recentPosts) && ($recentPosts instanceof \Illuminate\Support\Collection) && $recentPosts->count() >= 6) {
        $ftPosts = $recentPosts->take(6);
    } else {
        try {
            $ftPosts = \App\Models\Post::where('active', 'Si')
                ->orderBy('created_at', 'DESC')
                ->take(6)
                ->get();
        } catch (\Throwable $e) {
            $ftPosts = isset($recentPosts) && ($recentPosts instanceof \Illuminate\Support\Collection)
                ? $recentPosts->take(6)
                : collect();
        }
    }

    $ftProperties = collect();
    if (isset($recentProperties) && ($recentProperties instanceof \Illuminate\Support\Collection) && $recentProperties->count() >= 6) {
        $ftProperties = $recentProperties->take(6);
    } else {
        try {
            $ftProperties = \App\Models\Property::with(['status', 'category', 'city'])
                ->where('active', 'Si')
                ->orderBy('created_at', 'DESC')
                ->take(6)
                ->get();
        } catch (\Throwable $e) {
            $ftProperties = isset($recentProperties) && ($recentProperties instanceof \Illuminate\Support\Collection)
                ? $recentProperties->take(6)
                : collect();
        }
    }

    $ftTotalProps = 0;
    $ftTotalSvcs = 0;
    try {
        $ftTotalProps = \App\Models\Property::where('active', 'Si')->count();
        $ftTotalSvcs = \App\Models\Service::where('active', 'Si')->count();
    } catch (\Throwable $e) {
        $ftTotalProps = 0;
        $ftTotalSvcs = 0;
    }

    $ftAgencyName = optional($ftCmi)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $ftAddress = optional($ftCmi)->address ?: 'Cra 3 # 8-39 Edificio Escorial Oficina T6 Barrio La Pola';
    $ftCity = optional(optional($ftCmi)->city)->city_name ?: 'Ibagué';
    $ftState = optional(optional($ftCmi)->state)->state_name ?: 'Tolima';
    $ftCountry = optional(optional($ftCmi)->country)->country_name ?: 'Colombia';
    $ftZip = optional($ftCmi)->zipcode ?: '730001';
    $ftEmail = optional($ftCmi)->email ?: 'info@consultamisinmuebles.com';
    $ftRawPhone = optional($ftCmi)->movil ?: '3203052255';
    $ftDigits = preg_replace('/\D+/', '', (string) $ftRawPhone) ?: '3203052255';
    if (strlen($ftDigits) === 10) {
        $ftWaNumber = '57' . $ftDigits;
        $ftPhoneDisplay = '+57 ' . substr($ftDigits, 0, 3) . ' ' . substr($ftDigits, 3, 3) . ' ' . substr($ftDigits, 6);
    } else {
        $ftWaNumber = $ftDigits;
        $ftPhoneDisplay = '+' . $ftDigits;
    }
    $ftLogoFile = optional($ftCmi)->long_logo;
    $ftLogoUrl = $ftLogoFile ? url('images/agencies/long_logo/' . $ftLogoFile) : null;
    $ftMapsQuery = rawurlencode(trim($ftAddress . ', ' . $ftCity . ', ' . $ftState . ', ' . $ftCountry));
    $ftWaHref = 'https://wa.me/' . $ftWaNumber . '?text=' . rawurlencode('Hola Consulta Mis Inmuebles S.A.S., solicito asesoría inmobiliaria.');
    $ftPdfUrl = url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf');
    $ftSubscribeAction = \Illuminate\Support\Facades\Route::has('frontoffice.subscription.store')
        ? route('frontoffice.subscription.store')
        : url('suscripcion');
    $ftSubscribePageUrl = \Illuminate\Support\Facades\Route::has('frontoffice.suscribirme')
        ? route('frontoffice.suscribirme')
        : url('suscribirme');
@endphp

<style>
    /* ============================================================
       CONSULTA MIS INMUEBLES — FOOTER MODERNO Y DINÁMICO
       ============================================================ */
    #page-footer.cmi-ft {
        position: relative;
        width: 100%;
        color: #cbd5e1;
        font-family: inherit;
        overflow: hidden;
        background: #071910 !important;
    }
    #page-footer.cmi-ft .inner {
        display: block !important;
        width: 100% !important;
        background: transparent !important;
    }
    #page-footer.cmi-ft *,
    #page-footer.cmi-ft *::before,
    #page-footer.cmi-ft *::after {
        box-sizing: border-box;
    }
    #page-footer.cmi-ft .cmi-ft-container {
        width: 100%;
        max-width: 1380px;
        margin: 0 auto;
        padding: 0 24px;
    }
    body.cmi-fullwidth-page #page-footer.cmi-ft .cmi-ft-container {
        max-width: 1520px;
        padding: 0 28px;
    }

    /* Franja superior brillante */
    .cmi-ft-accent-bar {
        height: 4px;
        width: 100%;
        background: linear-gradient(90deg, #1b5e20 0%, #6eb04f 35%, #f5c451 65%, #22c55e 100%);
    }

    /* Bloque principal */
    #page-footer.cmi-ft #footer-main {
        position: relative;
        background:
            radial-gradient(circle at 12% 18%, rgba(110, 176, 79, 0.17), transparent 42%),
            radial-gradient(circle at 88% 82%, rgba(245, 196, 81, 0.11), transparent 40%),
            linear-gradient(160deg, #071910 0%, #0b2416 48%, #07180f 100%) !important;
        padding: 46px 0 38px !important;
        color: #cbd5e1 !important;
    }

    /* Cinta superior CTA + Boletín AJAX */
    .cmi-ft-cta-ribbon {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        gap: 26px;
        align-items: center;
        padding: 26px 28px;
        margin-bottom: 42px;
        border-radius: 20px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.065), rgba(110, 176, 79, 0.09));
        border: 1px solid rgba(134, 239, 172, 0.22);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.26);
        backdrop-filter: blur(8px);
    }
    .cmi-ft-cta-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(245, 196, 81, 0.16);
        border: 1px solid rgba(245, 196, 81, 0.42);
        color: #fde68a;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    .cmi-ft-cta-title {
        margin: 0 0 8px !important;
        font-size: 22px !important;
        font-weight: 800 !important;
        line-height: 1.25 !important;
        color: #ffffff !important;
    }
    .cmi-ft-cta-title span {
        color: #86efac;
    }
    .cmi-ft-cta-sub {
        margin: 0 0 14px !important;
        font-size: 13.5px !important;
        line-height: 1.55 !important;
        color: #cbd5e1 !important;
    }
    .cmi-ft-kpi-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .cmi-ft-kpi-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.11);
        font-size: 12px;
        font-weight: 700;
        color: #e2e8f0;
    }
    .cmi-ft-kpi-pill i {
        color: #86efac;
    }

    /* Mini formulario boletín dentro del footer */
    .cmi-ft-sub-box {
        background: rgba(5, 18, 11, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        padding: 18px 20px;
    }
    .cmi-ft-sub-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 11px;
        font-size: 13px;
        font-weight: 700;
        color: #ffffff;
    }
    .cmi-ft-sub-head small {
        font-size: 11px;
        font-weight: 700;
        color: #86efac;
    }
    .cmi-ft-sub-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr auto;
        gap: 8px;
    }
    .cmi-ft-sub-input {
        width: 100%;
        height: 40px !important;
        padding: 0 12px !important;
        border-radius: 10px !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        font-size: 13px !important;
        outline: none !important;
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .cmi-ft-sub-input::placeholder {
        color: rgba(226, 232, 240, 0.65) !important;
    }
    .cmi-ft-sub-input:focus {
        border-color: #6eb04f !important;
        background: rgba(255, 255, 255, 0.13) !important;
    }
    .cmi-ft-sub-btn {
        height: 40px;
        padding: 0 18px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #22863a, #6eb04f);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        box-shadow: 0 8px 18px rgba(34, 134, 58, 0.35);
        transition: transform 0.18s ease, filter 0.18s ease;
    }
    .cmi-ft-sub-btn:hover {
        transform: translateY(-1px);
        filter: brightness(1.08);
    }
    .cmi-ft-sub-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }
    .cmi-ft-sub-hd {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin: 10px 0 0 !important;
        font-size: 11.3px;
        line-height: 1.45;
        color: #cbd5e1;
        cursor: pointer;
        font-weight: 500;
    }
    .cmi-ft-sub-hd input {
        width: 15px;
        height: 15px;
        margin-top: 2px;
        accent-color: #6eb04f;
        flex-shrink: 0;
        cursor: pointer;
    }
    .cmi-ft-sub-hd a {
        color: #86efac !important;
        text-decoration: underline;
        font-weight: 700;
    }
    .cmi-ft-sub-msg {
        display: none;
        margin-top: 10px;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 12.2px;
        font-weight: 700;
        line-height: 1.4;
    }
    .cmi-ft-sub-msg.is-ok {
        display: block;
        background: rgba(34, 197, 94, 0.18);
        border: 1px solid rgba(134, 239, 172, 0.45);
        color: #dcfce7;
    }
    .cmi-ft-sub-msg.is-err {
        display: block;
        background: rgba(239, 68, 68, 0.18);
        border: 1px solid rgba(252, 165, 165, 0.45);
        color: #fee2e2;
    }

    /* Grid principal 4 columnas — altura perfectamente igualada */
    .cmi-ft-grid {
        display: grid;
        grid-template-columns: 1.15fr 1.2fr 1.05fr 0.95fr;
        gap: 30px;
        align-items: stretch;
    }
    .cmi-ft-col {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    #page-footer.cmi-ft .cmi-ft-col article {
        margin-bottom: 0 !important;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        height: 100%;
    }
    .cmi-ft-push-bottom {
        margin-top: auto !important;
    }

    /* Bloques enriquecidos Columna 1 */
    .cmi-ft-section-mini-lbl {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #fde68a;
        margin: 14px 0 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .cmi-ft-specs-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }
    .cmi-ft-spec-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        color: #e2e8f0 !important;
        font-size: 11.4px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }
    .cmi-ft-spec-pill i { color: #86efac; font-size: 11.5px; flex-shrink: 0; }
    .cmi-ft-spec-pill:hover {
        background: rgba(110, 176, 79, 0.18);
        border-color: rgba(134, 239, 172, 0.4);
        color: #ffffff !important;
    }
    .cmi-ft-leader-card {
        margin-top: 14px;
        padding: 11px 13px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(110, 176, 79, 0.13), rgba(245, 196, 81, 0.08));
        border: 1px solid rgba(134, 239, 172, 0.24);
        font-size: 11.8px;
        line-height: 1.48;
        color: #cbd5e1;
    }
    .cmi-ft-leader-card strong {
        display: block;
        color: #ffffff;
        font-size: 12.6px;
        margin-bottom: 2px;
    }
    .cmi-ft-leader-card span {
        color: #fde68a;
        font-weight: 700;
        font-size: 11.2px;
    }

    /* Bloque Avalúos Certificados Columna 3 */
    .cmi-ft-appraisal-box {
        padding: 11px 13px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(245, 196, 81, 0.12), rgba(110, 176, 79, 0.08));
        border: 1px solid rgba(245, 196, 81, 0.3);
        margin-bottom: 12px;
    }
    .cmi-ft-appraisal-title {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #fde68a;
        margin-bottom: 6px;
    }
    .cmi-ft-appraisal-line {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        color: #e2e8f0;
        line-height: 1.45;
        margin-bottom: 3px;
    }
    .cmi-ft-appraisal-line a {
        color: #ffffff !important;
        font-weight: 700;
        text-decoration: none !important;
        word-break: break-word;
    }
    .cmi-ft-appraisal-line a:hover { color: #fde68a !important; }
    .cmi-ft-appraisal-line i { color: #fde68a; width: 14px; text-align: center; flex-shrink: 0; }
    .cmi-ft-col-title {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 0 0 18px !important;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 15px !important;
        font-weight: 800 !important;
        letter-spacing: 0.02em;
        color: #ffffff !important;
        position: relative;
    }
    .cmi-ft-col-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 44px;
        height: 2px;
        border-radius: 99px;
        background: linear-gradient(90deg, #6eb04f, #f5c451);
    }
    .cmi-ft-col-title-left {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .cmi-ft-col-title-left i {
        color: #86efac;
        font-size: 15px;
    }

    /* Columna 1: Identidad */
    .cmi-ft-brand-card {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 9px 14px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25);
        margin-bottom: 14px;
        text-decoration: none !important;
        transition: transform 0.2s ease;
    }
    .cmi-ft-brand-card:hover {
        transform: translateY(-2px);
    }
    .cmi-ft-brand-card img {
        max-height: 36px;
        width: auto;
        display: block;
    }
    .cmi-ft-slogan {
        display: inline-block;
        font-size: 13px;
        font-weight: 800;
        color: #fde68a;
        margin-bottom: 10px;
        letter-spacing: 0.01em;
    }
    .cmi-ft-about-text {
        margin: 0 0 16px !important;
        font-size: 13.2px !important;
        line-height: 1.68 !important;
        color: #cbd5e1 !important;
        text-align: left !important;
    }
    .cmi-ft-about-text strong {
        color: #86efac;
    }
    .cmi-ft-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 16px;
    }
    .cmi-ft-social {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.13);
        color: #ffffff !important;
        font-size: 15px;
        text-decoration: none !important;
        transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .cmi-ft-social:hover {
        transform: translateY(-3px);
        color: #ffffff !important;
    }
    .cmi-ft-social.is-fb:hover { background: #1877f2; border-color: #1877f2; box-shadow: 0 8px 16px rgba(24,119,242,0.35); }
    .cmi-ft-social.is-ig:hover { background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af); border-color: #dd2a7b; box-shadow: 0 8px 16px rgba(221,42,123,0.35); }
    .cmi-ft-social.is-yt:hover { background: #ff0000; border-color: #ff0000; box-shadow: 0 8px 16px rgba(255,0,0,0.35); }
    .cmi-ft-social.is-tw:hover { background: #0f172a; border-color: #94a3b8; box-shadow: 0 8px 16px rgba(15,23,42,0.45); }
    .cmi-ft-social.is-wa:hover { background: #25d366; border-color: #25d366; box-shadow: 0 8px 16px rgba(37,211,102,0.35); }

    .cmi-ft-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }
    .cmi-ft-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(110, 176, 79, 0.14);
        border: 1px solid rgba(134, 239, 172, 0.26);
        color: #bbf7d0;
    }

    /* Columna 2: Switcher Dinámico Noticias / Inmuebles */
    .cmi-ft-tabs {
        display: inline-flex;
        padding: 3px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        gap: 3px;
    }
    .cmi-ft-tab-btn {
        border: none;
        background: transparent;
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cmi-ft-tab-btn.is-active {
        background: linear-gradient(135deg, #22863a, #6eb04f);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(34, 134, 58, 0.35);
    }
    .cmi-ft-tab-panel {
        display: none;
    }
    .cmi-ft-tab-panel.is-active {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        gap: 9px;
        animation: cmiFtFade 0.25s ease;
    }
    @keyframes cmiFtFade {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .cmi-ft-card {
        display: grid;
        grid-template-columns: 74px minmax(0, 1fr);
        gap: 11px;
        align-items: center;
        padding: 8px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        text-decoration: none !important;
        transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }
    .cmi-ft-card:hover {
        transform: translateX(4px);
        background: rgba(110, 176, 79, 0.12);
        border-color: rgba(134, 239, 172, 0.34);
    }
    .cmi-ft-card-thumb {
        width: 74px;
        height: 54px;
        border-radius: 9px;
        overflow: hidden;
        background: #0f2e1c;
        position: relative;
        flex-shrink: 0;
    }
    .cmi-ft-card-thumb img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        display: block;
        transition: transform 0.35s ease;
    }
    .cmi-ft-card:hover .cmi-ft-card-thumb img {
        transform: scale(1.08);
    }
    .cmi-ft-card-body h4 {
        margin: 0 0 5px !important;
        font-size: 12.6px !important;
        font-weight: 700 !important;
        line-height: 1.32 !important;
        color: #f8fafc !important;
    }
    .cmi-ft-card-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        font-size: 11px;
        color: #94a3b8;
    }
    .cmi-ft-card-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 999px;
        background: rgba(110, 176, 79, 0.22);
        color: #bbf7d0;
        font-size: 10.8px;
        font-weight: 800;
    }
    .cmi-ft-card-pill.is-gold {
        background: rgba(245, 196, 81, 0.18);
        color: #fde68a;
    }
    .cmi-ft-more-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 4px;
        font-size: 12.2px;
        font-weight: 800;
        color: #86efac !important;
        text-decoration: none !important;
        transition: gap 0.2s ease, color 0.2s ease;
    }
    .cmi-ft-more-link:hover {
        gap: 9px;
        color: #fde68a !important;
    }

    /* Columna 3: Contacto + Horario en Vivo + Traductor */
    .cmi-ft-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(34, 197, 94, 0.14);
        border: 1px solid rgba(134, 239, 172, 0.32);
        color: #dcfce7;
        font-size: 11.5px;
        font-weight: 700;
        margin-bottom: 14px;
    }
    .cmi-ft-status-badge.is-after {
        background: rgba(245, 196, 81, 0.14);
        border-color: rgba(245, 196, 81, 0.35);
        color: #fef3c7;
    }
    .cmi-ft-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.25);
        animation: cmiFtPulse 2s infinite;
        flex-shrink: 0;
    }
    .cmi-ft-status-badge.is-after .cmi-ft-status-dot {
        background: #f5c451;
        box-shadow: 0 0 0 4px rgba(245, 196, 81, 0.25);
    }
    @keyframes cmiFtPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.18); opacity: 0.72; }
    }
    .cmi-ft-contact-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 16px;
    }
    .cmi-ft-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.045);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .cmi-ft-contact-item:hover {
        background: rgba(255, 255, 255, 0.075);
        border-color: rgba(134, 239, 172, 0.28);
    }
    .cmi-ft-contact-ico {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: rgba(110, 176, 79, 0.18);
        color: #86efac;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .cmi-ft-contact-txt {
        flex: 1;
        min-width: 0;
        font-size: 12.5px;
        line-height: 1.45;
        color: #e2e8f0;
    }
    .cmi-ft-contact-txt small {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 2px;
    }
    .cmi-ft-contact-txt a {
        color: #ffffff !important;
        font-weight: 700;
        text-decoration: none !important;
        word-break: break-word;
    }
    .cmi-ft-contact-txt a:hover {
        color: #86efac !important;
    }
    .cmi-ft-copy-btn {
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.07);
        color: #e2e8f0;
        border-radius: 8px;
        padding: 4px 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .cmi-ft-copy-btn:hover {
        background: #6eb04f;
        border-color: #6eb04f;
        color: #ffffff;
    }

    /* Caja Traductor Google */
    .cmi-ft-translate-box {
        padding: 11px 13px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .cmi-ft-translate-label {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 11.5px;
        font-weight: 800;
        color: #fde68a;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 8px;
    }
    #page-footer.cmi-ft #google_translate_element .goog-te-gadget-simple {
        background-color: #ffffff !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        width: 100%;
        display: inline-flex;
        align-items: center;
    }
    #page-footer.cmi-ft #google_translate_element .goog-te-gadget-simple a {
        color: #0f172a !important;
        font-weight: 700 !important;
    }

    /* Columna 4: Enlaces útiles */
    .cmi-ft-links {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cmi-ft-links li a {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 6px 8px;
        border-radius: 9px;
        color: #cbd5e1 !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }
    .cmi-ft-links li a i {
        width: 16px;
        text-align: center;
        font-size: 12px;
        color: #6eb04f;
        transition: transform 0.18s ease, color 0.18s ease;
    }
    .cmi-ft-links li a:hover {
        background: rgba(110, 176, 79, 0.14);
        color: #ffffff !important;
        padding-left: 12px;
    }
    .cmi-ft-links li a:hover i {
        transform: translateX(2px);
        color: #fde68a;
    }
    .cmi-ft-bookmark-btn::before,
    .cmi-ft-bookmark-btn::after {
        content: none !important;
        display: none !important;
    }
    .cmi-ft-bookmark-btn {
        margin-top: auto;
        width: 100%;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 12px !important;
        border-radius: 10px !important;
        border: 1px dashed rgba(245, 196, 81, 0.45);
        background: rgba(245, 196, 81, 0.09);
        color: #fde68a !important;
        font-size: 12.3px !important;
        font-weight: 700 !important;
        cursor: pointer;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .cmi-ft-bookmark-btn:hover {
        background: rgba(245, 196, 81, 0.2);
        border-style: solid;
        color: #ffffff !important;
    }
    .cmi-ft-bookmark-tip {
        display: none;
        margin-top: 6px;
        padding: 7px 10px;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(134, 239, 172, 0.3);
        font-size: 11.2px;
        color: #dcfce7;
        line-height: 1.4;
    }
    .cmi-ft-bookmark-tip.is-show {
        display: block;
    }

    /* Barra inferior Copyright (espacio seguro para botón flotante WhatsApp) */
    #page-footer.cmi-ft #footer-copyright {
        display: block !important;
        background: #041009 !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 18px 0 !important;
        color: #94a3b8 !important;
    }
    .cmi-ft-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding-right: 76px;
    }
    .cmi-ft-copy-text {
        font-size: 12.8px;
        line-height: 1.55;
        color: #94a3b8;
    }
    .cmi-ft-copy-text strong {
        color: #e2e8f0;
    }
    .cmi-ft-copy-text a {
        color: #86efac !important;
        font-weight: 700;
        text-decoration: none !important;
    }
    .cmi-ft-copy-text a:hover {
        color: #fde68a !important;
        text-decoration: underline !important;
    }
    .cmi-ft-bottom-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .cmi-ft-legal-mini {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
    }
    .cmi-ft-legal-mini a {
        color: #94a3b8 !important;
        text-decoration: none !important;
        transition: color 0.18s ease;
    }
    .cmi-ft-legal-mini a:hover {
        color: #86efac !important;
    }
    .cmi-ft-top-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(110, 176, 79, 0.24), rgba(245, 196, 81, 0.2));
        border: 1px solid rgba(134, 239, 172, 0.42);
        color: #ffffff !important;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.18s ease, background 0.18s ease;
    }
    .cmi-ft-top-btn:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #22863a, #6eb04f);
        color: #ffffff !important;
    }

    /* Responsive */
    @media (max-width: 1140px) {
        .cmi-ft-cta-ribbon {
            grid-template-columns: 1fr;
            gap: 18px;
        }
        .cmi-ft-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 28px;
        }
    }
    @media (max-width: 767px) {
        #page-footer.cmi-ft #footer-main {
            padding: 32px 0 28px !important;
        }
        #page-footer.cmi-ft .cmi-ft-container {
            padding: 0 16px !important;
        }
        .cmi-ft-cta-ribbon {
            padding: 18px 16px;
            margin-bottom: 28px;
        }
        .cmi-ft-cta-title {
            font-size: 18px !important;
        }
        .cmi-ft-sub-grid {
            grid-template-columns: 1fr;
        }
        .cmi-ft-grid {
            grid-template-columns: 1fr;
            gap: 26px;
        }
        .cmi-ft-bottom-inner {
            padding-right: 0;
            padding-bottom: 58px;
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<footer id="page-footer" class="cmi-ft">
    <div class="cmi-ft-accent-bar"></div>
    <div class="inner">
        <aside id="footer-main">
            <div class="cmi-ft-container">
                {{-- CINTA SUPERIOR DINÁMICA: CTA + BOLETÍN EN VIVO --}}
                <div class="cmi-ft-cta-ribbon">
                    <div>
                        <span class="cmi-ft-cta-kicker">
                            <i class="fa fa-star"></i> Ecosistema Inmobiliario Confiable
                        </span>
                        <h2 class="cmi-ft-cta-title">
                            Encuentra tu próximo hogar o <span>consigna tu inmueble</span> hoy mismo
                        </h2>
                        <p class="cmi-ft-cta-sub">
                            Asesoría integral en arriendos, ventas, avalúos certificados R.A.A. y propiedad horizontal en Ibagué, el Tolima y toda Colombia.
                        </p>
                        <div class="cmi-ft-kpi-strip">
                            @if($ftTotalProps > 0)
                                <span class="cmi-ft-kpi-pill">
                                    <i class="fa fa-home"></i> {{ $ftTotalProps }}+ Inmuebles Verificados
                                </span>
                            @endif
                            @if($ftTotalSvcs > 0)
                                <span class="cmi-ft-kpi-pill">
                                    <i class="fa fa-briefcase"></i> {{ $ftTotalSvcs }}+ Servicios Expertos
                                </span>
                            @endif
                            <a href="{{ $ftWaHref }}" target="_blank" rel="noopener noreferrer" class="cmi-ft-kpi-pill" style="text-decoration:none;background:rgba(37,211,102,0.16);border-color:rgba(37,211,102,0.45);color:#dcfce7;">
                                <i class="fa fa-whatsapp" style="color:#4ade80;"></i> Asesoría Inmediata
                            </a>
                        </div>
                    </div>

                    <div class="cmi-ft-sub-box">
                        <div class="cmi-ft-sub-head">
                            <span><i class="fa fa-bell" style="color:#fde68a;"></i> Recibe oportunidades y rebajas en tu correo</span>
                            <small>100% Gratis</small>
                        </div>
                        <form id="cmi-footer-sub-form" action="{{ $ftSubscribeAction }}" method="POST" novalidate>
                            @csrf
                            <input type="hidden" name="source" value="public">
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'subscription'])
                            <div class="cmi-ft-sub-grid">
                                <input type="text" id="cmi-ft-sub-name" name="name" class="cmi-ft-sub-input"
                                    placeholder="Tu nombre *" required autocomplete="name">
                                <input type="email" id="cmi-ft-sub-email" name="email" class="cmi-ft-sub-input"
                                    placeholder="Tu correo electrónico *" required autocomplete="email">
                                <button type="submit" id="cmi-ft-sub-btn" class="cmi-ft-sub-btn">
                                    <i class="fa fa-paper-plane"></i> Suscribirme
                                </button>
                            </div>
                            <label class="cmi-ft-sub-hd" for="cmi-ft-sub-accepted">
                                <input type="checkbox" id="cmi-ft-sub-accepted" name="accepted" value="Si" required>
                                <span>
                                    <em style="color:#f87171;font-style:normal;font-weight:800;">*</em>
                                    Autorizo el tratamiento de mis datos personales (<a href="{{ $ftPdfUrl }}" target="_blank" rel="noopener">Ley 1581 de 2012</a> y <a href="{{ url('politicas-de-privacidad') }}" target="_blank" rel="noopener">Privacidad</a>).
                                </span>
                            </label>
                            <div id="cmi-ft-sub-msg" class="cmi-ft-sub-msg" role="status" aria-live="polite"></div>
                        </form>
                    </div>
                </div>

                {{-- GRID PRINCIPAL 4 COLUMNAS --}}
                <div class="cmi-ft-grid">
                    {{-- COLUMNA 1: NOSOTROS Y REDES --}}
                    <div class="cmi-ft-col">
                        <article>
                            <h3 class="cmi-ft-col-title">
                                <span class="cmi-ft-col-title-left"><i class="fa fa-building-o"></i> Nosotros</span>
                            </h3>

                            @if($ftLogoUrl)
                                <a href="{{ url('/') }}" class="cmi-ft-brand-card" title="{{ $ftAgencyName }}">
                                    <img src="{{ $ftLogoUrl }}" alt="{{ $ftAgencyName }}" loading="lazy" decoding="async">
                                </a>
                            @endif

                            <div><span class="cmi-ft-slogan">“¡Tu nuevo comienzo, empieza hoy!”</span></div>

                            <p class="cmi-ft-about-text">
                                En <strong>{{ $ftAgencyName }}</strong> facilitamos los sueños inmobiliarios de familias, inversionistas y empresas mediante intermediación transparente, avalúos certificados y asesoría experta en bienes raíces.
                            </p>

                            <div class="cmi-ft-socials" aria-label="Redes sociales oficiales">
                                <a href="https://facebook.com/consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-ft-social is-fb" title="Facebook" aria-label="Facebook">
                                    <i class="fa fa-facebook"></i>
                                </a>
                                <a href="https://instagram.com/consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-ft-social is-ig" title="Instagram" aria-label="Instagram">
                                    <i class="fa fa-instagram"></i>
                                </a>
                                <a href="https://www.youtube.com/@consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-ft-social is-yt" title="YouTube" aria-label="YouTube">
                                    <i class="fa fa-youtube-play"></i>
                                </a>
                                <a href="https://twitter.com/InmueblesCMI" target="_blank" rel="noopener noreferrer" class="cmi-ft-social is-tw" title="X / Twitter" aria-label="Twitter">
                                    <i class="fa fa-twitter"></i>
                                </a>
                                <a href="{{ $ftWaHref }}" target="_blank" rel="noopener noreferrer" class="cmi-ft-social is-wa" title="WhatsApp {{ $ftPhoneDisplay }}" aria-label="WhatsApp">
                                    <i class="fa fa-whatsapp"></i>
                                </a>
                            </div>

                            <div class="cmi-ft-badges">
                                <span class="cmi-ft-badge"><i class="fa fa-shield"></i> Ley 1581</span>
                                <span class="cmi-ft-badge"><i class="fa fa-certificate"></i> R.A.A. / A.N.A.</span>
                                <span class="cmi-ft-badge"><i class="fa fa-check-circle"></i> NIT 901575056-8</span>
                            </div>

                            <div class="cmi-ft-section-mini-lbl">
                                <i class="fa fa-star"></i> Áreas de Especialidad
                            </div>
                            <div class="cmi-ft-specs-grid">
                                <a href="{{ url('inmuebles-en-arriendo') }}" class="cmi-ft-spec-pill"><i class="fa fa-key"></i> Arriendos Seguros</a>
                                <a href="{{ url('inmuebles-en-venta') }}" class="cmi-ft-spec-pill"><i class="fa fa-home"></i> Ventas y Permutas</a>
                                <a href="{{ url('servicios') }}" class="cmi-ft-spec-pill"><i class="fa fa-certificate"></i> Avalúos R.A.A.</a>
                                <a href="{{ url('servicios') }}" class="cmi-ft-spec-pill"><i class="fa fa-balance-scale"></i> Asesoría Jurídica</a>
                                <a href="{{ url('entidades') }}" class="cmi-ft-spec-pill"><i class="fa fa-university"></i> Entidades Colombia</a>
                                <a href="{{ url('simulador-credito-hipotecario') }}" class="cmi-ft-spec-pill"><i class="fa fa-calculator"></i> Simuladores 2026</a>
                            </div>

                            <div class="cmi-ft-section-mini-lbl">
                                <i class="fa fa-book"></i> Revistas y Catálogos 3D
                            </div>
                            <div class="cmi-ft-specs-grid">
                                <a href="{{ url('catalogo/arriendos') }}#page/1" class="cmi-ft-spec-pill"><i class="fa fa-book"></i> Arriendos 3D</a>
                                <a href="{{ url('catalogo/ventas') }}#page/1" class="cmi-ft-spec-pill"><i class="fa fa-book"></i> Ventas 3D</a>
                                <a href="{{ url('catalogo/servicios') }}#page/1" class="cmi-ft-spec-pill"><i class="fa fa-book"></i> Servicios 3D</a>
                                <a href="{{ url('catalogo/entidades') }}#page/1" class="cmi-ft-spec-pill"><i class="fa fa-book"></i> Entidades 3D</a>
                            </div>

                            <div class="cmi-ft-leader-card cmi-ft-push-bottom">
                                <strong>Fernando Pérez · Gerente General</strong>
                                <span>Técnico Avaluador Lonja Colombiana (R.A.A.)</span><br>
                                Cobertura profesional en Ibagué, Tolima y toda Colombia.
                            </div>
                        </article>
                    </div>

                    {{-- COLUMNA 2: SWITCHER DINÁMICO NOTICIAS / INMUEBLES --}}
                    <div class="cmi-ft-col">
                        <article>
                            <div class="cmi-ft-col-title">
                                <span class="cmi-ft-col-title-left"><i class="fa fa-newspaper-o"></i> Actualidad</span>
                                <div class="cmi-ft-tabs" role="tablist" aria-label="Contenido reciente">
                                    <button type="button" class="cmi-ft-tab-btn is-active" data-ft-tab="news" role="tab" aria-selected="true">Noticias ({{ $ftPosts->count() }})</button>
                                    @if($ftProperties->isNotEmpty())
                                        <button type="button" class="cmi-ft-tab-btn" data-ft-tab="props" role="tab" aria-selected="false">Inmuebles ({{ $ftProperties->count() }})</button>
                                    @endif
                                </div>
                            </div>

                            {{-- Panel Noticias Recientes --}}
                            <div class="cmi-ft-tab-panel is-active" data-ft-panel="news">
                                @forelse ($ftPosts as $post)
                                    <a href="{{ url('detalle-de-noticia', $post) }}" class="cmi-ft-card" rel="follow">
                                        <div class="cmi-ft-card-thumb">
                                            <img src="{{ url('/posts/images/' . $post->id . '/main/' . $post->image) }}"
                                                alt="{{ $post->title . ' - ' . config('app.name') }}"
                                                loading="lazy" decoding="async" />
                                        </div>
                                        <div class="cmi-ft-card-body">
                                            <h4>{{ \Illuminate\Support\Str::limit($post->title, 54) }}</h4>
                                            <div class="cmi-ft-card-meta">
                                                <span class="cmi-ft-card-pill">Leer noticia <i class="fa fa-angle-right"></i></span>
                                                @if(!empty($post->created_at))
                                                    <span><i class="fa fa-calendar-o"></i> {{ $post->created_at->format('d/m/Y') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <p style="font-size:13px;color:#94a3b8;margin:0;">Explora las novedades y guías del sector inmobiliario en nuestra sección de noticias.</p>
                                @endforelse
                                <a href="{{ url('noticias') }}" class="cmi-ft-more-link cmi-ft-push-bottom">
                                    Ver todas las noticias <i class="fa fa-long-arrow-right"></i>
                                </a>
                            </div>

                            {{-- Panel Inmuebles Recientes --}}
                            @if($ftProperties->isNotEmpty())
                                <div class="cmi-ft-tab-panel" data-ft-panel="props">
                                    @foreach ($ftProperties as $ftProp)
                                        @php
                                            $ftPropImg = !empty($ftProp->main_photo)
                                                ? url('properties/photos/' . $ftProp->code . '/main/' . $ftProp->main_photo)
                                                : asset('assets/frontoffice/img/default-property.jpg');
                                            $ftPropPrice = method_exists($ftProp, 'formattedPriceSummary')
                                                ? $ftProp->formattedPriceSummary('auto')
                                                : ((!empty($ftProp->rental_price) && (float) $ftProp->rental_price > 0)
                                                    ? '$' . number_format((float) $ftProp->rental_price, 0, ',', '.') . '/mes'
                                                    : ((!empty($ftProp->sale_price) && (float) $ftProp->sale_price > 0)
                                                        ? '$' . number_format((float) $ftProp->sale_price, 0, ',', '.')
                                                        : 'Consultar'));
                                            $ftPropTitle = $ftProp->title
                                                ?: trim((optional($ftProp->status)->name ?? '') . ' ' . (optional($ftProp->category)->name ?? 'Inmueble'));
                                            $ftPropCity = optional($ftProp->city)->city_name;
                                        @endphp
                                        <a href="{{ url('detalle-de-inmueble', $ftProp) }}" class="cmi-ft-card" rel="follow">
                                            <div class="cmi-ft-card-thumb">
                                                <img src="{{ $ftPropImg }}"
                                                    alt="{{ $ftPropTitle . ' - ' . config('app.name') }}"
                                                    loading="lazy" decoding="async" />
                                            </div>
                                            <div class="cmi-ft-card-body">
                                                <h4>{{ \Illuminate\Support\Str::limit($ftPropTitle, 50) }}</h4>
                                                <div class="cmi-ft-card-meta">
                                                    <span class="cmi-ft-card-pill is-gold">{{ $ftPropPrice }}</span>
                                                    @if($ftPropCity)
                                                        <span><i class="fa fa-map-marker"></i> {{ $ftPropCity }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                    <a href="{{ url('inmuebles') }}" class="cmi-ft-more-link cmi-ft-push-bottom">
                                        Explorar todos los inmuebles <i class="fa fa-long-arrow-right"></i>
                                    </a>
                                </div>
                            @endif
                        </article>
                    </div>

                    {{-- COLUMNA 3: CONTACTO INTERACTIVO Y TRADUCTOR --}}
                    <div class="cmi-ft-col">
                        <article>
                            <h3 class="cmi-ft-col-title">
                                <span class="cmi-ft-col-title-left"><i class="fa fa-headphones"></i> Contacto</span>
                            </h3>

                            <div class="cmi-ft-status-badge" id="cmiFtOfficeStatus">
                                <span class="cmi-ft-status-dot"></span>
                                <span id="cmiFtOfficeStatusText">Atención inmobiliaria · Lun-Sáb</span>
                            </div>

                            <div class="cmi-ft-contact-list">
                                <div class="cmi-ft-contact-item">
                                    <span class="cmi-ft-contact-ico"><i class="fa fa-map-marker"></i></span>
                                    <div class="cmi-ft-contact-txt">
                                        <small>Oficina Principal</small>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $ftMapsQuery }}" target="_blank" rel="noopener noreferrer" title="Abrir ubicación en Google Maps">
                                            {{ $ftAddress }}<br>
                                            <span style="color:#94a3b8;font-weight:500;">{{ $ftCity }}, {{ $ftState }} - {{ $ftCountry }} {{ $ftZip }}</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="cmi-ft-contact-item">
                                    <span class="cmi-ft-contact-ico"><i class="fa fa-whatsapp"></i></span>
                                    <div class="cmi-ft-contact-txt">
                                        <small>WhatsApp / Celular</small>
                                        <a href="{{ $ftWaHref }}" target="_blank" rel="noopener noreferrer">{{ $ftPhoneDisplay }}</a>
                                    </div>
                                    <button type="button" class="cmi-ft-copy-btn" data-copy="{{ $ftPhoneDisplay }}" title="Copiar número">
                                        <i class="fa fa-copy"></i>
                                    </button>
                                </div>

                                <div class="cmi-ft-contact-item">
                                    <span class="cmi-ft-contact-ico"><i class="fa fa-envelope-o"></i></span>
                                    <div class="cmi-ft-contact-txt">
                                        <small>Correo Electrónico</small>
                                        <a href="mailto:{{ $ftEmail }}">{{ $ftEmail }}</a>
                                    </div>
                                    <button type="button" class="cmi-ft-copy-btn" data-copy="{{ $ftEmail }}" title="Copiar correo">
                                        <i class="fa fa-copy"></i>
                                    </button>
                                </div>

                                <div class="cmi-ft-contact-item">
                                    <span class="cmi-ft-contact-ico"><i class="fa fa-clock-o"></i></span>
                                    <div class="cmi-ft-contact-txt">
                                        <small>Horarios de Atención</small>
                                        <strong style="color:#ffffff;">Lun – Vie:</strong> 8:00 a.m. – 6:00 p.m.<br>
                                        <strong style="color:#ffffff;">Sábados:</strong> 8:00 a.m. – 1:00 p.m. · <span style="color:#86efac;">WhatsApp 24/7</span>
                                    </div>
                                </div>
                            </div>

                            <div class="cmi-ft-appraisal-box">
                                <div class="cmi-ft-appraisal-title">
                                    <i class="fa fa-certificate"></i> Línea Avalúos Certificados (R.A.A.)
                                </div>
                                <div class="cmi-ft-appraisal-line">
                                    <i class="fa fa-whatsapp"></i>
                                    <a href="https://wa.me/573108677862?text={{ rawurlencode('Hola Avaluador Fernando Pérez, deseo cotizar un avalúo certificado R.A.A.') }}" target="_blank" rel="noopener noreferrer">+57 310 867 7862</a>
                                </div>
                                <div class="cmi-ft-appraisal-line">
                                    <i class="fa fa-envelope-o"></i>
                                    <a href="mailto:avaluadorfernandoperez@gmail.com">avaluadorfernandoperez@gmail.com</a>
                                </div>
                                <div class="cmi-ft-appraisal-line" style="margin-bottom:0;">
                                    <i class="fa fa-globe"></i>
                                    <a href="https://www.avaluadorfernandoperez.com" target="_blank" rel="noopener noreferrer">www.avaluadorfernandoperez.com</a>
                                </div>
                            </div>

                            <div class="cmi-ft-translate-box cmi-ft-push-bottom">
                                <div class="cmi-ft-translate-label">
                                    <i class="fa fa-globe"></i> Traducir Sitio Web
                                </div>
                                <div id="google_translate_element" class="google"></div>
                            </div>
                        </article>
                    </div>

                    {{-- COLUMNA 4: ENLACES ÚTILES --}}
                    <div class="cmi-ft-col">
                        <article>
                            <h3 class="cmi-ft-col-title">
                                <span class="cmi-ft-col-title-left"><i class="fa fa-compass"></i> Enlaces Útiles</span>
                            </h3>
                            <ul class="cmi-ft-links">
                                <li><a href="{{ url('inmuebles') }}"><i class="fa fa-angle-right"></i> Todos los Inmuebles</a></li>
                                <li><a href="{{ url('inmuebles-en-arriendo') }}"><i class="fa fa-angle-right"></i> Inmuebles en Arriendo</a></li>
                                <li><a href="{{ url('inmuebles-en-venta') }}"><i class="fa fa-angle-right"></i> Inmuebles en Venta</a></li>
                                <li><a href="{{ url('servicios') }}"><i class="fa fa-angle-right"></i> Avalúos y Servicios</a></li>
                                <li><a href="{{ url('cursos-y-capacitaciones') }}"><i class="fa fa-angle-right"></i> Cursos y Capacitaciones (Academia)</a></li>
                                <li><a href="{{ url('verificar-certificado') }}"><i class="fa fa-angle-right"></i> Verificar Certificado Académico QR</a></li>
                                <li><a href="{{ url('verificar-constancia') }}"><i class="fa fa-angle-right"></i> Verificar Constancia / Paz y Salvo QR</a></li>
                                <li><a href="{{ url('entidades') }}"><i class="fa fa-angle-right"></i> Directorio de Entidades Inmobiliarias</a></li>
                                <li><a href="{{ url('catalogo/entidades') }}#page/1"><i class="fa fa-angle-right"></i> Catálogo 3D de Entidades (Flipbook)</a></li>
                                <li><a href="{{ $ftSubscribePageUrl }}"><i class="fa fa-angle-right"></i> Suscribirme al Boletín</a></li>
                                <li><a href="{{ route('login') }}"><i class="fa fa-angle-right"></i> Acceder a la Plataforma</a></li>
                                <li><a href="{{ url('preguntas-frecuentes') }}"><i class="fa fa-angle-right"></i> Preguntas Frecuentes</a></li>
                                <li><a href="{{ url('contactanos') }}"><i class="fa fa-angle-right"></i> Formulario de Contáctanos</a></li>
                                <li><a href="{{ url('proteccion-de-datos') }}"><i class="fa fa-angle-right"></i> Protección de Datos</a></li>
                                <li><a href="{{ url('politicas-de-privacidad') }}"><i class="fa fa-angle-right"></i> Políticas de Privacidad</a></li>
                                <li><a href="{{ url('terminos-y-condiciones') }}"><i class="fa fa-angle-right"></i> Términos y Condiciones</a></li>
                                <li><a href="https://ingenierofernandoperez.com" target="_blank" rel="noopener follow"><i class="fa fa-code"></i> Desarrollo Web Inmobiliario</a></li>
                            </ul>

                            <a id="url" rel="sidebar" title="Agregar a favoritos" class="bookmark cmi-ft-bookmark-btn" href="javascript:void(0)">
                                <i class="fa fa-heart-o" id="cmiFtHeartIcon"></i> Agregar esta Web a Favoritos
                            </a>
                            <div id="cmiFtBookmarkTip" class="cmi-ft-bookmark-tip" role="status"></div>
                        </article>
                    </div>
                </div>
            </div>
        </aside>

        <aside id="footer-thumbnails" class="footer-thumbnails"></aside>

        <aside id="footer-copyright">
            <div class="cmi-ft-container">
                <div class="cmi-ft-bottom-inner">
                    <div class="cmi-ft-copy-text">
                        Copyright © 2022 - {{ date('Y') }} <strong>{{ $ftAgencyName }}</strong>. Todos los derechos reservados.
                        &nbsp;·&nbsp; Hecho con <span style="color:#f43f5e;">❤️</span> por
                        <a href="https://ingenierofernandoperez.com" target="_blank" rel="noopener follow">Ingeniero Fernando Pérez</a>
                    </div>
                    <div class="cmi-ft-bottom-right">
                        <span class="cmi-ft-legal-mini">
                            <a href="{{ $ftPdfUrl }}" target="_blank" rel="noopener">Habeas Data (PDF)</a>
                            <span>·</span>
                            <a href="{{ url('atencion-al-cliente') }}">PQRSF</a>
                            <span>·</span>
                            <a href="{{ url('encuestas') }}">Encuestas</a>
                        </span>
                        <a href="#page-top" class="roll cmi-ft-top-btn" id="cmiFtBackTop" aria-label="Volver al inicio">
                            <i class="fa fa-arrow-up"></i> Subir
                        </a>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</footer>

<script>
(function () {
    // 1. Tabs dinámicos Noticias / Inmuebles
    var tabBtns = document.querySelectorAll('#page-footer [data-ft-tab]');
    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-ft-tab');
            tabBtns.forEach(function (b) {
                var active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            document.querySelectorAll('#page-footer [data-ft-panel]').forEach(function (panel) {
                panel.classList.toggle('is-active', panel.getAttribute('data-ft-panel') === target);
            });
        });
    });

    // 2. Estado de horario de atención en vivo (hora de Colombia UTC-5)
    try {
        var now = new Date();
        var utcMs = now.getTime() + (now.getTimezoneOffset() * 60000);
        var col = new Date(utcMs - (5 * 3600000));
        var day = col.getDay(); // 0=Dom, 1-5=Lun-Vie, 6=Sab
        var hr = col.getHours();
        var isOpen = (day >= 1 && day <= 5 && hr >= 8 && hr < 18) || (day === 6 && hr >= 8 && hr < 13);
        var badge = document.getElementById('cmiFtOfficeStatus');
        var txt = document.getElementById('cmiFtOfficeStatusText');
        if (badge && txt) {
            if (isOpen) {
                badge.classList.remove('is-after');
                txt.textContent = 'En línea ahora · Asesores disponibles';
            } else {
                badge.classList.add('is-after');
                txt.textContent = 'Fuera de horario · Escríbenos por WhatsApp 24/7';
            }
        }
    } catch (e) {}

    // 3. Copiar teléfono / correo en 1 clic
    document.querySelectorAll('#page-footer .cmi-ft-copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var val = btn.getAttribute('data-copy') || '';
            if (!val) return;
            var done = function () {
                var orig = btn.innerHTML;
                btn.innerHTML = '<i class="fa fa-check"></i>';
                btn.style.background = '#22c55e';
                btn.style.borderColor = '#22c55e';
                btn.style.color = '#ffffff';
                setTimeout(function () {
                    btn.innerHTML = orig;
                    btn.style.background = '';
                    btn.style.borderColor = '';
                    btn.style.color = '';
                }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val).then(done).catch(function () {});
            } else {
                var ta = document.createElement('textarea');
                ta.value = val;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); done(); } catch (e) {}
                document.body.removeChild(ta);
            }
        });
    });

    // 4. Botón "Agregar a Favoritos" con ayuda visual real
    var bmBtn = document.getElementById('url');
    var bmTip = document.getElementById('cmiFtBookmarkTip');
    var heart = document.getElementById('cmiFtHeartIcon');
    if (bmBtn && bmTip) {
        bmBtn.addEventListener('click', function (e) {
            e.preventDefault();
            var isMac = /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent);
            var shortcut = isMac ? '⌘ + D' : 'Ctrl + D';
            if (heart) {
                heart.className = 'fa fa-heart';
                heart.style.color = '#f43f5e';
            }
            bmTip.innerHTML = '<i class="fa fa-bookmark"></i> Presiona <strong>' + shortcut + '</strong> para guardar Consulta Mis Inmuebles en tus favoritos.';
            bmTip.classList.add('is-show');
        });
    }

    // 5. Scroll suave en botón Subir
    var topBtn = document.getElementById('cmiFtBackTop');
    if (topBtn) {
        topBtn.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 6. Suscripción AJAX rápida en el footer (con Ley 1581 obligatoria)
    var ftForm = document.getElementById('cmi-footer-sub-form');
    if (ftForm) {
        ftForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var msgEl = document.getElementById('cmi-ft-sub-msg');
            var submitBtn = document.getElementById('cmi-ft-sub-btn');
            if (!ftForm.checkValidity()) {
                ftForm.reportValidity();
                return;
            }
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Enviando...';
            msgEl.className = 'cmi-ft-sub-msg';
            msgEl.textContent = '';

            fetch(ftForm.action, {
                method: 'POST',
                body: new FormData(ftForm),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (r) {
                return r.json().then(function (data) { return { status: r.status, body: data }; });
            })
            .then(function (res) {
                if (res.status === 200 && res.body && res.body.success) {
                    msgEl.className = 'cmi-ft-sub-msg is-ok';
                    msgEl.innerHTML = '<i class="fa fa-check-circle"></i> ' + (res.body.message || '¡Gracias por suscribirte!');
                    ftForm.reset();
                    submitBtn.innerHTML = '<i class="fa fa-check"></i> ¡Suscrito!';
                    submitBtn.disabled = true;
                    return;
                } else {
                    var firstErr = null;
                    if (res.body && res.body.errors) {
                        var keys = Object.keys(res.body.errors);
                        if (keys.length && Array.isArray(res.body.errors[keys[0]]) && res.body.errors[keys[0]].length) {
                            firstErr = res.body.errors[keys[0]][0];
                        }
                    }
                    msgEl.className = 'cmi-ft-sub-msg is-err';
                    msgEl.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + (firstErr || (res.body && res.body.message) || 'No se pudo completar tu suscripción.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Suscribirme';
                }
            })
            .catch(function () {
                msgEl.className = 'cmi-ft-sub-msg is-err';
                msgEl.innerHTML = '<i class="fa fa-exclamation-circle"></i> Error de conexión. Inténtalo de nuevo en unos segundos.';
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Suscribirme';
            });
        });
    }
})();
</script>
