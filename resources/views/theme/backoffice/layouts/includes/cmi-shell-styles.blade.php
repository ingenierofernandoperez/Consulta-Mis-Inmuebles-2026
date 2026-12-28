<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<style>
/* ============================================================================
   CMI BACKOFFICE EXECUTIVE SHELL + GLOBAL MODERNIZATION + CONTRAST GUARD
   Aplica automáticamente a TODOS los módulos (modernos, legacy y futuros)
   ============================================================================ */
:root {
    --cmi-shell-bg: #f4f7f6;
    --cmi-nav-deep: #091712;
    --cmi-nav-mid: #0f271e;
    --cmi-nav-accent: #6eb04f;
    --cmi-nav-accent-bright: #86efac;
    --cmi-ink: #0f172a;
    --cmi-muted: #64748b;
    --cmi-border: #e2e8f0;
}

body {
    background-color: var(--cmi-shell-bg) !important;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    color: var(--cmi-ink);
    overflow-x: hidden !important;
    overflow-y: auto !important;
}

#main .content-wrapper-before {
    background: linear-gradient(180deg, rgba(15, 39, 30, 0.05) 0%, rgba(244, 247, 246, 0) 100%) !important;
    height: 90px !important;
    top: 64px !important;
}

#main > .row > .col > .container {
    width: 97% !important;
    max-width: 1540px !important;
    padding-bottom: 32px;
}

/* ============================================================================
   1. EXECUTIVE TOPBAR (CON OFFSET EXACTO PARA NO SUPERPONERSE CON EL SIDEBAR)
   ============================================================================ */
#header .navbar,
#header .navbar-main {
    background: linear-gradient(90deg, #081510 0%, #0f281e 58%, #143728 100%) !important;
    box-shadow: 0 6px 22px rgba(6, 20, 14, 0.18) !important;
    border-bottom: 1px solid rgba(110, 176, 79, 0.25) !important;
}

#header .navbar-main .nav-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 0 18px 0 22px;
    height: 64px;
    transition: padding-left 0.25s ease;
}

.cmi-top-mobile-left {
    display: none;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.cmi-mobile-menu-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: 1px solid rgba(134, 239, 172, 0.35);
    background: rgba(22, 163, 74, 0.28);
    color: #ffffff;
    cursor: pointer;
    padding: 0;
    flex-shrink: 0;
    transition: background 0.16s ease, transform 0.12s ease;
}

.cmi-mobile-menu-btn:hover,
.cmi-mobile-menu-btn:focus {
    background: rgba(22, 163, 74, 0.48);
    outline: none;
}

.cmi-mobile-menu-btn i {
    font-size: 23px !important;
    line-height: 1 !important;
    height: auto !important;
    color: #ffffff !important;
}

.cmi-mobile-brand {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(134, 239, 172, 0.28);
    flex-shrink: 0;
}

.cmi-mobile-brand img {
    width: 24px;
    height: 24px;
    object-fit: contain;
}

@media (min-width: 993px) {
    #header .navbar-main.sideNav-lock .nav-wrapper {
        padding-left: 276px !important;
    }
    #header .navbar-main:not(.sideNav-lock) .nav-wrapper {
        padding-left: 84px !important;
    }
    #main {
        padding-left: 260px !important;
    }
    #main.main-full {
        padding-left: 68px !important;
    }
    .nav-lock ~ footer,
    footer.page-footer.cmi-footer {
        padding-left: 260px !important;
    }
}

.cmi-top-search-wrap {
    position: relative;
    flex: 1 1 300px;
    max-width: 440px;
    margin-right: 14px;
}

.cmi-top-search-box {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 11px;
    padding: 0 12px;
    height: 40px;
    transition: all 0.2s ease;
}

.cmi-top-search-box:focus-within {
    background: rgba(255, 255, 255, 0.17);
    border-color: rgba(134, 239, 172, 0.65);
    box-shadow: 0 0 0 3px rgba(110, 176, 79, 0.22);
}

.cmi-top-search-box i {
    color: #86efac !important;
    font-size: 20px !important;
    height: auto !important;
    line-height: 1 !important;
    margin-right: 8px;
}

.cmi-top-search-box input {
    border: none !important;
    box-shadow: none !important;
    margin: 0 !important;
    height: 36px !important;
    color: #ffffff !important;
    font-size: 13.5px !important;
    font-weight: 500;
    background: transparent !important;
}

.cmi-top-search-box input::placeholder {
    color: rgba(226, 232, 240, 0.74) !important;
}

.cmi-top-kbd {
    font-size: 10.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.75);
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 6px;
    padding: 2px 6px;
    line-height: 1.2;
    white-space: nowrap;
}

.cmi-top-search-results {
    position: absolute;
    top: 46px;
    left: 0;
    right: 0;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 16px 38px rgba(15, 23, 42, 0.22);
    z-index: 9999;
    max-height: 360px;
    overflow-y: auto;
    display: none;
    padding: 6px;
}

.cmi-top-search-results.open { display: block; }

.cmi-top-res-item {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 9px 11px !important;
    border-radius: 9px;
    color: #0f172a !important;
    text-decoration: none !important;
    line-height: 1.3 !important;
    height: auto !important;
    transition: background 0.14s ease;
}

.cmi-top-res-item:hover,
.cmi-top-res-item.is-focused {
    background: #f0fdf4 !important;
    color: #14532d !important;
}

.cmi-top-res-item i {
    color: #15803d !important;
    font-size: 19px !important;
    height: auto !important;
    line-height: 1 !important;
}

.cmi-top-res-cat {
    margin-left: auto;
    font-size: 10.5px;
    font-weight: 700;
    color: #475569;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 999px;
    white-space: nowrap;
}

.cmi-top-quick-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-right: 12px;
}

.cmi-top-pill-btn {
    display: inline-flex !important;
    align-items: center;
    gap: 6px;
    height: 35px !important;
    line-height: 1 !important;
    padding: 0 12px !important;
    border-radius: 9px;
    font-size: 12.2px !important;
    font-weight: 700;
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.20);
    text-decoration: none !important;
    transition: all 0.16s ease;
    white-space: nowrap;
}

.cmi-top-pill-btn:hover {
    background: rgba(110, 176, 79, 0.30);
    border-color: rgba(134, 239, 172, 0.55);
    color: #ffffff !important;
    transform: translateY(-1px);
}

.cmi-top-pill-btn.is-accent {
    background: #16a34a !important;
    border-color: #4ade80 !important;
    color: #ffffff !important;
}

.cmi-top-pill-btn.is-accent:hover {
    background: #15803d !important;
}

.cmi-top-pill-btn i {
    font-size: 16px !important;
    height: auto !important;
    line-height: 1 !important;
    color: #ffffff !important;
}

#header ul.navbar-list {
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px;
    margin: 0 !important;
    height: 100% !important;
}

#header ul.navbar-list > li {
    display: inline-flex !important;
    align-items: center !important;
    height: 100% !important;
    float: none !important;
}

#header ul.navbar-list > li > a {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 40px !important;
    min-width: 40px;
    line-height: 1 !important;
    padding: 0 9px !important;
    border-radius: 10px;
    color: #f1f5f9 !important;
    transition: background 0.16s ease;
}

#header ul.navbar-list > li > a > i.material-icons {
    height: auto !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

