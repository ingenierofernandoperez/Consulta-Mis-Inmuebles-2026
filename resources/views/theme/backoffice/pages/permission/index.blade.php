@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Permisos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" style="color:black;">Permisos</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.create') }}">Nuevo permiso</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.import') }}">Importar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.export') }}">Exportar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'vpn_key',
        'title' => 'Gestión de Permisos',
        'subtitle' => 'Control granular de acciones permitidas por rol y usuario en el sistema.',
        'actions' => [
            ['url' => route('backoffice.permission.create'), 'label' => 'Nuevo Permiso', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.role.index'), 'label' => 'Ver Roles', 'icon' => 'security'],
            ['url' => route('backoffice.permission.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
            ['url' => route('backoffice.permission.import'), 'label' => 'Importar', 'icon' => 'cloud_upload'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">vpn_key</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Permisos Activos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">security</i></div>
            <div>
                <div class="cmi-kpi-val">{{ isset($roles) ? $roles->count() : 0 }}</div>
                <div class="cmi-kpi-lbl">Roles Disponibles</div>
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
                <div class="cmi-pill-group" id="permStatusTabs">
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
                <div>
                    <select id="filterPermRole" class="cmi-filter-select browser-default">
                        <option value="">Todos los roles</option>
                        @foreach($roles ?? [] as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="responsive-table">
                <table id="permissions" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Permiso</th>
                            <th>Prefijo</th>
                            <th>Rol</th>
                            <th>Descripción</th>
                            <th>Usuarios</th>
                            <th>Estado</th>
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
        var baseUrl = "{{ url('permission') }}";
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#permissions').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 20,
            lengthMenu: [[10, 20, 50, -1], ['10', '20', '50', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.permission.index') }}",
                data: function (d) {
                    d.status = currentStatus;
                    d.role_id = $('#filterPermRole').val() || '';
                }
            },
            columns: [
                { data: 'id', name: 'id', className: 'center-align' },
                { data: 'name', name: 'name' },
                { data: 'slug_badge', name: 'slug', className: 'center-align' },
                { data: 'rol', name: 'rol', className: 'center-align' },
                { data: 'description', name: 'description' },
                { data: 'users_badge', name: 'users_count', searchable: false, className: 'center-align' },
                { data: 'status_badge', name: 'deleted_at', searchable: false, className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            buttons: [
                { text: '+ Nuevo Permiso', action: function () { window.location = "{{ route('backoffice.permission.create') }}"; } },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] } },
                { extend: 'pdfHtml5', text: 'PDF', orientation: 'landscape', exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] } },
                { extend: 'pageLength', text: 'Filas' }
            ],
            language: {
                sProcessing: 'Cargando permisos...',
                sZeroRecords: 'No se encontraron permisos',
                sEmptyTable: 'No hay permisos disponibles',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ permisos',
                sInfoEmpty: 'Sin registros',
                sSearch: 'Buscar:',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
            }
        });

        $('#permStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#permStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('#filterPermRole').on('change', function () { table.ajax.reload(); });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Enviar a papelera',
                text: '¿Deseas eliminar el permiso "' + name + '"?',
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
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo eliminar el permiso.';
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
                title: 'Restaurar permiso',
                text: '¿Deseas restaurar el permiso "' + name + '"?',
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
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo restaurar el permiso.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
