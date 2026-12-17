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

    .cmi-bo-wrap .dt-buttons .dt-button,
    .cmi-bo-wrap button.dt-button,
    .cmi-bo-wrap a.dt-button {
        background: #ffffff !important;
        background-image: none !important;
        border: 1px solid #cbd5e1 !important;
        color: #1e293b !important;
        border-radius: 8px !important;
        padding: 6px 13px !important;
        font-size: 0.82rem !important;
        font-weight: 700 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        transition: all 0.16s ease;
    }

    .cmi-bo-wrap .dt-buttons .dt-button:first-child {
        background: #1b5e20 !important;
        border-color: #1b5e20 !important;
        color: #ffffff !important;
    }

    .cmi-bo-wrap .dt-buttons .dt-button:hover {
        background: #f0fdf4 !important;
        border-color: #1b5e20 !important;
        color: #1b5e20 !important;
    }

    .cmi-bo-wrap .dt-buttons .dt-button:first-child:hover {
        background: #14532d !important;
        color: #ffffff !important;
    }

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
        flex-wrap: wrap;
    }

    .cmi-bo-wrap .divAcciones a,
    .cmi-bo-wrap .divAcciones .dt-button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 7px !important;
        border-radius: 7px !important;
        background: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        margin: 0 !important;
    }

    .cmi-bo-wrap .divAcciones a:hover {
        background: #1b5e20 !important;
        border-color: #1b5e20 !important;
        color: #ffffff !important;
    }

    .cmi-bo-wrap .divAcciones a.botonEliminar:hover {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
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

    /* Clean Show / Detail Views */
    .cmi-bo-wrap table.striped > tbody > tr:nth-child(odd) {
        background-color: #f8fafc !important;
    }

    .cmi-bo-wrap table td,
    .cmi-bo-wrap table th {
        color: #1e293b !important;
    }
</style>
