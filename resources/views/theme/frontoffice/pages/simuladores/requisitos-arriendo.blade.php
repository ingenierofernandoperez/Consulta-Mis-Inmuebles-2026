@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Requisitos para Arrendar y Póliza de Arrendamiento 2026 | Consulta Mis Inmuebles')
@section('meta_description', 'Verifica al instante si cumples los requisitos de aseguradora para arrendar un inmueble en Colombia 2026: ingresos mínimos (2x canon), tipo de codeudor, costo de póliza y checklist de documentos.')
@section('meta_keywords', 'requisitos para arrendar inmueble Colombia 2026, póliza de arrendamiento precio, cuánto debo ganar para arrendar, codeudor finca raíz arriendo Ibagué, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-simulador-requisitos.jpg')
@section('meta_image_alt', 'Simulador de Requisitos y Póliza de Arrendamiento 2026 — Consulta Mis Inmuebles')

@section('meta')
@include('theme.frontoffice.pages.simuladores.partials.styles')
@endsection

@section('content')
<div class="cmi-sim-page">
    @include('theme.frontoffice.pages.simuladores.partials.header-nav', [
        'active' => 'requisitos',
        'breadcrumb' => 'Requisitos y Póliza de Arriendo',
        'lawBadge' => 'Estándar Aseguradoras Colombia 2026 · Ley 820 de 2003',
        'heading' => 'Simulador de Requisitos y Póliza de Arrendamiento',
        'lead' => 'Comprueba en segundos si tus ingresos cumplen el estudio de aseguradora (Sura, El Libertador, FianzaCrédito, Afianzamos), qué codeudor necesitas, cuánto vale el estudio y los documentos exactos.'
    ])

    <div class="container">
        <div class="cmi-sim-grid">
            <div class="cmi-sim-card">
                <div class="cmi-sim-card-title">
                    <span class="cmi-sim-card-icon"><i class="fa fa-check-square-o"></i></span>
                    <div>
                        <h2>Evalúa tu Perfil de Arrendatario</h2>
                        <small>Criterios estándar del sector inmobiliario y asegurador en Colombia.</small>
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="req_canon">Canon Mensual del Inmueble (COP)</label>
                        <input type="number" id="req_canon" class="cmi-sim-input" value="1400000" min="300000" step="50000">
                        <div class="cmi-preset-chips">
                            <button type="button" class="cmi-preset-chip" data-preset-target="req_canon" data-preset-val="900000">$900k</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="req_canon" data-preset-val="1400000">$1,4M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="req_canon" data-preset-val="2200000">$2,2M</button>
                            <button type="button" class="cmi-preset-chip" data-preset-target="req_canon" data-preset-val="3500000">$3,5M</button>
                        </div>
                    </div>
                    <div class="cmi-sim-field">
                        <label for="req_admon">Cuota de Administración (COP)</label>
                        <input type="number" id="req_admon" class="cmi-sim-input" value="200000" min="0" step="20000">
                    </div>
                </div>

                <div class="cmi-sim-form-row">
                    <div class="cmi-sim-field">
                        <label for="req_ingresos">Tus Ingresos Mensuales Demostrables (COP)</label>
                        <input type="number" id="req_ingresos" class="cmi-sim-input" value="3800000" min="0" step="200000">
                    </div>
                    <div class="cmi-sim-field">
                        <label for="req_perfil">Actividad Económica</label>
                        <select id="req_perfil" class="cmi-sim-select">
                            <option value="empleado">Empleado (Contrato laboral)</option>
                            <option value="independiente">Independiente / Prestación de servicios</option>
                            <option value="pensionado">Pensionado</option>
                            <option value="empresa">Persona Jurídica (Empresa)</option>
                        </select>
                    </div>
                </div>

                <div class="cmi-sim-form-row cols-1">
                    <div class="cmi-sim-field">
                        <label for="req_codeudor">Situación de Codeudor / Deudor Solidario</label>
                        <select id="req_codeudor" class="cmi-sim-select">
                            <option value="ingresos">Cuento con codeudor con ingresos ≥ 2× canon</option>
                            <option value="finca_raiz">Cuento con codeudor con finca raíz libre de gravámenes</option>
                            <option value="ninguno">No tengo codeudor (consultar alternativa con fianza/póliza)</option>
                        </select>
                    </div>
                </div>

                <button type="button" onclick="calcRequisitos()" class="cmi-sim-btn-primary">
                    <i class="fa fa-check-circle"></i> Evaluar Viabilidad y Documentos
                </button>
            </div>

            <div class="cmi-sim-card" id="resultado_requisitos">
                <div class="cmi-res-hero">
                    <div class="cmi-res-hero-label">Ingreso Mínimo Requerido (Regla 2× Canon + Admón)</div>
                    <div class="cmi-res-hero-value" id="req_min_ingresos">$0</div>
                    <div class="cmi-res-hero-sub" id="req_hero_sub">Base total mensual: Canon + Administración</div>
                </div>

                <div id="req_semaforo" class="cmi-sim-alert is-success">
                    <i class="fa fa-check-circle"></i>
                    <span id="req_semaforo_txt"></span>
                </div>

                <div class="cmi-res-kpis">
                    <div class="cmi-res-kpi is-green">
                        <span>Canon Máximo Según Tus Ingresos</span>
                        <strong id="req_canon_max">$0</strong>
                    </div>
                    <div class="cmi-res-kpi is-amber">
                        <span>Tipo de Codeudor Requerido</span>
                        <strong id="req_tipo_cod">—</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Estudio de Aseguradora (Aprox.)</span>
                        <strong id="req_costo_estudio">$0</strong>
                    </div>
                    <div class="cmi-res-kpi">
                        <span>Póliza / Fianza Anual Ref. (~50% canon)</span>
                        <strong id="req_poliza_anual">$0</strong>
                    </div>
                </div>

                <h4 style="font-size:14px;font-weight:800;color:#0f172a;margin:12px 0 8px;"><i class="fa fa-list-ul" style="color:#1b5e20;"></i> Checklist de Documentos Obligatorios (<span id="req_lbl_perfil">Empleado</span>)</h4>
                <ul class="cmi-res-list" id="req_docs_list"></ul>

                <div class="cmi-sim-actions-row">
                    <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-sim-btn-outline" style="border-color:#1b5e20;color:#1b5e20 !important;">
                        <i class="fa fa-key"></i> Ver Inmuebles en Arriendo
                    </a>
                    <a id="req_wa_btn" href="#" target="_blank" rel="noopener noreferrer" class="cmi-sim-btn-wa">
                        <i class="fa fa-whatsapp"></i> Iniciar Estudio con CMI
                    </a>
                </div>
            </div>
        </div>

        <div class="cmi-legal-box">
            <h4><i class="fa fa-gavel"></i> Normatividad y Garantías en Arrendamiento (Colombia 2026)</h4>
            <ul>
                <li><strong>Artículo 16 Ley 820 de 2003 (Prohibición de depósitos en vivienda urbana):</strong> En vivienda urbana está prohibido exigir depósitos en dinero en efectivo como garantía del cumplimiento del contrato; por ello se utilizan <strong>pólizas de seguro de arrendamiento, fianzas o codeudores solidarios</strong>.</li>
                <li><strong>Centrales de riesgo:</strong> Tanto el arrendatario como el codeudor no deben presentar reportes negativos vigentes en DataCrédito ni CIFIN/TransUnion.</li>
            </ul>
        </div>
    </div>
