@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Especialidades')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.speciality.index') }}" style="color:black;">Especialidades</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.speciality.create') }}">Nueva especialidad</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.speciality.import') }}">Importar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.speciality.export') }}">Exportar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.speciality.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'school',
        'title' => 'Gestión de Especialidades',
        'subtitle' => 'Áreas de experiencia y formación técnica asignables a agentes y profesionales.',
        'actions' => [
            ['url' => route('backoffice.speciality.create'), 'label' => 'Nueva Especialidad', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.user.index'), 'label' => 'Ver Usuarios', 'icon' => 'group'],
            ['url' => route('backoffice.speciality.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
            ['url' => route('backoffice.speciality.import'), 'label' => 'Importar', 'icon' => 'cloud_upload'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">school</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Especialidades Activas</div>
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
                <div class="cmi-pill-group" id="specStatusTabs">
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'active' ? 'is-active' : '' }}" data-status="active">
                        Activas <span class="cmi-pill-cnt">{{ $activeCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'trashed' ? 'is-active' : '' }}" data-status="trashed">
                        Papelera <span class="cmi-pill-cnt">{{ $trashedCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'all' ? 'is-active' : '' }}" data-status="all">
                        Todas
                    </button>
                </div>
            </div>

            <div class="responsive-table">
                <table id="specialities" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Especialidad</th>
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
        var baseUrl = "{{ url('speciality') }}";
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#specialities').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, -1], ['10', '15', '25', '50', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.speciality.index') }}",
                data: function (d) { d.status = currentStatus; }
            },
            columns: [
                { data: 'id', name: 'id', className: 'center-align' },
                { data: 'name', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'users_summary', name: 'users_count', searchable: false },
                { data: 'status_badge', name: 'active', className: 'center-align' },
                { data: 'created_fmt', name: 'created_at', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            buttons: [
                { text: '+ Nueva Especialidad', action: function () { window.location = "{{ route('backoffice.speciality.create') }}"; } },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'pdfHtml5', text: 'PDF', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'pageLength', text: 'Filas' }
            ],
            language: {
                sProcessing: 'Cargando especialidades...',
                sZeroRecords: 'No se encontraron especialidades',
                sEmptyTable: 'No hay especialidades disponibles',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ especialidades',
                sInfoEmpty: 'Sin registros',
                sSearch: 'Buscar:',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
            }
        });

        $('#specStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#specStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('body').on('click', '.btnToggleSpeciality', function () {
            var id = $(this).data('id');
            $.ajax({
                url: baseUrl + '/' + id + '/toggle-active',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                dataType: 'json',
                success: function (resp) {
                    if (resp.success) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2000 });
                        table.ajax.reload(null, false);
                    }
                },
                error: function () {
                    Swal.fire({ text: 'No se pudo cambiar el estado.', icon: 'error', confirmButtonColor: '#1b5e20' });
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Enviar a papelera',
                text: '¿Deseas eliminar la especialidad "' + name + '"?',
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
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo eliminar la especialidad.';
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
                title: 'Restaurar especialidad',
                text: '¿Deseas restaurar la especialidad "' + name + '"?',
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
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo restaurar la especialidad.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
