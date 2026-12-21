@php
    $cfg = config('colombia_real_estate', []);
    $smmlv2026 = (float) ($cfg['smmlv'] ?? 1750905);
    $uvt2026 = (float) ($cfg['uvt'] ?? 52374);
    $ipc2026 = (float) ($cfg['ipc_arriendos_pct'] ?? 5.10);
    $visTopSmmlv = (float) ($cfg['vis_smmlv_default'] ?? 135);
    $visTopCop = $visTopSmmlv * $smmlv2026;
    $timbreUvt20k = 20000 * $uvt2026;
    $timbreUvt50k = 50000 * $uvt2026;

    $simIsDual = isset($isDualOp) ? (bool) $isDualOp : (method_exists($inmueble, 'isDualOperation') && $inmueble->isDualOperation());
    $simIsSale = isset($isSaleOp) ? (bool) $isSaleOp : (method_exists($inmueble, 'isSaleOperation') ? $inmueble->isSaleOperation() : false);
    $simIsRental = isset($isRentalOp) ? (bool) $isRentalOp : (method_exists($inmueble, 'isRentalOperation') ? $inmueble->isRentalOperation() : false);

    $rawSale = is_numeric($inmueble->sale_price) ? (float) $inmueble->sale_price : 0.0;
    $rawRent = is_numeric($inmueble->rental_price) ? (float) $inmueble->rental_price : 0.0;
    $rawAdmin = is_numeric($inmueble->administration_price) ? (float) $inmueble->administration_price : 0.0;
    $simAdminIncluded = (($inmueble->admin_included ?? 'No') === 'Si');

    // Si el estado no clasificó claramente, deducir por precios registrados
    if (!$simIsSale && !$simIsRental) {
        if ($rawSale > 0 && $rawRent > 0) {
            $simIsDual = true;
            $simIsSale = true;
            $simIsRental = true;
        } elseif ($rawRent > 0) {
            $simIsRental = true;
        } else {
            $simIsSale = true;
        }
    }

    $initSalePrice = $rawSale > 0 ? round($rawSale) : ($rawRent > 0 ? round(($rawRent / 0.0052) / 1000000) * 1000000 : 320000000);
    $initRentPrice = $rawRent > 0 ? round($rawRent) : ($rawSale > 0 ? max(800000, round(($rawSale * 0.0052) / 50000) * 50000) : 1800000);
    $initAdminPrice = $rawAdmin > 0 ? round($rawAdmin) : 0;

    $defaultActiveTab = $simIsDual ? 'hipotecario' : ($simIsRental ? 'requisitos' : 'hipotecario');
    $simModeBadge = $simIsDual
        ? 'Venta y Arriendo (Simulador Combinado)'
        : ($simIsRental ? 'Inmueble en Arriendo · Ley 820/2003' : 'Inmueble en Venta · Ley 546 & SNR 2026');
    $simPropertyCode = (string) ($inmueble->code ?? $inmueble->id);
    $simPropertyTitle = (string) ($inmueble->title ?? 'Inmueble');
    $simPropertyUrl = url('detalle-de-inmueble', $inmueble);
@endphp