#header ul.navbar-list > li > a:hover {
    background: rgba(255, 255, 255, 0.12) !important;
}

#header ul.navbar-list .profile-button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    height: 40px !important;
    line-height: 1 !important;
    padding: 0 11px 0 5px !important;
    border-radius: 999px !important;
    background: rgba(255, 255, 255, 0.09) !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
}

#header ul.navbar-list .profile-button:hover {
    background: rgba(255, 255, 255, 0.16) !important;
}

#header ul.navbar-list .avatar-status {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 30px !important;
    height: 30px !important;
    line-height: 1 !important;
    vertical-align: middle !important;
    flex-shrink: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}

#header ul.navbar-list .avatar-status img {
    width: 30px !important;
    height: 30px !important;
    min-width: 30px !important;
    min-height: 30px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
    object-position: center top !important;
    display: block !important;
    border: 2px solid #86efac !important;
    margin: 0 !important;
}

#header ul.navbar-list .avatar-status i {
    position: absolute !important;
    right: -1px !important;
    bottom: -1px !important;
    width: 9px !important;
    height: 9px !important;
    border-radius: 50% !important;
    background: #22c55e !important;
    border: 1.5px solid #0d2b1c !important;
    margin: 0 !important;
    line-height: 1 !important;
}

.cmi-profile-name-chip {
    display: inline-flex !important;
    align-items: center !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    max-width: 125px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    line-height: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
}

.cmi-profile-caret {
    font-size: 18px !important;
    height: auto !important;
    line-height: 1 !important;
    margin: 0 -2px 0 -3px !important;
    color: rgba(255, 255, 255, 0.85) !important;
}

/* ============================================================================
   1B. PANEL DERECHO "CENTRO RÁPIDO CMI" (#slide-out-right)
   Neutraliza height:48px / line-height:48px / float:left de Materialize .sidenav
   ============================================================================ */
#right-sidebar-nav #slide-out-right {
    width: 330px !important;
    max-width: 92vw !important;
    background: #f8fafc !important;
    padding: 0 0 28px 0 !important;
    overflow-y: auto !important;
    z-index: 1050 !important;
}

#right-sidebar-nav #slide-out-right .cmi-rs-head {
    background: linear-gradient(135deg, #091712, #14532d) !important;
    color: #ffffff !important;
    padding: 18px 18px 16px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px;
}

#right-sidebar-nav #slide-out-right .cmi-rs-close {
    width: 34px !important;
    height: 34px !important;
    line-height: 1 !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 9px !important;
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0;
}

#right-sidebar-nav #slide-out-right .cmi-rs-close:hover {
    background: rgba(255, 255, 255, 0.24) !important;
}

#right-sidebar-nav #slide-out-right .cmi-rs-close i {
    float: none !important;
    margin: 0 !important;
    height: auto !important;
    line-height: 1 !important;
    font-size: 20px !important;
    color: #ffffff !important;
}

#right-sidebar-nav #slide-out-right .cmi-rs-body {
    padding: 16px !important;
}

#right-sidebar-nav #slide-out-right .cmi-rs-sec-lbl {
    font-size: 11px !important;
    font-weight: 800 !important;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: #64748b !important;
    margin: 0 0 9px 0 !important;
    line-height: 1.3 !important;
}

#right-sidebar-nav #slide-out-right .cmi-rs-grid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 9px !important;
    margin-bottom: 18px !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-tile {
    height: auto !important;
    min-height: 82px !important;
    line-height: 1.25 !important;
    padding: 12px 8px !important;
    margin: 0 !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px !important;
    color: #0f172a !important;
    text-align: center !important;
    text-decoration: none !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    transition: transform 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-tile:hover {
    transform: translateY(-2px);
    border-color: #15803d !important;
    background: #f0fdf4 !important;
    box-shadow: 0 6px 14px rgba(21, 128, 61, 0.12);
}

#right-sidebar-nav #slide-out-right a.cmi-rs-tile .cmi-rs-tile-ico {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-tile i.material-icons {
    float: none !important;
    margin: 0 !important;
    height: auto !important;
    line-height: 1 !important;
    font-size: 21px !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-tile .cmi-rs-tile-txt {
    font-size: 11.8px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    line-height: 1.25 !important;
    display: block;
}

#right-sidebar-nav #slide-out-right .cmi-rs-list {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px !important;
    overflow: hidden;
    margin-bottom: 18px !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-link {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    height: auto !important;
    min-height: 41px !important;
    line-height: 1.3 !important;
    padding: 9px 13px !important;
    margin: 0 !important;
    color: #0f172a !important;
    text-decoration: none !important;
    font-size: 12.6px !important;
    font-weight: 600 !important;
    border-bottom: 1px solid #f1f5f9 !important;
    transition: background 0.15s ease;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-link:last-child {
    border-bottom: none !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-link:hover {
    background: #f0fdf4 !important;
    color: #14532d !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-link i.material-icons {
    float: none !important;
    margin: 0 !important;
    height: auto !important;
    line-height: 1 !important;
    font-size: 19px !important;
    flex-shrink: 0;
}

#right-sidebar-nav #slide-out-right .cmi-rs-cta-stack {
    display: flex !important;
    flex-direction: column !important;
    gap: 9px !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-cta {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    height: auto !important;
    min-height: 42px !important;
    line-height: 1.3 !important;
    padding: 10px 12px !important;
    margin: 0 !important;
    border-radius: 10px !important;
    font-size: 12.2px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    text-align: center !important;
    white-space: normal !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-cta i.material-icons {
    float: none !important;
    margin: 0 !important;
    height: auto !important;
    line-height: 1 !important;
    font-size: 18px !important;
    flex-shrink: 0;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-cta.is-amber {
    background: #fef3c7 !important;
    color: #92400e !important;
    border: 1px solid #fcd34d !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-cta.is-amber i.material-icons {
    color: #b45309 !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-cta.is-green {
    background: #15803d !important;
    color: #ffffff !important;
    border: 1px solid #15803d !important;
}

#right-sidebar-nav #slide-out-right a.cmi-rs-cta.is-green i.material-icons {
    color: #ffffff !important;
}

#profile-dropdown,
#notifications-dropdown {
    border-radius: 14px !important;
    box-shadow: 0 18px 42px rgba(15, 23, 42, 0.22) !important;
    border: 1px solid #e2e8f0 !important;
    overflow: hidden;
    min-width: 245px !important;
}

#profile-dropdown li > a {
    display: flex !important;
    align-items: center;
    gap: 10px;
    font-size: 13.5px !important;
    font-weight: 600;
    color: #1e293b !important;
    padding: 11px 16px !important;
}

#profile-dropdown li > a:hover {
    background: #f0fdf4 !important;
    color: #14532d !important;
}

#profile-dropdown li > a i {
    margin: 0 !important;
    font-size: 19px !important;
    color: #15803d !important;
}

/* ============================================================================
   2. EXECUTIVE SIDEBAR (DESKTOP 260px / ICON-RAIL 68px / MÓVIL DRAWER FULL)
   ============================================================================ */
.cmi-mobile-drawer-head,
.cmi-mobile-backdrop {
    display: none;
}

