@extends('theme.backoffice.layouts.admin')

@section('title', 'Inscritos y Certificados · Academia CMI')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cursos.index') }}" style="color:#0f172a;">Cursos y Capacitaciones</a></li>
    <li class="breadcrumb-item active">Inscritos y Certificados</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'verified_user',
        'title' => 'Centro de Inscritos y Certificados Oficiales',
        'subtitle' => 'Control centralizado de participantes, pagos, asistencia y emisión de certificados PDF con firma gerencial y código QR verificable.',
        'actions' => [
            ['label' => 'Catálogo de Cursos', 'url' => route('backoffice.cursos.index'), 'icon' => 'school', 'primary' => true],
            ['label' => 'Verificar Certificado Público', 'url' => route('frontoffice.cursos.verify_certificate'), 'icon' => 'verified_user', 'blank' => true],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">people</i></div>
            <div><div class="cmi-kpi-val">{{ $stats['total'] }}</div><div class="cmi-kpi-lbl">Total Inscripciones</div></div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">hourglass_empty</i></div>
            <div><div class="cmi-kpi-val">{{ $stats['pending'] }}</div><div class="cmi-kpi-lbl">Pendientes Confirmación</div></div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">check_circle</i></div>
            <div><div class="cmi-kpi-val">{{ $stats['confirmed'] }}</div><div class="cmi-kpi-lbl">Confirmados / En Curso</div></div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">verified_user</i></div>
            <div><div class="cmi-kpi-val">{{ $stats['certified'] }}</div><div class="cmi-kpi-lbl">Certificados Emitidos</div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <form method="GET" action="{{ route('backoffice.cursos.enrollments') }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:16px;">
                <select name="course_id" class="browser-default cmi-filter-select" onchange="this.form.submit()">
                    <option value="">Todos los cursos</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ (string) $selectedCourseId === (string) $c->id ? 'selected' : '' }}>{{ $c->code }} · {{ \Illuminate\Support\Str::limit($c->title, 52) }}</option>
                    @endforeach
                </select>
                <select name="status" class="browser-default cmi-filter-select" onchange="this.form.submit()">
                    <option value="all">Todos los estados</option>
                    @foreach($enrollmentStatuses as $sk => $sm)
                        <option value="{{ $sk }}" {{ $selectedStatus === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
                    @endforeach
                </select>
                <select name="payment_status" class="browser-default cmi-filter-select" onchange="this.form.submit()">
                    <option value="all">Todos los pagos</option>
                    @foreach($paymentStatuses as $pk => $pm)
                        <option value="{{ $pk }}" {{ $selectedPayment === $pk ? 'selected' : '' }}>{{ $pm['label'] }}</option>
                    @endforeach
                </select>
                <a href="{{ route('backoffice.cursos.enrollments') }}" class="cmi-erp-btn is-slate">Limpiar filtros</a>
            </form>

            <div style="overflow-x:auto;">
                <table id="cmiEnrollmentsTable" class="display responsive nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Inscripción</th>
                            <th>Participante</th>
                            <th>Curso / Capacitación</th>
                            <th>Estado</th>
                            <th>Pago</th>
                            <th>Certificado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollments as $enr)
                            @php
                                $stM = $enr->statusMeta();
                                $pmM = $enr->paymentStatusMeta();
                                $waNum = $enr->cleanWhatsappNumber();
                            @endphp
                            <tr>
                                <td style="text-align:center;">
                                    <span class="cmi-code-pill">{{ $enr->enrollment_code }}</span>
                                    <div style="font-size:11px;color:#64748b;margin-top:2px;">{{ optional($enr->created_at)->format('d/m/Y H:i') }}</div>
                                </td>
                                <td style="text-align:left;">
                                    <strong style="color:#0f172a;">{{ $enr->full_name }}</strong>
                                    <div style="font-size:11.5px;color:#475569;">{{ $enr->document_type }} {{ $enr->document_number ?: '—' }} · {{ $enr->email }}</div>
                                    <div style="font-size:11.5px;color:#15803d;font-weight:700;">{{ $enr->phone ?: '—' }} {{ $enr->city ? ('· ' . $enr->city) : '' }}</div>
                                </td>
                                <td style="text-align:left;">
                                    @if($enr->course)
                                        <a href="{{ route('backoffice.cursos.show', $enr->course->id) }}" style="font-weight:700;color:#14532d;text-decoration:none;">
                                            {{ \Illuminate\Support\Str::limit($enr->course->title, 54) }}
                                        </a>
                                    @else
                                        <span class="cmi-muted">Curso eliminado</span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $stM['bg'] }};color:{{ $stM['color'] }};">{{ $stM['label'] }}</span>
                                    <div style="font-size:11px;color:#64748b;margin-top:2px;">Asist.: {{ (int) $enr->attendance_percent }}%</div>
                                </td>
                                <td style="text-align:center;">
                                    <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $pmM['bg'] }};color:{{ $pmM['color'] }};">{{ $pmM['label'] }}</span>
                                </td>
                                <td style="text-align:center;">
                                    @if($enr->certificate_code)
                                        <span class="cmi-badge-green">{{ $enr->certificate_code }}</span>
                                    @else
                                        <span class="cmi-muted" style="font-size:11.5px;">Sin emitir</span>
                                    @endif
                                </td>
                                <td style="text-align:center;white-space:nowrap;">
                                    <a href="{{ route('backoffice.cursos.certificate_pdf', $enr->id) }}" target="_blank" class="cmi-erp-btn is-amber" style="padding:5px 9px !important;font-size:0.75rem !important;" title="Generar / Imprimir Certificado PDF">
                                        <i class="material-icons" style="font-size:15px !important;">verified_user</i> PDF
                                    </a>
                                    @if($enr->course)
                                        <a href="{{ route('backoffice.cursos.show', $enr->course->id) }}#inscritos" class="cmi-erp-btn is-blue" style="padding:5px 9px !important;font-size:0.75rem !important;" title="Gestionar en el curso">
                                            <i class="material-icons" style="font-size:15px !important;">edit</i>
                                        </a>
                                    @endif
                                    @if($waNum)
                                        <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener" class="cmi-erp-btn is-green" style="padding:5px 9px !important;font-size:0.75rem !important;" title="WhatsApp">
                                            <i class="material-icons" style="font-size:15px !important;">chat</i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
$(function () {
    if ($.fn.DataTable && $('#cmiEnrollmentsTable').length) {
        $('#cmiEnrollmentsTable').DataTable({
            responsive: true,
            pageLength: 20,
            order: [],
            dom: 'Bfrtip',
            buttons: window.cmiStandardDtButtons ? window.cmiStandardDtButtons('Inscritos_Cursos_CMI', [0, 1, 2, 3, 4, 5]) : ['copy', 'excel', 'pdf', 'print'],
            columnDefs: [
                { targets: 6, orderable: false, searchable: false, responsivePriority: 1 }
            ],
            language: window.cmiDtSpanish || { search: 'Buscar:' }
        });
    }
});
</script>
@endsection
