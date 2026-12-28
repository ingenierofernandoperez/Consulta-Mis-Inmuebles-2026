@extends('theme.backoffice.layouts.admin')

@section('title', 'Curso: ' . $course->title)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <style>
        .cmi-cs-mod {
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 12px 15px;
            background: #f8fafc;
            margin-bottom: 10px;
        }
        .cmi-cs-mod-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .cmi-cs-mod-head strong { color: #0f172a; font-size: 0.9rem; }
        .cmi-cs-mod ul { margin: 0; padding-left: 18px; }
        .cmi-cs-mod li { font-size: 0.84rem; color: #334155; margin-bottom: 3px; list-style: disc !important; }
        .cmi-enr-mini-select, .cmi-enr-mini-input {
            height: 31px !important;
            padding: 0 7px !important;
            font-size: 0.77rem !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px !important;
            background: #fff !important;
            color: #0f172a !important;
            margin: 0 !important;
            box-sizing: border-box !important;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cursos.index') }}" style="color:#0f172a;">Cursos y Capacitaciones</a></li>
    <li class="breadcrumb-item active">{{ $course->code ?: ('#' . $course->id) }}</li>
@endsection

@section('content')
@php
    $catM = $course->categoryMeta();
    $modM = $course->modalityMeta();
    $stM = $course->statusMeta();
    $enrolledActive = $enrollments->where('status', '!=', 'cancelado')->count();
    $certifiedCount = $enrollments->filter(fn($e) => $e->hasCertificate())->count();
    $remSeats = $course->capacity > 0 ? max(0, $course->capacity - $enrolledActive) : null;
@endphp

<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'school',
        'title' => $course->title,
        'subtitle' => ($course->code ?: ('CUR-' . $course->id)) . ' · ' . $catM['label'] . ' · ' . $modM['label'] . ' · ' . $course->duration_hours . ' horas',
        'actions' => [
            ['label' => 'Editar Curso', 'url' => route('backoffice.cursos.edit', $course->id), 'icon' => 'edit', 'primary' => true],
            ['label' => 'Ficha Oficial PDF', 'url' => route('backoffice.cursos.print_course', $course->id), 'icon' => 'picture_as_pdf', 'blank' => true],
            ['label' => 'Planilla Inscritos PDF', 'url' => route('backoffice.cursos.print_enrollments', $course->id), 'icon' => 'assignment', 'blank' => true],
            ['label' => 'Ver en Sitio Web', 'url' => route('frontoffice.cursos.show', $course->slug), 'icon' => 'public', 'blank' => true],
            ['label' => 'Listado', 'url' => route('backoffice.cursos.index'), 'icon' => 'arrow_back'],
        ],
    ])

    {{-- KPIs --}}
    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">groups</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $enrolledActive }}</div>
                <div class="cmi-kpi-lbl">Inscritos Activos {{ $remSeats !== null ? ('(' . $remSeats . ' cupos libres)') : '(Cupo ilimitado)' }}</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">verified_user</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $certifiedCount }}</div>
                <div class="cmi-kpi-lbl">Certificados Emitidos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">payments</i></div>
            <div>
                <div class="cmi-kpi-val" style="font-size:1.15rem;">{{ $course->formattedPrice() }}</div>
                <div class="cmi-kpi-lbl">Inversión Vigente</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">visibility</i></div>
            <div>
                <div class="cmi-kpi-val">{{ (int) ($course->views ?? 0) }}</div>
                <div class="cmi-kpi-lbl">Visitas en Portal Web</div>
            </div>
        </div>
    </div>

    <div class="cmi-detail-grid">
        {{-- COLUMNA IZQUIERDA --}}
        <div class="card">
            <div class="card-content">
                <img src="{{ $course->imageUrl() }}" alt="{{ $course->title }}" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:12px;">

                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px;">
                    <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $stM['bg'] }};color:{{ $stM['color'] }};">{{ $stM['label'] }}</span>
                    <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $catM['bg'] }};color:{{ $catM['color'] }};">{{ $catM['label'] }}</span>
                    <span class="cmi-badge-slate">{{ $course->typeLabel() }}</span>
                </div>

                <table class="cmi-kv-table">
                    <tr><th>Código</th><td><code>{{ $course->code }}</code></td></tr>
                    <tr><th>Modalidad</th><td>{{ $modM['label'] }}</td></tr>
                    <tr><th>Nivel</th><td>{{ $course->levelLabel() }}</td></tr>
                    <tr><th>Intensidad</th><td>{{ $course->duration_hours }} horas ({{ $course->sessions_count }} sesiones)</td></tr>
                    <tr><th>Inicio / Fin</th><td>{{ optional($course->start_date)->format('d/m/Y') ?: 'Por definir' }} {{ $course->end_date ? ('al ' . $course->end_date->format('d/m/Y')) : '' }}</td></tr>
                    <tr><th>Horario</th><td>{{ $course->schedule_text ?: 'Por coordinar' }}</td></tr>
                    <tr><th>Sede / Canal</th><td>{{ $course->location ?: 'Virtual / Sede Ibagué' }}</td></tr>
                    <tr><th>Docente</th><td><strong>{{ $course->instructor_name }}</strong><br><small style="color:#64748b;">{{ $course->instructor_title }}</small></td></tr>
                    <tr><th>Certificado</th><td>{{ $course->certificate_included === 'Si' ? ('Sí · ' . ($course->certificate_hours_label ?: 'Con QR verificable')) : 'No' }}</td></tr>
                    @if(!empty($course->meeting_url))
                        <tr><th>Aula Virtual</th><td><a href="{{ $course->meeting_url }}" target="_blank" rel="noopener" style="color:#1d4ed8;font-weight:700;">Abrir enlace ↗</a></td></tr>
                    @endif
                    @if($course->brochureUrl())
                        <tr><th>Brochure PDF</th><td><a href="{{ $course->brochureUrl() }}" target="_blank" rel="noopener" style="color:#15803d;font-weight:700;">Descargar PDF ↗</a></td></tr>
                    @endif
                </table>

                <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap;">
                    <form method="POST" action="{{ route('backoffice.cursos.toggle', $course->id) }}" style="margin:0;flex:1;">
                        @csrf
                        <button type="submit" class="cmi-erp-btn {{ $course->active === 'Si' ? 'is-amber' : 'is-green' }}" style="width:100%;justify-content:center;">
                            <i class="material-icons">{{ $course->active === 'Si' ? 'visibility_off' : 'visibility' }}</i>
                            {{ $course->active === 'Si' ? 'Ocultar en Web' : 'Activar en Web' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA --}}
        <div>
            {{-- Temario y Descripción --}}
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">menu_book</i>
                        <div>
                            <h6>Descripción y Plan de Estudios ({{ count($course->syllabusArray()) }} módulos)</h6>
                            <p>{{ $course->subtitle ?: $course->summary }}</p>
                        </div>
                    </div>

                    @if(!empty($course->description))
                        <div style="color:#1e293b;font-size:0.9rem;line-height:1.65;margin-bottom:16px;">{!! $course->description !!}</div>
                    @endif

                    @foreach($course->syllabusArray() as $mod)
                        <div class="cmi-cs-mod">
                            <div class="cmi-cs-mod-head">
                                <strong>{{ $mod['module_title'] ?? 'Módulo' }}</strong>
                                <span class="cmi-badge-green">{{ $mod['hours'] ?? 0 }}h</span>
                            </div>
                            @if(!empty($mod['topics']))
                                <ul>
                                    @foreach($mod['topics'] as $tp)
                                        <li>{{ $tp }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Inscripción Manual Rápida --}}
            <div class="card" id="inscribir-manual">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">person_add</i>
                        <div>
                            <h6>Inscribir Participante Manualmente</h6>
                            <p>Registra un colaborador, agente, propietario o cliente externo directamente en esta cohorte.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('backoffice.cursos.enroll_manual', $course->id) }}">
                        @csrf
                        <div class="cmi-form-grid cols-4" style="gap:10px;">
                            <div class="cmi-field span-2">
                                <label class="cmi-lbl">Cargar desde Usuarios del Sistema (opcional)</label>
                                <select name="user_id" id="cmiEnrUserPicker" class="browser-default cmi-select">
                                    <option value="">-- Participante externo / escribir datos --</option>
                                    @foreach($users as $u)
                                        @php $uFn = $u->fullname ?: trim($u->name . ' ' . $u->last_name); @endphp
                                        <option value="{{ $u->id }}" data-name="{{ $uFn }}" data-doc="{{ $u->document }}" data-email="{{ $u->email }}" data-phone="{{ $u->phone }}">{{ $uFn }} {{ $u->document ? ('· ' . $u->document) : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cmi-field span-2">
                                <label class="cmi-lbl">Nombre Completo *</label>
                                <input type="text" name="full_name" id="cmiEnrName" required class="browser-default cmi-input" placeholder="Nombre y apellidos">
                            </div>
                            <div class="cmi-field">
                                <label class="cmi-lbl">Documento</label>
                                <input type="text" name="document_number" id="cmiEnrDoc" class="browser-default cmi-input" placeholder="Cédula / NIT">
                            </div>
                            <div class="cmi-field">
                                <label class="cmi-lbl">Correo Electrónico *</label>
                                <input type="email" name="email" id="cmiEnrEmail" required class="browser-default cmi-input" placeholder="correo@ejemplo.com">
                            </div>
                            <div class="cmi-field">
                                <label class="cmi-lbl">Celular / WhatsApp</label>
                                <input type="text" name="phone" id="cmiEnrPhone" class="browser-default cmi-input" placeholder="320...">
                            </div>
                            <div class="cmi-field">
                                <label class="cmi-lbl">Estado / Pago</label>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                                    <select name="status" class="browser-default cmi-select">
                                        @foreach($enrollmentStatuses as $esk => $esm)
                                            <option value="{{ $esk }}" {{ $esk === 'confirmado' ? 'selected' : '' }}>{{ $esm['label'] }}</option>
                                        @endforeach
                                    </select>
                                    <select name="payment_status" class="browser-default cmi-select">
                                        @foreach($paymentStatuses as $psk => $psm)
                                            <option value="{{ $psk }}" {{ ($course->isFree() && $psk === 'no_aplica') || (!$course->isFree() && $psk === 'pagado') ? 'selected' : '' }}>{{ $psm['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:12px;text-align:right;">
                            <button type="submit" class="cmi-btn-save">
                                <i class="material-icons">person_add</i> Registrar Participante
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Listado de Inscritos y Certificación --}}
            <div class="card" id="inscritos">
                <div class="card-content">
                    <div class="cmi-form-section-head" style="justify-content:space-between;flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="material-icons">people</i>
                            <div>
                                <h6>Participantes Inscritos ({{ $enrollments->count() }})</h6>
                                <p>Gestiona confirmación, pago, asistencia, aprobación y emisión de certificados PDF con QR.</p>
                            </div>
                        </div>
                        <a href="{{ route('backoffice.cursos.print_enrollments', $course->id) }}" target="_blank" class="cmi-erp-btn is-slate">
                            <i class="material-icons">print</i> Planilla de Asistencia PDF
                        </a>
                    </div>

                    @if($enrollments->isEmpty())
                        <p class="cmi-muted" style="text-align:center;padding:24px 10px;">Aún no hay participantes inscritos en este programa. Las inscripciones del portal público y manuales aparecerán aquí.</p>
                    @else
                        <div style="overflow-x:auto;">
                            <table class="striped" style="width:100%;font-size:0.82rem;">
                                <thead>
                                    <tr style="background:#14532d;color:#ffffff;">
                                        <th style="color:#ffffff !important;padding:9px;">Código / Participante</th>
                                        <th style="color:#ffffff !important;padding:9px;">Contacto</th>
                                        <th style="color:#ffffff !important;padding:9px;">Seguimiento (Estado · Pago · Asist.)</th>
                                        <th style="color:#ffffff !important;padding:9px;text-align:center;">Certificado / Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($enrollments as $enr)
                                        @php
                                            $waNum = $enr->cleanWhatsappNumber();
                                            $waTxt = rawurlencode("Hola {$enr->full_name}, te saludamos de Consulta Mis Inmuebles S.A.S. respecto a tu inscripción ({$enr->enrollment_code}) al curso: {$course->title}.");
                                        @endphp
                                        <tr>
                                            <td style="padding:9px;">
                                                <span class="cmi-code-pill">{{ $enr->enrollment_code }}</span>
                                                <strong style="display:block;color:#0f172a;margin-top:3px;">{{ $enr->full_name }}</strong>
                                                <small style="color:#64748b;">{{ $enr->document_type }} {{ $enr->document_number ?: '—' }} {{ $enr->city ? ('· ' . $enr->city) : '' }}</small>
                                                @if($enr->certificate_code)
                                                    <div style="margin-top:4px;"><span class="cmi-badge-green">✓ {{ $enr->certificate_code }}</span></div>
                                                @endif
                                            </td>
                                            <td style="padding:9px;">
                                                <div>{{ $enr->email }}</div>
                                                <div style="color:#15803d;font-weight:700;">{{ $enr->phone ?: '—' }}</div>
                                                @if($enr->company_or_role)<small style="color:#64748b;">{{ $enr->company_or_role }}</small>@endif
                                            </td>
                                            <td style="padding:9px;">
                                                <form method="POST" action="{{ route('backoffice.cursos.update_enrollment', $enr->id) }}" style="margin:0;display:flex;flex-wrap:wrap;gap:5px;align-items:center;">
                                                    @csrf
                                                    <select name="status" class="browser-default cmi-enr-mini-select">
                                                        @foreach($enrollmentStatuses as $esk => $esm)
                                                            <option value="{{ $esk }}" {{ $enr->status === $esk ? 'selected' : '' }}>{{ $esm['label'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <select name="payment_status" class="browser-default cmi-enr-mini-select">
                                                        @foreach($paymentStatuses as $psk => $psm)
                                                            <option value="{{ $psk }}" {{ $enr->payment_status === $psk ? 'selected' : '' }}>{{ $psm['label'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="number" name="attendance_percent" min="0" max="100" value="{{ (int) $enr->attendance_percent }}" class="browser-default cmi-enr-mini-input" style="width:62px;" title="% Asistencia">
                                                    <button type="submit" class="cmi-erp-btn is-green" style="padding:5px 9px !important;font-size:0.74rem !important;">
                                                        <i class="material-icons" style="font-size:15px !important;">save</i> Guardar
                                                    </button>
                                                </form>
                                            </td>
                                            <td style="padding:9px;text-align:center;white-space:nowrap;">
                                                <a href="{{ route('backoffice.cursos.certificate_pdf', $enr->id) }}" target="_blank" class="cmi-erp-btn is-amber" style="padding:5px 9px !important;font-size:0.74rem !important;" title="Generar / Descargar Certificado PDF con QR">
                                                    <i class="material-icons" style="font-size:15px !important;">verified_user</i> Certificado
                                                </a>
                                                @if($waNum)
                                                    <a href="https://wa.me/{{ $waNum }}?text={{ $waTxt }}" target="_blank" rel="noopener" class="cmi-erp-btn is-green" style="padding:5px 8px !important;font-size:0.74rem !important;" title="Enviar mensaje manual por WhatsApp">
                                                        <i class="material-icons" style="font-size:15px !important;">chat</i>
                                                    </a>
                                                @endif
                                                <form method="POST" action="{{ route('backoffice.cursos.destroy_enrollment', $enr->id) }}" style="margin:0;display:inline;" onsubmit="return confirm('¿Eliminar esta inscripción?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="cmi-erp-btn is-red" style="padding:5px 8px !important;font-size:0.74rem !important;" title="Eliminar inscripción">
                                                        <i class="material-icons" style="font-size:15px !important;">delete</i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var picker = document.getElementById('cmiEnrUserPicker');
    if (picker) {
        picker.addEventListener('change', function () {
            var opt = picker.options[picker.selectedIndex];
            if (!opt || !opt.value) return;
            var set = function (id, attr) {
                var el = document.getElementById(id);
                if (el && opt.getAttribute(attr)) el.value = opt.getAttribute(attr);
            };
            set('cmiEnrName', 'data-name');
            set('cmiEnrDoc', 'data-doc');
            set('cmiEnrEmail', 'data-email');
            set('cmiEnrPhone', 'data-phone');
        });
    }
});
</script>
@endsection