@media (min-width: 993px) {
    .sidenav-main.cmi-sidenav {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 260px !important;
        height: 100vh !important;
        z-index: 1001 !important;
        overflow: hidden !important;
        background: linear-gradient(180deg, #08130f 0%, #0d2018 52%, #08130f 100%) !important;
        border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 6px 0 28px rgba(4, 14, 10, 0.22) !important;
        transform: none !important;
    }

    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) {
        width: 68px !important;
    }

    .sidenav-main.cmi-sidenav .brand-sidebar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: inherit !important;
        height: 64px !important;
        background: rgba(5, 14, 10, 0.98) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: none !important;
        z-index: 1002 !important;
        overflow: hidden !important;
    }

    .sidenav-main.cmi-sidenav ul.sidenav#slide-out {
        position: fixed !important;
        top: 64px !important;
        left: 0 !important;
        width: inherit !important;
        height: calc(100vh - 64px) !important;
        background: transparent !important;
        box-shadow: none !important;
        transform: translateX(0) !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        padding-bottom: 70px !important;
        scrollbar-width: thin;
        scrollbar-color: rgba(134, 239, 172, 0.35) transparent;
    }
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out::-webkit-scrollbar {
        width: 6px;
    }
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out::-webkit-scrollbar-track {
        background: transparent;
    }
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out::-webkit-scrollbar-thumb {
        background: rgba(134, 239, 172, 0.30);
        border-radius: 999px;
    }
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out::-webkit-scrollbar-thumb:hover {
        background: rgba(134, 239, 172, 0.52);
    }

    /* Modo contraído (icon-rail 68px): iconos perfectamente centrados, sin texto recortado */
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .brand-sidebar .logo-wrapper {
        padding: 14px 0 !important;
        justify-content: center !important;
    }
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .cmi-brand-stack,
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .navbar-toggler {
        display: none !important;
    }
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .sidenav li > a {
        padding: 0 !important;
        margin-right: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 0 !important;
    }
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .sidenav li > a > i.material-icons {
        margin: 0 !important;
        float: none !important;
    }
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .sidenav li > a > span {
        display: none !important;
    }
    .sidenav-main.cmi-sidenav.nav-collapsed:not(.nav-expanded) .collapsible-body {
        display: none !important;
    }
}

.sidenav-main.cmi-sidenav .brand-sidebar .logo-wrapper {
    background: transparent !important;
    padding: 14px 40px 14px 14px !important;
    display: flex;
    align-items: center;
    height: 64px;
    box-sizing: border-box;
}

.sidenav-main.cmi-sidenav .brand-sidebar a.brand-logo {
    position: static !important;
    left: auto !important;
    transform: none !important;
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 0 !important;
    color: #ffffff !important;
    min-width: 0;
}

