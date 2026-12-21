@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Gastos Notariales, Registro, Retención y Timbre Colombia 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Calcula los gastos de escrituración en Colombia 2026: derechos notariales SNR con descuento VIS, impuesto de registro Tolima y nacional, ORIP, retención en la fuente e impuesto de timbre Ley 2277 (UVT 2026).')
@section('meta_keywords', 'simulador gastos notariales Colombia 2026, gastos escrituración Ibagué Tolima, impuesto timbre inmuebles 20000 UVT 2026, retención en la fuente venta inmueble, derechos registro ORIP, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-gastos.jpg')
@section('meta_image_alt', 'Calculadora de Gastos Notariales y Escrituración Colombia 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'gastos',
        'breadcrumb' => 'Gastos Notariales, Registro y Timbre',
        'lawBadge' => 'Tarifas SNR 2026 · Ley 2277/2022 · UVT $52.374',
        'heading' => 'Simulador de Gastos Notariales, Registro y Timbre 2026',
        'lead' => 'Liquidación exacta por partes (Comprador y Vendedor) con tarifas notariales SNR 2026, descuento VIS (50%), hipoteca simultánea, Impuesto de Registro Departamental, ORIP, Retención en la Fuente e Impuesto de Timbre Nacional.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-file-text-o"></i></span>
                    <div>
                        <h2>Datos de la Compraventa</h2>
                        <small>Calculado sobre el mayor valor entre escritura y avalúo catastral.</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="valor_venta">Valor de Compraventa en Escritura (COP)</label>
                        <input type="number" id="valor_venta" class="cmi-sim-input" value="300000000" min="10000000" step="5000000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_venta" data-preset-val="200000000">$200M (VIS)</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_venta" data-preset-val="350000000">$350M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_venta" data-preset-val="600000000">$600M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_venta" data-preset-val="1300000000">$1.300M (Con Timbre)</button>
                        </div>
                        <span class="cmi-sim-hint" id="gas_uvt_hint"></span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="tipo_inmueble">Clasificación de Vivienda</label>
                        <select id="tipo_inmueble" class="cmi-sim-select">
                            <option value="novis">No VIS / Comercial / Lote / Finca</option>
                            <option value="vis">Vivienda VIS (50% dto. derechos notariales)</option>
                        </select>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="gas_vendedor_tipo">Tipo de Vendedor (Retención Fuente)</label>
                        <select id="gas_vendedor_tipo" class="cmi-sim-select">
                            <option value="pn">Persona Natural — Activo Fijo (1% Art. 398 E.T.)</option>
                            <option value="pj_viv">Persona Jurídica — Vivienda (1% / 2,5% >20.000 UVT)</option>
                            <option value="pj_com">Persona Jurídica — Comercial / Lote (2,5%)</option>
                        </select>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="gas_depto_imp">Impuesto Registro Departamental (%)</label>
                        <select id="gas_depto_imp" class="cmi-sim-select">
                            <option value="1.0">Tolima / Ibagué · Bogotá · Antioquia · Valle (1,0%)</option>
                            <option value="0.7">Tarifa intermedia departamental (0,7%)</option>
                            <option value="0.5">Tarifa mínima Ley 223/1995 (0,5%)</option>
                        </select>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="gas_timbre_quien">Reparto Impuesto de Timbre (≥20.000 UVT)</label>
                        <select id="gas_timbre_quien" class="cmi-sim-select">
                            <option value="50">50% Comprador / 50% Vendedor (usual)</option>
                            <option value="comprador">100% Comprador</option>
                            <option value="vendedor">100% Vendedor</option>
                        </select>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-top:8px;">
                            <input type="checkbox" id="gas_con_hipoteca" style="width:17px;height:17px;">
                            <span>¿Incluye Constitución de Hipoteca en la misma escritura?</span>
                        </label>
                    </div>
                    <div class="cmi-sim-field" id="gas_hipoteca_wrap" style="display:none;">
                        <label for="gas_monto_hipoteca">Valor del Crédito Hipotecario (COP)</label>
                        <input type="number" id="gas_monto_hipoteca" class="cmi-sim-input" value="210000000" min="0" step="5000000">
                    </div>
                </div>

                <button type="button" onclick="calcularGastos()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Liquidar Gastos de Escrituración 2026
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_gastos">
                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Total Estimado Comprador</span>
                        <strong>$<span id="res_total_comprador">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Total Estimado Vendedor</span>
                        <strong>$<span id="res_total_vendedor">0</span></strong>
                    </div>
                </div>

                <div id="gas_timbre_alert" class="cmi-sim-alert is-info">
                    <i class="fa fa-balance-scale"></i>
                    <span id="gas_timbre_msg"></span>
                </div>

                <h4 style="font-size:14px;font-weight:800;color:#14532d;margin:10px 0 8px;">A cargo del Comprador</h4>
                <ul class="cmi-res-list">
                    <li><span>Derechos Notariales Compraventa (50% + IVA y copias)</span><strong>$<span id="res_notariado_comprador">0</span></strong></li>
                    <li><span>Impuesto Departamental de Registro (<span id="gas_lbl_imp">1,0%</span>)</span><strong id="gas_imp_reg">$0</strong></li>
                    <li><span>Derechos de Registro ORIP (SNR 2026)</span><strong id="gas_orip">$0</strong></li>
                    <li id="gas_row_hip" style="display:none;"><span>Gastos Constitución de Hipoteca (Notaría + ORIP)</span><strong id="gas_hip_total">$0</strong></li>
                    <li id="gas_row_timbre_c" style="display:none;"><span>Impuesto de Timbre Nacional (parte comprador)</span><strong id="gas_timbre_c">$0</strong></li>
                    <li class="is-total"><span>Total Comprador (Escrituración + Registro)</span><strong id="gas_tot_c_dup">$0</strong></li>
                </ul>
                <span id="res_registro" style="display:none;"></span>

                <h4 style="font-size:14px;font-weight:800;color:#92400e;margin:14px 0 8px;">A cargo del Vendedor</h4>
                <ul class="cmi-res-list">
                    <li><span>Derechos Notariales Compraventa (50% + IVA y copias)</span><strong>$<span id="res_notariado_vendedor">0</span></strong></li>
                    <li><span>Retención en la Fuente (<span id="gas_lbl_ret">1%</span>)</span><strong>$<span id="res_retencion">0</span></strong></li>
                    <li id="gas_row_timbre_v" style="display:none;"><span>Impuesto de Timbre Nacional (parte vendedor)</span><strong id="gas_timbre_v">$0</strong></li>
                    <li class="is-total"><span>Total Vendedor</span><strong id="gas_tot_v_dup">$0</strong></li>
                </ul>

                <div class="cmi-res-kpi" style="margin-bottom:14px;">
                    <span>Gran Total Gastos de Escrituración y Tributos del Negocio</span>
                    <strong id="gas_gran_total">$0</strong>
                </div>

                <div class="cmi-sim-actions-row">
                    <a id="gas_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Asesoría Jurídica / Escrituración
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir Liquidación PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Sustento Legal 2026 (Superintendencia de Notariado y Registro · DIAN)</h4>
            <ul>
                <li><strong>Derechos Notariales (Decreto 188 de 2013 y Resolución SNR 2026):</strong> ~3 por mil + IVA 19% (3,57 por mil) más hojas de seguridad y copias, repartidos por costumbre 50% comprador / 50% vendedor. Vivienda VIS tiene reducción legal del 50% en derechos notariales.</li>
                <li><strong>Impuesto de Registro Departamental (Ley 223 de 1995):</strong> Entre 0,5% y 1,0% según ordenanza departamental (en Tolima/Ibagué 1%). Debe pagarse dentro de los 2 meses siguientes a la firma de escritura.</li>
                <li><strong>Retención en la Fuente (Art. 398 E.T.):</strong> 1% a cargo del vendedor persona natural (activo fijo), recaudada directamente por el notario.</li>
                <li><strong>Impuesto de Timbre Inmuebles (Art. 519 Par. 3 E.T. · Ley 2277 de 2022 · UVT 2026 = ${{ number_format(config('colombia_real_estate.uvt'), 0, ',', '.') }}):</strong> 0% hasta 20.000 UVT (${{ number_format(config('colombia_real_estate.uvt') * 20000, 0, ',', '.') }}); 1,5% sobre el excedente entre 20.000 y 50.000 UVT; 3% sobre el excedente de 50.000 UVT + 450 UVT base.</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    document.getElementById('gas_con_hipoteca').addEventListener('change', function () {
        document.getElementById('gas_hipoteca_wrap').style.display = this.checked ? 'block' : 'none';
        calcularGastos();
    });

    window.calcularGastos = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var valor = S.num('valor_venta', 300000000);
        var tipo = document.getElementById('tipo_inmueble').value;
        var vendTipo = document.getElementById('gas_vendedor_tipo').value;
        var impPct = S.num('gas_depto_imp', 1.0);
        var timbreQuien = document.getElementById('gas_timbre_quien').value;
        var conHip = document.getElementById('gas_con_hipoteca').checked;
        var montoHip = conHip ? S.num('gas_monto_hipoteca', valor * 0.7) : 0;

        if (valor <= 0) return;

        var uvtVal = L.uvt;
        var valorEnUVT = valor / uvtVal;
        var umbral1 = L.timbre_tramo1_uvt * uvtVal; // 20.000 UVT
        var umbral2 = L.timbre_tramo2_uvt * uvtVal; // 50.000 UVT

        S.setText('gas_uvt_hint', 'Equivale a ' + Math.round(valorEnUVT).toLocaleString('es-CO') + ' UVT 2026 · ' + (valor / L.smmlv).toFixed(1) + ' SMMLV 2026');

        // 1. Derechos notariales compraventa (0.357% con IVA + copias base; VIS = 50% descuento en derechos)
        var factorVIS = (tipo === 'vis') ? 0.5 : 1.0;
        var notariaTotal = (valor * L.notaria_derechos_con_iva * factorVIS) + L.notaria_copias_base;
        var notariaComp = notariaTotal / 2;
        var notariaVend = notariaTotal / 2;

        // 2. Impuesto de Registro Departamental (100% Comprador)
        var impRegistro = valor * (impPct / 100);

        // 3. Derechos de Registro ORIP SNR 2026 (100% Comprador, escala progresiva aprox. 0.55%-0.67%)
        var oripRate = tipo === 'vis' ? 0.0045 : L.orip_registro_rate;
        var oripCompraventa = valor * oripRate + 35000;

        // 4. Constitución de Hipoteca simultánea (100% Comprador)
        var gastosHip = 0;
        if (conHip && montoHip > 0) {
            var hipNot = montoHip * L.notaria_derechos_con_iva * (tipo === 'vis' ? 0.10 : 0.70); // Decreto 188: VIS 10%, No VIS 70% sobre hipoteca abierta
            var hipReg = montoHip * 0.0055 + 45000;
            gastosHip = hipNot + hipReg;
        }

        // 5. Retención en la fuente (100% Vendedor)
        var retencion = 0;
        var retLabel = '1%';
        if (vendTipo === 'pn') {
            retencion = valor * 0.01;
            retLabel = '1% Persona Natural';
        } else if (vendTipo === 'pj_viv') {
            if (valor <= umbral1) {
                retencion = valor * 0.01;
                retLabel = '1% PJ Vivienda ≤ 20.000 UVT';
            } else {
                retencion = (umbral1 * 0.01) + ((valor - umbral1) * 0.025);
                retLabel = '1% / 2,5% PJ Vivienda';
            }
        } else {
            retencion = valor * 0.025;
            retLabel = '2,5% PJ Comercial';
        }

        // 6. Impuesto de Timbre Nacional (Ley 2277 de 2022 · Art. 519 Par. 3 E.T.)
        var timbreTotal = 0;
        if (valor > umbral2) {
            timbreTotal = (L.timbre_base_tramo2_uvt * uvtVal) + ((valor - umbral2) * (L.timbre_tarifa2 / 100));
        } else if (valor > umbral1) {
            timbreTotal = (valor - umbral1) * (L.timbre_tarifa1 / 100);
        }

        var timbreComp = 0, timbreVend = 0;
        if (timbreTotal > 0) {
            if (timbreQuien === 'comprador') timbreComp = timbreTotal;
            else if (timbreQuien === 'vendedor') timbreVend = timbreTotal;
            else { timbreComp = timbreTotal / 2; timbreVend = timbreTotal / 2; }
        }

        var totalComp = notariaComp + impRegistro + oripCompraventa + gastosHip + timbreComp;
        var totalVend = notariaVend + retencion + timbreVend;

        S.setText('res_notariado_comprador', S.fmt(notariaComp));
        S.setText('res_notariado_vendedor', S.fmt(notariaVend));
        S.setText('gas_lbl_imp', impPct.toFixed(1) + '%');
        S.setText('gas_imp_reg', S.cop(impRegistro));
        S.setText('gas_orip', S.cop(oripCompraventa));
        S.setText('res_registro', S.fmt(impRegistro + oripCompraventa));
        S.setText('gas_lbl_ret', retLabel);
        S.setText('res_retencion', S.fmt(retencion));

        document.getElementById('gas_row_hip').style.display = (conHip && gastosHip > 0) ? 'flex' : 'none';
        S.setText('gas_hip_total', S.cop(gastosHip));

        document.getElementById('gas_row_timbre_c').style.display = timbreComp > 0 ? 'flex' : 'none';
        S.setText('gas_timbre_c', S.cop(timbreComp));
        document.getElementById('gas_row_timbre_v').style.display = timbreVend > 0 ? 'flex' : 'none';
        S.setText('gas_timbre_v', S.cop(timbreVend));

        S.setText('res_total_comprador', S.fmt(totalComp));
        S.setText('gas_tot_c_dup', S.cop(totalComp));
        S.setText('res_total_vendedor', S.fmt(totalVend));
        S.setText('gas_tot_v_dup', S.cop(totalVend));
        S.setText('gas_gran_total', S.cop(totalComp + totalVend) + ' (' + ((totalComp + totalVend) / valor * 100).toFixed(2) + '% del valor)');

        var tAlert = document.getElementById('gas_timbre_alert');
        if (timbreTotal > 0) {
            tAlert.className = 'cmi-sim-alert is-warning';
            S.setHtml('gas_timbre_msg', '<strong>Aplica Impuesto de Timbre (Ley 2277/2022):</strong> El inmueble supera las 20.000 UVT (' + S.cop(umbral1) + '). Impuesto de timbre liquidado: <strong>' + S.cop(timbreTotal) + '</strong>.');
        } else {
            tAlert.className = 'cmi-sim-alert is-success';
            S.setHtml('gas_timbre_msg', '<strong>Exento de Impuesto de Timbre (0%):</strong> El valor es inferior a 20.000 UVT 2026 (' + S.cop(umbral1) + ').' + (tipo === 'vis' ? ' Aplica descuento legal VIS del 50% en derechos notariales.' : ''));
        }

        document.getElementById('resultado_gastos').style.display = 'block';
        document.getElementById('gas_wa_btn').href = S.waUrl(
            '*Simulador:* Gastos Notariales, Registro y Timbre 2026\n'
            + '*Valor venta:* ' + S.cop(valor) + ' (' + (tipo === 'vis' ? 'VIS' : 'No VIS') + ')\n'
            + '*Total Comprador:* ' + S.cop(totalComp) + '\n'
            + '*Total Vendedor:* ' + S.cop(totalVend)
            + (timbreTotal > 0 ? '\n*Timbre Nacional:* ' + S.cop(timbreTotal) : '')
        );
    };

    ['valor_venta', 'tipo_inmueble', 'gas_vendedor_tipo', 'gas_depto_imp', 'gas_timbre_quien', 'gas_monto_hipoteca'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularGastos);
            el.addEventListener('change', calcularGastos);
        }
    });
    window.CMI_SIM.bindPresets(calcularGastos);
    calcularGastos();
})();
</script>
@endsection
