@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Usuarios')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Nuevo usuario</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.carnets_studio') }}">Carnets Corporativos</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.carnets') }}" target="_blank">Descargar Todos los Carnets (PDF)</a></li>
@endsection

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->has_role(config('app.administrador_role'));
    $heroActions = [
        ['url' => route('backoffice.user.create'), 'label' => 'Nuevo Usuario', 'icon' => 'person_add', 'primary' => true],
        ['url' => route('backoffice.user.export'), 'label' => 'Exportar Excel', 'icon' => 'file_download'],
        ['url' => route('backoffice.user.import'), 'label' => 'Importar', 'icon' => 'cloud_upload'],
        ['url' => route('backoffice.user.carnets_studio'), 'label' => 'Carnets Corporativos', 'icon' => 'badge'],
    ];
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'group',
        'title' => 'Gestión de Usuarios',
        'subtitle' => 'Administra personas, agentes, clientes, roles, permisos, cargos, especialidades y carnets.',
        'actions' => $heroActions,
    ])

    @if($isAdmin)
    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">verified_user</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Usuarios Activos</div>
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
            <div class="cmi-kpi-ico is-red"><i class="material-icons">delete</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $trashedCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">En Papelera</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">security</i></div>
            <div>
                <div class="cmi-kpi-val">{{ isset($roles) ? $roles->count() : 0 }}</div>
                <div class="cmi-kpi-lbl">Roles Configurados</div>
            </div>
        </div>
    </div>

    @php
        $pendAuth = $pendingDeletedAuthority ?? ['trashed_total' => 0, 'pending_users' => 0, 'pending_records' => 0];
        $defAuthName = optional($defaultAuthorityUser ?? null)->fullname ?: 'Fernando Andrés Pérez Alarcón';
        $hasPendingDel = ((int) ($pendAuth['pending_records'] ?? 0)) > 0;
    @endphp
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:13px 18px;margin-bottom:16px;border-radius:13px;background:{{ $hasPendingDel ? '#fffbeb' : '#f0fdf4' }};border:1px solid {{ $hasPendingDel ? '#fde68a' : '#bbf7d0' }};border-left:4px solid {{ $hasPendingDel ? '#d97706' : '#15803d' }};">
        <div style="display:flex;align-items:center;gap:10px;min-width:240px;flex:1;">
            <i class="material-icons" style="color:{{ $hasPendingDel ? '#b45309' : '#15803d' }};font-size:24px;">verified_user</i>
            <div style="font-size:12.5px;color:#0f172a;line-height:1.45;">
                <strong>Delegación Inteligente de Autoría (Autoridad Principal: ID #1 — {{ $defAuthName }})</strong><br>
                @if($hasPendingDel)
                    <span style="color:#92400e;">Se detectaron <strong>{{ $pendAuth['pending_records'] }} registro(s)</strong> de <strong>{{ $pendAuth['pending_users'] }} usuario(s) eliminado(s)</strong> pendientes por transferir. También puedes delegar cualquier usuario activo o eliminado con el botón <i class="material-icons" style="font-size:14px;vertical-align:middle;">swap_horiz</i>.</span>
                @else
                    <span style="color:#166534;">Protección activa: al eliminar cualquier usuario podrás escoger quién asume la autoría (por defecto <strong>ID #1</strong>), o delegar en cualquier momento usando <i class="material-icons" style="font-size:14px;vertical-align:middle;">swap_horiz</i>.</span>
                @endif
            </div>
        </div>
        <button type="button" class="botonReasignarEliminados" style="display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:9px;border:none;background:{{ $hasPendingDel ? '#d97706' : '#1b5e20' }};color:#ffffff;font-size:12.5px;font-weight:700;cursor:pointer;white-space:nowrap;">
            <i class="material-icons" style="font-size:17px;">auto_fix_high</i> Reasignar Eliminados / Huérfanos a ID #1
        </button>
    </div>
    @endif

    <div class="card">
        <div class="card-content">
            @if($isAdmin)
            <div class="cmi-filter-bar">
                <div class="cmi-pill-group" id="userStatusTabs">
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
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <select id="filterRoleId" class="cmi-filter-select browser-default">
                        <option value="">Todos los roles</option>
                        @foreach($roles ?? [] as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                    <select id="filterPositionId" class="cmi-filter-select browser-default">
                        <option value="">Todos los cargos</option>
                        @foreach($positions ?? [] as $pos)
                            <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @endif

            <div class="responsive-table">
                <table id="users" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Usuario / Correo</th>
                            <th>Documento</th>
                            <th>Celular</th>
                            <th>Roles</th>
                            <th>Ciudad</th>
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
        var baseUserUrl = "{{ url('user') }}";
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#users').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, -1], ['10', '15', '25', '50', 'Todos']],
            order: [[0, 'desc']],
            ajax: {
                url: "{{ route('backoffice.user.index') }}",
                data: function (d) {
                    d.status = currentStatus;
                    d.role_id = $('#filterRoleId').val() || '';
                    d.position_id = $('#filterPositionId').val() || '';
                }
            },
            columns: [
                { data: 'id', name: 'id', className: 'center-align' },
                { data: 'photo_html', name: 'photo', orderable: false, searchable: false, className: 'center-align' },
                { data: 'user_info', name: 'fullname' },
                { data: 'document', name: 'document', className: 'center-align' },
                { data: 'phone', name: 'phone', className: 'center-align' },
                { data: 'rol', name: 'rol', orderable: false },
                { data: 'city_name', name: 'city_name', orderable: false },
                { data: 'status_badge', name: 'active', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            buttons: [
                {
                    text: '+ Nuevo Usuario',
                    action: function () { window.location = "{{ route('backoffice.user.create') }}"; }
                },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 2, 3, 4, 5, 6, 7] } },
                { extend: 'pdfHtml5', text: 'PDF', orientation: 'landscape', exportOptions: { columns: [0, 2, 3, 4, 5, 6, 7] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 2, 3, 4, 5, 6, 7] } },
                { extend: 'pageLength', text: 'Filas' }
            ],
            language: {
                sProcessing: 'Cargando usuarios...',
                sLengthMenu: 'Mostrar _MENU_ registros',
                sZeroRecords: 'No se encontraron usuarios con esos filtros',
                sEmptyTable: 'No hay usuarios disponibles en esta vista',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ usuarios',
                sInfoEmpty: 'Sin registros para mostrar',
                sInfoFiltered: '(filtrado de _MAX_ totales)',
                sSearch: 'Buscar:',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
            }
        });

        $('#userStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#userStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('#filterRoleId, #filterPositionId').on('change', function () {
            table.ajax.reload();
        });

        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var slug = $(this).data('slug');
            var fullname = $(this).data('fullname');
            Swal.fire({
                title: 'Restaurar usuario',
                text: '¿Deseas restaurar y activar al usuario "' + fullname + '"?',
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
                        url: baseUserUrl + '/' + encodeURIComponent(slug) + '/restore',
                        method: 'PUT',
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({ text: resp.message || 'Usuario restaurado.', icon: 'success', confirmButtonColor: '#1b5e20' })
                                .then(function () { window.location.reload(); });
                        },
                        error: function (xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo restaurar el usuario.';
                            Swal.fire({ text: msg, icon: 'error', confirmButtonColor: '#1b5e20' });
                        }
                    });
                }
            });
        });
    });
    </script>
    @if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
        @include('theme.backoffice.pages.user.partials.authority-delegation-modal')
    @endif
@endsection
