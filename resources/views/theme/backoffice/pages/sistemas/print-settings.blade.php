@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', ($selectedYear ? 'Ficha Legal Colombia ' . $selectedYear : 'Anuario Histórico de Parámetros Legales Colombia 2020–' . max(array_keys($allYearsSummary))) . ' · ' . $reportCode)
@section('toolbar_title', ($selectedYear ? 'Parámetros Oficiales Colombia ' . $selectedYear : 'Anuario Legal, Laboral, Tributario e Inmobiliario 2020–' . max(array_keys($allYearsSummary))) . ' · ' . $reportCode)

@section('toolbar_actions')
    <a href="{{ route('backoffice.sistemas.settings', $selectedYear ? ['year' => $selectedYear] : []) }}" class="cmi-doc-btn">Volver a Parámetros</a>
@endsection

@section('doc_body')
@php
    $fmtCop = fn ($v) => '$' . number_format((float) $v, 0, ',', '.');
    $minYear = min(array_keys($allYearsSummary));
    $maxYear = max(array_keys($allYearsSummary));
@endphp

<div class="cmi-doc-heading">
    @if($selectedYear && $selectedSummary)
        FICHA OFICIAL DE PARÁMETROS LEGALES, LABORALES, TRIBUTARIOS E INMOBILIARIOS — COLOMBIA {{ $selectedYear }}
    @else
        ANUARIO HISTÓRICO OFICIAL DE PARÁMETROS LEGALES DE COLOMBIA ({{ $minYear }} – {{ $maxYear }})
    @endif
</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Código Documento</th><td><strong>{{ $reportCode }}</strong></td>
        <th>Fecha Emisión</th><td>{{ date('d/m/Y H:i') }}</td>
        <th>Alcance</th><td>{{ $selectedYear ? ('Vigencia Fiscal ' . $selectedYear) : ('Serie Histórica ' . $minYear . ' – ' . $maxYear) }}</td>
    </tr>
    <tr>
        <th>Referencia Normativa</th>
        <td colspan="5">Decretos SMMLV y Aux. Transporte MinTrabajo · Resoluciones UVT DIAN · Resoluciones UVB MinHacienda (Ley 2294/2023) · IPC DANE (Ley 820/2003) · Ley 2101/2021 · Ley 2277/2022 · Ley 2466/2025.</td>
    </tr>
</table>

