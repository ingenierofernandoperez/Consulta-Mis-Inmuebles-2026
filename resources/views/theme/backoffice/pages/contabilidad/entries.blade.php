@extends('theme.backoffice.layouts.admin')

@section('title', 'Libro Diario y Asientos Contables · Contabilidad')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.contabilidad.index') }}" style="color:black;">Contabilidad</a></li>
    <li class="breadcrumb-item active">Libro Diario</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'menu_book',
        'title' => 'Libro Diario y Comprobantes Contables (Partida Doble)',
        'subtitle' => 'Registro de comprobantes de diario, ingresos, egresos, ajustes y nómina con validación en tiempo real Débito = Crédito',
        'actions' => [
            ['url' => route('backoffice.contabilidad.reports'), 'label' => 'Estados Financieros', 'icon' => 'assessment', 'primary' => true],
        ],
    ])

    @include('theme.backoffice.pages.contabilidad.partials.subnav')

    {{-- Formulario Nuevo Comprobante en Partida Doble --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Nuevo Comprobante Contable (Partida Doble)</h6>
            <span id="cmiBalancePill" class="cmi-erp-badge is-green">Cuadrado · Dif: $0</span>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.contabilidad.entries.store') }}" id="cmiJournalForm">
                @csrf
                <div class="cmi-erp-form-grid" style="margin-bottom:14px;">
                    <div class="cmi-erp-field">
                        <label>Tipo de Comprobante *</label>
                        <select name="entry_type" class="cmi-erp-sel browser-default" required>
                            <option value="diario">Comprobante de Diario (CD)</option>
                            <option value="ingreso">Comprobante de Ingreso (CI)</option>
                            <option value="egreso">Comprobante de Egreso (CE)</option>
                            <option value="ajuste">Comprobante de Ajuste (CA)</option>
                            <option value="cierre">Comprobante de Cierre (CC)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Contable *</label>
                        <input type="date" name="entry_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Referencia / Soporte</label>
                        <input type="text" name="reference" class="cmi-erp-inp browser-default" placeholder="Ej: FV-102, RC-45...">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Tercero (Usuario registrado)</label>
                        <select name="third_party_user_id" class="cmi-erp-sel browser-default">
                            <option value="">Opcional...</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }} ({{ $u->document ?: 'ID ' . $u->id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>O Nombre Tercero Manual</label>
                        <input type="text" name="third_party_name" class="cmi-erp-inp browser-default" placeholder="Nombre o razón social">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Inmueble Asociado (Opcional)</label>
                        <select name="property_id" class="cmi-erp-sel browser-default">
                            <option value="">Ninguno</option>
                            @foreach($properties as $pr)
                                <option value="{{ $pr->id }}">Cód. {{ $pr->code }} — {{ \Illuminate\Support\Str::limit($pr->title, 45) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Concepto / Descripción del Comprobante *</label>
                        <input type="text" name="description" class="cmi-erp-inp browser-default" required placeholder="Ej: Pago honorarios asesoría jurídica o recaudo comisión venta inmueble...">
                    </div>
                </div>

                {{-- Líneas dinámicas --}}
                <div class="cmi-erp-table-wrap">
                    <table class="cmi-erp-table" id="cmiJournalLinesTbl">
                        <thead>
                            <tr>
                                <th style="width:36%;">Cuenta PUC *</th>
                                <th style="width:28%;">Detalle</th>
                                <th style="width:15%;">Débito ($)</th>
                                <th style="width:15%;">Crédito ($)</th>
                                <th style="width:6%;"></th>
                            </tr>
                        </thead>
                        <tbody id="cmiJournalLinesBody">
                            <tr class="cmi-jline">
                                <td>
                                    <select name="lines[0][account_id]" class="cmi-erp-sel browser-default" required>
                                        <option value="">Selecciona cuenta PUC...</option>
                                        @foreach($accounts as $ac)
                                            <option value="{{ $ac->id }}">{{ $ac->code }} — {{ $ac->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="text" name="lines[0][detail]" class="cmi-erp-inp browser-default" placeholder="Detalle línea"></td>
                                <td><input type="number" step="0.01" min="0" name="lines[0][debit]" class="cmi-erp-inp browser-default cmi-d-inp" value="0"></td>
                                <td><input type="number" step="0.01" min="0" name="lines[0][credit]" class="cmi-erp-inp browser-default cmi-c-inp" value="0"></td>
                                <td><button type="button" class="cmi-erp-btn is-red is-sm cmi-del-line">×</button></td>
                            </tr>
                            <tr class="cmi-jline">
                                <td>
                                    <select name="lines[1][account_id]" class="cmi-erp-sel browser-default" required>
                                        <option value="">Selecciona cuenta PUC...</option>
                                        @foreach($accounts as $ac)
                                            <option value="{{ $ac->id }}">{{ $ac->code }} — {{ $ac->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="text" name="lines[1][detail]" class="cmi-erp-inp browser-default" placeholder="Detalle línea"></td>
                                <td><input type="number" step="0.01" min="0" name="lines[1][debit]" class="cmi-erp-inp browser-default cmi-d-inp" value="0"></td>
                                <td><input type="number" step="0.01" min="0" name="lines[1][credit]" class="cmi-erp-inp browser-default cmi-c-inp" value="0"></td>
                                <td><button type="button" class="cmi-erp-btn is-red is-sm cmi-del-line">×</button></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr style="background:#f8fafc;font-weight:800;">
                                <td colspan="2" style="text-align:right;padding:10px;">SUMAS IGUALES:</td>
                                <td style="padding:10px;" id="cmiSumDebit">$0</td>
                                <td style="padding:10px;" id="cmiSumCredit">$0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div style="margin-top:12px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                    <button type="button" id="cmiAddLineBtn" class="cmi-erp-btn is-light">
                        <i class="material-icons">add</i> Agregar Línea
                    </button>
                    <button type="submit" class="cmi-erp-btn is-green">
                        <i class="material-icons">save</i> Contabilizar Comprobante
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Historial de Comprobantes --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">history</i> Comprobantes Registrados ({{ $entries->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Fecha</th>
                        <th>Tipo / Origen</th>
                        <th>Descripción y Líneas</th>
                        <th style="text-align:right;">Total Débito</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entries as $en)
                        <tr>
                            <td><strong>{{ $en->code }}</strong></td>
                            <td>{{ optional($en->entry_date)->format('d/m/Y') }}</td>
                            <td>
                                <span class="cmi-erp-badge is-blue">{{ strtoupper($en->entry_type) }}</span>
                                <div style="font-size:0.72rem;color:#64748b;">{{ $en->source_module }}</div>
                            </td>
                            <td>
                                <strong>{{ $en->description }}</strong>
                                <div style="font-size:0.73rem;color:#475569;margin-top:3px;">
                                    @foreach($en->lines as $ln)
                                        <span style="display:inline-block;margin-right:8px;">
                                            <code>{{ $ln->account_code }}</code>
                                            @if($ln->debit > 0) D:${{ number_format($ln->debit, 0, ',', '.') }} @else C:${{ number_format($ln->credit, 0, ',', '.') }} @endif
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td style="text-align:right;"><strong>${{ number_format($en->total_debit, 0, ',', '.') }}</strong></td>
                            <td><span class="cmi-erp-badge is-{{ $en->status === 'contabilizado' ? 'green' : 'red' }}">{{ strtoupper($en->status) }}</span></td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('backoffice.contabilidad.entries.print', $en->id) }}" target="_blank" class="cmi-erp-btn is-dark is-sm">
                                    <i class="material-icons">print</i> PDF
                                </a>
                                @if($en->status === 'contabilizado')
                                    <form method="POST" action="{{ route('backoffice.contabilidad.entries.void', $en->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="cmi-erp-btn is-red is-sm" onclick="return confirm('¿Anular comprobante {{ $en->code }}?')">Anular</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#64748b;padding:24px;">No existen comprobantes contables aún.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
(function () {
    var body = document.getElementById('cmiJournalLinesBody');
    var addBtn = document.getElementById('cmiAddLineBtn');
    if (!body || !addBtn) return;

    var idx = 2;
    var optionsHtml = body.querySelector('select').innerHTML;

    function recalc() {
        var sd = 0, sc = 0;
        body.querySelectorAll('.cmi-d-inp').forEach(function (el) { sd += parseFloat(el.value || 0); });
        body.querySelectorAll('.cmi-c-inp').forEach(function (el) { sc += parseFloat(el.value || 0); });
        document.getElementById('cmiSumDebit').textContent = '$' + Math.round(sd).toLocaleString('es-CO');
        document.getElementById('cmiSumCredit').textContent = '$' + Math.round(sc).toLocaleString('es-CO');
        var diff = Math.abs(sd - sc);
        var pill = document.getElementById('cmiBalancePill');
        if (diff < 0.05 && sd > 0) {
            pill.className = 'cmi-erp-badge is-green';
            pill.textContent = 'Partida Doble Cuadrada ✓';
        } else {
            pill.className = 'cmi-erp-badge is-red';
            pill.textContent = 'Descuadrado · Dif: $' + Math.round(diff).toLocaleString('es-CO');
        }
    }

    addBtn.addEventListener('click', function () {
        var tr = document.createElement('tr');
        tr.className = 'cmi-jline';
        tr.innerHTML =
            '<td><select name="lines[' + idx + '][account_id]" class="cmi-erp-sel browser-default" required>' + optionsHtml + '</select></td>' +
            '<td><input type="text" name="lines[' + idx + '][detail]" class="cmi-erp-inp browser-default" placeholder="Detalle línea"></td>' +
            '<td><input type="number" step="0.01" min="0" name="lines[' + idx + '][debit]" class="cmi-erp-inp browser-default cmi-d-inp" value="0"></td>' +
            '<td><input type="number" step="0.01" min="0" name="lines[' + idx + '][credit]" class="cmi-erp-inp browser-default cmi-c-inp" value="0"></td>' +
            '<td><button type="button" class="cmi-erp-btn is-red is-sm cmi-del-line">×</button></td>';
        body.appendChild(tr);
        idx++;
    });

    body.addEventListener('input', recalc);
    body.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('cmi-del-line')) {
            if (body.querySelectorAll('.cmi-jline').length > 2) {
                e.target.closest('tr').remove();
                recalc();
            }
        }
    });
})();
</script>
@endsection
