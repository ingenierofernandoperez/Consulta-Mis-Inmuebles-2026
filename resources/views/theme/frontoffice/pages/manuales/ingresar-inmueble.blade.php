@php
    $agencyName = optional($cmi)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $manualUrl = route('frontoffice.manual.ingresar-inmueble');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=2.0">
    <title>Manual Interactivo 3D: Cómo Ingresar un Inmueble | {{ $agencyName }}</title>
    <meta name="description" content="Manual interactivo tipo flipbook 3D paso a paso para registrar, fotografiar y publicar inmuebles en arriendo o venta en Consulta Mis Inmuebles S.A.S.">
    <meta name="keywords" content="manual ingresar inmueble, guía agentes inmobiliarios, publicar propiedades Ibagué, flipbook 3D inmobiliaria, Consulta Mis Inmuebles">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', $manualUrl) }}">
    <meta property="og:locale" content="es_CO">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $agencyName }}">
    <meta property="og:title" content="Manual Interactivo 3D: Cómo Ingresar un Inmueble | {{ $agencyName }}">
    <meta property="og:description" content="Manual operativo paso a paso para registrar y publicar inmuebles en Consulta Mis Inmuebles S.A.S.">
    <meta property="og:url" content="{{ preg_replace('/^http:\/\//i', 'https://', $manualUrl) }}">
    <meta property="og:image" content="https://consultamisinmuebles.com/images/seo/og-catalogos-3d.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Manual Interactivo 3D Consulta Mis Inmuebles">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Manual Interactivo 3D: Cómo Ingresar un Inmueble | {{ $agencyName }}">
    <meta name="twitter:description" content="Manual operativo paso a paso para registrar y publicar inmuebles en Consulta Mis Inmuebles S.A.S.">
    <meta name="twitter:image" content="https://consultamisinmuebles.com/images/seo/og-catalogos-3d.jpg">
    <meta name="theme-color" content="#1b5e20">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        /* =====================================================================
           CMI 3D INTERACTIVE FLIPBOOK STUDIO (ESTILO HEYZINE)
           ===================================================================== */
        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at 50% 35%, #163024 0%, #0b1320 62%, #070b14 100%);
            color: #f8fafc;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .fb-studio {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            position: relative;
        }

        /* ---------------- TOP TOOLBAR ---------------- */
        .fb-topbar {
            height: 56px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 0 18px;
            background: rgba(10, 17, 29, 0.86);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            z-index: 40;
        }

        .fb-top-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .fb-brand-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            min-width: 0;
        }

        .fb-brand-logo {
            height: 30px;
            width: auto;
            max-width: 120px;
            object-fit: contain;
            background: #ffffff;
            padding: 3px 7px;
            border-radius: 7px;
            flex-shrink: 0;
        }

        .fb-brand-meta {
            min-width: 0;
        }

        .fb-brand-meta strong {
            display: block;
            font-size: 13.5px;
            font-weight: 800;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fb-brand-meta span {
            display: block;
            font-size: 11px;
            color: #94a3b8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fb-top-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: nowrap;
        }

        .fb-tbtn {
            height: 35px;
            padding: 0 12px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.07);
            color: #e2e8f0;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }

        .fb-tbtn:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.28);
        }

        .fb-tbtn-primary {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            border-color: #4ade80;
            color: #ffffff;
        }

        .fb-tbtn-primary:hover {
            filter: brightness(1.1);
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
        }

        .fb-tbtn-wa {
            background: rgba(37, 211, 102, 0.18);
            border-color: rgba(37, 211, 102, 0.45);
            color: #86efac;
        }

        .fb-tbtn-wa:hover {
            background: #25d366;
            color: #ffffff;
            border-color: #25d366;
        }

        @media (max-width: 960px) {
            .fb-tbtn .fb-btn-lbl { display: none; }
            .fb-tbtn { padding: 0 10px; }
        }

        @media (max-width: 600px) {
            .fb-topbar { padding: 0 10px; }
            .fb-brand-meta span { display: none; }
            .fb-brand-meta strong { font-size: 12.5px; max-width: 140px; }
        }

        /* ---------------- MAIN STAGE ---------------- */
        .fb-stage-wrap {
            flex: 1 1 auto;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto;
            padding: 18px 64px;
            min-height: 0;
        }

        @media (max-width: 767px) {
            .fb-stage-wrap {
                padding: 12px 14px;
            }
        }

        .fb-zoom-container {
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.22s ease;
            transform-origin: center center;
        }

        #fb-book {
            box-shadow: 0 26px 70px rgba(0, 0, 0, 0.62);
            border-radius: 4px;
        }

        /* Side Floating Navigation Arrows */
        .fb-nav-arrow {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 30;
            backdrop-filter: blur(8px);
            transition: all 0.18s ease;
        }

        .fb-nav-arrow:hover:not(:disabled) {
            background: #1b5e20;
            border-color: #6eb04f;
            transform: translateY(-50%) scale(1.08);
        }

        .fb-nav-arrow:disabled {
            opacity: 0.28;
            cursor: default;
        }

        .fb-nav-prev { left: 14px; }
        .fb-nav-next { right: 14px; }

        @media (max-width: 767px) {
            .fb-nav-arrow {
                width: 38px;
                height: 38px;
                font-size: 15px;
                background: rgba(15, 23, 42, 0.56);
            }
            .fb-nav-prev { left: 6px; }
            .fb-nav-next { right: 6px; }
        }

        /* ---------------- BOTTOM CONTROLS BAR ---------------- */
        .fb-bottombar {
            height: 54px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 0 18px;
            background: rgba(10, 17, 29, 0.9);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            z-index: 40;
        }

        .fb-ctrl-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fb-ibtn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .fb-ibtn:hover {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        .fb-ibtn.active {
            background: #1b5e20;
            border-color: #6eb04f;
            color: #ffffff;
        }

        .fb-scrubber-wrap {
            flex: 1 1 auto;
            max-width: 480px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .fb-page-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
        }

        .fb-page-input {
            width: 34px;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.35);
            color: #86efac;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 800;
            text-align: center;
            outline: none;
            padding: 0;
        }

        .fb-range {
            flex: 1 1 auto;
            accent-color: #6eb04f;
            cursor: pointer;
            height: 5px;
        }

        .fb-zoom-label {
            font-size: 12px;
            font-weight: 700;
            color: #cbd5e1;
            min-width: 42px;
            text-align: center;
        }

        @media (max-width: 767px) {
            .fb-bottombar { padding: 0 10px; gap: 8px; }
            .fb-range, .fb-hide-sm { display: none !important; }
        }

        /* ---------------- DRAWER (ÍNDICE) & THUMBS MODAL ---------------- */
        .fb-backdrop-mask {
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.65);
            backdrop-filter: blur(4px);
            z-index: 60;
            display: none;
        }

        .fb-backdrop-mask.open { display: block; }

        .fb-drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 320px;
            max-width: 88vw;
            background: #0f172a;
            border-right: 1px solid rgba(255, 255, 255, 0.12);
            z-index: 70;
            transform: translateX(-100%);
            transition: transform 0.24s ease;
            display: flex;
            flex-direction: column;
        }

        .fb-drawer.open { transform: translateX(0); }

        .fb-drawer-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fb-drawer-head strong {
            font-size: 15px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .fb-drawer-list {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 10px;
        }

        .fb-drawer-item {
            width: 100%;
            text-align: left;
            background: transparent;
            border: 1px solid transparent;
            color: #cbd5e1;
            padding: 10px 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
            margin-bottom: 4px;
            transition: all 0.15s ease;
        }

        .fb-drawer-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .fb-drawer-item.active {
            background: rgba(27, 94, 32, 0.45);
            border-color: #6eb04f;
            color: #ffffff;
        }

        .fb-drawer-item span.pnum {
            font-size: 11px;
            font-weight: 800;
            background: rgba(255, 255, 255, 0.1);
            padding: 2px 7px;
            border-radius: 999px;
            color: #86efac;
            flex-shrink: 0;
        }

        .fb-thumbs-modal {
            position: fixed;
            inset: 56px 24px 60px;
            background: rgba(15, 23, 42, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            z-index: 75;
            display: none;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.7);
        }

        .fb-thumbs-modal.open { display: flex; }

        .fb-thumbs-grid {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 18px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 14px;
        }

        .fb-thumb-card {
            background: #1e293b;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 14px 12px;
            color: #e2e8f0;
            cursor: pointer;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 115px;
            font-family: inherit;
            transition: all 0.16s ease;
        }

        .fb-thumb-card:hover {
            border-color: #6eb04f;
            transform: translateY(-2px);
            background: #243447;
        }

        .fb-thumb-card.active {
            border-color: #4ade80;
            background: #143624;
        }

        .fb-thumb-num {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            color: #86efac;
            background: rgba(110, 176, 79, 0.2);
            padding: 2px 8px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .fb-thumb-title {
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.35;
            color: #ffffff;
        }

        /* Toast notification */
        .fb-toast {
            position: fixed;
            bottom: 70px;
            left: 50%;
            transform: translateX(-50%) translateY(16px);
            background: #1b5e20;
            color: #ffffff;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.4);
            opacity: 0;
            pointer-events: none;
            transition: all 0.24s ease;
            z-index: 90;
        }

        .fb-toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* =====================================================================
           MAGAZINE PAGE DESIGN (EXACT 14 PAGES)
           ===================================================================== */
        .fb-page {
            background: #ffffff;
            color: #0f172a;
            overflow: hidden;
            position: relative;
            user-select: none;
        }

        /* Realistic inner spine shading on left/right spread pages */
        .fb-page.--left::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 24px;
            background: linear-gradient(to left, rgba(15, 23, 42, 0.14), rgba(15, 23, 42, 0));
            pointer-events: none;
            z-index: 5;
        }

        .fb-page.--right::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 24px;
            background: linear-gradient(to right, rgba(15, 23, 42, 0.14), rgba(15, 23, 42, 0));
            pointer-events: none;
            z-index: 5;
        }

        .fb-page-inner {
            width: 100%;
            height: 100%;
            padding: 20px 22px 16px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        /* Cover & Back Cover */
        .fb-cover-front,
        .fb-cover-back {
            background: linear-gradient(145deg, #0b192c 0%, #113a23 52%, #1b5e20 100%) !important;
            color: #ffffff !important;
        }

        .fb-cover-front::before,
        .fb-cover-back::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 85% 18%, rgba(234, 179, 8, 0.22), transparent 42%),
                radial-gradient(circle at 15% 88%, rgba(110, 176, 79, 0.26), transparent 46%);
            pointer-events: none;
        }

        .fb-cover-inner {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            padding: 26px 26px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .fb-cover-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .fb-cover-logo-box {
            background: #ffffff;
            padding: 7px 13px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }

        .fb-cover-logo-box.centered {
            margin: 0 auto 14px;
        }

        .fb-cover-logo-box img {
            height: 36px;
            width: auto;
            max-width: 165px;
            object-fit: contain;
            display: block;
        }

        .fb-cover-edition {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            color: #fde047;
            background: rgba(253, 224, 71, 0.14);
            border: 1px solid rgba(253, 224, 71, 0.35);
            padding: 5px 11px;
            border-radius: 999px;
        }

        .fb-cover-hero {
            margin: auto 0;
            padding: 12px 0;
        }

        .fb-cover-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #bbf7d0;
            background: rgba(110, 176, 79, 0.22);
            border: 1px solid rgba(134, 239, 172, 0.35);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .fb-cover-hero h1 {
            margin: 0 0 12px;
            font-size: 30px;
            font-weight: 900;
            line-height: 1.14;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .fb-cover-lead {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.88);
        }

        .fb-cover-highlights {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 14px 0;
        }

        .fb-cover-hl {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 11px;
            padding: 11px 10px;
            text-align: center;
        }

        .fb-cover-hl strong {
            display: block;
            font-size: 18px;
            font-weight: 900;
            color: #fde047;
            line-height: 1.1;
        }

        .fb-cover-hl span {
            display: block;
            font-size: 10.5px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 3px;
            font-weight: 600;
        }

        .fb-cover-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 11px;
            flex-wrap: wrap;
        }

        .fb-cover-url {
            color: #bbf7d0;
            font-weight: 700;
        }

        .fb-cover-cue {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #fde047;
            font-weight: 800;
        }

        /* Page Header & Footer */
        .fb-p-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 8px;
            margin-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            flex-shrink: 0;
        }

        .fb-p-kicker {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #1b5e20;
            text-transform: uppercase;
        }

        .fb-sec-tag {
            display: inline-block;
            background: #1b5e20;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.06em;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .fb-p-brand {
            font-size: 10.5px;
            font-weight: 700;
            color: #64748b;
        }

        .fb-p-title {
            margin: 0 0 4px;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.015em;
        }

        .fb-p-intro {
            margin: 0 0 11px;
            font-size: 11.5px;
            color: #475569;
            line-height: 1.45;
        }

        .fb-p-foot {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            font-weight: 700;
            color: #94a3b8;
            flex-shrink: 0;
        }

        .fb-p-num {
            background: #f1f5f9;
            color: #1b5e20;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 900;
        }

        /* Interactive TOC */
        .fb-toc-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 10px;
        }

        .fb-toc-row {
            width: 100%;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 7px;
            padding: 6px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            cursor: pointer;
            text-align: left;
            transition: all 0.15s ease;
        }

        .fb-toc-row:hover {
            background: #ecfdf5;
            border-color: #6eb04f;
            color: #1b5e20;
        }

        .fb-toc-row b {
            color: #1b5e20;
            font-size: 10.5px;
            white-space: nowrap;
        }

        /* Callouts */
        .fb-callout {
            border-radius: 9px;
            padding: 9px 11px;
            margin-top: 8px;
            font-size: 11px;
            line-height: 1.45;
        }

        .fb-callout p { margin: 4px 0 0; }

        .fb-callout-green {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #14532d;
        }

        .fb-callout-amber {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #78350f;
        }

        .fb-callout-title {
            font-weight: 800;
            font-size: 11.2px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fb-mini-checks {
            margin: 5px 0 0;
            padding-left: 16px;
        }

        .fb-mini-checks li {
            margin-bottom: 3px;
            font-size: 10.8px;
            line-height: 1.4;
        }

        /* Steps & Bullets */
        .fb-steps-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 10px;
        }

        .fb-step-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 8px 10px;
        }

        .fb-step-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #1b5e20;
            color: #ffffff;
            font-size: 12px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .fb-step-card strong {
            display: block;
            font-size: 11.8px;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .fb-step-card p {
            margin: 0;
            font-size: 11px;
            color: #475569;
            line-height: 1.4;
        }

        code {
            background: #e2e8f0;
            color: #0f172a;
            padding: 1px 4px;
            border-radius: 4px;
            font-size: 10.2px;
            font-weight: 700;
        }

        /* UI Mockup Box */
        .fb-ui-mock {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .fb-mock-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #ffffff;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .fb-mock-bar.small {
            padding: 6px 9px;
            font-size: 10.5px;
        }

        .fb-mock-pill {
            background: rgba(255, 255, 255, 0.22);
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10px;
            white-space: nowrap;
        }

        .fb-mock-pills-row {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-bottom: 8px;
        }

        .fb-mock-pills-row span {
            font-size: 9.8px;
            font-weight: 700;
            padding: 3px 7px;
            border-radius: 6px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155;
        }

        .fb-mock-pills-row span.active {
            background: #1b5e20;
            border-color: #1b5e20;
            color: #ffffff;
        }

        .fb-mock-note {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            font-size: 10.5px;
            color: #334155;
        }

        .fb-badge-req {
            background: #fee2e2;
            color: #b91c1c;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 10px;
        }

        .fb-badge-add, .mini-add {
            background: #dcfce7;
            color: #166534;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 5px;
            font-size: 9.5px;
        }

        .fb-mock-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .fb-mock-field label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 9.8px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 3px;
        }

        .fb-mock-field label em { color: #dc2626; font-style: normal; }

        .fb-mock-input {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 5px 8px;
            font-size: 10.5px;
            font-weight: 600;
            color: #0f172a;
        }

        .fb-mock-input.readonly { background: #f1f5f9; color: #475569; }
        .fb-mock-input.green-soft { background: #ecfdf5; border-color: #86efac; color: #166534; }
        .fb-mock-input.amber-soft { background: #fefce8; border-color: #fde047; color: #854d0e; }

        .fb-mock-specs-preview {
            margin-top: 8px;
            padding-top: 7px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 800;
            color: #1e293b;
        }

        .fb-flow-chain {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            flex-wrap: wrap;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 7px 9px;
            margin-bottom: 9px;
            font-size: 10px;
            font-weight: 800;
            color: #1b5e20;
        }

        .fb-flow-chain i { font-size: 9px; color: #6eb04f; }

        .fb-bullet-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 6px;
        }

        .fb-bullet-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 11.2px;
            color: #334155;
            line-height: 1.44;
        }

        .fb-bullet-item i {
            color: #1b5e20;
            margin-top: 2px;
            font-size: 12.5px;
            flex-shrink: 0;
        }

        /* Section 4 toggles */
        .fb-toggles-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
            margin-bottom: 8px;
        }

        .fb-toggle-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 7px 9px;
        }

        .fb-toggle-chip.on {
            background: #f0fdf4;
            border-color: #86efac;
        }

        .fb-toggle-chip i { color: #1b5e20; margin-right: 4px; }
        .fb-toggle-chip strong { font-size: 11px; color: #0f172a; }
        .fb-toggle-chip span { display: block; font-size: 10px; color: #64748b; margin-top: 2px; }

        /* Section 5 boxes */
        .fb-cards-4 {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 6px;
        }

        .fb-info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #1b5e20;
            border-radius: 8px;
            padding: 8px 10px;
        }

        .fb-info-box.fb-info-danger {
            background: #fef2f2;
            border-color: #fecaca;
            border-left-color: #dc2626;
        }

        .fb-info-head {
            font-size: 11.5px;
            color: #0f172a;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fb-info-box.fb-info-danger .fb-info-head { color: #991b1b; }

        .fb-info-box p {
            margin: 0;
            font-size: 10.8px;
            color: #475569;
            line-height: 1.42;
        }

        /* Section 6A attributes */
        .fb-tri-cols {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 7px;
            margin-bottom: 9px;
        }

        .fb-tri-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px;
        }

        .fb-tri-icon {
            display: inline-flex;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: #ecfdf5;
            color: #1b5e20;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .fb-tri-card strong { display: block; font-size: 11.2px; color: #0f172a; margin-bottom: 3px; }
        .fb-tri-card p { margin: 0; font-size: 10px; color: #475569; line-height: 1.38; }

        .fb-attr-demo {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .fb-attr-demo span {
            font-size: 10.2px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .fb-attr-demo span.checked {
            background: #ecfdf5;
            border-color: #6eb04f;
            color: #14532d;
        }

        .fb-attr-demo em { font-style: normal; font-size: 9.5px; color: #64748b; margin-left: 3px; }

        /* Section 6B entities */
        .fb-entity-demo {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .fb-entity-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 6px 9px;
        }

        .fb-entity-row strong { display: block; font-size: 11px; color: #0f172a; }
        .fb-entity-row small { display: block; font-size: 9.8px; color: #64748b; }

        .fb-dist-pill {
            background: #e0f2fe;
            color: #0369a1;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            white-space: nowrap;
        }

        /* Section 7 media */
        .fb-media-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 8px;
        }

        .fb-media-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 10px;
        }

        .fb-media-box.primary {
            background: #f0fdf4;
            border-color: #86efac;
        }

        .fb-media-box i {
            font-size: 17px;
            color: #1b5e20;
            display: block;
            margin-bottom: 5px;
        }

        .fb-media-box strong {
            display: block;
            font-size: 11.5px;
            color: #0f172a;
            margin-bottom: 3px;
        }

        .fb-media-box span {
            display: block;
            font-size: 10.3px;
            color: #475569;
            line-height: 1.4;
        }

        /* Section 8 people */
        .fb-person-demo {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .fb-person-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 7px 9px;
        }

        .fb-avatar-dot {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #1b5e20;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .fb-avatar-dot.owner { background: #b45309; }
        .fb-avatar-dot.ref { background: #0369a1; }

        .fb-person-chip strong { display: block; font-size: 11px; color: #0f172a; }
        .fb-person-chip small { display: block; font-size: 9.8px; color: #64748b; }

        .fb-role-tag {
            margin-left: auto;
            font-size: 9.5px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            white-space: nowrap;
        }

        .fb-role-tag.req { background: #fee2e2; color: #b91c1c; }

        /* Page 13 Checklist & Error Table */
        .fb-checklist-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 9px;
            padding: 9px 11px;
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .fb-chk-item {
            font-size: 10.9px;
            color: #14532d;
            line-height: 1.38;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .fb-chk-item i { color: #1b5e20; margin-top: 2px; flex-shrink: 0; }

        .fb-sub-h3 {
            margin: 4px 0 6px;
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fb-err-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }

        .fb-err-table th,
        .fb-err-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 7px;
            text-align: left;
            vertical-align: top;
            line-height: 1.35;
        }

        .fb-err-table th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 800;
        }

        .fb-err-table tr:nth-child(even) td {
            background: #f8fafc;
        }

        /* Back Cover */
        .fb-back-inner {
            text-align: center;
            align-items: center;
            justify-content: center;
            gap: 14px;
        }

        .fb-back-inner h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.2;
        }

        .fb-back-desc {
            margin: 0;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.6;
            max-width: 390px;
        }

        .fb-back-actions {
            width: 100%;
            max-width: 320px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin: 6px 0;
        }

        .fb-back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 800;
            text-decoration: none;
            transition: transform 0.16s ease;
        }

        .fb-back-btn:hover { transform: translateY(-2px); }
        .fb-back-btn.primary { background: #ffffff; color: #0f172a; }
        .fb-back-btn.outline { background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.3); color: #ffffff; }
        .fb-back-btn.wa { background: #25d366; color: #ffffff; }

        .fb-back-bottom {
            margin-top: auto;
            width: 100%;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .fb-back-replay {
            border: 1px solid rgba(253, 224, 71, 0.45);
            background: rgba(253, 224, 71, 0.15);
            color: #fde047;
            padding: 6px 14px;
            border-radius: 999px;
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .fb-back-meta {
            display: flex;
            flex-direction: column;
            gap: 2px;
            font-size: 10.5px;
            color: rgba(255, 255, 255, 0.72);
        }

        /* Fallback mode (only if StPageFlip CDN is unavailable) */
        .fb-fallback-mode {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .fb-fallback-mode .fb-page {
            display: none;
            width: 520px;
            max-width: 92vw;
            height: 700px;
            max-height: calc(100vh - 150px);
            border-radius: 8px;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.55);
        }

        .fb-fallback-mode .fb-page.fb-active-fallback {
            display: block;
        }

        /* Print / Export to PDF Mirror (clean 14-page A4 magazine PDF!) */
        #fb-print-mirror {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            html, body {
                background: #ffffff !important;
                height: auto !important;
                overflow: visible !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .fb-studio,
            .fb-backdrop-mask,
            .fb-drawer,
            .fb-thumbs-modal,
            .fb-toast {
                display: none !important;
            }

            #fb-print-mirror {
                display: block !important;
            }

            #fb-print-mirror .fb-page {
                display: block !important;
                position: relative !important;
                width: 210mm !important;
                height: 297mm !important;
                page-break-after: always;
                break-after: page;
                overflow: hidden !important;
                box-shadow: none !important;
            }

            #fb-print-mirror .fb-page:last-child {
                page-break-after: auto;
                break-after: auto;
            }

            #fb-print-mirror .fb-page-inner {
                padding: 16mm 16mm 14mm !important;
                overflow: visible !important;
            }

            #fb-print-mirror .fb-cover-inner {
                padding: 20mm 18mm 18mm !important;
            }
        }
    </style>
</head>
<body>
    <div class="fb-studio" id="fbStudio">
        {{-- BARRA SUPERIOR --}}
        <header class="fb-topbar">
            <div class="fb-top-left">
                <a href="{{ url('/') }}" class="fb-brand-link" title="Ir al inicio de {{ $agencyName }}">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}" class="fb-brand-logo"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                    <div class="fb-brand-meta">
                        <strong>Manual Interactivo: Ingresar Inmueble</strong>
                        <span>{{ $agencyName }} · Guía Operativa Oficial</span>
                    </div>
                </a>
            </div>

            <div class="fb-top-actions">
                <button type="button" class="fb-tbtn" id="btnOpenToc" title="Abrir índice de capítulos">
                    <i class="fa fa-list-ul"></i> <span class="fb-btn-lbl">Índice</span>
                </button>
                <button type="button" class="fb-tbtn" id="btnOpenThumbs" title="Ver todas las páginas">
                    <i class="fa fa-th"></i> <span class="fb-btn-lbl">Páginas</span>
                </button>
                <button type="button" class="fb-tbtn fb-tbtn-wa" id="btnShareWa" title="Compartir este manual por WhatsApp">
                    <i class="fa fa-whatsapp"></i> <span class="fb-btn-lbl">Compartir</span>
                </button>
                <button type="button" class="fb-tbtn" id="btnCopyLink" title="Copiar enlace de esta página">
                    <i class="fa fa-link"></i> <span class="fb-btn-lbl">Copiar enlace</span>
                </button>
                <button type="button" class="fb-tbtn" id="btnDownloadPdf" title="Guardar o imprimir como PDF de 14 páginas">
                    <i class="fa fa-file-pdf-o"></i> <span class="fb-btn-lbl">Descargar PDF</span>
                </button>
                <a href="{{ url('/property/create') }}" class="fb-tbtn fb-tbtn-primary" title="Abrir formulario de registro de inmuebles">
                    <i class="fa fa-plus-circle"></i> <span class="fb-btn-lbl">Ingresar Inmueble</span>
                </a>
            </div>
        </header>

        {{-- ESCENARIO 3D DEL FLIPBOOK --}}
        <main class="fb-stage-wrap" id="fbStageWrap">
            <button type="button" class="fb-nav-arrow fb-nav-prev" id="btnSidePrev" aria-label="Página anterior" title="Página anterior (←)">
                <i class="fa fa-chevron-left"></i>
            </button>

            <div class="fb-zoom-container" id="fbZoomContainer">
                <div id="fb-book">
                    @include('theme.frontoffice.pages.manuales.partials.pages-1-7')
                    @include('theme.frontoffice.pages.manuales.partials.pages-8-14')
                </div>
            </div>

            <button type="button" class="fb-nav-arrow fb-nav-next" id="btnSideNext" aria-label="Página siguiente" title="Página siguiente (→)">
                <i class="fa fa-chevron-right"></i>
            </button>
        </main>

        {{-- BARRA INFERIOR DE CONTROLES --}}
        <footer class="fb-bottombar">
            <div class="fb-ctrl-group">
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnFirst" title="Ir a la portada (Inicio)">
                    <i class="fa fa-step-backward"></i>
                </button>
                <button type="button" class="fb-ibtn" id="btnPrev" title="Página anterior (←)">
                    <i class="fa fa-chevron-left"></i>
                </button>
            </div>

            <div class="fb-scrubber-wrap">
                <span class="fb-page-pill">
                    Pág.
                    <input type="text" id="fbPageInput" class="fb-page-input" value="1" inputmode="numeric" aria-label="Número de página">
                    / <span id="fbTotalPages">14</span>
                </span>
                <input type="range" id="fbRange" class="fb-range" min="1" max="14" value="1" aria-label="Deslizador de páginas">
            </div>

            <div class="fb-ctrl-group">
                <button type="button" class="fb-ibtn" id="btnNext" title="Página siguiente (→)">
                    <i class="fa fa-chevron-right"></i>
                </button>
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnLast" title="Ir a la contraportada (Fin)">
                    <i class="fa fa-step-forward"></i>
                </button>
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnZoomOut" title="Alejar (-)">
                    <i class="fa fa-search-minus"></i>
                </button>
                <span class="fb-zoom-label fb-hide-sm" id="fbZoomLabel">100%</span>
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnZoomIn" title="Acercar (+)">
                    <i class="fa fa-search-plus"></i>
                </button>
                <button type="button" class="fb-ibtn active" id="btnSound" title="Activar/silenciar sonido al pasar página">
                    <i class="fa fa-volume-up"></i>
                </button>
                <button type="button" class="fb-ibtn" id="btnFullscreen" title="Pantalla completa">
                    <i class="fa fa-expand"></i>
                </button>
            </div>
        </footer>
    </div>

    {{-- MÁSCARA + PANEL DE ÍNDICE --}}
    <div class="fb-backdrop-mask" id="fbMask"></div>
    <aside class="fb-drawer" id="fbDrawer" aria-label="Índice del manual">
        <div class="fb-drawer-head">
            <strong><i class="fa fa-book"></i> Índice del Manual</strong>
            <button type="button" class="fb-ibtn" id="btnCloseDrawer" aria-label="Cerrar índice"><i class="fa fa-times"></i></button>
        </div>
        <div class="fb-drawer-list" id="fbDrawerList"></div>
    </aside>

    {{-- MODAL DE MINIATURAS --}}
    <section class="fb-thumbs-modal" id="fbThumbsModal" aria-label="Vista rápida de páginas">
        <div class="fb-drawer-head">
            <strong><i class="fa fa-th"></i> Todas las Páginas (14)</strong>
            <button type="button" class="fb-ibtn" id="btnCloseThumbs" aria-label="Cerrar miniaturas"><i class="fa fa-times"></i></button>
        </div>
        <div class="fb-thumbs-grid" id="fbThumbsGrid"></div>
    </section>

    <div class="fb-toast" id="fbToast" role="status" aria-live="polite"></div>

    {{-- ESPEJO IMPRIMIBLE PARA EXPORTACIÓN PDF LIMPIA DE 14 PÁGINAS --}}
    <div id="fb-print-mirror" aria-hidden="true"></div>

    <script src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.min.js"></script>
    <script>
        (function() {
            var bookEl = document.getElementById('fb-book');
            var printMirror = document.getElementById('fb-print-mirror');
            var rawPages = Array.prototype.slice.call(bookEl.querySelectorAll('.fb-page'));
            var totalPages = rawPages.length;
            var currentPage = 1;
            var zoomLevel = 1;
            var soundEnabled = true;
            var audioCtx = null;
            var pageFlip = null;
            var fallbackMode = false;

            var pageTitles = rawPages.map(function(el, idx) {
                return el.getAttribute('data-page-title') || ('Página ' + (idx + 1));
            });

            // 1. Clonar páginas limpias ANTES de inicializar StPageFlip para exportación PDF perfecta
            rawPages.forEach(function(page) {
                printMirror.appendChild(page.cloneNode(true));
            });

            // 2. Sonido realista de hoja sintetizado por Web Audio API (sin archivos externos)
            function playFlipSound() {
                if (!soundEnabled) return;
                try {
                    var AudioContextClass = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContextClass) return;
                    if (!audioCtx) audioCtx = new AudioContextClass();
                    if (audioCtx.state === 'suspended') audioCtx.resume();

                    var duration = 0.16;
                    var bufferSize = Math.floor(audioCtx.sampleRate * duration);
                    var buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
                    var data = buffer.getChannelData(0);
                    for (var i = 0; i < bufferSize; i++) {
                        var t = i / bufferSize;
                        var env = Math.sin(t * Math.PI) * (1 - t * 0.45);
                        data[i] = (Math.random() * 2 - 1) * env * 0.18;
                    }
                    var noise = audioCtx.createBufferSource();
                    noise.buffer = buffer;

                    var filter = audioCtx.createBiquadFilter();
                    filter.type = 'bandpass';
                    filter.frequency.setValueAtTime(1400, audioCtx.currentTime);
                    filter.frequency.exponentialRampToValueAtTime(650, audioCtx.currentTime + duration);
                    filter.Q.value = 1.2;

                    var gain = audioCtx.createGain();
                    gain.gain.setValueAtTime(0.35, audioCtx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + duration);

                    noise.connect(filter);
                    filter.connect(gain);
                    gain.connect(audioCtx.destination);
                    noise.start();
                } catch (e) {}
            }

            // 3. Toast helper
            var toastTimer = null;
            function showToast(msg) {
                var toast = document.getElementById('fbToast');
                if (!toast) return;
                toast.textContent = msg;
                toast.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function() {
                    toast.classList.remove('show');
                }, 2400);
            }

            // 4. Construir Índice lateral y Modal de Miniaturas
            var drawerList = document.getElementById('fbDrawerList');
            var thumbsGrid = document.getElementById('fbThumbsGrid');
            pageTitles.forEach(function(title, i) {
                var pNum = i + 1;

                var dBtn = document.createElement('button');
                dBtn.type = 'button';
                dBtn.className = 'fb-drawer-item';
                dBtn.setAttribute('data-nav-page', pNum);
                dBtn.innerHTML = '<span>' + title + '</span><span class="pnum">' + pNum + '</span>';
                dBtn.addEventListener('click', function() {
                    goToPage(pNum);
                    closeOverlays();
                });
                drawerList.appendChild(dBtn);

                var tBtn = document.createElement('button');
                tBtn.type = 'button';
                tBtn.className = 'fb-thumb-card';
                tBtn.setAttribute('data-nav-page', pNum);
                tBtn.innerHTML = '<span class="fb-thumb-num">Página ' + pNum + '</span><span class="fb-thumb-title">' + title + '</span>';
                tBtn.addEventListener('click', function() {
                    goToPage(pNum);
                    closeOverlays();
                });
                thumbsGrid.appendChild(tBtn);
            });

            // 5. Sincronización de UI + Hash #page/N (estilo Heyzine)
            function updateUI(pageNum) {
                currentPage = Math.max(1, Math.min(totalPages, pageNum));
                document.getElementById('fbPageInput').value = currentPage;
                document.getElementById('fbRange').value = currentPage;
                document.getElementById('fbTotalPages').textContent = totalPages;

                document.getElementById('btnSidePrev').disabled = currentPage <= 1;
                document.getElementById('btnSideNext').disabled = currentPage >= totalPages;

                document.querySelectorAll('[data-nav-page]').forEach(function(el) {
                    el.classList.toggle('active', parseInt(el.getAttribute('data-nav-page'), 10) === currentPage);
                });

                var desiredHash = '#page/' + currentPage;
                if (window.location.hash !== desiredHash) {
                    try {
                        window.history.replaceState(null, '', desiredHash);
                    } catch (e) {}
                }
            }

            function parseHashPage() {
                var m = (window.location.hash || '').match(/^#page\/(\d+)$/i);
                if (!m) return 1;
                var n = parseInt(m[1], 10);
                return (n >= 1 && n <= totalPages) ? n : 1;
            }

            function goToPage(pageNum) {
                var target = Math.max(1, Math.min(totalPages, parseInt(pageNum, 10) || 1));
                if (fallbackMode) {
                    rawPages.forEach(function(p, idx) {
                        p.classList.toggle('fb-active-fallback', idx === target - 1);
                    });
                    playFlipSound();
                    updateUI(target);
                    return;
                }
                if (pageFlip) {
                    var idx = target - 1;
                    try {
                        pageFlip.flip(idx);
                    } catch (e) {
                        pageFlip.turnToPage(idx);
                    }
                    updateUI(target);
                }
            }

            // 6. Calcular tamaño óptimo sin recortes para cualquier pantalla
            function computePageDimensions() {
                var stage = document.getElementById('fbStageWrap');
                var vw = window.innerWidth;
                var isMobile = vw < 880;
                var availW = Math.max(300, (stage ? stage.clientWidth : vw) - (isMobile ? 28 : 132));
                var availH = Math.max(420, (stage ? stage.clientHeight : window.innerHeight - 120) - 24);

                var ratio = 540 / 730;
                var pageH = Math.min(730, availH);
                var pageW = Math.floor(pageH * ratio);

                if (isMobile) {
                    if (pageW > availW) {
                        pageW = availW;
                        pageH = Math.floor(pageW / ratio);
                    }
                } else {
                    if (pageW * 2 > availW) {
                        pageW = Math.floor(availW / 2);
                        pageH = Math.floor(pageW / ratio);
                    }
                }

                return {
                    width: Math.max(290, pageW),
                    height: Math.max(400, pageH),
                    isMobile: isMobile
                };
            }

            // 7. Inicializar motor StPageFlip 3D (con fallback seguro)
            function initFlipbook() {
                var startPage = parseHashPage();

                if (window.St && typeof window.St.PageFlip === 'function') {
                    var dims = computePageDimensions();
                    pageFlip = new window.St.PageFlip(bookEl, {
                        width: dims.width,
                        height: dims.height,
                        size: 'fixed',
                        minWidth: 290,
                        maxWidth: 560,
                        minHeight: 400,
                        maxHeight: 750,
                        maxShadowOpacity: 0.48,
                        showCover: true,
                        mobileScrollSupport: false,
                        usePortrait: dims.isMobile,
                        flippingTime: 700,
                        drawShadow: true,
                        autoSize: true,
                        startPage: startPage - 1
                    });

                    pageFlip.loadFromHTML(rawPages);

                    pageFlip.on('flip', function(e) {
                        playFlipSound();
                        updateUI((e.data || 0) + 1);
                    });

                    updateUI(startPage);
                } else {
                    fallbackMode = true;
                    bookEl.classList.add('fb-fallback-mode');
                    goToPage(startPage);
                }
            }

            // 8. Enlaces interactivos dentro de las páginas (Índice en Pág. 2 y Contraportada)
            bookEl.addEventListener('pointerdown', function(e) {
                if (e.target.closest('[data-goto-page], [data-no-flip], a')) {
                    e.stopPropagation();
                }
            }, true);

            bookEl.addEventListener('click', function(e) {
                var btn = e.target.closest('[data-goto-page]');
                if (btn) {
                    e.preventDefault();
                    e.stopPropagation();
                    goToPage(parseInt(btn.getAttribute('data-goto-page'), 10));
                }
            });

            // 9. Controles de navegación, zoom, sonido, pantalla completa, compartir y PDF
            function flipPrev() {
                if (fallbackMode) { goToPage(currentPage - 1); return; }
                if (pageFlip) pageFlip.flipPrev();
            }

            function flipNext() {
                if (fallbackMode) { goToPage(currentPage + 1); return; }
                if (pageFlip) pageFlip.flipNext();
            }

            document.getElementById('btnPrev').addEventListener('click', flipPrev);
            document.getElementById('btnSidePrev').addEventListener('click', flipPrev);
            document.getElementById('btnNext').addEventListener('click', flipNext);
            document.getElementById('btnSideNext').addEventListener('click', flipNext);
            document.getElementById('btnFirst').addEventListener('click', function() { goToPage(1); });
            document.getElementById('btnLast').addEventListener('click', function() { goToPage(totalPages); });

            document.getElementById('fbRange').addEventListener('change', function() {
                goToPage(this.value);
            });

            document.getElementById('fbPageInput').addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    goToPage(this.value);
                    this.blur();
                }
            });

            function applyZoom(newZoom) {
                zoomLevel = Math.max(0.85, Math.min(1.6, Math.round(newZoom * 100) / 100));
                document.getElementById('fbZoomContainer').style.transform = 'scale(' + zoomLevel + ')';
                document.getElementById('fbZoomLabel').textContent = Math.round(zoomLevel * 100) + '%';
            }

            document.getElementById('btnZoomIn').addEventListener('click', function() { applyZoom(zoomLevel + 0.15); });
            document.getElementById('btnZoomOut').addEventListener('click', function() { applyZoom(zoomLevel - 0.15); });

            document.getElementById('btnSound').addEventListener('click', function() {
                soundEnabled = !soundEnabled;
                this.classList.toggle('active', soundEnabled);
                this.querySelector('i').className = soundEnabled ? 'fa fa-volume-up' : 'fa fa-volume-off';
                showToast(soundEnabled ? 'Sonido de página activado' : 'Sonido silenciado');
            });

            document.getElementById('btnFullscreen').addEventListener('click', function() {
                var docEl = document.documentElement;
                if (!document.fullscreenElement) {
                    if (docEl.requestFullscreen) docEl.requestFullscreen();
                } else {
                    if (document.exitFullscreen) document.exitFullscreen();
                }
            });

            document.getElementById('btnDownloadPdf').addEventListener('click', function() {
                showToast('Preparando PDF de 14 páginas...');
                setTimeout(function() { window.print(); }, 220);
            });

            document.getElementById('btnCopyLink').addEventListener('click', function() {
                var shareUrl = window.location.origin + window.location.pathname + '#page/' + currentPage;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(shareUrl).then(function() {
                        showToast('Enlace de la página ' + currentPage + ' copiado');
                    });
                } else {
                    window.prompt('Copia este enlace:', shareUrl);
                }
            });

            document.getElementById('btnShareWa').addEventListener('click', function() {
                var shareUrl = @json($manualUrl) + '#page/' + currentPage;
                var text = 'Hola, te comparto el Manual Interactivo para Ingresar Inmuebles en Consulta Mis Inmuebles S.A.S.: ' + shareUrl;
                window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank', 'noopener,noreferrer');
            });

            // Overlays (Índice / Miniaturas)
            var mask = document.getElementById('fbMask');
            var drawer = document.getElementById('fbDrawer');
            var thumbsModal = document.getElementById('fbThumbsModal');

            function closeOverlays() {
                mask.classList.remove('open');
                drawer.classList.remove('open');
                thumbsModal.classList.remove('open');
            }

            document.getElementById('btnOpenToc').addEventListener('click', function() {
                closeOverlays();
                mask.classList.add('open');
                drawer.classList.add('open');
            });

            document.getElementById('btnOpenThumbs').addEventListener('click', function() {
                closeOverlays();
                mask.classList.add('open');
                thumbsModal.classList.add('open');
            });

            document.getElementById('btnCloseDrawer').addEventListener('click', closeOverlays);
            document.getElementById('btnCloseThumbs').addEventListener('click', closeOverlays);
            mask.addEventListener('click', closeOverlays);

            // Atajos de teclado
            document.addEventListener('keydown', function(e) {
                if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA')) return;
                if (e.key === 'ArrowRight' || e.key === 'PageDown') { e.preventDefault(); flipNext(); }
                else if (e.key === 'ArrowLeft' || e.key === 'PageUp') { e.preventDefault(); flipPrev(); }
                else if (e.key === 'Home') { e.preventDefault(); goToPage(1); }
                else if (e.key === 'End') { e.preventDefault(); goToPage(totalPages); }
                else if (e.key === '+' || e.key === '=') { applyZoom(zoomLevel + 0.15); }
                else if (e.key === '-') { applyZoom(zoomLevel - 0.15); }
                else if (e.key === 'Escape') { closeOverlays(); }
            });

            window.addEventListener('hashchange', function() {
                var target = parseHashPage();
                if (target !== currentPage) goToPage(target);
            });

            initFlipbook();
        })();
    </script>
</body>
</html>
