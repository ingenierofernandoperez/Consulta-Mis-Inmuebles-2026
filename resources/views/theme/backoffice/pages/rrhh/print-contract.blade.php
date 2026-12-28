@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Contrato Laboral ' . $contract->code . ' · Consulta Mis Inmuebles S.A.S.')
@section('toolbar_title', 'Contrato Individual de Trabajo · ' . $contract->code)

@section('toolbar_actions')
    <a href="{{ route('backoffice.rrhh.contracts') }}" class="cmi-doc-btn">Volver a Contratos</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">CONTRATO INDIVIDUAL DE TRABAJO · {{ strtoupper($classMeta['label'] ?? $contract->contract_class) }}</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Código Contrato</th>
        <td><strong>{{ $contract->code }}</strong></td>
        <th>Fecha Inicio</th>
        <td>{{ optional($contract->start_date)->format('d/m/Y') }}</td>
        <th>Vigencia</th>
        <td>{{ $contract->end_date ? $contract->end_date->format('d/m/Y') : 'Término Indefinido' }}</td>
    </tr>
    <tr>
        <th>Trabajador(a)</th>
        <td colspan="3"><strong>{{ optional($contract->user)->fullname ?: 'Colaborador #' . $contract->user_id }}</strong></td>
        <th>Identificación</th>
        <td>{{ optional(optional($contract->user)->typedocument)->prefix ?: 'C.C.' }} {{ optional($contract->user)->document ?: '—' }}</td>
    </tr>
    <tr>
        <th>Cargo</th>
        <td>{{ $contract->job_title }}</td>
        <th>Modalidad</th>
        <td>{{ ucfirst($contract->work_modality) }}</td>
        <th>Jornada Semanal</th>
        <td>{{ $contract->weekly_hours }} horas/sem (Ley 2466/2025)</td>
    </tr>
    <tr>
        <th>Salario Base</th>
        <td><strong>${{ number_format($contract->base_salary, 0, ',', '.') }} COP</strong></td>
        <th>Aux. Transporte</th>
        <td>{{ $contract->has_transport_allowance === 'Si' ? ('$' . number_format($cost['transport_allowance'], 0, ',', '.') . ' COP') : 'No aplica' }}</td>
        <th>ARL / Prueba</th>
        <td>Clase {{ $contract->arl_risk_level }} · {{ $contract->probation_days }} días</td>
    </tr>
</table>

<div class="cmi-legal-prose">
    <p>Entre los suscritos a saber: <strong>{{ optional($agency)->name ?: 'CONSULTA MIS INMUEBLES S.A.S.' }}</strong>, sociedad legalmente constituida identificada con NIT <strong>{{ optional($agency)->nit ?: '901.575.056-8' }}</strong>, representada legalmente por <strong>Fernando Andrés Pérez Alarcón</strong>, quien en adelante se denominará <strong>EL EMPLEADOR</strong>, y <strong>{{ optional($contract->user)->fullname }}</strong>, identificado(a) con {{ optional(optional($contract->user)->typedocument)->prefix ?: 'C.C.' }} <strong>{{ optional($contract->user)->document ?: '—' }}</strong>, quien en adelante se denominará <strong>EL TRABAJADOR</strong>, se celebra el presente Contrato Individual de Trabajo regido por el Código Sustantivo del Trabajo y la <strong>Reforma Laboral — Ley 2466 de 2025</strong>:</p>
    <p><strong>PRIMERA — OBJETO Y CARGO:</strong> EL TRABAJADOR se obliga a prestar sus servicios personales en el cargo de <strong>{{ $contract->job_title }}</strong> bajo modalidad <strong>{{ $contract->work_modality }}</strong>, cumpliendo las funciones propias del cargo y el Reglamento Interno de Trabajo vigente.</p>
    <p><strong>SEGUNDA — REMUNERACIÓN Y COSTOS LEGALES:</strong> EL EMPLEADOR pagará un salario mensual de <strong>${{ number_format($contract->base_salary, 0, ',', '.') }} COP</strong> (tipo: {{ $contract->salary_type }}), más las prestaciones sociales, aportes a seguridad social integral (EPS, AFP, ARL Clase {{ $contract->arl_risk_level }}, CCF) y recargos legales vigentes (jornada nocturna desde las 7:00 p.m. al 35% y trabajo dominical/festivo al 90% en 2026 conforme a la Ley 2466 de 2025).</p>
    <p><strong>TERCERA — JORNADA LABORAL Y DESCONEXIÓN:</strong> La jornada ordinaria máxima se ajusta a <strong>{{ $contract->weekly_hours }} horas semanales</strong> conforme a la reducción progresiva de la Ley 2101 de 2021 y Ley 2466 de 2025, respetando estrictamente el derecho a la desconexión laboral (Ley 2191 de 2022).</p>
    <p><strong>CUARTA — DEBIDO PROCESO DISCIPLINARIO Y LICENCIAS:</strong> Las partes reconocen la obligatoriedad del trámite disciplinario reglado del Art. 115 del CST modificado por la Ley 2466 de 2025 y el goce pleno de todas las licencias remuneradas previstas en la ley.</p>
    @if($contract->special_clauses)
        <p><strong>QUINTA — CLÁUSULAS ESPECIALES:</strong> {!! nl2br(e($contract->special_clauses)) !!}</p>
    @endif
</div>

<table class="cmi-sig-official-table" style="margin-top:24px;">
    <thead>
        <tr>
            <th style="width:50%;">EL EMPLEADOR · CONSULTA MIS INMUEBLES S.A.S.</th>
            <th style="width:50%;">EL TRABAJADOR</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="sig-area"></td>
            <td class="sig-area"></td>
        </tr>
        <tr>
            <td><strong>Representante Legal:</strong> Fernando Andrés Pérez Alarcón · NIT {{ optional($agency)->nit ?: '901.575.056-8' }}</td>
            <td><strong>Nombre:</strong> {{ optional($contract->user)->fullname }} · Doc: {{ optional($contract->user)->document }}</td>
        </tr>
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Control Documental RRHH · Cartilla del Trabajo 2026 (Ley 2466/2025)</strong><br>
        Código: <strong>{{ $contract->code }}</strong> · Costo total mensual estimado empresa: <strong>${{ number_format($cost['total_employer_cost'], 0, ',', '.') }}</strong><br>
        SHA-256: <span style="font-family:monospace;">{{ $contract->verification_hash }}</span>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        @if(!empty($barcodeUri))
            <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
        @endif
        @if(!empty($qrUri))
            <img src="{{ $qrUri }}" style="width:62px;height:62px;border:1px solid #cbd5e1;background:#fff;padding:2px;" alt="QR">
        @endif
    </div>
</div>
@endsection