.cmi-brand-img-box {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(134, 239, 172, 0.32);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cmi-brand-img-box img {
    width: 24px !important;
    height: 24px !important;
    object-fit: contain;
    margin: 0 !important;
}

.cmi-brand-stack {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
    min-width: 0;
}

.cmi-brand-stack .logo-text {
    font-size: 14px !important;
    font-weight: 800 !important;
    color: #ffffff !important;
    letter-spacing: -0.01em;
    padding: 0 !important;
    visibility: visible !important;
}

.cmi-brand-sub {
    font-size: 9px;
    font-weight: 700;
    color: #86efac;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidenav-main.cmi-sidenav .brand-sidebar .logo-wrapper a.navbar-toggler {
    right: 12px !important;
    top: 4px !important;
    color: rgba(226, 232, 240, 0.78) !important;
}

.sidenav-main.cmi-sidenav .brand-sidebar .logo-wrapper a.navbar-toggler i {
    font-size: 18px !important;
}

.cmi-side-filter-wrap {
    padding: 10px 12px 6px !important;
    box-sizing: border-box !important;
    width: 100% !important;
}

.cmi-side-filter-box {
    position: relative;
    width: 100%;
    box-sizing: border-box;
}

.cmi-side-filter-input {
    width: 100% !important;
    box-sizing: border-box !important;
    height: 34px !important;
    margin: 0 !important;
    padding: 0 10px 0 32px !important;
    border-radius: 9px !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
    font-size: 12.2px !important;
    display: block !important;
}

.cmi-side-filter-input::placeholder {
    color: rgba(203, 213, 225, 0.65) !important;
}

.cmi-side-filter-box i {
    position: absolute;
    left: 9px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px !important;
    line-height: 1 !important;
    height: auto !important;
    margin: 0 !important;
    float: none !important;
    color: #86efac !important;
    pointer-events: none;
}

.sidenav-main.cmi-sidenav li.cmi-nav-header {
    padding: 13px 14px 5px !important;
    margin-top: 4px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
    font-size: 9.8px !important;
    font-weight: 800 !important;
    letter-spacing: 0.09em !important;
    text-transform: uppercase;
    color: rgba(134, 239, 172, 0.78) !important;
    line-height: 1.2 !important;
    pointer-events: none;
}

.sidenav-main.cmi-sidenav li.cmi-nav-header.is-first {
    border-top: none;
    margin-top: 0;
    padding-top: 10px !important;
}

.sidenav-main.cmi-sidenav .collapsible-header {
    position: relative !important;
}

.sidenav-main.cmi-sidenav .collapsible-header::after {
    content: "expand_more";
    font-family: "Material Icons";
    position: absolute;
    right: 9px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 17px;
    line-height: 1;
    color: rgba(148, 163, 184, 0.80);
    pointer-events: none;
    transition: transform 0.2s ease, color 0.2s ease;
}

.sidenav-main.cmi-sidenav li.active > .collapsible-header::after {
    transform: translateY(-50%) rotate(180deg);
    color: #86efac;
}

.sidenav-main.cmi-sidenav .sidenav li > a {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    color: #e2e8f0 !important;
    font-size: 12.6px !important;
    font-weight: 600 !important;
    border-radius: 0 20px 20px 0 !important;
    margin-right: 8px !important;
    padding: 0 12px 0 14px !important;
    height: 39px !important;
    line-height: 1.25 !important;
    box-sizing: border-box !important;
    transition: all 0.16s ease !important;
    overflow: hidden !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a.collapsible-header {
    padding-right: 28px !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a > i.material-icons {
    color: rgba(148, 163, 184, 0.90) !important;
    font-size: 18px !important;
    width: 20px !important;
    min-width: 20px !important;
    text-align: center !important;
    float: none !important;
    flex-shrink: 0 !important;
    margin: 0 !important;
    line-height: 1 !important;
    height: auto !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a > span.menu-title,
.sidenav-main.cmi-sidenav .sidenav li > a > span:not(.cmi-nav-badge) {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    line-height: 1.25 !important;
    display: block !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a:hover > i.material-icons {
    color: #86efac !important;
}

.sidenav-main.cmi-sidenav .sidenav li.active > a,
.sidenav-main.cmi-sidenav .sidenav li > a.active {
    background: linear-gradient(90deg, rgba(110, 176, 79, 0.30) 0%, rgba(22, 163, 74, 0.10) 100%) !important;
    color: #ffffff !important;
    box-shadow: inset 3px 0 0 #6eb04f !important;
}

.sidenav-main.cmi-sidenav .sidenav li.active > a > i.material-icons,
.sidenav-main.cmi-sidenav .sidenav li > a.active > i.material-icons {
    color: #86efac !important;
}

.sidenav-main.cmi-sidenav .sidenav .collapsible-body {
    background: rgba(0, 0, 0, 0.24) !important;
    padding: 3px 0 !important;
}

.sidenav-main.cmi-sidenav .sidenav .collapsible-body li a {
    padding: 0 12px 0 34px !important;
    gap: 8px !important;
    font-size: 12.1px !important;
    font-weight: 500 !important;
    height: 35px !important;
    line-height: 1.25 !important;
}

.sidenav-main.cmi-sidenav .sidenav .collapsible-body li a i.material-icons {
    font-size: 15px !important;
    width: 18px !important;
    min-width: 18px !important;
    line-height: 1 !important;
    height: auto !important;
    margin: 0 !important;
}

.cmi-nav-badge {
    position: static !important;
    right: auto !important;
    top: auto !important;
    flex-shrink: 0 !important;
    margin-left: 2px !important;
    background: rgba(110, 176, 79, 0.28);
    color: #bbf7d0;
    border: 1px solid rgba(134, 239, 172, 0.44);
    font-size: 9px;
    font-weight: 800;
    padding: 1px 6px;
    border-radius: 999px;
    line-height: 15px;
    white-space: nowrap;
}

.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-side-filter-wrap,
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-nav-header,
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-brand-sub,
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-nav-badge,
.sidenav-main.nav-collapsed:not(.nav-expanded) .collapsible-header::after {
    display: none !important;
}

/* ============================================================================
   3. MODERN BREADCRUMBS & FOOTER
   ============================================================================ */
#breadcrumbs-wrapper.cmi-breadcrumbs-bar {
    background: transparent !important;
    padding: 16px 0 8px !important;
    margin-bottom: 4px;
}

.cmi-bc-inner {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 11px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
}

.cmi-bc-left {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    min-width: 0;
}

.cmi-bc-title {
    margin: 0 !important;
    font-size: 15px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding-right: 14px;
    border-right: 1px solid #e2e8f0;
}

.cmi-bc-title::before {
    content: "";
    width: 4px;
    height: 18px;
    border-radius: 4px;
    background: linear-gradient(180deg, #6eb04f, #15803d);
    display: inline-block;
}

#breadcrumbs-wrapper ol.breadcrumbs {
    margin: 0 !important;
    padding: 0 !important;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    list-style: none;
}

#breadcrumbs-wrapper ol.breadcrumbs li {
    font-size: 12.5px !important;
    font-weight: 600;
    color: #64748b !important;
    display: inline-flex;
    align-items: center;
}

#breadcrumbs-wrapper ol.breadcrumbs li + li::before {
    content: "›" !important;
    color: #94a3b8 !important;
    margin-right: 6px;
    font-size: 15px;
    font-weight: 700;
    font-family: inherit !important;
}

#breadcrumbs-wrapper ol.breadcrumbs li a {
    color: #15803d !important;
    text-decoration: none;
}

#breadcrumbs-wrapper ol.breadcrumbs li a:hover { text-decoration: underline; }
#breadcrumbs-wrapper ol.breadcrumbs li.active { color: #0f172a !important; font-weight: 700; }

.cmi-bc-dropdown-btn {
    display: inline-flex !important;
    align-items: center;
    gap: 5px;
    background: #f0fdf4 !important;
    color: #166534 !important;
    border: 1px solid #bbf7d0 !important;
    border-radius: 9px !important;
    padding: 5px 12px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    height: auto !important;
    line-height: 1.3 !important;
    box-shadow: none !important;
    text-transform: none !important;
}

.cmi-bc-dropdown-btn:hover { background: #dcfce7 !important; }

footer.page-footer.cmi-footer {
    background: #ffffff !important;
    background-image: none !important;
    border-top: 1px solid #e2e8f0 !important;
    box-shadow: none !important;
    color: #475569 !important;
    padding-top: 0 !important;
}

footer.page-footer.cmi-footer .footer-copyright {
    background: transparent !important;
    color: #475569 !important;
    font-size: 12.5px;
    font-weight: 500;
    padding: 12px 0;
}

footer.page-footer.cmi-footer a { color: #15803d !important; font-weight: 700; }

/* ============================================================================
   4. GARANTÍA GLOBAL DE CONTRASTE Y ALINEACIÓN EN BOTONES (TODO EL BACKEND)
   ============================================================================ */
#main .btn,
#main .btn-small,
#main .btn-large,
#main button.btn,
#main a.btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    height: auto !important;
    min-height: 36px !important;
    line-height: 1.28 !important;
    padding: 8px 15px !important;
    border-radius: 10px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-transform: none !important;
    letter-spacing: 0.01em !important;
    white-space: nowrap !important;
    overflow: visible !important;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.12);
    color: #ffffff !important;
}

#main .btn-small {
    min-height: 34px !important;
    padding: 6px 12px !important;
    font-size: 12.2px !important;
}

#main .btn i.material-icons,
#main .btn-small i.material-icons,
#main .btn-large i.material-icons {
    float: none !important;
    margin: 0 !important;
    font-size: 17px !important;
    line-height: 1 !important;
    height: auto !important;
    color: inherit !important;
}

/* Utilidades de compatibilidad Bootstrap -> Materialize para contraste garantizado */
#main .text-white { color: #ffffff !important; }
#main .text-black { color: #0f172a !important; }

/* Botones oscuros/coloreados SIEMPRE texto e ícono blanco */
#main .btn.green,
#main .btn.green.darken-1,
#main .btn.green.darken-2,
#main .btn.green.darken-3,
#main .btn.green.darken-4,
#main .btn.blue,
#main .btn.indigo,
#main .btn.teal,
#main .btn.cyan,
#main .btn.purple,
#main .btn.deep-purple,
#main .btn.blue-grey,
#main .btn.red,
#main .btn.pink,
#main .btn.brown,
#main .btn.black,
#main .btn.grey.darken-2,
#main .btn.grey.darken-3,
#main .btn.grey.darken-4,
#main .btn.orange.darken-3,
#main .btn.orange.darken-4,
#main .btn.white-text,
#main .btn-small.green,
#main .btn-small.blue,
#main .btn-small.blue-grey,
#main .btn-small.deep-purple,
#main .btn-small.purple,
#main .btn-small.red,
#main .btn-small.teal,
#main .btn-small.indigo,
#main .btn-small.grey.darken-2,
#main .btn-small.grey.darken-3,
#main .btn-small.grey.darken-4,
#main .btn-small.white-text,
#main .btn:not(.white):not(.amber):not(.yellow):not(.lime):not(.black-text) {
    color: #ffffff !important;
}

/* Botón por defecto sin color explícito -> verde corporativo */
#main .btn:not([class*="red"]):not([class*="blue"]):not([class*="amber"]):not([class*="yellow"]):not([class*="orange"]):not([class*="purple"]):not([class*="grey"]):not([class*="white"]):not([class*="teal"]):not([class*="indigo"]):not([class*="cyan"]):not([class*="pink"]):not([class*="brown"]):not([class*="black"]):not(.cmi-btn-cancel):not(.cmi-btn-danger) {
    background-color: #15803d !important;
    color: #ffffff !important;
}

