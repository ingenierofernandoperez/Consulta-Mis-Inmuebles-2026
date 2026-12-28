@extends('theme.backoffice.layouts.admin')

@section('title', 'Recursos Humanos · Cartilla del Trabajo 2026 (Ley 2466/2025)')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Recursos Humanos 2026</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'badge',
        'title' => 'Recursos Humanos · Cartilla del Trabajo 2026',
        'subtitle' => 'Actualizado con Reforma Laboral Ley 2466 de 2025 · SMMLV $' . number_format($params['smmlv'], 0, ',', '.') . ' · Aux. Transporte $' . number_format($params['auxilio_transporte'], 0, ',', '.') . ' · Jornada 42h · Nocturno 7pm · Dominical 90%',
        'actions' => [
            ['url' => route('backoffice.rrhh.contracts'), 'label' => 'Nuevo Contrato', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.rrhh.payrolls'), 'label' => 'Liquidar Nómina', 'icon' => 'payments'],
            ['url' => route('backoffice.rrhh.simulator'), 'label' => 'Simulador 2026', 'icon' => 'calculate'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    {{-- Alertas legales Ley 2466 de 2025 --}}
    @foreach($alerts as $al)
        <div class="cmi-erp-alert is-{{ $al['type'] }}">
            <i class="material-icons">warning</i>
            <div>
                <strong>{{ $al['title'] }}</strong><br>
                <span>{{ $al['detail'] }}</span>
            </div>
        </div>
    @endforeach

    {{-- KPIs --}}
    <div class="cmi-erp-kpi-grid">
        <div class="cmi-erp-kpi">
            <div class="cmi-erp-kpi-lbl">Contratos Activos</div>
            <div class="cmi-erp-kpi-val">{{ $activeContractsCount }}</div>
            <div class="cmi-erp-kpi-sub">Aprendices SENA: {{ $apprenticesCount }} · EST: {{ $estCount }}</div>
        </div>
        <div class="cmi-erp-kpi is-blue">
            <div class="cmi-erp-kpi-lbl">Costo Laboral del Mes</div>
            <div class="cmi-erp-kpi-val">${{ number_format($totalPayrollMonth, 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">Neto pagado: ${{ number_format($totalNetMonth, 0, ',', '.') }}</div>
        </div>
        <div class="cmi-erp-kpi is-amber">
            <div class="cmi-erp-kpi-lbl">Licencias Pendientes</div>
            <div class="cmi-erp-kpi-val">{{ $pendingLeaves }}</div>
            <div class="cmi-erp-kpi-sub">Cap. 2 · Licencias remuneradas Ley 2466</div>
        </div>
        <div class="cmi-erp-kpi is-red">
            <div class="cmi-erp-kpi-lbl">Procesos Disciplinarios</div>
            <div class="cmi-erp-kpi-val">{{ $openDisciplinary }}</div>
            <div class="cmi-erp-kpi-sub">Cap. 6 · Debido proceso Art. 115 CST</div>
        </div>
        <div class="cmi-erp-kpi is-purple">
            <div class="cmi-erp-kpi-lbl">Cuota SENA / Monetización</div>
            <div class="cmi-erp-kpi-val">{{ $senaQuota['required_apprentices'] }} aprendiz(ces)</div>
            <div class="cmi-erp-kpi-sub">Monetización: ${{ number_format($params['monetizacion_sena_valor'], 0, ',', '.') }} (1,5 SMMLV)</div>
        </div>
    </div>

    {{-- Parámetros Oficiales Colombia 2026 --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">gavel</i> Parámetros Oficiales Vigentes · Reforma Laboral Ley 2466 de 2025 (Año 2026)</h6>
            <a href="{{ route('backoffice.sistemas.settings') }}" class="cmi-erp-btn is-light is-sm">
                <i class="material-icons">tune</i> Ajustar Parámetros
            </a>
        </div>
        <div class="cmi-erp-card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(195px,1fr));gap:10px;">
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#166534;">SMMLV 2026</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">${{ number_format($params['smmlv'], 0, ',', '.') }}</div>
                    <div style="font-size:0.72rem;color:#475569;">Integral (13x): ${{ number_format($params['salario_integral_min'], 0, ',', '.') }}</div>
                </div>
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#1e40af;">AUX. TRANSPORTE / CONECTIVIDAD</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">${{ number_format($params['auxilio_transporte'], 0, ',', '.') }}</div>
                    <div style="font-size:0.72rem;color:#475569;">Hasta 2 SMMLV (${{ number_format($params['tope_auxilio_transporte'], 0, ',', '.') }})</div>
                </div>
                <div style="background:#fef3c7;border:1px solid #fcd34d;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#92400e;">REBAJA JORNADA SEMANAL</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">44h → 42h/sem</div>
                    <div style="font-size:0.72rem;color:#475569;">42h desde 15 jul 2026 (divisor 210h)</div>
                </div>
                <div style="background:#f3e8ff;border:1px solid #d8b4fe;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#6b21a8;">RECARGOS LEY 2466/2025</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">Noct. 7pm (35%) · Dom. 90%</div>
                    <div style="font-size:0.72rem;color:#475569;">Dominical: 80% (2025) → 90% (2026) → 100% (2027)</div>
                </div>
                <div style="background:#ecfeff;border:1px solid #a5f3fc;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#155e75;">APRENDIZAJE SENA LABORAL</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">75% Lect. · 100% Práct.</div>
                    <div style="font-size:0.72rem;color:#475569;">Monetización: ${{ number_format($params['monetizacion_sena_valor'], 0, ',', '.') }} (1,5 SMMLV)</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Los 10 Capítulos de la Cartilla del Trabajo 2026 --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">menu_book</i> Cobertura Integral · Los 10 Capítulos de la Cartilla del Trabajo 2026 (U. de Medellín)</h6>
            @if($activeRit)
                <a href="{{ route('backoffice.rrhh.regulations.print', $activeRit->id) }}" target="_blank" class="cmi-erp-btn is-green is-sm">
                    <i class="material-icons">print</i> Imprimir RIT Vigente (v{{ $activeRit->version }})
                </a>
            @endif
        </div>
        <div class="cmi-erp-card-body">
            <div class="cmi-chap-grid">
                @foreach($chapters as $ch)
                    <div class="cmi-chap-card">
                        <strong>{{ $ch['num'] }}. {{ $ch['title'] }}</strong>
                        <p>{{ $ch['highlight'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Últimos Contratos y Nóminas --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:16px;">
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">assignment</i> Contratos Laborales Recientes</h6>
                <a href="{{ route('backoffice.rrhh.contracts') }}" class="cmi-erp-btn is-light is-sm">Ver todos</a>
            </div>
            <div class="cmi-erp-table-wrap">
                <table class="cmi-erp-table">
                    <thead><tr><th>Código</th><th>Colaborador</th><th>Modalidad</th><th>Salario</th></tr></thead>
                    <tbody>
                        @forelse($recentContracts as $c)
                            @php $cm = $contractClasses[$c->contract_class] ?? ['label' => $c->contract_class, 'badge' => 'slate']; @endphp
                            <tr>
                                <td><strong>{{ $c->code }}</strong></td>
                                <td>{{ optional($c->user)->fullname ?: 'Usuario #' . $c->user_id }}<br><small style="color:#64748b;">{{ $c->job_title }}</small></td>
                                <td><span class="cmi-erp-badge is-{{ $cm['badge'] }}">{{ $cm['chapter'] ?? '' }} · {{ $c->contract_class }}</span></td>
                                <td><strong>${{ number_format($c->base_salary, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:#64748b;padding:22px;">Aún no hay contratos registrados. Crea el primero desde la pestaña Contratos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">payments</i> Últimas Nóminas Liquidadas</h6>
                <a href="{{ route('backoffice.rrhh.payrolls') }}" class="cmi-erp-btn is-light is-sm">Ver todas</a>
            </div>
            <div class="cmi-erp-table-wrap">
                <table class="cmi-erp-table">
                    <thead><tr><th>Código</th><th>Colaborador / Período</th><th>Neto</th><th>Costo Empresa</th></tr></thead>
                    <tbody>
                        @forelse($recentPayrolls as $np)
                            <tr>
                                <td><strong>{{ $np->code }}</strong></td>
                                <td>{{ optional($np->user)->fullname }}<br><small style="color:#64748b;">{{ $np->periodLabel() }}</small></td>
                                <td><strong style="color:#15803d;">${{ number_format($np->net_pay, 0, ',', '.') }}</strong></td>
                                <td><strong>${{ number_format($np->total_employer_cost, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:#64748b;padding:22px;">Aún no hay nóminas liquidadas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
