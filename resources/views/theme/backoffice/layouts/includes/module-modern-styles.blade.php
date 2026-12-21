<style>
    /* =====================================================================
       CMI BACKOFFICE MODERN MODULE DESIGN SYSTEM
       (Agencias/Nosotros · Servicios · Noticias · Contactos · Pagos)
       ===================================================================== */
    .cmi-bo-hero {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 55%, #1b5e20 100%);
        color: #ffffff;
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        border-left: 5px solid #6eb04f;
    }

    .cmi-bo-hero-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .cmi-bo-hero-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cmi-bo-hero-icon i {
        font-size: 25px;
        color: #86efac;
    }

    .cmi-bo-hero h5 {
        margin: 0 !important;
        font-size: 1.32rem !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        line-height: 1.25;
    }

    .cmi-bo-hero p {
        margin: 4px 0 0 !important;
        font-size: 0.88rem;
        color: rgba(255, 255, 255, 0.84) !important;
    }

    .cmi-bo-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cmi-bo-btn {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 9px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none !important;
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.26);
        transition: all 0.18s ease;
        line-height: 1.2;
    }

    .cmi-bo-btn:hover {
        background: rgba(255, 255, 255, 0.26);
        transform: translateY(-1px);
    }

    .cmi-bo-btn-primary {
        background: #6eb04f !important;
        border-color: #86efac !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(110, 176, 79, 0.3);
    }

    .cmi-bo-btn-primary:hover {
        background: #5ca03e !important;
    }

    .cmi-bo-btn i {
        font-size: 17px !important;
    }

    /* Elevated Modern Card Wrapper */
    .cmi-bo-wrap .card,
    .cmi-bo-wrap .card-panel {
        border-radius: 14px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.06) !important;
        overflow: visible !important;
        background: #ffffff !important;
        color: #1e293b !important;
    }

    .cmi-bo-wrap .card-panel {
        padding: 22px 24px !important;
    }

    .cmi-bo-wrap .users-view h6,
    .cmi-bo-wrap .users-view h5,
    .cmi-bo-wrap .users-view td,
    .cmi-bo-wrap .users-view th,
    .cmi-bo-wrap .users-view p {
        color: #1e293b !important;
    }

    .cmi-bo-wrap .card .card-content {
        padding: 22px 24px !important;
    }

    @media (max-width: 600px) {
        .cmi-bo-hero {
            padding: 16px;
        }
        .cmi-bo-wrap .card .card-content {
            padding: 14px !important;
        }
    }

    /* Modern DataTables Polish (High-Contrast Text & Emerald Headers) */
    .cmi-bo-wrap .dataTables_wrapper {
        font-size: 0.9rem;
        color: #1e293b !important;
    }

    .cmi-bo-wrap .dt-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 14px !important;
        float: left;
    }

    /* Los estilos de color/contraste de .dt-buttons y .dt-button se gobiernan globalmente desde cmi-shell-styles.blade.php */

    .cmi-bo-wrap .dataTables_filter {
        margin-bottom: 14px !important;
    }

    .cmi-bo-wrap .dataTables_filter label {
        color: #334155 !important;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .cmi-bo-wrap .dataTables_filter input {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 5px 12px !important;
        height: 34px !important;
        background: #f8fafc !important;
        color: #0f172a !important;
        box-shadow: none !important;
        margin-left: 8px !important;
        width: 220px !important;
    }

    .cmi-bo-wrap .dataTables_filter input:focus {
        border-color: #1b5e20 !important;
        background: #ffffff !important;
    }

    .cmi-bo-wrap table.dataTable {
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        overflow: hidden;
        margin-top: 8px !important;
        margin-bottom: 14px !important;
    }

    .cmi-bo-wrap table.dataTable thead th,
    .cmi-bo-wrap table.dataTable thead tr th {
        background: #1b5e20 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 0.82rem !important;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        padding: 12px 10px !important;
        border-bottom: none !important;
        text-align: center !important;
        vertical-align: middle !important;
    }

    .cmi-bo-wrap table.dataTable tbody td {
        color: #1e293b !important;
        background-color: #ffffff !important;
        padding: 10px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        vertical-align: middle !important;
        font-size: 0.88rem !important;
    }

    .cmi-bo-wrap table.dataTable tbody tr:nth-child(even) td {
        background-color: #f8fafc !important;
    }

    .cmi-bo-wrap table.dataTable tbody tr:hover td {
        background-color: #f0fdf4 !important;
    }

    .cmi-bo-wrap .divAcciones {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        flex-wrap: nowrap;
    }

    .cmi-bo-wrap .dataTables_info {
        color: #475569 !important;
        font-size: 0.84rem !important;
        font-weight: 600;
    }

    .cmi-bo-wrap .dataTables_paginate .paginate_button {
        border-radius: 7px !important;
        border: 1px solid #e2e8f0 !important;
        color: #1e293b !important;
        padding: 4px 10px !important;
        margin: 0 2px !important;
        font-weight: 600 !important;
    }

    .cmi-bo-wrap .dataTables_paginate .paginate_button.current,
    .cmi-bo-wrap .dataTables_paginate .paginate_button:hover {
        background: #1b5e20 !important;
        border-color: #1b5e20 !important;
        color: #ffffff !important;
    }

    /* Modern Forms & Fieldsets */
    .cmi-bo-wrap fieldset {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 18px 20px 10px !important;
        margin-bottom: 20px !important;
        background: #fcfdfe !important;
    }

    .cmi-bo-wrap fieldset legend {
        padding: 0 10px !important;
        border: none !important;
    }

    .cmi-bo-wrap fieldset legend h6,
    .cmi-bo-wrap fieldset legend h5 {
        margin: 0 !important;
        font-size: 0.98rem !important;
        font-weight: 800 !important;
        color: #1b5e20 !important;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        padding: 4px 14px;
        border-radius: 999px;
        display: inline-block;
    }

    .cmi-bo-wrap .input-field > label {
        color: #475569 !important;
        font-weight: 600 !important;
    }

    .cmi-bo-wrap input[type=text]:not(.browser-default),
    .cmi-bo-wrap input[type=email]:not(.browser-default),
    .cmi-bo-wrap input[type=number]:not(.browser-default),
    .cmi-bo-wrap input[type=date]:not(.browser-default),
    .cmi-bo-wrap input[type=tel]:not(.browser-default),
    .cmi-bo-wrap input[type=url]:not(.browser-default),
    .cmi-bo-wrap textarea.materialize-textarea {
        color: #0f172a !important;
        border-bottom-color: #cbd5e1 !important;
    }

    .cmi-bo-wrap input:focus:not([readonly]),
    .cmi-bo-wrap textarea.materialize-textarea:focus:not([readonly]) {
        border-bottom-color: #1b5e20 !important;
        box-shadow: 0 1px 0 0 #1b5e20 !important;
    }

    .cmi-bo-wrap .select2-container--default .select2-selection--single {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        height: 40px !important;
        background: #ffffff !important;
    }

    .cmi-bo-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        color: #0f172a !important;
    }

    .cmi-bo-wrap .file-field .btn,
    .cmi-bo-wrap button[type="submit"].btn,
    .cmi-bo-wrap .btn.waves-effect {
        border-radius: 9px !important;
        font-weight: 700 !important;
        text-transform: none !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12) !important;
    }

    .cmi-bo-wrap .file-field .btn {
        background: #1b5e20 !important;
        color: #ffffff !important;
    }

    /* Clean Show / Detail Views (SIN sobreescribir encabezados oscuros th) */
    .cmi-bo-wrap table.striped > tbody > tr:nth-child(odd) {
        background-color: #f8fafc !important;
    }

    .cmi-bo-wrap table.striped td,
    .cmi-bo-wrap table.striped th {
        color: #1e293b;
    }

    /* Blindaje absoluto de contraste en encabezados oscuros, badges y botones */
    .cmi-bo-wrap table.dataTable thead th,
    .cmi-bo-wrap table.inv-edit-tbl thead th,
    .cmi-bo-wrap .inv-edit-tbl th {
        color: #ffffff !important;
    }
    .cmi-bo-wrap .inv-sec-badge,
    .cmi-bo-wrap .inv-mini-btn,
    .cmi-bo-wrap .inv-mini-btn *,
    .cmi-bo-wrap .inv-space-chip.is-active,
    .cmi-bo-wrap .inv-space-chip.is-active *,
    .cmi-bo-wrap .inv-pill-btn.active,
    .cmi-bo-wrap .inv-pill-btn.active *,
    .cmi-bo-wrap .sig-pill.active,
    .cmi-bo-wrap .sig-pill.active *,
    .cmi-bo-wrap .ctr-pill.active,
    .cmi-bo-wrap .ctr-pill.active *,
    .cmi-bo-wrap .exp-step-btn.current,
    .cmi-bo-wrap .exp-step-btn.current *,
    .cmi-bo-wrap .inv-step-btn.current,
    .cmi-bo-wrap .inv-step-btn.current *,
    .cmi-bo-wrap .inv-brm-btn.sel-B,
    .cmi-bo-wrap .inv-brm-btn.sel-R,
    .cmi-bo-wrap .inv-brm-btn.sel-M {
        color: #ffffff !important;
    }

    /* =====================================================================
       CMI EXECUTIVE ADMIN KIT (Usuarios · Roles · Permisos · Cargos · Esp.)
       ===================================================================== */
    .cmi-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }
    .cmi-kpi-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    .cmi-kpi-ico {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cmi-kpi-ico i { font-size: 22px; }
    .cmi-kpi-ico.is-green { background: #ecfdf5; color: #15803d; }
    .cmi-kpi-ico.is-blue { background: #eff6ff; color: #1d4ed8; }
    .cmi-kpi-ico.is-amber { background: #fffbeb; color: #b45309; }
    .cmi-kpi-ico.is-red { background: #fef2f2; color: #dc2626; }
    .cmi-kpi-ico.is-purple { background: #f5f3ff; color: #6d28d9; }
    .cmi-kpi-val {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }
    .cmi-kpi-lbl {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        margin-top: 2px;
    }

    .cmi-filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .cmi-pill-group {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
    }
    .cmi-pill-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 6px 13px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.16s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .cmi-pill-btn:hover { color: #0f172a; background: rgba(255,255,255,0.65); }
    .cmi-pill-btn.is-active {
        background: #1b5e20;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(27, 94, 32, 0.25);
    }
    .cmi-pill-btn .cmi-pill-cnt {
        background: rgba(15,23,42,0.1);
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 0.74rem;
    }
    .cmi-pill-btn.is-active .cmi-pill-cnt {
        background: rgba(255,255,255,0.24);
        color: #ffffff;
    }

    .cmi-filter-select {
        height: 36px !important;
        padding: 4px 12px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        font-weight: 600;
        min-width: 210px;
        display: inline-block !important;
    }

    /* Semantic High-Contrast Badges */
    .cmi-badge-green, .cmi-badge-blue, .cmi-badge-purple,
    .cmi-badge-amber, .cmi-badge-red, .cmi-badge-slate {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
        margin: 1px 2px;
    }
    .cmi-badge-green { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .cmi-badge-blue { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .cmi-badge-purple { background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }
    .cmi-badge-amber { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .cmi-badge-red { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .cmi-badge-slate { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

    .cmi-code-pill {
        display: inline-block;
        background: #f1f5f9;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        padding: 2px 8px;
        border-radius: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .cmi-code-mini {
        display: inline-block;
        background: #ecfdf5;
        color: #15803d;
        padding: 0 6px;
        border-radius: 5px;
        font-size: 0.72rem;
        font-weight: 800;
        margin-right: 4px;
    }
    .cmi-muted { color: #64748b !important; }

    /* Avatars & User Cell */
    .cmi-avatar-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        display: block;
        margin: 0 auto;
    }
    .cmi-avatar-lg {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #86efac;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.14);
    }
    .cmi-user-cell {
        text-align: left;
        line-height: 1.3;
    }
    .cmi-user-cell strong {
        display: block;
        color: #0f172a;
        font-weight: 700;
        font-size: 0.88rem;
    }
    .cmi-user-cell small {
        color: #64748b;
        font-size: 0.78rem;
    }

    /* Clean Action Buttons inside DataTables (Unificados con sistema semántico CMI) */
    .cmi-tbl-actions {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        flex-wrap: nowrap;
    }
    .cmi-act-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-width: 31px;
        height: 31px;
        padding: 0 8px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #1e293b !important;
        text-decoration: none !important;
        font-size: 0.76rem;
        font-weight: 700;
        transition: all 0.15s ease;
    }
    .cmi-act-btn i { font-size: 16px !important; line-height: 1; color: inherit !important; }
    .cmi-act-view { background: #ecfdf5 !important; border-color: #a7f3d0 !important; color: #166534 !important; }
    .cmi-act-view:hover { background: #15803d !important; border-color: #15803d !important; color: #ffffff !important; }
    .cmi-act-edit { background: #eff6ff !important; border-color: #bfdbfe !important; color: #1d4ed8 !important; }
    .cmi-act-edit:hover { background: #1d4ed8 !important; border-color: #1d4ed8 !important; color: #ffffff !important; }
    .cmi-act-card { background: #e0f2fe !important; border-color: #bae6fd !important; color: #0369a1 !important; }
    .cmi-act-card:hover { background: #0284c7 !important; border-color: #0284c7 !important; color: #ffffff !important; }
    .cmi-act-role { background: #f3e8ff !important; border-color: #ddd6fe !important; color: #6d28d9 !important; }
    .cmi-act-role:hover { background: #6d28d9 !important; border-color: #6d28d9 !important; color: #ffffff !important; }
    .cmi-act-del { color: #b91c1c !important; border-color: #fecaca !important; background: #fef2f2 !important; }
    .cmi-act-del:hover { background: #dc2626 !important; border-color: #dc2626 !important; color: #ffffff !important; }
    .cmi-act-restore { color: #ffffff !important; border-color: #15803d !important; background: #15803d !important; padding: 0 11px; }
    .cmi-act-restore:hover { background: #166534 !important; border-color: #166534 !important; color: #ffffff !important; }

    /* Clean Non-Overlapping Form Layout */
    .cmi-form-section {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 20px 22px;
        margin-bottom: 18px;
    }
    .cmi-form-section-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 18px;
        border-bottom: 1px solid #f1f5f9;
    }
    .cmi-form-section-head i {
        color: #1b5e20;
        background: #ecfdf5;
        border-radius: 9px;
        padding: 6px;
        font-size: 20px;
    }
    .cmi-form-section-head h6 {
        margin: 0 !important;
        font-size: 1rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
    }
    .cmi-form-section-head p {
        margin: 2px 0 0 !important;
        font-size: 0.8rem;
        color: #64748b !important;
    }
    .cmi-form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px 18px;
    }
    .cmi-form-grid.cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .cmi-form-grid.cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    @media (max-width: 992px) {
        .cmi-form-grid, .cmi-form-grid.cols-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .cmi-form-grid, .cmi-form-grid.cols-2, .cmi-form-grid.cols-4 { grid-template-columns: 1fr; }
    }
    .cmi-field { display: flex; flex-direction: column; gap: 5px; }
    .cmi-field.span-2 { grid-column: span 2; }
    .cmi-field.span-full { grid-column: 1 / -1; }
    @media (max-width: 640px) { .cmi-field.span-2 { grid-column: 1 / -1; } }

    .cmi-field label.cmi-lbl {
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        color: #334155 !important;
        position: static !important;
        transform: none !important;
        margin: 0 !important;
    }
    .cmi-field label.cmi-lbl .req { color: #dc2626; }
    .cmi-field input.cmi-input,
    .cmi-field select.cmi-select,
    .cmi-field textarea.cmi-textarea {
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        padding: 0 12px !important;
        height: 41px !important;
        font-size: 0.88rem !important;
        margin: 0 !important;
        box-shadow: none !important;
        display: block !important;
    }
    .cmi-field textarea.cmi-textarea {
        height: auto !important;
        min-height: 92px;
        padding: 10px 12px !important;
        line-height: 1.5;
    }
    .cmi-field input.cmi-input:focus,
    .cmi-field select.cmi-select:focus,
    .cmi-field textarea.cmi-textarea:focus {
        border-color: #1b5e20 !important;
        box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12) !important;
        outline: none !important;
    }
    .cmi-err { color: #dc2626; font-size: 0.77rem; font-weight: 700; margin-top: 2px; }
    .cmi-help { color: #64748b; font-size: 0.75rem; }

    .cmi-radio-row {
        display: flex;
        align-items: center;
        gap: 16px;
        height: 41px;
        padding: 0 12px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
    }
    .cmi-radio-row label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0 !important;
        color: #1e293b !important;
        font-weight: 600;
        cursor: pointer;
    }

    .cmi-form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 14px;
        margin-top: 6px;
        border-top: 1px solid #e2e8f0;
    }
    .cmi-btn-save {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
        background: #1b5e20 !important;
        color: #ffffff !important;
        font-size: 0.88rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(27, 94, 32, 0.25);
        text-decoration: none !important;
    }
    .cmi-btn-save:hover { background: #14532d !important; }
    .cmi-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155 !important;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
    }
    .cmi-btn-cancel:hover { background: #f1f5f9; }
    .cmi-btn-danger {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c !important;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
    }
    .cmi-btn-danger:hover { background: #dc2626; color: #ffffff !important; border-color: #dc2626; }

    /* Interactive Checkbox Assignment Cards */
    .cmi-check-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 12px;
    }
    .cmi-check-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .cmi-check-card:hover { border-color: #86efac; background: #f8fafc; }
    .cmi-check-card.is-checked {
        border-color: #1b5e20;
        background: #f0fdf4;
        box-shadow: 0 2px 8px rgba(27, 94, 32, 0.1);
    }
    .cmi-check-card input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 18px !important;
        height: 18px !important;
        margin-top: 2px;
        accent-color: #1b5e20;
        flex-shrink: 0;
    }
    .cmi-check-card-body strong {
        display: block;
        color: #0f172a;
        font-size: 0.88rem;
        font-weight: 700;
        line-height: 1.25;
    }
    .cmi-check-card-body small {
        display: block;
        color: #64748b;
        font-size: 0.76rem;
        margin-top: 3px;
        line-height: 1.35;
    }

    /* Detail Grid & Key-Value Cards */
    .cmi-detail-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 18px;
        align-items: start;
    }
    @media (max-width: 960px) { .cmi-detail-grid { grid-template-columns: 1fr; } }

    .cmi-kv-table { width: 100%; border-collapse: collapse; }
    .cmi-kv-table tr { border-bottom: 1px solid #f1f5f9; }
    .cmi-kv-table tr:last-child { border-bottom: none; }
    .cmi-kv-table th {
        width: 38%;
        padding: 9px 10px 9px 0;
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b !important;
        text-align: left;
        vertical-align: top;
    }
    .cmi-kv-table td {
        padding: 9px 0;
        font-size: 0.88rem;
        color: #0f172a !important;
        font-weight: 600;
        word-break: break-word;
    }

    .cmi-subnav-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .cmi-subnav-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155 !important;
        font-size: 0.83rem;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .cmi-subnav-tab:hover { border-color: #1b5e20; color: #1b5e20 !important; background: #f0fdf4; }
    .cmi-subnav-tab.is-active {
        background: #1b5e20;
        border-color: #1b5e20;
        color: #ffffff !important;
    }
    .cmi-subnav-tab i { font-size: 17px !important; }
</style>
