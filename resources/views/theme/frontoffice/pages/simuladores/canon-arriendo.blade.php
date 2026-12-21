@extends('theme.frontoffice.layouts.template')

@section('title', 'Calculadora de Canon de Arriendo, Prorrateo por Días e Indemnización Ley 820 | Consulta Mis Inmuebles')
@section('meta_description', 'Herramienta 3 en 1 para arrendadores e inquilinos en Colombia: calcula el canon sugerido y tope legal (Art. 18 Ley 820), prorrateo exacto por días habitados e indemnización por terminación anticipada (Arts. 22 y 24).')
@section('meta_keywords', 'calcular canon de arrendamiento Colombia, tope 1 por ciento Ley 820, arriendo proporcional por días, indemnización terminación contrato arrendamiento 3 meses Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-canon.jpg')
@section('meta_image_alt', 'Calculadora de Canon Legal de Arriendo, Prorrateo e Indemnización Ley 820 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'canon',
        'breadcrumb' => 'Canon, Prorrateo e Indemnización',
        'lawBadge' => 'Ley 820 de 2003 (Arts. 18, 22 y 24) · Colombia 2026',
        'heading' => 'Calculadora de Canon Ideal, Prorrateo y Terminación de Arriendo',
        'lead' => 'Tres calculadoras esenciales en un solo lugar: estima el canon óptimo de tu inmueble y su tope legal, liquida días proporcionales al entregar/recibir y calcula la indemnización legal por terminación anticipada.'
    ])

    <div class="container">
        <div class="cmi-sim-seg" style="max-width:780px;margin:0 auto 22px;">
            <button type="button" class="cmi-sim-seg-btn active" data-c3-tab="canon"><i class="fa fa-key"></i> 1. Canon Ideal y Tope 1%</button>
            <button type="button" class="cmi-sim-seg-btn" data-c3-tab="prorrateo"><i class="fa fa-calendar"></i> 2. Prorrateo por Días</button>
            <button type="button" class="cmi-sim-seg-btn" data-c3-tab="indemnizacion"><i class="fa fa-gavel"></i> 3. Terminación Anticipada</button>
        </div>

        {{-- TAB 1: CANON IDEAL Y TOPE LEGAL ART. 18 --}}
        <div id="tab_c3_canon" class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-key"></i></span>
                    <div>
                        <h2>1. Estima el Canon de tu Inmueble</h2>
                        <small>Verifica el rango de mercado y el tope máximo legal del Art. 18 Ley 820/2003.</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="cn_val_comercial">Valor Comercial Estimado (COP)</label>
                        <input type="number" id="cn_val_comercial" class="cmi-sim-input" value="280000000" min="20000000" step="5000000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cn_avaluo_cat">Avalúo Catastral Vigente (COP)</label>
                        <input type="number" id="cn_avaluo_cat" class="cmi-sim-input" value="180000000" min="0" step="5000000">
                        <span class="cmi-sim-hint">Base legal: máx. 1% del valor comercial (sin superar 2× avalúo catastral)</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="cn_uso">Tipo de Uso del Inmueble</label>
                        <select id="cn_uso" class="cmi-sim-select">
                            <option value="vivienda">Vivienda Urbana (Mercado típico: 0,45% – 0,60%)</option>
                            <option value="amoblado">Vivienda Amoblada (Mercado típico: 0,65% – 0,85%)</option>
                            <option value="comercial">Local / Oficina / Bodega (Mercado típico: 0,70% – 1,00%)</option>
                        </select>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="cn_admon">Administración PH (COP/mes)</label>
                        <input type="number" id="cn_admon" class="cmi-sim-input" value="220000" min="0" step="20000">
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="cn_comision">Modalidad de Administración Inmobiliaria</label>
                        <select id="cn_comision" class="cmi-sim-select">
                            <option value="10">Administración Integral CMI (10% + póliza incluida)</option>
                            <option value="8">Administración Estándar (8% mensual)</option>
                            <option value="0">Administración directa por propietario (0%)</option>
                        </select>
                    </div>
                </div>

                <button type="button" onclick="calcCanon()" class="cmi-sim-btn-primary"><i class="fa fa-calculator"></i> Calcular Canon y Renta Neta</button>
            </div>

            <div class="cmi-sim-card">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Canon Mensual Sugerido de Mercado</div>
                    <div class="cmi-res-hero-value" id="cn_sugerido">$0</div>
                    <div class="cmi-res-hero-sub" id="cn_rango_txt">Rango competitivo de colocación rápida</div>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-amber">
                        <span>Tope Legal Máximo (Art. 18 Ley 820)</span>
                        <strong id="cn_tope_legal">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-green">
                        <span>Ingreso Neto Propietario / Mes</span>
                        <strong id="cn_neto_prop">$0</strong>
                    </div>
                </div>

                <ul class="cmi-res-list">
                    <li><span>Canon comercial sugerido (base)</span><strong id="cn_l_canon">$0</strong></li>
                    <li><span>Cuota de administración PH (referencia inquilino)</span><strong id="cn_l_admon">$0</strong></li>
                    <li><span>Total mensual que pagaría el inquilino</span><strong id="cn_l_total_inq">$0</strong></li>
                    <li><span>Comisión administración inmobiliaria</span><strong id="cn_l_comision">$0</strong></li>
                    <li class="is-total"><span>Ingreso neto anual estimado para el propietario</span><strong id="cn_l_anual">$0</strong></li>
                </ul>

                <div class="cmi-sim-actions-row">
                    <a id="cn_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Consignar mi Inmueble en Arriendo
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir Resumen
                    </button>
                </div>
            </div>
        </div>

        {{-- TAB 2: PRORRATEO EXACTO POR DIAS --}}
        <div id="tab_c3_prorrateo" class="cmi-sim-grid" style="display:none;">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-calendar"></i></span>
                    <div>
                        <h2>2. Prorrateo Exacto de Arriendo por Días</h2>
                        <small>Base mes comercial de 30 días (práctica estándar colombiana).</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="pr_canon">Canon Mensual Pactado (COP)</label>
                        <input type="number" id="pr_canon" class="cmi-sim-input" value="1500000" min="100000" step="50000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="pr_admon">Administración Mensual (Opcional)</label>
                        <input type="number" id="pr_admon" class="cmi-sim-input" value="200000" min="0" step="10000">
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="pr_dias">Número de Días a Cobrar / Liquidar</label>
                        <input type="number" id="pr_dias" class="cmi-sim-input" value="14" min="1" max="30" step="1">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="pr_base">Base de Cálculo</label>
                        <select id="pr_base" class="cmi-sim-select">
                            <option value="30">Mes comercial (30 días — estándar legal)</option>
                            <option value="31">Mes calendario de 31 días</option>
                            <option value="28">Febrero (28 días)</option>
                        </select>
                    </div>
                </div>

                <button type="button" onclick="calcProrrateo()" class="cmi-sim-btn-primary"><i class="fa fa-calculator"></i> Liquidar Arriendo Proporcional</button>
            </div>

            <div class="cmi-sim-card">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Total Proporcional a Pagar</div>
                    <div class="cmi-res-hero-value" id="pr_total">$0</div>
                    <div class="cmi-res-hero-sub" id="pr_sub">Correspondiente a los días exactos de ocupación</div>
                </div>
                <ul class="cmi-res-list">
                    <li><span>Valor diario del canon</span><strong id="pr_dia_canon">$0</strong></li>
                    <li><span>Canon proporcional (<span id="pr_lbl_d1">14</span> días)</span><strong id="pr_canon_prop">$0</strong></li>
                    <li><span>Administración proporcional (<span id="pr_lbl_d2">14</span> días)</span><strong id="pr_admon_prop">$0</strong></li>
                    <li class="is-total"><span>Total a cancelar por fracción de mes</span><strong id="pr_total_dup">$0</strong></li>
                </ul>
                <div class="cmi-sim-actions-row">
                    <a id="pr_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa"><i class="fa fa-whatsapp"></i> Enviar por WhatsApp</a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline"><i class="fa fa-print"></i> Imprimir</button>
                </div>
            </div>
        </div>

        {{-- TAB 3: TERMINACIÓN ANTICIPADA LEY 820 --}}
        <div id="tab_c3_indemnizacion" class="cmi-sim-grid" style="display:none;">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-gavel"></i></span>
                    <div>
                        <h2>3. Indemnización por Terminación Unilateral</h2>
                        <small>Artículos 22 (Arrendador) y 24 (Arrendatario) de la Ley 820 de 2003.</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="ind_canon">Canon Mensual Vigente (COP)</label>
                        <input type="number" id="ind_canon" class="cmi-sim-input" value="1800000" min="100000" step="50000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="ind_quien">¿Quién termina el contrato antes del vencimiento?</label>
                        <select id="ind_quien" class="cmi-sim-select">
                            <option value="arrendatario">Arrendatario — Sin justa causa antes del vencimiento (Art. 24)</option>
                            <option value="arrendador">Arrendador — Sin justa causa durante prórroga (Art. 22 num. 7)</option>
                            <option value="arrendador_especial">Arrendador — Causal especial (venta / vivienda propia · Art. 22 num. 8)</option>
                            <option value="vencimiento">Cualquiera — Al vencimiento con 3 meses de preaviso</option>
                        </select>
                    </div>
                </div>

                <button type="button" onclick="calcIndemnizacion()" class="cmi-sim-btn-primary"><i class="fa fa-gavel"></i> Calcular Indemnización y Preaviso Legal</button>
            </div>

            <div class="cmi-sim-card">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Indemnización Legal Estimada (Ley 820 de 2003)</div>
                    <div class="cmi-res-hero-value" id="ind_valor">$0</div>
                    <div class="cmi-res-hero-sub" id="ind_sub">Preaviso mínimo obligatorio: 3 meses por escrito</div>
                </div>
                <div id="ind_alert" class="cmi-sim-alert is-info">
                    <i class="fa fa-balance-scale"></i>
                    <span id="ind_detalle"></span>
                </div>
                <div class="cmi-sim-actions-row">
                    <a id="ind_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa"><i class="fa fa-whatsapp"></i> Asesoría Jurídica CMI</a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline"><i class="fa fa-print"></i> Imprimir</button>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Base Legal Arrendamiento de Vivienda Urbana (Ley 820 de 2003)</h4>
            <ul>
                <li><strong>Artículo 18 (Renta de arrendamiento):</strong> El precio mensual no podrá exceder el <strong>1% del valor comercial del inmueble</strong>; a su vez, la estimación comercial para efectos de arrendamiento no podrá exceder el equivalente a <strong>dos (2) veces el avalúo catastral vigente</strong>.</li>
                <li><strong>Artículos 22 y 24 (Terminación unilateral):</strong> La terminación anticipada sin justa causa exige preaviso mínimo de <strong>3 meses</strong> por servicio postal autorizado y el pago de una indemnización equivalente a <strong>3 meses de canon</strong> (o 1,5 meses si el arrendador invoca causal especial del numeral 8 del Art. 22 con más de 4 años de contrato). Al vencimiento con 3 meses de preaviso por el arrendatario, la indemnización es $0.</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    document.querySelectorAll('[data-c3-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var t = this.getAttribute('data-c3-tab');
            document.querySelectorAll('[data-c3-tab]').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            ['canon', 'prorrateo', 'indemnizacion'].forEach(function (k) {
                var pane = document.getElementById('tab_c3_' + k);
                if (pane) pane.style.display = (k === t) ? 'grid' : 'none';
            });
        });
    });

    window.calcCanon = function () {
        var S = window.CMI_SIM;
        var valCom = S.num('cn_val_comercial', 280000000);
        var valCat = Math.max(0, S.num('cn_avaluo_cat', 180000000));
        var uso = document.getElementById('cn_uso').value;
        var admon = Math.max(0, S.num('cn_admon', 0));
        var comPct = S.num('cn_comision', 10);

        if (valCom <= 0) return;

        // Tope legal Art. 18 Ley 820 (vivienda): 1% de min(valor comercial, 2 * avaluo catastral si se ingresa)
        var baseLegal = (uso !== 'comercial' && valCat > 0) ? Math.min(valCom, valCat * 2) : valCom;
        var topeLegal = baseLegal * 0.01;

        var rateLow = 0.0045, rateMid = 0.0052, rateHigh = 0.0060;
        if (uso === 'amoblado') { rateLow = 0.0065; rateMid = 0.0075; rateHigh = 0.0085; }
        if (uso === 'comercial') { rateLow = 0.0070; rateMid = 0.0085; rateHigh = 0.0100; }

        var canonSug = Math.min(valCom * rateMid, uso !== 'comercial' ? topeLegal : valCom * rateMid);
        var comision = canonSug * (comPct / 100);
        var netoProp = canonSug - comision;

        S.setText('cn_sugerido', S.cop(canonSug) + '/mes');
        S.setText('cn_rango_txt', 'Rango de mercado estimado: ' + S.cop(valCom * rateLow) + ' a ' + S.cop(Math.min(valCom * rateHigh, uso !== 'comercial' ? topeLegal : valCom * rateHigh)));
        S.setText('cn_tope_legal', uso === 'comercial' ? 'Libre pacto (C. Co.)' : S.cop(topeLegal));
        S.setText('cn_neto_prop', S.cop(netoProp));
        S.setText('cn_l_canon', S.cop(canonSug));
        S.setText('cn_l_admon', S.cop(admon));
        S.setText('cn_l_total_inq', S.cop(canonSug + admon));
        S.setText('cn_l_comision', '-' + S.cop(comision) + ' (' + comPct + '%)');
        S.setText('cn_l_anual', S.cop(netoProp * 12));

        document.getElementById('cn_wa_btn').href = S.waUrl(
            '*Simulador:* Canon de Arrendamiento (Art. 18 Ley 820)\n'
            + '*Inmueble:* ' + S.cop(valCom) + ' (' + uso + ')\n'
            + '*Canon sugerido:* ' + S.cop(canonSug) + '/mes | *Ingreso neto:* ' + S.cop(netoProp) + '/mes'
        );
    };

    window.calcProrrateo = function () {
        var S = window.CMI_SIM;
        var canon = S.num('pr_canon', 1500000);
        var admon = Math.max(0, S.num('pr_admon', 0));
        var dias = Math.max(1, Math.min(31, parseInt(document.getElementById('pr_dias').value || '14', 10)));
        var base = parseInt(document.getElementById('pr_base').value || '30', 10);

        var diaCanon = canon / base;
        var canonProp = diaCanon * dias;
        var admonProp = (admon / base) * dias;
        var total = canonProp + admonProp;

        S.setText('pr_total', S.cop(total));
        S.setText('pr_total_dup', S.cop(total));
        S.setText('pr_sub', 'Liquidación proporcional de ' + dias + ' días sobre base de ' + base + ' días');
        S.setText('pr_dia_canon', S.cop(diaCanon) + '/día');
        S.setText('pr_lbl_d1', dias);
        S.setText('pr_lbl_d2', dias);
        S.setText('pr_canon_prop', S.cop(canonProp));
        S.setText('pr_admon_prop', S.cop(admonProp));

        document.getElementById('pr_wa_btn').href = S.waUrl(
            '*Simulador:* Prorrateo de Arriendo por Días\n'
            + '*Canon mensual:* ' + S.cop(canon) + ' | *Días:* ' + dias + '/' + base + '\n'
            + '*Total proporcional:* ' + S.cop(total)
        );
    };

    window.calcIndemnizacion = function () {
        var S = window.CMI_SIM;
        var canon = S.num('ind_canon', 1800000);
        var quien = document.getElementById('ind_quien').value;
        var valor = 0, msg = '', cls = 'is-info';

        if (quien === 'arrendatario') {
            valor = canon * 3;
            cls = 'is-warning';
            msg = '<strong>Art. 24 Ley 820 de 2003:</strong> El arrendatario puede terminar unilateralmente avisando por correo certificado con mínimo <strong>3 meses de antelación</strong> y pagando una indemnización de <strong>3 meses de canon (' + S.cop(valor) + ')</strong>.';
        } else if (quien === 'arrendador') {
            valor = canon * 3;
            cls = 'is-warning';
            msg = '<strong>Art. 22 Num. 7 Ley 820 de 2003:</strong> Durante las prórrogas, el arrendador puede dar por terminado el contrato con <strong>3 meses de preaviso</strong> y consignando a favor del arrendatario <strong>3 meses de canon (' + S.cop(valor) + ')</strong>.';
        } else if (quien === 'arrendador_especial') {
            valor = canon * 1.5;
            cls = 'is-info';
            msg = '<strong>Art. 22 Num. 8 Ley 820 de 2003:</strong> Cuando el arrendador necesita el inmueble para vivienda propia, demolición/obra o entrega por compraventa (con contrato ≥ 4 años), aplica preaviso de <strong>3 meses</strong> e indemnización reducida de <strong>1,5 meses (' + S.cop(valor) + ')</strong> (o caución de 6 meses si es inferior a 4 años).';
        } else {
            valor = 0;
            cls = 'is-success';
            msg = '<strong>Terminación sin indemnización ($0):</strong> Al terminar en la fecha de vencimiento inicial o de prórroga, notificando por escrito con mínimo <strong>3 meses de anticipación</strong> (Art. 24 num. 5), NO se causa indemnización.';
        }

        S.setText('ind_valor', S.cop(valor));
        document.getElementById('ind_alert').className = 'cmi-sim-alert ' + cls;
        S.setHtml('ind_detalle', msg);
        document.getElementById('ind_wa_btn').href = S.waUrl(
            '*Simulador:* Terminación de Contrato Ley 820 de 2003\n'
            + '*Canon vigente:* ' + S.cop(canon) + '\n'
            + '*Indemnización estimada:* ' + S.cop(valor)
        );
    };

    ['cn_val_comercial', 'cn_avaluo_cat', 'cn_uso', 'cn_admon', 'cn_comision'].forEach(function (id) {
        var el = document.getElementById(id); if (el) { el.addEventListener('input', calcCanon); el.addEventListener('change', calcCanon); }
    });
    ['pr_canon', 'pr_admon', 'pr_dias', 'pr_base'].forEach(function (id) {
        var el = document.getElementById(id); if (el) { el.addEventListener('input', calcProrrateo); el.addEventListener('change', calcProrrateo); }
    });
    ['ind_canon', 'ind_quien'].forEach(function (id) {
        var el = document.getElementById(id); if (el) { el.addEventListener('input', calcIndemnizacion); el.addEventListener('change', calcIndemnizacion); }
    });
    calcCanon(); calcProrrateo(); calcIndemnizacion();
})();
</script>
@endsection