@if($selectedYear && $selectedSummary)
    @php $m = $selectedSummary['meta'] ?? []; @endphp
    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="3">1. MARCO NORMATIVO DE LA VIGENCIA {{ $selectedYear }}</th></tr>
            <tr><th>Norma / Fuente</th><th colspan="2">Referencia Oficial</th></tr>
        </thead>
        <tbody>
            <tr><td><strong>Decreto SMMLV</strong></td><td colspan="2">{{ $m['smmlv_decree'] ?? '—' }}</td></tr>
            <tr><td><strong>Decreto Auxilio Transporte</strong></td><td colspan="2">{{ $m['auxilio_decree'] ?? '—' }}</td></tr>
            <tr><td><strong>Resolución UVT DIAN</strong></td><td colspan="2">{{ $m['uvt_resolution'] ?? '—' }}</td></tr>
            <tr><td><strong>Resolución UVB MinHacienda</strong></td><td colspan="2">{{ $m['uvb_resolution'] ?? '—' }}</td></tr>
            <tr><td><strong>Hito Laboral</strong></td><td colspan="2">{{ $m['labor_milestone'] ?? '—' }}</td></tr>
            <tr><td><strong>Hito Tributario</strong></td><td colspan="2">{{ $m['tax_milestone'] ?? '—' }}</td></tr>
            <tr><td><strong>Hito Inmobiliario</strong></td><td colspan="2">{{ $m['real_estate_milestone'] ?? '—' }}</td></tr>
        </tbody>
    </table>

    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="4">2. TABLA DETALLADA DE INDICADORES — VIGENCIA {{ $selectedYear }}</th></tr>
            <tr><th>Indicador Laboral</th><th>Valor</th><th>Indicador Tributario / Inmobiliario</th><th>Valor</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>SMMLV {{ $selectedYear }}</td><td style="text-align:right;font-weight:bold;">{{ $fmtCop($selectedSummary['smmlv']) }}</td>
                <td>UVT DIAN {{ $selectedYear }}</td><td style="text-align:right;font-weight:bold;">{{ $fmtCop($selectedSummary['uvt']) }}</td>
            </tr>
            <tr>
                <td>Auxilio Transporte / Conectividad</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['auxilio_transporte']) }}</td>
                <td>Sanción Mínima DIAN (10 UVT)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['sancion_minima_dian']) }}</td>
            </tr>
            <tr>
                <td>Tope Aux. Transporte (2 SMMLV)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['tope_auxilio_transporte']) }}</td>
                <td>UVB MinHacienda</td><td style="text-align:right;">{{ $selectedSummary['uvb'] > 0 ? $fmtCop($selectedSummary['uvb']) : 'No vigente' }}</td>
            </tr>
            <tr>
                <td>Salario Integral Mínimo (13 SMMLV)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['salario_integral_min']) }}</td>
                <td>Tarifa Renta Personas Jurídicas</td><td style="text-align:right;">{{ $selectedSummary['renta_pj_pct'] }}%</td>
            </tr>
            <tr>
                <td>Exoneración Art. 114-1 (&lt;10 SMMLV)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['exoneration_limit']) }}</td>
                <td>IVA General / Ganancia Ocasional</td><td style="text-align:right;">{{ $selectedSummary['iva_general_pct'] }}% / {{ $selectedSummary['ganancia_ocasional_pct'] }}%</td>
            </tr>
            <tr>
                <td>Jornada Máxima / Divisor Mensual</td><td style="text-align:right;">{{ $selectedSummary['jornada_semanal'] }}h/sem ({{ $selectedSummary['horas_mes_divisor'] }}h/mes)</td>
                <td>Exención Vivienda ({{ number_format($selectedSummary['exencion_vivienda_uvt'], 0, ',', '.') }} UVT)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['exencion_vivienda_cop']) }}</td>
            </tr>
            <tr>
                <td>Valor Hora Ordinaria (1 SMMLV)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['hora_ordinaria_smmlv']) }}</td>
                <td>Timbre Inmuebles (&gt;20.000 UVT)</td><td style="text-align:right;">{{ $selectedSummary['timbre_inmuebles_pct'] }}% ({{ $fmtCop($selectedSummary['timbre_umbral_20k_cop']) }})</td>
            </tr>
            <tr>
                <td>Recargo Nocturno / Dominical</td><td style="text-align:right;">Desde {{ $selectedSummary['recargo_nocturno_inicio'] }} (+{{ $selectedSummary['recargo_nocturno_pct'] }}%) · Dom. {{ $selectedSummary['recargo_dominical'] }}%</td>
                <td>Tope Reajuste Arriendo (IPC Ley 820)</td><td style="text-align:right;font-weight:bold;">{{ number_format($selectedSummary['ipc_arriendo'], 2, ',', '.') }}%</td>
            </tr>
            <tr>
                <td>Monetización SENA ({{ $selectedSummary['monetizacion_sena_smmlv'] }} SMMLV)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['monetizacion_sena_valor']) }}</td>
                <td>Topes Vivienda VIP (90x) / VIS (135x)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['vip_tope_cop']) }} / {{ $fmtCop($selectedSummary['vis_tope_cop']) }}</td>
            </tr>
            <tr>
                <td>Aprendiz Lectiva / Práctica</td><td style="text-align:right;">{{ $selectedSummary['aprendiz_lectiva_pct'] }}% ({{ $fmtCop($selectedSummary['aprendiz_lectiva_valor']) }}) / {{ $selectedSummary['aprendiz_practica_pct'] }}% ({{ $fmtCop($selectedSummary['aprendiz_practica_valor']) }})</td>
                <td>Tope VIS Aglomeración (150 SMMLV)</td><td style="text-align:right;">{{ $fmtCop($selectedSummary['vis_aglomeracion_cop']) }}</td>
            </tr>
            <tr>
                <td>Licencia Paternidad / Plazo Descargos</td><td style="text-align:right;">{{ $selectedSummary['licencia_paternidad_dias'] }} días / {{ $selectedSummary['plazo_descargos_dias'] }} días háb.</td>
                <td>Retefuente Servicios / ReteICA Ibagué</td><td style="text-align:right;">{{ $selectedSummary['retefuente_servicios_pct'] }}% / {{ $selectedSummary['reteica_ibague_mil'] }}x1000</td>
            </tr>
        </tbody>
    </table>