/* Botones claros / ámbar claro / grises claros -> texto oscuro de alto contraste WCAG AAA */
#main .btn.amber:not(.darken-3):not(.darken-4),
#main .btn.yellow,
#main .btn.lime,
#main .btn.white,
#main .btn.grey.lighten-2,
#main .btn.grey.lighten-3,
#main .btn.grey.lighten-4,
#main .btn.grey.lighten-5,
#main .btn.black-text,
#main .btn-small.amber:not(.darken-3):not(.darken-4),
#main .btn-small.yellow,
#main .btn-small.lime,
#main .btn-small.white,
#main .btn-small.grey.lighten-2,
#main .btn-small.grey.lighten-3,
#main .btn-small.grey.lighten-4,
#main .btn-small.grey.lighten-5,
#main .btn-small.black-text {
    color: #0f172a !important;
}

/* Ámbar oscuro con texto blanco -> oscurecer fondo para contraste WCAG AA (>5.0:1) */
#main .btn.amber.darken-3.white-text,
#main .btn-small.amber.darken-3.white-text,
#main .btn.amber.darken-4.white-text,
#main .btn-small.amber.darken-4.white-text {
    background-color: #b45309 !important;
    color: #ffffff !important;
}

#main .btn-flat {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    height: auto !important;
    min-height: 36px !important;
    line-height: 1.28 !important;
    padding: 7px 13px !important;
    border-radius: 9px !important;
    font-weight: 700 !important;
    text-transform: none !important;
    color: #1e293b !important;
}

/* ============================================================================
   5. MODERNIZACIÓN UNIVERSAL DE TODOS LOS MÓDULOS LEGACY Y ACTUALES
   ============================================================================ */
#main .card,
#main .card-panel {
    border-radius: 14px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05) !important;
    background: #ffffff;
}

#main .card .card-content {
    padding: 20px 22px;
}

#main .users-list-wrapper fieldset,
#main #basic-form fieldset,
#main form fieldset {
    border: 1px solid #e2e8f0 !important;
    border-radius: 13px !important;
    padding: 18px 20px 12px !important;
    margin-bottom: 20px !important;
    background: #fbfdfc !important;
}

#main form fieldset legend {
    border: none !important;
    padding: 0 8px !important;
}

#main form fieldset legend h6,
#main form fieldset legend h5 {
    margin: 0 !important;
    font-size: 0.95rem !important;
    font-weight: 800 !important;
    color: #14532d !important;
    background: #ecfdf5 !important;
    border: 1px solid #bbf7d0 !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
    display: inline-block;
}

/* Tablas DataTables Universales (Moderniza los 60+ módulos de golpe) */
#main .dataTables_wrapper {
    font-size: 13.2px;
    color: #1e293b;
}

#main .dataTables_wrapper .dt-buttons {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 6px !important;
    margin-bottom: 14px !important;
    float: left;
}

#main .dataTables_wrapper .dt-buttons .dt-button,
#main .dataTables_wrapper .dt-buttons button.dt-button,
#main .dataTables_wrapper .dt-buttons a.dt-button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    background: #ffffff !important;
    background-image: none !important;
    border: 1px solid #cbd5e1 !important;
    color: #1e293b !important;
    border-radius: 9px !important;
    padding: 6px 12px !important;
    margin: 0 !important;
    font-size: 12.2px !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06) !important;
    text-decoration: none !important;
    transition: all 0.15s ease !important;
    cursor: pointer;
}

#main .dataTables_wrapper .dt-buttons .dt-button i.material-icons {
    font-size: 16px !important;
    line-height: 1 !important;
    width: 1em !important;
    max-width: 1.2em !important;
    overflow: hidden !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    color: inherit !important;
}

/* Protección global contra espaciado ancho en íconos Material Icons dentro de cualquier botón o badge */
#main i.material-icons,
#breadcrumbs-wrapper i.material-icons,
#header i.material-icons,
.sidenav-main i.material-icons {
    max-width: 1.35em;
    overflow: hidden;
    vertical-align: middle;
}

#main .dataTables_wrapper .dt-buttons .dt-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12) !important;
}

/* Botones estandarizados por función semántica (especificidad superior (1,4,1) para ganar SIEMPRE al estilo blanco base) */
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-create,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-create,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-create {
    background: #15803d !important;
    background-color: #15803d !important;
    border-color: #15803d !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-create:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-create:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-create:hover {
    background: #166534 !important;
    background-color: #166534 !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-pdf,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-pdf,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-pdf {
    background: #dc2626 !important;
    background-color: #dc2626 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-pdf:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-pdf:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-pdf:hover {
    background: #b91c1c !important;
    background-color: #b91c1c !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-excel,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-excel,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-excel {
    background: #166534 !important;
    background-color: #166534 !important;
    border-color: #166534 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-excel:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-excel:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-excel:hover {
    background: #14532d !important;
    background-color: #14532d !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-csv,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-csv,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-csv {
    background: #0f766e !important;
    background-color: #0f766e !important;
    border-color: #0f766e !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-csv:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-csv:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-csv:hover {
    background: #115e59 !important;
    background-color: #115e59 !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-import,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-import,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-import {
    background: #1d4ed8 !important;
    background-color: #1d4ed8 !important;
    border-color: #1d4ed8 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-import:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-import:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-import:hover {
    background: #1e40af !important;
    background-color: #1e40af !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-print,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-print,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-print {
    background: #334155 !important;
    background-color: #334155 !important;
    border-color: #334155 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-print:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-print:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-print:hover {
    background: #1e293b !important;
    background-color: #1e293b !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-copy,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-copy,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-copy {
    background: #4338ca !important;
    background-color: #4338ca !important;
    border-color: #4338ca !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-copy:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-copy:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-copy:hover {
    background: #3730a3 !important;
    background-color: #3730a3 !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-reload,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-reload,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-reload {
    background: #0284c7 !important;
    background-color: #0284c7 !important;
    border-color: #0284c7 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-reload:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-reload:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-reload:hover {
    background: #0369a1 !important;
    background-color: #0369a1 !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-trash,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-trash,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-trash {
    background: #b45309 !important;
    background-color: #b45309 !important;
    border-color: #b45309 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-trash:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-trash:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-trash:hover {
    background: #92400e !important;
    background-color: #92400e !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-clear,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-clear,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-clear {
    background: #475569 !important;
    background-color: #475569 !important;
    border-color: #475569 !important;
    color: #ffffff !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-clear:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-clear:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-clear:hover {
    background: #334155 !important;
    background-color: #334155 !important;
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-create *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-pdf *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-excel *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-csv *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-import *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-print *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-copy *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-reload *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-trash *,
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-clear * {
    color: #ffffff !important;
}

#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-neutral,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-neutral,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-neutral {
    background: #f8fafc !important;
    background-color: #f8fafc !important;
    border-color: #cbd5e1 !important;
    color: #0f172a !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-neutral * {
    color: #0f172a !important;
}
#main .dataTables_wrapper .dt-buttons .dt-button.cmi-dtb-neutral:hover,
#main .dataTables_wrapper .dt-buttons button.dt-button.cmi-dtb-neutral:hover,
#main .dataTables_wrapper .dt-buttons a.dt-button.cmi-dtb-neutral:hover {
    background: #e2e8f0 !important;
    background-color: #e2e8f0 !important;
    color: #0f172a !important;
}

