@extends('theme.backoffice.layouts.admin')

@section('title', 'Facturas, CxC y Gastos CxP · Contabilidad')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.contabilidad.index') }}" style="color:black;">Contabilidad</a></li>
    <li class="breadcrumb-item active">CxC / CxP y Facturación</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'receipt_long',
        'title' => 'Facturas, Cuentas por Cobrar (CxC) y Gastos / CxP',
        'subtitle' => 'Cálculo automático de IVA (19%/5%/0%), Retención en la Fuente y ReteICA con contabilización directa en el PUC Colombia',
        'actions' => [
            ['url' => route('backoffice.contabilidad.index'), 'label' => 'Panel Contable', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.contabilidad.partials.subnav')

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Registrar Documento Contable (Ingreso CxC o Gasto CxP)</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.contabilidad.vouchers.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Tipo de Documento *</label>
                        <select name="voucher_type" class="cmi-erp-sel browser-default" required>
                            <option value="factura_venta">Factura de Venta / Ingreso (CxC)</option>
                            <option value="cxc_ingreso">Cuenta por Cobrar / Comisión (CxC)</option>
                            <option value="cxp_gasto">Factura de Compra / Gasto (CxP)</option>
                            <option value="cuenta_cobro">Cuenta de Cobro / Honorarios (CxP)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Emisión *</label>
                        <input type="date" name="issue_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Vencimiento</label>
                        <input type="date" name="due_date" class="cmi-erp-inp browser-default" value="{{ now()->addDays(30)->format('Y-m-d') }}">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Cuenta PUC (Ingreso Cl. 4 o Gasto Cl. 5/6) *</label>
                        <select name="account_id" class="cmi-erp-sel browser-default" required>
                            <optgroup label="Ingresos (Clase 4)">
                                @foreach($incomeAccounts as $a)
                                    <option value="{{ $a->id }}">{{ $a->code }} — {{ $a->name }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Gastos y Costos (Clase 5 y 6)">
                                @foreach($expenseAccounts as $a)
                                    <option value="{{ $a->id }}">{{ $a->code }} — {{ $a->name }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Tercero / Cliente / Proveedor *</label>
                        <input type="text" name="third_party_name" class="cmi-erp-inp browser-default" placeholder="Nombre o razón social" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>NIT / Cédula</label>
                        <input type="text" name="third_party_doc" class="cmi-erp-inp browser-default" placeholder="Ej: 900123456-1">
                    </div>
                    <div class="cmi-erp-field span-2">
                        <label>Concepto *</label>
                        <input type="text" name="concept" class="cmi-erp-inp browser-default" placeholder="Ej: Comisión corretaje inmueble 00144 / Avalúo certificado R.A.A. / Hosting anual" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Subtotal Base (COP) *</label>
                        <input type="number" step="100" name="subtotal" class="cmi-erp-inp browser-default" required placeholder="1000000">
                    </div>
                    <div class="cmi-erp-field">
                        <label>IVA (%)</label>
                        <select name="iva_rate" class="cmi-erp-sel browser-default">
                            <option value="0">0% (Exento / No responsable)</option>
                            <option value="19">19% (Tarifa general)</option>
                            <option value="5">5% (Tarifa diferencial)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Retefuente (%)</label>
                        <input type="number" step="0.1" name="retefuente_rate" class="cmi-erp-inp browser-default" value="0" placeholder="Ej: 4, 6, 10, 11">
                    </div>
                    <div class="cmi-erp-field">
                        <label>ReteICA (%)</label>
                        <input type="number" step="0.01" name="reteica_rate" class="cmi-erp-inp browser-default" value="0" placeholder="Ej: 0.8 (8x1000)">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Medio de Pago</label>
                        <input type="text" name="payment_method" class="cmi-erp-inp browser-default" value="Transferencia Bancaria">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Estado Inicial</label>
                        <select name="mark_paid" class="cmi-erp-sel browser-default">
                            <option value="0">Pendiente (Genera CxC / CxP)</option>
                            <option value="1">Pagado de Contado (Contra Bancos 111005)</option>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="auto_post" value="1">
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">save</i> Guardar y Contabilizar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">list</i> Documentos Registrados ({{ $vouchers->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Tipo / Fecha</th>
                        <th>Tercero / Concepto</th>
                        <th style="text-align:right;">Subtotal</th>
                        <th style="text-align:right;">IVA / Ret.</th>
                        <th style="text-align:right;">Total Neto</th>
                        <th>Estado / Asiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $v)
                        @php $isInc = in_array($v->voucher_type, ['cxc_ingreso', 'factura_venta']); @endphp
                        <tr>
                            <td><strong>{{ $v->code }}</strong></td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $isInc ? 'green' : 'amber' }}">{{ $isInc ? 'INGRESO CxC' : 'GASTO CxP' }}</span>
                                <div style="font-size:0.73rem;color:#64748b;">{{ optional($v->issue_date)->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                <strong>{{ $v->third_party_name }}</strong>
                                <div style="font-size:0.75rem;color:#475569;">{{ $v->concept }}</div>
                            </td>
                            <td style="text-align:right;">${{ number_format($v->subtotal, 0, ',', '.') }}</td>
                            <td style="text-align:right;font-size:0.76rem;">
                                +IVA: ${{ number_format($v->iva_amount, 0, ',', '.') }}<br>
                                -Ret: ${{ number_format($v->retefuente_amount + $v->reteica_amount, 0, ',', '.') }}
                            </td>
                            <td style="text-align:right;"><strong>${{ number_format($v->total_amount, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $v->status === 'pagada' ? 'green' : 'amber' }}">{{ strtoupper($v->status) }}</span>
                                @if($v->journalEntry)
                                    <div style="margin-top:3px;"><a href="{{ route('backoffice.contabilidad.entries.print', $v->journalEntry->id) }}" target="_blank" style="font-size:0.73rem;font-weight:700;color:#1d4ed8;">{{ $v->journalEntry->code }}</a></div>
                                @endif
                            </td>
                            <td style="white-space:nowrap;">
                                @if($v->status !== 'pagada')
                                    <form method="POST" action="{{ route('backoffice.contabilidad.vouchers.pay', $v->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="cmi-erp-btn is-green is-sm">Registrar Pago</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('backoffice.contabilidad.vouchers.destroy', $v->id) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cmi-erp-btn is-red is-sm" onclick="return confirm('¿Eliminar documento {{ $v->code }}?')">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;color:#64748b;padding:24px;">No hay documentos CxC/CxP registrados aún.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
