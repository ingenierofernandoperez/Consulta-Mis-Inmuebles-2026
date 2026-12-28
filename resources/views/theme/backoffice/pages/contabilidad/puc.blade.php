@extends('theme.backoffice.layouts.admin')

@section('title', 'Plan Único de Cuentas (PUC) · Contabilidad')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.contabilidad.index') }}" style="color:black;">Contabilidad</a></li>
    <li class="breadcrumb-item active">PUC Colombia</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'account_tree',
        'title' => 'Plan Único de Cuentas (PUC Colombia · Decreto 2650 / NIIF)',
        'subtitle' => 'Catálogo contable preconfigurado para operación inmobiliaria, administración de arriendos, avalúos, impuestos y nómina Ley 2466/2025',
        'actions' => [
            ['url' => route('backoffice.contabilidad.entries'), 'label' => 'Ir a Libro Diario', 'icon' => 'menu_book', 'primary' => true],
        ],
    ])

    @include('theme.backoffice.pages.contabilidad.partials.subnav')

    {{-- Crear nueva cuenta PUC --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Agregar Cuenta Auxiliar al PUC</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.contabilidad.puc.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Código PUC *</label>
                        <input type="text" name="code" class="cmi-erp-inp browser-default" placeholder="Ej: 415540" required>
                    </div>
                    <div class="cmi-erp-field span-2">
                        <label>Nombre de la Cuenta *</label>
                        <input type="text" name="name" class="cmi-erp-inp browser-default" placeholder="Ej: Ingresos por Corretaje Industrial" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Clase Contable *</label>
                        <select name="account_class" class="cmi-erp-sel browser-default" required>
                            @foreach($classes as $num => $cl)
                                <option value="{{ $num }}">{{ $num }} · {{ $cl['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Naturaleza *</label>
                        <select name="nature" class="cmi-erp-sel browser-default" required>
                            <option value="debito">Débito (Activo, Gasto, Costo)</option>
                            <option value="credito">Crédito (Pasivo, Patrimonio, Ingreso)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Tipo Tributario</label>
                        <select name="tax_type" class="cmi-erp-sel browser-default">
                            <option value="">Ninguno</option>
                            <option value="iva">IVA</option>
                            <option value="retefuente">Retención en la Fuente</option>
                            <option value="reteica">ReteICA</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:12px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">save</i> Guardar Cuenta PUC</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filtro por clase y tabla PUC --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">list</i> Cuentas del PUC ({{ $accounts->count() }})</h6>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="{{ route('backoffice.contabilidad.puc') }}" class="cmi-erp-btn {{ !$selectedClass ? 'is-dark' : 'is-light' }} is-sm">Todas</a>
                @foreach($classes as $num => $cl)
                    <a href="{{ route('backoffice.contabilidad.puc', ['account_class' => $num]) }}" class="cmi-erp-btn {{ (int) $selectedClass === $num ? 'is-green' : 'is-light' }} is-sm">
                        {{ $num }} · {{ $cl['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre de la Cuenta</th>
                        <th>Clase</th>
                        <th>Naturaleza</th>
                        <th>Impuesto</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accounts as $acc)
                        <tr>
                            <td><strong style="font-family:monospace;">{{ $acc->code }}</strong></td>
                            <td>{{ $acc->name }}</td>
                            <td><span class="cmi-erp-badge is-slate">{{ $acc->classLabel() }}</span></td>
                            <td><span class="cmi-erp-badge is-{{ $acc->nature === 'debito' ? 'blue' : 'green' }}">{{ strtoupper($acc->nature) }}</span></td>
                            <td>{{ $acc->tax_type ? strtoupper($acc->tax_type) : '—' }}</td>
                            <td><span class="cmi-erp-badge is-{{ $acc->active === 'Si' ? 'green' : 'red' }}">{{ $acc->active === 'Si' ? 'Activa' : 'Inactiva' }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('backoffice.contabilidad.puc.toggle', $acc->id) }}">
                                    @csrf
                                    <button type="submit" class="cmi-erp-btn is-light is-sm">{{ $acc->active === 'Si' ? 'Desactivar' : 'Activar' }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
