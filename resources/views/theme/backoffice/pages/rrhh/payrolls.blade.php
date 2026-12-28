@extends('theme.backoffice.layouts.admin')

@section('title', 'Nómina y Costos Laborales 2026 · RRHH')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.rrhh.index') }}" style="color:black;">RRHH</a></li>
    <li class="breadcrumb-item active">Nómina y Costos Laborales</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'payments',
        'title' => 'Nómina, Recargos Ley 2466/2025 y Costos Discriminados',
        'subtitle' => 'Capítulos 8 y 10 · Recargo nocturno desde 7:00 p.m. (+35%), dominical/festivo 90%, jornada 42h (210h/mes), seguridad social, prestaciones y contabilización automática al PUC',
        'actions' => [
            ['url' => route('backoffice.rrhh.simulator'), 'label' => 'Simulador Interactivo', 'icon' => 'calculate', 'primary' => true],
            ['url' => route('backoffice.contabilidad.entries'), 'label' => 'Ver Libro Diario', 'icon' => 'menu_book'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    {{-- Formulario de Liquidación de Nómina --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">receipt_long</i> Liquidar Nueva Nómina Individual (Colombia 2026)</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.rrhh.payrolls.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field span-2">
                        <label>Contrato Laboral Activo (Recomendado)</label>
                        <select name="hr_contract_id" class="cmi-erp-sel browser-default">
                            <option value="">— Selecciona contrato o elige usuario abajo —</option>
                            @foreach($contracts as $ct)
                                <option value="{{ $ct->id }}">{{ $ct->code }} · {{ optional($ct->user)->fullname }} — {{ $ct->job_title }} (${{ number_format($ct->base_salary, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>O Colaborador Directo</label>
                        <select name="user_id" class="cmi-erp-sel browser-default">
                            <option value="">Selecciona usuario...</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Salario Base (dejar vacío para usar contrato)</label>
                        <input type="number" step="100" name="base_salary" class="cmi-erp-inp browser-default" placeholder="{{ $params['smmlv'] }}">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Año *</label>
                        <input type="number" name="period_year" class="cmi-erp-inp browser-default" value="{{ date('Y') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Mes *</label>
                        <select name="period_month" class="cmi-erp-sel browser-default" required>
                            @foreach([1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'] as $mNum => $mName)
                                <option value="{{ $mNum }}" {{ (int) date('n') === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Período *</label>
                        <select name="period_type" class="cmi-erp-sel browser-default" required>
                            <option value="mensual">Mensual (30 días)</option>
                            <option value="quincena_1">1ª Quincena (15 días)</option>
                            <option value="quincena_2">2ª Quincena (15 días)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Días Trabajados *</label>
                        <input type="number" step="0.5" name="days_worked" class="cmi-erp-inp browser-default" value="30" min="1" max="30" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Régimen Jornada (Cap. 8) *</label>
                        <select name="weekly_hours_regime" class="cmi-erp-sel browser-default" required>
                            <option value="42" selected>42 h/sem (Divisor 210h · Desde 15 jul 2026)</option>
                            <option value="44">44 h/sem (Divisor 220h · Hasta 14 jul 2026)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Recargo Dominical Vigente *</label>
                        <select name="sunday_rate_pct" class="cmi-erp-sel browser-default" required>
                            <option value="90" selected>90% (Desde julio 2026 · Ley 2466/2025)</option>
                            <option value="80">80% (Jul 2025 – Jun 2026)</option>
                            <option value="100">100% (Desde julio 2027)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Horas Extra Diurna (+25%)</label>
                        <input type="number" step="0.5" name="hed_hours" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Horas Extra Nocturna 7pm (+75%)</label>
                        <input type="number" step="0.5" name="hen_hours" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Recargo Nocturno 7pm (+35%)</label>
                        <input type="number" step="0.5" name="rn_hours" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Horas Dom/Fest Diurnas (+90%)</label>
                        <input type="number" step="0.5" name="rdf_hours" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Comisiones Inmobiliarias (COP)</label>
                        <input type="number" step="100" name="commissions" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Bonificaciones (COP)</label>
                        <input type="number" step="100" name="bonuses" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Retención en la Fuente (COP)</label>
                        <input type="number" step="100" name="retencion_fuente" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Otros Descuentos / Libranzas</label>
                        <input type="number" step="100" name="other_deductions" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Contabilizar Automáticamente en PUC</label>
                        <select name="auto_post_accounting" class="cmi-erp-sel browser-default">
                            <option value="1" selected>Sí — Generar asiento automático 5105/2505/2370/2610</option>
                            <option value="0">No — Contabilizar manualmente después</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green">
                        <i class="material-icons">calculate</i> Liquidar y Guardar Nómina
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Historial de Nóminas --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">table_chart</i> Nóminas Liquidadas ({{ $payrolls->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Colaborador / Período</th>
                        <th>Devengado</th>
                        <th>Deducciones</th>
                        <th>Neto a Pagar</th>
                        <th>Seg. Social + Prest.</th>
                        <th>Costo Total Empresa</th>
                        <th>Contabilidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $p)
                        <tr>
                            <td><strong>{{ $p->code }}</strong></td>
                            <td>
                                <strong>{{ optional($p->user)->fullname ?: 'Usuario #' . $p->user_id }}</strong>
                                <div style="font-size:0.74rem;color:#64748b;">{{ $p->periodLabel() }} · {{ $p->days_worked }}d · {{ $p->weekly_hours_regime }}h/sem</div>
                            </td>
                            <td>${{ number_format($p->total_devengado, 0, ',', '.') }}</td>
                            <td style="color:#b91c1c;">-${{ number_format($p->total_deducciones, 0, ',', '.') }}</td>
                            <td><strong style="color:#15803d;">${{ number_format($p->net_pay, 0, ',', '.') }}</strong></td>
                            <td>${{ number_format($p->total_social_security_employer + $p->total_provisions, 0, ',', '.') }}</td>
                            <td><strong>${{ number_format($p->total_employer_cost, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($p->journalEntry)
                                    <a href="{{ route('backoffice.contabilidad.entries.print', $p->journalEntry->id) }}" target="_blank" class="cmi-erp-badge is-green" style="text-decoration:none;">
                                        {{ $p->journalEntry->code }}
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('backoffice.rrhh.payrolls.post', $p->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="cmi-erp-btn is-blue is-sm">Contabilizar PUC</button>
                                    </form>
                                @endif
                            </td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('backoffice.rrhh.payrolls.print', $p->id) }}" target="_blank" class="cmi-erp-btn is-dark is-sm">
                                    <i class="material-icons">print</i> Desprendible
                                </a>
                                <form method="POST" action="{{ route('backoffice.rrhh.payrolls.destroy', $p->id) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cmi-erp-btn is-red is-sm" onclick="return confirm('¿Eliminar nómina {{ $p->code }}?')">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" style="text-align:center;color:#64748b;padding:24px;">No hay nóminas liquidadas para este filtro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
