<style>
/* ============================================================================
   CMI SUITE DE SIMULADORES INMOBILIARIOS COLOMBIA 2026 — DESIGN SYSTEM
   Contraste WCAG AAA · Responsivo · Listo para impresión / PDF
   ============================================================================ */
.cmi-sim-page {
    background: #f8fafc;
    padding-bottom: 56px;
}

.cmi-sim-hero {
    background: linear-gradient(135deg, #0b1f14 0%, #14532d 55%, #1b5e20 100%);
    color: #ffffff;
    padding: 36px 0 32px;
    margin-bottom: 24px;
    border-bottom: 4px solid #6eb04f;
}

.cmi-sim-hero .breadcrumb {
    background: transparent !important;
    padding: 0 !important;
    margin: 0 0 14px !important;
    font-size: 13px;
}

.cmi-sim-hero .breadcrumb > li > a {
    color: #bbf7d0 !important;
    text-decoration: none;
    font-weight: 600;
}

.cmi-sim-hero .breadcrumb > li.active,
.cmi-sim-hero .breadcrumb > li + li:before {
    color: rgba(255, 255, 255, 0.72) !important;
}

.cmi-sim-hero-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}

.cmi-sim-hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fef08a !important;
    padding: 5px 13px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.cmi-sim-hero h1 {
    color: #ffffff !important;
    font-size: 30px;
    font-weight: 900;
    margin: 0 0 8px !important;
    border: none !important;
    line-height: 1.2;
}

.cmi-sim-hero p.cmi-sim-lead {
    color: rgba(255, 255, 255, 0.92);
    font-size: 15px;
    margin: 0;
    max-width: 760px;
    line-height: 1.55;
}

/* Barra de Indicadores Oficiales Colombia 2026 */
.cmi-law-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.16);
}

.cmi-law-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(15, 23, 42, 0.36);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #ffffff !important;
    padding: 6px 12px;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
}

.cmi-law-chip strong {
    color: #86efac;
    font-weight: 800;
}

/* Navegación rápida entre los 10 simuladores */
.cmi-sim-switcher {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 12px 14px;
    margin-bottom: 24px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
}

.cmi-sim-switcher-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.cmi-sim-switcher-label {
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    margin-right: 4px;
    white-space: nowrap;
}

.cmi-sim-pill-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    color: #1e293b !important;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    text-decoration: none !important;
    transition: all 0.16s ease;
    white-space: nowrap;
}

.cmi-sim-pill-link:hover {
    background: #ecfdf5;
    border-color: #86efac;
    color: #14532d !important;
}

.cmi-sim-pill-link.active {
    background: #1b5e20 !important;
    border-color: #1b5e20 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(27, 94, 32, 0.25);
}

/* Grid principal 2 columnas (Formulario + Resultados) */
.cmi-sim-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    gap: 24px;
    align-items: start;
}
.cmi-sim-grid > *,
.cmi-sim-form-row > *,
.cmi-res-kpis > *,
.cmi-sim-actions-row > * {
    min-width: 0;
    max-width: 100%;
}

@media (max-width: 991px) {
    .cmi-sim-grid {
        grid-template-columns: minmax(0, 1fr);
    }
    .cmi-sim-hero h1 {
        font-size: 24px;
    }
}

.cmi-sim-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 26px;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
}

.cmi-sim-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid #f1f5f9;
}

.cmi-sim-card-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #ecfdf5;
    color: #1b5e20;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.cmi-sim-card-title h2 {
    margin: 0 !important;
    padding: 0 !important;
    border: none !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
}

.cmi-sim-card-title small {
    display: block;
    color: #64748b;
    font-size: 12.5px;
    margin-top: 2px;
}

/* Controles de formulario */
.cmi-sim-form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 14px;
}

.cmi-sim-form-row.cols-1 {
    grid-template-columns: 1fr;
}

.cmi-sim-form-row.cols-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

@media (max-width: 640px) {
    .cmi-sim-form-row,
    .cmi-sim-form-row.cols-3 {
        grid-template-columns: minmax(0, 1fr);
    }
    .cmi-sim-card {
        padding: 16px;
    }
}

.cmi-sim-field label {
    display: block;
    font-size: 12.5px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 6px;
}

.cmi-sim-field .cmi-sim-hint {
    display: block;
    font-size: 11.5px;
    color: #64748b;
    margin-top: 4px;
    line-height: 1.4;
}

.cmi-sim-input,
select.cmi-sim-select {
    width: 100% !important;
    height: 44px !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 10px !important;
    padding: 0 12px !important;
    font-size: 14.5px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    background-color: #ffffff !important;
    box-shadow: none !important;
    box-sizing: border-box;
    opacity: 1 !important;
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
}

