@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Brochure Oficial · ' . $course->title)
@section('toolbar_title', 'Ficha Académica Oficial · ' . ($course->code ?: $course->id))

@section('toolbar_actions')
    <a href="{{ route('backoffice.cursos.show', $course->id) }}" class="cmi-doc-btn">Volver al Curso</a>
@endsection

@section('doc_body')
@php
    $catM = $course->categoryMeta();
    $modM = $course->modalityMeta();
@endphp

<div class="cmi-doc-heading">FICHA ACADÉMICA Y TEMARIO OFICIAL · {{ $course->code ?: ('CUR-' . $course->id) }}</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Programa</th>
        <td colspan="3"><strong>{{ $course->title }}</strong>@if($course->subtitle)<br><span style="font-size:8.5pt;color:#475569;">{{ $course->subtitle }}</span>@endif</td>
        <td rowspan="3" style="width:92px;text-align:center;vertical-align:middle;">
            @if(!empty($qrDataUri))
                <img src="{{ $qrDataUri }}" alt="QR Inscripción" style="width:76px;height:76px;display:block;margin:0 auto;">
                <div style="font-size:6.8pt;color:#14532d;font-weight:700;margin-top:2px;">Inscripción Web</div>
            @endif
        </td>
    </tr>
    <tr>
        <th>Categoría / Tipo</th><td>{{ $catM['label'] }} · {{ $course->typeLabel() }}</td>
        <th>Modalidad / Nivel</th><td>{{ $modM['label'] }} · {{ $course->levelLabel() }}</td>
    </tr>
    <tr>
        <th>Intensidad / Fechas</th><td>{{ $course->duration_hours }} horas ({{ $course->sessions_count }} sesiones) · {{ optional($course->start_date)->format('d/m/Y') ?: 'Por confirmar' }}</td>
        <th>Inversión</th><td><strong>{{ $course->formattedPrice() }}</strong> @if($course->hasPromo()) <span style="text-decoration:line-through;color:#64748b;">({{ $course->formattedRegularPrice() }})</span> @endif</td>
    </tr>
    <tr>
        <th>Docente</th><td colspan="2"><strong>{{ $course->instructor_name }}</strong> — {{ $course->instructor_title }}</td>
        <th>Sede / Horario</th><td colspan="2">{{ $course->location }} · {{ $course->schedule_text }}</td>
    </tr>
</table>

@if(!empty($course->description))
    <table class="cmi-inv-grid-table">
        <thead><tr><th>1. PRESENTACIÓN DEL PROGRAMA</th></tr></thead>
        <tbody><tr><td style="text-align:justify;line-height:1.55;">{!! $course->description !!}</td></tr></tbody>
    </table>
@endif

@if(!empty($course->objectivesArray()))
    <table class="cmi-inv-grid-table">
        <thead><tr><th>2. OBJETIVOS DE APRENDIZAJE</th></tr></thead>
        <tbody>
            <tr>
                <td>
                    <ul style="margin:4px 0;padding-left:18px;">
                        @foreach($course->objectivesArray() as $obj)
                            <li style="margin-bottom:3px;">{{ $obj }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>
@endif

@if(!empty($course->syllabusArray()))
    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="3">3. PLAN DE ESTUDIOS / TEMARIO</th></tr>
            <tr><th style="width:32%;">Módulo</th><th style="width:10%;text-align:center;">Horas</th><th>Contenidos Temáticos</th></tr>
        </thead>
        <tbody>
            @foreach($course->syllabusArray() as $mod)
                <tr>
                    <td><strong>{{ $mod['module_title'] ?? 'Módulo' }}</strong></td>
                    <td style="text-align:center;"><strong>{{ $mod['hours'] ?? 0 }}h</strong></td>
                    <td>
                        @if(!empty($mod['topics']))
                            <ul style="margin:2px 0;padding-left:16px;">
                                @foreach($mod['topics'] as $tp)
                                    <li>{{ $tp }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if(!empty($course->materialsArray()) || !empty($course->legalFrameworkArray()))
    <table class="cmi-inv-grid-table">
        <thead><tr><th>4. MATERIALES INCLUIDOS Y MARCO NORMATIVO</th></tr></thead>
        <tbody>
            <tr>
                <td>
                    @if(!empty($course->materialsArray()))
                        <strong>Incluye:</strong>
                        <ul style="margin:3px 0 8px;padding-left:18px;">
                            @foreach($course->materialsArray() as $m)
                                <li>{{ $m }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if(!empty($course->legalFrameworkArray()))
                        <strong>Marco Legal Cubierto:</strong>
                        {{ implode(' · ', array_map(fn($l) => ($l['law'] ?? '') . ' (' . ($l['title'] ?? '') . ')', $course->legalFrameworkArray())) }}
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
@endif

<div style="margin-top:10px;padding:8px 12px;border:1px solid #bbf7d0;background:#f0fdf4;font-size:8.5pt;color:#14532d;">
    <strong>Informes e Inscripciones:</strong> {{ route('frontoffice.cursos.show', $course->slug) }} · WhatsApp: +57 320 305 2255 · Correo: info@consultamisinmuebles.com
</div>
@endsection
