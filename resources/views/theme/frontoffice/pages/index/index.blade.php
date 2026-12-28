<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @section('title', config('app.name', 'Inmobiliaria en Ibagué: Arriendos, Ventas y Avalúos | Consulta Mis Inmuebles'))
    @section('meta_description', '¿Buscas o tienes un inmueble en Ibagué y el Tolima? Somos tu agencia inmobiliaria experta en arriendos seguros, ventas rápidas, 10 simuladores Colombia 2026 y avalúos certificados R.A.A. / A.N.A.')
    @section('meta_keywords', 'inmobiliaria Ibagué, inmuebles en arriendo Ibagué, inmuebles en venta Ibagué, casas y apartamentos en Tolima, avalúos certificados RAA Colombia, administración inmobiliaria, simulador crédito hipotecario 2026, simulador gastos notariales, Ley 820 arriendos, Consulta Mis Inmuebles')
    @section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-home.jpg')
    @section('meta_image_alt', 'Consulta Mis Inmuebles S.A.S. — Arriendos Seguros, Ventas y Avalúos Certificados en Ibagué y el Tolima')
    <title>@yield('title')</title>
    @include('theme.frontoffice.layouts.includes.meta')
    @include('theme.frontoffice.layouts.includes.head')
    @include('theme.frontoffice.layouts.includes.property-card-styles')
    <style>
        /* =====================================================================
           CMI HOMEPAGE — FULL-WIDTH EXECUTIVE REAL ESTATE DESIGN
           ===================================================================== */
        body.cmi-home-body {
            background: #ffffff;
            color: #0f172a;
            overflow-x: clip;
        }

        body.cmi-home-body #page-content {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        /* Hero Dynamic Carousel Banner */
        .cmi-hero-banner {
            width: 100%;
            margin-top: 156px;
            background: #0b1f14;
            position: relative;
            overflow: hidden;
        }

        @media (max-width: 991px) {
            .cmi-hero-banner {
                margin-top: 96px;
            }
        }

        @media (max-width: 767px) {
            .cmi-hero-banner {
                margin-top: 0;
            }
        }

        .cmi-hero-slide {
            position: relative;
            width: 100%;
            height: 550px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #0b1f14;
        }

        .cmi-hero-backdrop {
            position: absolute;
            inset: -24px;
            background-size: cover;
            background-position: center;
            filter: blur(22px) brightness(0.42) saturate(1.1);
            transform: scale(1.08);
            z-index: 1;
        }

        .cmi-hero-slide::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 44px;
            background: linear-gradient(to top, rgba(7, 25, 16, 0.78), rgba(7, 25, 16, 0));
            z-index: 2;
            pointer-events: none;
        }

        .cmi-hero-slide-link {
            position: relative;
            z-index: 3;
            width: 100%;
            height: 100%;
            padding: 10px 14px 40px;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cmi-hero-img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: 100%;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            border-radius: 6px;
        }

        .cmi-hero-ctrl {
            background-image: none !important;
            width: 68px !important;
            opacity: 1 !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            z-index: 5 !important;
        }

        .cmi-hero-arrow {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.56);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            backdrop-filter: blur(6px);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .cmi-hero-ctrl:hover .cmi-hero-arrow {
            background: #1b5e20;
            transform: scale(1.08);
        }

        .cmi-hero-indicators {
            bottom: 10px !important;
            margin-bottom: 0 !important;
            z-index: 5 !important;
        }

        .cmi-hero-indicators li {
            width: 10px !important;
            height: 10px !important;
            border-radius: 999px !important;
            border: none !important;
            background: rgba(255, 255, 255, 0.5) !important;
            margin: 0 4px !important;
            transition: all 0.25s ease;
        }

        .cmi-hero-indicators li.active {
            width: 28px !important;
            height: 10px !important;
            background: #6eb04f !important;
        }

        @media (max-width: 1199px) {
            .cmi-hero-slide {
                height: 460px;
            }
        }

        @media (max-width: 991px) {
            .cmi-hero-slide {
                height: 390px;
            }

            .cmi-hero-slide-link {
                padding: 8px 10px 36px;
            }

            .cmi-hero-indicators {
                bottom: 9px !important;
            }
        }

        @media (max-width: 767px) {
            .cmi-hero-slide {
                height: 265px;
            }

            .cmi-hero-slide-link {
                padding: 6px 8px 32px;
            }

            .cmi-hero-indicators {
                bottom: 7px !important;
            }

            .cmi-hero-ctrl {
                width: 46px !important;
            }

            .cmi-hero-arrow {
                width: 34px;
                height: 34px;
                font-size: 13px;
            }
        }

        /* Fallback Hero */
        .cmi-hero-fallback {
            background: linear-gradient(135deg, #0f172a 0%, #14532d 55%, #1b5e20 100%);
            padding: 78px 0 96px;
            color: #ffffff;
        }

        .cmi-hero-fallback-inner {
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
        }

        .cmi-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fef08a;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .cmi-hero-fallback h1 {
            color: #ffffff !important;
            font-size: 38px;
            font-weight: 900;
            margin: 0 0 12px !important;
            border: none !important;
            line-height: 1.15;
        }

        .cmi-hero-fallback p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin: 0 0 24px;
            line-height: 1.55;
        }

        .cmi-hero-fallback-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Executive Search Shell (debajo del slider, sin tapar las fotos) */
        .cmi-search-shell {
            position: relative;
            z-index: 25;
            margin-top: 22px;
            padding-bottom: 24px;
        }

        @media (max-width: 991px) {
            .cmi-search-shell {
                margin-top: 18px;
            }
        }

        .cmi-search-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px 24px 22px;
            box-shadow: 0 18px 48px rgba(15, 23, 42, 0.11);
        }

        .cmi-search-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .cmi-search-tabs {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            flex-wrap: wrap;
        }

        .cmi-search-tab {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            padding: 7px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .cmi-search-tab:hover {
            color: #0f172a;
        }

        .cmi-search-tab.active {
            background: #1b5e20;
            color: #ffffff !important;
            box-shadow: 0 3px 10px rgba(27, 94, 32, 0.25);
        }

        .cmi-search-shortcuts {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cmi-shortcut-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1b5e20 !important;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 6px 12px;
            border-radius: 999px;
            text-decoration: none !important;
            transition: all 0.18s ease;
        }

        .cmi-shortcut-link:hover {
            background: #1b5e20;
            color: #ffffff !important;
            border-color: #1b5e20;
        }

        .cmi-search-grid {
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr) minmax(0, 1.05fr) minmax(0, 1.05fr) minmax(0, 0.78fr) minmax(0, 1.2fr) auto;
            gap: 10px;
            align-items: end;
        }
        .cmi-search-grid > *,
        .cmi-quick-body > *,
        .cmi-quick-inputs > * {
            min-width: 0;
            max-width: 100%;
        }

        @media (max-width: 1279px) {
            .cmi-search-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 680px) {
            .cmi-search-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .cmi-field label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin: 0 0 6px;
        }

        .cmi-input,
        .cmi-select {
            width: 100%;
            height: 44px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 13.5px;
            font-weight: 500;
            padding: 0 12px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .cmi-input:focus,
        .cmi-select:focus {
            border-color: #1b5e20;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12);
        }

        .cmi-search-submit {
            height: 44px;
            padding: 0 24px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            white-space: nowrap;
            box-shadow: 0 6px 16px rgba(27, 94, 32, 0.25);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
            width: 100%;
        }

        .cmi-search-submit:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 10px 22px rgba(27, 94, 32, 0.32);
        }

        /* Trust KPI Strip */
        .cmi-kpi-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        @media (max-width: 991px) {
            .cmi-kpi-strip {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .cmi-kpi-strip {
                grid-template-columns: 1fr;
            }
        }

        .cmi-kpi-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            text-decoration: none !important;
            color: inherit !important;
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .cmi-kpi-card:hover {
            transform: translateY(-2px);
            border-color: #86efac;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .cmi-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: #ecfdf5;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .cmi-kpi-icon-gold {
            background: #fefce8;
            color: #a16207;
        }

        .cmi-kpi-num {
            display: block;
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.1;
        }

        .cmi-kpi-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
        }

        /* Alternating Full-Bleed Bands */
        .cmi-band {
            padding: 54px 0;
            width: 100%;
        }

        @media (max-width: 767px) {
            .cmi-band {
                padding: 36px 0;
            }
        }

        .cmi-band-soft {
            background: #f8fafc;
            border-top: 1px solid #eef2f6;
            border-bottom: 1px solid #eef2f6;
        }

        .cmi-band-white {
            background: #ffffff;
        }

        /* Section Headers */
        .cmi-sec-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .cmi-sec-header-center {
            flex-direction: column;
            align-items: center;
            text-align: center;
            max-width: 760px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 34px;
        }

        .cmi-sec-title-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cmi-sec-badge {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(27, 94, 32, 0.22);
        }

        .cmi-sec-badge-gold {
            background: linear-gradient(135deg, #b45309, #eab308);
            box-shadow: 0 6px 16px rgba(180, 83, 9, 0.22);
        }

        .cmi-sec-heading-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cmi-sec-header h2 {
            font-size: 26px !important;
            font-weight: 900 !important;
            color: #0f172a !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            line-height: 1.2 !important;
            letter-spacing: -0.02em;
        }

        @media (max-width: 767px) {
            .cmi-sec-header h2 {
                font-size: 22px !important;
            }
        }

        .cmi-sec-count {
            display: inline-flex;
            align-items: center;
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #c8e6c9;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .cmi-sec-sub {
            margin: 5px 0 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
        }

        .cmi-eyebrow-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ecfdf5;
            color: #1b5e20;
            border: 1px solid #bbf7d0;
            padding: 5px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
        }

        .cmi-sec-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #1b5e20;
            color: #1b5e20 !important;
            font-size: 13.5px;
            font-weight: 800;
            text-decoration: none !important;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .cmi-sec-link:hover {
            background: #1b5e20;
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        .cmi-sec-link.cmi-sec-link-dark,
        .cmi-sec-link.cmi-sec-link-dark:link,
        .cmi-sec-link.cmi-sec-link-dark:visited {
            color: #ffffff !important;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.2);
        }

        .cmi-sec-link.cmi-sec-link-dark i {
            color: #fde68a !important;
        }

        .cmi-sec-link.cmi-sec-link-dark:hover,
        .cmi-sec-link.cmi-sec-link-dark:focus {
            color: #ffffff !important;
            filter: brightness(1.12);
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(27, 94, 32, 0.3);
        }

        /* Section Interactive Filter Toolbar */
        .cmi-filter-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
        }

        .cmi-filter-pills {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .cmi-pill {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #334155;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .cmi-pill:hover {
            border-color: #6eb04f;
            color: #1b5e20;
            background: #f0fdf4;
        }

        .cmi-pill.active {
            background: #1b5e20;
            border-color: #1b5e20;
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(27, 94, 32, 0.2);
        }

        .cmi-filter-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cmi-ctrl-select {
            height: 36px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 600;
            padding: 0 11px;
            outline: none;
            cursor: pointer;
        }

        .cmi-ctrl-select:focus {
            border-color: #1b5e20;
        }

        /* Load More Bar */
        .cmi-load-more-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .cmi-btn-load-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            background: #1b5e20;
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(27, 94, 32, 0.2);
            transition: all 0.18s ease;
        }

        .cmi-btn-load-more:hover {
            background: #14532d;
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        .cmi-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 20px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .cmi-btn-outline:hover {
            border-color: #1b5e20;
            color: #1b5e20 !important;
            background: #f0fdf4;
        }

        .cmi-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 10px;
            background: #6eb04f;
            color: #ffffff !important;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none !important;
        }

        .cmi-btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 10px;
            background: #eab308;
            color: #0f172a !important;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none !important;
        }

        /* Executive Mid-Page CTA Band */
        .cmi-cta-band {
            padding: 26px 0;
            background: linear-gradient(135deg, #0f172a 0%, #14532d 55%, #1b5e20 100%);
        }

        .cmi-cta-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            padding: 10px 0;
        }

        .cmi-cta-copy {
            max-width: 780px;
        }

        .cmi-cta-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(254, 240, 138, 0.16);
            color: #fde047;
            border: 1px solid rgba(254, 240, 138, 0.35);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
        }

        .cmi-cta-copy h3 {
            margin: 0 0 6px !important;
            font-size: 24px !important;
            font-weight: 900 !important;
            color: #ffffff !important;
            line-height: 1.25;
        }

        .cmi-cta-copy p {
            margin: 0;
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .cmi-cta-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .cmi-cta-btn-light {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 10px;
            background: #ffffff;
            color: #0f172a !important;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
            transition: transform 0.18s ease;
        }

        .cmi-cta-btn-light:hover {
            transform: translateY(-2px);
        }

        .cmi-cta-btn-wa {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 10px;
            background: #25d366;
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none !important;
            box-shadow: 0 6px 18px rgba(37, 211, 102, 0.3);
            transition: transform 0.18s ease, background 0.18s ease;
        }

        .cmi-cta-btn-wa:hover {
            background: #1ebe57;
            transform: translateY(-2px);
        }

        /* Google CSE Card */
        .cmi-gcse-card {
            margin-top: 34px;
            padding: 16px 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .cmi-gcse-label {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Interactive Map */
        .cmi-map-legend {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cmi-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .cmi-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .cmi-dot-rent {
            background: #1b5e20;
        }

        .cmi-dot-sale {
            background: #eab308;
        }

        .cmi-map-shell {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #dbe4ee;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            background: #e2e8f0;
        }

        #home-properties-map {
            height: 520px;
            width: 100%;
            z-index: 1;
        }

        @media (max-width: 767px) {
            #home-properties-map {
                height: 360px;
            }
        }

        /* Credit Simulators Hub */
        .cmi-disclaimer {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 26px;
        }

        .cmi-disclaimer i {
            font-size: 20px;
            color: #1b5e20;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .cmi-disclaimer p {
            margin: 0;
            color: #334155;
            font-size: 13px;
            line-height: 1.5;
        }

        .cmi-sim-hub-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
        }

        @media (max-width: 1360px) {
            .cmi-sim-hub-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 820px) {
            .cmi-sim-hub-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 540px) {
            .cmi-sim-hub-grid {
                grid-template-columns: 1fr;
            }
        }

        /* 2026 Indicators Bar & Quick Calculator Widget on Home */
        .cmi-home-law-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            padding: 13px 16px;
            background: linear-gradient(135deg, #0b1f14 0%, #14532d 100%);
            border-radius: 13px;
            color: #ffffff;
            align-items: center;
            justify-content: space-between;
        }

        .cmi-home-law-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .cmi-home-law-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            padding: 5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .cmi-home-law-chip strong {
            color: #86efac;
            font-weight: 800;
        }

        .cmi-quick-calc {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 15px;
            padding: 18px 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .cmi-quick-calc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .cmi-quick-calc-title {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .cmi-quick-calc-tabs {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 6px;
            background: #e2e8f0;
            padding: 4px;
            border-radius: 10px;
        }

        .cmi-quick-tab {
            border: none;
            background: transparent;
            color: #334155 !important;
            font-size: 12.5px;
            font-weight: 800;
            padding: 7px 13px;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .cmi-quick-tab.active {
            background: #1b5e20 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(27, 94, 32, 0.25);
        }

        .cmi-quick-body {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr) auto;
            gap: 14px;
            align-items: center;
        }

        @media (max-width: 960px) {
            .cmi-quick-body {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .cmi-quick-inputs {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        @media (max-width: 640px) {
            .cmi-quick-inputs {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .cmi-quick-field label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 4px;
        }

        .cmi-quick-field input,
        .cmi-quick-field select {
            width: 100%;
            height: 40px;
            border: 1.5px solid #cbd5e1;
            border-radius: 9px;
            padding: 0 10px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            background: #ffffff;
        }

        .cmi-quick-result {
            background: #ffffff;
            border: 1.5px solid #86efac;
            border-radius: 11px;
            padding: 10px 14px;
        }

        .cmi-quick-result span {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #166534;
        }

        .cmi-quick-result strong {
            display: block;
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.2;
        }

        .cmi-quick-result small {
            display: block;
            font-size: 11.5px;
            color: #475569;
            margin-top: 2px;
        }

        .cmi-sim-filter-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .cmi-sim-filter-btn {
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #334155 !important;
            font-size: 13px;
            font-weight: 800;
            padding: 8px 15px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.16s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .cmi-sim-filter-btn:hover {
            border-color: #1b5e20;
            color: #1b5e20 !important;
            background: #f0fdf4;
        }

        .cmi-sim-filter-btn.active {
            background: #1b5e20 !important;
            border-color: #1b5e20 !important;
            color: #ffffff !important;
        }

        .cmi-sim-law-tag {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 800;
            color: #14532d;
            background: #dcfce7;
            padding: 3px 8px;
            border-radius: 999px;
            width: fit-content;
            letter-spacing: 0.02em;
        }

        .cmi-sim-law-tag.is-sale {
            background: #fef3c7;
            color: #92400e;
        }

        .cmi-sim-law-tag.is-rent {
            background: #e0f2fe;
            color: #075985;
        }

        .cmi-sim-hub-card.is-hidden-sim {
            display: none !important;
        }

        .cmi-sim-hub-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .cmi-sim-hub-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.09);
            border-color: #86efac;
        }

        .cmi-sim-hub-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ecfdf5;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .cmi-sim-hub-card h4 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .cmi-sim-hub-card p {
            margin: 0;
            font-size: 13px;
            color: #475569;
            line-height: 1.55;
            flex: 1 1 auto;
        }

        .cmi-sim-hub-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 9px;
            border: 1px solid #1b5e20;
            color: #1b5e20 !important;
            background: #ffffff;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none !important;
            transition: all 0.18s ease;
        }

        .cmi-sim-hub-btn:hover {
            background: #1b5e20;
            color: #ffffff !important;
        }

        .cmi-sim-hub-btn.disabled {
            border-color: #cbd5e1;
            color: #94a3b8 !important;
            background: #f8fafc;
            cursor: default;
            pointer-events: none;
        }

        /* Services Showcase */
        .cmi-services-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        @media (max-width: 1120px) {
            .cmi-services-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .cmi-services-grid {
                grid-template-columns: 1fr;
            }
        }

        .cmi-service-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #1b5e20;
            border-radius: 14px;
            padding: 26px 22px 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .cmi-service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.1);
        }

        .cmi-service-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(135deg, #ecfdf5, #dcfce7);
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .cmi-service-card h3 {
            margin: 0 !important;
            font-size: 17px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
        }

        .cmi-service-card p {
            margin: 0;
            font-size: 13.5px;
            color: #475569;
            line-height: 1.6;
            flex: 1 1 auto;
        }

        .cmi-service-wa {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 9px;
            background: #25d366;
            color: #ffffff !important;
            font-size: 13.5px;
            font-weight: 800;
            text-decoration: none !important;
            margin-top: 6px;
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .cmi-service-wa:hover {
            background: #1ebe57;
            transform: translateY(-1px);
        }

        /* Testimonials */
        .cmi-testimonials-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        @media (max-width: 1120px) {
            .cmi-testimonials-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .cmi-testimonials-grid {
                grid-template-columns: 1fr;
            }
        }

        .cmi-tcard {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .cmi-tcard:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            background: #ffffff;
        }

        .cmi-tcard-stars {
            color: #f59e0b;
            font-size: 14px;
            letter-spacing: 2px;
        }

        .cmi-tcard-quote {
            margin: 0;
            font-size: 13.5px;
            color: #334155;
            line-height: 1.65;
            font-style: italic;
            flex: 1 1 auto;
        }

        .cmi-tcard-author {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }

        .cmi-tcard-author img {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #6eb04f;
            flex-shrink: 0;
        }

        .cmi-tcard-author strong {
            display: block;
            font-size: 14px;
            color: #0f172a;
            font-weight: 800;
            line-height: 1.2;
        }

        .cmi-tcard-author span {
            display: block;
            font-size: 12px;
            color: #1b5e20;
            font-weight: 700;
            margin-top: 2px;
        }

        /* AdSense Wrapper */
        .cmi-adsense-band {
            padding: 18px 0 30px;
            background: #ffffff;
        }
    </style>
</head>

<body class="page-homepage navigation-fixed-top page-slider page-slider-search-box cmi-fullwidth-page cmi-home-body"
    id="page-top" data-spy="scroll" data-target=".navigation" data-offset="100">
    <div id="fb-root"></div>
    <div class="wrapper">
        <div class="navigation">
            <div class="secondary-navigation color-black">
                <div class="container">
                    <div class="contact">
                        @include('theme.frontoffice.layouts.includes.contact')
                    </div>
                    <div class="user-area">
                        @include('theme.frontoffice.layouts.includes.actions')
                        @include('theme.frontoffice.layouts.includes.language-bar')
                    </div>
                </div>
            </div>
            <div class="container">
                @include('theme.frontoffice.layouts.includes.header')
            </div>
        </div>

        <div id="page-content">
            @yield('content')

            {{-- 1. HERO BANNER FULL-BLEED --}}
            @include('theme.frontoffice.layouts.includes.banner')

            {{-- 2. BUSCADOR EJECUTIVO FLOTANTE + INDICADORES CLAVE --}}
            <section class="cmi-search-shell" aria-label="Buscador de inmuebles">
                <div class="cmi-fluid">
                    <div class="cmi-search-card">
                        <div class="cmi-search-top">
                            @php
                                $homeRentalTabId = 1;
                                $homeSaleTabId = 2;
                                $homeDualTabId = null;
                                foreach ($status ?? [] as $stItem) {
                                    $stMode = \App\Models\Status::classifyName($stItem->name, (int) $stItem->id);
                                    if ($stMode === 'rental' && $homeRentalTabId === 1) {
                                        $homeRentalTabId = (int) $stItem->id;
                                    } elseif ($stMode === 'sale' && $homeSaleTabId === 2) {
                                        $homeSaleTabId = (int) $stItem->id;
                                    } elseif ($stMode === 'both' && $homeDualTabId === null) {
                                        $homeDualTabId = (int) $stItem->id;
                                    }
                                }
                                $homeDualCount = ($properties ?? collect())->whereIn('status_id', \App\Models\Property::dualStatusIds())->count();
                            @endphp
                            <div class="cmi-search-tabs" role="tablist" aria-label="Tipo de operación">
                                <button type="button" class="cmi-search-tab active" data-home-status="">
                                    <i class="fa fa-th-large"></i> Todos
                                </button>
                                <button type="button" class="cmi-search-tab" data-home-status="{{ $homeRentalTabId }}">
                                    <i class="fa fa-key"></i> Arriendo ({{ ($renta_properties ?? collect())->count() }})
                                </button>
                                <button type="button" class="cmi-search-tab" data-home-status="{{ $homeSaleTabId }}">
                                    <i class="fa fa-home"></i> Venta ({{ ($sale_properties ?? collect())->count() }})
                                </button>
                                @if($homeDualTabId && $homeDualCount > 0)
                                    <button type="button" class="cmi-search-tab" data-home-status="{{ $homeDualTabId }}">
                                        <i class="fa fa-exchange"></i> Venta y Arriendo ({{ $homeDualCount }})
                                    </button>
                                @endif
                            </div>
                            <div class="cmi-search-shortcuts">
                                <a href="#properties-map-section" class="cmi-shortcut-link">
                                    <i class="fa fa-map-marker"></i> Ver Mapa Interactivo
                                </a>
                                <a href="#tipos-de-credito" class="cmi-shortcut-link">
                                    <i class="fa fa-calculator"></i> 10 Simuladores Colombia 2026
                                </a>
                            </div>
                        </div>

                        <form action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET" class="cmi-search-grid">
                            <div class="cmi-field cmi-select-wrap">
                                <label for="home_status_id">Operación</label>
                                <select id="home_status_id" name="status_id" class="cmi-select cmi-native-select">
                                    <option value="">Arriendo o Venta</option>
                                    @foreach ($status ?? [] as $statu)
                                        <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-field cmi-select-wrap">
                                <label for="home_category_id">Tipo de Inmueble</label>
                                <select id="home_category_id" name="category_id" class="cmi-select cmi-native-select">
                                    <option value="">Todas las categorías</option>
                                    @foreach ($categories ?? [] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-field cmi-select-wrap">
                                <label for="home_state_id">Departamento</label>
                                <select id="home_state_id" name="state_id" class="cmi-select cmi-native-select" data-placeholder="Todos los departamentos">
                                    <option value="">Todos los departamentos</option>
                                    @foreach ($states ?? [] as $state)
                                        <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-field cmi-select-wrap">
                                <label for="home_city_id">Ciudad</label>
                                <select id="home_city_id" name="city_id" class="cmi-select cmi-native-select"
                                    data-placeholder-empty="Selecciona un departamento..."
                                    data-placeholder-loaded="Todas las ciudades">
                                    <option value="">Selecciona un departamento...</option>
                                </select>
                            </div>

                            <div class="cmi-field cmi-select-wrap">
                                <label for="home_stratum_id">Estrato</label>
                                <select id="home_stratum_id" name="stratum_id" class="cmi-select cmi-native-select">
                                    <option value="">Cualquiera</option>
                                    @foreach ($stratums ?? [] as $stratum)
                                        <option value="{{ $stratum->id }}">{{ $stratum->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cmi-field">
                                <label for="home_search_term">Código, Barrio o Palabra Clave</label>
                                <input type="text" id="home_search_term" name="search" class="cmi-input"
                                    placeholder="Ej: 00125, Salado, Casa campestre..." autocomplete="off">
                            </div>

                            <div class="cmi-field">
                                <button type="submit" class="cmi-search-submit">
                                    <i class="fa fa-search"></i> Buscar
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="cmi-kpi-strip">
                        <a href="{{ route('frontoffice.inmuebles.index') }}" class="cmi-kpi-card">
                            <span class="cmi-kpi-icon"><i class="fa fa-building-o"></i></span>
                            <span>
                                <strong class="cmi-kpi-num">{{ ($properties ?? collect())->count() }}</strong>
                                <span class="cmi-kpi-label">Inmuebles Activos Disponibles</span>
                            </span>
                        </a>
                        <a href="#seccion-arriendos" class="cmi-kpi-card">
                            <span class="cmi-kpi-icon"><i class="fa fa-key"></i></span>
                            <span>
                                <strong class="cmi-kpi-num">{{ ($renta_properties ?? collect())->count() }}</strong>
                                <span class="cmi-kpi-label">Opciones en Arriendo</span>
                            </span>
                        </a>
                        <a href="#seccion-ventas" class="cmi-kpi-card">
                            <span class="cmi-kpi-icon cmi-kpi-icon-gold"><i class="fa fa-home"></i></span>
                            <span>
                                <strong class="cmi-kpi-num">{{ ($sale_properties ?? collect())->count() }}</strong>
                                <span class="cmi-kpi-label">Oportunidades en Venta</span>
                            </span>
                        </a>
                        <a href="#our-services" class="cmi-kpi-card">
                            <span class="cmi-kpi-icon"><i class="fa fa-certificate"></i></span>
                            <span>
                                <strong class="cmi-kpi-num">R.A.A. / A.N.A.</strong>
                                <span class="cmi-kpi-label">{{ ($cities ?? collect())->count() }} ciudades · Avalúos Certificados</span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- 3. CATÁLOGOS FULL-ANCHO: ARRIENDOS + CTA + VENTAS + GOOGLE CSE --}}
            @include('theme.frontoffice.layouts.includes.price-drop')

            {{-- 4. MAPA INTERACTIVO FULL-ANCHO --}}
            @include('theme.frontoffice.layouts.includes.properties-map')

            {{-- 5. CENTRO DE SIMULADORES Y CALCULADORAS INMOBILIARIAS (COLOMBIA 2026) --}}
            @php $__lawHome = config('colombia_real_estate'); @endphp
            <section id="tipos-de-credito" class="cmi-band cmi-band-white">
                <div class="cmi-fluid">
                    <div class="cmi-sec-header">
                        <div class="cmi-sec-title-group">
                            <div class="cmi-sec-badge"><i class="fa fa-calculator"></i></div>
                            <div>
                                <div class="cmi-sec-heading-row">
                                    <h2>Simuladores y Calculadoras Inmobiliarias (Colombia {{ $__lawHome['year'] }})</h2>
                                </div>
                                <p class="cmi-sec-sub">10 herramientas actualizadas con la normatividad colombiana vigente para comprar, vender, arrendar e invertir con cifras claras.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Indicadores Legales Vigentes 2026 --}}
                    <div class="cmi-home-law-strip">
                        <span style="font-size:12.5px;font-weight:800;color:#fef08a;display:inline-flex;align-items:center;gap:7px;">
                            <i class="fa fa-balance-scale"></i> Parámetros Legales Vigentes {{ $__lawHome['year'] }}:
                        </span>
                        <div class="cmi-home-law-chips">
                            <span class="cmi-home-law-chip">SMMLV: <strong>${{ number_format($__lawHome['smmlv'], 0, ',', '.') }}</strong></span>
                            <span class="cmi-home-law-chip">UVT DIAN: <strong>${{ number_format($__lawHome['uvt'], 0, ',', '.') }}</strong></span>
                            <span class="cmi-home-law-chip">IPC Arriendos (Ley 820): <strong>{{ number_format($__lawHome['ipc_arriendo'], 2, ',', '.') }}%</strong></span>
                            <span class="cmi-home-law-chip">Tope VIS (135 SMMLV): <strong>${{ number_format($__lawHome['smmlv'] * $__lawHome['vis_smmlv'], 0, ',', '.') }}</strong></span>
                            <span class="cmi-home-law-chip">Timbre (≥20.000 UVT): <strong>${{ number_format($__lawHome['uvt'] * $__lawHome['timbre_tramo1_uvt'], 0, ',', '.') }}</strong></span>
                        </div>
                    </div>

                    {{-- Calculadora Rápida en Vivo sin salir del Inicio --}}
                    <div class="cmi-quick-calc" id="cmi-home-quick-calc">
                        <div class="cmi-quick-calc-head">
                            <span class="cmi-quick-calc-title">
                                <i class="fa fa-bolt" style="color:#1b5e20;"></i> Calculadora Exprés en Vivo (2026)
                            </span>
                            <div class="cmi-quick-calc-tabs" role="tablist">
                                <button type="button" class="cmi-quick-tab active" data-qtab="hip"><i class="fa fa-home"></i> Cuota Hipotecaria</button>
                                <button type="button" class="cmi-quick-tab" data-qtab="arr"><i class="fa fa-percent"></i> Aumento Arriendo 5,10%</button>
                                <button type="button" class="cmi-quick-tab" data-qtab="gas"><i class="fa fa-file-text-o"></i> Escrituración y Timbre</button>
                            </div>
                        </div>

                        <div id="qpane_hip" class="cmi-quick-body">
                            <div class="cmi-quick-inputs">
                                <div class="cmi-quick-field">
                                    <label for="qh_valor">Valor Inmueble (COP)</label>
                                    <input type="number" id="qh_valor" value="280000000" step="10000000">
                                </div>
                                <div class="cmi-quick-field">
                                    <label for="qh_tasa">Tasa (% E.A.)</label>
                                    <input type="number" id="qh_tasa" value="11.5" step="0.1">
                                </div>
                                <div class="cmi-quick-field">
                                    <label for="qh_plazo">Plazo (Años)</label>
                                    <input type="number" id="qh_plazo" value="15" min="5" max="30">
                                </div>
                            </div>
                            <div class="cmi-quick-result">
                                <span id="qh_lbl">Cuota Mensual Aprox. (70% No VIS)</span>
                                <strong id="qh_out">$0</strong>
                                <small id="qh_sub">Ingreso mínimo sugerido: $0/mes</small>
                            </div>
                            <a href="{{ route('frontoffice.simulador-hipotecario') }}" class="cmi-sim-hub-btn" style="background:#1b5e20;color:#ffffff !important;height:44px;padding:0 18px;">
                                Simulador Completo <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>

                        <div id="qpane_arr" class="cmi-quick-body" style="display:none;">
                            <div class="cmi-quick-inputs">
                                <div class="cmi-quick-field">
                                    <label for="qa_canon">Canon Actual (COP)</label>
                                    <input type="number" id="qa_canon" value="1500000" step="50000">
                                </div>
                                <div class="cmi-quick-field">
                                    <label for="qa_tipo">Tipo Contrato</label>
                                    <select id="qa_tipo">
                                        <option value="5.10">Vivienda (Tope Ley 820: 5,10%)</option>
                                        <option value="7.10">Comercial (Ej: IPC + 2% = 7,10%)</option>
                                    </select>
                                </div>
                                <div class="cmi-quick-field">
                                    <label for="qa_admon">Admón. Actual (Opcional)</label>
                                    <input type="number" id="qa_admon" value="0" step="20000">
                                </div>
                            </div>
                            <div class="cmi-quick-result">
                                <span>Nuevo Canon Mensual 2026</span>
                                <strong id="qa_out">$0</strong>
                                <small id="qa_sub">Aumento mensual: +$0</small>
                            </div>
                            <a href="{{ route('frontoffice.simulador-incremento-arriendo') }}" class="cmi-sim-hub-btn" style="background:#1b5e20;color:#ffffff !important;height:44px;padding:0 18px;">
                                Generar Carta Legal <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>

                        <div id="qpane_gas" class="cmi-quick-body" style="display:none;">
                            <div class="cmi-quick-inputs">
                                <div class="cmi-quick-field">
                                    <label for="qg_valor">Valor Escritura (COP)</label>
                                    <input type="number" id="qg_valor" value="300000000" step="10000000">
                                </div>
                                <div class="cmi-quick-field">
                                    <label for="qg_vis">Tipo Vivienda</label>
                                    <select id="qg_vis">
                                        <option value="novis">No VIS / Comercial</option>
                                        <option value="vis">VIS (50% dto. Notaría)</option>
                                    </select>
                                </div>
                                <div class="cmi-quick-field">
                                    <label for="qg_depto">Imp. Registro</label>
                                    <select id="qg_depto">
                                        <option value="1.0">Tolima / Nal. (1,0%)</option>
                                        <option value="0.5">Mínimo Ley 223 (0,5%)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="cmi-quick-result">
                                <span>Comprador / Vendedor (SNR 2026)</span>
                                <strong id="qg_out">$0</strong>
                                <small id="qg_sub">Incluye Notaría, Registro ORIP y Retención 1%</small>
                            </div>
                            <a href="{{ route('frontoffice.simulador-gastos') }}" class="cmi-sim-hub-btn" style="background:#1b5e20;color:#ffffff !important;height:44px;padding:0 18px;">
                                Liquidación Detallada <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Filtros por propósito (Comprar, Vender, Arrendar e Invertir) --}}
                    <div class="cmi-sim-filter-bar" role="tablist" aria-label="Filtrar calculadoras por categoría">
                        <button type="button" class="cmi-sim-filter-btn active" data-sim-filter="all"><i class="fa fa-th-large"></i> Todas las Herramientas (10)</button>
                        <button type="button" class="cmi-sim-filter-btn" data-sim-filter="comprar"><i class="fa fa-home"></i> Comprar y Financiar (4)</button>
                        <button type="button" class="cmi-sim-filter-btn" data-sim-filter="vender"><i class="fa fa-gavel"></i> Vender y Escriturar (2)</button>
                        <button type="button" class="cmi-sim-filter-btn" data-sim-filter="arrendar"><i class="fa fa-key"></i> Arrendar e Invertir (4)</button>
                    </div>

                    <div class="cmi-sim-hub-grid">
                        {{-- COMPRAR Y FINANCIAR (4) --}}
                        <div class="cmi-sim-hub-card" data-sim-cat="comprar">
                            <span class="cmi-sim-law-tag">Ley 546/1999 · VIS / No VIS</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-home"></i></div>
                            <h4>Crédito Hipotecario 2026</h4>
                            <p>Simula cuota en Pesos o UVR, financiación VIS (80%) y No VIS (70%), subsidios de Caja, seguros, abono extra y tabla anual.</p>
                            <a href="{{ route('frontoffice.simulador-hipotecario') }}" class="cmi-sim-hub-btn">
                                Simular crédito <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="comprar">
                            <span class="cmi-sim-law-tag">Decreto 2555/2010</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-building"></i></div>
                            <h4>Leasing Habitacional</h4>
                            <p>Calcula canon mensual hasta 80%–90%, opción de compra (0%–30%) y compáralo en vivo contra crédito hipotecario.</p>
                            <a href="{{ route('frontoffice.simulador-leasing') }}" class="cmi-sim-hub-btn">
                                Simular leasing <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="comprar">
                            <span class="cmi-sim-law-tag">Prepago sin multa</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-exchange"></i></div>
                            <h4>Compra de Cartera Hipotecaria</h4>
                            <p>Calcula tu ahorro bajando cuota o recortando plazo en meses y conoce el punto de equilibrio frente a costos de traslado.</p>
                            <a href="{{ route('frontoffice.simulador-cartera') }}" class="cmi-sim-hub-btn">
                                Simular ahorro <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="comprar">
                            <span class="cmi-sim-law-tag">Decreto 145/2000 · 30%/40%</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-pie-chart"></i></div>
                            <h4>Capacidad de Compra Vivienda</h4>
                            <p>Descubre el precio exacto de inmueble que puedes comprar combinando tus ingresos familiares, deudas, ahorros y subsidios.</p>
                            <a href="{{ route('frontoffice.simulador-capacidad') }}" class="cmi-sim-hub-btn">
                                Calcular presupuesto <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        {{-- VENDER Y ESCRITURAR (2) --}}
                        <div class="cmi-sim-hub-card" data-sim-cat="vender">
                            <span class="cmi-sim-law-tag is-sale">SNR 2026 · Ley 2277 · Tolima</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-file-text-o"></i></div>
                            <h4>Gastos Notariales, Registro y Timbre</h4>
                            <p>Liquida comprador y vendedor: Notaría (50% dto. VIS), hipoteca, Registro ORIP, Beneficencia, Retención e Impuesto de Timbre.</p>
                            <a href="{{ route('frontoffice.simulador-gastos') }}" class="cmi-sim-hub-btn">
                                Liquidar escritura <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="vender">
                            <span class="cmi-sim-law-tag is-sale">Ley 2277 · Art. 311-1 E.T.</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-line-chart"></i></div>
                            <h4>Ganancia Ocasional y Venta Neta</h4>
                            <p>Calcula el impuesto del 15%, la exención de 5.000 UVT en vivienda (AFC), corretaje y el dinero libre real que recibes al vender.</p>
                            <a href="{{ route('frontoffice.simulador-ganancia') }}" class="cmi-sim-hub-btn">
                                Calcular venta neta <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        {{-- ARRENDAR E INVERTIR (4) --}}
                        <div class="cmi-sim-hub-card" data-sim-cat="arrendar">
                            <span class="cmi-sim-law-tag is-rent">Ley 820 Art. 20 · IPC 5,10%</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-percent"></i></div>
                            <h4>Incremento de Arriendo 2026</h4>
                            <p>Calcula el aumento legal máximo del 5,10% (vivienda) o reajuste comercial, fecha de aplicación y copia la carta de aviso oficial.</p>
                            <a href="{{ route('frontoffice.simulador-incremento-arriendo') }}" class="cmi-sim-hub-btn">
                                Calcular aumento <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="arrendar">
                            <span class="cmi-sim-law-tag is-rent">Ley 820 Arts. 18, 22 y 24</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-key"></i></div>
                            <h4>Canon Ideal, Prorrateo y Ley 820</h4>
                            <p>3 herramientas en 1: canon sugerido y tope legal del 1%, liquidación proporcional por días e indemnización por terminación anticipada.</p>
                            <a href="{{ route('frontoffice.simulador-canon-arriendo') }}" class="cmi-sim-hub-btn">
                                Abrir calculadora 3 en 1 <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="arrendar">
                            <span class="cmi-sim-law-tag is-rent">Aseguradoras Colombia 2026</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-check-square-o"></i></div>
                            <h4>Requisitos y Póliza de Arriendo</h4>
                            <p>Evalúa ingresos mínimos (2× canon + admón.), qué codeudor exige la aseguradora, valor del estudio y checklist de documentos.</p>
                            <a href="{{ route('frontoffice.simulador-requisitos-arriendo') }}" class="cmi-sim-hub-btn">
                                Evaluar requisitos <i class="fa fa-angle-right"></i>
                            </a>
                        </div>

                        <div class="cmi-sim-hub-card" data-sim-cat="arrendar">
                            <span class="cmi-sim-law-tag is-rent">ROI · Cap Rate · Plusvalía</span>
                            <div class="cmi-sim-hub-icon"><i class="fa fa-bar-chart"></i></div>
                            <h4>Rentabilidad y Comprar vs Arrendar</h4>
                            <p>Calcula Cap Rate neto, flujo de caja anual y compara financieramente a 5–20 años si conviene comprar vivienda o arrendar.</p>
                            <a href="{{ route('frontoffice.simulador-rentabilidad') }}" class="cmi-sim-hub-btn">
                                Analizar inversión <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="cmi-disclaimer" style="margin-top:20px;margin-bottom:0;">
                        <i class="fa fa-info-circle"></i>
                        <p>Valores referenciales basados en indicadores oficiales Colombia {{ $__lawHome['year'] }} (SMMLV, UVT DIAN, IPC DANE, SNR, Ley 546/1999, Ley 820/2003 y Ley 2277/2022). Sujetos a verificación final según políticas bancarias, notaría o contrato específico.</p>
                    </div>
                </div>
            </section>

            {{-- BANNER ADSENSE INTERMEDIO LIMPIO (entre Simuladores y Servicios) --}}
            <div class="cmi-adsense-band" style="background:#f8fafc;padding:18px 0;">
                <div class="cmi-fluid">
                    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '0 auto', 'maxWidth' => '1280px'])
                </div>
            </div>

            {{-- 6. NUESTROS SERVICIOS FULL-ANCHO --}}
            @include('theme.frontoffice.layouts.includes.our-services')

            {{-- 7. TESTIMONIOS FULL-ANCHO --}}
            @include('theme.frontoffice.layouts.includes.testimonials')

            {{-- 8. ANUNCIOS & GOOGLE ADSENSE --}}
            <div class="cmi-adsense-band">
                <div class="cmi-fluid">
                    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'in-feed', 'margin' => '0 auto', 'maxWidth' => '1280px'])
                </div>
            </div>
        </div>

        @include('theme.frontoffice.layouts.includes.page-footer')
        @include('theme.frontoffice.layouts.includes.intro')
        @include('theme.frontoffice.layouts.includes.foot')

        <script>
            (function() {
                function syncHeroTopOffset() {
                    var nav = document.querySelector('.navigation');
                    var banner = document.getElementById('banner');
                    if (!nav || !banner) return;
                    var pos = window.getComputedStyle(nav).position;
                    if (pos === 'fixed') {
                        banner.style.marginTop = nav.offsetHeight + 'px';
                    } else {
                        banner.style.marginTop = '0px';
                    }
                }

                function restoreNativeSelects() {
                    if (!window.jQuery || !jQuery.fn.selectpicker) return;
                    jQuery('.cmi-native-select').each(function() {
                        var $el = jQuery(this);
                        if ($el.data('selectpicker')) {
                            try {
                                $el.selectpicker('destroy');
                            } catch (err) {}
                        }
                    });
                }

                function initSearchTabs() {
                    var statusSelect = document.getElementById('home_status_id');
                    var tabs = document.querySelectorAll('[data-home-status]');
                    if (!statusSelect || !tabs.length) return;

                    tabs.forEach(function(tab) {
                        tab.addEventListener('click', function() {
                            var val = this.getAttribute('data-home-status') || '';
                            statusSelect.value = val;
                            tabs.forEach(function(t) { t.classList.remove('active'); });
                            this.classList.add('active');
                        });
                    });

                    statusSelect.addEventListener('change', function() {
                        var currentVal = this.value;
                        tabs.forEach(function(t) {
                            t.classList.toggle('active', (t.getAttribute('data-home-status') || '') === currentVal);
                        });
                    });
                }

                function initPropertySection(section) {
                    var grid = section.querySelector('[data-section-grid]');
                    if (!grid) return;

                    var cards = Array.prototype.slice.call(grid.querySelectorAll('.cmi-pcard'));
                    var pills = section.querySelectorAll('[data-filter-cat]');
                    var citySelect = section.querySelector('[data-filter-city]');
                    var sortSelect = section.querySelector('[data-filter-sort]');
                    var countBadge = section.querySelector('[data-section-count]');
                    var emptyBox = section.querySelector('[data-section-empty]');
                    var resetBtn = section.querySelector('[data-section-reset]');
                    var moreWrap = section.querySelector('[data-section-more-wrap]');
                    var toggleBtn = section.querySelector('[data-section-toggle]');
                    var initialLimit = parseInt(section.getAttribute('data-initial-limit') || '12', 10);

                    var state = {
                        cat: '',
                        city: '',
                        sort: 'newest',
                        expanded: false
                    };

                    function applyFilterAndSort() {
                        var isFiltered = state.cat !== '' || state.city !== '';

                        cards.sort(function(a, b) {
                            var pa = parseFloat(a.getAttribute('data-price') || '0');
                            var pb = parseFloat(b.getAttribute('data-price') || '0');
                            var aa = parseFloat(a.getAttribute('data-area') || '0');
                            var ab = parseFloat(b.getAttribute('data-area') || '0');
                            var da = parseInt(a.getAttribute('data-date') || '0', 10);
                            var db = parseInt(b.getAttribute('data-date') || '0', 10);

                            if (state.sort === 'price-asc') {
                                if (pa === 0 && pb > 0) return 1;
                                if (pb === 0 && pa > 0) return -1;
                                return pa - pb;
                            }
                            if (state.sort === 'price-desc') return pb - pa;
                            if (state.sort === 'area-desc') return ab - aa;
                            return db - da;
                        });

                        var visibleMatched = 0;
                        cards.forEach(function(card) {
                            grid.appendChild(card);

                            var cCat = card.getAttribute('data-category-name') || '';
                            var cCity = card.getAttribute('data-city-name') || '';
                            var matches = (state.cat === '' || cCat === state.cat) &&
                                          (state.city === '' || cCity === state.city);

                            if (!matches) {
                                card.classList.add('cmi-hidden-item');
                                card.classList.remove('cmi-collapsed-item');
                            } else {
                                card.classList.remove('cmi-hidden-item');
                                visibleMatched++;
                                if (!isFiltered && !state.expanded && visibleMatched > initialLimit) {
                                    card.classList.add('cmi-collapsed-item');
                                } else {
                                    card.classList.remove('cmi-collapsed-item');
                                }
                            }
                        });

                        if (countBadge) {
                            countBadge.textContent = visibleMatched + (visibleMatched === 1 ? ' disponible' : ' disponibles');
                        }
                        if (emptyBox) {
                            emptyBox.style.display = visibleMatched === 0 ? 'block' : 'none';
                        }
                        if (moreWrap && toggleBtn) {
                            if (isFiltered || visibleMatched <= initialLimit) {
                                toggleBtn.style.display = 'none';
                            } else {
                                toggleBtn.style.display = 'inline-flex';
                                var span = toggleBtn.querySelector('span');
                                var icon = toggleBtn.querySelector('i');
                                if (span) {
                                    span.textContent = state.expanded
                                        ? toggleBtn.getAttribute('data-label-less')
                                        : toggleBtn.getAttribute('data-label-more');
                                }
                                if (icon) {
                                    icon.className = state.expanded ? 'fa fa-minus-circle' : 'fa fa-plus-circle';
                                }
                            }
                        }
                    }

                    pills.forEach(function(pill) {
                        pill.addEventListener('click', function() {
                            state.cat = this.getAttribute('data-filter-cat') || '';
                            pills.forEach(function(p) { p.classList.remove('active'); });
                            this.classList.add('active');
                            applyFilterAndSort();
                        });
                    });

                    if (citySelect) {
                        citySelect.addEventListener('change', function() {
                            state.city = this.value || '';
                            applyFilterAndSort();
                        });
                    }

                    if (sortSelect) {
                        sortSelect.addEventListener('change', function() {
                            state.sort = this.value || 'newest';
                            applyFilterAndSort();
                        });
                    }

                    if (toggleBtn) {
                        toggleBtn.addEventListener('click', function() {
                            state.expanded = !state.expanded;
                            applyFilterAndSort();
                        });
                    }

                    if (resetBtn) {
                        resetBtn.addEventListener('click', function() {
                            state.cat = '';
                            state.city = '';
                            state.sort = 'newest';
                            pills.forEach(function(p, idx) { p.classList.toggle('active', idx === 0); });
                            if (citySelect) citySelect.value = '';
                            if (sortSelect) sortSelect.value = 'newest';
                            applyFilterAndSort();
                        });
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    syncHeroTopOffset();
                    setTimeout(restoreNativeSelects, 50);
                    initSearchTabs();
                    document.querySelectorAll('[data-cmi-section]').forEach(initPropertySection);

                    // --- Centro de Simuladores 2026 (Filtros + Calculadora Exprés) ---
                    var LAW = @json(config('colombia_real_estate'));
                    function fmtCop(v) { return '$' + Math.round(Number(v) || 0).toLocaleString('es-CO'); }

                    // Filtros de tarjetas
                    document.querySelectorAll('[data-sim-filter]').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            var cat = this.getAttribute('data-sim-filter');
                            document.querySelectorAll('[data-sim-filter]').forEach(function(b) { b.classList.remove('active'); });
                            this.classList.add('active');
                            document.querySelectorAll('[data-sim-cat]').forEach(function(card) {
                                var match = (cat === 'all' || card.getAttribute('data-sim-cat') === cat);
                                card.classList.toggle('is-hidden-sim', !match);
                            });
                        });
                    });

                    // Tabs calculadora exprés
                    document.querySelectorAll('[data-qtab]').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            var k = this.getAttribute('data-qtab');
                            document.querySelectorAll('[data-qtab]').forEach(function(b) { b.classList.remove('active'); });
                            this.classList.add('active');
                            ['hip', 'arr', 'gas'].forEach(function(p) {
                                var pane = document.getElementById('qpane_' + p);
                                if (pane) pane.style.display = (p === k) ? 'grid' : 'none';
                            });
                        });
                    });

                    function runQuickHip() {
                        var v = parseFloat((document.getElementById('qh_valor') || {}).value) || 0;
                        var ea = parseFloat((document.getElementById('qh_tasa') || {}).value) || 11.5;
                        var yrs = Math.max(5, Math.min(30, parseInt((document.getElementById('qh_plazo') || {}).value || '15', 10)));
                        var isVIS = v <= (LAW.smmlv * LAW.vis_smmlv);
                        var ltv = isVIS ? 0.80 : 0.70;
                        var cred = v * ltv;
                        var r = Math.pow(1 + ea / 100, 1 / 12) - 1;
                        var n = yrs * 12;
                        var f = Math.pow(1 + r, n);
                        var cuotaBase = r > 0 ? cred * (r * f) / (f - 1) : cred / n;
                        var seg = cred * 0.00045 + v * 0.80 * 0.0002;
                        var tot = cuotaBase + seg;
                        var ingMin = tot / (isVIS ? 0.40 : 0.30);
                        var lEl = document.getElementById('qh_lbl');
                        if (lEl) lEl.textContent = 'Cuota Mensual Aprox. (' + (isVIS ? '80% VIS' : '70% No VIS') + ' + seguros)';
                        var oEl = document.getElementById('qh_out');
                        if (oEl) oEl.textContent = fmtCop(tot) + '/mes';
                        var sEl = document.getElementById('qh_sub');
                        if (sEl) sEl.textContent = 'Crédito: ' + fmtCop(cred) + ' · Ingreso sugerido: ' + fmtCop(ingMin);
                    }

                    function runQuickArr() {
                        var c = parseFloat((document.getElementById('qa_canon') || {}).value) || 0;
                        var pct = parseFloat((document.getElementById('qa_tipo') || {}).value) || LAW.ipc_arriendo;
                        var adm = parseFloat((document.getElementById('qa_admon') || {}).value) || 0;
                        var aum = c * (pct / 100);
                        var nuevo = c + aum;
                        var oEl = document.getElementById('qa_out');
                        if (oEl) oEl.textContent = fmtCop(nuevo) + '/mes';
                        var sEl = document.getElementById('qa_sub');
                        if (sEl) sEl.textContent = 'Aumento +' + fmtCop(aum) + ' (' + pct.toFixed(2).replace('.', ',') + '%)' + (adm > 0 ? ' · Total c/admón: ' + fmtCop(nuevo + adm) : '');
                    }

                    function runQuickGas() {
                        var v = parseFloat((document.getElementById('qg_valor') || {}).value) || 0;
                        var isVis = (document.getElementById('qg_vis') || {}).value === 'vis';
                        var imp = parseFloat((document.getElementById('qg_depto') || {}).value) || 1.0;
                        var notTot = (v * LAW.notaria_derechos_con_iva * (isVis ? 0.5 : 1)) + LAW.notaria_copias_base;
                        var orip = v * (isVis ? 0.0045 : LAW.orip_registro_rate) + 35000;
                        var impReg = v * (imp / 100);
                        var ret = v * 0.01;
                        var u1 = LAW.timbre_tramo1_uvt * LAW.uvt;
                        var u2 = LAW.timbre_tramo2_uvt * LAW.uvt;
                        var tim = v > u2 ? (LAW.timbre_base_tramo2_uvt * LAW.uvt + (v - u2) * 0.03) : (v > u1 ? (v - u1) * 0.015 : 0);
                        var comp = (notTot / 2) + impReg + orip + (tim / 2);
                        var vend = (notTot / 2) + ret + (tim / 2);
                        var oEl = document.getElementById('qg_out');
                        if (oEl) oEl.textContent = 'Comp: ' + fmtCop(comp);
                        var sEl = document.getElementById('qg_sub');
                        if (sEl) sEl.textContent = 'Vendedor: ' + fmtCop(vend) + (tim > 0 ? ' · Incluye Timbre: ' + fmtCop(tim) : ' · Exento de Timbre (<20.000 UVT)');
                    }

                    ['qh_valor', 'qh_tasa', 'qh_plazo'].forEach(function(id) {
                        var el = document.getElementById(id); if (el) el.addEventListener('input', runQuickHip);
                    });
                    ['qa_canon', 'qa_tipo', 'qa_admon'].forEach(function(id) {
                        var el = document.getElementById(id); if (el) { el.addEventListener('input', runQuickArr); el.addEventListener('change', runQuickArr); }
                    });
                    ['qg_valor', 'qg_vis', 'qg_depto'].forEach(function(id) {
                        var el = document.getElementById(id); if (el) { el.addEventListener('input', runQuickGas); el.addEventListener('change', runQuickGas); }
                    });
                    runQuickHip(); runQuickArr(); runQuickGas();
                });

                window.addEventListener('resize', syncHeroTopOffset);

                if (window.jQuery) {
                    jQuery(window).on('load', function() {
                        syncHeroTopOffset();
                        restoreNativeSelects();
                    });
                }
            })();
        </script>
    </div>
    <div id="overlay"></div>
</body>

</html>
