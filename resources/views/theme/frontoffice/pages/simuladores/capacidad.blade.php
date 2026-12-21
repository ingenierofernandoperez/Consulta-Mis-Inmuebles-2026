@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Capacidad de Compra y Endeudamiento Vivienda 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Descubre qué valor de casa o apartamento puedes comprar en Colombia 2026 según tus ingresos familiares, deudas, ahorros, cesantías y subsidios bajo la Ley 546 de 1999.')
@section('meta_keywords', 'capacidad de endeudamiento vivienda Colombia 2026, cuánto me presta el banco vivienda, presupuesto comprar casa Ibagué, Ley 546 cuota ingreso 30 40, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-capacidad.jpg')
@section('meta_image_alt', 'Simulador de Capacidad de Compra y Endeudamiento Vivienda 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'capacidad',
        'breadcrumb' => 'Capacidad de Compra',
        'lawBadge' => 'Decreto 145 de 2000 · Ley 546 de 1999 · SMMLV 2026',
        'heading' => 'Simulador de Capacidad de Compra y Endeudamiento',
        'lead' => 'Calcula el crédito máximo aprobable y el precio exacto de vivienda que puedes comprar en Colombia 2026 combinando tus ingresos familiares, ahorros, cesantías y subsidios.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-pie-chart"></i></span>
                    <div>
                        <h2>Tus Ingresos y Ahorros Disponibles</h2>
                        <small>Puedes sumar ingresos del hogar (pareja o grupo familiar).</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="cap_ingresos">Ingresos Mensuales del Hogar (COP)</label>
                        <input type="number" id="cap_ingresos" class="cmi-sim-input" value="7500000" min="1500000" step="500000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="cap_ingresos" data-preset-val="3500000">$3,5M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="cap_ingresos" data-preset-val="7500000">$7,5M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="cap_ingresos" data-preset-val="12000000">$12M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="cap_ingresos" data-preset-val="20000000">$20M</button>
                        </div>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cap_deudas">Cuotas Mensuales de Otras Deudas (COP)</label>
                        <input type="number" id="cap_deudas" class="cmi-sim-input" value="600000" min="0" step="100000">
                        <span class="cmi-sim-hint">Tarjetas, vehículo, créditos de consumo</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="cap_ahorros">Ahorros + Cesantías para Cuota Inicial (COP)</label>
                        <input type="number" id="cap_ahorros" class="cmi-sim-input" value="80000000" min="0" step="5000000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cap_subsidio">Subsidio Vivienda Disponible (COP)</label>
                        <select id="cap_subsidio" class="cmi-sim-select">
                            <option value="0">Sin subsidio ($0)</option>
                            <option value="{{ config('colombia_real_estate.smmlv') * 30 }}">30 SMMLV — Caja Compensación (${{ number_format(config('colombia_real_estate.smmlv') * 30, 0, ',', '.') }})</option>
                            <option value="{{ config('colombia_real_estate.smmlv') * 20 }}">20 SMMLV — Caja Compensación (${{ number_format(config('colombia_real_estate.smmlv') * 20, 0, ',', '.') }})</option>
                        </select>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-3">
                    <div class="cmi-sim-field">
                        <label for="cap_tipo">Destino</label>
                        <select id="cap_tipo" class="cmi-sim-select">
                            <option value="novis">No VIS (máx. 30% ing. · 70% LTV)</option>
                            <option value="vis">VIS (máx. 40% ing. · 80% LTV)</option>
                            <option value="leasing">Leasing (máx. 30% ing. · 80% LTV)</option>
                        </select>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cap_tasa">Tasa (% E.A.)</label>
                        <input type="number" id="cap_tasa" class="cmi-sim-input" value="11.5" min="5" max="24" step="0.1">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cap_plazo">Plazo (Años)</label>
                        <input type="number" id="cap_plazo" class="cmi-sim-input" value="20" min="5" max="30" step="1">
                    </div>
                </div>

                <button type="button" onclick="calcularCapacidad()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Calcular mi Presupuesto de Compra
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_capacidad">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Valor Máximo Recomendado de Inmueble a Comprar</div>
                    <div class="cmi-res-hero-value" id="cap_presupuesto_total">$0</div>
                    <div class="cmi-res-hero-sub" id="cap_hero_sub">Respetando tanto tu cuota inicial como tu límite legal de cuota mensual</div>
                </div>

                <div id="cap_alert" class="cmi-sim-alert is-success">
                    <i class="fa fa-check-circle"></i>
                    <span id="cap_alert_txt"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Crédito Máximo Aprobable</span>
                        <strong id="cap_credito_max">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Cuota Mensual Máxima Legal</span>
                        <strong id="cap_cuota_max">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Reserva Sugerida Escrituración (~2,5%)</span>
                        <strong id="cap_gastos_sug">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Clasificación del Presupuesto</span>
                        <strong id="cap_clasificacion">—</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Tope inmueble según tus ingresos (flujo mensual)</span><strong id="cap_por_ingresos">$0</strong></li>
                    <li><span>Tope inmueble según tus ahorros + subsidio (cuota inicial)</span><strong id="cap_por_inicial">$0</strong></li>
                    <li><span>Factor limitante actual</span><strong id="cap_limitante">—</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-sim-btn-outline" style="border-color:#1b5e20;color:#1b5e20 !important;">
                        <i class="fa fa-home"></i> Ver Inmuebles en Venta
                    </a>
                    <a id="cap_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Buscar Opciones por WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Regla Colombiana de Capacidad de Endeudamiento (2026)</h4>
            <ul>
                <li><strong>Decreto 145 de 2000 (Ley 546 de 1999):</strong> La cuota del crédito de vivienda no puede superar el <strong>30% del ingreso familiar</strong> en No VIS ni el <strong>40%</strong> en VIS, además de mantener el endeudamiento total financiero dentro de políticas de riesgo bancario (~45%–50%).</li>
                <li><strong>Tip de compra inteligente:</strong> Recuerda reservar adicionalmente cerca del <strong>2,5% del valor del inmueble</strong> para gastos de escrituración, impuesto de registro departamental y ORIP.</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    window.calcularCapacidad = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var ingresos = S.num('cap_ingresos', 7500000);
        var deudas = Math.max(0, S.num('cap_deudas', 0));
        var ahorros = Math.max(0, S.num('cap_ahorros', 80000000));
        var subsidio = Math.max(0, S.num('cap_subsidio', 0));
        var tipo = document.getElementById('cap_tipo').value;
        var tasaEA = S.num('cap_tasa', 11.5);
        var plazo = Math.min(30, Math.max(5, parseInt(document.getElementById('cap_plazo').value || '20', 10)));

        if (ingresos <= 0) return;

        var isVIS = tipo === 'vis';
        var maxRatio = isVIS ? 0.40 : 0.30;
        var maxLtv = (tipo === 'novis') ? 0.70 : 0.80;

        // Capacidad mensual respetando tope legal Ley 546 y tope global de endeudamiento (50% ingresos - deudas actuales)
        var cuotaPorLey = ingresos * maxRatio;
        var cuotaPorCapGlobal = Math.max(0, (ingresos * 0.50) - deudas);
        var cuotaMax = Math.min(cuotaPorLey, cuotaPorCapGlobal);

        // Descontar ~8% de seguros de la cuota disponible para estimar capital puro financiable
        var cuotaPura = cuotaMax * 0.92;
        var r = S.eaToMv(tasaEA);
        var n = plazo * 12;
        var factor = Math.pow(1 + r, n);
        var creditoPorIngresos = r > 0 ? cuotaPura * (factor - 1) / (r * factor) : (cuotaPura * n);

        var inicialTotal = ahorros + (isVIS ? subsidio : 0);
        var inmueblePorInicial = inicialTotal / (1 - maxLtv);
        var inmueblePorIngresos = creditoPorIngresos + inicialTotal;

        var presupuestoFinal = Math.min(inmueblePorInicial, inmueblePorIngresos);
        if (isVIS) {
            var topeVIS = L.smmlv * L.vis_smmlv;
            presupuestoFinal = Math.min(presupuestoFinal, topeVIS);
        }
        var creditoFinal = Math.max(0, Math.min(creditoPorIngresos, presupuestoFinal * maxLtv));
        var gastosSug = presupuestoFinal * 0.025;
        var smmlvEq = presupuestoFinal / L.smmlv;

        var clasif = smmlvEq <= L.vip_smmlv ? 'VIP (≤ 90 SMMLV)' : (smmlvEq <= L.vis_smmlv ? 'VIS (≤ 135 SMMLV)' : 'No VIS (' + Math.round(smmlvEq) + ' SMMLV)');
        var limitante = (inmueblePorInicial < inmueblePorIngresos)
            ? 'Cuota inicial disponible (subir ahorros o usar Leasing 80% amplía tu presupuesto)'
            : 'Capacidad de pago mensual (sumar ingresos familiares o reducir deudas amplía tu cupo)';

        S.setText('cap_presupuesto_total', S.cop(presupuestoFinal));
        S.setText('cap_hero_sub', 'Crédito estimado: ' + S.cop(creditoFinal) + ' + Recursos propios/subsidio: ' + S.cop(inicialTotal));
        S.setText('cap_credito_max', S.cop(creditoFinal));
        S.setText('cap_cuota_max', S.cop(cuotaMax) + '/mes');
        S.setText('cap_gastos_sug', S.cop(gastosSug));
        S.setText('cap_clasificacion', clasif);
        S.setText('cap_por_ingresos', S.cop(inmueblePorIngresos));
        S.setText('cap_por_inicial', S.cop(inmueblePorInicial));
        S.setText('cap_limitante', limitante);

        var al = document.getElementById('cap_alert');
        if (presupuestoFinal < 60000000) {
            al.className = 'cmi-sim-alert is-warning';
            S.setHtml('cap_alert_txt', '<strong>Recomendación:</strong> Tu presupuesto actual está ajustado. Revisa si puedes aplicar a subsidio de Caja de Compensación (hasta 30 SMMLV = ' + S.cop(L.smmlv * 30) + ') o sumar ingresos con un familiar.');
        } else {
            al.className = 'cmi-sim-alert is-success';
            S.setHtml('cap_alert_txt', '<strong>¡Perfil viable para compra!</strong> Puedes buscar inmuebles de hasta <strong>' + S.cop(presupuestoFinal) + '</strong> con una cuota máxima sostenible de <strong>' + S.cop(cuotaMax) + '/mes</strong>.');
        }

        document.getElementById('cap_wa_btn').href = S.waUrl(
            '*Simulador:* Capacidad de Compra 2026\n'
            + '*Ingresos hogar:* ' + S.cop(ingresos) + ' | *Ahorros:* ' + S.cop(inicialTotal) + '\n'
            + '*Presupuesto inmueble:* ' + S.cop(presupuestoFinal) + ' (' + clasif + ')\n'
            + '*Crédito estimado:* ' + S.cop(creditoFinal) + ' | *Cuota máx.:* ' + S.cop(cuotaMax) + '/mes'
        );
    };

    ['cap_ingresos', 'cap_deudas', 'cap_ahorros', 'cap_subsidio', 'cap_tipo', 'cap_tasa', 'cap_plazo'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularCapacidad);
            el.addEventListener('change', calcularCapacidad);
        }
    });
    window.CMI_SIM.bindPresets(calcularCapacidad);
    calcularCapacidad();
})();
</script>
@endsection
