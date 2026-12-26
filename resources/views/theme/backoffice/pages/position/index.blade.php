@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Cargos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.position.create') }}">Nuevo cargo</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.carnets_studio') }}">Carnets Corporativos</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.position.import') }}">Importar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.position.export') }}">Exportar Excel</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.position.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'work',
        'title' => 'Gestión de Cargos Organizacionales',
        'subtitle' => 'Catálogo de cargos integrado con Usuarios, Carnets Corporativos, Detalle de Agentes y Agenda.',
        'actions' => [
            ['url' => route('backoffice.position.create'), 'label' => 'Nuevo Cargo', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.user.carnets_studio'), 'label' => 'Carnets', 'icon' => 'badge'],
            ['url' => route('backoffice.user.index'), 'label' => 'Usuarios', 'icon' => 'group'],
            ['url' => route('backoffice.position.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
            ['url' => route('backoffice.position.import'), 'label' => 'Importar', 'icon' => 'cloud_upload'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">work</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Cargos Activos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">pause_circle_outline</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $inactiveCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Inactivos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">assignment_ind</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $assignedCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Con Usuarios Asignados</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-red"><i class="material-icons">delete</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $trashedCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">En Papelera</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-bar">
                <div class="cmi-pill-group" id="posStatusTabs">
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'active' ? 'is-active' : '' }}" data-status="active">
                        Activos <span class="cmi-pill-cnt">{{ $activeCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'inactive' ? 'is-active' : '' }}" data-status="inactive">
                        Inactivos <span class="cmi-pill-cnt">{{ $inactiveCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'trashed' ? 'is-active' : '' }}" data-status="trashed">
                        Papelera <span class="cmi-pill-cnt">{{ $trashedCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'all' ? 'is-active' : '' }}" data-status="all">
                        Todos
                    </button>
                </div>
                <div>
                    <select id="filterArea" class="cmi-filter-select browser-default">
                        <option value="">Todas las áreas</option>
                        @foreach($areas ?? [] as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="responsive-table" style="overflow-x:auto;">
                <table id="positions" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cargo / Área</th>
                            <th>Descripción</th>
                            <th>Usuarios Asignados</th>
                            <th>Estado</th>
                            <th>Creado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript">
    $(function () {
        var currentStatus = @json($initialStatus ?? 'active');
        var baseUrl = "{{ url('position') }}";
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#positions').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, -1], ['10', '15', '25', '50', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.position.index') }}",
                data: function (d) {
                    d.status = currentStatus;
                    d.area = $('#filterArea').val() || '';
                }
            },
            columns: [
                { data: 'id', name: 'id', className: 'center-align' },
                { data: 'position_info', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'users_summary', name: 'users_count', searchable: false },
                { data: 'status_badge', name: 'active', className: 'center-align' },
                { data: 'created_fmt', name: 'created_at', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            buttons: [
                { text: '+ Nuevo Cargo', action: function () { window.location = "{{ route('backoffice.position.create') }}"; } },
                { extend: 'pdfHtml5', text: 'PDF', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'csvHtml5', text: 'CSV', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'copyHtml5', text: 'Copiar', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'colvis', text: 'Columnas' },
                { extend: 'pageLength', text: 'Filas' }
            ],
            language: {
                sProcessing: 'Cargando cargos...',
                sZeroRecords: 'No se encontraron cargos',
                sEmptyTable: 'No hay cargos disponibles en esta vista',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ cargos',
                sInfoEmpty: 'Sin registros',
                sSearch: 'Buscar:',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
            }
        });

        $('#posStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#posStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('#filterArea').on('change', function () {
            table.ajax.reload();
        });

        $('body').on('click', '.botonToggleEstado', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                success: function (resp) {
                    Swal.fire({ icon: 'success', title: 'Estado actualizado', text: resp.message, timer: 1600, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function () {
                    Swal.fire({ icon: 'error', text: 'No se pudo cambiar el estado del cargo.', confirmButtonColor: '#1b5e20' });
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Enviar a papelera',
                text: '¿Deseas eliminar el cargo "' + name + '"?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: baseUrl + '/' + id + '/destroy',
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({ text: resp.message, icon: 'success', confirmButtonColor: '#1b5e20' })
                                .then(function () { window.location.reload(); });
                        },
                        error: function (xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo eliminar el cargo.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });

        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Restaurar cargo',
                text: '¿Deseas restaurar el cargo "' + name + '"?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1b5e20',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, restaurar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: baseUrl + '/' + id + '/restore_item',
                        method: 'PUT',
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({ text: resp.message, icon: 'success', confirmButtonColor: '#1b5e20' })
                                .then(function () { window.location.reload(); });
                        },
                        error: function (xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo restaurar el cargo.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });

        $('body').on('click', '.botonEliminarDefinitivo', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Eliminar permanentemente',
                text: '¿Eliminar definitivamente el cargo "' + name + '"? Esta acción no se puede deshacer.',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, borrar definitivo',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: baseUrl + '/' + id + '/force-delete',
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({ text: resp.message, icon: 'success', confirmButtonColor: '#1b5e20' })
                                .then(function () { window.location.reload(); });
                        },
                        error: function (xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo eliminar el cargo.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
