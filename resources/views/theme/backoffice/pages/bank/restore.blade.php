@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera de Bancos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.bank.index') }}" style="color:black;">Bancos</a></li>
    <li class="breadcrumb-item active">Papelera</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'restore_from_trash',
        'title' => 'Papelera de Entidades Bancarias',
        'subtitle' => 'Restaura cualquier banco o billetera eliminada previamente.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.bank.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            @if($banks->isEmpty())
                <div style="text-align:center;padding:34px 16px;color:#64748b;">
                    <i class="material-icons" style="font-size:48px;color:#16a34a;">check_circle</i>
                    <h6 style="color:#0f172a;font-weight:800;">Sin entidades en papelera</h6>
                    <p>Todas las entidades bancarias están activas o disponibles en el catálogo principal.</p>
                </div>
            @else
                <table class="striped responsive-table black-text">
                    <thead>
                        <tr class="green-text">
                            <th>ID</th>
                            <th>Entidad</th>
                            <th>Tipo</th>
                            <th>Cód. ACH/PSE</th>
                            <th>Eliminado el</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($banks as $b)
                            <tr id="bank-row-{{ $b->id }}">
                                <td>{{ $b->id }}</td>
                                <td><strong>{{ $b->name }}</strong></td>
                                <td>{{ $b->entity_type ?: 'Banco' }}</td>
                                <td>{{ $b->code ?: '—' }}</td>
                                <td>{{ $b->deletedData() }}</td>
                                <td>
                                    <button type="button" class="btn-small green darken-2 white-text btnRestoreBank" data-id="{{ $b->id }}" style="border-radius:8px;text-transform:none;">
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
    $('.btnRestoreBank').on('click', function () {
        var id = $(this).data('id');
        $.post('/bank/' + id + '/restore_ajax', function (resp) {
            if (resp.success) {
                $('#bank-row-' + id).fadeOut(240);
                Swal.fire({ icon: 'success', title: 'Restaurada', text: resp.message, timer: 1600, showConfirmButton: false });
            }
        });
    });
});
</script>
@endsection
