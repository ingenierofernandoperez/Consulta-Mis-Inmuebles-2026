@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: ' . $meta['plural'])

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item active">{{ $meta['plural'] }}</li>
@endsection

@section('content')
@php $rp = $meta['route_prefix']; $cf = $meta['code_field']; @endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $meta['icon'],
        'title' => 'Gestión de ' . $meta['plural'],
        'subtitle' => 'Catálogo administrativo parametrizado de ' . mb_strtolower($meta['plural'], 'UTF-8') . '.',
        'actions' => [
            ['label' => 'Nuevo ' . $meta['singular'], 'url' => route("backoffice.{$rp}.create"), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Exportar CSV', 'url' => route("backoffice.{$rp}.export"), 'icon' => 'file_download'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <div style="overflow-x:auto;">
                <table class="striped" style="width:100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>{{ $meta['code_label'] }}</th>
                            <th>Estado</th>
                            <th style="text-align:right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $rec)
                            <tr>
                                <td>#{{ $rec->id }}</td>
                                <td><strong>{{ $rec->name }}</strong></td>
                                <td>{{ $rec->{$cf} ?? '—' }}</td>
                                <td>
                                    @if($rec->deleted_at)
                                        <span class="cmi-badge-red">Papelera</span>
                                    @elseif(($rec->active ?? 'Si') === 'Si')
                                        <span class="cmi-badge-green">Activo</span>
                                    @else
                                        <span class="cmi-badge-amber">Inactivo</span>
                                    @endif
                                </td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <a href="{{ route("backoffice.{$rp}.show", $rec->id) }}" class="btn-small green darken-2" style="color:#ffffff !important;"><i class="material-icons">visibility</i></a>
                                    <a href="{{ route("backoffice.{$rp}.edit", $rec->id) }}" class="btn-small blue darken-2" style="color:#ffffff !important;"><i class="material-icons">edit</i></a>
                                    @if($rec->deleted_at)
                                        <form method="POST" action="{{ route("backoffice.{$rp}.make_restore") }}" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $rec->id }}">
                                            <button type="submit" class="btn-small teal darken-2" style="color:#ffffff !important;"><i class="material-icons">restore</i></button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route("backoffice.{$rp}.destroy", $rec->id) }}" style="display:inline;" onsubmit="return confirm('¿Enviar registro a la papelera?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-small red darken-2" style="color:#ffffff !important;"><i class="material-icons">delete</i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;padding:24px;color:#64748b;">No hay registros en {{ $meta['plural'] }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
