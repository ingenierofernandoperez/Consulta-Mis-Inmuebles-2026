@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Arrendamiento · ' . ($lease->code_lease ?: ('#' . $lease->id)))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Gerencia</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.lease.index') }}" class="black-text">Arrendamientos</a></li>
    <li class="breadcrumb-item active">{{ $lease->code_lease ?: ('#' . $lease->id) }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.edit', $lease) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.export') }}">Exportar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.restore') }}">Restaurar</a></li>
@endsection

@section('content')
@php
    $resolveNames = function ($raw) {
        $ids = \App\Models\Lease::extractUserIds($raw);
        if (empty($ids)) {
            return '—';
        }
        $names = \App\Models\User::withTrashed()->whereIn('id', $ids)->pluck('fullname')->filter()->all();
        return !empty($names) ? implode(', ', $names) : '—';
    };
    $prop = $lease->property;
@endphp
<div class="section users-view cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'vpn_key',
        'title' => 'Arrendamiento ' . ($lease->code_lease ?: ('#' . $lease->id)),
        'subtitle' => ($prop ? ('Inmueble ' . $prop->code . ' · ') : '') . 'Canon $' . number_format((float) ($lease->canon ?? 0), 0, ',', '.'),
        'actions' => [
            ['url' => route('backoffice.lease.edit', $lease), 'label' => 'Editar', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.lease.index'), 'label' => 'Volver al Listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <h6 class="green-text" style="font-weight:800;margin-bottom:14px;">
                <i class="material-icons" style="vertical-align:middle;">assignment</i> Información del Arrendamiento
            </h6>
            <table class="striped responsive-table">
                <tbody class="black-text">
                    <tr><td style="width:240px;"><strong>ID / Código:</strong></td><td>#{{ $lease->id }} · <strong>{{ $lease->code_lease ?: ('CMI-ARR-' . $lease->id) }}</strong></td></tr>
                    <tr>
                        <td><strong>Inmueble Asociado:</strong></td>
                        <td>
                            @if($prop)
                                <a href="{{ route('backoffice.property.show', $prop) }}" target="_blank" style="font-weight:700;color:#15803d;">
                                    {{ $prop->code }} — {{ $prop->title ?: ($prop->address ?? 'Ver ficha') }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr><td><strong>Período:</strong></td><td>{{ optional($lease->type_period)->name ?: '—' }}</td></tr>
                    <tr><td><strong>Fecha Inicio / Final:</strong></td><td>{{ $lease->dateIniData() }} — {{ $lease->dateEndData() }}</td></tr>
                    <tr><td><strong>Canon Mensual:</strong></td><td><strong>${{ number_format((float) ($lease->canon ?? 0), 0, ',', '.') }}</strong></td></tr>
                    <tr><td><strong>Amoblado / Activo:</strong></td><td>Amoblado: {{ $lease->furnished ?: 'No' }} · Estado: <strong>{{ $lease->active ?: 'Si' }}</strong></td></tr>
                    <tr><td><strong>Propietario(s):</strong></td><td>{{ $resolveNames($lease->owners ?? ($lease->owner_id ?? null)) }}</td></tr>
                    <tr><td><strong>Arrendatario(s):</strong></td><td>{{ $resolveNames($lease->tenants ?? ($lease->tenant_id ?? null)) }}</td></tr>
                    <tr><td><strong>Deudor(es) Solidario(s):</strong></td><td>{{ $resolveNames($lease->debtors ?? ($lease->debtor_id ?? null)) }}</td></tr>
                    <tr><td><strong>Agente(s):</strong></td><td>{{ $resolveNames($lease->agents ?? ($lease->agent_id ?? null)) }}</td></tr>
                    <tr><td><strong>Referido(s):</strong></td><td>{{ $resolveNames($lease->referers ?? ($lease->referer_id ?? null)) }}</td></tr>
                    <tr><td><strong>Descripción / Observaciones:</strong></td><td>{!! $lease->description ?: '<span style="color:#94a3b8;">Sin observaciones</span>' !!}</td></tr>
                    <tr><td><strong>Registrado / Actualizado:</strong></td><td>{{ $lease->created_at }} / {{ $lease->updated_at }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
