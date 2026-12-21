@extends('theme.frontoffice.layouts.template')

@section('title', 'Calculadora de Incremento de Arriendo Colombia 2026 (IPC 5,10% · Ley 820) | Consulta Mis Inmuebles')
@section('meta_description', 'Calcula el aumento legal máximo del arriendo en Colombia para 2026 (IPC DANE 5,10% según Art. 20 Ley 820 de 2003), verifica el tope del 1% comercial y genera la carta de notificación al arrendatario.')
@section('meta_keywords', 'calculadora incremento arriendo 2026 Colombia, cuánto sube el arriendo 2026 IPC 5.10, Ley 820 de 2003 artículo 20, reajuste canon arrendamiento vivienda y comercial, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-arriendo.jpg')
@section('meta_image_alt', 'Calculadora de Incremento de Arriendo Colombia 2026 IPC 5,10% — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'incremento',
        'breadcrumb' => 'Incremento de Arriendo 2026',
        'lawBadge' => 'Ley 820 de 2003 Art. 20 · IPC DANE 2025: 5,10%',
        'heading' => 'Calculadora de Incremento de Arriendo Colombia 2026',
        'lead' => 'Calcula el reajuste legal exacto de tu canon de arrendamiento (vivienda urbana tope 5,10% IPC o locales comerciales según pacto), verifica cuándo entra en vigencia y copia la notificación oficial.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-percent"></i></span>
                    <div>
                        <h2>Datos del Contrato de Arrendamiento</h2>
                        <small>El reajuste NO aplica con el salario mínimo sino con el IPC.</small>
                    </div>
                </div>

                <div class="cmi-sim-seg">
                    <button type="button" class="cmi-sim-seg-btn active" data-inc-tipo="vivienda">Vivienda Urbana (Ley 820 · Máx. 5,10%)</button>
                    <button type="button" class="cmi-sim-seg-btn" data-inc-tipo="comercial">Local / Comercial (Código de Comercio)</button>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="inc_canon">Canon Mensual Actual (COP)</label>
                        <input type="number" id="inc_canon" class="cmi-sim-input" value="1500000" min="100000" step="50000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="inc_canon" data-preset-val="1000000">$1,0M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="inc_canon" data-preset-val="1500000">$1,5M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="inc_canon" data-preset-val="2200000">$2,2M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="inc_canon" data-preset-val="3500000">$3,5M</button>
                        </div>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="inc_porcentaje">Porcentaje de Incremento (%)</label>
                        <input type="number" id="inc_porcentaje" class="cmi-sim-input" value="{{ config('colombia_real_estate.ipc_arriendo') }}" min="0" max="5.10" step="0.1">
                        <span class="cmi-sim-hint" id="inc_pct_hint">Tope legal máximo 2026 vivienda: 5,10% (IPC 2025 DANE)</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="inc_fecha_inicio">Fecha de Inicio / Última Renovación</label>
                        <input type="date" id="inc_fecha_inicio" class="cmi-sim-input" value="2025-06-01">
                        <span class="cmi-sim-hint">El aumento solo aplica al cumplir 12 meses exactos</span>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="inc_admon">Cuota de Administración Actual (Opcional)</label>
                        <input type="number" id="inc_admon" class="cmi-sim-input" value="0" min="0" step="20000">
                        <span class="cmi-sim-hint">La administración se ajusta según asamblea PH</span>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="inc_valor_comercial">Valor Comercial Estimado del Inmueble (Opcional — Control Tope 1%)</label>
                        <input type="number" id="inc_valor_comercial" class="cmi-sim-input" value="250000000" min="0" step="10000000">
                        <span class="cmi-sim-hint">Art. 18 Ley 820/2003: el nuevo canon no puede superar el 1% del valor comercial</span>
                    </div>
                </div>

                <button type="button" onclick="calcularIncremento()" class="cmi-sim-btn-primary">
                    <i class="fa fa-calculator"></i> Calcular Nuevo Canon 2026
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_incremento">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Nuevo Canon Mensual de Arrendamiento 2026</div>
                    <div class="cmi-res-hero-value" id="inc_nuevo_canon">$0</div>
                    <div class="cmi-res-hero-sub" id="inc_hero_sub">Incremento mensual + fecha legal de aplicación</div>
                </div>

                <div id="inc_alert" class="cmi-sim-alert is-success">
                    <i class="fa fa-check-circle"></i>
                    <span id="inc_alert_txt"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Aumento Mensual Exacto</span>
                        <strong id="inc_diff_mes">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Diferencia Anual (12 meses)</span>
                        <strong id="inc_diff_anual">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Fecha en que Aplica el Reajuste</span>
                        <strong id="inc_fecha_aplica">—</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Total Mensual (Canon + Admón)</span>
                        <strong id="inc_total_con_admon">$0</strong>
                    </div>
                </div>

                <div style="margin-top:12px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                        <strong style="font-size:13.5px;color:#0f172a;"><i class="fa fa-envelope-o"></i> Aviso de Reajuste Listo para Enviar (Art. 20 Ley 820)</strong>
                        <button type="button" class="cmi-preset-chip" onclick="window.CMI_SIM.copyText('inc_carta_texto', this)" style="background:#1b5e20;color:#fff !important;border-color:#1b5e20;">
                            <i class="fa fa-copy"></i> Copiar Aviso
                        </button>
                    </div>
                    <div id="inc_carta_texto" class="cmi-copy-box"></div>
                </div>

                <div class="cmi-sim-actions-row">
                    <a id="inc_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Asesoría en Arrendamiento CMI
                    </a>
                    <button type="button" onclick="window.print()" class="cmi-sim-btn-outline">
                        <i class="fa fa-print"></i> Imprimir Liquidación PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Reglas Obligatorias de Reajuste en Colombia (Ley 820 de 2003)</h4>
            <ul>
                <li><strong>Artículo 20 Ley 820 de 2003:</strong> Cada 12 meses de ejecución bajo un mismo precio, el arrendador podrá incrementar el canon hasta en una proporción que no sea superior al <strong>100% del IPC del año calendario inmediatamente anterior (5,10% para 2026)</strong>.</li>
                <li><strong>Notificación obligatoria:</strong> El arrendador debe informar por escrito (correo certificado o canal pactado en el contrato) el monto del incremento y la fecha desde la cual rige; sin aviso previo, el incremento no es exigible.</li>
                <li><strong>Inmuebles comerciales (Arts. 518–524 Código de Comercio):</strong> No se rigen por el límite de la Ley 820; el reajuste depende libremente de lo acordado en el contrato (usualmente IPC o IPC + puntos).</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    var incTipo = 'vivienda';
    document.querySelectorAll('[data-inc-tipo]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            incTipo = this.getAttribute('data-inc-tipo');
            document.querySelectorAll('[data-inc-tipo]').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            var pctEl = document.getElementById('inc_porcentaje');
            if (incTipo === 'vivienda') {
                pctEl.max = window.CMI_LAW.ipc_arriendo;
                if (parseFloat(pctEl.value) > window.CMI_LAW.ipc_arriendo) pctEl.value = window.CMI_LAW.ipc_arriendo;
                document.getElementById('inc_pct_hint').textContent = 'Tope legal máximo 2026 vivienda: ' + window.CMI_LAW.ipc_arriendo.toFixed(2).replace('.', ',') + '% (IPC 2025 DANE)';
            } else {
                pctEl.max = 30;
                document.getElementById('inc_pct_hint').textContent = 'En locales comerciales aplica el % pactado en el contrato (Ej: IPC + 2% = 7,10%)';
            }
            calcularIncremento();
        });
    });

    window.calcularIncremento = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var canon = S.num('inc_canon', 1500000);
        var pctEl = document.getElementById('inc_porcentaje');
        var pct = Math.max(0, S.num('inc_porcentaje', L.ipc_arriendo));
        var admon = Math.max(0, S.num('inc_admon', 0));
        var valCom = Math.max(0, S.num('inc_valor_comercial', 0));
        var fechaStr = document.getElementById('inc_fecha_inicio').value;

        if (canon <= 0) return;

        if (incTipo === 'vivienda' && pct > L.ipc_arriendo) {
            pct = L.ipc_arriendo;
            pctEl.value = L.ipc_arriendo;
        }

        var aumento = canon * (pct / 100);
        var nuevoCanon = canon + aumento;
        var tope1Pct = valCom > 0 ? valCom * 0.01 : 0;

        // Calcular próxima fecha de cumplimiento de 12 meses
        var fechaAplicaTxt = 'Al cumplir 12 meses';
        if (fechaStr) {
            var p = fechaStr.split('-');
            if (p.length === 3) {
                var d = new Date(parseInt(p[0], 10) + 1, parseInt(p[1], 10) - 1, parseInt(p[2], 10));
                while (d.getFullYear() < L.year) {
                    d.setFullYear(d.getFullYear() + 1);
                }
                var meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
                fechaAplicaTxt = d.getDate() + ' de ' + meses[d.getMonth()] + ' de ' + d.getFullYear();
            }
        }

        S.setText('inc_nuevo_canon', S.cop(nuevoCanon));
        S.setText('inc_hero_sub', 'Aumento del ' + S.pct(pct, 2) + ' (+' + S.cop(aumento) + '/mes) · Aplica desde el ' + fechaAplicaTxt);
        S.setText('inc_diff_mes', '+' + S.cop(aumento));
        S.setText('inc_diff_anual', '+' + S.cop(aumento * 12));
        S.setText('inc_fecha_aplica', fechaAplicaTxt);
        S.setText('inc_total_con_admon', S.cop(nuevoCanon + admon));

        var alertEl = document.getElementById('inc_alert');
        if (incTipo === 'vivienda' && tope1Pct > 0 && nuevoCanon > tope1Pct) {
            alertEl.className = 'cmi-sim-alert is-warning';
            S.setHtml('inc_alert_txt', '<strong>Alerta Tope Legal Art. 18 Ley 820:</strong> El nuevo canon (' + S.cop(nuevoCanon) + ') supera el 1% del valor comercial indicado (' + S.cop(tope1Pct) + '). Legalmente no debería exceder dicho tope.');
        } else {
            alertEl.className = 'cmi-sim-alert is-success';
            S.setHtml('inc_alert_txt', incTipo === 'vivienda'
                ? '<strong>Reajuste 100% dentro de la Ley 820 de 2003:</strong> El incremento del ' + S.pct(pct, 2) + ' cumple el tope del IPC 2025 (' + S.pct(L.ipc_arriendo, 2) + ')' + (tope1Pct > 0 ? ' y está por debajo del tope del 1% (' + S.cop(tope1Pct) + ').' : '.')
                : '<strong>Reajuste Comercial (Código de Comercio):</strong> Aplica según lo estipulado expresamente en la cláusula de incremento del contrato comercial.');
        }

        var norma = incTipo === 'vivienda'
            ? 'de conformidad con el Artículo 20 de la Ley 820 de 2003 y el IPC del año 2025 certificado por el DANE (' + S.pct(L.ipc_arriendo, 2) + ')'
            : 'de conformidad con la cláusula de reajuste pactada en nuestro contrato de arrendamiento comercial';

        var carta = 'Estimado(a) arrendatario(a):\n\n'
            + 'Cordial saludo. Por medio de la presente, ' + norma + ', le informo que al cumplirse la anualidad del contrato a partir del ' + fechaAplicaTxt + ', '
            + 'el canon mensual de arrendamiento tendrá un reajuste del ' + S.pct(pct, 2) + ' (+ ' + S.cop(aumento) + ').\n\n'
            + '• Canon anterior: ' + S.cop(canon) + '\n'
            + '• Nuevo canon mensual: ' + S.cop(nuevoCanon) + (admon > 0 ? '\n• Administración actual de referencia: ' + S.cop(admon) + ' (Total: ' + S.cop(nuevoCanon + admon) + ')' : '') + '\n\n'
            + 'Agradecemos su puntualidad y quedamos atentos a cualquier inquietud.';

        S.setText('inc_carta_texto', carta);

        document.getElementById('inc_wa_btn').href = S.waUrl(
            '*Simulador:* Incremento de Arriendo 2026 (' + (incTipo === 'vivienda' ? 'Vivienda Ley 820' : 'Comercial') + ')\n'
            + '*Canon actual:* ' + S.cop(canon) + ' → *Nuevo canon (' + S.pct(pct, 2) + '):* ' + S.cop(nuevoCanon) + '\n'
            + '*Fecha aplicación:* ' + fechaAplicaTxt
        );
    };

    ['inc_canon', 'inc_porcentaje', 'inc_fecha_inicio', 'inc_admon', 'inc_valor_comercial'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calcularIncremento);
            el.addEventListener('change', calcularIncremento);
        }
    });
    window.CMI_SIM.bindPresets(calcularIncremento);
    calcularIncremento();
})();
</script>
@endsection
