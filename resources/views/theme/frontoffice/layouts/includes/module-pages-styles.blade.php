@include('theme.frontoffice.layouts.includes.property-card-styles')
<style>
    /* =====================================================================
       CMI FRONTOFFICE MODULES DESIGN SYSTEM
       (Nosotros · Servicios · Noticias · Contáctanos · Pagos)
       ===================================================================== */
    .cmi-mod-page {
        background: #f8fafc;
        min-height: 70vh;
        color: #0f172a;
    }

    .cmi-mod-container {
        width: 100%;
        max-width: 1380px;
        margin: 0 auto;
        padding: 28px 24px 56px;
        box-sizing: border-box;
    }

    @media (max-width: 767px) {
        .cmi-mod-container {
            padding: 18px 14px 40px;
        }
    }

    .cmi-mod-page select.cmi-native-select,
    .cmi-mod-page select[data-native-select="true"] {
        display: block !important;
        width: 100% !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        font-weight: 700 !important;
        opacity: 1 !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        padding-right: 36px !important;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2314532d'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 11px center !important;
        background-size: 18px 18px !important;
    }
    .cmi-mod-page select.cmi-native-select option,
    .cmi-mod-page select[data-native-select="true"] option {
        color: #0f172a !important;
        background-color: #ffffff !important;
        font-weight: 600;
    }

    /* Executive Full-Width Hero Banner */
    .cmi-mod-hero {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 55%, #1b5e20 100%);
        padding: 36px 0 34px;
        color: #ffffff;
        border-bottom: 3px solid #6eb04f;
        position: relative;
        overflow: hidden;
    }

    .cmi-mod-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 88% 22%, rgba(234, 179, 8, 0.16), transparent 40%);
        pointer-events: none;
    }

    .cmi-mod-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cmi-mod-crumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.78);
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .cmi-mod-crumb a {
        color: #bbf7d0 !important;
        text-decoration: none !important;
        font-weight: 700;
    }

    .cmi-mod-crumb a:hover {
        text-decoration: underline !important;
    }

    .cmi-mod-hero h1 {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        font-size: 31px !important;
        font-weight: 900 !important;
        color: #ffffff !important;
        line-height: 1.2 !important;
        letter-spacing: -0.02em;
    }

    @media (max-width: 767px) {
        .cmi-mod-hero h1 {
            font-size: 23px !important;
        }
    }

    .cmi-mod-hero-sub {
        margin: 9px 0 0;
        font-size: 14.5px;
        color: rgba(255, 255, 255, 0.86);
        max-width: 720px;
        line-height: 1.55;
    }

    .cmi-mod-hero-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cmi-hero-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }

    .cmi-hero-chip:hover {
        background: #ffffff;
        color: #1b5e20 !important;
    }

    .cmi-hero-chip-wa {
        background: #25d366;
        border-color: #25d366;
        color: #ffffff !important;
    }

    .cmi-hero-chip-wa:hover {
        background: #1ebe57;
        color: #ffffff !important;
    }

    .cmi-hero-chip-gold,
    .cmi-hero-chip-gold:link,
    .cmi-hero-chip-gold:visited {
        background: linear-gradient(135deg, #fde047, #eab308);
        border-color: #fde047;
        color: #0f172a !important;
        font-weight: 800;
    }

    .cmi-hero-chip-gold:hover,
    .cmi-hero-chip-gold:focus {
        background: #fef08a;
        border-color: #fef08a;
        color: #0f172a !important;
    }

    .cmi-hero-chip-dark,
    .cmi-hero-chip-dark:link,
    .cmi-hero-chip-dark:visited,
    .cmi-hero-chip-dark:hover {
        color: #ffffff !important;
    }

    /* Main Content Body & 2-Column Layout */
    .cmi-mod-body {
        padding: 34px 0 56px;
    }

    .cmi-mod-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 28px;
        align-items: start;
    }
    .cmi-mod-layout > *,
    .cmi-ed-grid > * {
        min-width: 0;
        max-width: 100%;
    }

    @media (max-width: 1024px) {
        .cmi-mod-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    /* Surface Cards */
    .cmi-surface {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px 26px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    @media (max-width: 640px) {
        .cmi-surface {
            padding: 18px 16px;
        }
    }

    .cmi-surface-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 2px solid #f1f5f9;
    }

    .cmi-surface-head h2,
    .cmi-surface-head h3 {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        font-size: 20px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cmi-surface-head h2 i,
    .cmi-surface-head h3 i {
        color: #1b5e20;
    }

    /* Editorial 2-Column Card Grid (Servicios / Noticias) */
    .cmi-ed-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    @media (max-width: 760px) {
        .cmi-ed-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .cmi-ed-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.22s ease, border-color 0.2s ease;
    }

    .cmi-ed-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.11);
        border-color: #cbd5e1;
    }

    .cmi-ed-media {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #0f172a;
        display: block;
    }

    .cmi-ed-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .cmi-ed-card:hover .cmi-ed-media img {
        transform: scale(1.04);
    }

    .cmi-ed-cat-pill {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(27, 94, 32, 0.92);
        color: #ffffff;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
    }

    .cmi-ed-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }

    .cmi-ed-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .cmi-ed-meta i {
        color: #6eb04f;
        margin-right: 4px;
    }

    .cmi-ed-title {
        margin: 0 0 8px !important;
        padding: 0 !important;
        border: none !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        color: #0f172a !important;
    }

    .cmi-ed-title a {
        color: #0f172a !important;
        text-decoration: none !important;
    }

    .cmi-ed-card:hover .cmi-ed-title a {
        color: #1b5e20 !important;
    }

    .cmi-ed-sub {
        font-size: 13.5px;
        font-weight: 700;
        color: #334155;
        margin: 0 0 8px;
        line-height: 1.4;
    }

    .cmi-ed-excerpt {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.6;
        margin: 0 0 16px;
        flex: 1 1 auto;
    }

    .cmi-ed-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 14px;
    }

    .cmi-ed-tag {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .cmi-ed-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 13px;
        border-top: 1px solid #f1f5f9;
        margin-top: auto;
    }

    /* Buttons */
    .cmi-btn-emerald {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 9px;
        border: none;
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.16s ease, filter 0.16s ease;
    }

    .cmi-btn-emerald:hover {
        filter: brightness(1.07);
        transform: translateY(-1px);
    }

    .cmi-btn-emerald:disabled {
        opacity: 0.52;
        cursor: not-allowed;
        transform: none;
    }

    .cmi-btn-wa-soft {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 9px;
        border: 1px solid #25d366;
        background: #f0fdf4;
        color: #15803d !important;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }

    .cmi-btn-wa-soft:hover {
        background: #25d366;
        color: #ffffff !important;
    }

    .cmi-btn-amber {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 9px;
        border: none;
        background: linear-gradient(135deg, #b45309, #d97706);
        color: #ffffff !important;
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        width: 100%;
    }

    .cmi-btn-amber:hover {
        filter: brightness(1.08);
    }

    /* Clean Modern Form Controls */
    .cmi-form-modern .form-group {
        margin-bottom: 16px;
    }

    .cmi-form-modern label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .cmi-form-modern .form-control {
        height: 43px;
        border-radius: 9px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff;
        color: #0f172a !important;
        font-size: 13.5px;
        box-shadow: none !important;
        padding: 8px 12px;
    }

    .cmi-form-modern .form-control[readonly] {
        background: #f1f5f9 !important;
        color: #334155 !important;
    }

    .cmi-form-modern textarea.form-control {
        height: auto;
        min-height: 120px;
    }

    .cmi-form-modern .form-control:focus {
        border-color: #1b5e20 !important;
        box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12) !important;
    }

    .cmi-form-divider {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 10px 14px;
        margin: 18px 0 14px;
        font-size: 13px;
        font-weight: 800;
        color: #14532d;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Rich Editorial Content (Detalle Noticia / Detalle Servicio) */
    .cmi-richtext {
        font-size: 15px;
        line-height: 1.75;
        color: #1e293b;
        overflow-wrap: break-word;
    }

    .cmi-richtext p {
        color: #1e293b;
        margin-bottom: 14px;
    }

    .cmi-richtext img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    /* Sidebar Cards */
    .cmi-side-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .cmi-side-box h3 {
        margin: 0 0 15px !important;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f5f9;
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #1b5e20 !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cmi-side-wa {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
        color: #ffffff;
        border-radius: 14px;
        padding: 22px 20px;
        margin-bottom: 20px;
        text-align: center;
    }

    .cmi-side-wa h4 {
        margin: 8px 0 6px;
        font-size: 16px;
        font-weight: 800;
        color: #ffffff;
    }

    .cmi-side-wa p {
        margin: 0 0 14px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.5;
    }

    .cmi-side-wa a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        padding: 10px 14px;
        border-radius: 9px;
        background: #25d366;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
    }

    .cmi-side-wa a:hover {
        background: #1ebe57;
    }

    /* Mini Featured List */
    .cmi-mini-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .cmi-mini-item {
        display: flex;
        align-items: center;
        gap: 11px;
        text-decoration: none !important;
        padding: 8px;
        border-radius: 10px;
        border: 1px solid #f1f5f9;
        background: #f8fafc;
        transition: all 0.16s ease;
    }

    .cmi-mini-item:hover {
        border-color: #bbf7d0;
        background: #f0fdf4;
    }

    .cmi-mini-item img {
        width: 72px;
        height: 58px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #0f172a;
    }

    .cmi-mini-item strong {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cmi-mini-item span {
        display: block;
        font-size: 11.5px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cmi-mini-item em {
        font-style: normal;
        font-size: 12px;
        font-weight: 800;
        color: #1b5e20;
    }

    /* Clean Pagination */
    .cmi-mod-pagination {
        margin-top: 28px;
        text-align: center;
    }

    .cmi-mod-pagination .pagination {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        justify-content: center;
        margin: 0;
    }

    .cmi-mod-pagination .pagination > li > a,
    .cmi-mod-pagination .pagination > li > span {
        color: #1b5e20;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        font-weight: 800;
        min-width: 38px;
        height: 38px;
        line-height: 36px;
        padding: 0 12px;
        border-radius: 10px !important;
        transition: all 0.18s ease;
    }

    .cmi-mod-pagination .pagination > .active > a,
    .cmi-mod-pagination .pagination > .active > span,
    .cmi-mod-pagination .pagination > li > a:hover {
        background: #1b5e20 !important;
        border-color: #1b5e20 !important;
        color: #ffffff !important;
    }

    .cmi-mod-pagination svg {
        display: none;
    }

    /* SliderCaptcha Clean Framing */
    #captcha-slider {
        touch-action: none;
    }

    #captcha-slider canvas {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        max-width: none !important;
        vertical-align: top !important;
        box-shadow: none !important;
    }

    #captcha-slider canvas.block {
        position: absolute !important;
        left: 0;
        top: 0 !important;
        background: transparent !important;
    }

    .cmi-map-embed iframe {
        width: 100% !important;
        min-height: 350px;
        border: 0;
        border-radius: 12px;
        display: block;
    }

    /* Lightbox Modal */
    .cmi-lightbox {
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.88);
        backdrop-filter: blur(5px);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .cmi-lightbox.open {
        display: flex;
    }

    .cmi-lightbox-inner {
        position: relative;
        max-width: 92vw;
        max-height: 90vh;
        text-align: center;
    }

    .cmi-lightbox-inner img {
        max-width: 100%;
        max-height: 80vh;
        border-radius: 10px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        background: #ffffff;
    }

    .cmi-lightbox-caption {
        margin-top: 12px;
        color: #f8fafc;
        font-size: 14px;
        font-weight: 700;
    }

    .cmi-lightbox-close {
        position: fixed;
        top: 18px;
        right: 22px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(15, 23, 42, 0.8);
        color: #ffffff;
        font-size: 20px;
        cursor: pointer;
    }
</style>
