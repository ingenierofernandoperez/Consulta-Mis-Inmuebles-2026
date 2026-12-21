@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Crédito Hipotecario Colombia 2026 (VIS y No VIS) | Consulta Mis Inmuebles')
@section('meta_description', 'Calcula la cuota mensual de tu crédito hipotecario en Colombia 2026 según la Ley 546 de 1999: vivienda VIS y No VIS, subsidio Caja de Compensación, seguros, ingresos requeridos y tabla de amortización.')
@section('meta_keywords', 'simulador crédito hipotecario Colombia 2026, crédito vivienda VIS No VIS, Ley 546 de 1999, cuota hipoteca pesos UVR, subsidio vivienda 2026, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-hipotecario.jpg')
@section('meta_image_alt', 'Simulador de Crédito Hipotecario Colombia 2026 VIS y No VIS — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'hipotecario',
        'breadcrumb' => 'Crédito Hipotecario',
        'lawBadge' => 'Ley 546 de 1999 · Decreto 1068 de 2015 · SMMLV 2026',
        'heading' => 'Simulador de Crédito Hipotecario Colombia 2026',
        'lead' => 'Calcula financiación VIS (hasta 80%) y No VIS (hasta 70%), cuota mensual con seguros aproximados, ingreso familiar mínimo legal, abonos a capital y tabla de amortización anual.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            {{-- Formulario --}}
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-home"></i></span>
                    <div>
                        <h2>Configura tu Crédito Hipotecario</h2>
                        <small>Ajusta valor, cuota inicial, subsidio y modalidad (Pesos o UVR).</small>
                    </div>
                </div>

                <div class="cmi-sim-seg" role="tablist">
                    <button type="button" class="cmi-sim-seg-btn active" data-hip-mode="pesos">Cuota Fija en Pesos</button>
                    <button type="button" class="cmi-sim-seg-btn" data-hip-mode="uvr">Cuota en UVR (IPC 5,10%)</button>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="valor_inmueble">Valor Comercial del Inmueble (COP)</label>
                        <input type="number" id="valor_inmueble" class="cmi-sim-input" value="280000000" min="30000000" step="5000000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="180000000">$180M (VIS)</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="235000000">$235M (Tope VIS)</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="320000000">$320M (No VIS)</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="500000000">$500M</button>
                        </div>
                        <span id="hip_vis_hint" class="cmi-sim-hint"></span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="hip_tipo_vivienda">Tipo de Vivienda (Tope 2026)</label>
                        <select id="hip_tipo_vivienda" class="cmi-sim-select">
                            <option value="auto">Detección automática (135 SMMLV)</option>
                            <option value="vis">VIS General (hasta 135 SMMLV · 80%)</option>
                            <option value="vis150">VIS Aglomeración (hasta 150 SMMLV · 80%)</option>
                            <option value="novis">No VIS (hasta 70% financiación)</option>
                        </select>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="hip_porc_financiacion">% a Financiar (LTV)</label>
                        <input type="number" id="hip_porc_financiacion" class="cmi-sim-input" value="70" min="10" max="80" step="1">
                        <span class="cmi-sim-hint">Ley 546: máx. 80% VIS / 70% No VIS</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="hip_subsidio">Subsidio Vivienda / Caja (COP)</label>
                        <select id="hip_subsidio" class="cmi-sim-select">
                            <option value="0">Sin subsidio ($0)</option>
                            <option value="{{ config('colombia_real_estate.smmlv') * 30 }}">30 SMMLV — Ingresos ≤ 2 SMMLV (${{ number_format(config('colombia_real_estate.smmlv') * 30, 0, ',', '.') }})</option>
                            <option value="{{ config('colombia_real_estate.smmlv') * 20 }}">20 SMMLV — Ingresos 2 a 4 SMMLV (${{ number_format(config('colombia_real_estate.smmlv') * 20, 0, ',', '.') }})</option>
                        </select>
                        <span class="cmi-sim-hint">Aplica únicamente a vivienda VIS/VIP</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="plazo">Plazo del Crédito (Años)</label>
                        <input type="number" id="plazo" class="cmi-sim-input" value="15" min="5" max="30" step="1">
                        <span class="cmi-sim-hint">Ley 546/1999: de 5 a 30 años</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="tasa_interes" id="hip_tasa_label">Tasa Efectiva Anual (% E.A.)</label>
                        <input type="number" id="tasa_interes" class="cmi-sim-input" value="11.5" min="3" max="25" step="0.1">
                        <span class="cmi-sim-hint" id="hip_tasa_hint">Referencia mercado 2026: 10,0% – 13,5% E.A.</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="hip_abono_extra">Abono Extraordinario Anual (COP)</label>
                        <input type="number" id="hip_abono_extra" class="cmi-sim-input" value="0" min="0" step="1000000">
                        <span class="cmi-sim-hint">Opcional (ej. primas o cesantías anuales)</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" id="hip_incluir_seguros" checked style="width:17px;height:17px;">
                            <span>Incluir seguros obligatorios aproximados (Vida Deudores ~0,045%/mes + Incendio y Terremoto ~0,02%/mes sobre 80% destructible)</span>
                        </label>
                    </div>
                </div>

                <button type="button" onclick="calcularHipotecario()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Calcular Crédito Hipotecario
                </button>
            </div>

            {{-- Resultados --}}
            <div class="cmi-sim-card" id="resultado_hipotecario">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label" id="hip_hero_label">Cuota Mensual Total Estimada (Con Seguros)</div>
                    <div class="cmi-res-hero-value">$<span id="res_cuota">0</span></div>
                    <div class="cmi-res-hero-sub" id="hip_hero_sub">Capital + Intereses + Seguros obligatorios</div>
                </div>

                <div id="hip_badge_alert" class="cmi-sim-alert is-info">
                    <i class="fa fa-info-circle"></i>
                    <span id="hip_badge_text"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Monto del Préstamo (Crédito)</span>
                        <strong>$<span id="res_financiar">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Cuota Inicial Neta a Aportar</span>
                        <strong id="hip_cuota_inicial">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Ingreso Familiar Mínimo Legal</span>
                        <strong id="hip_ingreso_min">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Tasa Mensual Equivalente (M.V.)</span>
                        <strong id="hip_tasa_mv">0%</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Cuota base (Capital + Intereses)</span><strong id="hip_cuota_base">$0</strong></li>
                    <li><span>Seguros obligatorios estimados / mes</span><strong id="hip_seguros_mes">$0</strong></li>
                    <li><span>Subsidio aplicado a cuota inicial</span><strong id="hip_subsidio_res">$0</strong></li>
                    <li><span>Total intereses estimados en el plazo</span><strong id="hip_total_intereses">$0</strong></li>
                    <li id="hip_row_abono" style="display:none;" class="is-total">
                        <span>Ahorro con abono extraordinario anual</span>
                        <strong id="hip_ahorro_abono">$0</strong>
                    </li>
                    <li class="is-total"><span>Total aproximado a pagar en el plazo</span><strong id="hip_total_pagar">$0</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a id="hip_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Asesoría por WhatsApp
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir / Guardar PDF
                    </button>
                </div>
            </div>
        </div>

        {{-- Tabla de amortización anual --}}
        <div class="cmi-sim-table-wrap">
            <div class="cmi-sim-card-title" style="margin-bottom:14px;">
                <span class="cmi-sim-card-icon"><i class="fa fa-table"></i></span>
                <div>
                    <h2>Proyección Anual de Amortización</h2>
                    <small>Evolución de abono a capital, intereses y saldo de deuda año por año.</small>
                </div>
            </div>
            <table class="cmi-sim-table">
                <thead>
                    <tr>
                        <th>Año</th>
                        <th>Cuota Mes Prom.</th>
                        <th>Abono a Capital (Año)</th>
                        <th>Intereses (Año)</th>
                        <th>Seguros (Año)</th>
                        <th>Saldo Final Deuda</th>
                    </tr>
                </thead>
                <tbody id="hip_amort_body"></tbody>
            </table>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Marco Legal Aplicable (Colombia {{ config('colombia_real_estate.year') }})</h4>
            <ul>
                <li><strong>Ley 546 de 1999 y Decreto 1068 de 2015:</strong> Establecen la financiación máxima del <strong>70% para vivienda No VIS</strong> y hasta el <strong>80% para vivienda VIS</strong>, con plazos entre 5 y 30 años, y prohibición de cobrar penalidad por prepagos o abonos extraordinarios a capital.</li>
                <li><strong>Límite de relación cuota/ingreso (Decreto 145 de 2000):</strong> La primera cuota del crédito no puede exceder el <strong>30% de los ingresos familiares</strong> en vivienda No VIS, ni el <strong>40%</strong> en vivienda VIS.</li>
                <li><strong>Topes VIS 2026 (SMMLV ${{ number_format(config('colombia_real_estate.smmlv'), 0, ',', '.') }}):</strong> Vivienda de Interés Prioritario (VIP) hasta 90 SMMLV (${{ number_format(config('colombia_real_estate.smmlv') * 90, 0, ',', '.') }}); VIS general (Ibagué y mayoría de municipios) hasta 135 SMMLV (${{ number_format(config('colombia_real_estate.smmlv') * 135, 0, ',', '.') }}); aglomeraciones urbanas hasta 150 SMMLV (${{ number_format(config('colombia_real_estate.smmlv') * 150, 0, ',', '.') }}).</li>
                <li><em>Valores estrictamente referenciales sujetos a aprobación, perfil crediticio y tasas vigentes de cada entidad bancaria vigilada por la Superintendencia Financiera de Colombia.</em></li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    var hipMode = 'pesos';

    document.querySelectorAll('[data-hip-mode]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            hipMode = this.getAttribute('data-hip-mode');
            document.querySelectorAll('[data-hip-mode]').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            var tasaInput = document.getElementById('tasa_interes');
            if (hipMode === 'uvr') {
                document.getElementById('hip_tasa_label').textContent = 'Margen sobre UVR (% E.A. + IPC 5,10%)';
                document.getElementById('hip_tasa_hint').textContent = 'Ej: UVR + 6,5% (tasa combinada estimada con IPC 2026 del 5,10%)';
                if (parseFloat(tasaInput.value) > 9) tasaInput.value = '6.5';
            } else {
                document.getElementById('hip_tasa_label').textContent = 'Tasa Efectiva Anual (% E.A.)';
                document.getElementById('hip_tasa_hint').textContent = 'Referencia mercado 2026: 10,0% – 13,5% E.A.';
                if (parseFloat(tasaInput.value) < 8) tasaInput.value = '11.5';
            }
            calcularHipotecario();
        });
    });

    window.calcularHipotecario = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var valor = S.num('valor_inmueble', 280000000);
        var tipoSel = document.getElementById('hip_tipo_vivienda').value;
        var ltvInput = document.getElementById('hip_porc_financiacion');
        var ltv = S.num('hip_porc_financiacion', 70);
        var subsidioRaw = S.num('hip_subsidio', 0);
        var plazoAnios = Math.min(30, Math.max(5, parseInt(document.getElementById('plazo').value || '15', 10)));
        var tasaInputVal = S.num('tasa_interes', 11.5);
        var abonoExtra = Math.max(0, S.num('hip_abono_extra', 0));
        var incluirSeguros = document.getElementById('hip_incluir_seguros').checked;

        if (valor <= 0) return;

        var topeVIS135 = L.smmlv * L.vis_smmlv;
        var topeVIS150 = L.smmlv * L.vis_aglomeracion_smmlv;
        var topeVIP = L.smmlv * L.vip_smmlv;

        var isVIS = false;
        var clasificacion = 'No VIS';
        if (tipoSel === 'auto') {
            if (valor <= topeVIP) { isVIS = true; clasificacion = 'VIP (≤ 90 SMMLV)'; }
            else if (valor <= topeVIS135) { isVIS = true; clasificacion = 'VIS (≤ 135 SMMLV)'; }
            else { isVIS = false; clasificacion = 'No VIS (> 135 SMMLV)'; }
        } else if (tipoSel === 'vis' || tipoSel === 'vis150') {
            isVIS = true;
            clasificacion = tipoSel === 'vis150' ? 'VIS Aglomeración (150 SMMLV)' : 'VIS General (135 SMMLV)';
        }

        var maxLtv = isVIS ? L.ltv_hipotecario_vis : L.ltv_hipotecario_novis;
        ltvInput.max = maxLtv;
        if (ltv > maxLtv) {
            ltv = maxLtv;
            ltvInput.value = maxLtv;
        }
        if (ltv < 10) ltv = 10;

        var subsidio = isVIS ? Math.min(subsidioRaw, valor * (1 - ltv / 100)) : 0;
        var valorFinanciar = valor * (ltv / 100);
        var cuotaInicialBruta = valor - valorFinanciar;
        var cuotaInicialNeta = Math.max(0, cuotaInicialBruta - subsidio);

        // Tasa efectiva anual combinada si es UVR: (1 + margen) * (1 + IPC) - 1
        var tasaEA = hipMode === 'uvr'
            ? ((1 + tasaInputVal / 100) * (1 + L.ipc_arriendo / 100) - 1) * 100
            : tasaInputVal;

        var tasaMensual = S.eaToMv(tasaEA);
        var meses = plazoAnios * 12;

        // En UVR la cuota inicial arranca con la tasa real (margen) y crece mensualmente con IPC
        var tasaRealMensual = hipMode === 'uvr' ? S.eaToMv(tasaInputVal) : tasaMensual;
        var ipcMensual = S.eaToMv(L.ipc_arriendo);

        var cuotaBaseInicial = S.pmt(valorFinanciar, tasaRealMensual, meses);

        // Seguros mes 1: vida deudores (~0.045% saldo) + incendio/terremoto (~0.02% del 80% valor inmueble)
        var seguroVida1 = incluirSeguros ? (valorFinanciar * 0.00045) : 0;
        var seguroIncendio = incluirSeguros ? (valor * 0.80 * 0.0002) : 0;
        var segurosMes1 = seguroVida1 + seguroIncendio;
        var cuotaTotal1 = cuotaBaseInicial + segurosMes1;

        var maxRatio = isVIS ? (L.cuota_ingreso_max_vis / 100) : (L.cuota_ingreso_max_novis / 100);
        var ingresoMin = cuotaTotal1 / maxRatio;

        // Simular amortización mes a mes (sin abono y con abono)
        function simulate(extraAnnual) {
            var saldo = valorFinanciar;
            var totalInt = 0;
            var totalSeg = 0;
            var mesesReales = 0;
            var years = [];
            var uvrFactor = 1;

            for (var m = 1; m <= meses && saldo > 1; m++) {
                mesesReales = m;
                if (hipMode === 'uvr') {
                    uvrFactor *= (1 + ipcMensual);
                    saldo *= (1 + ipcMensual);
                }
                var intMes = saldo * tasaRealMensual;
                var cuotaMes = hipMode === 'uvr' ? (cuotaBaseInicial * uvrFactor) : cuotaBaseInicial;
                var capMes = cuotaMes - intMes;
                if (capMes > saldo) {
                    capMes = saldo;
                    cuotaMes = capMes + intMes;
                }
                saldo -= capMes;

                if (extraAnnual > 0 && m % 12 === 0 && saldo > 0) {
                    var extra = Math.min(extraAnnual, saldo);
                    saldo -= extra;
                    capMes += extra;
                }

                var segMes = incluirSeguros ? (saldo * 0.00045 + seguroIncendio) : 0;
                totalInt += intMes;
                totalSeg += segMes;

                var yrIdx = Math.ceil(m / 12) - 1;
                if (!years[yrIdx]) {
                    years[yrIdx] = { year: yrIdx + 1, cap: 0, intr: 0, seg: 0, cuotaSum: 0, months: 0, endSaldo: saldo };
                }
                years[yrIdx].cap += capMes;
                years[yrIdx].intr += intMes;
                years[yrIdx].seg += segMes;
                years[yrIdx].cuotaSum += (cuotaMes + segMes);
                years[yrIdx].months++;
                years[yrIdx].endSaldo = Math.max(0, saldo);
            }
            return { totalInt: totalInt, totalSeg: totalSeg, mesesReales: mesesReales, years: years };
        }

        var baseSim = simulate(0);
        var finalSim = abonoExtra > 0 ? simulate(abonoExtra) : baseSim;

        S.setText('hip_vis_hint', 'Clasificación actual: ' + clasificacion + ' · ' + (valor / L.smmlv).toFixed(1) + ' SMMLV 2026 (Financiación máx. legal: ' + maxLtv + '%)');
        S.setText('res_financiar', S.fmt(valorFinanciar));
        S.setText('res_cuota', S.fmt(cuotaTotal1));
        S.setText('hip_hero_label', hipMode === 'uvr'
            ? 'Primera Cuota Mensual Estimada en UVR' + (incluirSeguros ? ' (Con Seguros)' : '')
            : 'Cuota Mensual Fija Estimada en Pesos' + (incluirSeguros ? ' (Con Seguros)' : ''));
        S.setText('hip_hero_sub', 'Plazo: ' + plazoAnios + ' años (' + meses + ' cuotas) · Financiación ' + ltv + '% · ' + clasificacion);
        S.setText('hip_cuota_inicial', S.cop(cuotaInicialNeta));
        S.setText('hip_ingreso_min', S.cop(ingresoMin));
        S.setText('hip_tasa_mv', S.pct(tasaMensual * 100, 2) + (hipMode === 'uvr' ? ' comb.' : ''));
        S.setText('hip_cuota_base', S.cop(cuotaBaseInicial));
        S.setText('hip_seguros_mes', S.cop(segurosMes1));
        S.setText('hip_subsidio_res', S.cop(subsidio));
        S.setText('hip_total_intereses', S.cop(finalSim.totalInt));
        S.setText('hip_total_pagar', S.cop(valorFinanciar + finalSim.totalInt + finalSim.totalSeg));

        S.setHtml('hip_badge_text', '<strong>' + clasificacion + ':</strong> Según Decreto 145/2000, la cuota no debe superar el <strong>' + (isVIS ? '40%' : '30%') + '</strong> de los ingresos familiares. Ingreso sugerido: <strong>' + S.cop(ingresoMin) + '/mes</strong>.');

        var rowAbono = document.getElementById('hip_row_abono');
        if (abonoExtra > 0) {
            var ahorroInt = Math.max(0, baseSim.totalInt - finalSim.totalInt);
            var mesesAhorrados = Math.max(0, baseSim.mesesReales - finalSim.mesesReales);
            rowAbono.style.display = 'flex';
            S.setText('hip_ahorro_abono', S.cop(ahorroInt) + ' (' + mesesAhorrados + ' meses menos)');
        } else {
            rowAbono.style.display = 'none';
        }

        // Render tabla anual
        var rowsHtml = '';
        finalSim.years.forEach(function (y) {
            rowsHtml += '<tr>'
                + '<td>Año ' + y.year + '</td>'
                + '<td>' + S.cop(y.cuotaSum / Math.max(1, y.months)) + '</td>'
                + '<td>' + S.cop(y.cap) + '</td>'
                + '<td>' + S.cop(y.intr) + '</td>'
                + '<td>' + S.cop(y.seg) + '</td>'
                + '<td>' + S.cop(y.endSaldo) + '</td>'
                + '</tr>';
        });
        S.setHtml('hip_amort_body', rowsHtml);

        document.getElementById('resultado_hipotecario').style.display = 'block';
        document.getElementById('hip_wa_btn').href = S.waUrl(
            '*Simulador:* Crédito Hipotecario (' + (hipMode === 'uvr' ? 'UVR' : 'Pesos') + ' · ' + clasificacion + ')\n'
            + '*Inmueble:* ' + S.cop(valor) + '\n'
            + '*Crédito (' + ltv + '%):* ' + S.cop(valorFinanciar) + '\n'
            + '*Cuota inicial neta:* ' + S.cop(cuotaInicialNeta) + '\n'
            + '*Cuota mensual aprox.:* ' + S.cop(cuotaTotal1) + ' a ' + plazoAnios + ' años'
        );
    };

    ['valor_inmueble', 'hip_tipo_vivienda', 'hip_porc_financiacion', 'hip_subsidio', 'plazo', 'tasa_interes', 'hip_abono_extra', 'hip_incluir_seguros'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularHipotecario);
            el.addEventListener('change', calcularHipotecario);
        }
    });
    window.CMI_SIM.bindPresets(calcularHipotecario);
    calcularHipotecario();
})();
</script>
@endsection
