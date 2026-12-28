@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera de Mensajes y Consultas Web')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.index.index') }}" style="color:#0f172a;">Mensajes y Consultas Web</a></li>
    <li class="breadcrumb-item active">Restaurar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'restore_from_trash',
        'title' => 'Papelera de Mensajes y Consultas Web',
        'subtitle' => 'Recupera contactos eliminados cuando lo necesites.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.index.index'), 'icon' => 'arrow_back', 'primary' => true],
        ],
    ])

    <div class="card">
        <div class="card-content">
            @if(($records ?? collect())->isNotEmpty())
                <div style="overflow-x:auto;">
                    <table class="striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Remitente</th>
                                <th>Correo / Teléfono</th>
                                <th>Eliminado</th>
                                <th style="text-align:right;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $rec)
                                <tr>
                                    <td>#{{ $rec->id }}</td>
                                    <td>{{ optional($rec->type_form)->name ?: 'Formulario Web' }}</td>
                                    <td><strong>{{ $rec->name }}</strong></td>
                                    <td>{{ $rec->email }} {{ $rec->phone ? ('· ' . $rec->phone) : '' }}</td>
                                    <td>{{ optional($rec->deleted_at)->format('d/m/Y H:i') }}</td>
                                    <td style="text-align:right;">
                                        <form method="POST" action="{{ route('backoffice.index.make_restore', $rec->id) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-small green darken-2" style="color:#ffffff !important;">
                                                <i class="material-icons left">restore</i>Restaurar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="cmi-muted" style="text-align:center;padding:24px 0;">No hay mensajes en la papelera.</p>
            @endif
        </div>
    </div>
</div>
@endsection
