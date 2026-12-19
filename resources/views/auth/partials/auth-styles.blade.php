<style>
    /* =====================================================================
       CMI AUTH & CONVERSION SUITE — DISEÑO EDITORIAL PERSUASIVO
       ===================================================================== */
    body.cmi-auth-body {
        background: #f1f5f9 !important;
        color: #0f172a;
    }

    body.cmi-auth-body #page-content:after {
        display: none !important;
    }

    .cmi-auth-stage {
        position: relative;
        min-height: calc(100vh - 220px);
        padding: 36px 20px 64px !important;
        background:
            radial-gradient(circle at 12% 18%, rgba(110, 176, 79, 0.16), transparent 38%),
            radial-gradient(circle at 88% 82%, rgba(227, 180, 28, 0.14), transparent 40%),
            linear-gradient(180deg, #f0fdf4 0%, #f8fafc 48%, #f1f5f9 100%);
    }

    @media (max-width: 991px) {
        .cmi-auth-stage {
            padding: 24px 14px 48px !important;
        }
    }

    .cmi-auth-wrap {
        max-width: 1140px;
        margin: 0 auto;
    }

    .cmi-auth-wrap.is-wide {
        max-width: 1220px;
    }

    /* Barra de navegación rápida entre vistas Auth */
    .cmi-auth-switcher {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }

    .cmi-auth-sw-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 16px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155 !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: all 0.18s ease;
    }

    .cmi-auth-sw-link:hover {
        border-color: #6EB04F;
        color: #1b5e20 !important;
        transform: translateY(-1px);
    }

    .cmi-auth-sw-link.is-active {
        background: linear-gradient(135deg, #14532d, #1b5e20);
        color: #ffffff !important;
        border-color: #14532d;
        box-shadow: 0 6px 16px rgba(20, 83, 45, 0.25);
    }

    .cmi-auth-sw-link.is-active i {
        color: #fde047;
    }

    /* Tarjeta Split Principal */
    .cmi-auth-shell {
        display: grid;
        grid-template-columns: 44% 56%;
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.07);
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.11);
    }

    .cmi-auth-shell.is-register {
        grid-template-columns: 37% 63%;
    }

    @media (max-width: 960px) {
        .cmi-auth-shell,
        .cmi-auth-shell.is-register {
            grid-template-columns: 1fr;
            border-radius: 18px;
        }
    }

    /* Panel Izquierdo Persuasivo */
    .cmi-auth-aside {
        position: relative;
        background:
            radial-gradient(circle at 90% 10%, rgba(234, 179, 8, 0.22), transparent 44%),
            radial-gradient(circle at 12% 92%, rgba(110, 176, 79, 0.26), transparent 48%),
            linear-gradient(155deg, #071910 0%, #103421 48%, #1b5e20 100%);
        color: #ffffff;
        padding: 36px 32px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 24px;
        overflow: hidden;
    }

    .cmi-auth-aside::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .cmi-auth-aside > * {
        position: relative;
        z-index: 2;
    }

    .cmi-auth-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(253, 224, 71, 0.35);
        color: #fde047;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .cmi-auth-aside h2 {
        margin: 0 0 12px;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.22;
        color: #ffffff;
        letter-spacing: -0.02em;
    }

    .cmi-auth-aside h2 span {
        color: #fde047;
    }

    .cmi-auth-lead {
        margin: 0 0 22px;
        font-size: 14.5px;
        line-height: 1.6;
        color: rgba(241, 245, 249, 0.9);
    }

    /* Lista de beneficios con iconos */
    .cmi-auth-benefits {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .cmi-auth-benefits li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 13px;
        padding: 12px 14px;
        backdrop-filter: blur(6px);
    }

    .cmi-auth-ben-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(110, 176, 79, 0.28);
        border: 1px solid rgba(134, 239, 172, 0.35);
        color: #fde047 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 16px !important;
        line-height: 1 !important;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .cmi-auth-ben-icon i {
        margin: 0 !important;
        line-height: 1 !important;
        color: #fde047 !important;
    }

    .cmi-auth-benefits li > div > strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 2px;
    }

    .cmi-auth-benefits li > div > span {
        display: block;
        font-size: 12.2px;
        line-height: 1.45;
        color: rgba(226, 232, 240, 0.88);
    }

    /* Métricas de confianza */
    .cmi-auth-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-top: 18px;
    }

    .cmi-auth-metric {
        background: rgba(0, 0, 0, 0.24);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 11px;
        padding: 10px 8px;
        text-align: center;
    }

    .cmi-auth-metric strong {
        display: block;
        font-size: 17px;
        font-weight: 900;
        color: #fde047;
        line-height: 1.15;
    }

    .cmi-auth-metric small {
        display: block;
        font-size: 10.5px;
        color: rgba(226, 232, 240, 0.85);
        margin-top: 3px;
        line-height: 1.25;
    }

    /* Caja de apoyo WhatsApp en aside */
    .cmi-auth-aside-foot {
        border-top: 1px solid rgba(255, 255, 255, 0.16);
        padding-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .cmi-auth-trust-line {
        font-size: 11.8px;
        color: rgba(226, 232, 240, 0.86);
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .cmi-auth-trust-line i {
        color: #86efac;
    }

    .cmi-auth-wa-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 10px;
        background: rgba(37, 211, 102, 0.18);
        border: 1px solid rgba(37, 211, 102, 0.48);
        color: #ffffff !important;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.18s ease, transform 0.18s ease;
    }

    .cmi-auth-wa-pill:hover {
        background: #25d366;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Panel Derecho del Formulario */
    .cmi-auth-main {
        padding: 36px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    @media (max-width: 640px) {
        .cmi-auth-aside {
            padding: 26px 20px;
        }
        .cmi-auth-main {
            padding: 26px 20px;
        }
        .cmi-auth-aside h2 {
            font-size: 22px;
        }
    }

    .cmi-auth-head {
        margin-bottom: 22px;
    }

    .cmi-auth-head-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        padding: 4px 11px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .cmi-auth-head h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .cmi-auth-head p {
        margin: 0;
        font-size: 14px;
        color: #475569;
        line-height: 1.5;
    }

    /* Alertas limpias */
    .cmi-auth-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13.5px;
        line-height: 1.45;
        font-weight: 600;
    }

    .cmi-auth-alert i {
        font-size: 17px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .cmi-auth-alert.is-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .cmi-auth-alert.is-success {
        background: #f0fdf4;
        border: 1px solid #86efac;
        color: #14532d;
    }

    .cmi-auth-alert.is-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
    }

    /* Inputs y etiquetas modernas */
    .cmi-auth-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #15803d;
        border-bottom: 1px dashed #cbd5e1;
        padding-bottom: 6px;
        margin: 18px 0 14px;
    }

    .cmi-auth-section-title:first-of-type {
        margin-top: 4px;
    }

    .cmi-auth-section-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #15803d;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 900;
    }

    .cmi-auth-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    @media (max-width: 640px) {
        .cmi-auth-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .cmi-auth-field {
        margin-bottom: 14px;
    }

    .cmi-auth-grid-2 .cmi-auth-field {
        margin-bottom: 0;
    }

    .cmi-auth-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .cmi-auth-field label .req {
        color: #dc2626;
        font-style: normal;
        margin-left: 2px;
    }

    .cmi-auth-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .cmi-auth-input-icon {
        position: absolute;
        left: 13px;
        color: #64748b;
        font-size: 14px;
        pointer-events: none;
        z-index: 2;
    }

    .cmi-auth-input,
    .cmi-auth-select {
        width: 100% !important;
        height: 44px !important;
        padding: 9px 14px 9px 38px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 11px !important;
        background: #f8fafc !important;
        color: #0f172a !important;
        font-size: 14px !important;
        font-weight: 500;
        box-shadow: none !important;
        transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease !important;
    }

    .cmi-auth-input.has-toggle {
        padding-right: 42px !important;
    }

    .cmi-auth-input:focus,
    .cmi-auth-select:focus {
        border-color: #15803d !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3.5px rgba(21, 128, 61, 0.14) !important;
        outline: none !important;
    }

    .cmi-auth-input.is-invalid,
    .cmi-auth-select.is-invalid {
        border-color: #dc2626 !important;
        background: #fef2f2 !important;
    }

    .cmi-auth-pw-toggle {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: #64748b;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 3;
    }

    .cmi-auth-pw-toggle:hover {
        color: #15803d;
        background: #f0fdf4;
    }

    .cmi-auth-err {
        display: block;
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        margin-top: 5px;
    }

    .cmi-auth-row-between {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin: 12px 0 18px;
    }

    .cmi-auth-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        margin: 0;
    }

    .cmi-auth-check input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #15803d;
        margin: 0;
    }

    .cmi-auth-inline-link {
        font-size: 13px;
        font-weight: 700;
        color: #15803d !important;
        text-decoration: none !important;
    }

    .cmi-auth-inline-link:hover {
        text-decoration: underline !important;
        color: #14532d !important;
    }

    /* Botones CTA */
    .cmi-auth-submit {
        width: 100%;
        height: 48px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 60%, #6EB04F 100%);
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: 0.01em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        cursor: pointer;
        box-shadow: 0 10px 24px rgba(27, 94, 32, 0.28);
        transition: transform 0.16s ease, box-shadow 0.16s ease, opacity 0.16s ease;
    }

    .cmi-auth-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(27, 94, 32, 0.36);
        color: #ffffff !important;
    }

    .cmi-auth-submit:disabled {
        opacity: 0.52;
        cursor: not-allowed;
        box-shadow: none;
    }

    .cmi-auth-btn-gold {
        background: linear-gradient(135deg, #ca8a04, #eab308);
        color: #0f172a !important;
        box-shadow: 0 10px 24px rgba(202, 138, 4, 0.28);
    }

    .cmi-auth-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 11px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b !important;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }

    .cmi-auth-btn-outline:hover {
        border-color: #15803d;
        color: #15803d !important;
        background: #f0fdf4;
    }

    /* Footer dentro de la tarjeta */
    .cmi-auth-footer-links {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        font-size: 13.5px;
        color: #475569;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .cmi-auth-footer-links a {
        font-weight: 800;
        color: #15803d !important;
        text-decoration: none !important;
    }

    .cmi-auth-footer-links a:hover {
        text-decoration: underline !important;
    }

    /* Tarjeta dinámica de rol en Registro */
    .cmi-role-perk-box {
        margin-top: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: linear-gradient(135deg, #f0fdf4, #eff6ff);
        border: 1px solid #bbf7d0;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.8px;
        color: #14532d;
    }

    .cmi-role-perk-box i {
        color: #15803d;
        font-size: 18px;
        margin-top: 2px;
    }

    .cmi-role-perk-box strong {
        display: block;
        font-size: 13px;
        color: #0f172a;
        margin-bottom: 2px;
    }

    /* Etiquetas de intereses en Suscribirme */
    .cmi-sub-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin: 14px 0 20px;
    }

    .cmi-sub-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        font-size: 12.2px;
        font-weight: 700;
    }

    /* Pasos en recuperación de contraseña */
    .cmi-auth-steps {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin-top: 6px;
    }

    .cmi-auth-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 11px 13px;
    }

    .cmi-auth-step-n {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #eab308;
        color: #0f172a !important;
        font-size: 12px !important;
        font-weight: 900;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0;
    }

    .cmi-auth-step > div > strong {
        display: block;
        font-size: 13.5px;
        color: #ffffff;
    }

    .cmi-auth-step > div > span {
        display: block;
        font-size: 12px;
        color: rgba(226, 232, 240, 0.86);
        line-height: 1.4;
    }

    /* Botones sociales (Google) */
    .social-login {
        margin: 16px 0 8px;
    }

    .social-login__divider {
        display: flex;
        align-items: center;
        text-align: center;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 700;
        margin: 14px 0;
    }

    .social-login__divider::before,
    .social-login__divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }

    .social-login__divider span {
        padding: 0 12px;
    }

    .social-login__btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        height: 46px;
        padding: 10px 16px;
        background: #ffffff;
        color: #1e293b !important;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }

    .social-login__btn:hover,
    .social-login__btn:focus {
        background: #f8fafc;
        border-color: #15803d;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        transform: translateY(-1px);
    }

    /* Accesos directos a vitrinas debajo del split card */
    .cmi-auth-bottom-strip {
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cmi-auth-strip-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid #e2e8f0;
        color: #334155 !important;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }

    .cmi-auth-strip-link i {
        color: #15803d;
    }

    .cmi-auth-strip-link:hover {
        background: #ffffff;
        border-color: #6EB04F;
        color: #1b5e20 !important;
    }

    /* Caja de Autorización de Datos Personales (Ley 1581 de 2012) */
    .cmi-hd-box {
        margin: 14px 0 18px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        transition: border-color 0.16s ease, background 0.16s ease;
    }

    .cmi-hd-box:focus-within {
        border-color: #15803d;
        background: #f0fdf4;
    }

    .cmi-hd-box.is-invalid {
        border-color: #dc2626;
        background: #fef2f2;
    }

    .cmi-hd-label {
        display: flex !important;
        align-items: flex-start;
        gap: 10px;
        margin: 0 !important;
        cursor: pointer;
        font-size: 12.4px;
        font-weight: 500;
        color: #334155;
        line-height: 1.5;
    }

    .cmi-hd-label input[type="checkbox"] {
        width: 17px;
        height: 17px;
        margin: 2px 0 0 0 !important;
        flex-shrink: 0;
        accent-color: #15803d;
        cursor: pointer;
    }

    .cmi-hd-label .req {
        color: #dc2626;
        font-style: normal;
        font-weight: 800;
    }

    .cmi-hd-label a {
        color: #15803d !important;
        font-weight: 700;
        text-decoration: underline !important;
    }

    .cmi-hd-label a:hover {
        color: #14532d !important;
    }
</style>