/* Auto-Hero Moderno para TODOS los módulos legacy que no tienen .cmi-bo-hero */
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-inner {
    background: linear-gradient(135deg, #0b1c15 0%, #14532d 58%, #166534 100%) !important;
    border: 1px solid rgba(134, 239, 172, 0.25) !important;
    border-left: 5px solid #6eb04f !important;
    padding: 16px 20px !important;
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14) !important;
}
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-title {
    color: #ffffff !important;
    font-size: 1.18rem !important;
    border-right-color: rgba(255, 255, 255, 0.20) !important;
}
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-title::before {
    background: #86efac !important;
}
#breadcrumbs-wrapper.cmi-legacy-upgraded ol.breadcrumbs li,
#breadcrumbs-wrapper.cmi-legacy-upgraded ol.breadcrumbs li.active {
    color: #e2e8f0 !important;
}
#breadcrumbs-wrapper.cmi-legacy-upgraded ol.breadcrumbs li a {
    color: #86efac !important;
}
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-dropdown-btn {
    background: rgba(255, 255, 255, 0.14) !important;
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.28) !important;
}
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-dropdown-btn *,
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-quick-btn,
#breadcrumbs-wrapper.cmi-legacy-upgraded .cmi-bc-quick-btn * {
    color: #ffffff !important;
}
.cmi-bc-quick-wrap {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.cmi-bc-quick-btn {
    display: inline-flex !important;
    align-items: center;
    gap: 5px;
    padding: 6px 13px !important;
    border-radius: 9px !important;
    font-size: 12.2px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    line-height: 1.25 !important;
    background: #22c55e !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.24) !important;
    transition: transform 0.14s ease, filter 0.14s ease;
}
.cmi-bc-quick-btn:hover { transform: translateY(-1px); filter: brightness(1.06); }
.cmi-bc-quick-btn.is-amber { background: #d97706 !important; }
.cmi-bc-quick-btn i { font-size: 16px !important; line-height: 1 !important; }

/* Blindaje universal de contraste para botones/headers oscuros fuera de .btn */
#main .btn *,
#main .btn-small *,
#main .btn-large * {
    color: inherit !important;
}
#main .inv-sec-badge,
#main .inv-mini-btn,
#main .inv-mini-btn *,
#main .inv-edit-tbl thead th,
#main .inv-edit-tbl th {
    color: #ffffff !important;
}

/* ============================================================================
   5B. MODERNIZACIÓN EJECUTIVA UNIVERSAL DE TODAS LAS VISTAS SHOW (EXPEDIENTES)
   ============================================================================ */
#breadcrumbs-wrapper.cmi-legacy-upgraded ol.breadcrumbs li a.black-text,
#breadcrumbs-wrapper.cmi-legacy-upgraded ol.breadcrumbs li a[style*="black"] {
    color: #86efac !important;
}

#main .section.users-view {
    padding-top: 6px !important;
}

/* Tarjeta superior de resumen del registro */
#main .section.users-view > .card-panel {
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
    border: 1px solid #e2e8f0 !important;
    border-left: 5px solid #15803d !important;
    border-radius: 16px !important;
    padding: 18px 22px !important;
    margin: 0 0 18px 0 !important;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06) !important;
}

#main .section.users-view > .card-panel .row {
    margin-bottom: 0 !important;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}

#main .section.users-view > .card-panel .row > .col {
    float: none !important;
    padding: 0 !important;
}

#main .section.users-view > .card-panel .col.m7 {
    flex: 1 1 320px;
    width: auto !important;
}

#main .section.users-view > .card-panel .col.m5 {
    flex: 0 0 auto;
    width: auto !important;
}

#main .section.users-view .media {
    display: flex !important;
    align-items: center !important;
    gap: 16px !important;
}

#main .section.users-view .media .avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 72px;
    height: 72px;
    border-radius: 15px;
    overflow: hidden;
    background: #ecfdf5;
    border: 2px solid #bbf7d0;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(21, 128, 61, 0.12);
}

#main .section.users-view .media .avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

#main .section.users-view .media-body {
    min-width: 0;
}

#main .section.users-view .media-heading {
    margin: 0 0 6px 0 !important;
    font-size: 1.25rem !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    line-height: 1.25 !important;
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 8px;
}

#main .section.users-view .users-view-name {
    color: #0f172a !important;
    font-weight: 800 !important;
}

#main .section.users-view .users-view-username {
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    color: #64748b !important;
}

#main .section.users-view .cmi-show-id-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 999px;
    background: #ecfdf5;
    border: 1px solid #bbf7d0;
    color: #166534 !important;
    font-size: 11.8px;
    font-weight: 800;
}

#main .section.users-view .quick-action-btns {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
    padding-top: 0 !important;
}

/* Grid ejecutivo 2 columnas para fichas Show (elimina el 75% vacío de .col.m3) */
.cmi-show-dossier-grid {
    display: grid;
    grid-template-columns: 320px minmax(0, 1fr);
    gap: 18px;
    align-items: start;
}

@media (max-width: 960px) {
    .cmi-show-dossier-grid {
        grid-template-columns: 1fr;
    }
}

.cmi-show-dossier-grid > .card {
    margin: 0 !important;
    border-radius: 15px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05) !important;
    overflow: hidden;
}

.cmi-show-dossier-grid > .card .card-content {
    padding: 20px 22px !important;
}

.cmi-show-dossier-grid > .card .row {
    margin-bottom: 0 !important;
}

.cmi-show-dossier-grid > .card .col.m3,
.cmi-show-dossier-grid > .card .col.s12 {
    width: 100% !important;
    float: none !important;
    padding: 0 !important;
}

.cmi-show-section-hdr {
    display: flex !important;
    align-items: center !important;
    gap: 9px !important;
    margin: 0 0 14px 0 !important;
    padding-bottom: 11px !important;
    border-bottom: 1px solid #f1f5f9 !important;
    font-size: 0.98rem !important;
    font-weight: 800 !important;
    color: #0f291e !important;
}

.cmi-show-section-hdr i.material-icons {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: #ecfdf5;
    color: #15803d !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px !important;
    flex-shrink: 0;
}

/* Tablas de ficha ejecutiva (limpias, alto contraste y sin bordes duros) */
#main .section.users-view table.striped,
#main .cmi-show-card table.striped {
    width: 100% !important;
    border-collapse: collapse !important;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    overflow: hidden;
}

#main .section.users-view table.striped tbody tr,
#main .cmi-show-card table.striped tbody tr {
    border-bottom: 1px solid #f1f5f9 !important;
}

#main .section.users-view table.striped tbody tr:nth-child(odd),
#main .cmi-show-card table.striped tbody tr:nth-child(odd) {
    background-color: #f8fafc !important;
}

#main .section.users-view table.striped tbody tr:nth-child(even),
#main .cmi-show-card table.striped tbody tr:nth-child(even) {
    background-color: #ffffff !important;
}

#main .section.users-view table.striped tbody td,
#main .cmi-show-card table.striped tbody td {
    padding: 11px 14px !important;
    font-size: 13.2px !important;
    color: #0f172a !important;
    vertical-align: middle !important;
    word-break: break-word;
}

#main .section.users-view table.striped tbody td:first-child,
#main .cmi-show-card table.striped tbody td:first-child {
    width: 34%;
    font-weight: 700 !important;
    color: #475569 !important;
    background: rgba(241, 245, 249, 0.55);
}

