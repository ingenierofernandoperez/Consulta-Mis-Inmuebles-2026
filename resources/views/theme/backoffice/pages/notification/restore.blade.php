@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera de Notificaciones')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.notification.index') }}" style="color:black;">Notificaciones</a></li>
    <li class="breadcrumb-item active">Papelera</li>
@endsection

@section('content')
<div class="section">
    <div class="card" style="border-radius: 12px; border: 1px solid #edf2f7;">
        <div style="padding: 18px 22px; border-bottom: 1px solid #edf2f7; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div>
                <h5 style="margin: 0; font-weight: 700; color: #0f172a; font-size: 1.2rem;">
                    <i class="material-icons left orange-text">restore_from_trash</i>Notificaciones Eliminadas
                </h5>
            </div>
            <a href="{{ route('backoffice.notification.index') }}" class="btn waves-effect waves-light white black-text" style="border: 1px solid #cbd5e1; box-shadow: none; text-transform: none; border-radius: 8px;">
                <i class="material-icons left">arrow_back</i>Volver al listado
            </a>
        </div>
        <div class="card-content">
            @if($notifications->isEmpty())
                <div class="center-align" style="padding: 36px 10px; color: #64748b;">
                    <i class="material-icons" style="font-size: 48px; color: #cbd5e1;">delete_outline</i>
                    <p>La papelera está vacía.</p>
                </div>
            @else
                <table class="striped responsive-table" style="color: #1e293b;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Título</th>
                            <th>Destinatarios</th>
                            <th>Eliminada el</th>
                            <th class="center-align">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $item)
                            <tr>
                                <td><strong>{{ $item->id }}</strong></td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->recipients_count }} usuario(s)</td>
                                <td>{{ $item->deleted_at ? $item->deleted_at->format('d/m/Y H:i') : '' }}</td>
                                <td class="center-align">
                                    <form action="{{ route('backoffice.notification.make_restore', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-small waves-effect waves-light" style="background: #6EB04F; text-transform: none; border-radius: 8px;">
                                            <i class="material-icons left">restore</i>Restaurar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
