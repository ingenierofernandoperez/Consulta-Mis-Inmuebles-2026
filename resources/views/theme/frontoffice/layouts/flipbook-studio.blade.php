@php
    $agencyName = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi ?? null)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $fbTitle = trim($__env->yieldContent('fb_title')) ?: ('Catálogo Interactivo 3D | ' . $agencyName);
    $fbSubtitle = trim($__env->yieldContent('fb_subtitle')) ?: ($agencyName . ' · Revista Interactiva 3D');
    $fbMetaDesc = trim($__env->yieldContent('fb_meta_desc')) ?: ('Catálogo interactivo 3D de ' . $agencyName);
    $fbKeywords = trim($__env->yieldContent('fb_keywords')) ?: 'catálogo inmobiliario 3D, revista interactiva flipbook, inmuebles en arriendo Ibagué, inmuebles en venta Tolima, servicios inmobiliarios Colombia, Consulta Mis Inmuebles';
    $fbOgImageRaw = trim($__env->yieldContent('fb_og_image')) ?: 'https://consultamisinmuebles.com/images/seo/og-catalogos-3d.jpg';
    $fbOgImage = preg_replace('/^http:\/\//i', 'https://', $fbOgImageRaw);
    $fbShareUrl = trim($__env->yieldContent('fb_share_url')) ?: url()->current();
    $fbShareText = trim($__env->yieldContent('fb_share_text')) ?: ('Te comparto esta revista interactiva 3D de ' . $agencyName . ': ');
    $fbPrimaryActionUrl = trim($__env->yieldContent('fb_primary_url')) ?: url('/');
    $fbPrimaryActionLabel = trim($__env->yieldContent('fb_primary_label')) ?: 'Ver en Web';
    $fbPrimaryActionIcon = trim($__env->yieldContent('fb_primary_icon')) ?: 'fa-external-link';
    $fbThemeAccent = trim($__env->yieldContent('fb_accent')) ?: 'emerald';
