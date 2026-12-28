@extends('theme.backoffice.layouts.admin')

@section('title', 'Activos TI, Licencias, Dominios y SSL · Sistemas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Activos TI y Licencias</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'devices',
        'title' => 'Inventario Tecnológico (CMDB): Equipos, Licencias, Dominios y SSL',
        'subtitle' => 'Control de activos TI con código de barras Code 128, responsables asignados, costos anuales y alertas de vencimiento',
        'actions' => [
            ['url' => route('backoffice.sistemas.index'), 'label' => 'Panel Sistemas', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Registrar Activo Tecnológico o Licencia</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.sistemas.assets.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Tipo de Activo *</label>
                        <select name="asset_type" class="cmi-erp-sel browser-default" required>
                            <option value="hardware">Hardware / Equipo de Cómputo</option>
                            <option value="software_licencia">Software / Licencia SaaS</option>
                            <option value="dominio_ssl">Dominio / Certificado SSL</option>
                            <option value="hosting_servidor">Hosting / Servidor Cloud</option>
                            <option value="api_integracion">API / Integración Externa</option>
                            <option value="correo_corporativo">Correo Corporativo</option>
                            <option value="red_seguridad">Red / Seguridad / Cámara</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field span-2">
                        <label>Nombre del Activo / Servicio *</label>
                        <input type="text" name="name" class="cmi-erp-inp browser-default" placeholder="Ej: Portátil Gerencia HP ProBook / Licencia Microsoft 365..." required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Marca / Modelo / Versión</label>
                        <input type="text" name="brand_model" class="cmi-erp-inp browser-default">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Serial / ID Cuenta</label>
                        <input type="text" name="serial_or_key" class="cmi-erp-inp browser-default">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Responsable Asignado</label>
                        <select name="assigned_user_id" class="cmi-erp-sel browser-default">
                            <option value="">General / Sin asignar</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Proveedor</label>
                        <input type="text" name="provider_name" class="cmi-erp-inp browser-default" placeholder="Hostinger, Google, Microsoft...">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Compra</label>
                        <input type="date" name="purchase_date" class="cmi-erp-inp browser-default">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Renovación / Garantía</label>
                        <input type="date" name="renewal_date" class="cmi-erp-inp browser-default">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Costo Anual (COP)</label>
                        <input type="number" step="100" name="annual_cost" class="cmi-erp-inp browser-default" value="0">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Estado *</label>
                        <select name="status" class="cmi-erp-sel browser-default" required>
                            <option value="activo">Activo</option>
                            <option value="mantenimiento">En Mantenimiento</option>
                            <option value="por_vencer">Por Renovar</option>
                            <option value="baja">Dado de Baja</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Notas Técnicas</label>
                        <textarea name="notes" class="cmi-erp-txt browser-default" rows="2"></textarea>
                    </div>
                </div>
                <div style="margin-top:12px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">save</i> Guardar Activo TI</button>
                </div>
            </form>
        </div>
    </div>

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">inventory_2</i> Inventario de Activos TI ({{ $assets->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead><tr><th>Código / Barcode</th><th>Activo / Tipo</th><th>Responsable / Proveedor</th><th>Renovación / Costo</th><th>Estado</th><th>Acción</th></tr></thead>
                <tbody>
                    @foreach($assets as $as)
                        <tr>
                            <td>
                                <strong>{{ $as->code }}</strong>
                                @if(!empty($as->barcode) && is_file(public_path('images/sistemas/barcodes/' . $as->barcode)))
                                    <div style="margin-top:4px;"><img src="{{ asset('images/sistemas/barcodes/' . $as->barcode) }}" style="max-width:120px;height:auto;" alt="{{ $as->code }}"></div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $as->name }}</strong>
                                <div style="font-size:0.74rem;color:#64748b;">{{ strtoupper(str_replace('_', ' ', $as->asset_type)) }} {{ $as->brand_model ? ('· ' . $as->brand_model) : '' }}</div>
                            </td>
                            <td>
                                {{ optional($as->assignedUser)->fullname ?: 'Infraestructura General' }}
                                <div style="font-size:0.74rem;color:#64748b;">{{ $as->provider_name ?: '—' }}</div>
                            </td>
                            <td>
                                {{ optional($as->renewal_date)->format('d/m/Y') ?: 'Sin fecha' }}
                                <div style="font-size:0.74rem;color:#15803d;font-weight:700;">${{ number_format($as->annual_cost, 0, ',', '.') }}/año</div>
                            </td>
                            <td><span class="cmi-erp-badge is-{{ $as->status === 'activo' ? 'green' : ($as->status === 'baja' ? 'red' : 'amber') }}">{{ strtoupper($as->status) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('backoffice.sistemas.assets.destroy', $as->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cmi-erp-btn is-red is-sm" onclick="return confirm('¿Eliminar activo {{ $as->code }}?')"><i class="material-icons">delete</i></button>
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