<style>
    /* ==================== SIMULADORES DINÁMICOS CON GRÁFICAS EN DETALLE DE INMUEBLE ==================== */
    .cmi-psim-card {
        background: #ffffff;
        border: 1px solid #d1e7d6;
        border-top: 4px solid #1b5e20;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.06);
    }
    .cmi-psim-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 2px solid #f1f5f9;
    }
    .cmi-psim-title-wrap h2 {
        margin: 0 0 4px;
        font-size: 20px;
        font-weight: 800;
        color: #14532d;
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .cmi-psim-title-wrap h2 .fa {
        color: #6EB04F;
    }
    .cmi-psim-title-wrap p {
        margin: 0;
        font-size: 13px;
        color: #475569;
    }
    .cmi-psim-mode-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        background: linear-gradient(135deg, #14532d, #1b5e20);
        color: #ffffff;
        white-space: nowrap;
    }
    .cmi-psim-mode-pill.is-dual {
        background: linear-gradient(135deg, #0369a1, #15803d);
    }
    .cmi-psim-mode-pill.is-rental {
        background: linear-gradient(135deg, #1b5e20, #15803d);
    }

    /* Barra de pestañas dinámicas */
    .cmi-psim-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .cmi-psim-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #1e293b;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .cmi-psim-tab-btn:hover {
        background: #ecfdf5;
        border-color: #6EB04F;
        color: #14532d;
    }
    .cmi-psim-tab-btn.is-active {
        background: #1b5e20;
        border-color: #14532d;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(27, 94, 32, 0.24);
    }
    .cmi-psim-tab-btn.is-active .fa {
        color: #fde047;
    }

    /* Paneles */
    .cmi-psim-panel {
        display: none;
        animation: cmiPsimFade 0.22s ease;
    }
    .cmi-psim-panel.is-active {
        display: block;
    }
    @keyframes cmiPsimFade {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .cmi-psim-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 991px) {
        .cmi-psim-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Caja de controles */
    .cmi-psim-controls {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .cmi-psim-field {
        margin-bottom: 13px;
    }
    .cmi-psim-field:last-child {
        margin-bottom: 0;
    }
    .cmi-psim-field label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }
    .cmi-psim-field label .cmi-psim-val-tag {
        color: #1b5e20;
        font-weight: 800;
        background: #dcfce7;
        padding: 1px 8px;
        border-radius: 999px;
        font-size: 11.5px;
    }
    .cmi-psim-input,
    .cmi-psim-select {
        width: 100%;
        height: 38px;
        padding: 6px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 700;
    }
    .cmi-psim-input:focus,
    .cmi-psim-select:focus {
        outline: none;
        border-color: #1b5e20;
        box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12);
    }
    .cmi-psim-range {
        width: 100%;
        accent-color: #1b5e20;
        cursor: pointer;
        margin-top: 4px;
    }
    .cmi-psim-inline-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    @media (max-width: 520px) {
        .cmi-psim-inline-2 {
            grid-template-columns: 1fr;
        }
    }

    /* Resultados + KPIs */
    .cmi-psim-results {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .cmi-psim-hero-kpi {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .cmi-psim-hero-kpi small {
        display: block;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #bbf7d0;
        font-weight: 700;
    }
    .cmi-psim-hero-kpi strong {
        display: block;
        font-size: 26px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.15;
        margin-top: 2px;
    }
    .cmi-psim-hero-sub {
        text-align: right;
    }
    .cmi-psim-hero-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(253, 224, 71, 0.18);
        border: 1px solid rgba(253, 224, 71, 0.48);
        color: #fde047;
        font-size: 11.5px;
        font-weight: 800;
    }
    .cmi-psim-kpis-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    @media (max-width: 576px) {
        .cmi-psim-kpis-row {
            grid-template-columns: 1fr 1fr;
        }
    }
    .cmi-psim-mini-kpi {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
    }
    .cmi-psim-mini-kpi small {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 2px;
    }
    .cmi-psim-mini-kpi strong {
        display: block;
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Contenedor de gráficas */
    .cmi-psim-charts-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    .cmi-psim-charts-row.is-single {
        grid-template-columns: 1fr;
    }
    @media (max-width: 767px) {
        .cmi-psim-charts-row {
            grid-template-columns: 1fr;
        }
    }
    .cmi-psim-chart-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px 14px;
    }
    .cmi-psim-chart-title {
        font-size: 12px;
        font-weight: 800;
        color: #334155;
        margin: 0 0 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .cmi-psim-chart-title .fa {
        color: #1b5e20;
    }
    .cmi-psim-chart-box {
        position: relative;
        width: 100%;
        height: 220px;
    }

    /* Alertas de viabilidad y notas legales */
    .cmi-psim-alert {
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.5;
    }
    .cmi-psim-alert-ok {
        background: #ecfdf5;
        border: 1px solid #86efac;
        color: #14532d;
    }
    .cmi-psim-alert-warn {
        background: #fffbeb;
        border: 1px solid #fcd34d;
        color: #92400e;
    }
    .cmi-psim-alert-info {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0c4a6e;
    }

    /* Pie del simulador (WhatsApp + enlaces a simuladores completos) */
    .cmi-psim-footer {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .cmi-psim-wa-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        background: #25D366;
        border: 1px solid #1da851;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25);
    }
    .cmi-psim-wa-btn:hover {
        background: #1ebe5d;
        color: #ffffff !important;
    }
    .cmi-psim-more-links {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .cmi-psim-more-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 8px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #1e293b !important;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none !important;
    }
    .cmi-psim-more-chip:hover {
        background: #1b5e20;
        border-color: #1b5e20;
        color: #ffffff !important;
    }
    .cmi-psim-legal-foot {
        margin-top: 12px;
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.5;
    }
</style>

<div class="cmi-psim-card" id="credit-simulators"
    data-sale-price="{{ (int) $initSalePrice }}"
    data-rent-price="{{ (int) $initRentPrice }}"
    data-admin-price="{{ (int) $initAdminPrice }}"
    data-admin-included="{{ $simAdminIncluded ? '1' : '0' }}"
    data-smmlv="{{ (int) $smmlv2026 }}"
    data-uvt="{{ (int) $uvt2026 }}"
    data-ipc="{{ $ipc2026 }}"
    data-vis-top="{{ (int) $visTopCop }}"
    data-code="{{ $simPropertyCode }}"
    data-title="{{ $simPropertyTitle }}"
    data-url="{{ $simPropertyUrl }}"
    data-default-tab="{{ $defaultActiveTab }}">

    <div class="cmi-psim-header">
        <div class="cmi-psim-title-wrap">
            <h2><i class="fa fa-bar-chart"></i> Simuladores Interactivos para este Inmueble (2026)</h2>
            <p>Precargados con los valores reales del inmueble <strong>Cód. {{ $simPropertyCode }}</strong> y normativa colombiana vigente (SMMLV 2026: ${{ number_format($smmlv2026, 0, ',', '.') }} · IPC: {{ number_format($ipc2026, 2, ',', '.') }}%).</p>
        </div>
        <span class="cmi-psim-mode-pill {{ $simIsDual ? 'is-dual' : ($simIsRental ? 'is-rental' : '') }}">
            <i class="fa {{ $simIsDual ? 'fa-exchange' : ($simIsRental ? 'fa-key' : 'fa-home') }}"></i>
            {{ $simModeBadge }}
        </span>
    </div>

    {{-- PESTAÑAS DINÁMICAS SEGÚN OPERACIÓN --}}
    <div class="cmi-psim-tabs" id="cmiPsimTabs" role="tablist">
        @if($simIsSale)
            <button type="button" class="cmi-psim-tab-btn {{ $defaultActiveTab === 'hipotecario' ? 'is-active' : '' }}" data-psim-tab="hipotecario" role="tab">
                <i class="fa fa-university"></i> Crédito Hipotecario
            </button>
            <button type="button" class="cmi-psim-tab-btn" data-psim-tab="gastos" role="tab">
                <i class="fa fa-balance-scale"></i> Gastos de Escrituración
            </button>
            <button type="button" class="cmi-psim-tab-btn" data-psim-tab="leasing" role="tab">
                <i class="fa fa-key"></i> Leasing Habitacional
            </button>
        @endif

        @if($simIsRental)
            <button type="button" class="cmi-psim-tab-btn {{ $defaultActiveTab === 'requisitos' ? 'is-active' : '' }}" data-psim-tab="requisitos" role="tab">
                <i class="fa fa-shield"></i> Requisitos y Póliza
            </button>
            <button type="button" class="cmi-psim-tab-btn" data-psim-tab="arriendo" role="tab">
                <i class="fa fa-line-chart"></i> Proyección IPC y Prorrateo
            </button>
        @endif

        @if($simIsSale || $simIsDual || $rawSale > 0)
            <button type="button" class="cmi-psim-tab-btn" data-psim-tab="rentabilidad" role="tab">
                <i class="fa fa-pie-chart"></i> Rentabilidad y Comprar vs Arrendar
            </button>
        @endif
    </div>

    {{-- ==================== PANEL 1: CRÉDITO HIPOTECARIO ==================== --}}
    @if($simIsSale)
        <div class="cmi-psim-panel {{ $defaultActiveTab === 'hipotecario' ? 'is-active' : '' }}" data-psim-panel="hipotecario">
            <div class="cmi-psim-grid">
                <div class="cmi-psim-controls">
                    <div class="cmi-psim-field">
                        <label for="psim_hip_price">Valor del Inmueble (COP) <span class="cmi-psim-val-tag" id="psim_hip_vis_tag">No VIS</span></label>
                        <input type="number" id="psim_hip_price" class="cmi-psim-input" value="{{ (int) $initSalePrice }}" min="30000000" step="1000000">
                    </div>

                    <div class="cmi-psim-field">
                        <label for="psim_hip_down">Cuota Inicial <span class="cmi-psim-val-tag" id="psim_hip_down_lbl">30%</span></label>
                        <input type="range" id="psim_hip_down" class="cmi-psim-range" min="10" max="70" step="5" value="{{ $initSalePrice <= $visTopCop ? 20 : 30 }}">
                    </div>

                    <div class="cmi-psim-inline-2">
                        <div class="cmi-psim-field">
                            <label for="psim_hip_years">Plazo <span class="cmi-psim-val-tag" id="psim_hip_years_lbl">15 años</span></label>
                            <input type="range" id="psim_hip_years" class="cmi-psim-range" min="5" max="30" step="1" value="15">
                        </div>
                        <div class="cmi-psim-field">
                            <label for="psim_hip_rate">Tasa E.A. (%) <span class="cmi-psim-val-tag" id="psim_hip_rate_lbl">11.5%</span></label>
                            <input type="number" id="psim_hip_rate" class="cmi-psim-input" value="11.5" min="4" max="24" step="0.1">
                        </div>
                    </div>

                    <div class="cmi-psim-field" style="margin-top:10px;">
                        <label for="psim_hip_mode">Sistema de Amortización</label>
                        <select id="psim_hip_mode" class="cmi-psim-select">
                            <option value="pesos" selected>Pesos — Cuota Fija (recomendado)</option>
                            <option value="uvr">UVR + IPC ({{ number_format($ipc2026, 2, ',', '.') }}% anual)</option>
                        </select>
                    </div>

                    <div class="cmi-psim-alert cmi-psim-alert-info" id="psim_hip_note" style="margin-top:12px;">
                        Incluye seguros estimados de vida deudor e incendio/terremoto según Ley 546 de 1999.
                    </div>
                </div>

                <div class="cmi-psim-results">
                    <div class="cmi-psim-hero-kpi">
                        <div>
                            <small>Cuota Mensual Estimada (con seguros)</small>
                            <strong id="psim_hip_monthly">$0</strong>
                        </div>
                        <div class="cmi-psim-hero-sub">
                            <span class="cmi-psim-hero-badge" id="psim_hip_ltv_badge">Financiación 70%</span>
                            <div style="font-size:11.5px;color:#e2e8f0;margin-top:4px;">Ingreso mín. sugerido: <strong style="display:inline;font-size:13px;" id="psim_hip_income">$0</strong></div>
                        </div>
                    </div>

                    <div class="cmi-psim-kpis-row">
                        <div class="cmi-psim-mini-kpi">
                            <small>Cuota Inicial</small>
                            <strong id="psim_hip_down_cop">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Monto Financiado</small>
                            <strong id="psim_hip_loan_cop">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Total Intereses</small>
                            <strong id="psim_hip_interest_cop">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-charts-row">
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-pie-chart"></i> Desglose del Costo Total</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartHipPie"></canvas></div>
                        </div>
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-bar-chart"></i> Capital vs Intereses por Año</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartHipBar"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== PANEL 2: GASTOS DE ESCRITURACIÓN ==================== --}}
        <div class="cmi-psim-panel" data-psim-panel="gastos">
            <div class="cmi-psim-grid">
                <div class="cmi-psim-controls">
                    <div class="cmi-psim-field">
                        <label for="psim_gas_price">Valor de Escritura / Compraventa (COP)</label>
                        <input type="number" id="psim_gas_price" class="cmi-psim-input" value="{{ (int) $initSalePrice }}" min="30000000" step="1000000">
                    </div>

                    <div class="cmi-psim-inline-2">
                        <div class="cmi-psim-field">
                            <label for="psim_gas_depto">Impuesto Registro Depto.</label>
                            <select id="psim_gas_depto" class="cmi-psim-select">
                                <option value="1.0" selected>Tolima / Bogotá / Cund. (1.0%)</option>
                                <option value="1.0">Antioquia / Valle / Santander (1.0%)</option>
                                <option value="0.5">Acto sin cuantía / Beneficio (0.5%)</option>
                            </select>
                        </div>
                        <div class="cmi-psim-field">
                            <label for="psim_gas_hipoteca">¿Compra con Crédito?</label>
                            <select id="psim_gas_hipoteca" class="cmi-psim-select">
                                <option value="1" selected>Sí (incluye hipoteca)</option>
                                <option value="0">No (pago de contado)</option>
                            </select>
                        </div>
                    </div>

                    <div class="cmi-psim-field" style="margin-top:10px;">
                        <label for="psim_gas_vis">¿Clasifica como Vivienda VIS?</label>
                        <select id="psim_gas_vis" class="cmi-psim-select">
                            <option value="0" {{ $initSalePrice > $visTopCop ? 'selected' : '' }}>No VIS (tarifa ordinaria SNR 2026)</option>
                            <option value="1" {{ $initSalePrice <= $visTopCop ? 'selected' : '' }}>Sí VIS (50% dto. derechos notariales)</option>
                        </select>
                    </div>

                    <div class="cmi-psim-alert cmi-psim-alert-info" id="psim_gas_timbre_note" style="margin-top:12px;">
                        Timbre Ley 2277/2022: Exento hasta 20.000 UVT (${{ number_format($timbreUvt20k, 0, ',', '.') }}).
                    </div>
                </div>

                <div class="cmi-psim-results">
                    <div class="cmi-psim-hero-kpi">
                        <div>
                            <small>Total Estimado Comprador</small>
                            <strong id="psim_gas_buyer">$0</strong>
                        </div>
                        <div class="cmi-psim-hero-sub">
                            <small style="color:#fde68a;">Total Estimado Vendedor</small>
                            <strong style="font-size:21px;" id="psim_gas_seller">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-kpis-row">
                        <div class="cmi-psim-mini-kpi">
                            <small>Notaría + IVA (50/50)</small>
                            <strong id="psim_gas_notaria">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Registro + ORIP</small>
                            <strong id="psim_gas_registro">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Retención 1% + Timbre</small>
                            <strong id="psim_gas_retencion">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-charts-row is-single">
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-balance-scale"></i> Comparativo Legal: Comprador vs Vendedor (SNR 2026)</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartGastos"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== PANEL 3: LEASING HABITACIONAL ==================== --}}
        <div class="cmi-psim-panel" data-psim-panel="leasing">
            <div class="cmi-psim-grid">
                <div class="cmi-psim-controls">
                    <div class="cmi-psim-field">
                        <label for="psim_lea_price">Valor del Inmueble (COP)</label>
                        <input type="number" id="psim_lea_price" class="cmi-psim-input" value="{{ (int) $initSalePrice }}" min="50000000" step="1000000">
                    </div>

                    <div class="cmi-psim-field">
                        <label for="psim_lea_down">Canon Inicial <span class="cmi-psim-val-tag" id="psim_lea_down_lbl">20%</span></label>
                        <input type="range" id="psim_lea_down" class="cmi-psim-range" min="15" max="50" step="5" value="20">
                    </div>

                    <div class="cmi-psim-inline-2">
                        <div class="cmi-psim-field">
                            <label for="psim_lea_opt">Opción de Compra</label>
                            <select id="psim_lea_opt" class="cmi-psim-select">
                                <option value="0">0%</option>
                                <option value="1">1%</option>
                                <option value="10" selected>10% (estándar)</option>
                                <option value="20">20%</option>
                                <option value="30">30%</option>
                            </select>
                        </div>
                        <div class="cmi-psim-field">
                            <label for="psim_lea_years">Plazo (años)</label>
                            <select id="psim_lea_years" class="cmi-psim-select">
                                <option value="10">10 años</option>
                                <option value="15" selected>15 años</option>
                                <option value="20">20 años</option>
                            </select>
                        </div>
                    </div>

                    <div class="cmi-psim-field" style="margin-top:10px;">
                        <label for="psim_lea_rate">Tasa E.A. Leasing (%)</label>
                        <input type="number" id="psim_lea_rate" class="cmi-psim-input" value="11.0" min="4" max="24" step="0.1">
                    </div>

                    <div class="cmi-psim-alert cmi-psim-alert-ok" style="margin-top:12px;">
                        <i class="fa fa-check-circle"></i> El Leasing Habitacional (Decreto 2555/2010) permite financiar hasta el <strong>80%</strong> incluso en vivienda No VIS y alivia la cuota inicial frente al hipotecario tradicional (70%).
                    </div>
                </div>

                <div class="cmi-psim-results">
                    <div class="cmi-psim-hero-kpi">
                        <div>
                            <small>Canon Mensual de Leasing (con seguros)</small>
                            <strong id="psim_lea_monthly">$0</strong>
                        </div>
                        <div class="cmi-psim-hero-sub">
                            <small style="color:#fde68a;">Opción de Compra al Final</small>
                            <strong style="font-size:20px;" id="psim_lea_opt_cop">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-kpis-row">
                        <div class="cmi-psim-mini-kpi">
                            <small>Canon Inicial (Leasing)</small>
                            <strong id="psim_lea_down_cop">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Ahorro en Inicial vs Hip.</small>
                            <strong id="psim_lea_save_down" style="color:#15803d;">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Ingreso Mín. Sugerido</small>
                            <strong id="psim_lea_income">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-charts-row is-single">
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-exchange"></i> Leasing Habitacional vs Crédito Hipotecario (Cuota Mensual)</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartLeasing"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== PANEL 4: REQUISITOS Y PÓLIZA DE ARRIENDO ==================== --}}
    @if($simIsRental)
        <div class="cmi-psim-panel {{ $defaultActiveTab === 'requisitos' ? 'is-active' : '' }}" data-psim-panel="requisitos">
            <div class="cmi-psim-grid">
                <div class="cmi-psim-controls">
                    <div class="cmi-psim-inline-2">
                        <div class="cmi-psim-field">
                            <label for="psim_req_canon">Canon Mensual (COP)</label>
                            <input type="number" id="psim_req_canon" class="cmi-psim-input" value="{{ (int) $initRentPrice }}" min="300000" step="50000">
                        </div>
                        <div class="cmi-psim-field">
                            <label for="psim_req_admin">Administración {{ $simAdminIncluded ? '(Incluida)' : '(Adicional)' }}</label>
                            <input type="number" id="psim_req_admin" class="cmi-psim-input" value="{{ $simAdminIncluded ? 0 : (int) $initAdminPrice }}" min="0" step="20000">
                        </div>
                    </div>

                    <div class="cmi-psim-field" style="margin-top:10px;">
                        <label for="psim_req_income">Tus Ingresos Mensuales Demostrables (COP)</label>
                        <input type="number" id="psim_req_income" class="cmi-psim-input" value="{{ (int) max(3500000, ($initRentPrice + ($simAdminIncluded ? 0 : $initAdminPrice)) * 2.2) }}" min="1000000" step="100000">
                    </div>

                    <div class="cmi-psim-field">
                        <label for="psim_req_profile">Perfil Laboral del Arrendatario</label>
                        <select id="psim_req_profile" class="cmi-psim-select">
                            <option value="empleado" selected>Empleado (Certificación laboral + 3 extractos)</option>
                            <option value="independiente">Independiente (RUT + Cámara/Declaración + 3 extractos)</option>
                            <option value="pensionado">Pensionado (Resolución + 3 desprendibles de pago)</option>
                        </select>
                    </div>

                    <div class="cmi-psim-alert cmi-psim-alert-ok" id="psim_req_verdict" style="margin-top:12px;">
                        Calculando viabilidad de ingresos...
                    </div>
                </div>

                <div class="cmi-psim-results">
                    <div class="cmi-psim-hero-kpi">
                        <div>
                            <small>Desembolso Mensual Total (Canon + Admón.)</small>
                            <strong id="psim_req_total_rent">$0</strong>
                        </div>
                        <div class="cmi-psim-hero-sub">
                            <span class="cmi-psim-hero-badge" id="psim_req_codeudor_badge">1 Codeudor Solvente</span>
                            <div style="font-size:11.5px;color:#e2e8f0;margin-top:4px;">Ingreso mín. exigido (2×): <strong style="display:inline;font-size:13px;" id="psim_req_min_income">$0</strong></div>
                        </div>
                    </div>

                    <div class="cmi-psim-kpis-row">
                        <div class="cmi-psim-mini-kpi">
                            <small>Estudio Aseguradora (est.)</small>
                            <strong id="psim_req_study">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Póliza Anual (50% + IVA)</small>
                            <strong id="psim_req_policy">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Esfuerzo de Ingreso</small>
                            <strong id="psim_req_ratio">0%</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-charts-row is-single">
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-check-square-o"></i> Evaluación Visual de Capacidad para Arrendar</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartReq"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== PANEL 5: PROYECCIÓN IPC Y PRORRATEO ==================== --}}
        <div class="cmi-psim-panel" data-psim-panel="arriendo">
            <div class="cmi-psim-grid">
                <div class="cmi-psim-controls">
                    <div class="cmi-psim-field">
                        <label for="psim_arr_canon">Canon Inicial Mensual (COP)</label>
                        <input type="number" id="psim_arr_canon" class="cmi-psim-input" value="{{ (int) $initRentPrice }}" min="300000" step="50000">
                    </div>

                    <div class="cmi-psim-field">
                        <label for="psim_arr_ipc">Incremento Anual IPC Ley 820 <span class="cmi-psim-val-tag" id="psim_arr_ipc_lbl">{{ number_format($ipc2026, 2, '.', '') }}%</span></label>
                        <input type="range" id="psim_arr_ipc" class="cmi-psim-range" min="2" max="12" step="0.1" value="{{ $ipc2026 }}">
                    </div>

                    <div class="cmi-psim-field">
                        <label for="psim_arr_days">Prorrateo Primer Mes (días ocupados) <span class="cmi-psim-val-tag" id="psim_arr_days_lbl">15 días</span></label>
                        <input type="range" id="psim_arr_days" class="cmi-psim-range" min="1" max="30" step="1" value="15">
                    </div>

                    <div class="cmi-psim-alert cmi-psim-alert-info" style="margin-top:12px;">
                        <i class="fa fa-gavel"></i> <strong>Art. 20 Ley 820 de 2003:</strong> En vivienda urbana el reajuste anual solo aplica cada 12 meses de ejecución y nunca puede superar el 100% del IPC del año anterior (<strong>{{ number_format($ipc2026, 2, ',', '.') }}%</strong> para 2026).
                    </div>
                </div>

                <div class="cmi-psim-results">
                    <div class="cmi-psim-hero-kpi">
                        <div>
                            <small>Prorrateo por <span id="psim_arr_days_txt">15</span> Días (Mes de Ingreso)</small>
                            <strong id="psim_arr_prorated">$0</strong>
                        </div>
                        <div class="cmi-psim-hero-sub">
                            <small style="color:#fde68a;">Canon Año 2 (+IPC)</small>
                            <strong style="font-size:20px;" id="psim_arr_year2">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-kpis-row">
                        <div class="cmi-psim-mini-kpi">
                            <small>Valor por Día</small>
                            <strong id="psim_arr_daily">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Canon Proyectado Año 5</small>
                            <strong id="psim_arr_year5">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Acumulado 5 Años</small>
                            <strong id="psim_arr_sum5">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-charts-row is-single">
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-line-chart"></i> Proyección Legal del Canon Mensual (5 Años · Ley 820)</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartArriendo"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== PANEL 6: RENTABILIDAD (ROI) Y COMPRAR VS ARRENDAR ==================== --}}
    @if($simIsSale || $simIsDual || $rawSale > 0)
        <div class="cmi-psim-panel" data-psim-panel="rentabilidad">
            <div class="cmi-psim-grid">
                <div class="cmi-psim-controls">
                    <div class="cmi-psim-field">
                        <label for="psim_roi_sale">Precio de Compra (COP)</label>
                        <input type="number" id="psim_roi_sale" class="cmi-psim-input" value="{{ (int) $initSalePrice }}" min="30000000" step="1000000">
                    </div>

                    <div class="cmi-psim-field">
                        <label for="psim_roi_rent">Canon de Arriendo Mensual (COP) <span class="cmi-psim-val-tag">{{ $rawRent > 0 ? 'Real' : 'Estimado 0.52%' }}</span></label>
                        <input type="number" id="psim_roi_rent" class="cmi-psim-input" value="{{ (int) $initRentPrice }}" min="300000" step="50000">
                    </div>

                    <div class="cmi-psim-inline-2">
                        <div class="cmi-psim-field">
                            <label for="psim_roi_apprec">Valorización Anual <span class="cmi-psim-val-tag" id="psim_roi_apprec_lbl">6.0%</span></label>
                            <input type="range" id="psim_roi_apprec" class="cmi-psim-range" min="2" max="12" step="0.5" value="6.0">
                        </div>
                        <div class="cmi-psim-field">
                            <label for="psim_roi_expenses">Gastos Propietario / año (%)</label>
                            <input type="number" id="psim_roi_expenses" class="cmi-psim-input" value="1.5" min="0" max="5" step="0.1">
                        </div>
                    </div>

                    <div class="cmi-psim-alert cmi-psim-alert-ok" id="psim_roi_insight" style="margin-top:12px;">
                        Analizando rentabilidad y patrimonio proyectado a 10 años...
                    </div>
                </div>

                <div class="cmi-psim-results">
                    <div class="cmi-psim-hero-kpi">
                        <div>
                            <small>Rentabilidad Bruta Anual (Yield)</small>
                            <strong id="psim_roi_gross">0.00%</strong>
                        </div>
                        <div class="cmi-psim-hero-sub">
                            <span class="cmi-psim-hero-badge" id="psim_roi_cap_badge">Cap Rate Neto: 0.00%</span>
                            <div style="font-size:11.5px;color:#e2e8f0;margin-top:4px;">Retorno estimado: <strong style="display:inline;font-size:13px;" id="psim_roi_payback">0 años</strong></div>
                        </div>
                    </div>

                    <div class="cmi-psim-kpis-row">
                        <div class="cmi-psim-mini-kpi">
                            <small>Valor Proyectado Año 10</small>
                            <strong id="psim_roi_val10" style="color:#15803d;">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Arriendo Acumulado 10 Años</small>
                            <strong id="psim_roi_rent10" style="color:#b45309;">$0</strong>
                        </div>
                        <div class="cmi-psim-mini-kpi">
                            <small>Ingreso Neto Mensual</small>
                            <strong id="psim_roi_net_month">$0</strong>
                        </div>
                    </div>

                    <div class="cmi-psim-charts-row is-single">
                        <div class="cmi-psim-chart-card">
                            <div class="cmi-psim-chart-title"><i class="fa fa-area-chart"></i> Comprar (Valor del Inmueble) vs Arrendar (Gasto Acumulado) a 10 Años</div>
                            <div class="cmi-psim-chart-box"><canvas id="cmiChartRoi"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- PIE DEL SIMULADOR: WHATSAPP CON RESUMEN + ACCESOS A LOS 10 SIMULADORES --}}
    <div class="cmi-psim-footer">
        <a href="{{ $waDirectUrl ?? 'https://wa.me/573203052255' }}" id="cmiPsimWaCta" target="_blank" rel="noopener" class="cmi-psim-wa-btn">
            <i class="fa fa-whatsapp" style="font-size:17px;"></i> Enviar esta Simulación por WhatsApp
        </a>
        <div class="cmi-psim-more-links">
            <span style="font-size:11.5px;color:#64748b;font-weight:700;">Más simuladores:</span>
            @if($simIsSale)
                <a href="{{ route('frontoffice.simulador-capacidad') }}" class="cmi-psim-more-chip"><i class="fa fa-calculator"></i> Capacidad</a>
                <a href="{{ route('frontoffice.simulador-cartera') }}" class="cmi-psim-more-chip"><i class="fa fa-exchange"></i> Cartera</a>
                <a href="{{ route('frontoffice.simulador-ganancia') }}" class="cmi-psim-more-chip"><i class="fa fa-percent"></i> Ganancia Ocasional</a>
            @endif
            @if($simIsRental)
                <a href="{{ route('frontoffice.simulador-canon-arriendo') }}" class="cmi-psim-more-chip"><i class="fa fa-gavel"></i> Tope Canon 1%</a>
                <a href="{{ route('frontoffice.simulador-incremento-arriendo') }}" class="cmi-psim-more-chip"><i class="fa fa-line-chart"></i> Reajuste IPC</a>
            @endif
            <a href="{{ route('frontoffice.simulador-rentabilidad') }}" class="cmi-psim-more-chip"><i class="fa fa-pie-chart"></i> Simulador ROI Completo</a>
        </div>
    </div>

    <div class="cmi-psim-legal-foot">
        <i class="fa fa-info-circle"></i> Los cálculos son orientativos con base en normativa colombiana vigente 2026 (Ley 546/1999, Ley 820/2003, Ley 2277/2022, Tarifas SNR 2026 y SMMLV ${{ number_format($smmlv2026, 0, ',', '.') }}). Las tasas definitivas y aprobación dependen de la entidad financiera o aseguradora seleccionada.
    </div>
