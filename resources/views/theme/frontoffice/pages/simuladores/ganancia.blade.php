@extends('theme.frontoffice.layouts.template')

@section('title', 'Calculadora de Ganancia Ocasional y Utilidad Neta al Vender Inmueble Colombia 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Calcula el impuesto de ganancia ocasional (15% Ley 2277 de 2022), la exención de 5.000 UVT en vivienda de habitación (Art. 311-1 E.T.), retención 1%, gastos notariales y tu utilidad neta real al vender.')
@section('meta_keywords', 'calculadora ganancia ocasional venta inmueble Colombia 2026, impuesto venta casa Colombia 15 por ciento, exención 5000 UVT vivienda Art 311-1, utilidad neta vender propiedad, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-ganancia.jpg')
@section('meta_image_alt', 'Calculadora de Ganancia Ocasional y Utilidad Neta al Vender Colombia 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'ganancia',
        'breadcrumb' => 'Ganancia Ocasional y Venta Neta',
        'lawBadge' => 'Ley 2277 de 2022 · Art. 311-1 y 398 E.T. · UVT 2026',
        'heading' => 'Calculadora de Ganancia Ocasional y Utilidad Neta al Vender',
        'lead' => 'Indispensable antes de fijar el precio de venta: conoce tu impuesto real de Ganancia Ocasional (15%), la exención legal de 5.000 UVT en vivienda de habitación, retención en notaría, corretaje y dinero libre que recibes.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-line-chart"></i></span>
                    <div>
                        <h2>Datos Fiscales y Comerciales de la Venta</h2>
                        <small>Cálculo para vendedores personas naturales en Colombia (UVT 2026 = ${{ number_format(config('colombia_real_estate.uvt'), 0, ',', '.') }}).</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="gan_precio_venta">Precio de Venta Esperado (COP)</label>
                        <input type="number" id="gan_precio_venta" class="cmi-sim-input" value="420000000" min="10000000" step="5000000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="gan_costo_fiscal">Costo Fiscal del Inmueble (COP)</label>
                        <input type="number" id="gan_costo_fiscal" class="cmi-sim-input" value="220000000" min="0" step="5000000">
                        <span class="cmi-sim-hint">Mayor entre escritura reajustada o avalúo catastral declarado</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="gan_mejoras">Mejoras y Remodelaciones Soportadas (COP)</label>
                        <input type="number" id="gan_mejoras" class="cmi-sim-input" value="15000000" min="0" step="1000000">
                        <span class="cmi-sim-hint">Facturadas y declarables fiscalmente</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="gan_tiempo">Tiempo de Posesión del Inmueble</label>
                        <select id="gan_tiempo" class="cmi-sim-select">
                            <option value="mas2">2 años o más (Ganancia Ocasional · 15%)</option>
                            <option value="menos2">Menos de 2 años (Renta Ordinaria · tarifa progresiva)</option>
                        </select>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="gan_corretaje">Comisión Inmobiliaria / Corretaje (%)</label>
                        <select id="gan_corretaje" class="cmi-sim-select">
                            <option value="3">3% — Inmueble Urbano (estándar Lonja)</option>
                            <option value="4">4% — Rural / Campestre</option>
                            <option value="5">5% — Rural / Especial</option>
                            <option value="0">0% — Venta directa sin corredor</option>
                        </select>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="gan_saldo_hipoteca">Saldo de Hipoteca a Cancelar (COP)</label>
                        <input type="number" id="gan_saldo_hipoteca" class="cmi-sim-input" value="0" min="0" step="5000000">
                        <span class="cmi-sim-hint">Si el inmueble tiene crédito vigente</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" id="gan_exencion_afc" checked style="width:17px;height:17px;">
                            <span>Es vivienda de habitación y depositaré el dinero en cuenta AFC / abonaré a hipoteca (<strong>Exención legal Art. 311-1 E.T.: primeras 5.000 UVT = ${{ number_format(config('colombia_real_estate.uvt') * 5000, 0, ',', '.') }}</strong>)</span>
                        </label>
                    </div>
                </div>

                <button type="button" onclick="calcularGanancia()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Calcular Impuesto y Dinero Libre Neto
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_ganancia">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Dinero Libre Neto Estimado para el Vendedor</div>
                    <div class="cmi-res-hero-value" id="gan_liquido_final">$0</div>
                    <div class="cmi-res-hero-sub" id="gan_hero_sub">Después de gastos notariales, corretaje, impuestos y cancelación de deuda</div>
                </div>

                <div id="gan_alert" class="cmi-sim-alert is-success">
                    <i class="fa fa-info-circle"></i>
                    <span id="gan_alert_txt"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi">
                        <span>Utilidad Fiscal Bruta</span>
                        <strong id="gan_utilidad_bruta">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-green">
                        <span>Exención Aplicada (Art. 311-1 E.T.)</span>
                        <strong id="gan_exencion_val">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Impuesto Ganancia Ocasional (15%)</span>
                        <strong id="gan_impuesto_total">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Saldo a Pagar en Renta (tras Ret. 1%)</span>
                        <strong id="gan_saldo_dian">$0</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Precio de venta acordado</span><strong id="gan_r_venta">$0</strong></li>
                    <li><span>(-) Retención en la fuente notaría (1% anticipo)</span><strong id="gan_r_retencion">$0</strong></li>
                    <li><span>(-) Derechos notariales vendedor (50% + IVA y copias)</span><strong id="gan_r_notaria">$0</strong></li>
                    <li><span>(-) Saldo adicional impuesto en declaración de renta</span><strong id="gan_r_imp_extra">$0</strong></li>
                    <li><span>(-) Comisión de corretaje inmobiliario</span><strong id="gan_r_corretaje">$0</strong></li>
                    <li id="gan_row_hip" style="display:none;"><span>(-) Cancelación saldo hipoteca</span><strong id="gan_r_hip">$0</strong></li>
                    <li class="is-total"><span>Dinero libre real que recibe el vendedor</span><strong id="gan_r_neto">$0</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a id="gan_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Solicitar Avalúo y Venta con CMI
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir Resumen PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Sustento Tributario Colombia 2026</h4>
            <ul>
                <li><strong>Ley 2277 de 2022 (Art. 314 E.T.):</strong> Elevó la tarifa única del impuesto de <strong>Ganancia Ocasional al 15%</strong> para bienes inmuebles poseídos durante 2 años o más.</li>
                <li><strong>Exención Vivienda de Habitación (Art. 311-1 E.T., modificado por Ley 2277/2022):</strong> Están exentas las primeras <strong>5.000 UVT (${{ number_format(config('colombia_real_estate.uvt') * 5000, 0, ',', '.') }} en 2026)</strong> de la utilidad generada en la venta de la casa o apartamento de habitación, siempre que la totalidad de los dineros recibidos se depositen en una cuenta AFC y/o se destinen al pago total o parcial de créditos hipotecarios vinculados al inmueble.</li>
                <li><strong>Retención en la fuente (Art. 398 E.T.):</strong> El 1% retenido en notaría es un <strong>anticipo</strong> que se descuenta del impuesto definitivo en tu declaración de renta. Consulta siempre con tu contador antes de escriturar.</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    window.calcularGanancia = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var venta = S.num('gan_precio_venta', 420000000);
        var costo = Math.max(0, S.num('gan_costo_fiscal', 220000000));
        var mejoras = Math.max(0, S.num('gan_mejoras', 0));
        var tiempo = document.getElementById('gan_tiempo').value;
        var corrPct = S.num('gan_corretaje', 3);
        var saldoHip = Math.max(0, S.num('gan_saldo_hipoteca', 0));
        var usaExencion = document.getElementById('gan_exencion_afc').checked;

        if (venta <= 0) return;

        var costoAjustado = costo + mejoras;
        var utilidad = Math.max(0, venta - costoAjustado);
        var topeExencion = L.exencion_vivienda_uvt * L.uvt; // 5.000 UVT 2026
        var exencion = (tiempo === 'mas2' && usaExencion) ? Math.min(utilidad, topeExencion) : 0;
        var baseGravable = Math.max(0, utilidad - exencion);

        var impuesto = 0;
        var alertEl = document.getElementById('gan_alert');
        if (tiempo === 'mas2') {
            impuesto = baseGravable * (L.ganancia_ocasional_rate / 100);
            if (impuesto === 0) {
                alertEl.className = 'cmi-sim-alert is-success';
                S.setHtml('gan_alert_txt', '<strong>Impuesto de Ganancia Ocasional $0:</strong> Tu utilidad queda cubierta por la exención de 5.000 UVT (' + S.cop(topeExencion) + ') depositando el producto de la venta en cuenta AFC o pagando hipoteca (Art. 311-1 E.T.).');
            } else {
                alertEl.className = 'cmi-sim-alert is-info';
                S.setHtml('gan_alert_txt', '<strong>Ganancia Ocasional al 15% (Ley 2277/2022):</strong> Base gravable de ' + S.cop(baseGravable) + '. El 1% retenido en notaría se descuenta como anticipo en tu declaración de renta.');
            }
        } else {
            // Menos de 2 años: renta ordinaria estimada (aprox. 24%-28% marginal si supera topes)
            impuesto = baseGravable * 0.28;
            alertEl.className = 'cmi-sim-alert is-warning';
            S.setHtml('gan_alert_txt', '<strong>Atención (< 2 años de posesión):</strong> No aplica tarifa del 15% ni exención de 5.000 UVT; la utilidad suma a tu <strong>Renta Líquida Ordinaria</strong> (Art. 241 E.T., hasta 33%–39%). Aquí se estima una tasa media referencial del 28%.');
        }

        var retencion = venta * 0.01;
        var notariaVend = ((venta * L.notaria_derechos_con_iva) + L.notaria_copias_base) / 2;
        var corretaje = venta * (corrPct / 100);
        var saldoDian = Math.max(0, impuesto - retencion);
        var saldoFavor = Math.max(0, retencion - impuesto);

        var liquido = Math.max(0, venta - retencion - notariaVend - saldoDian - corretaje - saldoHip);

        S.setText('gan_liquido_final', S.cop(liquido));
        S.setText('gan_hero_sub', 'Representa el ' + ((liquido / venta) * 100).toFixed(1) + '% del precio de venta' + (saldoFavor > 0 ? ' (+ ' + S.cop(saldoFavor) + ' de saldo a favor en retención)' : ''));
        S.setText('gan_utilidad_bruta', S.cop(utilidad));
        S.setText('gan_exencion_val', S.cop(exencion));
        S.setText('gan_impuesto_total', S.cop(impuesto));
        S.setText('gan_saldo_dian', saldoDian > 0 ? S.cop(saldoDian) : ('$0 (Saldo favor: ' + S.cop(saldoFavor) + ')'));

        S.setText('gan_r_venta', S.cop(venta));
        S.setText('gan_r_retencion', '-' + S.cop(retencion));
        S.setText('gan_r_notaria', '-' + S.cop(notariaVend));
        S.setText('gan_r_imp_extra', '-' + S.cop(saldoDian));
        S.setText('gan_r_corretaje', '-' + S.cop(corretaje));
        document.getElementById('gan_row_hip').style.display = saldoHip > 0 ? 'flex' : 'none';
        S.setText('gan_r_hip', '-' + S.cop(saldoHip));
        S.setText('gan_r_neto', S.cop(liquido));

        document.getElementById('gan_wa_btn').href = S.waUrl(
            '*Simulador:* Ganancia Ocasional y Utilidad Neta de Venta 2026\n'
            + '*Precio venta:* ' + S.cop(venta) + ' | *Costo fiscal:* ' + S.cop(costoAjustado) + '\n'
            + '*Impuesto estimado:* ' + S.cop(impuesto) + '\n'
            + '*Dinero libre estimado:* ' + S.cop(liquido)
        );
    };

    ['gan_precio_venta', 'gan_costo_fiscal', 'gan_mejoras', 'gan_tiempo', 'gan_corretaje', 'gan_saldo_hipoteca', 'gan_exencion_afc'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularGanancia);
            el.addEventListener('change', calcularGanancia);
        }
    });
    calcularGanancia();
})();
</script>
@endsection
