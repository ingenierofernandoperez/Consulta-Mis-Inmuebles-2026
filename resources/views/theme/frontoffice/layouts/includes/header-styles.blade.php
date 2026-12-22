<style>
    /* =========================================================================
       BLINDAJE GLOBAL RESPONSIVO (CERO DESBORDAMIENTO HORIZONTAL EN MÓVIL/TABLET)
       Reemplaza el antiguo .wrapper { display: table } del tema base que estiraba
       el viewport horizontalmente cuando había grids, tablas o carruseles.
       ========================================================================= */
    html {
        max-width: 100%;
        overflow-x: clip;
        -webkit-text-size-adjust: 100%;
    }
    body {
        max-width: 100%;
        overflow-x: clip;
    }
    body > .wrapper {
        display: flex !important;
        flex-direction: column !important;
        min-height: 100vh;
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: clip;
    }
    body > .wrapper > #page-content {
        flex: 1 0 auto;
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }
    body > .wrapper > #page-footer {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        flex-shrink: 0;
        width: 100%;
        max-width: 100%;
    }
    /* Evita que el badge de reCAPTCHA choque detrás del botón flotante de WhatsApp */
    .grecaptcha-badge {
        bottom: 98px !important;
        z-index: 9980 !important;
    }
    @media (max-width: 767px) {
        .grecaptcha-badge {
            bottom: 72px !important;
            transform: scale(0.82);
            transform-origin: bottom right;
        }
    }
    .navigation,
    .navigation .secondary-navigation,
    .navigation .navbar {
        max-width: 100%;
    }
    img,
    video,
    canvas,
    iframe {
        max-width: 100%;
    }

    /* =========================================================================
       CONSULTA MIS INMUEBLES — TOP BAR Y HEADER MODERNO, ATRACTIVO Y DINÁMICO
       ========================================================================= */
    .navigation {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(15, 23, 42, 0.08) !important;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06) !important;
        z-index: 1030 !important;
        transition: box-shadow 0.25s ease, background-color 0.25s ease;
    }
    .navigation.is-cmi-scrolled {
        background: rgba(255, 255, 255, 0.98) !important;
        box-shadow: 0 12px 32px rgba(7, 25, 16, 0.14) !important;
    }
    .navigation > .container,
    .navigation .secondary-navigation > .container {
        width: 100% !important;
        max-width: 1380px !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
    }
    body.cmi-fullwidth-page .navigation > .container,
    body.cmi-fullwidth-page .navigation .secondary-navigation > .container {
        max-width: 1520px !important;
        padding-left: 28px !important;
        padding-right: 28px !important;
    }

    /* -------------------------------------------------------------------------
       1. TOP BAR (.secondary-navigation)
       ------------------------------------------------------------------------- */
    .navigation .secondary-navigation {
        position: relative !important;
        background: linear-gradient(90deg, #071910 0%, #0d2a1a 50%, #071910 100%) !important;
        border-bottom: 1px solid rgba(134, 239, 172, 0.18) !important;
        padding: 0 !important;
        font-size: 12.5px !important;
        line-height: 1.3 !important;
        opacity: 1 !important;
        color: #e2e8f0 !important;
    }
    .navigation .secondary-navigation::before {
        content: "";
        display: block;
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #1b5e20 0%, #6eb04f 38%, #f5c451 68%, #22c55e 100%);
    }
    .navigation .secondary-navigation > .container {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        min-height: 40px !important;
        padding-top: 5px !important;
        padding-bottom: 5px !important;
        flex-wrap: wrap;
    }
    .navigation .secondary-navigation > .container::before,
    .navigation .secondary-navigation > .container::after {
        display: none !important;
        content: none !important;
    }

    /* Contacto izquierda */
    .navigation .secondary-navigation .contact {
        float: none !important;
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap;
        gap: 8px 14px !important;
        margin: 0 !important;
    }
    .navigation .secondary-navigation .contact figure {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        margin: 0 !important;
        font-size: 12.5px !important;
        color: #cbd5e1 !important;
    }
    .cmi-top-contact-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 3px 10px !important;
        border-radius: 999px !important;
        background: rgba(255, 255, 255, 0.065) !important;
        border: 1px solid rgba(255, 255, 255, 0.11) !important;
        color: #f8fafc !important;
        font-size: 12.2px !important;
        font-weight: 700 !important;
        margin-left: 0 !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .cmi-top-contact-pill:hover,
    .cmi-top-contact-pill:focus {
        background: rgba(110, 176, 79, 0.22) !important;
        border-color: rgba(134, 239, 172, 0.45) !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
    .cmi-top-contact-pill.is-wa i {
        color: #4ade80 !important;
        font-size: 14px;
    }
    .cmi-top-contact-pill.is-mail i {
        color: #fde68a !important;
        font-size: 12.5px;
    }
    .cmi-top-live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25);
        flex-shrink: 0;
        animation: cmiTopPulse 2s infinite;
    }
    @keyframes cmiTopPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
    }
    .cmi-top-loc-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 600;
        color: #94a3b8;
    }
    .cmi-top-loc-tag i {
        color: #86efac;
    }

    /* Derecha del top bar: acciones + redes */
    .navigation .secondary-navigation .user-area {
        float: none !important;
        background: transparent !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        flex-wrap: wrap;
        margin: 0 !important;
    }
    .navigation .secondary-navigation .user-area .actions {
        float: none !important;
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: wrap;
        gap: 4px !important;
        margin: 0 !important;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-link {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        margin: 0 !important;
        padding: 4px 9px !important;
        border-radius: 8px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #e2e8f0 !important;
        text-decoration: none !important;
        transition: all 0.18s ease !important;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-link:hover,
    .navigation .secondary-navigation .user-area .actions a.cmi-top-link.is-active {
        background: rgba(255, 255, 255, 0.11) !important;
        color: #fde68a !important;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-link.is-gold {
        color: #fde68a !important;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-link.is-gold:hover {
        background: rgba(245, 196, 81, 0.16) !important;
        color: #ffffff !important;
    }
    .cmi-top-sep {
        width: 1px;
        height: 16px;
        background: rgba(255, 255, 255, 0.18);
        margin: 0 4px;
        display: inline-block;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        margin: 0 0 0 2px !important;
        padding: 4px 10px !important;
        border-radius: 999px !important;
        font-size: 11.8px !important;
        font-weight: 800 !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta.is-sub {
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta.is-sub:hover {
        background: rgba(255, 255, 255, 0.18) !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta.is-reg {
        background: linear-gradient(135deg, #f5c451, #e3b41c) !important;
        color: #0b2416 !important;
        box-shadow: 0 3px 10px rgba(245, 196, 81, 0.28);
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta.is-reg:hover {
        filter: brightness(1.07);
        color: #071910 !important;
        transform: translateY(-1px);
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta.is-login {
        background: linear-gradient(135deg, #1b5e20, #6eb04f) !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(110, 176, 79, 0.3);
    }
    .navigation .secondary-navigation .user-area .actions a.cmi-top-cta.is-login:hover {
        filter: brightness(1.1);
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Redes sociales del top bar */
    .navigation .secondary-navigation .user-area .language-bar {
        float: none !important;
        margin-left: 4px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
    }
    .navigation .secondary-navigation .user-area .language-bar a {
        opacity: 1 !important;
        margin-left: 0 !important;
        text-decoration: none !important;
    }
    .cmi-top-flag {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 2px 6px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        margin-right: 2px !important;
    }
    .cmi-top-flag img {
        display: block;
        width: 16px;
        height: auto;
        border-radius: 2px;
    }
    .cmi-top-soc {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #e2e8f0 !important;
        font-size: 12.5px !important;
        transition: all 0.2s ease !important;
    }
    .cmi-top-soc:hover {
        transform: translateY(-2px);
        color: #ffffff !important;
    }
    .cmi-top-soc.is-fb:hover { background: #1877f2 !important; border-color: #1877f2; }
    .cmi-top-soc.is-ig:hover { background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af) !important; border-color: #dd2a7b; }
    .cmi-top-soc.is-yt:hover { background: #ff0000 !important; border-color: #ff0000; }
    .cmi-top-soc.is-tw:hover { background: #1e293b !important; border-color: #94a3b8; }

    /* -------------------------------------------------------------------------
       2. HEADER PRINCIPAL (.navbar)
       ------------------------------------------------------------------------- */
    .navigation .navbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 16px !important;
        width: 100% !important;
        padding: 10px 0 !important;
        margin: 0 !important;
        min-height: 68px !important;
        background: transparent !important;
        transition: padding 0.22s ease;
    }
    .navigation.is-cmi-scrolled .navbar {
        padding: 7px 0 !important;
        min-height: 60px !important;
    }
    .navigation .navbar::before,
    .navigation .navbar::after {
        display: none !important;
        content: none !important;
    }

    /* Logo y botón móvil */
    .navigation .navbar .navbar-header {
        float: none !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        margin: 0 !important;
        flex-shrink: 0;
    }
    .navigation .navbar .navbar-header::before,
    .navigation .navbar .navbar-header::after {
        display: none !important;
        content: none !important;
    }
    .navigation .navbar .navbar-brand {
        width: auto !important;
        max-width: 315px !important;
        height: auto !important;
        line-height: 1 !important;
        padding: 0 !important;
        margin: 0 !important;
        float: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
    }
    .navigation .navbar .navbar-brand a {
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
        transition: transform 0.2s ease;
    }
    .navigation .navbar .navbar-brand a:hover {
        transform: scale(1.02);
    }
    .navigation .navbar .navbar-brand img {
        max-height: 66px !important;
        max-width: 305px !important;
        width: auto !important;
        height: auto !important;
        margin: 0 !important;
        display: block;
        object-fit: contain;
        transition: max-height 0.22s ease;
    }
    .navigation.is-cmi-scrolled .navbar .navbar-brand img {
        max-height: 54px !important;
    }

    /* Botón Hamburguesa Moderno */
    .navigation .navbar .navbar-toggle.cmi-nav-toggle {
        position: static !important;
        top: auto !important;
        right: auto !important;
        bottom: auto !important;
        float: none !important;
        margin: 0 !important;
        width: 44px !important;
        height: 44px !important;
        padding: 0 !important;
        border-radius: 12px !important;
        border: 1.5px solid #cbd5e1 !important;
        background: #f8fafc !important;
        flex-shrink: 0 !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px !important;
        transition: all 0.2s ease;
    }
    .navigation .navbar .navbar-toggle.cmi-nav-toggle:hover,
    .navigation .navbar .navbar-toggle.cmi-nav-toggle:focus {
        border-color: #1b5e20 !important;
        background: #ecfdf5 !important;
    }
    .navigation .navbar .navbar-toggle.cmi-nav-toggle .icon-bar {
        background-color: #0b2416 !important;
        width: 22px !important;
        height: 2.5px !important;
        margin: 0 !important;
        border-radius: 99px;
    }
    @media (min-width: 992px) {
        .navigation .navbar .navbar-toggle.cmi-nav-toggle {
            display: none !important;
        }
    }

    /* Menú principal escritorio */
    .navigation .navbar .collapse.bs-navbar-collapse {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex: 1 1 auto !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        box-shadow: none !important;
        overflow: visible !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav {
        float: none !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 4px !important;
        margin: 0 !important;
        padding: 0 !important;
        list-style: none !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li {
        float: none !important;
        position: relative !important;
        margin: 0 !important;
    }
    /* Anular flecha y triángulos legacy */
    .navigation .navbar .navbar-nav.cmi-main-nav > li.has-child::after {
        display: none !important;
        content: none !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li > a {
        opacity: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 9px 12px !important;
        line-height: 1.2 !important;
        border-radius: 10px !important;
        font-size: 13.8px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        background: transparent !important;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all 0.2s ease !important;
        position: relative !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li > a::after {
        content: "" !important;
        position: absolute !important;
        left: 14px !important;
        right: 14px !important;
        bottom: 3px !important;
        height: 2.5px !important;
        width: auto !important;
        border-radius: 99px !important;
        background: linear-gradient(90deg, #1b5e20, #6eb04f) !important;
        transform: scaleX(0);
        opacity: 0 !important;
        transition: transform 0.22s ease, opacity 0.22s ease !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li > a i.cmi-nav-ico {
        color: #2e7d32 !important;
        font-size: 14px !important;
        transition: transform 0.2s ease, color 0.2s ease;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li > a .cmi-nav-caret {
        font-size: 11px !important;
        color: #64748b !important;
        margin-left: 1px;
        transition: transform 0.22s ease, color 0.22s ease;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li:hover > a,
    .navigation .navbar .navbar-nav.cmi-main-nav > li.active > a,
    .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > a {
        background: #f0fdf4 !important;
        color: #14532d !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li:hover > a::after,
    .navigation .navbar .navbar-nav.cmi-main-nav > li.active > a::after {
        transform: scaleX(1);
        opacity: 1 !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li:hover > a .cmi-nav-caret,
    .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > a .cmi-nav-caret {
        transform: rotate(180deg);
        color: #1b5e20 !important;
    }
    .cmi-nav-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #dcfce7;
        color: #166534;
        font-size: 10.5px;
        font-weight: 800;
        line-height: 1;
    }

    /* Botón destacado PAGOS */
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos {
        margin-left: 6px !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a {
        padding: 9px 16px !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, #f5c451 0%, #e3b41c 100%) !important;
        color: #0b2416 !important;
        font-weight: 800 !important;
        box-shadow: 0 6px 16px rgba(227, 180, 28, 0.32) !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a::after {
        display: none !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a i.cmi-nav-ico {
        color: #14532d !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a:hover,
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos.active > a {
        background: linear-gradient(135deg, #1b5e20 0%, #6eb04f 100%) !important;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(27, 94, 32, 0.35) !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a:hover i.cmi-nav-ico,
    .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos.active > a i.cmi-nav-ico {
        color: #fde68a !important;
    }

    /* -------------------------------------------------------------------------
       3. MEGA-DROPDOWNS MODERNOS (INMUEBLES Y TODOS LOS SERVICIOS)
       ------------------------------------------------------------------------- */
    .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        padding: 12px !important;
        list-style: none !important;
        box-sizing: border-box !important;
    }

    /* Posicionamiento flotante y hover SOLO en escritorio (>= 992px) */
    @media (min-width: 992px) {
        .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown {
            position: absolute !important;
            top: calc(100% + 6px) !important;
            left: 0 !important;
            margin-top: 0 !important;
            border-radius: 16px !important;
            box-shadow: 0 22px 50px rgba(7, 25, 16, 0.18), 0 4px 14px rgba(15, 23, 42, 0.08) !important;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease !important;
            z-index: 1050 !important;
        }
        /* Puente invisible para que no se cierre al mover el ratón hacia abajo */
        .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown::before {
            content: "";
            position: absolute;
            top: -12px;
            left: 0;
            right: 0;
            height: 14px;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li:hover > .cmi-dropdown,
        .navigation .navbar .navbar-nav.cmi-main-nav > li:focus-within > .cmi-dropdown,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > .cmi-dropdown {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
            pointer-events: auto !important;
        }
        .cmi-dropdown.is-props {
            width: 310px !important;
        }
        .cmi-dropdown.is-services {
            width: min(600px, calc(100vw - 32px)) !important;
            left: 50% !important;
            transform: translateX(-50%) translateY(10px);
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li:hover > .cmi-dropdown.is-services,
        .navigation .navbar .navbar-nav.cmi-main-nav > li:focus-within > .cmi-dropdown.is-services,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > .cmi-dropdown.is-services {
            transform: translateX(-50%) translateY(0) !important;
        }
    }

    .cmi-dd-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 2px 4px 10px;
        margin-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
    }
    .cmi-dd-head-title {
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #14532d;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .cmi-dd-search {
        position: relative;
        width: 210px;
    }
    .cmi-dd-search i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 12px;
        pointer-events: none;
    }
    .cmi-dd-search input {
        width: 100%;
        height: 30px !important;
        padding: 0 10px 0 28px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 999px !important;
        background: #f8fafc !important;
        font-size: 12px !important;
        color: #0f172a !important;
        outline: none !important;
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .cmi-dd-search input:focus {
        border-color: #1b5e20 !important;
        background: #ffffff !important;
    }

    .cmi-dd-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
        max-height: 360px;
        overflow-y: auto;
        padding-right: 3px;
    }
    .cmi-dd-grid-2::-webkit-scrollbar {
        width: 5px;
    }
    .cmi-dd-grid-2::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 99px;
    }
    .cmi-dd-list {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item {
        opacity: 1 !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 9px 11px !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        border: 1px solid transparent !important;
        color: #1e293b !important;
        line-height: 1.25 !important;
        text-decoration: none !important;
        white-space: normal !important;
        transition: all 0.18s ease !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item::after,
    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item::before {
        display: none !important;
        content: none !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item:hover,
    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item.is-current {
        background: #f0fdf4 !important;
        border-color: #bbf7d0 !important;
        color: #14532d !important;
        transform: translateX(3px);
    }
    .cmi-dd-ico {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #ecfdf5;
        color: #1b5e20;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .cmi-dd-item:hover .cmi-dd-ico,
    .cmi-dd-item.is-current .cmi-dd-ico {
        background: linear-gradient(135deg, #1b5e20, #6eb04f);
        color: #ffffff;
    }
    .cmi-dd-ico.is-gold {
        background: #fef9c3;
        color: #a16207;
    }
    .cmi-dd-item:hover .cmi-dd-ico.is-gold {
        background: linear-gradient(135deg, #eab308, #ca8a04);
        color: #ffffff;
    }
    .cmi-dd-text {
        flex: 1;
        min-width: 0;
    }
    .cmi-dd-text strong {
        display: block;
        font-size: 12.8px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.28;
    }
    .cmi-dd-item:hover .cmi-dd-text strong,
    .cmi-dd-item.is-current .cmi-dd-text strong {
        color: #14532d;
    }
    .cmi-dd-text small {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }
    .cmi-dd-count {
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .cmi-dd-item:hover .cmi-dd-count {
        background: #1b5e20;
        color: #ffffff;
    }
    .cmi-dd-empty {
        display: none;
        padding: 16px;
        text-align: center;
        font-size: 12.5px;
        color: #64748b;
    }
    .cmi-dd-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-foot-link {
        opacity: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 6px 12px !important;
        border-radius: 999px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        line-height: 1.2 !important;
        text-decoration: none !important;
        transition: all 0.18s ease !important;
    }
    .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-foot-link::after {
        display: none !important;
    }
    .cmi-dd-foot-link.is-primary {
        background: #f0fdf4 !important;
        color: #166534 !important;
    }
    .cmi-dd-foot-link.is-primary:hover {
        background: #1b5e20 !important;
        color: #ffffff !important;
    }
    .cmi-dd-foot-link.is-3d {
        background: #fefce8 !important;
        color: #854d0e !important;
    }
    .cmi-dd-foot-link.is-3d:hover {
        background: #eab308 !important;
        color: #0b2416 !important;
    }

    /* -------------------------------------------------------------------------
       4. RESPONSIVE (TABLET Y MÓVIL)
       ------------------------------------------------------------------------- */
    @media (min-width: 992px) and (max-width: 1199px) {
        .cmi-top-loc-tag {
            display: none !important;
        }
        .navigation .navbar .navbar-brand img {
            max-height: 58px !important;
            max-width: 255px !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > a {
            padding: 8px 9px !important;
            font-size: 13px !important;
        }
        .cmi-dropdown.is-services {
            width: 520px !important;
        }
    }

    @media (max-width: 991px) {
        .navigation > .container,
        .navigation .secondary-navigation > .container {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        .navigation .secondary-navigation > .container {
            justify-content: center !important;
            gap: 6px 10px !important;
            padding-top: 6px !important;
            padding-bottom: 6px !important;
        }
        .navigation .secondary-navigation .contact,
        .navigation .secondary-navigation .user-area {
            justify-content: center !important;
        }
        .navigation .navbar {
            display: block !important;
            padding: 10px 0 !important;
            min-height: 62px !important;
        }
        .navigation .navbar .navbar-header {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        .navigation .navbar .navbar-brand {
            max-width: calc(100% - 56px) !important;
            padding: 2px 0 !important;
        }
        .navigation .navbar .navbar-brand img {
            max-height: 52px !important;
            max-width: 100% !important;
        }
        .navigation .navbar .navbar-toggle.cmi-nav-toggle {
            display: inline-flex !important;
        }
        .navigation .navbar .collapse.bs-navbar-collapse {
            display: none !important;
            width: 100% !important;
            max-height: none !important;
            overflow: visible !important;
            margin: 12px 0 0 !important;
            padding: 12px 0 6px !important;
            border-top: 1px solid #e2e8f0 !important;
        }
        .cmi-top-loc-tag {
            display: none !important;
        }
        .navigation .navbar .collapse.bs-navbar-collapse.in,
        .navigation .navbar .collapse.bs-navbar-collapse.show {
            display: block !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 7px !important;
            width: 100% !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > a {
            width: 100% !important;
            justify-content: flex-start !important;
            gap: 12px !important;
            padding: 9px 12px !important;
            font-size: 14.5px !important;
            font-weight: 700 !important;
            text-align: left !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            color: #0f172a !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > a::after {
            display: none !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > a i.cmi-nav-ico {
            width: 34px !important;
            height: 34px !important;
            border-radius: 9px !important;
            background: #e8f5e9 !important;
            color: #1b5e20 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 15px !important;
            flex-shrink: 0 !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.active > a,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > a,
        .navigation .navbar .navbar-nav.cmi-main-nav > li:hover > a {
            background: #ecfdf5 !important;
            border-color: #86efac !important;
            color: #14532d !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.active > a i.cmi-nav-ico,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > a i.cmi-nav-ico {
            background: linear-gradient(135deg, #1b5e20, #6eb04f) !important;
            color: #ffffff !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > a .cmi-nav-badge {
            margin-left: 2px !important;
            height: 21px;
            min-width: 24px;
            padding: 0 7px;
            font-size: 11px;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > a .cmi-nav-caret {
            margin-left: auto !important;
            width: 28px !important;
            height: 28px !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 11px !important;
            color: #475569 !important;
            flex-shrink: 0 !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > a .cmi-nav-caret {
            background: #1b5e20 !important;
            border-color: #1b5e20 !important;
            color: #ffffff !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos {
            margin: 6px 0 2px !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a {
            justify-content: center !important;
            gap: 9px !important;
            padding: 13px 16px !important;
            font-size: 15px !important;
            border: none !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #f5c451 0%, #e3b41c 100%) !important;
            color: #0b2416 !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.cmi-nav-pagos > a i.cmi-nav-ico {
            width: auto !important;
            height: auto !important;
            background: transparent !important;
            color: #14532d !important;
            font-size: 16px !important;
        }

        /* Dropdowns en acordeón móvil (100% ancho, sin desplazamientos ni cortes) */
        .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown,
        .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown.is-props,
        .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown.is-services,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > .cmi-dropdown,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > .cmi-dropdown.is-props,
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > .cmi-dropdown.is-services {
            position: static !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            transform: none !important;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06) !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 12px !important;
            margin: 6px 0 4px !important;
            padding: 12px !important;
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            overflow: hidden !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li > .cmi-dropdown {
            display: none !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav > li.is-open > .cmi-dropdown {
            display: block !important;
        }
        .cmi-dd-head {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 8px !important;
            padding: 0 0 10px !important;
            margin-bottom: 10px !important;
        }
        .cmi-dd-search {
            width: 100% !important;
        }
        .cmi-dd-search input {
            height: 38px !important;
            font-size: 14px !important;
            padding: 0 12px 0 32px !important;
        }
        .cmi-dd-search i {
            left: 12px !important;
            font-size: 13px !important;
        }
        .cmi-dd-grid-2 {
            grid-template-columns: 1fr !important;
            gap: 6px !important;
            max-height: 310px !important;
            padding-right: 2px !important;
            -webkit-overflow-scrolling: touch;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item {
            width: 100% !important;
            justify-content: flex-start !important;
            text-align: left !important;
            padding: 9px 10px !important;
            background: #f8fafc !important;
            border: 1px solid #eef2f6 !important;
            border-radius: 10px !important;
            transform: none !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item:hover,
        .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-item.is-current {
            background: #ecfdf5 !important;
            border-color: #86efac !important;
            transform: none !important;
        }
        .cmi-dd-footer {
            gap: 8px !important;
        }
        .navigation .navbar .navbar-nav.cmi-main-nav .cmi-dd-foot-link {
            flex: 1 1 auto !important;
            justify-content: center !important;
            padding: 9px 12px !important;
            font-size: 12.5px !important;
        }
    }

    @media (max-width: 575px) {
        .navigation > .container,
        .navigation .secondary-navigation > .container {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
        .navigation .secondary-navigation .user-area .actions a.cmi-top-link {
            padding: 3px 6px !important;
            font-size: 11.2px !important;
        }
        .cmi-top-sep {
            display: none !important;
        }
        .cmi-top-contact-pill {
            font-size: 11.4px !important;
            padding: 3px 8px !important;
        }
        .navigation .navbar {
            padding: 9px 0 !important;
            min-height: 58px !important;
        }
        .navigation .navbar .navbar-brand img {
            max-height: 44px !important;
            max-width: 100% !important;
        }
        .navigation .navbar .navbar-toggle.cmi-nav-toggle {
            width: 40px !important;
            height: 40px !important;
        }
        #page-footer #footer-copyright {
            padding-bottom: 78px !important;
        }
    }
    @media (max-width: 390px) {
        .navigation .navbar .navbar-brand img {
            max-height: 38px !important;
        }
    }

    /* =========================================================================
       BLINDAJE GLOBAL DE CONTRASTE Y ESPACIADO DE ÍCONOS EN FRONTOFFICE
       (Corrige style.css .btn:hover/:focus que ponía texto gris/blanco ilegible)
       ========================================================================= */
    .btn.btn-default,
    .btn.btn-default:hover,
    .btn.btn-default:focus,
    .btn.btn-default:active,
    .btn.btn-primary,
    .btn.btn-primary:hover,
    .btn.btn-primary:focus,
    .btn.btn-success,
    .btn.btn-success:hover,
    .btn.btn-success:focus,
    .btn.btn-danger,
    .btn.btn-danger:hover,
    .btn.btn-danger:focus,
    .btn.btn-info,
    .btn.btn-info:hover,
    .btn.btn-info:focus,
    .btn.btn-warning,
    .btn.btn-warning:hover,
    .btn.btn-warning:focus,
    .btn.btn-dark,
    .btn.btn-dark:hover,
    .btn.btn-dark:focus,
    .btn.btn-grey-dark,
    .btn.btn-grey-dark:hover,
    .btn.btn-grey-dark:focus {
        color: #ffffff !important;
    }

    .btn.btn-default:focus,
    .btn.btn-default:active {
        background-color: #15803d !important;
        color: #ffffff !important;
    }

    .btn.btn-default *,
    .btn.btn-primary *,
    .btn.btn-success *,
    .btn.btn-danger *,
    .btn.btn-info *,
    .btn.btn-dark *,
    .btn.btn-grey-dark * {
        color: #ffffff !important;
    }

    .btn.btn-white,
    .btn.btn-light,
    .btn.btn-outline-dark,
    .btn.btn-outline-secondary {
        color: #0f172a !important;
    }

    .btn i.fa,
    .btn i.material-icons,
    a.btn i.fa,
    a.btn i.material-icons {
        margin-right: 5px;
        vertical-align: middle;
        flex-shrink: 0;
    }

    i.material-icons {
        max-width: 1.3em;
        overflow: hidden;
        vertical-align: middle;
    }
</style>
