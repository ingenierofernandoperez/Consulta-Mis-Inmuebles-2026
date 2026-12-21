@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Leasing Habitacional Colombia 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Calcula el canon mensual y opción de compra de tu leasing habitacional en Colombia 2026 (Decreto 2555 de 2010) y compáralo en vivo contra crédito hipotecario.')
@section('meta_keywords', 'simulador leasing habitacional Colombia 2026, canon leasing vivienda, opción de compra leasing, leasing vs crédito hipotecario Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-leasing.jpg')
@section('meta_image_alt', 'Simulador de Leasing Habitacional Colombia 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'leasing',
        'breadcrumb' => 'Leasing Habitacional',
        'lawBadge' => 'Decreto 2555 de 2010 · Ley 795 de 2003 · 2026',
        'heading' => 'Simulador de Leasing Habitacional Colombia 2026',
        'lead' => 'Calcula tu canon mensual, financiación hasta el 80%–90%, valor exacto de la opción de compra al vencimiento y compáralo en tiempo real frente al crédito hipotecario tradicional.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-building"></i></span>
                    <div>
                        <h2>Parámetros del Leasing Habitacional</h2>
                        <small>Arrendamiento financiero con opción de adquisición (Familiar o No Familiar).</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="valor_inmueble">Valor Comercial del Inmueble (COP)</label>
                        <input type="number" id="valor_inmueble" class="cmi-sim-input" value="350000000" min="50000000" step="5000000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="250000000">$250M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="350000000">$350M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="500000000">$500M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="valor_inmueble" data-preset-val="800000000">$800M</button>
                        </div>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="lea_porc_fin">% Financiación del Banco</label>
                        <input type="number" id="lea_porc_fin" class="cmi-sim-input" value="80" min="20" max="90" step="5">
                        <span class="cmi-sim-hint">Usual en Colombia: 80% (hasta 90% según banco)</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="opcion_compra">Opción de Compra Final (%)</label>
                        <input type="number" id="opcion_compra" class="cmi-sim-input" value="10" min="0" max="30" step="1">
                        <span class="cmi-sim-hint">De 0% a 30% sobre valor financiado</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="tasa_interes">Tasa Efectiva Anual (% E.A.)</label>
                        <input type="number" id="tasa_interes" class="cmi-sim-input" value="11.2" min="5" max="24" step="0.1">
                        <span class="cmi-sim-hint">Suele ser 0,3% – 0,8% menor que hipoteca</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="plazo">Plazo del Contrato (Años)</label>
                        <input type="number" id="plazo" class="cmi-sim-input" value="15" min="5" max="20" step="1">
                        <span class="cmi-sim-hint">Usual en leasing: 5 a 20 años</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="lea_modalidad">Modalidad (Decreto 2555 de 2010)</label>
                        <select id="lea_modalidad" class="cmi-sim-select">
                            <option value="familiar">Vivienda Familiar (beneficios tributarios AFC e intereses Art. 119 E.T.)</option>
                            <option value="nofamiliar">Vivienda No Familiar (inversión / renta)</option>
                        </select>
                    </div>
                </div>

                <button type="button" onclick="calcularLeasing()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Simular Leasing Habitacional
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_leasing">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Canon Mensual Total Estimado (Con Seguros)</div>
                    <div class="cmi-res-hero-value">$<span id="res_cuota">0</span></div>
                    <div class="cmi-res-hero-sub" id="lea_hero_sub">Incluye canon financiero + seguros de vida e incendio estimados</div>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Valor Financiado por el Banco</span>
                        <strong>$<span id="res_financiar">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Opción de Compra al Final</span>
                        <strong>$<span id="res_opcion">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Canon Inicial (Cuota Inicial)</span>
                        <strong id="lea_inicial">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Ingreso Mínimo Sugerido (30%)</span>
                        <strong id="lea_ingreso">$0</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Canon financiero base (sin seguros)</span><strong id="lea_canon_base">$0</strong></li>
                    <li><span>Seguros obligatorios aproximados / mes</span><strong id="lea_seguros">$0</strong></li>
                    <li><span>Escrituración inicial de hipoteca</span><strong style="color:#15803d;">$0 (Inmueble a nombre del banco)</strong></li>
                    <li class="is-total"><span>Total intereses estimados en el plazo</span><strong id="lea_intereses">$0</strong></li>
                </ul>

                <div class="cmi-sim-alert is-success">
                    <i class="fa fa-check-circle"></i>
                    <span id="lea_ventaja_txt"></span>
                </div>

                <div class="cmi-sim-actions-row">
                    <a id="lea_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Consultar Leasing por WhatsApp
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir / Guardar PDF
                    </button>
                </div>
            </div>
        </div>

        {{-- Comparativa en vivo: Leasing vs Hipotecario --}}
        <div class="cmi-sim-table-wrap">
            <div class="cmi-sim-card-title" style="margin-bottom:14px;">
                <span class="cmi-sim-card-icon"><i class="fa fa-balance-scale"></i></span>
                <div>
                    <h2>Comparativa en Vivo: Leasing Habitacional vs Crédito Hipotecario</h2>
                    <small>Compara desembolso inicial, canon/cuota mensual y beneficios clave bajo la ley colombiana.</small>
                </div>
            </div>
            <table class="cmi-sim-table">
                <thead>
                    <tr>
                        <th>Criterio Financiero / Legal</th>
                        <th>Leasing Habitacional</th>
                        <th>Crédito Hipotecario (70% No VIS)</th>
                    </tr>
                </thead>
                <tbody id="lea_compare_body"></tbody>
            </table>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Marco Normativo del Leasing Habitacional en Colombia</h4>
            <ul>
                <li><strong>Decreto 2555 de 2010 (Art. 2.28.1.1.1 y ss.) y Ley 795 de 2003:</strong> Regulan el leasing habitacional familiar (destinado a vivienda del locatario) y no familiar. Durante el contrato la propiedad jurídica pertenece a la entidad financiera y se transfiere al locatario al ejercer la opción de adquisición.</li>
                <li><strong>Ventaja tributaria y patrimonial:</strong> En leasing habitacional familiar los intereses son deducibles en renta (Art. 119 E.T., sujeto a topes Ley 2277/2022) y el inmueble no genera gastos de constitución ni levantamiento de hipoteca al inicio (solo se escritura al ejercer la opción de compra).</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    window.calcularLeasing = function () {
        var S = window.CMI_SIM;
        var valor = S.num('valor_inmueble', 350000000);
        var porcFin = Math.min(90, Math.max(20, S.num('lea_porc_fin', 80)));
        var opcionPorc = Math.min(30, Math.max(0, S.num('opcion_compra', 10)));
        var tasaEA = S.num('tasa_interes', 11.2);
        var plazoAnios = Math.min(20, Math.max(5, parseInt(document.getElementById('plazo').value || '15', 10)));
        var mod = document.getElementById('lea_modalidad').value;

        if (valor <= 0) return;

        var valorFinanciar = valor * (porcFin / 100);
        var cuotaInicial = valor - valorFinanciar;
        var valorOpcion = valorFinanciar * (opcionPorc / 100);

        var r = S.eaToMv(tasaEA);
        var n = plazoAnios * 12;
        var factor = Math.pow(1 + r, n);

        var canonBase = r > 0
            ? (valorFinanciar - (valorOpcion / factor)) * (r / (1 - (1 / factor)))
            : (valorFinanciar - valorOpcion) / n;

        var segurosMes = (valorFinanciar * 0.00045) + (valor * 0.80 * 0.0002);
        var canonTotal = canonBase + segurosMes;
        var totalIntereses = Math.max(0, (canonBase * n + valorOpcion) - valorFinanciar);
        var ingresoMin = canonTotal / 0.30;

        // Comparación con crédito hipotecario 70% al mismo plazo y +0.5% EA
        var hipFin = valor * 0.70;
        var hipInicial = valor * 0.30;
        var hipR = S.eaToMv(tasaEA + 0.5);
        var hipCuotaBase = S.pmt(hipFin, hipR, n);
        var hipCuotaTotal = hipCuotaBase + (hipFin * 0.00045) + (valor * 0.80 * 0.0002);

        S.setText('res_financiar', S.fmt(valorFinanciar));
        S.setText('res_cuota', S.fmt(canonTotal));
        S.setText('res_opcion', S.fmt(valorOpcion));
        S.setText('lea_inicial', S.cop(cuotaInicial));
        S.setText('lea_ingreso', S.cop(ingresoMin));
        S.setText('lea_canon_base', S.cop(canonBase));
        S.setText('lea_seguros', S.cop(segurosMes));
        S.setText('lea_intereses', S.cop(totalIntereses));
        S.setText('lea_hero_sub', 'Plazo: ' + plazoAnios + ' años (' + n + ' cánones) · Financiación ' + porcFin + '% · Opción de compra ' + opcionPorc + '%');

        var ahorroInicial = Math.max(0, hipInicial - cuotaInicial);
        S.setHtml('lea_ventaja_txt', '<strong>Ahorro en cuota inicial:</strong> Frente a un crédito hipotecario del 70%, necesitas <strong>' + S.cop(ahorroInicial) + ' menos</strong> de cuota inicial' + (mod === 'familiar' ? ' y puedes aplicar deducción de intereses en declaración de renta.' : '.'));

        S.setHtml('lea_compare_body',
            '<tr><td>Porcentaje financiado</td><td>' + porcFin + '% (' + S.cop(valorFinanciar) + ')</td><td>70% (' + S.cop(hipFin) + ')</td></tr>'
            + '<tr><td>Cuota inicial requerida</td><td style="color:#15803d;">' + S.cop(cuotaInicial) + '</td><td>' + S.cop(hipInicial) + '</td></tr>'
            + '<tr><td>Pago mensual estimado (con seguros)</td><td>' + S.cop(canonTotal) + '</td><td>' + S.cop(hipCuotaTotal) + '</td></tr>'
            + '<tr><td>Pago final al terminar plazo</td><td>' + S.cop(valorOpcion) + ' (' + opcionPorc + '% opción compra)</td><td>$0 (inmueble 100% libre)</td></tr>'
            + '<tr><td>Gastos de hipoteca al inicio</td><td style="color:#15803d;">No requiere hipoteca</td><td>~0,7% – 1,0% adicional</td></tr>'
            + '<tr><td>Titularidad durante el plazo</td><td>Entidad financiera (Locatario)</td><td>Comprador (con gravamen hipotecario)</td></tr>'
        );

        document.getElementById('resultado_leasing').style.display = 'block';
        document.getElementById('lea_wa_btn').href = S.waUrl(
            '*Simulador:* Leasing Habitacional (' + (mod === 'familiar' ? 'Familiar' : 'No Familiar') + ')\n'
            + '*Inmueble:* ' + S.cop(valor) + '\n'
            + '*Financiación (' + porcFin + '%):* ' + S.cop(valorFinanciar) + '\n'
            + '*Canon mensual aprox.:* ' + S.cop(canonTotal) + ' (' + plazoAnios + ' años)\n'
            + '*Opción de compra (' + opcionPorc + '%):* ' + S.cop(valorOpcion)
        );
    };

    ['valor_inmueble', 'lea_porc_fin', 'opcion_compra', 'tasa_interes', 'plazo', 'lea_modalidad'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularLeasing);
            el.addEventListener('change', calcularLeasing);
        }
    });
    window.CMI_SIM.bindPresets(calcularLeasing);
    calcularLeasing();
})();
</script>
@endsection
