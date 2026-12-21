<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ============================================================================
   CMI BACKOFFICE EXECUTIVE SHELL (SIDEBAR + TOPBAR + BREADCRUMBS + FOOTER)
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

/* Remove harsh legacy black top strip behind content */
#main .content-wrapper-before {
    background: linear-gradient(180deg, rgba(15, 39, 30, 0.06) 0%, rgba(244, 247, 246, 0) 100%) !important;
    height: 110px !important;
    top: 64px !important;
}

#main > .row > .col > .container {
    width: 97% !important;
    max-width: 1520px !important;
    padding-bottom: 28px;
}

/* ---------------- EXECUTIVE TOPBAR ---------------- */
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
    padding: 0 18px 0 22px;
    height: 64px;
}

/* Quick Smart Search inside Topbar */
.cmi-top-search-wrap {
    position: relative;
    flex: 1 1 340px;
    max-width: 440px;
    margin-right: 14px;
}

.cmi-top-search-box {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 11px;
    padding: 0 12px;
    height: 40px;
    transition: all 0.2s ease;
}

.cmi-top-search-box:focus-within {
    background: rgba(255, 255, 255, 0.16);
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
    color: rgba(226, 232, 240, 0.72) !important;
}

.cmi-top-kbd {
    font-size: 10.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.72);
    background: rgba(255, 255, 255, 0.10);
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
    color: #64748b;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 999px;
}

/* Quick Topbar Action Pills */
.cmi-top-quick-actions {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-right: 10px;
}

.cmi-top-pill-btn {
    display: inline-flex !important;
    align-items: center;
    gap: 5px;
    height: 34px !important;
    line-height: 1 !important;
    padding: 0 11px !important;
    border-radius: 9px;
    font-size: 12px !important;
    font-weight: 700;
    color: #ecfdf5 !important;
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.18);
    text-decoration: none !important;
    transition: all 0.16s ease;
    white-space: nowrap;
}

.cmi-top-pill-btn:hover {
    background: rgba(110, 176, 79, 0.30);
    border-color: rgba(134, 239, 172, 0.55);
    transform: translateY(-1px);
}

.cmi-top-pill-btn.is-accent {
    background: #6eb04f !important;
    border-color: #86efac !important;
    color: #ffffff !important;
}

.cmi-top-pill-btn.is-accent:hover {
    background: #5b9b3e !important;
}

.cmi-top-pill-btn i {
    font-size: 16px !important;
    height: auto !important;
    line-height: 1 !important;
    color: inherit !important;
}

/* Right Navbar Icons */
#header ul.navbar-list {
    background: transparent !important;
    display: flex;
    align-items: center;
    gap: 4px;
    margin: 0 !important;
}

#header ul.navbar-list > li > a {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    height: 40px !important;
    min-width: 40px;
    padding: 0 9px !important;
    border-radius: 10px;
    color: #e2e8f0 !important;
    transition: background 0.16s ease;
}

#header ul.navbar-list > li > a:hover {
    background: rgba(255, 255, 255, 0.12) !important;
}

#header ul.navbar-list .profile-button {
    gap: 8px;
    padding: 0 10px 0 6px !important;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.14);
}

#header ul.navbar-list .avatar-status img {
    width: 30px !important;
    height: 30px !important;
    object-fit: cover;
    border: 2px solid #86efac;
}

.cmi-profile-name-chip {
    font-size: 12.5px;
    font-weight: 700;
    color: #f8fafc;
    max-width: 125px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    line-height: 1.2;
}

/* Polished Dropdowns */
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

