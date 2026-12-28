@extends('theme.backoffice.layouts.admin')

@section('title', 'Contrato #' . $contract->id)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.contract.index') }}" style="color:#0f172a;">Contratos</a></li>
    <li class="breadcrumb-item active">#{{ $contract->id }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment',
        'title' => ($contract->name ?: 'Contrato') . ' · #' . $contract->id,
        'subtitle' => 'Ficha detallada del contrato inmobiliario y las partes vinculadas.',
        'actions' => [
            ['label' => 'Editar Contrato', 'url' => route('backoffice.contract.edit', $contract->id), 'icon' => 'edit', 'primary' => true],
            ['label' => 'Contrataciones Jurídicas', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'gavel'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.contract.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div>
                        <h6>Estado y Vigencia</h6>
                        <p>Control de fechas y estado actual del registro.</p>
                    </div>
                </div>
                <div style="margin-bottom:14px;">
                    @if($contract->deleted_at)
                        <span class="cmi-badge-red">En Papelera</span>
                    @elseif(($contract->active ?? 'Si') === 'Si')
                        <span class="cmi-badge-green">Activo</span>
                    @else
                        <span class="cmi-badge-amber">Inactivo</span>
                    @endif
                    @if($contract->symbol)
                        <span class="cmi-badge-blue">{{ $contract->symbol }}</span>
                    @endif
                </div>
                <table class="cmi-kv-table">
                    <tr><th>ID</th><td>#{{ $contract->id }}</td></tr>
                    <tr><th>Fecha Inicio</th><td>{{ $contract->date_ini ?: 'No registrada' }}</td></tr>
                    <tr><th>Fecha Fin</th><td>{{ $contract->date_end ?: 'No registrada' }}</td></tr>
                    <tr><th>Registrado</th><td>{{ $contract->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $contract->updatedData() }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">people</i>
                    <div>
                        <h6>Inmueble y Partes del Contrato</h6>
                        <p>Vínculos directos con el inmueble y los usuarios registrados.</p>
                    </div>
                </div>
                <table class="cmi-kv-table">
                    <tr><th>Nombre / Referencia</th><td><strong>{{ $contract->name ?: 'Contrato #' . $contract->id }}</strong></td></tr>
                    <tr>
                        <th>Inmueble</th>
                        <td>
                            @if($property)
                                <a href="{{ route('backoffice.property.show', $property) }}" style="color:#14532d;font-weight:700;">[Cód. {{ $property->code }}] {{ $property->title }}</a>
                            @else
                                <span class="cmi-muted">Sin inmueble asignado</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Propietario</th>
                        <td>@if($owner)<a href="{{ route('backoffice.user.show', $owner) }}" style="color:#14532d;font-weight:700;">{{ $owner->fullname }}</a>@else <span class="cmi-muted">—</span> @endif</td>
                    </tr>
                    <tr>
                        <th>Agente Responsable</th>
                        <td>@if($agent)<a href="{{ route('backoffice.user.show', $agent) }}" style="color:#14532d;font-weight:700;">{{ $agent->fullname }}</a>@else <span class="cmi-muted">—</span> @endif</td>
                    </tr>
                    <tr>
                        <th>Arrendatario / Comprador</th>
                        <td>@if($tenant)<a href="{{ route('backoffice.user.show', $tenant) }}" style="color:#14532d;font-weight:700;">{{ $tenant->fullname }}</a>@else <span class="cmi-muted">—</span> @endif</td>
                    </tr>
                    <tr>
                        <th>Codeudor</th>
                        <td>@if($debtor)<a href="{{ route('backoffice.user.show', $debtor) }}" style="color:#14532d;font-weight:700;">{{ $debtor->fullname }}</a>@else <span class="cmi-muted">—</span> @endif</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
