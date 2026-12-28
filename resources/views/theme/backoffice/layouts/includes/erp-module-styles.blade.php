<style>
    /* =====================================================================
       CMI ERP SUITE STYLES (RRHH · CONTABILIDAD · SISTEMAS)
       Alto contraste garantizado, diseño responsivo y cero solapamientos
       ===================================================================== */
    .cmi-erp-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    .cmi-erp-nav a {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none !important;
        color: #1e293b !important;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        transition: all 0.16s ease;
    }
    .cmi-erp-nav a:hover {
        background: #f0fdf4;
        border-color: #16a34a;
        color: #14532d !important;
    }
    .cmi-erp-nav a.is-active {
        background: #14532d !important;
        border-color: #14532d !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(20, 83, 45, 0.25);
    }
    .cmi-erp-nav a i.material-icons {
        font-size: 16px !important;
        color: inherit !important;
    }

    .cmi-erp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }
    .cmi-erp-kpi {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #15803d;
        border-radius: 12px;
        padding: 15px 16px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    .cmi-erp-kpi.is-blue { border-left-color: #1d4ed8; }
    .cmi-erp-kpi.is-amber { border-left-color: #d97706; }
    .cmi-erp-kpi.is-red { border-left-color: #dc2626; }
    .cmi-erp-kpi.is-purple { border-left-color: #7c3aed; }
    .cmi-erp-kpi.is-teal { border-left-color: #0f766e; }

    .cmi-erp-kpi-lbl {
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        margin-bottom: 4px;
    }
    .cmi-erp-kpi-val {
        font-size: 1.42rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.15;
    }
    .cmi-erp-kpi-sub {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 4px;
    }

    .cmi-erp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 18px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }
    .cmi-erp-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 14px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .cmi-erp-card-head h6 {
        margin: 0 !important;
        font-size: 0.98rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .cmi-erp-card-head h6 i.material-icons {
        color: #15803d;
        font-size: 20px;
    }
    .cmi-erp-card-body {
        padding: 18px;
    }

    .cmi-erp-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px 14px;
    }
    .cmi-erp-field {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .cmi-erp-field.span-2 { grid-column: span 2; }
    .cmi-erp-field.span-full { grid-column: 1 / -1; }
    @media (max-width: 768px) {
        .cmi-erp-field.span-2 { grid-column: 1 / -1; }
    }
    .cmi-erp-field label {
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        position: static !important;
        transform: none !important;
    }
    .cmi-erp-inp, .cmi-erp-sel, .cmi-erp-txt {
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 9px !important;
        padding: 8px 11px !important;
        font-size: 0.86rem !important;
        color: #0f172a !important;
        background: #ffffff !important;
        height: 40px !important;
        margin: 0 !important;
        box-shadow: none !important;
    }
    .cmi-erp-txt {
        height: auto !important;
        min-height: 76px;
        resize: vertical;
    }
    .cmi-erp-inp:focus, .cmi-erp-sel:focus, .cmi-erp-txt:focus {
        border-color: #15803d !important;
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.14) !important;
    }

    .cmi-erp-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 15px !important;
        border-radius: 9px !important;
        font-size: 0.82rem !important;
        font-weight: 700 !important;
        border: none !important;
        cursor: pointer;
        text-decoration: none !important;
        line-height: 1.25 !important;
        height: auto !important;
        text-transform: none !important;
    }
    .cmi-erp-btn i.material-icons { font-size: 16px !important; color: inherit !important; }
    .cmi-erp-btn.is-green { background: #15803d !important; color: #ffffff !important; }
    .cmi-erp-btn.is-green:hover { background: #166534 !important; }
    .cmi-erp-btn.is-dark { background: #0f172a !important; color: #ffffff !important; }
    .cmi-erp-btn.is-slate { background: #334155 !important; color: #ffffff !important; }
    .cmi-erp-btn.is-slate:hover { background: #1e293b !important; }
    .cmi-erp-btn.is-blue { background: #1d4ed8 !important; color: #ffffff !important; }
    .cmi-erp-btn.is-amber { background: #d97706 !important; color: #ffffff !important; }
    .cmi-erp-btn.is-red { background: #dc2626 !important; color: #ffffff !important; }
    .cmi-erp-btn.is-light { background: #f1f5f9 !important; color: #0f172a !important; border: 1px solid #cbd5e1 !important; }
    .cmi-erp-btn.is-sm { padding: 5px 10px !important; font-size: 0.76rem !important; }

    .cmi-erp-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        white-space: nowrap;
    }
    .cmi-erp-badge.is-green { background: #dcfce7; color: #14532d; }
    .cmi-erp-badge.is-blue { background: #dbeafe; color: #1e3a8a; }
    .cmi-erp-badge.is-amber { background: #fef3c7; color: #92400e; }
    .cmi-erp-badge.is-red { background: #fee2e2; color: #991b1b; }
    .cmi-erp-badge.is-purple { background: #f3e8ff; color: #581c87; }
    .cmi-erp-badge.is-teal { background: #ccfbf1; color: #115e59; }
    .cmi-erp-badge.is-indigo { background: #e0e7ff; color: #312e81; }
    .cmi-erp-badge.is-slate { background: #e2e8f0; color: #334155; }

    .cmi-erp-table-wrap { overflow-x: auto; width: 100%; }
    .cmi-erp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.83rem;
    }
    .cmi-erp-table thead th {
        background: #0f172a !important;
        color: #ffffff !important;
        font-weight: 700;
        padding: 10px 11px;
        text-align: left;
        white-space: nowrap;
        border: none;
    }
    .cmi-erp-table tbody td {
        padding: 10px 11px;
        border-bottom: 1px solid #e2e8f0;
        color: #0f172a;
        vertical-align: middle;
    }
    .cmi-erp-table tbody tr:hover { background: #f8fafc; }

    .cmi-erp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 10px;
        border: 1px solid #fde68a;
        background: #fffbeb;
        color: #78350f;
        font-size: 0.84rem;
    }
    .cmi-erp-alert.is-red { background: #fef2f2; border-color: #fecaca; color: #7f1d1d; }
    .cmi-erp-alert.is-blue { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .cmi-erp-alert.is-green { background: #f0fdf4; border-color: #bbf7d0; color: #14532d; }

    .cmi-chap-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 12px;
    }
    .cmi-chap-card {
        background: #fffbeb;
        border: 1px solid #fcd34d;
        border-left: 4px solid #1d4ed8;
        border-radius: 11px;
        padding: 13px 14px;
    }
    .cmi-chap-card strong {
        display: block;
        color: #1e3a8a;
        font-size: 0.86rem;
        margin-bottom: 4px;
    }
    .cmi-chap-card p {
        margin: 0;
        font-size: 0.78rem;
        color: #334155;
        line-height: 1.45;
    }
</style>