/* ---------------- EXECUTIVE SIDEBAR ---------------- */
.sidenav-main.cmi-sidenav {
    background: linear-gradient(180deg, #08130f 0%, #0d2018 52%, #08130f 100%) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.07) !important;
    box-shadow: 6px 0 28px rgba(4, 14, 10, 0.20) !important;
}

.sidenav-main.cmi-sidenav .brand-sidebar {
    background: rgba(5, 14, 10, 0.92) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: none !important;
}

.sidenav-main.cmi-sidenav .brand-sidebar .logo-wrapper {
    background: transparent !important;
    padding: 15px 14px 15px 18px !important;
}

.sidenav-main.cmi-sidenav .brand-sidebar a.brand-logo {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 0 !important;
    color: #ffffff !important;
}

.cmi-brand-img-box {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(134, 239, 172, 0.30);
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
    font-size: 9.5px;
    font-weight: 700;
    color: #86efac;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-top: 2px;
}

.sidenav-main.cmi-sidenav .navbar-toggler {
    color: rgba(226, 232, 240, 0.72) !important;
}

.sidenav-main.cmi-sidenav ul.sidenav {
    background: transparent !important;
    padding-bottom: 70px !important;
}

/* Sidebar Inline Search */
.cmi-side-filter-wrap {
    padding: 10px 14px 6px;
}

.cmi-side-filter-input {
    width: 100% !important;
    box-sizing: border-box !important;
    height: 34px !important;
    margin: 0 !important;
    padding: 0 11px 0 32px !important;
    border-radius: 9px !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    background: rgba(255, 255, 255, 0.07) !important;
    color: #f8fafc !important;
    font-size: 12.5px !important;
}

.cmi-side-filter-input::placeholder {
    color: rgba(203, 213, 225, 0.58) !important;
}

.cmi-side-filter-box {
    position: relative;
}

.cmi-side-filter-box i {
    position: absolute;
    left: 9px;
    top: 8px;
    font-size: 17px !important;
    color: #86efac !important;
    pointer-events: none;
}

/* Sidebar Section Dividers */
.sidenav-main.cmi-sidenav li.cmi-nav-header {
    padding: 15px 18px 5px !important;
    margin-top: 4px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
    font-size: 9.8px !important;
    font-weight: 800 !important;
    letter-spacing: 0.1em !important;
    text-transform: uppercase;
    color: rgba(134, 239, 172, 0.72) !important;
    line-height: 1.2 !important;
    pointer-events: none;
}

.sidenav-main.cmi-sidenav li.cmi-nav-header.is-first {
    border-top: none;
    margin-top: 0;
    padding-top: 10px !important;
}

.sidenav-main.cmi-sidenav .collapsible-header {
    position: relative;
}

.sidenav-main.cmi-sidenav .collapsible-header::after {
    content: "expand_more";
    font-family: "Material Icons";
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 17px;
    color: rgba(148, 163, 184, 0.7);
    transition: transform 0.2s ease, color 0.2s ease;
}

.sidenav-main.cmi-sidenav li.active > .collapsible-header::after {
    transform: translateY(-50%) rotate(180deg);
    color: #86efac;
}

/* Sidebar Links */
.sidenav-main.cmi-sidenav .sidenav li > a {
    color: #cbd5e1 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    border-radius: 0 22px 22px 0 !important;
    margin-right: 12px !important;
    height: 41px !important;
    line-height: 41px !important;
    transition: all 0.16s ease !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a > i.material-icons {
    color: rgba(148, 163, 184, 0.85) !important;
    font-size: 19px !important;
    margin-right: 13px !important;
    line-height: 41px !important;
    height: 41px !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a:hover {
    background: rgba(255, 255, 255, 0.07) !important;
    color: #ffffff !important;
}

.sidenav-main.cmi-sidenav .sidenav li > a:hover > i.material-icons {
    color: #86efac !important;
}

.sidenav-main.cmi-sidenav .sidenav li.active > a,
.sidenav-main.cmi-sidenav .sidenav li > a.active {
    background: linear-gradient(90deg, rgba(110, 176, 79, 0.28) 0%, rgba(22, 163, 74, 0.10) 100%) !important;
    color: #ffffff !important;
    box-shadow: inset 3px 0 0 #6eb04f !important;
}

.sidenav-main.cmi-sidenav .sidenav li.active > a > i.material-icons,
.sidenav-main.cmi-sidenav .sidenav li > a.active > i.material-icons {
    color: #86efac !important;
}

.sidenav-main.cmi-sidenav .sidenav .collapsible-body {
    background: rgba(0, 0, 0, 0.22) !important;
    padding: 3px 0 !important;
}

.sidenav-main.cmi-sidenav .sidenav .collapsible-body li a {
    padding-left: 44px !important;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    height: 36px !important;
    line-height: 36px !important;
}

.sidenav-main.cmi-sidenav .sidenav .collapsible-body li a i.material-icons {
    font-size: 16px !important;
    line-height: 36px !important;
    height: 36px !important;
    margin-right: 10px !important;
}

.cmi-nav-badge {
    margin-left: auto;
    float: right;
    margin-top: 11px;
    background: rgba(110, 176, 79, 0.24);
    color: #86efac;
    border: 1px solid rgba(134, 239, 172, 0.35);
    font-size: 9.5px;
    font-weight: 800;
    padding: 1px 7px;
    border-radius: 999px;
    line-height: 16px;
}

/* Collapse mode adjustments */
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-side-filter-wrap,
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-nav-header,
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-brand-sub,
.sidenav-main.nav-collapsed:not(.nav-expanded) .cmi-nav-badge {
    display: none !important;
}

/* ---------------- MODERN BREADCRUMBS BAR ---------------- */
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

#breadcrumbs-wrapper ol.breadcrumbs li a:hover {
    text-decoration: underline;
}

#breadcrumbs-wrapper ol.breadcrumbs li.active {
    color: #0f172a !important;
    font-weight: 700;
}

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

.cmi-bc-dropdown-btn:hover {
    background: #dcfce7 !important;
}

/* ---------------- MODERN FOOTER ---------------- */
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

footer.page-footer.cmi-footer a {
    color: #15803d !important;
    font-weight: 700;
}

@media (max-width: 992px) {
    .cmi-top-quick-actions,
    .cmi-top-kbd,
    .cmi-profile-name-chip {
        display: none !important;
    }
    .cmi-top-search-wrap {
        max-width: none;
        margin-left: 44px;
    }
    .cmi-bc-title {
        border-right: none;
        padding-right: 0;
    }
}
</style>
