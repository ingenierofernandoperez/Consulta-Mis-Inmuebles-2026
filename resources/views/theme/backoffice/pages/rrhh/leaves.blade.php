@extends('theme.backoffice.layouts.admin')

@section('title', 'Licencias Remuneradas · RRHH 2026')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.rrhh.index') }}" style="color:black;">RRHH</a></li>
    <li class="breadcrumb-item active">Licencias Remuneradas</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'event_available',
        'title' => 'Licencias Remuneradas y Novedades · Ley 2466 de 2025',
        'subtitle' => 'Capítulo 2 de la Cartilla del Trabajo 2026 · Maternidad, paternidad, luto, calamidad, citas médicas, obligaciones escolares, incapacidad menstrual, sufragio y citaciones',
        'actions' => [
            ['url' => route('backoffice.rrhh.index'), 'label' => 'Panel RRHH', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Registrar Licencia o Permiso Remunerado</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.rrhh.leaves.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Colaborador *</label>
                        <select name="user_id" class="cmi-erp-sel browser-default" required>
                            <option value="">Selecciona colaborador...</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Contrato Asociado (Opcional)</label>
                        <select name="hr_contract_id" class="cmi-erp-sel browser-default">
                            <option value="">Ninguno</option>
                            @foreach($contracts as $ct)
                                <option value="{{ $ct->id }}">{{ $ct->code }} · {{ optional($ct->user)->fullname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field span-2">
                        <label>Tipo de Licencia (Ley 2466/2025 y CST) *</label>
                        <select name="leave_type" class="cmi-erp-sel browser-default" required>
                            @foreach($leaveTypes as $k => $lt)
                                <option value="{{ $k }}">{{ $lt['label'] }} — {{ $lt['remunerated'] === 'Si' ? 'Remunerada' : 'No remunerada' }} ({{ $lt['basis'] }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Inicio *</label>
                        <input type="date" name="start_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Fin *</label>
                        <input type="date" name="end_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Días (0.5 para medio día)</label>
                        <input type="number" step="0.25" name="days_count" class="cmi-erp-inp browser-default" placeholder="Auto">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Horas (si es permiso por horas)</label>
                        <input type="number" step="0.5" name="hours_count" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Motivo / Soporte Documental</label>
                        <textarea name="reason" class="cmi-erp-txt browser-default" rows="2" placeholder="Detalle del soporte médico, escolar, judicial o calamidad..."></textarea>
                    </div>
                </div>
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">save</i> Guardar Licencia</button>
                </div>
            </form>
        </div>
    </div>

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">list</i> Historial de Licencias y Permisos ({{ $leaves->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Colaborador</th>
                        <th>Tipo y Sustento Legal</th>
                        <th>Fechas / Duración</th>
                        <th>Remunerada</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $lv)
                        @php $lt = $leaveTypes[$lv->leave_type] ?? ['label' => $lv->leave_type]; @endphp
                        <tr>
                            <td><strong>{{ $lv->code }}</strong></td>
                            <td>{{ optional($lv->user)->fullname ?: 'Usuario #' . $lv->user_id }}</td>
                            <td>
                                <strong>{{ $lt['label'] }}</strong>
                                <div style="font-size:0.73rem;color:#475569;">{{ $lv->legal_basis }}</div>
                            </td>
                            <td>
                                {{ optional($lv->start_date)->format('d/m/Y') }} – {{ optional($lv->end_date)->format('d/m/Y') }}
                                <div style="font-size:0.73rem;color:#64748b;">{{ $lv->days_count }} día(s) @if($lv->hours_count > 0)· {{ $lv->hours_count }}h @endif</div>
                            </td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $lv->is_remunerated === 'Si' ? 'green' : 'slate' }}">
                                    {{ $lv->is_remunerated === 'Si' ? 'Sí · Remunerada' : 'No remunerada' }}
                                </span>
                            </td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $lv->status === 'aprobada' ? 'green' : ($lv->status === 'rechazada' ? 'red' : 'amber') }}">
                                    {{ ucfirst($lv->status) }}
                                </span>
                            </td>
                            <td style="white-space:nowrap;">
                                @if($lv->status === 'pendiente')
                                    <form method="POST" action="{{ route('backoffice.rrhh.leaves.status', $lv->id) }}" style="display:inline;">
                                        @csrf <input type="hidden" name="status" value="aprobada">
                                        <button type="submit" class="cmi-erp-btn is-green is-sm">Aprobar</button>
                                    </form>
                                    <form method="POST" action="{{ route('backoffice.rrhh.leaves.status', $lv->id) }}" style="display:inline;">
                                        @csrf <input type="hidden" name="status" value="rechazada">
                                        <button type="submit" class="cmi-erp-btn is-amber is-sm">Rechazar</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('backoffice.rrhh.leaves.destroy', $lv->id) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cmi-erp-btn is-red is-sm" onclick="return confirm('¿Eliminar licencia {{ $lv->code }}?')">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#64748b;padding:24px;">No hay licencias registradas aún.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
