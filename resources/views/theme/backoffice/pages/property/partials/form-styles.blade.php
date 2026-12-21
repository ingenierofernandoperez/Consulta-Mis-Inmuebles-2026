<style>
    /* ==================== LAYOUT MODERNO FORMULARIO INMUEBLES ==================== */
    .prop-page-header {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 60%, #43a047 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 6px 18px rgba(27, 94, 32, 0.18);
    }
    .prop-page-header h5 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .prop-page-header p {
        margin: 4px 0 0;
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.9);
    }
    .prop-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .prop-header-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: background 0.18s ease;
    }
    .prop-header-btn:hover {
        background: rgba(255, 255, 255, 0.28);
        color: #ffffff;
    }
    .prop-header-btn i { font-size: 18px; }

    /* Sticky Quick Nav */
    .prop-nav-sticky {
        position: sticky;
        top: 64px;
        z-index: 40;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 10px;
        margin-bottom: 18px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    }
    .prop-nav-pills {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        scrollbar-width: thin;
        padding-bottom: 2px;
    }
    .prop-nav-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #334155;
        background: #f1f5f9;
        text-decoration: none;
        transition: all 0.16s ease;
    }
    .prop-nav-pill i { font-size: 16px; }
    .prop-nav-pill:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .prop-nav-pill.active {
        background: #2e7d32;
        color: #ffffff;
    }

    /* Banner de errores */
    .prop-error-banner {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-left: 5px solid #dc2626;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 18px;
        color: #991b1b;
    }
    .prop-error-banner-head {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    .prop-error-banner ul {
        margin: 0;
        padding-left: 22px;
        list-style: disc !important;
    }
    .prop-error-banner li {
        list-style: disc !important;
        margin-bottom: 3px;
        font-size: 0.88rem;
    }

    /* Banner y etiquetas dinámicas de Estado de Gestión (Arriendo / Venta / Dual) */
    .prop-op-hidden { display: none !important; }
    .prop-op-banner {
        display: flex; align-items: flex-start; gap: 11px;
        padding: 11px 15px; border-radius: 10px; border: 1px solid #cbd5e1;
        background: #f8fafc; color: #0f172a;
    }
    .prop-op-banner i { font-size: 22px; margin-top: 1px; flex-shrink: 0; }
    .prop-op-banner strong { display: block; font-size: 0.88rem; font-weight: 800; }
    .prop-op-banner small { display: block; font-size: 0.79rem; line-height: 1.45; margin-top: 2px; opacity: 0.92; }
    .prop-op-banner.is-rental { background: #ecfdf5; border-color: #86efac; border-left: 4px solid #16a34a; color: #14532d; }
    .prop-op-banner.is-rental i { color: #16a34a; }
    .prop-op-banner.is-sale { background: #eff6ff; border-color: #93c5fd; border-left: 4px solid #1d4ed8; color: #1e3a8a; }
    .prop-op-banner.is-sale i { color: #1d4ed8; }
    .prop-op-banner.is-both {
        background: linear-gradient(135deg, #ecfdf5 0%, #fefce8 100%);
        border-color: #eab308; border-left: 4px solid #1b5e20; color: #0f172a;
    }
    .prop-op-banner.is-both i { color: #ca8a04; }
    .prop-op-banner.is-other { background: #fffbeb; border-color: #fde68a; border-left: 4px solid #d97706; color: #78350f; }
    .prop-op-banner.is-other i { color: #d97706; }

    .prop-op-tag {
        display: inline-flex; align-items: center; padding: 1.5px 7px; border-radius: 999px;
        font-size: 0.68rem; font-weight: 800; letter-spacing: 0.02em; white-space: nowrap;
    }
    .prop-op-tag.tag-sale { background: #dbeafe; color: #1e40af; }
    .prop-op-tag.tag-rental { background: #dcfce7; color: #166534; }
    .prop-op-tag.tag-both { background: #f1f5f9; color: #475569; }

    /* Tarjetas de sección */
    .prop-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        scroll-margin-top: 130px;
    }
    .prop-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 12px 12px 0 0;
    }
    .prop-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .prop-step-num {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #2e7d32;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.92rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .prop-card-title h6 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: #0f172a;
    }
    .prop-card-title small {
        display: block;
        color: #64748b;
        font-size: 0.82rem;
        margin-top: 2px;
    }
    .prop-code-pill {
        background: #e8f5e9;
        color: #1b5e20;
        border: 1px solid #c8e6c9;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 0.86rem;
    }
    .prop-card-body {
        padding: 20px;
    }

    /* Grids responsivos */
    .prop-grid {
        display: grid;
        gap: 16px;
    }
    .prop-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .prop-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .prop-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .prop-grid-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    .prop-grid-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }

    @media (max-width: 1280px) {
        .prop-grid-6 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .prop-grid-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .prop-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .prop-grid-6, .prop-grid-5, .prop-grid-4, .prop-grid-3, .prop-grid-2 {
            grid-template-columns: 1fr;
        }
        .prop-card-body { padding: 14px; }
        .prop-nav-sticky { top: 56px; }
    }

    /* Campos e inputs limpios (anula quirks de Materialize) */
    .prop-field {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }
    .prop-field > label,
    .prop-label-row > label {
        position: static !important;
        transform: none !important;
        font-size: 0.83rem !important;
        font-weight: 600;
        color: #334155 !important;
        margin: 0 !important;
        line-height: 1.3;
    }
    .prop-label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .prop-mini-add {
        border: 1px solid #2e7d32;
        background: #e8f5e9;
        color: #1b5e20;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        line-height: 1.4;
        transition: all 0.15s ease;
    }
    .prop-mini-add:hover {
        background: #2e7d32;
        color: #ffffff;
    }
    .req { color: #dc2626; font-weight: 700; }

    .prop-input,
    .prop-textarea,
    .prop-select {
        width: 100% !important;
        box-sizing: border-box !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 0 12px !important;
        height: 42px !important;
        line-height: 42px !important;
        font-size: 0.92rem !important;
        color: #0f172a !important;
        margin: 0 !important;
        box-shadow: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .prop-textarea {
        height: auto !important;
        min-height: 84px;
        padding: 10px 12px !important;
        line-height: 1.45 !important;
        resize: vertical;
        font-family: inherit;
    }
    .prop-input:focus,
    .prop-textarea:focus,
    .prop-select:focus {
        border-color: #2e7d32 !important;
        box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.14) !important;
        outline: none !important;
    }
    .prop-readonly {
        background: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 700;
        cursor: not-allowed;
    }

    /* Select2 limpio y consistente */
    .prop-form .select2-container {
        width: 100% !important;
    }
    .prop-form .select2-container--default .select2-selection--single {
        height: 42px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        display: flex;
        align-items: center;
    }
    .prop-form .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        line-height: 40px !important;
        padding-left: 12px !important;
        padding-right: 28px !important;
        font-size: 0.92rem;
    }
    .prop-form .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 6px !important;
    }
    .prop-form .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #2e7d32 !important;
        box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.14);
    }
    .select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
        z-index: 9999;
    }
    .select2-results__option {
        color: #1e293b !important;
        font-size: 0.9rem;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: #2e7d32 !important;
        color: #ffffff !important;
    }

    .prop-err {
        color: #dc2626;
        font-size: 0.79rem;
        font-weight: 600;
    }
    .prop-hint {
        color: #64748b;
        font-size: 0.78rem;
    }
    .prop-mt-10 { margin-top: 10px; }
    .prop-mt-12 { margin-top: 12px; }
    .prop-mt-16 { margin-top: 16px; }
    .oculta_tf { display: none !important; }

    /* Sub-divisores */
    .prop-subdivider {
        margin: 22px 0 14px;
        position: relative;
        text-align: left;
        border-bottom: 1px dashed #cbd5e1;
        line-height: 0.1em;
    }
    .prop-subdivider span {
        background: #ffffff;
        padding-right: 12px;
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #2e7d32;
    }

    /* Cajas de vista previa (Título / Dirección) */
    .prop-preview-box {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 10px 14px;
        color: #14532d;
    }
    .prop-preview-box i {
        color: #2e7d32;
        font-size: 20px;
        margin-top: 2px;
    }
    .prop-preview-box small {
        display: block;
        font-size: 0.76rem;
        color: #166534;
    }
    .prop-preview-box strong {
        display: block;
        font-size: 0.92rem;
        color: #0f172a;
        word-break: break-word;
    }

    /* Estudio Interactivo de Título Persuasivo */
    .prop-title-studio {
        background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 55%, #eff6ff 100%);
        border: 1.5px solid #bbf7d0;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 11px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, 0.04);
    }
    .prop-title-studio-custom {
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border-color: #bfdbfe;
    }
    .prop-title-studio-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .prop-title-studio-badge {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }
    .prop-title-studio-badge > i {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: linear-gradient(135deg, #15803d, #2e7d32);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(21, 128, 61, 0.25);
    }
    .prop-title-studio-custom .prop-title-studio-badge > i {
        background: linear-gradient(135deg, #0369a1, #1d4ed8);
        box-shadow: 0 3px 8px rgba(3, 105, 161, 0.25);
    }
    .prop-title-studio-badge strong,
    .prop-title-studio-badge label {
        display: block;
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }
    .prop-title-studio-badge small {
        display: block;
        font-size: 0.76rem;
        color: #475569;
        margin-top: 2px;
        line-height: 1.35;
    }
    .prop-title-studio-actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .prop-title-counter {
        font-size: 0.74rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 999px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        white-space: nowrap;
    }
    .prop-title-counter.is-warn {
        background: #fef3c7;
        color: #92400e;
        border-color: #fde68a;
    }
    .prop-title-use-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 8px;
        border: 1px solid #15803d;
        background: #ffffff;
        color: #15803d;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .prop-title-use-btn i { font-size: 15px; }
    .prop-title-use-btn:hover {
        background: #15803d;
        color: #ffffff;
    }
    .prop-title-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .prop-title-tab {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .prop-title-tab i { font-size: 15px; }
    .prop-title-tab:hover {
        border-color: #15803d;
        color: #15803d;
    }
    .prop-title-tab.is-active {
        background: linear-gradient(135deg, #15803d, #1b5e20);
        color: #ffffff;
        border-color: #15803d;
        box-shadow: 0 3px 10px rgba(21, 128, 61, 0.28);
    }
    .prop-title-output {
        background: #ffffff;
        border: 1.5px solid #86efac;
        border-left: 5px solid #15803d;
        border-radius: 9px;
        padding: 12px 15px;
    }
    .prop-title-output strong {
        display: block;
        font-size: 1.02rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.42;
        letter-spacing: -0.01em;
        word-break: break-word;
    }
    .prop-title-signals {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .prop-title-sig {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2.5px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #ffffff;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .prop-title-sig.is-dual {
        background: linear-gradient(135deg, #e0f2fe, #dcfce7);
        color: #0c4a6e;
        border-color: #7dd3fc;
    }
    .prop-title-sig.is-perk {
        background: #fefce8;
        color: #854d0e;
        border-color: #fde047;
    }
    .prop-title-sig.is-attr {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }
    .prop-title-sugg-wrap {
        margin-top: 2px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .prop-title-sugg-head {
        font-size: 0.77rem;
        font-weight: 700;
        color: #0369a1;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .prop-title-sugg-head i {
        font-size: 16px;
        vertical-align: middle;
    }
    .prop-title-sugg-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
    @media (max-width: 900px) {
        .prop-title-sugg-grid {
            grid-template-columns: 1fr;
        }
    }
    .prop-title-sugg-item {
        text-align: left;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 9px 12px;
        cursor: pointer;
        transition: all 0.16s ease;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .prop-title-sugg-item:hover {
        border-color: #15803d;
        background: #f0fdf4;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.12);
    }
    .prop-title-sugg-tag {
        font-size: 0.69rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #15803d;
    }
    .prop-title-sugg-text {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
    }

    /* Botones segmentados Sí / No */
    .prop-seg-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 3px;
        height: 42px;
        box-sizing: border-box;
    }
    .prop-seg-item {
        position: relative !important;
        margin: 0 !important;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .prop-seg-item input[type="radio"] {
        position: absolute !important;
        opacity: 0 !important;
        pointer-events: none;
    }
    .prop-seg-item span {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        padding: 0 6px !important;
        transition: all 0.15s ease;
    }
    .prop-seg-item span::before,
    .prop-seg-item span::after {
        display: none !important;
        content: none !important;
    }
    .prop-seg-item input[type="radio"]:checked + span {
        background: #2e7d32;
        color: #ffffff;
        box-shadow: 0 2px 4px rgba(46, 125, 50, 0.25);
    }
    .prop-seg-red input[type="radio"]:checked + span {
        background: #dc2626;
        box-shadow: 0 2px 4px rgba(220, 38, 38, 0.25);
    }

    /* Tabs de editores de texto */
    .prop-editor-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
    }
    .prop-etab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .prop-etab i { font-size: 17px; }
    .prop-etab.active {
        background: #2e7d32;
        color: #ffffff;
        border-color: #2e7d32;
    }
    .prop-etab-private.active {
        background: #b71c1c;
        border-color: #b71c1c;
    }
    .prop-etab-panel { display: none; }
    .prop-etab-panel.active { display: block; }
    .prop-editor-label {
        display: block;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    /* Bloques de atributos buscables */
    .prop-attr-group {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 16px;
        overflow: hidden;
    }
    .prop-attr-group:last-child { margin-bottom: 0; }
    .prop-attr-head {
        background: #f8fafc;
        padding: 10px 14px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .prop-attr-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
        font-size: 0.92rem;
    }
    .prop-attr-title i { color: #2e7d32; font-size: 20px; }
    .prop-attr-badge {
        background: #e8f5e9;
        color: #1b5e20;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .prop-attr-tools {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .prop-attr-search {
        width: 210px !important;
        max-width: 100%;
        height: 34px !important;
        line-height: 34px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 0 10px !important;
        font-size: 0.83rem !important;
        background: #ffffff !important;
        margin: 0 !important;
        box-shadow: none !important;
        color: #0f172a !important;
    }
    .prop-attr-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }
    .prop-attr-btn:hover { background: #f1f5f9; color: #0f172a; }

    .prop-attr-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 8px;
        padding: 12px 14px;
        max-height: 270px;
        overflow-y: auto;
        background: #ffffff;
    }
    .prop-check-chip {
        display: flex !important;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        user-select: none;
        transition: all 0.14s ease;
        background: #ffffff;
    }
    .prop-check-chip:hover {
        border-color: #86efac;
        background: #f0fdf4;
    }
    .prop-check-chip.is-checked {
        border-color: #2e7d32;
        background: #e8f5e9;
    }
    .prop-check-chip input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 16px;
        height: 16px;
        accent-color: #2e7d32;
        margin: 0;
        flex-shrink: 0;
    }
    .prop-check-mark { display: none; }
    .prop-check-text {
        font-size: 0.84rem !important;
        color: #1e293b !important;
        padding: 0 !important;
        line-height: 1.25 !important;
    }
    .prop-check-text::before,
    .prop-check-text::after { display: none !important; content: none !important; }
    .prop-empty-note { color: #64748b; font-size: 0.85rem; margin: 0; }

    /* Multimedia */
    .prop-media-box {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        background: #fafcff;
    }
    .prop-media-box-head {
        margin-bottom: 12px;
    }
    .prop-media-box-head strong {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.94rem;
        color: #0f172a;
    }
    .prop-media-box-head i { color: #2e7d32; font-size: 20px; }
    .prop-media-box-head small {
        display: block;
        color: #64748b;
        font-size: 0.8rem;
        margin-top: 2px;
    }
    .prop-main-photo-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 18px;
    }
    .prop-main-photo-preview {
        width: 200px;
        height: 140px;
        border-radius: 10px;
        border: 2px dashed #cbd5e1;
        overflow: hidden;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .prop-main-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .prop-photo-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #94a3b8;
        font-size: 0.8rem;
        gap: 4px;
    }
    .prop-photo-placeholder i { font-size: 32px; }

    .prop-upload-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #2e7d32;
        color: #ffffff !important;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.16s ease;
    }
    .prop-upload-btn:hover { background: #1b5e20; }
    .prop-upload-btn-outline {
        background: #ffffff;
        color: #2e7d32 !important;
        border: 2px dashed #2e7d32;
    }
    .prop-upload-btn-outline:hover { background: #e8f5e9; }
    .prop-file-name {
        margin: 8px 0 0;
        font-size: 0.82rem;
        color: #475569;
    }
    .prop-gallery-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .prop-btn-ghost-danger {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
    }
    .prop-btn-ghost-danger:hover { background: #fee2e2; }

    .prop-file-native {
        width: 100%;
        padding: 8px;
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        font-size: 0.84rem;
        color: #334155;
    }
    .prop-existing-file {
        margin-top: 6px;
        font-size: 0.82rem;
    }
    .prop-existing-file a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #1565c0;
        font-weight: 600;
    }
    .prop-existing-file i { font-size: 16px; }
    .prop-existing-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 8px;
    }
    .prop-existing-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.8rem;
    }
    .prop-existing-item a {
        color: #1565c0;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .prop-rm-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #dc2626;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
    }
    .prop-rm-tag input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        accent-color: #dc2626;
    }

    /* Galería Sortable */
    .image-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(126px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    .preview-item {
        position: relative;
        aspect-ratio: 1 / 1;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        cursor: grab;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .preview-item:hover {
        border-color: #2e7d32;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
    }
    .preview-item.sortable-ghost { opacity: 0.4; border-style: dashed; border-color: #2e7d32; }
    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.25s ease;
        cursor: zoom-in;
    }
    .preview-item.zoom img { transform: scale(1.75); cursor: zoom-out; }
    .preview-number {
        position: absolute;
        top: 6px;
        left: 6px;
        min-width: 24px;
        height: 22px;
        padding: 0 5px;
        background: rgba(15, 23, 42, 0.78);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        line-height: 22px;
        text-align: center;
        border-radius: 6px;
        z-index: 10;
    }
    .preview-item .remove {
        all: unset;
        position: absolute;
        top: 6px;
        right: 6px;
        width: 24px;
        height: 24px;
        background: rgba(220, 38, 38, 0.88);
        color: #ffffff;
        border-radius: 50%;
        font-size: 16px;
        font-weight: 700;
        line-height: 24px;
        text-align: center;
        cursor: pointer;
        z-index: 10;
    }
    .rotate-left, .rotate-right {
        position: absolute;
        bottom: 6px;
        width: 26px;
        height: 26px;
        background: rgba(15, 23, 42, 0.78);
        color: #ffffff;
        border-radius: 50%;
        font-size: 14px;
        line-height: 26px;
        text-align: center;
        cursor: pointer;
        z-index: 10;
    }
    .rotate-left { left: 6px; }
    .rotate-right { right: 6px; }
    .rotate-left:hover, .rotate-right:hover { background: #2e7d32; }

    /* Barra fija inferior */
    .prop-sticky-footer {
        position: sticky;
        bottom: 12px;
        z-index: 50;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 12px 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        margin-top: 8px;
    }
    .prop-sticky-footer-left,
    .prop-sticky-footer-right {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .prop-required-note {
        font-size: 0.82rem;
        color: #64748b;
    }
    .prop-btn-primary,
    .prop-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.16s ease;
    }
    .prop-btn-primary {
        background: #2e7d32;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(46, 125, 50, 0.28);
    }
    .prop-btn-primary:hover { background: #1b5e20; color: #ffffff; }
    .prop-btn-secondary {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
    }
    .prop-btn-secondary:hover { background: #e2e8f0; color: #0f172a; }

    /* Overlay de carga */
    #super-loading-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(3px);
        z-index: 999999;
        display: none;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .prop-loader-box {
        background: #ffffff;
        border-radius: 14px;
        padding: 28px 32px;
        max-width: 440px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
    }
    .prop-loader-icon {
        font-size: 46px;
        color: #2e7d32;
    }
    .prop-loader-title {
        margin: 10px 0 6px;
        color: #0f172a;
        font-weight: 700;
        font-size: 1.1rem;
    }
    .prop-loader-text {
        margin: 0 0 14px;
        color: #64748b;
        font-size: 0.88rem;
    }
    .prop-loader-bar-wrap {
        width: 100%;
        height: 10px;
        background: #dcfce7;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .prop-loader-bar-fill {
        height: 100%;
        width: 10%;
        background: linear-gradient(90deg, #16a34a, #2e7d32);
        border-radius: 999px;
        transition: width 0.2s ease;
    }
    .prop-loader-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #166534;
    }
    .prop-loader-cancel-btn {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        border-radius: 7px;
        padding: 4px 11px;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
    }
    .prop-loader-cancel-btn:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    /* Modales personalizados rápidos (independientes de Bootstrap) */
    .prop-custom-modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 100000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .prop-custom-modal.is-open { display: flex; }
    .prop-custom-modal-dialog {
        background: #ffffff;
        border-radius: 12px;
        max-width: 460px;
        width: 100%;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }
    .prop-custom-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        background: #1b5e20;
        color: #ffffff;
    }
    .prop-custom-modal-head h6 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        color: #ffffff;
    }
    .prop-modal-close {
        border: none;
        background: transparent;
        color: #ffffff;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
    }
    .prop-custom-modal-body { padding: 18px; }
    .prop-custom-modal-foot {
        padding: 12px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .prop-modal-feedback {
        margin-top: 10px;
        font-size: 0.84rem;
        font-weight: 600;
    }
    .prop-modal-feedback.is-error { color: #dc2626; }
    .prop-modal-feedback.is-ok { color: #15803d; }

    /* ==================== GESTIÓN INLINE ATRIBUTOS Y ENTIDADES CERCANAS ==================== */
    .prop-modal-lg { max-width: 780px !important; }
    .prop-modal-scroll { max-height: 72vh; overflow-y: auto; }
    .prop-inline-check {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 0.86rem;
        font-weight: 600;
        color: #1e293b;
    }
    .prop-inline-check input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 17px;
        height: 17px;
        accent-color: #2e7d32;
    }
    .prop-attr-badge-muted {
        background: #f1f5f9;
        color: #64748b;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .prop-attr-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: auto !important;
        white-space: nowrap;
        line-height: 1.2;
    }
    .prop-attr-btn i {
        font-size: 15px !important;
        margin: 0 !important;
        float: none !important;
        width: auto !important;
        line-height: 1 !important;
    }
    .prop-btn-add-inline {
        background: #2e7d32 !important;
        color: #ffffff !important;
        border-color: #2e7d32 !important;
    }
    .prop-btn-add-inline:hover { background: #1b5e20 !important; color: #ffffff !important; }
    .prop-btn-suggest {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        border-color: #bfdbfe !important;
    }
    .prop-btn-suggest:hover { background: #dbeafe !important; }
    .prop-btn-discover {
        background: #0f766e !important;
        color: #ffffff !important;
        border-color: #0f766e !important;
    }
    .prop-btn-discover:hover { background: #115e59 !important; }
    .prop-toggle-inactive.is-active {
        background: #fef3c7 !important;
        color: #92400e !important;
        border-color: #f59e0b !important;
    }

    /* Tarjetas adaptables de Atributos según longitud de caracteres (anula fixed-height de Materialize) */
    .prop-attr-grid {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: stretch !important;
        align-content: flex-start !important;
        gap: 8px !important;
        padding: 12px 14px !important;
        max-height: 400px !important;
        overflow-y: auto !important;
        background: #ffffff;
    }
    .prop-item-card {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex: 0 1 auto;
        width: auto;
        max-width: 100%;
        min-height: 36px;
        height: auto;
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #ffffff;
        box-sizing: border-box;
        transition: all 0.14s ease;
    }
    .prop-item-card:hover { border-color: #86efac; background: #f8fff9; }
    .prop-item-card.is-checked { border-color: #2e7d32; background: #e8f5e9; }
    .prop-item-card.is-inactive { border-color: #fde68a; background: #fffbeb; }
    .prop-item-card.is-trashed { border-color: #fecaca; background: #fef2f2; opacity: 0.92; }
    .prop-item-main {
        display: inline-flex !important;
        align-items: center;
        gap: 7px;
        flex: 0 1 auto;
        min-width: 0;
        cursor: pointer;
        margin: 0 !important;
        padding: 0 !important;
        height: auto !important;
        line-height: 1.35 !important;
    }
    .prop-item-main input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 16px !important;
        height: 16px !important;
        margin: 0 !important;
        accent-color: #2e7d32;
        flex-shrink: 0;
    }
    .prop-item-main [type="checkbox"] + span,
    .prop-item-main [type="checkbox"] + span.prop-item-text,
    .prop-inline-check [type="checkbox"] + span,
    .prop-suggest-chip [type="checkbox"] + span {
        position: static !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        height: auto !important;
        min-height: 0 !important;
        line-height: 1.35 !important;
        font-size: 0.84rem !important;
        color: #1e293b !important;
        font-weight: 500;
        display: inline-block !important;
        vertical-align: middle;
        white-space: normal !important;
        overflow-wrap: break-word;
        word-break: normal;
    }
    .prop-item-main [type="checkbox"] + span::before,
    .prop-item-main [type="checkbox"] + span::after,
    .prop-inline-check [type="checkbox"] + span::before,
    .prop-inline-check [type="checkbox"] + span::after,
    .prop-suggest-chip [type="checkbox"] + span::before,
    .prop-suggest-chip [type="checkbox"] + span::after {
        display: none !important;
        content: none !important;
    }
    .prop-item-text {
        font-size: 0.84rem !important;
        color: #1e293b !important;
        font-weight: 500;
        line-height: 1.35 !important;
        height: auto !important;
        padding-left: 0 !important;
    }
    .prop-state-tag {
        display: inline-block;
        font-size: 0.67rem;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 999px;
        margin-left: 5px;
        vertical-align: middle;
    }
    .prop-tag-inactive { background: #fef3c7; color: #92400e; }
    .prop-tag-trashed { background: #fee2e2; color: #991b1b; }
    .prop-item-actions {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        flex-shrink: 0;
    }
    .prop-ic-btn {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        border: 1px solid transparent;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
        transition: all 0.14s ease;
    }
    .prop-ic-btn i { font-size: 15px; }
    .prop-ic-btn:hover { background: #e2e8f0; color: #0f172a; }
    .prop-ic-edit:hover { background: #fef3c7; color: #b45309; }
    .prop-ic-move:hover { background: #e0f2fe; color: #0369a1; }
    .prop-ic-toggle:hover { background: #dcfce7; color: #15803d; }
    .prop-ic-del:hover { background: #fee2e2; color: #b91c1c; }
    .prop-ic-restore { background: #dcfce7; color: #15803d; }
    .prop-ic-restore:hover { background: #16a34a; color: #ffffff; }

    /* Barra de filtros y modos de Entidades Cercanas */
    .prop-ent-filterbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        background: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
    }
    .prop-ent-modes {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    .prop-mode-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.79rem;
        font-weight: 600;
        cursor: pointer;
    }
    .prop-mode-btn i { font-size: 15px; }
    .prop-mode-btn.active {
        background: #1b5e20;
        color: #ffffff;
        border-color: #1b5e20;
    }
    .prop-ent-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .prop-ent-select {
        height: 34px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 0 8px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.81rem !important;
        min-width: 135px;
    }
    .prop-ent-context-bar {
        padding: 7px 14px;
        font-size: 0.8rem;
        color: #475569;
        background: #fafcff;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Grilla de tarjetas de Entidades Existentes */
    .prop-ent-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 10px;
        padding: 14px;
        max-height: 430px;
        overflow-y: auto;
        background: #ffffff;
    }
    @media (max-width: 680px) {
        .prop-ent-grid { grid-template-columns: 1fr; }
    }
    .prop-ent-card {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        transition: all 0.14s ease;
    }
    .prop-ent-card:hover { border-color: #86efac; box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06); }
    .prop-ent-card.is-checked { border-color: #2e7d32; background: #f0fdf4; }
    .prop-ent-card.is-inactive { border-color: #fde68a; background: #fffbeb; }
    .prop-ent-card.is-trashed { border-color: #fecaca; background: #fef2f2; }
    .prop-ent-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
    }
    .prop-ent-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        padding-left: 24px;
    }
    .prop-ent-pill {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
    }
    .prop-ent-pill-dist { background: #dcfce7; color: #166534; }
    .prop-ent-pill-type { background: #e0f2fe; color: #0369a1; }
    .prop-ent-addr {
        padding-left: 24px;
        font-size: 0.76rem;
        color: #64748b;
        line-height: 1.3;
    }

    /* Panel Descubrimiento Profundo (Nuevas Entidades por Crear) */
    .prop-discover-panel {
        background: #f0fdfa;
        border-bottom: 2px solid #99f6e4;
        padding: 14px;
    }
    .prop-discover-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .prop-discover-head strong {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #115e59;
        font-size: 0.9rem;
    }
    .prop-discover-head small {
        display: block;
        color: #0f766e;
        font-size: 0.78rem;
        margin-top: 2px;
    }
    .prop-discover-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }
    .prop-discover-status {
        margin-top: 10px;
        font-size: 0.82rem;
        color: #134e4a;
        font-weight: 600;
    }
    .prop-discover-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 10px;
        margin-top: 10px;
        max-height: 340px;
        overflow-y: auto;
    }
    .prop-poi-card {
        background: #ffffff;
        border: 1px solid #99f6e4;
        border-radius: 9px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .prop-poi-card.is-existing { border-color: #cbd5e1; background: #f8fafc; }
    .prop-poi-title {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.86rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }
    .prop-poi-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
    }

    /* Catálogo sugerido */
    .prop-suggest-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .prop-suggest-sec {
        margin-bottom: 14px;
    }
    .prop-suggest-sec h6 {
        margin: 0 0 8px;
        font-size: 0.88rem;
        font-weight: 700;
        color: #1b5e20;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 4px;
    }
    .prop-suggest-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }
    .prop-suggest-chip {
        display: inline-flex !important;
        align-items: center;
        gap: 7px;
        flex: 0 1 auto;
        max-width: 100%;
        height: auto !important;
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.81rem;
        color: #1e293b;
        cursor: pointer;
    }
    .prop-suggest-chip.is-exists {
        background: #f1f5f9;
        color: #64748b;
        cursor: default;
    }
    .prop-suggest-chip input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 15px;
        height: 15px;
        accent-color: #2e7d32;
    }
    .prop-opt-label {
        display: inline-flex !important;
        align-items: center;
        gap: 5px;
    }
    .prop-opt-label i {
        font-size: 16px;
        color: #2e7d32;
        flex-shrink: 0;
    }

    /* ==================== SELECT2 MULTI-PERSONA CON FOTO, DOCUMENTO Y NOMBRE ==================== */
    .prop-form .select2-container--default .select2-selection--multiple {
        min-height: 44px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        padding: 4px 6px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 4px;
    }
    .prop-form .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #2e7d32 !important;
        box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.14) !important;
    }
    .prop-form .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 5px;
        padding: 0 !important;
        margin: 0 !important;
        width: 100%;
    }
    .prop-form .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #f0fdf4 !important;
        border: 1px solid #86efac !important;
        color: #14532d !important;
        border-radius: 999px !important;
        padding: 3px 9px 3px 5px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        max-width: 100%;
        line-height: 1.25 !important;
    }
    .prop-form .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #166534 !important;
        font-weight: 800 !important;
        margin-right: 2px !important;
        font-size: 15px !important;
        line-height: 1 !important;
    }
    .prop-form .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #dc2626 !important;
    }
    .prop-form .select2-container--default .select2-search--inline {
        flex: 1 1 120px;
        min-width: 110px;
    }
    .prop-form .select2-container--default .select2-search--inline .select2-search__field {
        margin: 0 !important;
        padding: 4px 6px !important;
        height: 30px !important;
        line-height: 30px !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
        font-size: 0.86rem !important;
        color: #0f172a !important;
        width: 100% !important;
    }

    /* Item desplegable de Persona (foto + nombre + documento) */
    .prop-person-opt {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 3px 2px;
    }
    .prop-person-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #cbd5e1;
        flex-shrink: 0;
        background: #f1f5f9;
    }
    .prop-person-initials {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #1b5e20;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        letter-spacing: 0.3px;
    }
    .prop-person-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
        line-height: 1.25;
    }
    .prop-person-name {
        font-size: 0.87rem;
        font-weight: 700;
        color: inherit;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .prop-person-sub {
        font-size: 0.75rem;
        opacity: 0.86;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-top: 2px;
    }
    .prop-person-doc {
        background: rgba(15, 23, 42, 0.08);
        padding: 1px 6px;
        border-radius: 999px;
        font-weight: 700;
    }
    .select2-results__option--highlighted .prop-person-doc {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    /* Chip seleccionado de Persona dentro del multi-select */
    .prop-person-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
    }
    .prop-person-chip-img {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #86efac;
        flex-shrink: 0;
    }
    .prop-person-chip-init {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #1b5e20;
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .prop-person-chip-txt {
        font-size: 0.8rem;
        font-weight: 700;
        color: #14532d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 240px;
    }
    .prop-person-chip-doc {
        font-size: 0.72rem;
        font-weight: 600;
        color: #166534;
        background: #dcfce7;
        padding: 1px 6px;
        border-radius: 999px;
        white-space: nowrap;
    }
</style>