select.cmi-sim-select {
    display: block !important;
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    padding-right: 36px !important;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2314532d'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right 11px center !important;
    background-size: 18px 18px !important;
    text-overflow: ellipsis;
}

select.cmi-sim-select option {
    color: #0f172a !important;
    background-color: #ffffff !important;
    font-weight: 600;
}

/* Protección defensiva si bootstrap-select llegara a envolver un select del simulador */
.bootstrap-select.cmi-sim-select {
    width: 100% !important;
    height: auto !important;
    border: none !important;
    padding: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}
.bootstrap-select.cmi-sim-select > button.dropdown-toggle {
    width: 100% !important;
    height: 44px !important;
    background: #ffffff !important;
    color: #0f172a !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 10px !important;
    padding: 0 34px 0 12px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    box-shadow: none !important;
    text-shadow: none !important;
}
.bootstrap-select.cmi-sim-select > button.dropdown-toggle .filter-option,
.bootstrap-select.cmi-sim-select > button.dropdown-toggle .bs-caret,
.bootstrap-select.cmi-sim-select > button.dropdown-toggle .caret {
    color: #0f172a !important;
    opacity: 1 !important;
}
.bootstrap-select.cmi-sim-select .dropdown-menu {
    background: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14) !important;
}
.bootstrap-select.cmi-sim-select .dropdown-menu li a {
    color: #0f172a !important;
    font-weight: 600 !important;
    padding: 8px 12px !important;
}
.bootstrap-select.cmi-sim-select .dropdown-menu li.selected a,
.bootstrap-select.cmi-sim-select .dropdown-menu li a:hover {
    background: #1b5e20 !important;
    color: #ffffff !important;
}

.cmi-sim-input:focus,
select.cmi-sim-select:focus {
    outline: none !important;
    border-color: #1b5e20 !important;
    box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.14) !important;
}

/* Chips de valores rápidos */
.cmi-preset-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 7px;
}

.cmi-preset-chip {
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #334155 !important;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s ease;
}

.cmi-preset-chip:hover {
    background: #1b5e20;
    border-color: #1b5e20;
    color: #ffffff !important;
}

/* Tabs internos (Ej: Pesos vs UVR, Comprar vs Arrendar, etc.) */
.cmi-sim-seg {
    display: flex;
    gap: 6px;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.cmi-sim-seg-btn {
    flex: 1 1 auto;
    border: none;
    background: transparent;
    color: #475569 !important;
    font-size: 13px;
    font-weight: 800;
    padding: 9px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.16s ease;
    text-align: center;
}

.cmi-sim-seg-btn.active {
    background: #1b5e20 !important;
    color: #ffffff !important;
    box-shadow: 0 3px 10px rgba(27, 94, 32, 0.22);
}

/* Botones de acción (Contraste garantizado) */
.cmi-sim-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 11px;
    background: linear-gradient(135deg, #14532d 0%, #1b5e20 60%, #2e7d32 100%);
    color: #ffffff !important;
    font-size: 15px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(27, 94, 32, 0.26);
    transition: transform 0.16s ease, filter 0.16s ease;
    margin-top: 6px;
}

.cmi-sim-btn-primary:hover {
    transform: translateY(-1px);
    filter: brightness(1.07);
    color: #ffffff !important;
}

.cmi-sim-actions-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-top: 16px;
}

@media (max-width: 520px) {
    .cmi-sim-actions-row {
        grid-template-columns: minmax(0, 1fr);
    }
}

.cmi-sim-btn-wa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 14px;
    border-radius: 10px;
    background: #16a34a;
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 800;
    text-decoration: none !important;
    border: none;
    cursor: pointer;
    transition: background 0.16s ease;
}

.cmi-sim-btn-wa:hover {
    background: #15803d;
    color: #ffffff !important;
}

.cmi-sim-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 14px;
    border-radius: 10px;
    background: #ffffff;
    color: #0f172a !important;
    border: 1.5px solid #cbd5e1;
    font-size: 13.5px;
    font-weight: 800;
    text-decoration: none !important;
    cursor: pointer;
    transition: all 0.16s ease;
}

.cmi-sim-btn-outline:hover {
    border-color: #1b5e20;
    color: #1b5e20 !important;
    background: #f0fdf4;
}

/* Panel de Resultados */
.cmi-res-hero {
    background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
    color: #ffffff;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 18px;
}

.cmi-res-hero-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #bbf7d0;
    margin-bottom: 4px;
}

