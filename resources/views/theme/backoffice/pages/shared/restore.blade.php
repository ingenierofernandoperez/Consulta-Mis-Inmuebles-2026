@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera y Restauración · ' . $moduleTitle)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route($indexRoute) }}" style="color:black;">{{ $moduleTitle }}</a></li>
    <li class="breadcrumb-item active">Papelera / Restaurar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'restore_from_trash',
        'title' => 'Papelera · ' . $moduleTitle,
        'subtitle' => 'Recupera registros eliminados con un clic. Se muestran ' . $items->count() . ' registro(s) en papelera.',
        'actions' => [
            ['label' => 'Volver a ' . $moduleTitle, 'url' => route($indexRoute), 'icon' => 'arrow_back', 'primary' => true],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="card-panel red lighten-5 red-text text-darken-4" style="border-radius:12px;border:1px solid #fecaca;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">error</i>{{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-content">
            @if($items->isEmpty())
                <div style="text-align:center;padding:38px 16px;">
                    <i class="material-icons" style="font-size:52px;color:#15803d;">check_circle_outline</i>
                    <h6 style="font-weight:800;color:#0f172a;margin:10px 0 6px;">La papelera de {{ $moduleTitle }} está vacía</h6>
                    <p style="color:#64748b;margin:0 0 18px;font-size:13.5px;">No hay registros eliminados pendientes de recuperación.</p>
                    <a href="{{ route($indexRoute) }}" class="btn green darken-3 white-text">
                        <i class="material-icons">arrow_back</i><span>Volver al listado</span>
                    </a>
                </div>
            @else
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                    <div style="font-size:13.5px;font-weight:700;color:#334155;">
                        Registros eliminados: <span style="background:#fef3c7;color:#92400e;padding:2px 9px;border-radius:999px;font-weight:800;">{{ $items->count() }}</span>
                    </div>
                    <form method="POST" action="{{ route($restorePostRoute) }}" id="formRestoreAll">
                        @csrf
                        <input type="hidden" name="restore_all" value="1">
                        <button type="submit" class="btn green darken-3 white-text">
                            <i class="material-icons">restore</i><span>Restaurar Todos ({{ $items->count() }})</span>
                        </button>
                    </form>
                </div>

                <div class="responsive-table">
                    <table id="cmiRestoreTable" class="display responsive nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Registro / Nombre</th>
                                <th>Detalle / Código</th>
                                <th>Eliminado el</th>
                                <th style="text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $row)
                                @php
                                    $label = $row->name
                                        ?? $row->title
                                        ?? $row->fullname
                                        ?? $row->city_name
                                        ?? $row->state_name
                                        ?? $row->country_name
                                        ?? $row->neighborhood_name
                                        ?? $row->inspection_name
                                        ?? $row->complex_name
                                        ?? $row->word
                                        ?? $row->question
                                        ?? $row->email
                                        ?? ('Registro #' . $row->id);
                                    $detail = $row->code
                                        ?? $row->slug
                                        ?? $row->description
                                        ?? $row->city_code
                                        ?? $row->state_code
                                        ?? $row->country_code
                                        ?? '—';
                                @endphp
                                <tr id="trashRow{{ $row->id }}">
                                    <td style="text-align:center;font-family:monospace;font-weight:800;">{{ $row->id }}</td>
                                    <td style="font-weight:700;color:#0f172a;">{{ \Illuminate\Support\Str::limit(strip_tags((string) $label), 80) }}</td>
                                    <td style="color:#475569;font-size:12.5px;">{{ \Illuminate\Support\Str::limit(strip_tags((string) $detail), 90) }}</td>
                                    <td style="text-align:center;font-size:12.5px;color:#64748b;">{{ $row->deleted_at ? $row->deleted_at->format('d/m/Y H:i') : '—' }}</td>
                                    <td style="text-align:center;">
                                        <button type="button" class="btn-small green darken-3 white-text btnRestoreSingle" data-id="{{ $row->id }}" data-name="{{ e($label) }}">
                                            <i class="material-icons">restore</i><span>Restaurar</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('foot')
<script src="{{ asset('libs/DataTables/datatables.js') }}"></script>
<script src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    if ($('#cmiRestoreTable').length) {
        $('#cmiRestoreTable').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            pageLength: 15,
            buttons: [
                { extend: 'pdfHtml5', className: 'dt-button', text: 'PDF' },
                { extend: 'excelHtml5', className: 'dt-button', text: 'Excel' },
                { extend: 'print', className: 'dt-button', text: 'Imprimir' },
                'pageLength'
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });
    }

    $(document).on('click', '.btnRestoreSingle', function () {
        var $btn = $(this);
        var id = $btn.data('id');
        var name = $btn.data('name');
        Swal.fire({
            title: '¿Restaurar registro?',
            text: name,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#15803d',
            confirmButtonText: 'Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(function (r) {
            if (r.isConfirmed || r.value) {
                $btn.prop('disabled', true);
                $.post("{{ route($restorePostRoute) }}", { id: id }, function (resp) {
                    if (resp && resp.success) {
                        $('#trashRow' + id).fadeOut(220, function () { $(this).remove(); });
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message || 'Restaurado correctamente', showConfirmButton: false, timer: 2200 });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: (resp && resp.message) ? resp.message : 'No se pudo restaurar' });
                        $btn.prop('disabled', false);
                    }
                }).fail(function () {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo conectar para restaurar el registro.' });
                    $btn.prop('disabled', false);
                });
            }
        });
    });
});
</script>
@endsection
