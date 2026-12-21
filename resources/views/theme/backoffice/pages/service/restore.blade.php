@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera de Servicios')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" style="color:black;">Servicios</a></li>
    <li class="breadcrumb-item active">Papelera</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'restore_from_trash',
        'title' => 'Papelera de Servicios Eliminados',
        'subtitle' => 'Restaura cualquier servicio eliminado temporalmente con 1 clic.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.service.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            @if($services->isEmpty())
                <div style="text-align:center;padding:36px 16px;color:#64748b;">
                    <i class="material-icons" style="font-size:48px;color:#16a34a;">check_circle</i>
                    <h6 style="color:#0f172a;font-weight:800;">La papelera está vacía</h6>
                    <p>No hay servicios eliminados pendientes por restaurar.</p>
                </div>
            @else
                <table class="striped responsive-table black-text">
                    <thead>
                        <tr class="green-text">
                            <th>ID</th>
                            <th>Servicio</th>
                            <th>Categoría</th>
                            <th>Eliminado el</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $srv)
                            <tr id="row-{{ $srv->id }}">
                                <td>{{ $srv->id }}</td>
                                <td><strong>{{ $srv->name }}</strong></td>
                                <td>{{ optional($srv->type_service)->name ?: 'General' }}</td>
                                <td>{{ $srv->deletedData() }}</td>
                                <td>
                                    <button type="button" class="btn-small green darken-2 white-text btnRestoreSrv" data-id="{{ $srv->id }}" style="border-radius:8px;text-transform:none;">
                                        <i class="material-icons left">restore</i>Restaurar
                                    </button>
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

@section('foot')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    $('.btnRestoreSrv').on('click', function () {
        var id = $(this).data('id');
        $.post('/service/' + id + '/restore_ajax', function (resp) {
            if (resp.success) {
                $('#row-' + id).fadeOut(250);
                Swal.fire({ icon: 'success', title: 'Restaurado', text: resp.message, timer: 1600, showConfirmButton: false });
            }
        });
    });
});
</script>
@endsection
