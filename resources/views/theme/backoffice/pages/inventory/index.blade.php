@extends('theme.backoffice.layouts.admin')

@section('title', 'Actas Dinámicas de Inventario de Inmuebles')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .inv-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .inv-pill-btn {
            border: 1px solid #cbd5e1; background: #fff; color: #334155;
            padding: 7px 14px; border-radius: 999px; font-size: 12.2px; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all .15s;
        }
        .inv-pill-btn:hover { border-color: #15803d; color: #15803d; }
        .inv-pill-btn.active { background: #14532d; border-color: #14532d; color: #fff; box-shadow: 0 4px 12px rgba(20,83,45,.22); }
        .inv-pill-btn.trash.active { background: #991b1b; border-color: #991b1b; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Inventarios de Inmuebles</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment_turned_in',
        'title' => 'Actas Dinámicas de Inventario de Inmuebles',
        'subtitle' => 'Formato oficial Consulta Mis Inmuebles S.A.S. · Entrega Inicial vs. Restitución Final · Servicios Públicos (Ley 820/2003 Art. 15) · Firmas Electrónicas (Ley 527/1999)',
        'actions' => [
            ['label' => 'Nueva Acta de Inventario', 'url' => route('backoffice.inventory.create'), 'icon' => 'add_circle', 'primary' => true],
            ['label' => 'Central de Firmas', 'url' => route('backoffice.juridica.firmas.index'), 'icon' => 'border_color'],
            ['label' => 'Contrataciones', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'gavel'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="cmi-kpi-grid" style="margin-bottom:18px;">
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#dcfce7;color:#15803d;"><i class="material-icons">assignment_turned_in</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['total'] }}</div>
                <div class="cmi-kpi-lbl">Actas Registradas</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#fef3c7;color:#b45309;"><i class="material-icons">border_color</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['en_firma'] }}</div>
                <div class="cmi-kpi-lbl">En Firma Electrónica</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#d1fae5;color:#047857;"><i class="material-icons">verified_user</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['firmados'] }}</div>
                <div class="cmi-kpi-lbl">Firmadas / Cerradas</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#ede9fe;color:#6d28d9;"><i class="material-icons">assignment_return</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['restitucion'] }}</div>
                <div class="cmi-kpi-lbl">En Restitución Final</div>
            </div>
        </div>
    </div>

    <div class="inv-pills" id="invStatusFilters">
        <button type="button" class="inv-pill-btn active" data-status="all" data-trashed="0">
            <i class="material-icons" style="font-size:15px;">list</i> Todos ({{ $stats['total'] }})
        </button>
        @foreach($statusMeta as $stKey => $st)
            <button type="button" class="inv-pill-btn" data-status="{{ $stKey }}" data-trashed="0">
                <i class="material-icons" style="font-size:15px;">{{ $st['icon'] }}</i> {{ $st['label'] }}
            </button>
        @endforeach
        <button type="button" class="inv-pill-btn trash" data-status="all" data-trashed="1">
            <i class="material-icons" style="font-size:15px;">delete_outline</i> Papelera ({{ $stats['trashed'] }})
        </button>
    </div>

    <div class="cmi-table-card">
        <div class="cmi-table-wrap">
            <table id="inventoryTable" class="display responsive nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Código</th>
                        <th>Inmueble / Acta</th>
                        <th>Partes</th>
                        <th>Fechas</th>
                        <th>Resumen / Novedades</th>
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

    var currentStatus = 'all';
    var currentTrashed = '0';

    var cfg = window.cmiDataTableConfig ? window.cmiDataTableConfig({
        reportTitle: 'Actas Dinámicas de Inventario de Inmuebles',
        reportSubtitle: 'Consulta Mis Inmuebles S.A.S. · Control de Entrega Inicial y Restitución Final',
        exportColumns: [0, 1, 2, 3, 4, 5, 6],
        pageLength: 15,
        ajax: {
            url: "{{ route('backoffice.inventory.index') }}",
            data: function (d) {
                d.status = currentStatus;
                d.trashed = currentTrashed;
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code_col', name: 'code' },
            { data: 'property_col', name: 'name' },
            { data: 'parties_col', name: 'parties_json', orderable: false },
            { data: 'dates_col', name: 'initial_date' },
            { data: 'summary_col', name: 'spaces_json', orderable: false, searchable: false },
            { data: 'status_col', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    }) : {
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('backoffice.inventory.index') }}",
            data: function (d) { d.status = currentStatus; d.trashed = currentTrashed; }
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code_col' },
            { data: 'property_col' },
            { data: 'parties_col', orderable: false },
            { data: 'dates_col' },
            { data: 'summary_col', orderable: false, searchable: false },
            { data: 'status_col' },
            { data: 'action', orderable: false, searchable: false }
        ]
    };

    var table = $('#inventoryTable').DataTable(cfg);

    $('#invStatusFilters').on('click', '.inv-pill-btn', function () {
        $('#invStatusFilters .inv-pill-btn').removeClass('active');
        $(this).addClass('active');
        currentStatus = $(this).data('status');
        currentTrashed = String($(this).data('trashed'));
        table.ajax.reload();
    });

    $(document).on('click', '.btnDeleteInventory', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        Swal.fire({
            title: '¿Enviar acta a la papelera?',
            text: name,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            confirmButtonText: 'Sí, enviar a papelera',
            cancelButtonText: 'Cancelar'
        }).then(function (r) {
            if (r.isConfirmed || r.value) {
                $.ajax({
                    url: "{{ url('inventory') }}/" + id,
                    type: 'DELETE',
                    success: function (resp) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message || 'Enviado a papelera', showConfirmButton: false, timer: 2200 });
                        table.ajax.reload(null, false);
                    }
                });
            }
        });
    });

    $(document).on('click', '.btnRestoreInventory', function () {
        var id = $(this).data('id');
        $.post("{{ url('inventory') }}/" + id + "/restore_ajax", {}, function (resp) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message || 'Restaurado', showConfirmButton: false, timer: 2200 });
            table.ajax.reload(null, false);
        });
    });
});
</script>
@endsection
