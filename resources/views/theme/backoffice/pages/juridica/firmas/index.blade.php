@extends('theme.backoffice.layouts.admin')

@section('title', 'Central de Firmas Electrónicas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .sig-filters { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; align-items:center; }
        .sig-pill {
            border:1px solid #cbd5e1; background:#fff; color:#334155;
            padding:6px 13px; border-radius:999px; font-size:12px; font-weight:800;
            cursor:pointer; display:inline-flex; align-items:center; gap:5px; transition:all .15s;
        }
        .sig-pill:hover { border-color:#15803d; color:#15803d; }
        .sig-pill.active { background:#14532d; border-color:#14532d; color:#fff; box-shadow:0 4px 12px rgba(20,83,45,.22); }
        .sig-pill.trash.active { background:#991b1b; border-color:#991b1b; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Jurídica · Firmas Electrónicas</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'border_color',
        'title' => 'Central de Firmas Electrónicas y Evidencia Forense',
        'subtitle' => 'Plena validez jurídica en Colombia: Ley 527 de 1999 · Decreto 2364 de 2012 · CGP Arts. 243, 244 y 247 · Ley 1581 de 2012 · Sello SHA-256 + OTP + QR.',
        'actions' => [
            ['label' => 'Nuevo Sobre de Firma', 'url' => route('backoffice.juridica.firmas.create'), 'icon' => 'add_circle', 'primary' => true],
            ['label' => 'Contrataciones', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'gavel'],
            ['label' => 'Inventarios', 'url' => route('backoffice.inventory.index'), 'icon' => 'assignment_turned_in'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="cmi-kpi-grid" style="margin-bottom:18px;">
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#dcfce7;color:#15803d;"><i class="material-icons">folder_shared</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['total'] }}</div>
                <div class="cmi-kpi-lbl">Sobres Creados</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#fef3c7;color:#b45309;"><i class="material-icons">hourglass_empty</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['pendientes'] }}</div>
                <div class="cmi-kpi-lbl">En Curso / Pendientes</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#d1fae5;color:#047857;"><i class="material-icons">verified_user</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['completados'] }}</div>
                <div class="cmi-kpi-lbl">Sellados y Completados</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="material-icons">border_color</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['firmantes_ok'] }}</div>
                <div class="cmi-kpi-lbl">Firmas Recolectadas</div>
            </div>
        </div>
    </div>

    <div class="sig-filters" id="sigStatusFilter">
        <button type="button" class="sig-pill active" data-status="all" data-trashed="0">Todos ({{ $stats['total'] }})</button>
        @foreach($statusMeta as $sk => $sm)
            <button type="button" class="sig-pill" data-status="{{ $sk }}" data-trashed="0">{{ $sm['label'] }}</button>
        @endforeach
        <button type="button" class="sig-pill trash" data-status="all" data-trashed="1">Papelera ({{ $stats['trashed'] }})</button>

        <select id="sigDocTypeSelect" class="browser-default" style="margin-left:auto;width:auto;min-width:190px;border:1px solid #cbd5e1;border-radius:999px;padding:5px 12px;font-size:12px;font-weight:700;height:auto;">
            <option value="all">Todos los módulos origen</option>
            @foreach($docTypes as $dk => $dm)
                <option value="{{ $dk }}">{{ $dm['label'] }}</option>
            @endforeach
        </select>
    </div>

    <div class="cmi-table-card">
        <div class="cmi-table-wrap">
            <table id="signaturesTable" class="display responsive nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Radicado / Origen</th>
                        <th>Documento y Huella SHA-256</th>
                        <th>Avance de Firmas</th>
                        <th>Fechas</th>
                        <th>Estado</th>
                        <th class="no-export" style="text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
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

    var curStatus = 'all';
    var curTrashed = '0';
    var curDocType = 'all';

    var cfg = window.cmiDataTableConfig ? window.cmiDataTableConfig({
        reportTitle: 'Central de Firmas Electrónicas y Evidencia Forense',
        reportSubtitle: 'Consulta Mis Inmuebles S.A.S. · Ley 527 de 1999 y Decreto 2364 de 2012',
        exportColumns: [0, 1, 2, 3, 4, 5],
        pageLength: 15,
        ajax: {
            url: "{{ route('backoffice.juridica.firmas.index') }}",
            data: function (d) {
                d.status = curStatus;
                d.trashed = curTrashed;
                d.document_type = curDocType;
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code_col', name: 'code' },
            { data: 'title_col', name: 'title' },
            { data: 'progress_col', orderable: false, searchable: false },
            { data: 'dates_col', name: 'created_at' },
            { data: 'status_col', name: 'status' },
            { data: 'action', orderable: false, searchable: false }
        ]
    }) : {
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('backoffice.juridica.firmas.index') }}",
            data: function (d) { d.status = curStatus; d.trashed = curTrashed; d.document_type = curDocType; }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code_col' },
            { data: 'title_col' },
            { data: 'progress_col', orderable: false, searchable: false },
            { data: 'dates_col' },
            { data: 'status_col' },
            { data: 'action', orderable: false, searchable: false }
        ]
    };

    var table = $('#signaturesTable').DataTable(cfg);

    $('#sigStatusFilter').on('click', '.sig-pill', function () {
        $('#sigStatusFilter .sig-pill').removeClass('active');
        $(this).addClass('active');
        curStatus = $(this).data('status');
        curTrashed = String($(this).data('trashed'));
        table.ajax.reload();
    });

    $('#sigDocTypeSelect').on('change', function () {
        curDocType = $(this).val();
        table.ajax.reload();
    });

    $(document).on('click', '.btnDeleteEnvelope', function () {
        var id = $(this).data('id');
        var code = $(this).data('code');
        Swal.fire({
            title: '¿Enviar sobre ' + code + ' a papelera?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function (r) {
            if (r.isConfirmed || r.value) {
                $.ajax({
                    url: "{{ url('juridica/firmas') }}/" + id,
                    type: 'DELETE',
                    success: function (resp) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                        table.ajax.reload(null, false);
                    }
                });
            }
        });
    });

    $(document).on('click', '.btnRestoreEnvelope', function () {
        var id = $(this).data('id');
        $.post("{{ url('juridica/firmas') }}/" + id + "/restore_ajax", {}, function (resp) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
            table.ajax.reload(null, false);
        });
    });
});
</script>
@endsection
