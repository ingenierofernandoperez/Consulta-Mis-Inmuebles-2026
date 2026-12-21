@extends('theme.frontoffice.layouts.template')

@section('title', 'Calculadora de Rentabilidad Inmobiliaria (ROI, Cap Rate) y Comprar vs Arrendar 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Evalúa si un inmueble es buena inversión en Colombia 2026: calcula Rentabilidad Bruta, Cap Rate real, flujo de caja, años de retorno y compara financieramente Comprar vs Arrendar.')
@section('meta_keywords', 'calculadora rentabilidad inmobiliaria Colombia 2026, Cap Rate vivienda, ROI inversión finca raíz, comprar o arrendar calculadora Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-rentabilidad.jpg')
@section('meta_image_alt', 'Calculadora de Rentabilidad Inmobiliaria (ROI / Cap Rate) y Comprar vs Arrendar 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'rentabilidad',
        'breadcrumb' => 'Rentabilidad (ROI) y Comprar vs Arrendar',
        'lawBadge' => 'Análisis Financiero Inmobiliario · IPC 5,10% · Colombia 2026',
        'heading' => 'Calculadora de Rentabilidad (ROI / Cap Rate) y Comprar vs Arrendar',
        'lead' => 'Toma decisiones con cifras reales: evalúa el rendimiento neto anual de un inmueble para arriendo o compara el patrimonio total a largo plazo entre comprar vivienda y seguir arrendando.'
    ])

    <div class="container">
        <div class="cmi-sim-seg" style="max-width:680px;margin:0 auto 22px;">
            <button type="button" class="cmi-sim-seg-btn active" data-roi-tab="inversion"><i class="fa fa-bar-chart"></i> 1. Rentabilidad Inversión (ROI / Cap Rate)</button>
            <button type="button" class="cmi-sim-seg-btn" data-roi-tab="compvsarr"><i class="fa fa-balance-scale"></i> 2. ¿Comprar o Arrendar?</button>
        </div>

        {{-- MODO 1: ROI Y CAP RATE --}}
        <div id="tab_roi_inversion" class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-bar-chart"></i></span>
                    <div>
                        <h2>1. Datos de la Inversión Inmobiliaria</h2>
                        <small>Incluye gastos de compra, vacancia, predial y administración.</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="roi_precio">Valor de Compra del Inmueble (COP)</label>
                        <input type="number" id="roi_precio" class="cmi-sim-input" value="280000000" min="30000000" step="5000000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="roi_extras">Escrituración + Remodelación Inicial (COP)</label>
                        <input type="number" id="roi_extras" class="cmi-sim-input" value="12000000" min="0" step="1000000">
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="roi_canon">Canon Mensual Esperado (COP)</label>
                        <input type="number" id="roi_canon" class="cmi-sim-input" value="1800000" min="100000" step="50000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="roi_ocupacion">Ocupación Estimada al Año (%)</label>
                        <input type="number" id="roi_ocupacion" class="cmi-sim-input" value="92" min="20" max="100" step="1">
                        <span class="cmi-sim-hint">92% = ~11 meses ocupados / 1 mes vacante</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-3">
                    <div class="cmi-sim-field">
                        <label for="roi_predial">Predial Anual (COP)</label>
                        <input type="number" id="roi_predial" class="cmi-sim-input" value="1400000" min="0" step="100000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="roi_comision">Comisión Inmob. (%)</label>
                        <input type="number" id="roi_comision" class="cmi-sim-input" value="10" min="0" max="25" step="1">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="roi_valoriz">Valorización Anual (%)</label>
                        <input type="number" id="roi_valoriz" class="cmi-sim-input" value="6.5" min="0" max="20" step="0.5">
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="roi_mant">Mantenimiento / Seguros Anuales (COP)</label>
                        <input type="number" id="roi_mant" class="cmi-sim-input" value="1200000" min="0" step="200000">
                    </div>
                </div>

                <button type="button" onclick="calcROI()" class="cmi-sim-btn-primary"><i class="fa fa-calculator"></i> Evaluar Rentabilidad Real</button>
            </div>

            <div class="cmi-sim-card">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Retorno Total Estimado (Cap Rate Neto + Valorización)</div>
                    <div class="cmi-res-hero-value" id="roi_total_pct">0% <small style="font-size:15px;font-weight:700;opacity:.85;">E.A.</small></div>
                    <div class="cmi-res-hero-sub" id="roi_hero_sub">Cap Rate puro por arriendo + plusvalía anual estimada</div>
                </div>

                <div id="roi_alert" class="cmi-sim-alert is-success">
                    <i class="fa fa-check-circle"></i>
                    <span id="roi_alert_txt"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Cap Rate (Rentabilidad Neta Arriendo)</span>
                        <strong id="roi_cap_rate">0%</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Rentabilidad Bruta Anual</span>
                        <strong id="roi_bruta">0%</strong>
                    </div>
                    <div class="cmi-res-kpi is-green">
                        <span>Flujo de Caja Neto Mensual</span>
                        <strong id="roi_flujo_mes">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Retorno Capital (Payback solo renta)</span>
                        <strong id="roi_payback">—</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Inversión total (compra + escrituración/mejoras)</span><strong id="roi_inv_tot">$0</strong></li>
                    <li><span>Ingresos efectivos por arriendo / año</span><strong id="roi_ing_anual">$0</strong></li>
                    <li><span>Gastos operativos anuales (comisión + predial + mant.)</span><strong id="roi_gas_anual">$0</strong></li>
                    <li class="is-total"><span>Utilidad operativa neta anual (NOI)</span><strong id="roi_noi">$0</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a id="roi_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa"><i class="fa fa-whatsapp"></i> Buscar Inmuebles de Inversión</a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline"><i class="fa fa-print"></i> Imprimir Análisis PDF</button>
                </div>
            </div>
        </div>

        {{-- MODO 2: COMPRAR VS ARRENDAR --}}
        <div id="tab_roi_compvsarr" class="cmi-sim-grid" style="display:none;">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-balance-scale"></i></span>
                    <div>
                        <h2>2. ¿Me Conviene Comprar o Seguir Arrendando?</h2>
                        <small>Proyección patrimonial comparada con ajuste IPC 5,10%/año.</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="cva_precio">Valor del Inmueble a Comprar (COP)</label>
                        <input type="number" id="cva_precio" class="cmi-sim-input" value="300000000" min="50000000" step="10000000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cva_arriendo">Arriendo Mensual Equivalente (COP)</label>
                        <input type="number" id="cva_arriendo" class="cmi-sim-input" value="1600000" min="300000" step="100000">
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-3">
                    <div class="cmi-sim-field">
                        <label for="cva_horizonte">Horizonte (Años)</label>
                        <input type="number" id="cva_horizonte" class="cmi-sim-input" value="10" min="3" max="20" step="1">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cva_tasa">Tasa Crédito (% E.A.)</label>
                        <input type="number" id="cva_tasa" class="cmi-sim-input" value="11.5" min="5" max="22" step="0.1">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cva_valoriz">Valorización Anual (%)</label>
                        <input type="number" id="cva_valoriz" class="cmi-sim-input" value="6.5" min="0" max="15" step="0.5">
                    </div>
                </div>

                <button type="button" onclick="calcCompraVsArriendo()" class="cmi-sim-btn-primary"><i class="fa fa-balance-scale"></i> Comparar Comprar vs Arrendar</button>
            </div>

            <div class="cmi-sim-card">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Patrimonio Neto Construido al Comprar (en <span id="cva_lbl_yrs">10</span> años)</div>
                    <div class="cmi-res-hero-value" id="cva_patrimonio">$0</div>
                    <div class="cmi-res-hero-sub" id="cva_sub">Valor futuro estimado del inmueble menos saldo pendiente del crédito</div>
                </div>

                <div id="cva_alert" class="cmi-sim-alert is-success">
                    <i class="fa fa-trophy"></i>
                    <span id="cva_verdict"></span>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Total pagado en arriendos acumulados (con ajuste IPC 5,10%)</span><strong id="cva_arriendo_acum">$0</strong></li>
                    <li><span>Arriendo mensual estimado en el año final</span><strong id="cva_arriendo_final">$0</strong></li>
                    <li><span>Cuota mensual crédito hipotecario (70% a 15 años)</span><strong id="cva_cuota_compra">$0</strong></li>
                    <li><span>Valor proyectado del inmueble al año final</span><strong id="cva_valor_futuro">$0</strong></li>
                    <li class="is-total"><span>Patrimonio propio acumulado (Comprando vs $0 Arrendando)</span><strong id="cva_patrimonio_dup">$0</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-sim-btn-outline" style="border-color:#1b5e20;color:#1b5e20 !important;"><i class="fa fa-home"></i> Explorar Ventas</a>
                    <a id="cva_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa"><i class="fa fa-whatsapp"></i> Asesoría Personalizada</a>
                </div>
            </div>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    document.querySelectorAll('[data-roi-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var t = this.getAttribute('data-roi-tab');
            document.querySelectorAll('[data-roi-tab]').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            document.getElementById('tab_roi_inversion').style.display = t === 'inversion' ? 'grid' : 'none';
            document.getElementById('tab_roi_compvsarr').style.display = t === 'compvsarr' ? 'grid' : 'none';
        });
    });

    window.calcROI = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var precio = S.num('roi_precio', 280000000);
        var extras = Math.max(0, S.num('roi_extras', 12000000));
        var canon = S.num('roi_canon', 1800000);
        var ocup = Math.min(100, Math.max(10, S.num('roi_ocupacion', 92))) / 100;
        var predial = Math.max(0, S.num('roi_predial', 1400000));
        var comPct = Math.max(0, S.num('roi_comision', 10)) / 100;
        var valoriz = Math.max(0, S.num('roi_valoriz', 6.5));
        var mant = Math.max(0, S.num('roi_mant', 1200000));

        var invTotal = precio + extras;
        if (invTotal <= 0) return;

        var ingAnual = canon * 12 * ocup;
        var gasAnual = (ingAnual * comPct) + predial + mant;
        var noi = ingAnual - gasAnual;
        var rentBruta = (canon * 12 / invTotal) * 100;
        var capRate = (noi / invTotal) * 100;
        var retornoTotal = capRate + valoriz;
        var payback = noi > 0 ? (invTotal / noi).toFixed(1) + ' años' : 'N/A';

        S.setHtml('roi_total_pct', S.pct(retornoTotal, 2) + ' <small style="font-size:15px;font-weight:700;opacity:.85;">E.A.</small>');
        S.setText('roi_hero_sub', 'Cap Rate neto ' + S.pct(capRate, 2) + ' + Valorización ' + S.pct(valoriz, 1) + ' · Inflación ref. ' + S.pct(L.ipc_arriendo, 2));
        S.setText('roi_cap_rate', S.pct(capRate, 2));
        S.setText('roi_bruta', S.pct(rentBruta, 2));
        S.setText('roi_flujo_mes', S.cop(noi / 12));
        S.setText('roi_payback', payback);
        S.setText('roi_inv_tot', S.cop(invTotal));
        S.setText('roi_ing_anual', S.cop(ingAnual));
        S.setText('roi_gas_anual', '-' + S.cop(gasAnual));
        S.setText('roi_noi', S.cop(noi));

        var al = document.getElementById('roi_alert');
        if (retornoTotal >= 11.5) {
            al.className = 'cmi-sim-alert is-success';
            S.setHtml('roi_alert_txt', '<strong>Excelente inversión inmobiliaria:</strong> El retorno combinado (' + S.pct(retornoTotal, 2) + ' E.A.) supera ampliamente la inflación (5,10%) y compite frente a instrumentos financieros tradicionales con respaldo en activo real.');
        } else if (retornoTotal >= 8) {
            al.className = 'cmi-sim-alert is-info';
            S.setHtml('roi_alert_txt', '<strong>Inversión estable y conservadora:</strong> Combina flujo mensual (' + S.cop(noi / 12) + ') con protección patrimonial contra inflación.');
        } else {
            al.className = 'cmi-sim-alert is-warning';
            S.setHtml('roi_alert_txt', '<strong>Margen ajustado:</strong> Revisa negociar un menor precio de compra o evaluar zonas de mayor valorización/canon en Ibagué y el Tolima.');
        }

        document.getElementById('roi_wa_btn').href = S.waUrl(
            '*Simulador:* Rentabilidad Inmobiliaria (ROI / Cap Rate)\n'
            + '*Inversión:* ' + S.cop(invTotal) + ' | *Canon:* ' + S.cop(canon) + '/mes\n'
            + '*Cap Rate Neto:* ' + S.pct(capRate, 2) + ' | *Retorno Total (con valorización):* ' + S.pct(retornoTotal, 2)
        );
    };

    window.calcCompraVsArriendo = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var precio = S.num('cva_precio', 300000000);
        var arr = S.num('cva_arriendo', 1600000);
        var yrs = Math.min(20, Math.max(3, parseInt(document.getElementById('cva_horizonte').value || '10', 10)));
        var tasa = S.num('cva_tasa', 11.5);
        var valPct = S.num('cva_valoriz', 6.5) / 100;
        var ipc = L.ipc_arriendo / 100;

        // Arriendo acumulado con ajuste IPC anual
        var arrAcum = 0;
        var arrActual = arr;
        for (var y = 0; y < yrs; y++) {
            arrAcum += arrActual * 12;
            arrActual *= (1 + ipc);
        }
        var arrFinalMes = arr * Math.pow(1 + ipc, yrs - 1);

        // Compra: crédito 70% a 15 años (180 meses)
        var cred = precio * 0.70;
        var r = S.eaToMv(tasa);
        var cuota = S.pmt(cred, r, 180);
        var saldo = cred;
        for (var m = 1; m <= Math.min(180, yrs * 12); m++) {
            var intr = saldo * r;
            saldo = Math.max(0, saldo - (cuota - intr));
        }
        var valorFuturo = precio * Math.pow(1 + valPct, yrs);
        var patrimonio = Math.max(0, valorFuturo - saldo);

        S.setText('cva_lbl_yrs', yrs);
        S.setText('cva_patrimonio', S.cop(patrimonio));
        S.setText('cva_patrimonio_dup', S.cop(patrimonio));
        S.setText('cva_arriendo_acum', S.cop(arrAcum));
        S.setText('cva_arriendo_final', S.cop(arrFinalMes) + '/mes');
        S.setText('cva_cuota_compra', S.cop(cuota) + '/mes (fija)');
        S.setText('cva_valor_futuro', S.cop(valorFuturo));
        S.setHtml('cva_verdict', 'En <strong>' + yrs + ' años</strong>, arrendando habrás pagado <strong>' + S.cop(arrAcum) + '</strong> sin patrimonio inmobiliario, mientras comprando habrás construido un patrimonio neto estimado de <strong>' + S.cop(patrimonio) + '</strong> con cuota fija en pesos.');

        document.getElementById('cva_wa_btn').href = S.waUrl(
            '*Simulador:* ¿Comprar o Arrendar? (' + yrs + ' años)\n'
            + '*Inmueble:* ' + S.cop(precio) + ' vs *Arriendo:* ' + S.cop(arr) + '/mes\n'
            + '*Patrimonio proyectado comprando:* ' + S.cop(patrimonio)
        );
    };

    ['roi_precio', 'roi_extras', 'roi_canon', 'roi_ocupacion', 'roi_predial', 'roi_comision', 'roi_valoriz', 'roi_mant'].forEach(function (id) {
        var el = document.getElementById(id); if (el) { el.addEventListener('input', calcROI); el.addEventListener('change', calcROI); }
    });
    ['cva_precio', 'cva_arriendo', 'cva_horizonte', 'cva_tasa', 'cva_valoriz'].forEach(function (id) {
        var el = document.getElementById(id); if (el) { el.addEventListener('input', calcCompraVsArriendo); el.addEventListener('change', calcCompraVsArriendo); }
    });
    calcROI(); calcCompraVsArriendo();
})();
</script>
@endsection
