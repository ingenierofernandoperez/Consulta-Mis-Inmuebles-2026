@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Planilla de Inscritos · ' . $course->code)
@section('toolbar_title', 'Planilla de Asistencia e Inscritos · ' . ($course->code ?: $course->id))

@section('toolbar_actions')
    <a href="{{ route('backoffice.cursos.show', $course->id) }}" class="cmi-doc-btn">Volver al Curso</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">PLANILLA OFICIAL DE INSCRITOS Y CONTROL DE ASISTENCIA</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Programa</th><td colspan="3"><strong>{{ $course->title }}</strong> ({{ $course->code }})</td>
        <th>Total Inscritos</th><td><strong>{{ $enrollments->count() }}</strong></td>
    </tr>
    <tr>
        <th>Docente</th><td colspan="2">{{ $course->instructor_name }}</td>
        <th>Intensidad / Fecha</th><td colspan="2">{{ $course->duration_hours }}h · Inicio: {{ optional($course->start_date)->format('d/m/Y') ?: 'Por definir' }}</td>
    </tr>
</table>

<table class="cmi-inv-grid-table">
    <thead>
        <tr>
            <th style="width:4%;">#</th>
            <th style="width:14%;">Inscripción</th>
            <th style="width:26%;">Participante y Documento</th>
            <th style="width:22%;">Contacto</th>
            <th style="width:12%;">Estado / Pago</th>
            <th style="width:22%;">Firma Asistencia</th>
        </tr>
    </thead>
    <tbody>
        @forelse($enrollments as $idx => $enr)
            <tr>
                <td style="text-align:center;">{{ $idx + 1 }}</td>
                <td style="font-family:Consolas,monospace;font-size:8pt;">{{ $enr->enrollment_code }}</td>
                <td>
                    <strong>{{ $enr->full_name }}</strong><br>
                    <span style="font-size:8pt;color:#475569;">{{ $enr->document_type }} {{ $enr->document_number ?: '—' }}</span>
                </td>
                <td style="font-size:8pt;">{{ $enr->phone ?: '—' }}<br>{{ $enr->email }}</td>
                <td style="font-size:8pt;text-align:center;">
                    {{ $enr->statusMeta()['label'] }}<br>
                    <strong>{{ $enr->paymentStatusMeta()['label'] }}</strong>
                </td>
                <td style="height:28px;"></td>
            </tr>
        @empty
            <tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">No hay participantes activos inscritos todavía.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
