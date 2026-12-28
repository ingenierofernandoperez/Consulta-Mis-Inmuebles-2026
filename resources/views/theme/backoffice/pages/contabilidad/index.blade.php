@extends('theme.backoffice.layouts.admin')

@section('title', 'Contabilidad General · PUC Colombia NIIF Pymes')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Contabilidad PUC</li>
@endsection

@section('content')
@php
    $is = $statements['income_statement'];
    $bs = $statements['balance_sheet'];
    $tx = $statements['taxes'];
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'account_balance',
        'title' => 'Contabilidad General · PUC Colombia (NIIF Pymes)',
        'subtitle' => 'Partida doble estricta integrada con Nómina RRHH (Ley 2466/2025), Recaudos/Pasarelas y Recibos de Caja · UVT 2026: $' . number_format($tx['uvt_2026'], 0, ',', '.'),
        'actions' => [
            ['url' => route('backoffice.contabilidad.entries'), 'label' => 'Nuevo Comprobante', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.contabilidad.vouchers'), 'label' => 'CxC / CxP', 'icon' => 'receipt_long'],
            ['url' => route('backoffice.contabilidad.reports.print', ['from' => $from, 'to' => $to]), 'label' => 'PDF Estados Financieros', 'icon' => 'print', 'blank' => true],
        ],
    ])

    @include('theme.backoffice.pages.contabilidad.partials.subnav')

    {{-- Filtro de fechas + Sincronización 1-clic con Tesorería --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-body" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px;">
            <form method="GET" action="{{ route('backoffice.contabilidad.index') }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                <div class="cmi-erp-field">
                    <label>Desde</label>
                    <input type="date" name="from" class="cmi-erp-inp browser-default" value="{{ $from }}">
                </div>
                <div class="cmi-erp-field">
                    <label>Hasta</label>
                    <input type="date" name="to" class="cmi-erp-inp browser-default" value="{{ $to }}">
                </div>
                <button type="submit" class="cmi-erp-btn is-dark"><i class="material-icons">filter_list</i> Filtrar Período</button>
            </form>
            <form method="POST" action="{{ route('backoffice.contabilidad.sync_treasury') }}">
                @csrf
                <button type="submit" class="cmi-erp-btn is-green">
                    <i class="material-icons">sync</i> Sincronizar Pagos y Recibos de Caja al PUC
                </button>
            </form>
        </div>
    </div>

    {{-- KPIs Financieros --}}
    <div class="cmi-erp-kpi-grid">
        <div class="cmi-erp-kpi">
            <div class="cmi-erp-kpi-lbl">Ingresos Operacionales (Cl. 4)</div>
            <div class="cmi-erp-kpi-val">${{ number_format($is['ingresos'], 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">Período {{ $from }} a {{ $to }}</div>
        </div>
        <div class="cmi-erp-kpi is-amber">
            <div class="cmi-erp-kpi-lbl">Gastos y Costos (Cl. 5 y 6)</div>
            <div class="cmi-erp-kpi-val">${{ number_format($is['gastos'] + $is['costos'], 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">Incluye nómina, aportes y operación</div>
        </div>
        <div class="cmi-erp-kpi {{ $is['utilidad_neta'] >= 0 ? 'is-teal' : 'is-red' }}">
            <div class="cmi-erp-kpi-lbl">Utilidad / Resultado Neto</div>
            <div class="cmi-erp-kpi-val">${{ number_format($is['utilidad_neta'], 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">Margen neto: {{ $is['margen_neto_pct'] }}%</div>
        </div>
        <div class="cmi-erp-kpi is-blue">
            <div class="cmi-erp-kpi-lbl">Activos / Pasivos / Patrimonio</div>
            <div class="cmi-erp-kpi-val">${{ number_format($bs['activos'], 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">Pasivo: ${{ number_format($bs['pasivos'], 0, ',', '.') }} · Patrim.: ${{ number_format($bs['patrimonio_total'], 0, ',', '.') }}</div>
        </div>
        <div class="cmi-erp-kpi is-purple">
            <div class="cmi-erp-kpi-lbl">Cartera CxC / CxP Pendiente</div>
            <div class="cmi-erp-kpi-val">${{ number_format($pendingCxc, 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">Por pagar (CxP): ${{ number_format($pendingCxp, 0, ',', '.') }} · {{ $entriesCount }} asientos · {{ $accountsCount }} cuentas PUC</div>
        </div>
    </div>

    {{-- Resumen Tributario Colombia 2026 --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">receipt</i> Resumen Tributario Colombia 2026 (IVA · Retefuente · ReteICA · UVT ${{ number_format($tx['uvt_2026'], 0, ',', '.') }})</h6>
            <a href="{{ route('backoffice.contabilidad.reports', ['from' => $from, 'to' => $to]) }}" class="cmi-erp-btn is-light is-sm">Ver Reporte Completo</a>
        </div>
        <div class="cmi-erp-card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:10px;">
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#475569;">IVA GENERADO (240805)</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">${{ number_format($tx['iva_generado'], 0, ',', '.') }}</div>
                </div>
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#475569;">IVA DESCONTABLE (240810)</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#15803d;">${{ number_format($tx['iva_descontable'], 0, ',', '.') }}</div>
                </div>
                <div style="background:#fef3c7;border:1px solid #fcd34d;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#92400e;">IVA NETO POR PAGAR</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">${{ number_format($tx['iva_neto_pagar'], 0, ',', '.') }}</div>
                </div>
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#991b1b;">RETEFUENTE POR PAGAR (2365)</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">${{ number_format($tx['retefuente_pagar'], 0, ',', '.') }}</div>
                </div>
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:11px;">
                    <div style="font-size:0.72rem;font-weight:800;color:#1e40af;">RETEICA POR PAGAR (2368)</div>
                    <div style="font-size:1.15rem;font-weight:900;color:#0f172a;">${{ number_format($tx['reteica_pagar'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimos Comprobantes Contables --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">menu_book</i> Últimos Comprobantes del Libro Diario</h6>
            <a href="{{ route('backoffice.contabilidad.entries') }}" class="cmi-erp-btn is-green is-sm">Gestionar Asientos</a>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Comprobante</th>
                        <th>Fecha</th>
                        <th>Tipo / Origen</th>
                        <th>Tercero / Concepto</th>
                        <th style="text-align:right;">Débito</th>
                        <th style="text-align:right;">Crédito</th>
                        <th>PDF</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentEntries as $en)
                        <tr>
                            <td><strong>{{ $en->code }}</strong></td>
                            <td>{{ optional($en->entry_date)->format('d/m/Y') }}</td>
                            <td><span class="cmi-erp-badge is-blue">{{ strtoupper($en->entry_type) }}</span> <small style="color:#64748b;">{{ $en->source_module }}</small></td>
                            <td>
                                <strong>{{ $en->third_party_name ?: 'Interno' }}</strong>
                                <div style="font-size:0.76rem;color:#475569;">{{ \Illuminate\Support\Str::limit($en->description, 90) }}</div>
                            </td>
                            <td style="text-align:right;"><strong>${{ number_format($en->total_debit, 0, ',', '.') }}</strong></td>
                            <td style="text-align:right;"><strong>${{ number_format($en->total_credit, 0, ',', '.') }}</strong></td>
                            <td>
                                <a href="{{ route('backoffice.contabilidad.entries.print', $en->id) }}" target="_blank" class="cmi-erp-btn is-dark is-sm">
                                    <i class="material-icons">print</i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#64748b;padding:24px;">No hay comprobantes contables registrados aún. Crea un asiento manual, contabiliza una nómina RRHH o sincroniza desde Tesorería.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
