@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera · Agenda de Visitas y Citas')

@section('breadcrumbs')
    <li><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li><a href="{{ route('backoffice.agenda.index') }}">Agenda de Visitas y Citas</a></li>
    <li class="active">Papelera</li>
@endsection

@section('content')
@include('theme.backoffice.layouts.includes.module-hero', [
    'icon' => 'restore_from_trash',
    'title' => 'Papelera de Visitas y Citas',
    'subtitle' => 'Restaura citas eliminadas o depúralas definitivamente del calendario.',
    'actions' => [
        ['label' => 'Volver al Calendario', 'url' => route('backoffice.agenda.index'), 'icon' => 'arrow_back', 'primary' => true],
    ],
])

<div class="card" style="border-radius:14px;border:1px solid #e2e8f0;">
    <div class="card-content">
        @if($appointments->isEmpty())
            <p style="text-align:center;color:#64748b;padding:24px 0;margin:0;">La papelera de citas está vacía.</p>
        @else
            <table class="striped responsive-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Fecha / Hora</th>
                        <th>Título</th>
                        <th>Contacto</th>
                        <th>Eliminada el</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $ap)
                        <tr>
                            <td><strong>{{ $ap->code ?: ('#' . $ap->id) }}</strong></td>
                            <td>{{ $ap->dateString() }} · {{ $ap->start_time }}</td>
                            <td>{{ $ap->title }}</td>
                            <td>{{ $ap->resolvedClientDisplay() }}</td>
                            <td>{{ optional($ap->deleted_at)->format('Y-m-d H:i') }}</td>
                            <td style="display:flex;gap:8px;flex-wrap:wrap;">
                                <form method="POST" action="{{ route('backoffice.agenda.make_restore', $ap->id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-small green darken-3 white-text">Restaurar</button>
                                </form>
                                <form method="POST" action="{{ route('backoffice.agenda.force_delete', $ap->id) }}" onsubmit="return confirm('¿Eliminar definitivamente esta cita?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small red darken-2 white-text">Eliminar Definitivo</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
