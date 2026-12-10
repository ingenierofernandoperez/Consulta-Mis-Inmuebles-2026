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
        margin: 0 0 16px;
        color: #64748b;
        font-size: 0.88rem;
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
</style>
