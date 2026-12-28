@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Agencias')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item active">Agencias</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.create') }}">Nueva Agencia</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.import') }}">Importar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.export') }}">Exportar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="javascript:window.print()">Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.restore') }}">Papelera / Restaurar</a></li>
@endsection

@section('content')
@php
    $actCnt = (int) ($activeCount ?? 0);
    $inaCnt = (int) ($inactiveCount ?? 0);
    $trCnt  = (int) ($trashedCount ?? 0);
    $curStatus = $initialStatus ?? 'active';
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'business',
        'title' => 'Agencias e Información Institucional (Nosotros)',
        'subtitle' => 'Administra datos corporativos, sedes, cuentas bancarias, logotipos, RUT y mapas.',
        'actions' => [
            ['label' => 'Nueva Agencia', 'url' => route('backoffice.agency.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Exportar Excel', 'url' => route('backoffice.agency.export'), 'icon' => 'file_download'],
            ['label' => 'Importar', 'url' => route('backoffice.agency.import'), 'icon' => 'file_upload'],
            ['label' => 'Ver Nosotros', 'url' => route('frontoffice.nosotros.index'), 'icon' => 'public', 'blank' => true],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">verified</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $actCnt }}</div>
                <div class="cmi-kpi-lbl">Agencias Activas</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">pause_circle_outline</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $inaCnt }}</div>
                <div class="cmi-kpi-lbl">Inactivas</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-red"><i class="material-icons">delete_outline</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $trCnt }}</div>
                <div class="cmi-kpi-lbl">En Papelera</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">apartment</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $actCnt + $inaCnt }}</div>
                <div class="cmi-kpi-lbl">Total Registradas</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-pills" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                <button type="button" class="cmi-pill-btn {{ $curStatus === 'active' ? 'is-active' : '' }}" data-ag-status="active">Activas ({{ $actCnt }})</button>
                <button type="button" class="cmi-pill-btn {{ $curStatus === 'inactive' ? 'is-active' : '' }}" data-ag-status="inactive">Inactivas ({{ $inaCnt }})</button>
                <button type="button" class="cmi-pill-btn {{ $curStatus === 'trashed' ? 'is-active' : '' }}" data-ag-status="trashed">Papelera ({{ $trCnt }})</button>
                <button type="button" class="cmi-pill-btn {{ $curStatus === 'all' ? 'is-active' : '' }}" data-ag-status="all">Todas</button>
            </div>

            <div class="responsive-table" style="overflow-x:auto;">
                <table id="agencies" class="display black-text" style="width:100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Agencia / Sede</th>
                            <th>NIT</th>
                            <th>Contacto / Correo</th>
                            <th>RUT</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $(function() {
        var currentStatus = @json($curStatus);

        var table = $('#agencies').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            pageLength: 15,
            order: [[0, 'desc']],
            dom: 'Bfrtip',
            ajax: {
                url: "{{ route('backoffice.agency.index') }}",
                data: function(d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'id', name: 'id', className: 'dt-center' },
                { data: 'logo_html', name: 'short_logo', orderable: false, searchable: false, className: 'dt-center' },
                { data: 'agency_info', name: 'name' },
                { data: 'nit', name: 'nit' },
                { data: 'contact_html', name: 'email' },
                { data: 'rut_html', name: 'rut', orderable: false, searchable: false, className: 'dt-center' },
                { data: 'status_badge', name: 'active', orderable: false, searchable: false, className: 'dt-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'dt-center' }
            ],
            buttons: [
                {
                    text: '<i class="material-icons">add_circle_outline</i> Nueva Agencia',
                    className: 'cmi-dt-btn-create',
                    action: function() { window.location = "{{ route('backoffice.agency.create') }}"; }
                },
                { extend: 'pdfHtml5', text: 'PDF', exportOptions: { columns: [0, 2, 3, 4, 6] } },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 2, 3, 4, 6] } },
                { extend: 'csvHtml5', text: 'CSV', exportOptions: { columns: [0, 2, 3, 4, 6] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 2, 3, 4, 6] } },
                { extend: 'copyHtml5', text: 'Copiar', exportOptions: { columns: [0, 2, 3, 4, 6] } },
                'colvis',
                'pageLength'
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });

        $('[data-ag-status]').on('click', function() {
            currentStatus = $(this).data('ag-status');
            $('[data-ag-status]').removeClass('is-active');
            $(this).addClass('is-active');
            table.ajax.reload();
        });

        $('body').on('click', '.botonEliminar', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name') || ('#' + id);
            Swal.fire({
                title: '¿Eliminar agencia?',
                text: 'Se enviará a la papelera: ' + name,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function(result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: '{{ url("agency") }}/' + id + '/destroy',
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function(resp) {
                            Swal.fire({ text: (resp && resp.message) || 'Agencia eliminada.', icon: 'success', confirmButtonColor: '#15803d' });
                            table.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'No se pudo eliminar la agencia.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#b91c1c' });
                        }
                    });
                }
            });
        });

        $('body').on('click', '.botonRestaurar', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name') || ('#' + id);
            Swal.fire({
                title: '¿Restaurar agencia?',
                text: 'Se reactivará: ' + name,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#15803d',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Sí, restaurar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function(result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: '{{ url("agency_make_restore") }}',
                        method: 'POST',
                        data: { id: id },
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function(resp) {
                            Swal.fire({ text: (resp && resp.message) || 'Agencia restaurada.', icon: 'success', confirmButtonColor: '#15803d' });
                            table.ajax.reload(null, false);
                        },
                        error: function() {
                            window.location = '{{ route("backoffice.agency.restore") }}';
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
