<style>
    /* =====================================================================
       CMI DESIGN SYSTEM — FULL-WIDTH FLUID & EXACT PROPERTY CARDS
       ===================================================================== */
    .cmi-fluid {
        width: 100%;
        max-width: 1560px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 28px;
        padding-right: 28px;
        box-sizing: border-box;
    }

    @media (max-width: 991px) {
        .cmi-fluid {
            padding-left: 18px;
            padding-right: 18px;
        }
    }

    @media (max-width: 575px) {
        .cmi-fluid {
            padding-left: 12px;
            padding-right: 12px;
        }
    }

    /* Full-width alignment for header, secondary nav & footer on redesigned pages */
    body.cmi-fullwidth-page .navigation .container,
    body.cmi-fullwidth-page .navigation .secondary-navigation .container,
    body.cmi-fullwidth-page #page-footer .container {
        width: 100% !important;
        max-width: 1560px !important;
        padding-left: 28px !important;
        padding-right: 28px !important;
    }

    body.cmi-fullwidth-page #page-content {
        padding-bottom: 0 !important;
    }

    body.page-sub-page.cmi-fullwidth-page #page-content:after {
        display: none !important;
    }

    @media (max-width: 991px) {
        body.cmi-fullwidth-page .navigation .container,
        body.cmi-fullwidth-page .navigation .secondary-navigation .container,
        body.cmi-fullwidth-page #page-footer .container {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }

    /* Responsive Property Grids */
    .cmi-pgrid-4 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }
    .cmi-pgrid-4 > *,
    .cmi-pgrid-3 > * {
        min-width: 0;
        max-width: 100%;
    }

    @media (max-width: 1280px) {
        .cmi-pgrid-4 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }
    }

    @media (max-width: 860px) {
        .cmi-pgrid-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
    }

    @media (max-width: 540px) {
        .cmi-pgrid-4 {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }
    }

    .cmi-pgrid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    @media (max-width: 1180px) {
        .cmi-pgrid-3 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
    }

    @media (max-width: 575px) {
        .cmi-pgrid-3 {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }
    }

    /* Exact "Inmuebles Similares" Property Card */
    .cmi-pcard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.22s ease, border-color 0.2s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .cmi-pcard:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.11);
        border-color: #cbd5e1;
    }

    .cmi-pcard-link {
        text-decoration: none !important;
        color: inherit !important;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .cmi-pcard-link:hover,
    .cmi-pcard-link:focus {
        text-decoration: none !important;
        color: inherit !important;
    }

    .cmi-pcard-img-wrap {
        position: relative;
        height: 205px;
        overflow: hidden;
        background: #0f172a;
        flex-shrink: 0;
    }

    @media (max-width: 540px) {
        .cmi-pcard-img-wrap {
            height: 215px;
        }
    }

    .cmi-pcard-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.38s ease;
    }

    .cmi-pcard:hover .cmi-pcard-img-wrap img {
        transform: scale(1.04);
    }

    /* Subtle bottom scrim so price pill always pops cleanly */
    .cmi-pcard-img-wrap::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 64px;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.45), rgba(15, 23, 42, 0));
        pointer-events: none;
        z-index: 1;
    }

    .cmi-pcard-ribbon {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 3;
        background: #f59e0b;
        color: #111827;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
    }

    .cmi-pcard-ribbon-dual {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 3;
        background: linear-gradient(135deg, #0369a1, #15803d);
        color: #ffffff;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .cmi-pcard-price-stack {
        position: absolute;
        bottom: 10px;
        left: 10px;
        right: 10px;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .cmi-pcard-old-price {
        background: rgba(15, 23, 42, 0.84);
        color: #e2e8f0;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: line-through;
        line-height: 1.3;
    }

    .cmi-pcard-price {
        background: rgba(27, 94, 32, 0.94);
        color: #ffffff;
        padding: 5px 11px;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.01em;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
    }

    .cmi-pcard-price-secondary {
        background: rgba(3, 105, 161, 0.93);
        color: #ffffff;
        padding: 3.5px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 800;
        line-height: 1.25;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
    }

    .cmi-pcard-body {
        padding: 13px 15px 14px;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }

    .cmi-pcard-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 5px;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cmi-pcard:hover .cmi-pcard-title {
        color: #1b5e20;
    }

    .cmi-pcard-loc {
        font-size: 12.5px;
        color: #64748b;
        margin: 0 0 11px;
        line-height: 1.35;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cmi-pcard-loc i {
        color: #6eb04f;
        margin-right: 4px;
    }

    .cmi-pcard-specs {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
        border-top: 1px solid #f1f5f9;
        padding-top: 9px;
        margin-top: auto;
        font-size: 12.5px;
        color: #334155;
        font-weight: 600;
    }

    .cmi-pcard-specs span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }

    .cmi-pcard-specs i {
        color: #1e293b;
        font-size: 12px;
    }

    .cmi-pcard.cmi-hidden-item,
    .cmi-pcard.cmi-collapsed-item {
        display: none !important;
    }

    /* Empty filter feedback */
    .cmi-empty-state {
        text-align: center;
        padding: 46px 24px;
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        color: #475569;
    }

    .cmi-empty-state i {
        font-size: 38px;
        color: #94a3b8;
        margin-bottom: 12px;
        display: block;
    }

    .cmi-empty-state h4 {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px;
    }

    .cmi-empty-state p {
        font-size: 13.5px;
        margin: 0 0 16px;
        color: #64748b;
    }

    /* Reset native select cleanly when selectpicker is disabled or styling fallback */
    .cmi-select-wrap .bootstrap-select.btn-group {
        width: 100% !important;
        margin-bottom: 0 !important;
    }

    .cmi-select-wrap .bootstrap-select > .dropdown-toggle {
        height: 44px;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 13.5px;
        font-weight: 500;
        padding: 9px 28px 9px 12px !important;
        box-shadow: none !important;
    }

    .cmi-select-wrap .bootstrap-select > .dropdown-toggle:focus,
    .cmi-select-wrap .bootstrap-select > .dropdown-toggle:hover {
        border-color: #1b5e20 !important;
        outline: none !important;
    }
</style>
