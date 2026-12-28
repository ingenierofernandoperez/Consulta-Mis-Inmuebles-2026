@extends('theme.backoffice.layouts.admin')

@section('title', 'Contratos de Trabajo · RRHH 2026')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.rrhh.index') }}" style="color:black;">RRHH</a></li>
    <li class="breadcrumb-item active">Contratos de Trabajo</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment',
        'title' => 'Contratos de Trabajo y Modalidades · Ley 2466 de 2025',
        'subtitle' => 'Indefinido, Fijo (máx. 4 años), Obra/Labor, Ocasional, Aprendizaje SENA (75%/100%), Domésticos, Plataformas Digitales y EST (Caps. 1, 3, 4, 5 y 9)',
        'actions' => [
            ['url' => route('backoffice.rrhh.payrolls'), 'label' => 'Ir a Nómina', 'icon' => 'payments', 'primary' => true],
            ['url' => route('backoffice.rrhh.index'), 'label' => 'Panel RRHH', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    {{-- Formulario de Nuevo Contrato --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Registrar Nuevo Contrato Laboral (Cartilla 2026)</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.rrhh.contracts.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Colaborador / Usuario *</label>
                        <select name="user_id" class="cmi-erp-sel browser-default" required>
                            <option value="">Selecciona colaborador...</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }} ({{ $u->document ?: 'ID ' . $u->id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Clase de Contrato (Cartilla 2026) *</label>
                        <select name="contract_class" id="hrContractClass" class="cmi-erp-sel browser-default" required>
                            @foreach($contractClasses as $k => $meta)
                                <option value="{{ $k }}">{{ $meta['chapter'] }} · {{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Cargo / Título del Puesto *</label>
                        <input type="text" name="job_title" class="cmi-erp-inp browser-default" placeholder="Ej: Agente Inmobiliario, Auxiliar Contable..." required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Cargo del Catálogo (Opcional)</label>
                        <select name="position_id" class="cmi-erp-sel browser-default">
                            <option value="">Sin vincular</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Modalidad de Trabajo *</label>
                        <select name="work_modality" class="cmi-erp-sel browser-default" required>
                            <option value="presencial">Presencial</option>
                            <option value="hibrido">Híbrido</option>
                            <option value="teletrabajo">Teletrabajo (Aux. Conectividad)</option>
                            <option value="trabajo_en_casa">Trabajo en Casa</option>
                            <option value="trabajo_remoto">Trabajo Remoto 100%</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Tipo de Salario *</label>
                        <select name="salary_type" class="cmi-erp-sel browser-default" required>
                            <option value="ordinario">Salario Ordinario</option>
                            <option value="integral">Salario Integral (≥ 13 SMMLV)</option>
                            <option value="apoyo_aprendizaje">Aprendizaje SENA (75% Lect. / 100% Práct.)</option>
                            <option value="medio_tiempo">Tiempo Parcial / Días</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Salario Base Mensual (COP) *</label>
                        <input type="number" step="100" name="base_salary" id="hrBaseSalary" class="cmi-erp-inp browser-default" value="{{ $params['smmlv'] }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Jornada Semanal (Ley 2101 / 2466) *</label>
                        <select name="weekly_hours" class="cmi-erp-sel browser-default" required>
                            <option value="42" selected>42 horas/sem (Vigente desde 15 jul 2026 · 210h/mes)</option>
                            <option value="44">44 horas/sem (Hasta 14 jul 2026 · 220h/mes)</option>
                            <option value="36">36 horas/sem (Turno flexible)</option>
                            <option value="24">24 horas/sem (Medio tiempo)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Nivel de Riesgo ARL *</label>
                        <select name="arl_risk_level" class="cmi-erp-sel browser-default" required>
                            @foreach($arlRates as $lvl => $ar)
                                <option value="{{ $lvl }}">Clase {{ $lvl }} ({{ $ar['pct'] }}%) — {{ $ar['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Aux. Transporte / Conectividad</label>
                        <select name="has_transport_allowance" class="cmi-erp-sel browser-default">
                            <option value="Si" selected>Sí (si salario ≤ 2 SMMLV)</option>
                            <option value="No">No aplica</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Exoneración Art. 114-1 E.T. (&lt;10 SMMLV)</label>
                        <select name="exoneration_114_1" class="cmi-erp-sel browser-default">
                            <option value="Si" selected>Sí (Exonerado EPS emp., SENA, ICBF)</option>
                            <option value="No">No exonerado (Aportes plenos)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Turno Principal *</label>
                        <select name="shift_type" class="cmi-erp-sel browser-default" required>
                            <option value="diurna">Diurno (6:00 a.m. – 7:00 p.m.)</option>
                            <option value="nocturna">Nocturno (7:00 p.m. – 6:00 a.m. · +35%)</option>
                            <option value="mixta">Mixto</option>
                            <option value="rotativa">Rotativo</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha de Inicio *</label>
                        <input type="date" name="start_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Fin (Fijo / Obra / Aprendizaje)</label>
                        <input type="date" name="end_date" class="cmi-erp-inp browser-default">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Período de Prueba (Días, máx. 60)</label>
                        <input type="number" name="probation_days" class="cmi-erp-inp browser-default" value="60" min="0" max="60">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Estado *</label>
                        <select name="status" class="cmi-erp-sel browser-default" required>
                            <option value="activo" selected>Activo</option>
                            <option value="borrador">Borrador</option>
                            <option value="suspendido">Suspendido</option>
                        </select>
                    </div>

                    {{-- Campos específicos Cap. 3 (Aprendizaje), Cap. 5 (Plataformas) y Cap. 9 (EST) --}}
                    <div class="cmi-erp-field">
                        <label>Fase Aprendizaje SENA (Cap. 3)</label>
                        <select name="apprenticeship_phase" class="cmi-erp-sel browser-default">
                            <option value="">No aplica</option>
                            <option value="lectiva">Lectiva (75% SMMLV · Salud + ARL)</option>
                            <option value="practica">Práctica (100% SMMLV · Seguridad Social + Prestaciones)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Modalidad Plataforma Digital (Cap. 5)</label>
                        <select name="platform_relationship" class="cmi-erp-sel browser-default">
                            <option value="">No aplica</option>
                            <option value="dependiente">Dependiente / Subordinado</option>
                            <option value="autonomo">Autónomo (60% Empresa / 40% Repartidor)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Empresa EST y Causal Art. 77 (Cap. 9)</label>
                        <input type="text" name="est_company_name" class="cmi-erp-inp browser-default" placeholder="Nombre EST (si aplica)">
                    </div>
                    <div class="cmi-erp-field">
                        <label>EPS / AFP / ARL / CCF</label>
                        <input type="text" name="eps_name" class="cmi-erp-inp browser-default" placeholder="Ej: Sanitas / Porvenir / Sura / Comfenalco">
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Cláusulas Especiales y Observaciones</label>
                        <textarea name="special_clauses" class="cmi-erp-txt browser-default" rows="2" placeholder="Confidencialidad, comisiones inmobiliarias, desconexión laboral, herramientas asignadas..."></textarea>
                    </div>
                </div>
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green">
                        <i class="material-icons">save</i> Guardar Contrato Laboral
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Listado de Contratos --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">list_alt</i> Contratos Registrados ({{ $contracts->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Colaborador / Cargo</th>
                        <th>Clase (Cartilla 2026)</th>
                        <th>Salario / Jornada</th>
                        <th>Vigencia</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contracts as $c)
                        @php $meta = $contractClasses[$c->contract_class] ?? ['label' => $c->contract_class, 'chapter' => '', 'badge' => 'slate']; @endphp
                        <tr>
                            <td><strong>{{ $c->code }}</strong></td>
                            <td>
                                <strong>{{ optional($c->user)->fullname ?: 'Usuario #' . $c->user_id }}</strong>
                                <div style="font-size:0.75rem;color:#64748b;">{{ $c->job_title }} · {{ $c->work_modality }}</div>
                            </td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $meta['badge'] }}">{{ $meta['chapter'] }} · {{ $meta['label'] }}</span>
                                @if($c->apprenticeship_phase)
                                    <div style="font-size:0.72rem;color:#6b21a8;margin-top:2px;">Fase: {{ strtoupper($c->apprenticeship_phase) }}</div>
                                @endif
                            </td>
                            <td>
                                <strong>${{ number_format($c->base_salary, 0, ',', '.') }}</strong>
                                <div style="font-size:0.74rem;color:#475569;">{{ $c->weekly_hours }}h/sem · ARL Clase {{ $c->arl_risk_level }}</div>
                            </td>
                            <td>
                                {{ optional($c->start_date)->format('d/m/Y') }}
                                @if($c->end_date) → {{ $c->end_date->format('d/m/Y') }} @else → Indefinido @endif
                            </td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $c->status === 'activo' ? 'green' : ($c->status === 'terminado' ? 'red' : 'amber') }}">
                                    {{ ucfirst($c->status) }}
                                </span>
                            </td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('backoffice.rrhh.contracts.print', $c->id) }}" target="_blank" class="cmi-erp-btn is-dark is-sm" title="Imprimir Contrato / Certificado PDF">
                                    <i class="material-icons">print</i> PDF
                                </a>
                                @if($c->status === 'activo')
                                    <form method="POST" action="{{ route('backoffice.rrhh.contracts.status', $c->id) }}" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="status" value="terminado">
                                        <button type="submit" class="cmi-erp-btn is-amber is-sm" onclick="return confirm('¿Marcar contrato {{ $c->code }} como terminado?')">Terminar</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('backoffice.rrhh.contracts.destroy', $c->id) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cmi-erp-btn is-red is-sm" onclick="return confirm('¿Archivar contrato {{ $c->code }}?')">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#64748b;padding:24px;">No hay contratos laborales registrados aún.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