#main .section.users-view table.striped tbody td img,
#main .cmi-show-card table.striped tbody td img {
    border-radius: 10px !important;
    border: 1px solid #e2e8f0;
    padding: 3px;
    background: #fff;
    max-width: 180px;
    height: auto !important;
    max-height: 110px;
    object-fit: contain;
}

#main .section.users-view iframe {
    max-width: 100% !important;
    border-radius: 12px;
    border: 1px solid #cbd5e1 !important;
}

#main .section.users-view .users-view-status.chip {
    background: #dcfce7 !important;
    color: #166534 !important;
    border: 1px solid #86efac !important;
    font-weight: 800 !important;
    font-size: 11.8px !important;
    height: 26px !important;
    line-height: 24px !important;
    padding: 0 11px !important;
    margin: 0 !important;
}

@media print {
    #header, .sidenav-main, #right-sidebar-nav, footer,
    #breadcrumbs-wrapper, .quick-action-btns, .cmi-bc-quick-wrap {
        display: none !important;
    }
    #main { padding-left: 0 !important; }
    .cmi-show-dossier-grid { grid-template-columns: 1fr !important; }
}

/* DataTables Filter & Pagination */
#main .dataTables_filter {
    margin-bottom: 14px !important;
}
#main .dataTables_filter label {
    color: #334155 !important;
    font-weight: 700;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
#main .dataTables_filter input {
    border: 1px solid #cbd5e1 !important;
    border-radius: 9px !important;
    padding: 0 12px !important;
    height: 36px !important;
    background: #f8fafc !important;
    color: #0f172a !important;
    box-shadow: none !important;
    margin: 0 !important;
    width: 230px !important;
    font-size: 13px !important;
}
#main .dataTables_filter input:focus {
    border-color: #15803d !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.12) !important;
}

#main table.dataTable {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px !important;
    overflow: hidden;
    margin-top: 8px !important;
    margin-bottom: 14px !important;
    width: 100% !important;
}

#main table.dataTable thead th,
#main table.dataTable thead tr th {
    background: linear-gradient(180deg, #166534 0%, #14532d 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    font-size: 11.8px !important;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 12px 10px !important;
    border-bottom: none !important;
    vertical-align: middle !important;
}

#main table.dataTable tbody td {
    color: #1e293b !important;
    background-color: #ffffff;
    padding: 10px 11px !important;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
    font-size: 13px !important;
}

#main table.dataTable tbody tr:nth-child(even) td { background-color: #f8fafc; }
#main table.dataTable tbody tr:hover td { background-color: #f0fdf4 !important; }

#main .dataTables_info {
    color: #475569 !important;
    font-size: 12.5px !important;
    font-weight: 600;
    padding-top: 10px !important;
}

#main .dataTables_paginate {
    padding-top: 8px !important;
}

#main .dataTables_paginate .paginate_button {
    border-radius: 8px !important;
    border: 1px solid #e2e8f0 !important;
    background: #ffffff !important;
    color: #1e293b !important;
    padding: 5px 11px !important;
    margin: 0 2px !important;
    font-weight: 700 !important;
    font-size: 12.2px !important;
}

#main .dataTables_paginate .paginate_button.current,
#main .dataTables_paginate .paginate_button:hover:not(.disabled) {
    background: #15803d !important;
    background-image: none !important;
    border-color: #15803d !important;
    color: #ffffff !important;
}

#main .dataTables_paginate .paginate_button.disabled {
    opacity: 0.45 !important;
    cursor: not-allowed !important;
}

/* Botones de acción en filas de TODAS las tablas (.divAcciones y .cmi-tbl-actions unificados) */
#main .divAcciones,
#main .cmi-tbl-actions {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    flex-wrap: nowrap;
}

#main .divAcciones a.dt-button,
#main .divAcciones button.dt-button,
#main .divAcciones a,
#main .divAcciones button,
#main .cmi-tbl-actions .cmi-act-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 4px !important;
    min-width: 31px !important;
    min-height: 31px !important;
    height: 31px !important;
    padding: 4px 9px !important;
    margin: 0 !important;
    border-radius: 8px !important;
    font-size: 11.8px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    line-height: 1.2 !important;
    background-image: none !important;
    box-shadow: none !important;
    transition: all 0.14s ease !important;
    cursor: pointer;
}

#main .divAcciones .cmi-row-view,
#main .cmi-tbl-actions .cmi-act-view {
    background: #ecfdf5 !important;
    border: 1px solid #a7f3d0 !important;
    color: #166534 !important;
}
#main .divAcciones .cmi-row-view:hover,
#main .cmi-tbl-actions .cmi-act-view:hover {
    background: #15803d !important;
    border-color: #15803d !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-edit,
#main .cmi-tbl-actions .cmi-act-edit {
    background: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
    color: #1d4ed8 !important;
}
#main .divAcciones .cmi-row-edit:hover,
#main .cmi-tbl-actions .cmi-act-edit:hover {
    background: #1d4ed8 !important;
    border-color: #1d4ed8 !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-info,
#main .cmi-tbl-actions .cmi-act-card {
    background: #e0f2fe !important;
    border: 1px solid #bae6fd !important;
    color: #0369a1 !important;
}
#main .divAcciones .cmi-row-info:hover,
#main .cmi-tbl-actions .cmi-act-card:hover {
    background: #0284c7 !important;
    border-color: #0284c7 !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-purple,
#main .cmi-tbl-actions .cmi-act-role {
    background: #f3e8ff !important;
    border: 1px solid #ddd6fe !important;
    color: #6d28d9 !important;
}
#main .divAcciones .cmi-row-purple:hover,
#main .cmi-tbl-actions .cmi-act-role:hover {
    background: #6d28d9 !important;
    border-color: #6d28d9 !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-print {
    background: #f1f5f9 !important;
    border: 1px solid #cbd5e1 !important;
    color: #334155 !important;
}
#main .divAcciones .cmi-row-print:hover {
    background: #1e293b !important;
    border-color: #1e293b !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-amber {
    background: #fef3c7 !important;
    border: 1px solid #fde68a !important;
    color: #92400e !important;
}
#main .divAcciones .cmi-row-amber:hover {
    background: #d97706 !important;
    border-color: #d97706 !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-muted {
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    color: #94a3b8 !important;
    cursor: default;
}

#main .divAcciones .cmi-row-del,
#main .divAcciones .botonEliminar,
#main .cmi-tbl-actions .cmi-act-del {
    background: #fef2f2 !important;
    border: 1px solid #fecaca !important;
    color: #b91c1c !important;
}
#main .divAcciones .cmi-row-del:hover,
#main .divAcciones .botonEliminar:hover,
#main .cmi-tbl-actions .cmi-act-del:hover {
    background: #dc2626 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
}

#main .divAcciones .cmi-row-restore,
#main .divAcciones .botonRestaurar,
#main .cmi-tbl-actions .cmi-act-restore {
    background: #15803d !important;
    border: 1px solid #15803d !important;
    color: #ffffff !important;
    padding: 4px 11px !important;
}
#main .divAcciones .cmi-row-restore:hover,
#main .divAcciones .botonRestaurar:hover,
#main .cmi-tbl-actions .cmi-act-restore:hover {
    background: #166534 !important;
    border-color: #166534 !important;
    color: #ffffff !important;
}

