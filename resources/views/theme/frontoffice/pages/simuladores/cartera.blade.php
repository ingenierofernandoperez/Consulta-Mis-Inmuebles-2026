@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Compra de Cartera Hipotecaria Colombia 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Calcula cuánto ahorras cambiando de banco tu crédito hipotecario o leasing en Colombia 2026: reducción de cuota, recorte de plazo en meses y punto de equilibrio frente a costos de traslado.')
@section('meta_keywords', 'simulador compra de cartera hipotecaria 2026, cesión hipoteca Colombia, bajar cuota hipoteca, mejorar tasa crédito vivienda, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-cartera.jpg')
@section('meta_image_alt', 'Simulador de Compra de Cartera Hipotecaria Colombia 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'cartera',
        'breadcrumb' => 'Compra de Cartera',
        'lawBadge' => 'Ley 546 de 1999 · Cesión de Hipoteca · 2026',
        'heading' => 'Simulador de Compra de Cartera Hipotecaria',
        'lead' => 'Compara tu crédito actual contra una nueva tasa: descubre tu ahorro mensual, cuánto tiempo acortas si mantienes la misma cuota y en cuántos meses recuperas los costos de traslado.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-exchange"></i></span>
                    <div>
                        <h2>Datos de tu Crédito Actual y Oferta Nueva</h2>
                        <small>Sin sanción por prepago en vivienda (Ley 546 de 1999 Art. 17).</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="saldo_actual">Saldo Actual de tu Deuda (COP)</label>
                        <input type="number" id="saldo_actual" class="cmi-sim-input" value="180000000" min="10000000" step="5000000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="saldo_actual" data-preset-val="100000000">$100M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="saldo_actual" data-preset-val="180000000">$180M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="saldo_actual" data-preset-val="250000000">$250M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="saldo_actual" data-preset-val="400000000">$400M</button>
                        </div>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="plazo_restante">Plazo Restante (Meses)</label>
                        <input type="number" id="plazo_restante" class="cmi-sim-input" value="144" min="12" max="360" step="6">
                        <span class="cmi-sim-hint" id="car_plazo_anios">Equivale a 12,0 años</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="car_costos_traslado">Costos de Traslado Estimados (COP)</label>
                        <input type="number" id="car_costos_traslado" class="cmi-sim-input" value="2500000" min="0" step="250000">
                        <span class="cmi-sim-hint">Avalúo + estudio de títulos + cesión</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="tasa_actual">Tasa Actual (% E.A.)</label>
                        <input type="number" id="tasa_actual" class="cmi-sim-input" value="15.2" min="4" max="30" step="0.1">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="tasa_nueva">Nueva Tasa Ofertada (% E.A.)</label>
                        <input type="number" id="tasa_nueva" class="cmi-sim-input" value="11.0" min="4" max="30" step="0.1">
                    </div>
                </div>

                <button type="button" onclick="calcularCartera()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Calcular Ahorro y Punto de Equilibrio
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_cartera">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Ahorro Mensual Estimado (Opción A: Mismo Plazo)</div>
                    <div class="cmi-res-hero-value">$<span id="res_ahorro">0</span><small style="font-size:15px;font-weight:700;opacity:.85;">/mes</small></div>
                    <div class="cmi-res-hero-sub" id="car_hero_sub">Ahorro total neto descontando costos de traslado</div>
                </div>

                <div id="car_verdict" class="cmi-sim-alert is-success">
                    <i class="fa fa-check-circle"></i>
                    <span id="car_verdict_txt"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi">
                        <span>Cuota Actual Estimada</span>
                        <strong>$<span id="res_cuota_actual">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi is-green">
                        <span>Nueva Cuota Mensual</span>
                        <strong>$<span id="res_cuota_nueva">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi is-green">
                        <span>Ahorro Neto Total (Traslado incl.)</span>
                        <strong>$<span id="res_ahorro_total">0</span></strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Punto de Equilibrio</span>
                        <strong id="car_breakeven">—</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Opción A · Ahorro bruto en intereses (mismo plazo)</span><strong id="car_ahorro_bruto">$0</strong></li>
                    <li><span>Opción B · Manteniendo cuota actual, terminas en</span><strong id="car_plazo_opt_b">—</strong></li>
                    <li class="is-total"><span>Opción B · Ahorro total si mantienes la misma cuota</span><strong id="car_ahorro_opt_b">$0</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a id="car_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Consultar Avalúo / Asesoría
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir / Guardar PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Derechos del Deudor Hipotecario en Colombia</h4>
            <ul>
                <li><strong>Prepago sin multa (Ley 546 de 1999 Art. 17 num. 8 y Ley 1555 de 2012):</strong> En Colombia ningún banco puede cobrarte penalidad por pagar anticipadamente tu crédito de vivienda o trasladarlo mediante compra de cartera.</li>
                <li><strong>Cesión de hipoteca:</strong> Muchos bancos permiten ceder la garantía hipotecaria existente evitando levantar y constituir una nueva hipoteca desde cero, reduciendo significativamente los costos notariales.</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    window.calcularCartera = function () {
        var S = window.CMI_SIM;
        var saldo = S.num('saldo_actual', 180000000);
        var meses = Math.max(12, parseInt(document.getElementById('plazo_restante').value || '144', 10));
        var tasaActual = S.num('tasa_actual', 15.2);
        var tasaNueva = S.num('tasa_nueva', 11.0);
        var costos = Math.max(0, S.num('car_costos_traslado', 2500000));

        if (saldo <= 0) return;

        S.setText('car_plazo_anios', 'Equivale a ' + (meses / 12).toFixed(1) + ' años');

        var rAct = S.eaToMv(tasaActual);
        var rNue = S.eaToMv(tasaNueva);
        var cuotaAct = S.pmt(saldo, rAct, meses);
        var cuotaNue = S.pmt(saldo, rNue, meses);
        var ahorroMes = cuotaAct - cuotaNue;
        var ahorroBruto = ahorroMes * meses;
        var ahorroNeto = ahorroBruto - costos;

        S.setText('res_cuota_actual', S.fmt(cuotaAct));
        S.setText('res_cuota_nueva', S.fmt(cuotaNue));

        var verdictEl = document.getElementById('car_verdict');
        if (ahorroMes > 0) {
            S.setText('res_ahorro', S.fmt(ahorroMes));
            S.setText('res_ahorro_total', S.fmt(Math.max(0, ahorroNeto)));
            S.setText('car_ahorro_bruto', S.cop(ahorroBruto));
            var breakMonths = costos > 0 ? Math.ceil(costos / ahorroMes) : 0;
            S.setText('car_breakeven', breakMonths === 0 ? 'Inmediato' : (breakMonths + ' meses'));

            // Opción B: Mantener cuota actual con la nueva tasa -> cuántos meses tarda
            var mesesOptB = meses;
            if (cuotaAct > saldo * rNue) {
                mesesOptB = Math.ceil(-Math.log(1 - (saldo * rNue) / cuotaAct) / Math.log(1 + rNue));
            }
            var mesesRecortados = Math.max(0, meses - mesesOptB);
            var totalPagadoAct = cuotaAct * meses;
            var totalPagadoOptB = cuotaAct * mesesOptB;
            var ahorroOptB = Math.max(0, (totalPagadoAct - totalPagadoOptB) - costos);

            S.setText('car_plazo_opt_b', mesesOptB + ' meses (' + mesesRecortados + ' meses menos)');
            S.setText('car_ahorro_opt_b', S.cop(ahorroOptB));

            if (ahorroNeto > 0 && breakMonths < meses * 0.4) {
                verdictEl.className = 'cmi-sim-alert is-success';
                S.setHtml('car_verdict_txt', '<strong>¡Excelente oportunidad!</strong> Recuperas los costos de traslado en <strong>' + breakMonths + ' meses</strong> y obtienes un ahorro neto real de <strong>' + S.cop(ahorroNeto) + '</strong> (o hasta ' + S.cop(ahorroOptB) + ' manteniendo tu cuota actual).');
            } else {
                verdictEl.className = 'cmi-sim-alert is-warning';
                S.setHtml('car_verdict_txt', '<strong>Evalúa antes de trasladarte:</strong> Aunque bajas la tasa, los costos de traslado tardarían <strong>' + breakMonths + ' meses</strong> en recuperarse. Intenta renegociar directamente la tasa con tu banco actual primero.');
            }
        } else {
            S.setText('res_ahorro', '0');
            S.setText('res_ahorro_total', '0');
            S.setText('car_ahorro_bruto', '$0');
            S.setText('car_breakeven', 'No aplica');
            S.setText('car_plazo_opt_b', 'Sin recorte');
            S.setText('car_ahorro_opt_b', '$0');
            verdictEl.className = 'cmi-sim-alert is-danger';
            S.setHtml('car_verdict_txt', '<strong>No te conviene trasladarte:</strong> La nueva tasa (' + tasaNueva + '% E.A.) es igual o superior a tu tasa actual (' + tasaActual + '% E.A.).');
        }

        document.getElementById('resultado_cartera').style.display = 'block';
        document.getElementById('car_wa_btn').href = S.waUrl(
            '*Simulador:* Compra de Cartera Hipotecaria\n'
            + '*Saldo:* ' + S.cop(saldo) + ' (' + meses + ' meses)\n'
            + '*Tasa:* ' + tasaActual + '% → ' + tasaNueva + '% E.A.\n'
            + '*Ahorro mensual:* ' + S.cop(Math.max(0, ahorroMes)) + ' | *Ahorro neto:* ' + S.cop(Math.max(0, ahorroNeto))
        );
    };

    ['saldo_actual', 'plazo_restante', 'tasa_actual', 'tasa_nueva', 'car_costos_traslado'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularCartera);
            el.addEventListener('change', calcularCartera);
        }
    });
    window.CMI_SIM.bindPresets(calcularCartera);
    calcularCartera();
})();
</script>
@endsection
