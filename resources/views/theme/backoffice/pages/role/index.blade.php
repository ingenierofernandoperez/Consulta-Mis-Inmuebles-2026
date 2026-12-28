@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Roles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.role.index') }}" style="color:black;">Roles</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.role.create') }}">Nuevo rol</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.role.import') }}">Importar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.role.export') }}">Exportar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.role.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'security',
        'title' => 'Gestión de Roles',
        'subtitle' => 'Define los perfiles de acceso, sus prefijos técnicos y los permisos asociados.',
        'actions' => [
            ['url' => route('backoffice.sistemas.access_matrix'), 'label' => 'Matriz RBAC y Probar Roles', 'icon' => 'admin_panel_settings', 'primary' => true],
            ['url' => route('backoffice.role.create'), 'label' => 'Nuevo Rol', 'icon' => 'add_circle'],
            ['url' => route('backoffice.permission.index'), 'label' => 'Ver Permisos', 'icon' => 'vpn_key'],
            ['url' => route('backoffice.role.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
            ['url' => route('backoffice.role.import'), 'label' => 'Importar', 'icon' => 'cloud_upload'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">verified_user</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Roles Activos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">vpn_key</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $totalPermissions ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Permisos Registrados</div>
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
                <div class="cmi-pill-group" id="roleStatusTabs">
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'active' ? 'is-active' : '' }}" data-status="active">
                        Activos <span class="cmi-pill-cnt">{{ $activeCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'trashed' ? 'is-active' : '' }}" data-status="trashed">
                        Papelera <span class="cmi-pill-cnt">{{ $trashedCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'all' ? 'is-active' : '' }}" data-status="all">
                        Todos
                    </button>
                </div>
            </div>

            <div class="responsive-table">
                <table id="roles" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Rol</th>
                            <th>Prefijo</th>
                            <th>Descripción</th>
                            <th>Permisos</th>
                            <th>Usuarios</th>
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
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript">
    $(function () {
        var currentStatus = @json($initialStatus ?? 'active');
        var baseUrl = "{{ url('role') }}";
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#roles').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, -1], ['10', '15', '25', '50', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.role.index') }}",
                data: function (d) { d.status = currentStatus; }
            },
            columns: [
                { data: 'id', name: 'id', className: 'center-align' },
                { data: 'name', name: 'name' },
                { data: 'slug_badge', name: 'slug', className: 'center-align' },
                { data: 'description', name: 'description' },
                { data: 'permissions_badge', name: 'permissions_count', searchable: false, className: 'center-align' },
                { data: 'users_badge', name: 'users_count', searchable: false, className: 'center-align' },
                { data: 'status_badge', name: 'deleted_at', searchable: false, className: 'center-align' },
                { data: 'created_fmt', name: 'created_at', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            buttons: [
                { text: '+ Nuevo Rol', action: function () { window.location = "{{ route('backoffice.role.create') }}"; } },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] } },
                { extend: 'pdfHtml5', text: 'PDF', exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] } },
                { extend: 'pageLength', text: 'Filas' }
            ],
            language: {
                sProcessing: 'Cargando roles...',
                sZeroRecords: 'No se encontraron roles',
                sEmptyTable: 'No hay roles en esta vista',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ roles',
                sInfoEmpty: 'Sin registros',
                sSearch: 'Buscar:',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
            }
        });

        $('#roleStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#roleStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Enviar a papelera',
                text: '¿Deseas eliminar el rol "' + name + '"?',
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
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo eliminar el rol.';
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
                title: 'Restaurar rol',
                text: '¿Deseas restaurar el rol "' + name + '"?',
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
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo restaurar el rol.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