#main .divAcciones a i.material-icons,
#main .divAcciones button i.material-icons,
#main .cmi-tbl-actions .cmi-act-btn i.material-icons {
    font-size: 16px !important;
    line-height: 1 !important;
    color: inherit !important;
}
#main .divAcciones a:hover *,
#main .divAcciones button:hover *,
#main .cmi-tbl-actions .cmi-act-btn:hover * {
    color: inherit !important;
}

/* Dropdown de Colvis / PageLength en DataTables */
div.dt-button-collection {
    border-radius: 12px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 14px 36px rgba(15, 23, 42, 0.18) !important;
    padding: 6px !important;
    background: #ffffff !important;
}

div.dt-button-collection .dt-button {
    border-radius: 8px !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    background: #ffffff !important;
    border: none !important;
    text-align: left !important;
}

div.dt-button-collection .dt-button.active {
    background: #ecfdf5 !important;
    color: #166534 !important;
    font-weight: 800 !important;
}

/* ============================================================================
   6. DISEÑO RESPONSIVO MÓVIL Y TABLET (<= 992px) — DRAWER EJECUTIVO NÍTIDO
   ============================================================================ */
@media (max-width: 992px) {
    body.cmi-mobile-nav-open {
        overflow: hidden !important;
    }

    /* Topbar limpio y proporcionado en móvil/tablet */
    #header .navbar,
    #header .navbar-fixed,
    #header .navbar-main {
        height: 60px !important;
        line-height: 60px !important;
    }

    #header .navbar-main .nav-wrapper {
        padding: 0 10px !important;
        height: 60px !important;
        gap: 8px !important;
    }

    .cmi-top-mobile-left {
        display: inline-flex !important;
    }

    .cmi-top-quick-actions,
    .cmi-top-kbd,
    .cmi-profile-name-chip {
        display: none !important;
    }

    .cmi-top-search-wrap {
        flex: 1 1 auto !important;
        max-width: none !important;
        min-width: 0 !important;
        margin: 0 !important;
    }

    .cmi-top-search-box {
        height: 38px !important;
        padding: 0 10px !important;
    }

    .cmi-top-search-box input {
        font-size: 13px !important;
        height: 34px !important;
    }

    #header ul.navbar-list {
        flex-shrink: 0 !important;
        gap: 2px !important;
    }

    #header ul.navbar-list > li > a {
        min-width: 36px !important;
        height: 36px !important;
        padding: 0 6px !important;
    }

    #header ul.navbar-list .profile-button {
        padding: 0 4px !important;
    }

    /* Ocultar brand-sidebar fijo de escritorio para que NUNCA tape el topbar ni el botón hamburguesa */
    .sidenav-main.cmi-sidenav {
        position: static !important;
        width: 0 !important;
        height: 0 !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        overflow: visible !important;
    }

    .sidenav-main.cmi-sidenav .brand-sidebar,
    .sidenav-main.cmi-sidenav .btn-sidenav-toggle,
    .drag-target {
        display: none !important;
    }

    /* Drawer lateral móvil con fondo oscuro real, contraste alto, scroll táctil y animación suave */
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: min(300px, 86vw) !important;
        max-width: 300px !important;
        height: 100vh !important;
        height: 100dvh !important;
        margin: 0 !important;
        padding: 0 0 90px 0 !important;
        background: linear-gradient(180deg, #08130f 0%, #0d2018 55%, #08130f 100%) !important;
        border-right: 1px solid rgba(134, 239, 172, 0.22) !important;
        box-shadow: 12px 0 40px rgba(0, 0, 0, 0.50) !important;
        z-index: 1050 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        transform: translateX(-110%) !important;
        visibility: hidden !important;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.26s ease !important;
    }

    body.cmi-mobile-nav-open .sidenav-main.cmi-sidenav ul.sidenav#slide-out {
        transform: translateX(0) !important;
        visibility: visible !important;
    }

    /* Encabezado propio del drawer móvil con logo y botón cerrar */
    .cmi-mobile-drawer-head {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 14px !important;
        background: rgba(4, 12, 9, 0.98) !important;
        border-bottom: 1px solid rgba(134, 239, 172, 0.16);
        position: sticky;
        top: 0;
        z-index: 5;
        line-height: 1.2 !important;
    }

    .cmi-mobile-drawer-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .cmi-mobile-drawer-close {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        padding: 0;
    }

    .cmi-mobile-drawer-close:hover {
        background: rgba(239, 68, 68, 0.35);
    }

    .cmi-mobile-drawer-close i {
        font-size: 20px !important;
        line-height: 1 !important;
        color: #ffffff !important;
    }

    /* Garantizar textos, headers y flechas siempre visibles dentro del drawer móvil */
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out li > a {
        display: flex !important;
        align-items: center !important;
        padding-left: 15px !important;
        padding-right: 34px !important;
        margin-right: 8px !important;
        height: 44px !important;
        line-height: 44px !important;
        font-size: 13.5px !important;
        color: #f1f5f9 !important;
    }

    .sidenav-main.cmi-sidenav ul.sidenav#slide-out li > a > span,
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out .menu-title {
        display: inline-block !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sidenav-main.cmi-sidenav ul.sidenav#slide-out .collapsible-body li a {
        padding-left: 40px !important;
        height: 40px !important;
        line-height: 40px !important;
        font-size: 13px !important;
    }

    .sidenav-main.cmi-sidenav ul.sidenav#slide-out .cmi-nav-header,
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out .cmi-side-filter-wrap,
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out .cmi-nav-badge,
    .sidenav-main.cmi-sidenav ul.sidenav#slide-out .collapsible-header::after {
        display: block !important;
    }

    /* Backdrop oscuro táctil */
    .cmi-mobile-backdrop {
        display: block !important;
        position: fixed;
        inset: 0;
        background: rgba(2, 8, 5, 0.62);
        backdrop-filter: blur(2px);
        z-index: 1040;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.24s ease;
    }

    body.cmi-mobile-nav-open .cmi-mobile-backdrop {
        opacity: 1;
        pointer-events: auto;
    }

    /* Contenido principal y footer sin padding izquierdo fantasma */
    #main,
    #main.main-full,
    .nav-lock ~ footer,
    footer.page-footer.cmi-footer {
        padding-left: 0 !important;
    }

    #main > .row > .col > .container {
        width: 100% !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
    }

    .cmi-bc-title {
        border-right: none;
        padding-right: 0;
    }

    /* DataTables y barras de herramientas 100% adaptables en móvil */
    #main .dataTables_wrapper .dt-buttons {
        float: none !important;
        width: 100% !important;
        justify-content: flex-start !important;
    }

    #main .dataTables_filter {
        float: none !important;
        text-align: left !important;
        width: 100% !important;
    }

    #main .dataTables_filter label {
        width: 100% !important;
        display: flex !important;
    }

    #main .dataTables_filter input {
        width: 100% !important;
        flex: 1 1 auto !important;
    }

    #main .responsive-table,
    #main .cmi-table-wrap {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
}

@media (max-width: 520px) {
    .cmi-mobile-brand {
        display: none !important;
    }
    .cmi-top-search-results {
        position: fixed !important;
        top: 62px !important;
        left: 10px !important;
        right: 10px !important;
        max-height: 70vh !important;
    }
    .cmi-bc-inner {
        padding: 10px 12px !important;
    }
}
</style>
