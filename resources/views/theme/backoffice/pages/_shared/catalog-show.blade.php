@extends('theme.backoffice.layouts.admin')

@section('title', $meta['singular'] . ': ' . ($record->name ?: '#' . $record->id))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.' . $meta['route_prefix'] . '.index') }}" style="color:#0f172a;">{{ $meta['plural'] }}</a></li>
    <li class="breadcrumb-item active">#{{ $record->id }}</li>
@endsection

@section('content')
@php $rp = $meta['route_prefix']; $cf = $meta['code_field']; @endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $meta['icon'],
        'title' => ($record->name ?: $meta['singular']) . ' · #' . $record->id,
        'subtitle' => 'Detalle del catálogo ' . $meta['plural'] . '.',
        'actions' => [
            ['label' => 'Editar', 'url' => route("backoffice.{$rp}.edit", $record->id), 'icon' => 'edit', 'primary' => true],
            ['label' => 'Volver al Listado', 'url' => route("backoffice.{$rp}.index"), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <table class="cmi-kv-table">
                <tr><th>ID</th><td>#{{ $record->id }}</td></tr>
                <tr><th>Nombre</th><td><strong>{{ $record->name ?: '—' }}</strong></td></tr>
                <tr><th>{{ $meta['code_label'] }}</th><td>{{ $record->{$cf} ?? '—' }}</td></tr>
                <tr>
                    <th>Estado</th>
                    <td>
                        @if($record->deleted_at)
                            <span class="cmi-badge-red">Papelera</span>
                        @elseif(($record->active ?? 'Si') === 'Si')
                            <span class="cmi-badge-green">Activo</span>
                        @else
                            <span class="cmi-badge-amber">Inactivo</span>
                        @endif
                    </td>
                </tr>
                <tr><th>Registrado</th><td>{{ optional($record->created_at)->format('d/m/Y H:i') ?: '—' }}</td></tr>
                <tr><th>Actualizado</th><td>{{ optional($record->updated_at)->format('d/m/Y H:i') ?: '—' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