@endphp
@php
    $fbCanonicalClean = preg_replace('/\?.*$/', '', preg_replace('/^http:\/\//i', 'https://', $fbShareUrl));
    $fbGscToken = class_exists(\App\Services\GoogleSearchConsoleService::class)
        ? \App\Services\GoogleSearchConsoleService::getVerificationToken()
        : '';
    $fbLdJson = [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => $fbTitle,
        'description' => $fbMetaDesc,
        'url' => $fbCanonicalClean,
        'image' => $fbOgImage,
        'inLanguage' => 'es-CO',
        'publisher' => [
            '@type' => 'Organization',
            'name' => $agencyName,
            'url' => 'https://consultamisinmuebles.com/',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=2.0">
    <title>{{ $fbTitle }}</title>
    <meta name="description" content="{{ $fbMetaDesc }}">
    <meta name="keywords" content="{{ $fbKeywords }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">
    <meta name="google-adsense-account" content="ca-pub-2525109382075091">
    @if($fbGscToken !== '')
    <meta name="google-site-verification" content="{{ $fbGscToken }}">
    @endif
    <link rel="canonical" href="{{ $fbCanonicalClean }}">
    <link rel="alternate" hreflang="es-CO" href="{{ $fbCanonicalClean }}">
    <link rel="alternate" hreflang="x-default" href="{{ $fbCanonicalClean }}">
    <meta property="og:locale" content="es_CO">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $agencyName }}">
    <meta property="og:title" content="{{ $fbTitle }}">
    <meta property="og:description" content="{{ $fbMetaDesc }}">
    <meta property="og:url" content="{{ $fbCanonicalClean }}">
    <meta property="og:image" content="{{ $fbOgImage }}">
    <meta property="og:image:secure_url" content="{{ $fbOgImage }}">
    <meta property="og:image:alt" content="{{ $fbTitle }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@InmueblesCMI">
    <meta name="twitter:title" content="{{ $fbTitle }}">
    <meta name="twitter:description" content="{{ $fbMetaDesc }}">
    <meta name="twitter:image" content="{{ $fbOgImage }}">
    <meta name="twitter:image:alt" content="{{ $fbTitle }}">
    <meta name="theme-color" content="#1b5e20">
    <script type="application/ld+json">{!! json_encode($fbLdJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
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
        body.fb-accent-sapphire {
            background: radial-gradient(circle at 50% 35%, #113044 0%, #0b1320 62%, #070b14 100%);
        }
        body.fb-accent-gold {
            background: radial-gradient(circle at 50% 35%, #2b2412 0%, #0d1522 62%, #070b14 100%);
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
            background: rgba(10, 17, 29, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            z-index: 40;
        }
        .fb-top-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .fb-brand-link { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; color: #ffffff; min-width: 0; }
        .fb-brand-logo {
            height: 30px; width: auto; max-width: 120px; object-fit: contain;
            background: #ffffff; padding: 3px 7px; border-radius: 7px; flex-shrink: 0;
        }
        .fb-brand-meta { min-width: 0; }
        .fb-brand-meta strong {
            display: block; font-size: 13.5px; font-weight: 800; color: #ffffff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 340px;
        }
        .fb-brand-meta span {
            display: block; font-size: 11px; color: #94a3b8;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 340px;
        }
        .fb-top-actions { display: flex; align-items: center; gap: 7px; flex-wrap: nowrap; }
        .fb-tbtn {
            height: 35px; padding: 0 12px; border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.07); color: #e2e8f0;
            font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; gap: 6px; text-decoration: none;
            white-space: nowrap; transition: all 0.18s ease;
        }
        .fb-tbtn:hover { background: rgba(255, 255, 255, 0.16); color: #ffffff; border-color: rgba(255, 255, 255, 0.28); }
        .fb-tbtn-primary {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            border-color: #4ade80; color: #ffffff;
        }
        .fb-tbtn-primary:hover { filter: brightness(1.1); }
        .fb-tbtn-wa {
            background: rgba(37, 211, 102, 0.18);
            border-color: rgba(37, 211, 102, 0.45); color: #86efac;
        }
        .fb-tbtn-wa:hover { background: #25d366; color: #ffffff; border-color: #25d366; }

        @media (max-width: 1020px) {
            .fb-tbtn .fb-btn-lbl { display: none; }
            .fb-tbtn { padding: 0 10px; }
        }
        @media (max-width: 600px) {
            .fb-topbar { padding: 0 10px; }
            .fb-brand-meta span { display: none; }
            .fb-brand-meta strong { font-size: 12.5px; max-width: 150px; }
        }

        /* ---------------- STAGE & ARROWS ---------------- */
        .fb-stage-wrap {
            flex: 1 1 auto; position: relative; display: flex;
            align-items: center; justify-content: center;
            overflow: auto; padding: 18px 64px; min-height: 0;
        }
        @media (max-width: 767px) { .fb-stage-wrap { padding: 12px 14px; } }
        .fb-zoom-container {
            display: flex; align-items: center; justify-content: center;
            transition: transform 0.22s ease; transform-origin: center center;
        }
        #fb-book { box-shadow: 0 26px 70px rgba(0, 0, 0, 0.62); border-radius: 4px; }
        .fb-nav-arrow {
            position: fixed; top: 50%; transform: translateY(-50%);
            width: 48px; height: 48px; border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(15, 23, 42, 0.74); color: #ffffff;
            font-size: 18px; display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 30; backdrop-filter: blur(8px); transition: all 0.18s ease;
        }
        .fb-nav-arrow:hover:not(:disabled) { background: #1b5e20; border-color: #6eb04f; transform: translateY(-50%) scale(1.08); }
        .fb-nav-arrow:disabled { opacity: 0.28; cursor: default; }
        .fb-nav-prev { left: 14px; }
        .fb-nav-next { right: 14px; }
        @media (max-width: 767px) {
            .fb-nav-arrow { width: 38px; height: 38px; font-size: 15px; background: rgba(15, 23, 42, 0.56); }
            .fb-nav-prev { left: 6px; }
            .fb-nav-next { right: 6px; }
        }

        /* ---------------- BOTTOM BAR ---------------- */
        .fb-bottombar {
            height: 54px; flex-shrink: 0; display: flex; align-items: center;
            justify-content: space-between; gap: 14px; padding: 0 18px;
            background: rgba(10, 17, 29, 0.9); backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.08); z-index: 40;
        }
        .fb-ctrl-group { display: flex; align-items: center; gap: 6px; }
        .fb-ibtn {
            width: 34px; height: 34px; border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.06); color: #e2e8f0;
            font-size: 14px; display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.16s ease;
        }
        .fb-ibtn:hover { background: rgba(255, 255, 255, 0.18); color: #ffffff; }
        .fb-ibtn.active { background: #1b5e20; border-color: #6eb04f; color: #ffffff; }
        .fb-scrubber-wrap { flex: 1 1 auto; max-width: 480px; display: flex; align-items: center; gap: 12px; }
        .fb-page-pill {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px; padding: 4px 10px; font-size: 12.5px; font-weight: 700;
            color: #ffffff; white-space: nowrap;
        }
        .fb-page-input {
            width: 36px; background: transparent; border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.35); color: #86efac;
            font-family: inherit; font-size: 12.5px; font-weight: 800; text-align: center; outline: none; padding: 0;
        }
        .fb-range { flex: 1 1 auto; accent-color: #6eb04f; cursor: pointer; height: 5px; }
        .fb-zoom-label { font-size: 12px; font-weight: 700; color: #cbd5e1; min-width: 42px; text-align: center; }
        @media (max-width: 767px) {
            .fb-bottombar { padding: 0 10px; gap: 8px; }
            .fb-range, .fb-hide-sm { display: none !important; }
        }

        /* ---------------- DRAWER & THUMBS ---------------- */
        .fb-backdrop-mask {
            position: fixed; inset: 0; background: rgba(2, 6, 23, 0.65);
            backdrop-filter: blur(4px); z-index: 60; display: none;
        }
        .fb-backdrop-mask.open { display: block; }
        .fb-drawer {
            position: fixed; top: 0; left: 0; bottom: 0; width: 340px; max-width: 90vw;
            background: #0f172a; border-right: 1px solid rgba(255, 255, 255, 0.12);
            z-index: 70; transform: translateX(-100%); transition: transform 0.24s ease;
            display: flex; flex-direction: column;
        }
        .fb-drawer.open { transform: translateX(0); }
        .fb-drawer-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .fb-drawer-head strong { font-size: 14.5px; color: #ffffff; display: flex; align-items: center; gap: 8px; }
        .fb-drawer-search {
            padding: 10px 12px; border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .fb-drawer-search input {
            width: 100%; height: 34px; border-radius: 8px; padding: 0 11px;
            border: 1px solid rgba(255, 255, 255, 0.18); background: rgba(255, 255, 255, 0.07);
            color: #ffffff; font-family: inherit; font-size: 12.5px; outline: none;
        }
        .fb-drawer-search input::placeholder { color: #94a3b8; }
        .fb-drawer-list { flex: 1 1 auto; overflow-y: auto; padding: 10px; }
        .fb-drawer-item {
            width: 100%; text-align: left; background: transparent; border: 1px solid transparent;
            color: #cbd5e1; padding: 9px 11px; border-radius: 9px; font-family: inherit;
            font-size: 12.5px; font-weight: 600; display: flex; align-items: center;
            justify-content: space-between; gap: 10px; cursor: pointer; margin-bottom: 4px;
            transition: all 0.15s ease;
        }
        .fb-drawer-item:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .fb-drawer-item.active { background: rgba(27, 94, 32, 0.45); border-color: #6eb04f; color: #ffffff; }
        .fb-drawer-item span.pnum {
            font-size: 11px; font-weight: 800; background: rgba(255, 255, 255, 0.1);
            padding: 2px 7px; border-radius: 999px; color: #86efac; flex-shrink: 0;
        }
        .fb-thumbs-modal {
            position: fixed; inset: 56px 24px 60px; background: rgba(15, 23, 42, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 16px;
            z-index: 75; display: none; flex-direction: column; overflow: hidden;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.7);
        }
        .fb-thumbs-modal.open { display: flex; }
        .fb-thumbs-grid {
            flex: 1 1 auto; overflow-y: auto; padding: 18px;
            display: grid; grid-template-columns: repeat(auto-fill, minmax(155px, 1fr)); gap: 12px;
        }
        .fb-thumb-card {
            background: #1e293b; border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px; padding: 12px; color: #e2e8f0; cursor: pointer;
            text-align: left; display: flex; flex-direction: column; justify-content: space-between;
            min-height: 102px; font-family: inherit; transition: all 0.16s ease;
        }
        .fb-thumb-card:hover { border-color: #6eb04f; transform: translateY(-2px); background: #243447; }
        .fb-thumb-card.active { border-color: #4ade80; background: #143624; }
        .fb-thumb-num {
            display: inline-block; font-size: 10.5px; font-weight: 800; color: #86efac;
            background: rgba(110, 176, 79, 0.2); padding: 2px 8px; border-radius: 999px; margin-bottom: 6px;
        }
        .fb-thumb-title { font-size: 12px; font-weight: 700; line-height: 1.35; color: #ffffff; }
        .fb-toast {
            position: fixed; bottom: 70px; left: 50%; transform: translateX(-50%) translateY(16px);
            background: #1b5e20; color: #ffffff; padding: 10px 18px; border-radius: 999px;
            font-size: 13px; font-weight: 700; box-shadow: 0 10px 28px rgba(0, 0, 0, 0.4);
            opacity: 0; pointer-events: none; transition: all 0.24s ease; z-index: 90;
        }
        .fb-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

        /* =====================================================================
           MAGAZINE PAGE BASE & EDITORIAL COMPONENTS
           ===================================================================== */
        .fb-page {
            background: #ffffff; color: #0f172a; overflow: hidden;
            position: relative; user-select: none;
        }
        .fb-page.--left::after {
            content: ""; position: absolute; top: 0; right: 0; bottom: 0; width: 22px;
            background: linear-gradient(to left, rgba(15, 23, 42, 0.14), rgba(15, 23, 42, 0));
            pointer-events: none; z-index: 5;
        }
        .fb-page.--right::after {
            content: ""; position: absolute; top: 0; left: 0; bottom: 0; width: 22px;
            background: linear-gradient(to right, rgba(15, 23, 42, 0.14), rgba(15, 23, 42, 0));
            pointer-events: none; z-index: 5;
        }
        .fb-page-inner {
            width: 100%; height: 100%; padding: 18px 20px 14px;
            display: flex; flex-direction: column; overflow-y: auto; scrollbar-width: thin;
        }

        /* Covers */
        .fb-cover-front, .fb-cover-back {
            background: linear-gradient(145deg, #0b192c 0%, #113a23 52%, #1b5e20 100%) !important;
            color: #ffffff !important;
        }
        .fb-cover-sapphire {
            background: linear-gradient(145deg, #091829 0%, #0e3a52 52%, #1b5e20 100%) !important;
        }
        .fb-cover-gold {
            background: linear-gradient(145deg, #10192b 0%, #1d3a24 55%, #3b4b18 100%) !important;
        }
        .fb-cover-front::before, .fb-cover-back::before {
            content: ""; position: absolute; inset: 0;
            background:
                radial-gradient(circle at 85% 18%, rgba(234, 179, 8, 0.22), transparent 42%),
                radial-gradient(circle at 15% 88%, rgba(110, 176, 79, 0.26), transparent 46%);
            pointer-events: none;
        }
        .fb-cover-inner {
            position: relative; z-index: 2; width: 100%; height: 100%;
            padding: 22px 24px 18px; display: flex; flex-direction: column;
            justify-content: space-between; border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .fb-cover-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .fb-cover-logo-box {
            background: #ffffff; padding: 6px 12px; border-radius: 10px;
            display: inline-flex; align-items: center; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }
        .fb-cover-logo-box img { height: 32px; width: auto; max-width: 155px; object-fit: contain; display: block; }
        .fb-cover-edition {
            font-size: 10.5px; font-weight: 800; letter-spacing: 0.08em; color: #fde047;
            background: rgba(253, 224, 71, 0.14); border: 1px solid rgba(253, 224, 71, 0.35);
            padding: 4px 10px; border-radius: 999px; white-space: nowrap;
        }
        .fb-cover-badge {
            display: inline-flex; align-items: center; gap: 6px; font-size: 10.5px; font-weight: 800;
            letter-spacing: 0.08em; color: #bbf7d0; background: rgba(110, 176, 79, 0.24);
            border: 1px solid rgba(134, 239, 172, 0.35); padding: 4px 11px; border-radius: 999px;
            margin-bottom: 10px;
        }
        .fb-cover-hero h1 {
            margin: 0 0 8px; font-size: 25px; font-weight: 900; line-height: 1.15;
            letter-spacing: -0.02em; color: #ffffff;
        }
        .fb-cover-lead { margin: 0; font-size: 12px; line-height: 1.55; color: rgba(255, 255, 255, 0.88); }

        .fb-cover-collage {
            display: grid; grid-template-columns: 1.35fr 1fr; gap: 8px; margin: 12px 0;
            height: 175px;
        }
        .fb-cover-collage-right { display: grid; grid-template-rows: 1fr 1fr; gap: 8px; min-height: 0; }
        .fb-cover-photo {
            width: 100%; height: 100%; object-fit: cover; border-radius: 10px;
            border: 2px solid rgba(255, 255, 255, 0.22); display: block; background: #0f172a;
        }
        .fb-cover-single-photo {
            width: 100%; height: 220px; object-fit: cover; border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.28); box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35);
            margin: 10px 0; display: block; background: #0f172a;
        }
        .fb-cover-price-pill {
            display: inline-flex; align-items: baseline; gap: 6px;
            background: #fde047; color: #0f172a; padding: 6px 14px; border-radius: 10px;
            font-size: 18px; font-weight: 900; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            margin-top: 6px;
        }
        .fb-cover-highlights { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin: 8px 0; }
        .fb-cover-hl {
            background: rgba(255, 255, 255, 0.09); border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 10px; padding: 9px 8px; text-align: center;
        }
        .fb-cover-hl strong { display: block; font-size: 15.5px; font-weight: 900; color: #fde047; line-height: 1.1; }
        .fb-cover-hl span { display: block; font-size: 10px; color: rgba(255, 255, 255, 0.85); margin-top: 3px; font-weight: 600; }
        .fb-cover-footer {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            padding-top: 10px; border-top: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 10.5px; flex-wrap: wrap;
        }
        .fb-cover-url { color: #bbf7d0; font-weight: 700; }
        .fb-cover-cue { display: inline-flex; align-items: center; gap: 6px; color: #fde047; font-weight: 800; }

        /* Interior Page Headers & Footers */
        .fb-p-head {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            padding-bottom: 7px; margin-bottom: 9px; border-bottom: 2px solid #e2e8f0; flex-shrink: 0;
        }
        .fb-p-kicker { font-size: 9.5px; font-weight: 800; letter-spacing: 0.08em; color: #1b5e20; text-transform: uppercase; }
        .fb-sec-tag {
            display: inline-block; background: #1b5e20; color: #ffffff;
            font-size: 9.5px; font-weight: 800; letter-spacing: 0.05em; padding: 2.5px 9px; border-radius: 999px;
        }
        .fb-p-brand { font-size: 10px; font-weight: 700; color: #64748b; }
        .fb-p-title { margin: 0 0 4px; font-size: 16.5px; font-weight: 900; color: #0f172a; line-height: 1.2; }
        .fb-p-intro { margin: 0 0 9px; font-size: 11px; color: #475569; line-height: 1.45; }
        .fb-p-foot {
            margin-top: auto; padding-top: 7px; border-top: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 10px; font-weight: 700; color: #94a3b8; flex-shrink: 0;
        }
        .fb-p-num { background: #f1f5f9; color: #1b5e20; padding: 2px 8px; border-radius: 6px; font-weight: 900; }

        /* TOC List */
        .fb-toc-list { display: flex; flex-direction: column; gap: 4px; margin-bottom: 8px; }
        .fb-toc-row {
            width: 100%; border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 7px;
            padding: 5.5px 9px; display: flex; align-items: center; justify-content: space-between;
            gap: 8px; font-family: inherit; font-size: 10.5px; font-weight: 700; color: #1e293b;
            cursor: pointer; text-align: left; transition: all 0.15s ease;
        }
        .fb-toc-row:hover { background: #ecfdf5; border-color: #6eb04f; color: #1b5e20; }
        .fb-toc-row .toc-sub { display: block; font-size: 9.5px; color: #64748b; font-weight: 500; }
        .fb-toc-row b { color: #1b5e20; font-size: 10px; white-space: nowrap; }

        /* Editorial Property Card (Catalog Pages) */
        .fb-prop-stack { display: flex; flex-direction: column; gap: 10px; flex: 1 1 auto; }
        .fb-prop-card {
            border: 1px solid #e2e8f0; border-radius: 11px; overflow: hidden;
            background: #ffffff; display: flex; flex-direction: column;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .fb-prop-card.is-solo { flex: 1 1 auto; }
        .fb-prop-media { position: relative; height: 140px; background: #0f172a; overflow: hidden; flex-shrink: 0; }
        .fb-prop-card.is-solo .fb-prop-media { height: 220px; }
        .fb-prop-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .fb-prop-code {
            position: absolute; top: 8px; left: 8px; background: rgba(15, 23, 42, 0.84);
            color: #ffffff; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 6px;
        }
        .fb-prop-price {
            position: absolute; bottom: 8px; left: 8px; background: #1b5e20; color: #ffffff;
            font-size: 12px; font-weight: 900; padding: 4px 10px; border-radius: 7px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .fb-prop-ribbon {
            position: absolute; top: 8px; right: 8px; background: #dc2626; color: #ffffff;
            font-size: 9.5px; font-weight: 800; padding: 3px 8px; border-radius: 999px;
        }
        .fb-prop-body { padding: 9px 11px 10px; display: flex; flex-direction: column; gap: 5px; flex: 1 1 auto; }
        .fb-prop-title { margin: 0; font-size: 12.5px; font-weight: 800; color: #0f172a; line-height: 1.25; }
        .fb-prop-card.is-solo .fb-prop-title { font-size: 15px; }
        .fb-prop-loc { font-size: 10.5px; color: #475569; font-weight: 600; display: flex; align-items: center; gap: 4px; }
        .fb-prop-loc i { color: #1b5e20; }
        .fb-prop-specs {
            display: flex; flex-wrap: wrap; gap: 6px; padding: 5px 0;
            border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;
            font-size: 10px; font-weight: 700; color: #334155;
        }
        .fb-prop-specs span { display: inline-flex; align-items: center; gap: 3px; background: #f8fafc; padding: 2px 6px; border-radius: 5px; }
        .fb-prop-specs i { color: #1b5e20; }
        .fb-prop-excerpt { margin: 0; font-size: 10.5px; color: #475569; line-height: 1.45; }
        .fb-prop-btns { display: flex; gap: 6px; flex-wrap: wrap; margin-top: auto; padding-top: 4px; }
        .fb-mini-btn {
            display: inline-flex; align-items: center; gap: 4px; padding: 5px 9px;
            border-radius: 7px; font-size: 10px; font-weight: 800; text-decoration: none;
            transition: all 0.15s ease;
        }
        .fb-mini-btn.primary { background: #1b5e20; color: #ffffff; }
        .fb-mini-btn.primary:hover { background: #14532d; }
        .fb-mini-btn.outline { background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1; }
        .fb-mini-btn.outline:hover { background: #e2e8f0; }
        .fb-mini-btn.wa { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .fb-mini-btn.wa:hover { background: #25d366; color: #ffffff; border-color: #25d366; }

        /* Detailed Dossier Components */
        .fb-price-band {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 12px;
            display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between;
            align-items: center; margin-bottom: 10px;
        }
        .fb-price-item small { display: block; font-size: 9.5px; font-weight: 700; color: #475569; text-transform: uppercase; }
        .fb-price-item strong { display: block; font-size: 14px; font-weight: 900; color: #1b5e20; }
        .fb-price-item del { font-size: 10.5px; color: #94a3b8; font-weight: 600; }

        .fb-spec-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-bottom: 10px;
        }
        .fb-spec-item {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;
            padding: 7px 6px; text-align: center;
        }
        .fb-spec-item i { color: #1b5e20; font-size: 13px; display: block; margin-bottom: 2px; }
        .fb-spec-item strong { display: block; font-size: 11.5px; font-weight: 800; color: #0f172a; line-height: 1.15; }
        .fb-spec-item span { display: block; font-size: 9px; color: #64748b; font-weight: 600; margin-top: 2px; }

        .fb-cond-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 5px; margin-top: 4px; }
        .fb-cond-pill {
            display: flex; align-items: center; justify-content: space-between; gap: 6px;
            padding: 5px 8px; border-radius: 7px; border: 1px solid #e2e8f0;
            background: #ffffff; font-size: 10px; font-weight: 700; color: #334155;
        }
        .fb-cond-pill .yes { color: #15803d; background: #dcfce7; padding: 1px 6px; border-radius: 999px; font-size: 9.5px; }
        .fb-cond-pill .no { color: #64748b; background: #f1f5f9; padding: 1px 6px; border-radius: 999px; font-size: 9.5px; }

        .fb-rich-box {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 9px;
            padding: 10px 12px; font-size: 10.8px; line-height: 1.55; color: #1e293b;
            margin-bottom: 8px;
        }
        .fb-rich-box p { margin: 0 0 6px; }
        .fb-rich-box p:last-child { margin-bottom: 0; }
        .fb-rich-box ul, .fb-rich-box ol { margin: 4px 0 6px; padding-left: 16px; }

        .fb-attr-block { margin-bottom: 9px; }
        .fb-attr-block-title {
            font-size: 10.5px; font-weight: 800; color: #1b5e20; margin: 0 0 5px;
            display: flex; align-items: center; gap: 5px; text-transform: uppercase;
        }
        .fb-attr-chips { display: flex; flex-wrap: wrap; gap: 4px; }
        .fb-attr-chip {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 8px; border-radius: 999px; font-size: 9.8px; font-weight: 700;
            background: #f1f5f9; color: #1e293b; border: 1px solid #e2e8f0;
        }
        .fb-attr-chip.green { background: #ecfdf5; color: #166534; border-color: #bbf7d0; }
        .fb-attr-chip.blue { background: #eff6ff; color: #1e40af; border-color: #bfdbfe; }
        .fb-attr-chip.amber { background: #fffbeb; color: #92400e; border-color: #fde68a; }

        .fb-gallery-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px;
            flex: 1 1 auto; align-content: start;
        }
        .fb-gallery-grid.single { grid-template-columns: 1fr; }
        .fb-gallery-tile {
            border: 1px solid #e2e8f0; border-radius: 9px; overflow: hidden;
            background: #0f172a; position: relative; height: 225px;
        }
        .fb-gallery-grid.single .fb-gallery-tile { height: 420px; }
        .fb-gallery-tile img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .fb-gallery-cap {
            position: absolute; bottom: 6px; left: 6px; background: rgba(15, 23, 42, 0.78);
            color: #ffffff; font-size: 9.5px; font-weight: 700; padding: 2px 8px; border-radius: 999px;
        }

        /* Back Cover & Agent/QR Card */
        .fb-back-inner {
            position: relative; z-index: 2; width: 100%; height: 100%; padding: 24px 24px 18px;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            justify-content: space-between; border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .fb-agent-card {
            width: 100%; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px; padding: 12px 14px; display: flex; align-items: center;
            gap: 12px; text-align: left;
        }
        .fb-agent-card img {
            width: 58px; height: 58px; border-radius: 50%; object-fit: cover;
            border: 2px solid #86efac; flex-shrink: 0; background: #ffffff;
        }
        .fb-agent-card strong { display: block; font-size: 13px; color: #ffffff; font-weight: 800; }
        .fb-agent-card span { display: block; font-size: 10.5px; color: #bbf7d0; margin-top: 2px; }
        .fb-qr-box {
            background: #ffffff; padding: 8px; border-radius: 10px; display: inline-flex;
            flex-direction: column; align-items: center; gap: 4px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28);
        }
        .fb-qr-box svg { display: block; width: 112px; height: 112px; }
        .fb-qr-box span { font-size: 9px; font-weight: 800; color: #0f172a; }
        .fb-back-actions { width: 100%; max-width: 330px; display: flex; flex-direction: column; gap: 8px; }
        .fb-back-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 14px; border-radius: 10px; font-size: 12px; font-weight: 800;
            text-decoration: none; transition: transform 0.16s ease;
        }
        .fb-back-btn:hover { transform: translateY(-2px); }
        .fb-back-btn.primary { background: #ffffff; color: #0f172a; }
        .fb-back-btn.outline { background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.3); color: #ffffff; }
        .fb-back-btn.wa { background: #25d366; color: #ffffff; }
        .fb-back-replay {
            border: 1px solid rgba(253, 224, 71, 0.45); background: rgba(253, 224, 71, 0.15);
            color: #fde047; padding: 6px 14px; border-radius: 999px; font-family: inherit;
            font-size: 11px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
        }
        .fb-back-meta { font-size: 10px; color: rgba(255, 255, 255, 0.78); line-height: 1.45; }

        /* Callouts */
        .fb-callout { border-radius: 9px; padding: 9px 11px; margin-top: 6px; font-size: 10.8px; line-height: 1.45; }
        .fb-callout-green { background: #f0fdf4; border: 1px solid #bbf7d0; color: #14532d; }
        .fb-callout-amber { background: #fffbeb; border: 1px solid #fde68a; color: #78350f; }
        .fb-callout-title { font-weight: 800; font-size: 11px; display: flex; align-items: center; gap: 6px; margin-bottom: 3px; }

        /* Fallback mode */
        .fb-fallback-mode { display: flex; justify-content: center; align-items: center; }
        .fb-fallback-mode .fb-page {
            display: none; width: 520px; max-width: 92vw; height: 700px;
            max-height: calc(100vh - 150px); border-radius: 8px;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.55);
        }
        .fb-fallback-mode .fb-page.fb-active-fallback { display: block; }

        /* Print / PDF Export Mirror */
        #fb-print-mirror { display: none; }
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body {
                background: #ffffff !important; height: auto !important; overflow: visible !important;
                -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;
            }
            .fb-studio, .fb-backdrop-mask, .fb-drawer, .fb-thumbs-modal, .fb-toast { display: none !important; }
            #fb-print-mirror { display: block !important; }
            #fb-print-mirror .fb-page {
                display: block !important; position: relative !important;
                width: 210mm !important; height: 297mm !important;
                page-break-after: always; break-after: page; overflow: hidden !important; box-shadow: none !important;
            }
            #fb-print-mirror .fb-page:last-child { page-break-after: auto; break-after: auto; }
            #fb-print-mirror .fb-page-inner { padding: 15mm 15mm 13mm !important; overflow: visible !important; }
            #fb-print-mirror .fb-cover-inner, #fb-print-mirror .fb-back-inner { padding: 18mm 16mm 16mm !important; }
        }
    </style>
    @yield('fb_extra_styles')
</head>
<body class="fb-accent-{{ $fbThemeAccent }}">
    <div class="fb-studio" id="fbStudio">
        <header class="fb-topbar">
            <div class="fb-top-left">
                <a href="{{ url('/') }}" class="fb-brand-link" title="Ir al inicio de {{ $agencyName }}">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}" class="fb-brand-logo"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                    <div class="fb-brand-meta">
                        <strong>@yield('fb_topbar_title', $fbTitle)</strong>
                        <span>{{ $fbSubtitle }}</span>
                    </div>
                </a>
            </div>

            <div class="fb-top-actions">
                <button type="button" class="fb-tbtn" id="btnOpenToc" title="Abrir índice">
                    <i class="fa fa-list-ul"></i> <span class="fb-btn-lbl">Índice</span>
                </button>
                <button type="button" class="fb-tbtn" id="btnOpenThumbs" title="Ver todas las páginas">
                    <i class="fa fa-th"></i> <span class="fb-btn-lbl">Páginas</span>
                </button>
                <button type="button" class="fb-tbtn fb-tbtn-wa" id="btnShareWa" title="Compartir por WhatsApp">
                    <i class="fa fa-whatsapp"></i> <span class="fb-btn-lbl">Compartir</span>
                </button>
                <button type="button" class="fb-tbtn" id="btnCopyLink" title="Copiar enlace de esta página">
                    <i class="fa fa-link"></i> <span class="fb-btn-lbl">Copiar enlace</span>
                </button>
                <button type="button" class="fb-tbtn" id="btnDownloadPdf" title="Guardar o imprimir como PDF">
                    <i class="fa fa-file-pdf-o"></i> <span class="fb-btn-lbl">Descargar PDF</span>
                </button>
                <a href="{{ $fbPrimaryActionUrl }}" class="fb-tbtn fb-tbtn-primary" title="{{ $fbPrimaryActionLabel }}">
                    <i class="fa {{ $fbPrimaryActionIcon }}"></i> <span class="fb-btn-lbl">{{ $fbPrimaryActionLabel }}</span>
                </a>
            </div>
        </header>

        <main class="fb-stage-wrap" id="fbStageWrap">
            <button type="button" class="fb-nav-arrow fb-nav-prev" id="btnSidePrev" aria-label="Página anterior" title="Página anterior (←)">
                <i class="fa fa-chevron-left"></i>
            </button>

            <div class="fb-zoom-container" id="fbZoomContainer">
                <div id="fb-book">
                    @yield('fb_pages')
                </div>
            </div>

            <button type="button" class="fb-nav-arrow fb-nav-next" id="btnSideNext" aria-label="Página siguiente" title="Página siguiente (→)">
                <i class="fa fa-chevron-right"></i>
            </button>
        </main>

        <footer class="fb-bottombar">
            <div class="fb-ctrl-group">
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnFirst" title="Portada (Inicio)"><i class="fa fa-step-backward"></i></button>
                <button type="button" class="fb-ibtn" id="btnPrev" title="Página anterior (←)"><i class="fa fa-chevron-left"></i></button>
            </div>

            <div class="fb-scrubber-wrap">
                <span class="fb-page-pill">
                    Pág.
                    <input type="text" id="fbPageInput" class="fb-page-input" value="1" inputmode="numeric" aria-label="Número de página">
                    / <span id="fbTotalPages">1</span>
                </span>
                <input type="range" id="fbRange" class="fb-range" min="1" max="1" value="1" aria-label="Deslizador de páginas">
            </div>

            <div class="fb-ctrl-group">
                <button type="button" class="fb-ibtn" id="btnNext" title="Página siguiente (→)"><i class="fa fa-chevron-right"></i></button>
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnLast" title="Contraportada (Fin)"><i class="fa fa-step-forward"></i></button>
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnZoomOut" title="Alejar (-)"><i class="fa fa-search-minus"></i></button>
                <span class="fb-zoom-label fb-hide-sm" id="fbZoomLabel">100%</span>
                <button type="button" class="fb-ibtn fb-hide-sm" id="btnZoomIn" title="Acercar (+)"><i class="fa fa-search-plus"></i></button>
                <button type="button" class="fb-ibtn active" id="btnSound" title="Activar/silenciar sonido al pasar página"><i class="fa fa-volume-up"></i></button>
                <button type="button" class="fb-ibtn" id="btnFullscreen" title="Pantalla completa"><i class="fa fa-expand"></i></button>
            </div>
        </footer>
    </div>

    <div class="fb-backdrop-mask" id="fbMask"></div>
    <aside class="fb-drawer" id="fbDrawer" aria-label="Índice interactivo">
        <div class="fb-drawer-head">
            <strong><i class="fa fa-book"></i> Índice Interactivo</strong>
            <button type="button" class="fb-ibtn" id="btnCloseDrawer" aria-label="Cerrar índice"><i class="fa fa-times"></i></button>
        </div>
        <div class="fb-drawer-search">
            <input type="text" id="fbDrawerSearch" placeholder="Buscar página, código o título..." aria-label="Buscar en el índice">
        </div>
        <div class="fb-drawer-list" id="fbDrawerList"></div>
    </aside>

    <section class="fb-thumbs-modal" id="fbThumbsModal" aria-label="Vista rápida de páginas">
        <div class="fb-drawer-head">
            <strong><i class="fa fa-th"></i> Todas las Páginas (<span id="fbThumbsCount">0</span>)</strong>
            <button type="button" class="fb-ibtn" id="btnCloseThumbs" aria-label="Cerrar miniaturas"><i class="fa fa-times"></i></button>
        </div>
        <div class="fb-thumbs-grid" id="fbThumbsGrid"></div>
    </section>

    <div class="fb-toast" id="fbToast" role="status" aria-live="polite"></div>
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

            document.getElementById('fbTotalPages').textContent = totalPages;
            document.getElementById('fbRange').max = Math.max(1, totalPages);
            document.getElementById('fbThumbsCount').textContent = totalPages;

            var pageTitles = rawPages.map(function(el, idx) {
                return el.getAttribute('data-page-title') || ('Página ' + (idx + 1));
            });

            // Clonar páginas limpias antes de StPageFlip para PDF A4 limpio
            rawPages.forEach(function(page) {
                printMirror.appendChild(page.cloneNode(true));
            });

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
                        data[i] = (Math.random() * 2 - 1) * Math.sin(t * Math.PI) * (1 - t * 0.45) * 0.18;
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

            var toastTimer = null;
            function showToast(msg) {
                var toast = document.getElementById('fbToast');
                if (!toast) return;
                toast.textContent = msg;
                toast.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function() { toast.classList.remove('show'); }, 2400);
            }

            var drawerList = document.getElementById('fbDrawerList');
            var thumbsGrid = document.getElementById('fbThumbsGrid');
            pageTitles.forEach(function(title, i) {
                var pNum = i + 1;
                var dBtn = document.createElement('button');
                dBtn.type = 'button';
                dBtn.className = 'fb-drawer-item';
                dBtn.setAttribute('data-nav-page', pNum);
                dBtn.setAttribute('data-search-text', (pNum + ' ' + title).toLowerCase());
                var spTitle = document.createElement('span');
                spTitle.textContent = title;
                var spNum = document.createElement('span');
                spNum.className = 'pnum';
                spNum.textContent = pNum;
                dBtn.appendChild(spTitle);
                dBtn.appendChild(spNum);
                dBtn.addEventListener('click', function() { goToPage(pNum); closeOverlays(); });
                drawerList.appendChild(dBtn);

                var tBtn = document.createElement('button');
                tBtn.type = 'button';
                tBtn.className = 'fb-thumb-card';
                tBtn.setAttribute('data-nav-page', pNum);
                var tn = document.createElement('span');
                tn.className = 'fb-thumb-num';
                tn.textContent = 'Página ' + pNum;
                var tt = document.createElement('span');
                tt.className = 'fb-thumb-title';
                tt.textContent = title;
                tBtn.appendChild(tn);
                tBtn.appendChild(tt);
                tBtn.addEventListener('click', function() { goToPage(pNum); closeOverlays(); });
                thumbsGrid.appendChild(tBtn);
            });

            document.getElementById('fbDrawerSearch').addEventListener('input', function() {
                var q = (this.value || '').toLowerCase().trim();
                drawerList.querySelectorAll('.fb-drawer-item').forEach(function(item) {
                    item.style.display = (!q || (item.getAttribute('data-search-text') || '').indexOf(q) !== -1) ? '' : 'none';
                });
            });

            function updateUI(pageNum) {
                currentPage = Math.max(1, Math.min(totalPages, pageNum));
                document.getElementById('fbPageInput').value = currentPage;
                document.getElementById('fbRange').value = currentPage;
                document.getElementById('btnSidePrev').disabled = currentPage <= 1;
                document.getElementById('btnSideNext').disabled = currentPage >= totalPages;
                document.querySelectorAll('[data-nav-page]').forEach(function(el) {
                    el.classList.toggle('active', parseInt(el.getAttribute('data-nav-page'), 10) === currentPage);
                });
                var desiredHash = '#page/' + currentPage;
                if (window.location.hash !== desiredHash) {
                    try { window.history.replaceState(null, '', desiredHash); } catch (e) {}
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
                    rawPages.forEach(function(p, idx) { p.classList.toggle('fb-active-fallback', idx === target - 1); });
                    playFlipSound();
                    updateUI(target);
                    return;
                }
                if (pageFlip) {
                    var idx = target - 1;
                    try { pageFlip.flip(idx); } catch (e) { pageFlip.turnToPage(idx); }
                    updateUI(target);
                }
            }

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
                    if (pageW > availW) { pageW = availW; pageH = Math.floor(pageW / ratio); }
                } else {
                    if (pageW * 2 > availW) { pageW = Math.floor(availW / 2); pageH = Math.floor(pageW / ratio); }
                }
                return { width: Math.max(290, pageW), height: Math.max(400, pageH), isMobile: isMobile };
            }

            function initFlipbook() {
                var startPage = parseHashPage();
                if (window.St && typeof window.St.PageFlip === 'function' && totalPages >= 2) {
                    var dims = computePageDimensions();
                    pageFlip = new window.St.PageFlip(bookEl, {
                        width: dims.width, height: dims.height, size: 'fixed',
                        minWidth: 290, maxWidth: 560, minHeight: 400, maxHeight: 750,
                        maxShadowOpacity: 0.48, showCover: true, mobileScrollSupport: false,
                        usePortrait: dims.isMobile, flippingTime: 680, drawShadow: true,
                        autoSize: true, startPage: startPage - 1
                    });
                    pageFlip.loadFromHTML(rawPages);
                    pageFlip.on('flip', function(e) { playFlipSound(); updateUI((e.data || 0) + 1); });
                    updateUI(startPage);
                } else {
                    fallbackMode = true;
                    bookEl.classList.add('fb-fallback-mode');
                    goToPage(startPage);
                }
            }

            ['pointerdown', 'mousedown', 'touchstart'].forEach(function(evtName) {
                bookEl.addEventListener(evtName, function(e) {
                    if (e.target.closest('[data-goto-page], [data-no-flip], a, button')) {
                        e.stopPropagation();
                    }
                }, true);
            });

            bookEl.addEventListener('click', function(e) {
                var btn = e.target.closest('[data-goto-page]');
                if (btn) {
                    e.preventDefault();
                    e.stopPropagation();
                    goToPage(parseInt(btn.getAttribute('data-goto-page'), 10));
                }
            });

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
            document.getElementById('fbRange').addEventListener('change', function() { goToPage(this.value); });
            document.getElementById('fbPageInput').addEventListener('keydown', function(e) {
                if (e.key === 'Enter') { goToPage(this.value); this.blur(); }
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
                showToast(soundEnabled ? 'Sonido activado' : 'Sonido silenciado');
            });
            document.getElementById('btnFullscreen').addEventListener('click', function() {
                var docEl = document.documentElement;
                if (!document.fullscreenElement) { if (docEl.requestFullscreen) docEl.requestFullscreen(); }
                else { if (document.exitFullscreen) document.exitFullscreen(); }
            });
            document.getElementById('btnDownloadPdf').addEventListener('click', function() {
                showToast('Preparando PDF de ' + totalPages + ' páginas...');
                setTimeout(function() { window.print(); }, 220);
            });
            document.getElementById('btnCopyLink').addEventListener('click', function() {
                var shareUrl = window.location.origin + window.location.pathname + '#page/' + currentPage;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(shareUrl).then(function() { showToast('Enlace de página ' + currentPage + ' copiado'); });
                } else { window.prompt('Copia este enlace:', shareUrl); }
            });
            document.getElementById('btnShareWa').addEventListener('click', function() {
                var shareUrl = @json($fbShareUrl) + '#page/' + currentPage;
                var text = @json($fbShareText) + shareUrl;
                window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank', 'noopener,noreferrer');
            });

            var mask = document.getElementById('fbMask');
            var drawer = document.getElementById('fbDrawer');
            var thumbsModal = document.getElementById('fbThumbsModal');
            function closeOverlays() {
                mask.classList.remove('open');
                drawer.classList.remove('open');
                thumbsModal.classList.remove('open');
            }
            document.getElementById('btnOpenToc').addEventListener('click', function() { closeOverlays(); mask.classList.add('open'); drawer.classList.add('open'); });
            document.getElementById('btnOpenThumbs').addEventListener('click', function() { closeOverlays(); mask.classList.add('open'); thumbsModal.classList.add('open'); });
            document.getElementById('btnCloseDrawer').addEventListener('click', closeOverlays);
            document.getElementById('btnCloseThumbs').addEventListener('click', closeOverlays);
            mask.addEventListener('click', closeOverlays);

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