.cmi-res-hero-value {
    font-size: 32px;
    font-weight: 900;
    color: #ffffff;
    line-height: 1.15;
    margin-bottom: 6px;
}

.cmi-res-hero-sub {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.86);
    line-height: 1.45;
}

.cmi-res-kpis {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}

@media (max-width: 520px) {
    .cmi-res-kpis {
        grid-template-columns: minmax(0, 1fr);
    }
    .cmi-res-hero-value {
        font-size: 24px;
        word-break: break-word;
    }
}

.cmi-res-kpi {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    padding: 12px 14px;
}

.cmi-res-kpi > span {
    display: block;
    font-size: 11.5px;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 3px;
}

.cmi-res-kpi strong {
    display: block;
    font-size: 16.5px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
}

.cmi-res-kpi strong span {
    display: inline !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    color: inherit !important;
    margin: 0 !important;
}

.cmi-res-kpi.is-green {
    background: #f0fdf4;
    border-color: #bbf7d0;
}

.cmi-res-kpi.is-green strong {
    color: #14532d;
}

.cmi-res-kpi.is-amber {
    background: #fffbeb;
    border-color: #fde68a;
}

.cmi-res-kpi.is-amber strong {
    color: #92400e;
}

/* Lista detallada de rubros */
.cmi-res-list {
    list-style: none;
    padding: 0;
    margin: 0 0 16px;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    overflow: hidden;
}

.cmi-res-list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 14px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13.5px;
    color: #334155;
    background: #ffffff;
}

.cmi-res-list li:last-child {
    border-bottom: none;
}

.cmi-res-list li.is-total {
    background: #f0fdf4;
    font-weight: 800;
    color: #14532d;
    font-size: 14.5px;
}

.cmi-res-list li strong {
    color: #0f172a;
    white-space: nowrap;
}

.cmi-res-list li.is-total strong {
    color: #14532d;
}

/* Alertas / Veredictos */
.cmi-sim-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 11px;
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 14px;
}

.cmi-sim-alert.is-success {
    background: #ecfdf5;
    border: 1px solid #86efac;
    color: #14532d;
}

.cmi-sim-alert.is-warning {
    background: #fffbeb;
    border: 1px solid #fcd34d;
    color: #78350f;
}

.cmi-sim-alert.is-danger {
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
}

.cmi-sim-alert.is-info {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1e3a8a;
}

.cmi-sim-alert i {
    font-size: 17px;
    margin-top: 2px;
    flex-shrink: 0;
}

/* Tabla de amortización / comparativa */
.cmi-sim-table-wrap {
    margin-top: 22px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    overflow-x: auto;
}

.cmi-sim-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.cmi-sim-table th {
    background: #14532d;
    color: #ffffff;
    font-weight: 700;
    padding: 10px 12px;
    text-align: right;
    white-space: nowrap;
}

.cmi-sim-table th:first-child {
    text-align: left;
    border-radius: 8px 0 0 0;
}

.cmi-sim-table th:last-child {
    border-radius: 0 8px 0 0;
}

.cmi-sim-table td {
    padding: 9px 12px;
    border-bottom: 1px solid #f1f5f9;
    text-align: right;
    color: #1e293b;
    font-weight: 600;
}

.cmi-sim-table td:first-child {
    text-align: left;
    font-weight: 800;
    color: #0f172a;
}

.cmi-sim-table tbody tr:nth-child(even) {
    background: #f8fafc;
}

/* Nota legal inferior */
.cmi-legal-box {
    margin-top: 24px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #1b5e20;
    border-radius: 12px;
    padding: 18px 20px;
    font-size: 12.8px;
    color: #475569;
    line-height: 1.6;
}

.cmi-legal-box h4 {
    margin: 0 0 8px;
    font-size: 14.5px;
    font-weight: 800;
    color: #0f172a;
}

.cmi-legal-box ul {
    margin: 0;
    padding-left: 18px;
}

.cmi-legal-box li {
    margin-bottom: 4px;
}

/* Plantilla copiable (ej. Aviso Ley 820) */
.cmi-copy-box {
    background: #f8fafc;
    border: 1.5px dashed #94a3b8;
    border-radius: 11px;
    padding: 14px;
    font-size: 13px;
    color: #1e293b;
    white-space: pre-wrap;
    line-height: 1.55;
    margin-top: 10px;
}

@media print {
    .navigation, .cmi-sim-switcher, .cmi-sim-actions-row, .cmi-preset-chips, .floatWapp, footer, #page-footer {
        display: none !important;
    }
    .cmi-sim-page {
        background: #ffffff !important;
    }
    .cmi-sim-hero {
        background: #14532d !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