</div>

<script>
(function () {
    var root = document.getElementById('credit-simulators');
    if (!root) return;

    var SMMLV = parseFloat(root.getAttribute('data-smmlv')) || 1750905;
    var UVT = parseFloat(root.getAttribute('data-uvt')) || 52374;
    var IPC_DEFAULT = parseFloat(root.getAttribute('data-ipc')) || 5.10;
    var VIS_TOP = parseFloat(root.getAttribute('data-vis-top')) || (135 * SMMLV);
    var PROP_CODE = root.getAttribute('data-code') || '';
    var PROP_TITLE = root.getAttribute('data-title') || 'Inmueble';
    var PROP_URL = root.getAttribute('data-url') || window.location.href;
    var activeTab = root.getAttribute('data-default-tab') || 'hipotecario';

    var charts = {};
    var lastSummaryText = '';

    function fmtCOP(val) {
        var n = Math.round(Number(val) || 0);
        return '$' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function fmtShort(val) {
        var n = Number(val) || 0;
        if (Math.abs(n) >= 1000000000) return '$' + (n / 1000000000).toFixed(2).replace('.', ',') + 'MM';
        if (Math.abs(n) >= 1000000) return '$' + (n / 1000000).toFixed(1).replace('.', ',') + 'M';
        if (Math.abs(n) >= 1000) return '$' + Math.round(n / 1000) + 'K';
        return '$' + Math.round(n);
    }

    function eaToMonthly(eaPct) {
        return Math.pow(1 + (eaPct / 100), 1 / 12) - 1;
    }

    function pmt(principal, monthlyRate, months) {
        if (principal <= 0 || months <= 0) return 0;
        if (monthlyRate <= 0) return principal / months;
        var f = Math.pow(1 + monthlyRate, months);
        return principal * (monthlyRate * f) / (f - 1);
    }

    function setEl(id, text) {
        var el = document.getElementById(id);
        if (el) el.textContent = text;
    }

    function upsertChart(key, canvasId, config) {
        if (typeof window.Chart === 'undefined') return;
        var canvas = document.getElementById(canvasId);
        if (!canvas) return;
        if (charts[key]) {
            charts[key].destroy();
        }
        charts[key] = new window.Chart(canvas.getContext('2d'), config);
    }

    function updateWhatsAppLink(summary) {
        lastSummaryText = summary;
        var btn = document.getElementById('cmiPsimWaCta');
        if (!btn) return;
        var msg = 'Hola Consulta Mis Inmuebles, acabo de simular el inmueble Código ' + PROP_CODE + ' (' + PROP_TITLE + '):\n' + summary + '\nEnlace: ' + PROP_URL;
        btn.setAttribute('href', 'https://wa.me/573203052255?text=' + encodeURIComponent(msg));
    }

    /* -------- 1. CRÉDITO HIPOTECARIO -------- */
    function calcHipotecario() {
        var priceEl = document.getElementById('psim_hip_price');
        if (!priceEl) return;
        var price = Math.max(10000000, parseFloat(priceEl.value) || 0);
        var downPct = parseFloat(document.getElementById('psim_hip_down').value) || 30;
        var years = parseInt(document.getElementById('psim_hip_years').value, 10) || 15;
        var rateEA = parseFloat(document.getElementById('psim_hip_rate').value) || 11.5;
        var mode = document.getElementById('psim_hip_mode').value || 'pesos';

        var isVis = price <= VIS_TOP;
        var ltvPct = 100 - downPct;
        var maxLtv = isVis ? 80 : 70;
        var downCop = price * (downPct / 100);
        var loanCop = price - downCop;
        var months = years * 12;

        // En UVR la tasa real suele ser menor, pero el saldo se indexa al IPC
        var effRateEA = (mode === 'uvr') ? Math.max(5.5, rateEA - 3.5) : rateEA;
        var mRate = eaToMonthly(effRateEA);
        var baseCuota = pmt(loanCop, mRate, months);
        var seguros = (loanCop * 0.00055) + (price * 0.00022); // Vida deudor + Incendio/Terremoto aprox.
        var totalMonthly = baseCuota + seguros;

        var totalPaidCuotas = baseCuota * months;
        var totalInterests = Math.max(0, totalPaidCuotas - loanCop);
        var totalSeguros = seguros * months;

        // Si es UVR, estimar efecto acumulado IPC en intereses totales para la gráfica
        if (mode === 'uvr') {
            var uvrFactor = Math.pow(1 + (IPC_DEFAULT / 100), years / 2);
            totalInterests = Math.max(totalInterests, (baseCuota * months * uvrFactor) - loanCop);
        }

        var ratioCap = isVis ? 0.40 : 0.30; // Ley 546/1999: 40% VIS / 30% No VIS
        var reqIncome = totalMonthly / ratioCap;

        setEl('psim_hip_vis_tag', isVis ? 'Vivienda VIS (≤135 SMMLV)' : 'Vivienda No VIS');
        setEl('psim_hip_down_lbl', downPct + '%');
        setEl('psim_hip_years_lbl', years + ' años');
        setEl('psim_hip_rate_lbl', rateEA.toFixed(1) + '%');
        setEl('psim_hip_monthly', fmtCOP(totalMonthly) + '/mes');
        setEl('psim_hip_ltv_badge', 'Financiación ' + ltvPct + '% (máx. ' + maxLtv + '%)');
        setEl('psim_hip_income', fmtCOP(reqIncome) + '/mes');
        setEl('psim_hip_down_cop', fmtCOP(downCop));
        setEl('psim_hip_loan_cop', fmtCOP(loanCop));
        setEl('psim_hip_interest_cop', fmtCOP(totalInterests));

        var noteEl = document.getElementById('psim_hip_note');
        if (noteEl) {
            if (ltvPct > maxLtv) {
                noteEl.className = 'cmi-psim-alert cmi-psim-alert-warn';
                noteEl.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Por Ley 546/1999, para ' + (isVis ? 'VIS' : 'No VIS') + ' los bancos financian hasta el <strong>' + maxLtv + '%</strong> (cuota inicial mín. ' + (100 - maxLtv) + '%). Si deseas financiar 80%, revisa la pestaña <strong>Leasing Habitacional</strong>.';
            } else {
                noteEl.className = 'cmi-psim-alert cmi-psim-alert-ok';
                noteEl.innerHTML = '<i class="fa fa-check-circle"></i> Financiación dentro del tope legal (' + ltvPct + '% LTV). Incluye seguros aproximados de vida e incendio (' + fmtCOP(seguros) + '/mes).';
            }
        }

        // Gráfica 1: Doughnut Distribución Total
        upsertChart('hipPie', 'cmiChartHipPie', {
            type: 'doughnut',
            data: {
                labels: ['Cuota Inicial', 'Capital Financiado', 'Intereses', 'Seguros'],
                datasets: [{
                    data: [Math.round(downCop), Math.round(loanCop), Math.round(totalInterests), Math.round(totalSeguros)],
                    backgroundColor: ['#0ea5e9', '#1b5e20', '#f59e0b', '#64748b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (ctx) { return ctx.label + ': ' + fmtCOP(ctx.parsed); } } }
                }
            }
        });

        // Gráfica 2: Barras apiladas Capital vs Intereses por año (muestra hasta 6 hitos o todos los años)
        var labels = [], capData = [], intData = [];
        var bal = loanCop;
        var stepY = years > 15 ? 2 : 1;
        for (var y = 1; y <= years; y++) {
            var yCap = 0, yInt = 0;
            for (var m = 0; m < 12; m++) {
                var intr = bal * mRate;
                var cap = Math.min(bal, baseCuota - intr);
                bal = Math.max(0, bal - cap);
                yCap += cap;
                yInt += intr;
            }
            if (y === 1 || y === years || (y % stepY === 0)) {
                labels.push('Año ' + y);
                capData.push(Math.round(yCap));
                intData.push(Math.round(yInt));
            }
        }
        upsertChart('hipBar', 'cmiChartHipBar', {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Capital', data: capData, backgroundColor: '#1b5e20', borderRadius: 4 },
                    { label: 'Intereses', data: intData, backgroundColor: '#f59e0b', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true, ticks: { font: { size: 10 } } },
                    y: { stacked: true, ticks: { font: { size: 10 }, callback: function (v) { return fmtShort(v); } } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + fmtCOP(ctx.parsed.y); } } }
                }
            }
        });

        if (activeTab === 'hipotecario') {
            updateWhatsAppLink('• Simulación: Crédito Hipotecario (' + (mode === 'uvr' ? 'UVR' : 'Pesos') + ')\n• Valor: ' + fmtCOP(price) + ' | Cuota inicial: ' + downPct + '% (' + fmtCOP(downCop) + ')\n• Plazo: ' + years + ' años | Tasa: ' + rateEA + '% E.A.\n• Cuota mensual est.: ' + fmtCOP(totalMonthly));
        }
    }

    /* -------- 2. GASTOS DE ESCRITURACIÓN -------- */
    function calcGastos() {
        var priceEl = document.getElementById('psim_gas_price');
        if (!priceEl) return;
        var price = Math.max(10000000, parseFloat(priceEl.value) || 0);
        var regPct = parseFloat(document.getElementById('psim_gas_depto').value) || 1.0;
        var hasHip = document.getElementById('psim_gas_hipoteca').value === '1';
        var isVis = document.getElementById('psim_gas_vis').value === '1';

        // Derechos notariales 0.3% (50% dto si VIS) + copias + IVA 19% -> 50/50 Comprador/Vendedor
        var notariaBase = (price * 0.003) * (isVis ? 0.5 : 1.0);
        var copias = 195000;
        var notariaTotal = (notariaBase + copias) * 1.19;
        var notariaBuyer = notariaTotal / 2;
        var notariaSeller = notariaTotal / 2;

        // Acto de hipoteca adicional (asumido por comprador)
        var hipNotaria = hasHip ? ((price * 0.7 * 0.003 * (isVis ? 0.5 : 1.0)) * 1.19) : 0;
        var hipRegistro = hasHip ? (price * 0.7 * 0.005) : 0;

        // Registro departamental + ORIP (comprador)
        var impRegistro = price * (regPct / 100);
        var orip = price * 0.005;
        var totalRegistroBuyer = impRegistro + orip + hipRegistro;

        // Retención en la fuente 1% (vendedor persona natural)
        var retencion = price * 0.01;

        // Impuesto de Timbre Ley 2277/2022 (>20.000 UVT) -> suele dividirse 50/50
        var uvtVal = price / UVT;
        var timbre = 0;
        if (uvtVal > 50000) {
            timbre = ((uvtVal - 50000) * 0.03 + 450) * UVT;
        } else if (uvtVal > 20000) {
            timbre = (uvtVal - 20000) * 0.015 * UVT;
        }

        var totalBuyer = notariaBuyer + hipNotaria + totalRegistroBuyer + (timbre / 2);
        var totalSeller = notariaSeller + retencion + (timbre / 2);

        setEl('psim_gas_buyer', fmtCOP(totalBuyer));
        setEl('psim_gas_seller', fmtCOP(totalSeller));
        setEl('psim_gas_notaria', fmtCOP(notariaTotal + hipNotaria));
        setEl('psim_gas_registro', fmtCOP(totalRegistroBuyer));
        setEl('psim_gas_retencion', fmtCOP(retencion + timbre));

        var tNote = document.getElementById('psim_gas_timbre_note');
        if (tNote) {
            if (timbre > 0) {
                tNote.className = 'cmi-psim-alert cmi-psim-alert-warn';
                tNote.innerHTML = '<i class="fa fa-exclamation-circle"></i> Este valor supera las 20.000 UVT (' + fmtCOP(20000 * UVT) + '), por lo que aplica <strong>Impuesto de Timbre</strong> estimado de <strong>' + fmtCOP(timbre) + '</strong> (dividido 50/50 en la simulación).';
            } else {
                tNote.className = 'cmi-psim-alert cmi-psim-alert-ok';
                tNote.innerHTML = '<i class="fa fa-check-circle"></i> <strong>Exento de Impuesto de Timbre</strong> (valor inferior a 20.000 UVT = ' + fmtCOP(20000 * UVT) + ').' + (isVis ? ' Aplica <strong>50% descuento notarial VIS</strong>.' : '');
            }
        }

        upsertChart('gastos', 'cmiChartGastos', {
            type: 'bar',
            data: {
                labels: ['Comprador', 'Vendedor'],
                datasets: [
                    { label: 'Notaría + IVA', data: [Math.round(notariaBuyer + hipNotaria), Math.round(notariaSeller)], backgroundColor: '#0ea5e9', borderRadius: 4 },
                    { label: 'Registro + ORIP', data: [Math.round(totalRegistroBuyer), 0], backgroundColor: '#1b5e20', borderRadius: 4 },
                    { label: 'Retención 1%', data: [0, Math.round(retencion)], backgroundColor: '#f59e0b', borderRadius: 4 },
                    { label: 'Timbre', data: [Math.round(timbre / 2), Math.round(timbre / 2)], backgroundColor: '#ef4444', borderRadius: 4 }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true, ticks: { font: { size: 10 }, callback: function (v) { return fmtShort(v); } } },
                    y: { stacked: true, ticks: { font: { size: 12, weight: 'bold' } } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + fmtCOP(ctx.parsed.x); } } }
                }
            }
        });

        if (activeTab === 'gastos') {
            updateWhatsAppLink('• Simulación: Gastos de Escrituración 2026\n• Valor compraventa: ' + fmtCOP(price) + '\n• Total comprador est.: ' + fmtCOP(totalBuyer) + '\n• Total vendedor est.: ' + fmtCOP(totalSeller));
        }
    }

    /* -------- 3. LEASING HABITACIONAL -------- */
    function calcLeasing() {
        var priceEl = document.getElementById('psim_lea_price');
        if (!priceEl) return;
        var price = Math.max(10000000, parseFloat(priceEl.value) || 0);
        var downPct = parseFloat(document.getElementById('psim_lea_down').value) || 20;
        var optPct = parseFloat(document.getElementById('psim_lea_opt').value) || 10;
        var years = parseInt(document.getElementById('psim_lea_years').value, 10) || 15;
        var rateEA = parseFloat(document.getElementById('psim_lea_rate').value) || 11.0;

        var downCop = price * (downPct / 100);
        var optCop = price * (optPct / 100);
        var loanCop = price - downCop;
        var months = years * 12;
        var mRate = eaToMonthly(rateEA);

        // Fórmula de canon de leasing con valor residual (opción de compra)
        var pvOpt = optCop / Math.pow(1 + mRate, months);
        var leasingNet = pmt(Math.max(0, loanCop - pvOpt), mRate, months);
        var seguros = (loanCop * 0.00055) + (price * 0.00022);
        var leasingMonthly = leasingNet + seguros;

        // Comparativo hipotecario tradicional (70% LTV, +0.5% tasa)
        var hipDown = price * 0.30;
        var hipLoan = price * 0.70;
        var hipMonthly = pmt(hipLoan, eaToMonthly(rateEA + 0.5), months) + ((hipLoan * 0.00055) + (price * 0.00022));
        var saveDown = Math.max(0, hipDown - downCop);

        setEl('psim_lea_down_lbl', downPct + '%');
        setEl('psim_lea_monthly', fmtCOP(leasingMonthly) + '/mes');
        setEl('psim_lea_opt_cop', fmtCOP(optCop));
        setEl('psim_lea_down_cop', fmtCOP(downCop));
        setEl('psim_lea_save_down', saveDown > 0 ? fmtCOP(saveDown) : 'Igual o mayor');
        setEl('psim_lea_income', fmtCOP(leasingMonthly / 0.30) + '/mes');

        upsertChart('leasing', 'cmiChartLeasing', {
            type: 'bar',
            data: {
                labels: ['Canon / Cuota Mensual', 'Cuota Inicial / 10'],
                datasets: [
                    { label: 'Leasing Habitacional (' + (100 - downPct) + '% LTV)', data: [Math.round(leasingMonthly), Math.round(downCop / 10)], backgroundColor: '#1b5e20', borderRadius: 6 },
                    { label: 'Hipotecario Tradicional (70% LTV)', data: [Math.round(hipMonthly), Math.round(hipDown / 10)], backgroundColor: '#0ea5e9', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { ticks: { font: { size: 10 }, callback: function (v) { return fmtShort(v); } } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var realVal = ctx.dataIndex === 1 ? ctx.parsed.y * 10 : ctx.parsed.y;
                                return ctx.dataset.label + ': ' + fmtCOP(realVal);
                            }
                        }
                    }
                }
            }
        });

        if (activeTab === 'leasing') {
            updateWhatsAppLink('• Simulación: Leasing Habitacional 2026\n• Valor: ' + fmtCOP(price) + ' | Inicial: ' + downPct + '% (' + fmtCOP(downCop) + ')\n• Opción de compra: ' + optPct + '% (' + fmtCOP(optCop) + ') | Plazo: ' + years + ' años\n• Canon mensual est.: ' + fmtCOP(leasingMonthly));
        }
    }

    /* -------- 4. REQUISITOS Y PÓLIZA DE ARRIENDO -------- */
    function calcRequisitos() {
        var canonEl = document.getElementById('psim_req_canon');
        if (!canonEl) return;
        var canon = Math.max(100000, parseFloat(canonEl.value) || 0);
        var admin = Math.max(0, parseFloat(document.getElementById('psim_req_admin').value) || 0);
        var income = Math.max(0, parseFloat(document.getElementById('psim_req_income').value) || 0);
        var profile = document.getElementById('psim_req_profile').value || 'empleado';

        var totalRent = canon + admin;
        var minIncome = totalRent * 2;
        var studyFee = Math.round(Math.max(55000, totalRent * 0.055));
        var policyAnnual = Math.round(totalRent * 0.50 * 1.19);
        var ratio = income > 0 ? (totalRent / income) * 100 : 100;

        var codeudorTxt = totalRent > (2 * SMMLV)
            ? 'Codeudor con Finca Raíz (canon > 2 SMMLV)'
            : '1 Codeudor Solvente (ingresos ≥ 2×)';

        setEl('psim_req_total_rent', fmtCOP(totalRent) + '/mes');
        setEl('psim_req_min_income', fmtCOP(minIncome) + '/mes');
        setEl('psim_req_codeudor_badge', codeudorTxt);
        setEl('psim_req_study', fmtCOP(studyFee));
        setEl('psim_req_policy', fmtCOP(policyAnnual));
        setEl('psim_req_ratio', ratio.toFixed(1) + '%');

        var verdictEl = document.getElementById('psim_req_verdict');
        var meets = income >= minIncome;
        if (verdictEl) {
            var docs = profile === 'empleado'
                ? 'cédula, carta laboral vigente y 3 últimos extractos'
                : (profile === 'independiente' ? 'cédula, RUT actualizado, declaración de renta/cámara y 3 últimos extractos' : 'cédula, resolución de pensión y 3 últimos desprendibles');
            if (meets) {
                verdictEl.className = 'cmi-psim-alert cmi-psim-alert-ok';
                verdictEl.innerHTML = '<i class="fa fa-check-circle"></i> <strong>¡Cumples el perfil de ingresos!</strong> Tus ingresos (' + fmtCOP(income) + ') superan el mínimo exigido (' + fmtCOP(minIncome) + '). Prepara: ' + docs + '.';
            } else {
                verdictEl.className = 'cmi-psim-alert cmi-psim-alert-warn';
                verdictEl.innerHTML = '<i class="fa fa-info-circle"></i> <strong>Sugerencia:</strong> Te faltan <strong>' + fmtCOP(minIncome - income) + '</strong> para completar el 2×. Puedes <strong>sumar ingresos con tu pareja o un coarrendatario</strong>. Documentos: ' + docs + '.';
            }
        }

        upsertChart('req', 'cmiChartReq', {
            type: 'bar',
            data: {
                labels: ['Canon + Admón.', 'Ingreso Mínimo (2×)', 'Tus Ingresos'],
                datasets: [{
                    label: 'COP / mes',
                    data: [Math.round(totalRent), Math.round(minIncome), Math.round(income)],
                    backgroundColor: ['#0ea5e9', '#f59e0b', meets ? '#16a34a' : '#dc2626'],
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { font: { size: 10 }, callback: function (v) { return fmtShort(v); } } },
                    y: { ticks: { font: { size: 11, weight: 'bold' } } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: function (ctx) { return fmtCOP(ctx.parsed.x) + '/mes'; } } }
                }
            }
        });

        if (activeTab === 'requisitos') {
            updateWhatsAppLink('• Simulación: Requisitos de Arriendo\n• Canon + Admón.: ' + fmtCOP(totalRent) + '/mes\n• Ingreso mínimo 2×: ' + fmtCOP(minIncome) + ' | Mis ingresos: ' + fmtCOP(income) + '\n• Perfil: ' + profile + ' | ' + codeudorTxt);
        }
    }

    /* -------- 5. PROYECCIÓN IPC Y PRORRATEO -------- */
    function calcArriendo() {
        var canonEl = document.getElementById('psim_arr_canon');
        if (!canonEl) return;
        var canon = Math.max(100000, parseFloat(canonEl.value) || 0);
        var ipc = parseFloat(document.getElementById('psim_arr_ipc').value) || IPC_DEFAULT;
        var days = parseInt(document.getElementById('psim_arr_days').value, 10) || 15;

        var daily = canon / 30;
        var prorated = daily * days;

        var labels = [], values = [], sum5 = 0;
        var cur = canon;
        for (var y = 1; y <= 5; y++) {
            labels.push('Año ' + y);
            values.push(Math.round(cur));
            sum5 += cur * 12;
            cur = cur * (1 + ipc / 100);
        }

        setEl('psim_arr_ipc_lbl', ipc.toFixed(2) + '%');
        setEl('psim_arr_days_lbl', days + (days === 1 ? ' día' : ' días'));
        setEl('psim_arr_days_txt', String(days));
        setEl('psim_arr_prorated', fmtCOP(prorated));
        setEl('psim_arr_daily', fmtCOP(daily) + '/día');
        setEl('psim_arr_year2', fmtCOP(values[1]) + '/mes');
        setEl('psim_arr_year5', fmtCOP(values[4]) + '/mes');
        setEl('psim_arr_sum5', fmtCOP(sum5));

        upsertChart('arriendo', 'cmiChartArriendo', {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Canon Mensual Proyectado (IPC ' + ipc.toFixed(1) + '%)',
                    data: values,
                    borderColor: '#1b5e20',
                    backgroundColor: 'rgba(110, 176, 79, 0.18)',
                    fill: true,
                    tension: 0.32,
                    pointRadius: 5,
                    pointBackgroundColor: '#14532d'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { ticks: { font: { size: 10 }, callback: function (v) { return fmtShort(v); } } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (ctx) { return 'Canon: ' + fmtCOP(ctx.parsed.y) + '/mes'; } } }
                }
            }
        });

        if (activeTab === 'arriendo') {
            updateWhatsAppLink('• Simulación: Proyección IPC y Prorrateo (Ley 820)\n• Canon inicial: ' + fmtCOP(canon) + '/mes\n• Prorrateo ' + days + ' días: ' + fmtCOP(prorated) + '\n• Año 2 (+' + ipc.toFixed(1) + '%): ' + fmtCOP(values[1]) + '/mes');
        }
    }

    /* -------- 6. RENTABILIDAD (ROI) Y COMPRAR VS ARRENDAR -------- */
    function calcRoi() {
        var saleEl = document.getElementById('psim_roi_sale');
        if (!saleEl) return;
        var sale = Math.max(10000000, parseFloat(saleEl.value) || 0);
        var rent = Math.max(100000, parseFloat(document.getElementById('psim_roi_rent').value) || 0);
        var apprec = parseFloat(document.getElementById('psim_roi_apprec').value) || 6.0;
        var expPct = parseFloat(document.getElementById('psim_roi_expenses').value) || 1.5;

        var annualGross = rent * 12;
        var annualExp = sale * (expPct / 100);
        var annualNet = Math.max(0, annualGross - annualExp);
        var grossYield = (annualGross / sale) * 100;
        var capRate = (annualNet / sale) * 100;
        var payback = annualNet > 0 ? (sale / annualNet) : 0;

        var labels = [], propValues = [], cumRents = [];
        var curVal = sale;
        var curRent = rent;
        var accRent = 0;
        for (var y = 1; y <= 10; y++) {
            curVal = curVal * (1 + apprec / 100);
            accRent += curRent * 12;
            curRent = curRent * (1 + IPC_DEFAULT / 100);
            labels.push('Año ' + y);
            propValues.push(Math.round(curVal));
            cumRents.push(Math.round(accRent));
        }

        setEl('psim_roi_apprec_lbl', apprec.toFixed(1) + '%');
        setEl('psim_roi_gross', grossYield.toFixed(2) + '% E.A.');
        setEl('psim_roi_cap_badge', 'Cap Rate Neto: ' + capRate.toFixed(2) + '%');
        setEl('psim_roi_payback', payback > 0 ? (payback.toFixed(1) + ' años') : 'N/A');
        setEl('psim_roi_val10', fmtCOP(propValues[9]));
        setEl('psim_roi_rent10', fmtCOP(cumRents[9]));
        setEl('psim_roi_net_month', fmtCOP(annualNet / 12) + '/mes');

        var insightEl = document.getElementById('psim_roi_insight');
        if (insightEl) {
            var totalReturn = capRate + apprec;
            insightEl.innerHTML = '<i class="fa fa-trophy"></i> Retorno total combinado (Cap Rate + Valorización): <strong>' + totalReturn.toFixed(1) + '% anual</strong>. En 10 años, este inmueble proyecta valer <strong>' + fmtCOP(propValues[9]) + '</strong> frente a <strong>' + fmtCOP(cumRents[9]) + '</strong> pagados en arriendo.';
        }

        upsertChart('roi', 'cmiChartRoi', {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Valor Proyectado del Inmueble (Comprar)',
                        data: propValues,
                        borderColor: '#1b5e20',
                        backgroundColor: 'rgba(27, 94, 32, 0.14)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4
                    },
                    {
                        label: 'Arriendo Acumulado Pagado (Arrendar)',
                        data: cumRents,
                        borderColor: '#d97706',
                        backgroundColor: 'rgba(217, 119, 6, 0.12)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { ticks: { font: { size: 10 }, callback: function (v) { return fmtShort(v); } } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + fmtCOP(ctx.parsed.y); } } }
                }
            }
        });

        if (activeTab === 'rentabilidad') {
            updateWhatsAppLink('• Simulación: Rentabilidad & Comprar vs Arrendar\n• Venta: ' + fmtCOP(sale) + ' | Arriendo: ' + fmtCOP(rent) + '/mes\n• Rentabilidad Bruta: ' + grossYield.toFixed(2) + '% | Cap Rate Neto: ' + capRate.toFixed(2) + '%\n• Valor proyectado 10 años: ' + fmtCOP(propValues[9]));
        }
    }

    function runActiveTab() {
        if (activeTab === 'hipotecario') calcHipotecario();
        else if (activeTab === 'gastos') calcGastos();
        else if (activeTab === 'leasing') calcLeasing();
        else if (activeTab === 'requisitos') calcRequisitos();
        else if (activeTab === 'arriendo') calcArriendo();
        else if (activeTab === 'rentabilidad') calcRoi();
    }

    // Listeners de pestañas
    root.querySelectorAll('[data-psim-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            activeTab = this.getAttribute('data-psim-tab');
            root.querySelectorAll('[data-psim-tab]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            root.querySelectorAll('[data-psim-panel]').forEach(function (p) {
                p.classList.toggle('is-active', p.getAttribute('data-psim-panel') === activeTab);
            });
            runActiveTab();
        });
    });

    // Listeners de inputs en tiempo real
    function bindGroup(ids, fn) {
        ids.forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', fn);
            el.addEventListener('change', fn);
        });
    }
    bindGroup(['psim_hip_price', 'psim_hip_down', 'psim_hip_years', 'psim_hip_rate', 'psim_hip_mode'], calcHipotecario);
    bindGroup(['psim_gas_price', 'psim_gas_depto', 'psim_gas_hipoteca', 'psim_gas_vis'], calcGastos);
    bindGroup(['psim_lea_price', 'psim_lea_down', 'psim_lea_opt', 'psim_lea_years', 'psim_lea_rate'], calcLeasing);
    bindGroup(['psim_req_canon', 'psim_req_admin', 'psim_req_income', 'psim_req_profile'], calcRequisitos);
    bindGroup(['psim_arr_canon', 'psim_arr_ipc', 'psim_arr_days'], calcArriendo);
    bindGroup(['psim_roi_sale', 'psim_roi_rent', 'psim_roi_apprec', 'psim_roi_expenses'], calcRoi);

    // Cargar Chart.js v4 de manera asíncrona y renderizar gráficas en cuanto esté listo
    function bootstrapCharts() {
        if (typeof window.Chart !== 'undefined') {
            runActiveTab();
            return;
        }
        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js';
        script.async = true;
        script.onload = function () {
            runActiveTab();
        };
        script.onerror = function () {
            runActiveTab(); // Al menos mostrar todos los KPIs numéricos aunque falle el CDN
        };
        document.head.appendChild(script);
    }

    // Ejecutar cálculos numéricos inmediatos + inicializar gráficas
    runActiveTab();
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootstrapCharts);
    } else {
        bootstrapCharts();
    }
})();
</script>