</div>

@include('theme.frontoffice.pages.simuladores.partials.helpers-js')
<script>
(function () {
    var docsMap = {
        empleado: [
            'Fotocopia de cédula de ciudadanía (150%) del arrendatario y codeudor',
            'Certificación laboral reciente (menor a 30 días) indicando cargo, salario y antigüedad',
            'Últimos 3 desprendibles de nómina',
            'Extractos bancarios completos de los últimos 3 meses',
            'Formulario de solicitud de estudio de aseguradora diligenciado'
        ],
        independiente: [
            'Fotocopia de cédula de ciudadanía (150%) del arrendatario y codeudor',
            'RUT actualizado y/o certificado de Cámara de Comercio (si aplica)',
            'Extractos bancarios completos de los últimos 3 meses',
            'Declaración de renta del último año gravable (o certificación de ingresos por contador con tarjeta profesional)',
            'Formulario de solicitud de estudio de aseguradora diligenciado'
        ],
        pensionado: [
            'Fotocopia de cédula de ciudadanía (150%)',
            'Resolución de pensión y últimos 3 desprendibles de mesada pensional',
            'Extractos bancarios de los últimos 3 meses',
            'Documentos del codeudor (ingresos o certificado de tradición)'
        ],
        empresa: [
            'Certificado de Existencia y Representación Legal (menor a 30 días)',
            'RUT actualizado de la sociedad y cédula del Representante Legal',
            'Estados financieros del último año firmados por contador y representante legal',
            'Declaración de renta último año + extractos bancarios últimos 3 meses'
        ]
    };

    window.calcRequisitos = function () {
        var L = window.CMI_LAW;
        var S = window.CMI_SIM;
        var canon = S.num('req_canon', 1400000);
        var admon = Math.max(0, S.num('req_admon', 0));
        var ingresos = Math.max(0, S.num('req_ingresos', 3800000));
        var perfil = document.getElementById('req_perfil').value;
        var codeudor = document.getElementById('req_codeudor').value;

        var totalMensual = canon + admon;
        var ingMin = totalMensual * L.requisitos_multiplicador; // 2x
        var canonMaxSug = ingresos / L.requisitos_multiplicador;

        // Criterio estándar codeudor según SMMLV 2026:
        // ≤ 1 SMMLV ($1,75M): 1 codeudor con ingresos ≥ 2x
        // > 1 y ≤ 2 SMMLV ($3,5M): 1 codeudor con finca raíz (o 2 con ingresos)
        // > 2 SMMLV: 2 codeudores (al menos 1 con finca raíz libre de gravámenes)
        var tipoCod = '1 codeudor con ingresos ≥ 2×';
        var necesitaFinca = false;
        if (totalMensual > L.smmlv * 2) {
            tipoCod = '2 codeudores (1 con finca raíz)';
            necesitaFinca = true;
        } else if (totalMensual > L.smmlv) {
            tipoCod = '1 codeudor con finca raíz';
            necesitaFinca = true;
        }

        // Estudio de aseguradora aproximado (~5% del canon o mínimo ~$70.000)
        var estudio = Math.max(70000, Math.round((totalMensual * 0.05) / 1000) * 1000);
        var polizaAnual = totalMensual * 0.50;

        S.setText('req_min_ingresos', S.cop(ingMin) + '/mes');
        S.setText('req_hero_sub', 'Canon + Admón: ' + S.cop(totalMensual) + '/mes · Mínimo 2× exigido por aseguradoras');
        S.setText('req_canon_max', S.cop(canonMaxSug) + '/mes');
        S.setText('req_tipo_cod', tipoCod);
        S.setText('req_costo_estudio', S.cop(estudio));
        S.setText('req_poliza_anual', S.cop(polizaAnual) + '/año');

        var sem = document.getElementById('req_semaforo');
        if (ingresos >= ingMin && (codeudor === 'finca_raiz' || (!necesitaFinca && codeudor === 'ingresos'))) {
            sem.className = 'cmi-sim-alert is-success';
            S.setHtml('req_semaforo_txt', '<strong>¡Perfil Apto para Estudio Inmediato!</strong> Tus ingresos (' + S.cop(ingresos) + ') superan el mínimo requerido (' + S.cop(ingMin) + ') y tu respaldo de codeudor cumple los criterios habituales.');
        } else if (ingresos >= ingMin && codeudor === 'ninguno') {
            sem.className = 'cmi-sim-alert is-info';
            S.setHtml('req_semaforo_txt', '<strong>Ingresos OK — Falta Respaldo:</strong> Cumples con el ingreso mínimo. Consulta con un asesor CMI sobre opciones con <strong>fianza inmobiliaria sin codeudor</strong> o respaldo con co-arrendatario.');
        } else if (ingresos >= ingMin * 0.75) {
            sem.className = 'cmi-sim-alert is-warning';
            S.setHtml('req_semaforo_txt', '<strong>Requiere Co-arrendatario:</strong> Te faltan ' + S.cop(Math.max(0, ingMin - ingresos)) + '/mes para el 2×. Puedes sumar ingresos con tu pareja o un co-arrendatario, o buscar inmuebles hasta ' + S.cop(canonMaxSug) + '/mes.');
        } else {
            sem.className = 'cmi-sim-alert is-danger';
            S.setHtml('req_semaforo_txt', '<strong>Presupuesto por encima del tope asegurador:</strong> Con tus ingresos actuales te recomendamos buscar inmuebles con canon + admón hasta <strong>' + S.cop(canonMaxSug) + '/mes</strong>, o sumar ingresos con un co-arrendatario.');
        }

        var labels = { empleado: 'Empleado', independiente: 'Independiente', pensionado: 'Pensionado', empresa: 'Empresa / Persona Jurídica' };
        S.setText('req_lbl_perfil', labels[perfil] || 'Empleado');
        var listHtml = '';
        (docsMap[perfil] || docsMap.empleado).forEach(function (d) {
            listHtml += '<li><span><i class="fa fa-check" style="color:#16a34a;margin-right:7px;"></i>' + d + '</span></li>';
        });
        if (necesitaFinca) {
            listHtml += '<li><span><i class="fa fa-home" style="color:#b45309;margin-right:7px;"></i><strong>Codeudor Finca Raíz:</strong> Certificado de Tradición y Libertad (< 30 días), libre de patrimonio de familia / embargos</span></li>';
        }
        S.setHtml('req_docs_list', listHtml);

        document.getElementById('req_wa_btn').href = S.waUrl(
            '*Simulador:* Requisitos y Póliza de Arrendamiento 2026\n'
            + '*Canon + Admón:* ' + S.cop(totalMensual) + '/mes\n'
            + '*Ingresos:* ' + S.cop(ingresos) + '/mes (' + (labels[perfil] || perfil) + ')\n'
            + '*Codeudor:* ' + tipoCod
        );
    };

    ['req_canon', 'req_admon', 'req_ingresos', 'req_perfil', 'req_codeudor'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) { el.addEventListener('input', calcRequisitos); el.addEventListener('change', calcRequisitos); }
    });
    window.CMI_SIM.bindPresets(calcRequisitos);
    calcRequisitos();
})();
</script>
@endsection
