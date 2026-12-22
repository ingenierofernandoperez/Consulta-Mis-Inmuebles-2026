@include('theme.frontoffice.layouts.includes.property-card-styles')
<style>
    /* =====================================================================
       CMI LISTING PAGES — FULL-WIDTH FLUID LAYOUT
       ===================================================================== */
    .cmi-listing-page {
        background: #f8fafc;
        min-height: 70vh;
    }

    .cmi-list-hero {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 55%, #1b5e20 100%);
        padding: 34px 0 32px;
        color: #ffffff;
        border-bottom: 3px solid #6eb04f;
    }

    .cmi-list-hero-inner {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cmi-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.78);
        margin-bottom: 10px;
    }

    .cmi-breadcrumb a {
        color: #bbf7d0 !important;
        text-decoration: none !important;
        font-weight: 700;
    }

    .cmi-breadcrumb a:hover {
        text-decoration: underline !important;
    }

    .cmi-list-title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .cmi-list-hero h1 {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        font-size: 30px !important;
        font-weight: 900 !important;
        color: #ffffff !important;
        line-height: 1.2 !important;
    }

    @media (max-width: 767px) {
        .cmi-list-hero h1 {
            font-size: 23px !important;
        }
    }

    .cmi-list-hero-count {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fef08a;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 800;
    }

    .cmi-list-subtitle {
        margin: 8px 0 0;
        font-size: 14.5px;
        color: rgba(255, 255, 255, 0.86);
        max-width: 680px;
    }

    .cmi-list-tabs {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cmi-list-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }

    .cmi-list-tab:hover {
        background: rgba(255, 255, 255, 0.22);
    }

    .cmi-list-tab.active {
        background: #ffffff;
        color: #1b5e20 !important;
        border-color: #ffffff;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
    }

    .cmi-list-tab.cmi-list-tab-gold,
    .cmi-list-tab.cmi-list-tab-gold:hover {
        background: linear-gradient(135deg, #fde047, #eab308);
        color: #0f172a !important;
        border-color: #fde047;
        font-weight: 800;
    }

    .cmi-list-tab.cmi-list-tab-gold-soft,
    .cmi-list-tab.cmi-list-tab-gold-soft:hover {
        background: rgba(253, 224, 71, 0.18);
        color: #fde047 !important;
        border-color: rgba(253, 224, 71, 0.5);
        font-weight: 800;
    }

    .cmi-tab-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        background: rgba(15, 23, 42, 0.14);
    }

    .cmi-list-tab.active .cmi-tab-num {
        background: #e8f5e9;
        color: #1b5e20;
    }

    /* Main Grid + Sidebar */
    .cmi-list-body {
        padding: 28px 0 54px;
    }

    .cmi-list-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 26px;
        align-items: start;
    }
    .cmi-list-layout > * {
        min-width: 0;
        max-width: 100%;
    }

    @media (max-width: 1024px) {
        .cmi-list-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    /* Instant Filter & Sort Toolbar */
    .cmi-list-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 22px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .cmi-list-search-box {
        position: relative;
        flex: 1 1 260px;
        min-width: 220px;
    }

    .cmi-list-search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
    }

    .cmi-list-search-box input {
        width: 100%;
        height: 40px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        padding: 0 12px 0 34px;
        font-size: 13.5px;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
    }

    .cmi-list-search-box input:focus {
        border-color: #1b5e20;
        box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12);
    }

    .cmi-list-toolbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .cmi-list-select {
        height: 40px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        padding: 0 12px;
        outline: none;
        cursor: pointer;
    }

    .cmi-list-select:focus {
        border-color: #1b5e20;
    }

    .cmi-list-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 9px;
        background: #1b5e20;
        color: #ffffff !important;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none !important;
    }

    .cmi-list-btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 9px;
        background: #25d366;
        color: #ffffff !important;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none !important;
    }

    .cmi-list-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .cmi-list-btn-outline:hover {
        border-color: #1b5e20;
        color: #1b5e20;
    }

    /* Sidebar Cards */
    .cmi-side-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .cmi-side-title {
        margin: 0 0 16px !important;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f5f9;
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #1b5e20 !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cmi-side-field {
        margin-bottom: 12px;
    }

    .cmi-side-field label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
        margin: 0 0 5px;
    }

    .cmi-side-input,
    .cmi-side-select {
        width: 100%;
        height: 41px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 13.5px;
        padding: 0 11px;
        box-sizing: border-box;
        outline: none;
    }

    .cmi-side-input:focus,
    .cmi-side-select:focus {
        border-color: #1b5e20;
        box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12);
    }

    .cmi-side-submit {
        width: 100%;
        height: 44px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        margin-top: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 6px 16px rgba(27, 94, 32, 0.22);
    }

    .cmi-side-submit:hover {
        filter: brightness(1.06);
    }

    .cmi-side-clear {
        display: block;
        text-align: center;
        margin-top: 10px;
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b !important;
        text-decoration: none !important;
    }

    .cmi-side-clear:hover {
        color: #1b5e20 !important;
    }

    /* Sidebar WhatsApp Card */
    .cmi-side-wa-card {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
        border-radius: 14px;
        padding: 22px 20px;
        margin-bottom: 20px;
        color: #ffffff;
        text-align: center;
    }

    .cmi-side-wa-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #25d366;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 10px;
    }

    .cmi-side-wa-card h4 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 800;
        color: #ffffff;
    }

    .cmi-side-wa-card p {
        margin: 0 0 14px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.5;
    }

    .cmi-side-wa-btn {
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

    .cmi-side-wa-btn:hover {
        background: #1ebe57;
    }

    /* Sidebar Featured Mini Cards */
    .cmi-mini-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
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
        transition: all 0.18s ease;
    }

    .cmi-mini-item:hover {
        border-color: #bbf7d0;
        background: #f0fdf4;
    }

    .cmi-mini-item img {
        width: 72px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #0f172a;
    }

    .cmi-mini-info {
        min-width: 0;
        flex: 1 1 auto;
    }

    .cmi-mini-info strong {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cmi-mini-info span {
        display: block;
        font-size: 11.5px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin: 2px 0;
    }

    .cmi-mini-info span i {
        color: #6eb04f;
    }

    .cmi-mini-info em {
        display: inline-block;
        font-style: normal;
        font-size: 12px;
        font-weight: 800;
        color: #1b5e20;
    }

    /* Pagination */
    .cmi-pagination-wrap {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }
</style>