@else
    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="8">1. EVOLUCIÓN LABORAL Y SALARIAL OFICIAL ({{ $minYear }} – {{ $maxYear }})</th></tr>
            <tr>
                <th>Año</th><th>SMMLV</th><th>Aux. Transp.</th><th>Integral (13x)</th><th>Jornada</th><th>Nocturno</th><th>Dom./Fest.</th><th>SENA Monet.</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allYearsSummary as $yr => $r)
                <tr>
                    <td style="font-weight:bold;text-align:center;">{{ $yr }}</td>
                    <td style="text-align:right;font-weight:bold;">{{ $fmtCop($r['smmlv']) }}</td>
                    <td style="text-align:right;">{{ $fmtCop($r['auxilio_transporte']) }}</td>
                    <td style="text-align:right;">{{ $fmtCop($r['salario_integral_min']) }}</td>
                    <td style="text-align:center;">{{ $r['jornada_semanal'] }}h ({{ $r['horas_mes_divisor'] }}h)</td>
                    <td style="text-align:center;">{{ $r['recargo_nocturno_inicio'] }}</td>
                    <td style="text-align:center;">{{ $r['recargo_dominical'] }}%</td>
                    <td style="text-align:right;">{{ $r['monetizacion_sena_smmlv'] }}x ({{ $fmtCop($r['monetizacion_sena_valor']) }})</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="8">2. EVOLUCIÓN TRIBUTARIA, DIAN E INMOBILIARIA ({{ $minYear }} – {{ $maxYear }})</th></tr>
            <tr>
                <th>Año</th><th>UVT DIAN</th><th>Sanción Mín.</th><th>UVB</th><th>Renta PJ</th><th>G. Oc. / Timbre</th><th>IPC Arriendo</th><th>Tope VIS (135x)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allYearsSummary as $yr => $r)
                <tr>
                    <td style="font-weight:bold;text-align:center;">{{ $yr }}</td>
                    <td style="text-align:right;font-weight:bold;">{{ $fmtCop($r['uvt']) }}</td>
                    <td style="text-align:right;">{{ $fmtCop($r['sancion_minima_dian']) }}</td>
                    <td style="text-align:right;">{{ $r['uvb'] > 0 ? $fmtCop($r['uvb']) : 'N/A' }}</td>
                    <td style="text-align:center;">{{ $r['renta_pj_pct'] }}%</td>
                    <td style="text-align:center;">{{ $r['ganancia_ocasional_pct'] }}% / {{ $r['timbre_inmuebles_pct'] }}%</td>
                    <td style="text-align:right;font-weight:bold;">{{ number_format($r['ipc_arriendo'], 2, ',', '.') }}%</td>
                    <td style="text-align:right;">{{ $fmtCop($r['vis_tope_cop']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="4">3. DECRETOS Y RESOLUCIONES OFICIALES POR VIGENCIA</th></tr>
            <tr><th>Año</th><th>Decreto SMMLV y Aux. Transporte</th><th>Resolución UVT / UVB</th><th>Hito Legal Principal</th></tr>
        </thead>
        <tbody>
            @foreach($allYearsSummary as $yr => $r)
                <tr>
                    <td style="font-weight:bold;text-align:center;">{{ $yr }}</td>
                    <td>{{ $r['meta']['smmlv_decree'] ?? '' }}<br>{{ $r['meta']['auxilio_decree'] ?? '' }}</td>
                    <td>{{ $r['meta']['uvt_resolution'] ?? '' }}<br>{{ $r['meta']['uvb_resolution'] ?? '' }}</td>
                    <td>{{ $r['meta']['labor_milestone'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<div class="cmi-seal-bar">
    <div>
        <strong>Centro de Parámetros Globales · Consulta Mis Inmuebles S.A.S.</strong><br>
        Documento Oficial: <strong>{{ $reportCode }}</strong> · Generado: {{ date('d/m/Y H:i') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
