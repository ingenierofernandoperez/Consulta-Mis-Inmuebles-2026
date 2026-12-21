@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Notificaciones')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .notif-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        @media (max-width: 992px) {
            .notif-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            .notif-kpi-grid { grid-template-columns: 1fr; }
        }
        .notif-kpi-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
            border: 1px solid #edf2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .notif-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.1);
        }
        .notif-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .notif-kpi-icon i { font-size: 26px; }
        .notif-kpi-value { font-size: 24px; font-weight: 700; color: #1e293b; line-height: 1.1; }
        .notif-kpi-label { font-size: 12px; color: #64748b; margin-top: 4px; font-weight: 500; }

        .notif-card {
            border-radius: 12px !important;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06) !important;
            border: 1px solid #edf2f7;
            overflow: hidden;
        }
        .notif-header-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid #edf2f7;
            background: #fafbfc;
        }
        .notif-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .notif-pill i { font-size: 13px; }
        .notif-progress-wrap {
            min-width: 125px;
        }
        .notif-progress-bar {
            height: 7px;
            background: #e2e8f0;
            border-radius: 99px;
            overflow: hidden;
            margin-top: 4px;
        }
        .notif-progress-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #43a047, #6eb04f);
            transition: width 0.3s ease;
        }
        .notif-action-btns {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .notif-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease, transform 0.15s ease;
            border: none;
            cursor: pointer;
        }
        .notif-icon-btn:hover { transform: translateY(-1px); }
        .notif-icon-btn i { font-size: 18px; }
        .notif-table-wrap { padding: 18px 20px; }
        #notifications-crud-table {
            width: 100% !important;
            display: table !important;
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        #notifications-crud-table thead th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #ffffff !important;
            background: linear-gradient(180deg, #166534 0%, #14532d 100%) !important;
            border-bottom: none !important;
        }
        #notifications-crud-table tbody tr {
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        #notifications-crud-table tbody tr:hover {
            background-color: #f8fafc !important;
        }
        #notifications-crud-table tbody td {
            vertical-align: middle;
            font-size: 13px;
            color: #1e293b !important;
        }
        .dataTables_wrapper .dataTables_length select {
            display: inline-block !important;
            width: auto !important;
            height: 34px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            color: #1e293b !important;
            padding: 0 8px !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 0 10px !important;
            height: 34px !important;
            background: #ffffff !important;
            color: #1e293b !important;
            box-shadow: none !important;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            color: #475569 !important;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Notificaciones</li>
@endsection

@section('dropdowns')
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.create') }}">Nueva Notificación</a></li>
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.inbox') }}">Mis Notificaciones</a></li>
    <li class="divider"></li>
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.restore') }}">Papelera ({{ $stats['trashed'] ?? 0 }})</a></li>
@endsection

@section('content')
<div class="section">
    @if(!$tablesReady)
        <div class="card red lighten-5" style="border-radius: 12px; border-left: 4px solid #c62828;">
            <div class="card-content">
                <span class="card-title red-text text-darken-3" style="font-weight: 700;">
                    <i class="material-icons left">storage</i> Migración pendiente
                </span>
                <p class="black-text" style="margin-bottom: 14px;">
                    Aún no se han creado las tablas de notificaciones en la base de datos. Puedes crearlas ahora mismo con un clic o ejecutando <code>php artisan migrate --force</code>.
                </p>
                @if(auth()->check() && auth()->user()->is_admin())
                    <form action="{{ route('backoffice.notification.run_migration') }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn waves-effect waves-light" style="background: #6EB04F; border-radius: 8px; text-transform: none; font-weight: 600;">
                            <i class="material-icons left">build</i>Crear tablas y activar módulo ahora
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @else
        <!-- KPIs -->
        <div class="notif-kpi-grid">
            <div class="notif-kpi-card">
                <div>
                    <div class="notif-kpi-value">{{ number_format($stats['total']) }}</div>
                    <div class="notif-kpi-label">Notificaciones Creadas</div>
                </div>
                <div class="notif-kpi-icon" style="background: #e3f2fd; color: #1976d2;">
                    <i class="material-icons">notifications</i>
                </div>
            </div>
            <div class="notif-kpi-card">
                <div>
                    <div class="notif-kpi-value">{{ number_format($stats['active']) }}</div>
                    <div class="notif-kpi-label">Activas Actualmente</div>
                </div>
                <div class="notif-kpi-icon" style="background: #e8f5e9; color: #2e7d32;">
                    <i class="material-icons">announcement</i>
                </div>
            </div>
            <div class="notif-kpi-card">
                <div>
                    <div class="notif-kpi-value">{{ number_format($stats['deliveries']) }}</div>
                    <div class="notif-kpi-label">Envíos a Destinatarios</div>
                </div>
                <div class="notif-kpi-icon" style="background: #fff3e0; color: #ef6c00;">
                    <i class="material-icons">group</i>
                </div>
            </div>
            <div class="notif-kpi-card">
                <div>
                    <div class="notif-kpi-value">{{ $stats['read_rate'] }}%</div>
                    <div class="notif-kpi-label">Confirmaciones de Lectura ({{ number_format($stats['read']) }})</div>
                </div>
                <div class="notif-kpi-icon" style="background: #e0f2f1; color: #00796b;">
                    <i class="material-icons">done_all</i>
                </div>
            </div>
        </div>

        <!-- Tabla CRUD -->
        <div class="card notif-card">
            <div class="notif-header-bar">
                <div>
                    <h5 class="m-0" style="font-weight: 700; color: #0f172a; font-size: 1.25rem;">
                        <i class="material-icons left" style="color: #6EB04F; margin-right: 8px;">notifications_active</i>
                        Centro de Gestión de Notificaciones
                    </h5>
                    <span style="font-size: 12px; color: #64748b;">
                        Administra comunicados masivos, por rol o dirigidos a agentes/usuarios específicos con acuse de lectura.
                    </span>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    <a href="{{ route('backoffice.notification.inbox') }}" class="btn waves-effect waves-light white black-text" style="border: 1px solid #cbd5e1; box-shadow: none; text-transform: none; border-radius: 8px;">
                        <i class="material-icons left">inbox</i>Mis Recibidas
                    </a>
                    @if(($stats['trashed'] ?? 0) > 0)
                        <a href="{{ route('backoffice.notification.restore') }}" class="btn waves-effect waves-light orange lighten-5 orange-text text-darken-3" style="box-shadow: none; text-transform: none; border-radius: 8px;">
                            <i class="material-icons left">restore</i>Papelera ({{ $stats['trashed'] }})
                        </a>
                    @endif
                    <a href="{{ route('backoffice.notification.create') }}" class="btn waves-effect waves-light" style="background: #6EB04F; text-transform: none; border-radius: 8px; font-weight: 600;">
                        <i class="material-icons left">add_alert</i>Nueva Notificación
                    </a>
                </div>
            </div>

            <div class="notif-table-wrap">
                <div class="responsive-table">
                    <table id="notifications-crud-table" class="display hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Notificación</th>
                                <th>Tipo / Prioridad</th>
                                <th>Destinatarios</th>
                                <th>Canales</th>
                                <th>Confirmación de Lectura</th>
                                <th>Estado</th>
                                <th class="center-align">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notifications as $item)
                                @php
                                    $tMeta = $item->typeMeta();
                                    $pMeta = $item->priorityMeta();
                                    $rStats = $item->readStats();
                                    $targetText = 'Masivo (Todos)';
                                    if ($item->target_type === 'roles') {
                                        $rNames = collect($item->target_role_ids ?? [])->map(function ($rid) use ($rolesMap) {
                                            return $rolesMap[$rid] ?? null;
                                        })->filter()->values()->toArray();
                                        $targetText = !empty($rNames) ? 'Roles: ' . implode(', ', $rNames) : 'Por roles';
                                    } elseif ($item->target_type === 'users') {
                                        $targetText = $rStats['total'] === 1 ? '1 usuario específico' : $rStats['total'] . ' usuarios específicos';
                                    }
                                @endphp
                                <tr id="notif-row-{{ $item->id }}">
                                    <td><strong>{{ $item->id }}</strong></td>
                                    <td style="max-width: 280px;">
                                        <div style="font-weight: 700; color: #0f172a;">
                                            <a href="{{ route('backoffice.notification.show', $item->id) }}" style="color: #0f172a;">
                                                {{ \Illuminate\Support\Str::limit($item->title, 58) }}
                                            </a>
                                        </div>
                                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                            {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($item->message)), 75) }}
                                        </div>
                                        <div style="font-size: 11px; color: #94a3b8; margin-top: 3px;">
                                            Por: {{ optional($item->sender)->fullname ?: 'Sistema' }} · {{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                            <span class="notif-pill" style="background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }};">
                                                <i class="material-icons">{{ $item->resolvedIcon() }}</i>{{ $tMeta['label'] }}
                                            </span>
                                            <span class="notif-pill" style="background: {{ $pMeta['bg'] }}; color: {{ $pMeta['color'] }};">
                                                Prioridad: {{ $pMeta['label'] }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #334155;">{{ \Illuminate\Support\Str::limit($targetText, 48) }}</div>
                                        <span style="font-size: 11px; color: #64748b;">{{ $rStats['total'] }} destinatario(s)</span>
                                    </td>
                                    <td>
                                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                            @if($item->show_on_dashboard)
                                                <span class="notif-pill" style="background: #eef2ff; color: #4338ca;" title="Visible en el Dashboard">
                                                    <i class="material-icons">dashboard</i>Dashboard
                                                </span>
                                            @endif
                                            @if($item->show_on_login_modal)
                                                <span class="notif-pill" style="background: #fef3c7; color: #b45309;" title="Ventana modal al iniciar sesión">
                                                    <i class="material-icons">open_in_new</i>Modal Login
                                                </span>
                                            @endif
                                            @if($item->require_read_confirmation)
                                                <span class="notif-pill" style="background: #dcfce7; color: #15803d;" title="Exige confirmación de lectura">
                                                    <i class="material-icons">verified_user</i>Acuse
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td data-order="{{ $rStats['percentage'] }}">
                                        <div class="notif-progress-wrap">
                                            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 600;">
                                                <span style="color: #15803d;">{{ $rStats['read'] }}/{{ $rStats['total'] }} leídas</span>
                                                <span style="color: #475569;">{{ $rStats['percentage'] }}%</span>
                                            </div>
                                            <div class="notif-progress-bar">
                                                <div class="notif-progress-fill" style="width: {{ $rStats['percentage'] }}%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="notif-pill btn-toggle-active"
                                                data-id="{{ $item->id }}"
                                                data-url="{{ route('backoffice.notification.toggle_active', $item->id) }}"
                                                style="border: none; cursor: pointer; background: {{ $item->active === 'Si' ? '#dcfce7' : '#fee2e2' }}; color: {{ $item->active === 'Si' ? '#15803d' : '#b91c1c' }};">
                                            <i class="material-icons">{{ $item->active === 'Si' ? 'check_circle' : 'pause_circle_filled' }}</i>
                                            <span class="status-label">{{ $item->active === 'Si' ? 'Activa' : 'Inactiva' }}</span>
                                        </button>
                                    </td>
                                    <td class="center-align">
                                        <div class="notif-action-btns">
                                            <a href="{{ route('backoffice.notification.show', $item->id) }}"
                                               class="notif-icon-btn"
                                               style="background: #e8f5e9; color: #2e7d32;"
                                               title="Ver detalle y acuses de lectura">
                                                <i class="material-icons">visibility</i>
                                            </a>
                                            <a href="{{ route('backoffice.notification.edit', $item->id) }}"
                                               class="notif-icon-btn"
                                               style="background: #e3f2fd; color: #1565c0;"
                                               title="Editar notificación">
                                                <i class="material-icons">edit</i>
                                            </a>
                                            <button type="button"
                                                    class="notif-icon-btn btn-delete-notif"
                                                    data-id="{{ $item->id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-url="{{ route('backoffice.notification.destroy', $item->id) }}"
                                                    style="background: #ffebee; color: #c62828;"
                                                    title="Eliminar notificación">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            if ($('#notifications-crud-table').length && $.fn.DataTable) {
                $('#notifications-crud-table').DataTable({
                    responsive: true,
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], ['10', '25', '50', 'Todos']],
                    order: [[0, 'desc']],
                    language: {
                        url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
                    },
                    columnDefs: [
                        { orderable: false, targets: [4, 7] }
                    ]
                });
            }

            // Toggle activo/inactivo
            $('body').on('click', '.btn-toggle-active', function () {
                var btn = $(this);
                var url = btn.data('url');
                $.ajax({
                    url: url,
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (resp) {
                        if (resp.success) {
                            var isActive = resp.active === 'Si';
                            btn.css({
                                background: isActive ? '#dcfce7' : '#fee2e2',
                                color: isActive ? '#15803d' : '#b91c1c'
                            });
                            btn.find('i').text(isActive ? 'check_circle' : 'pause_circle_filled');
                            btn.find('.status-label').text(isActive ? 'Activa' : 'Inactiva');
                            M.toast({ html: resp.message, classes: isActive ? 'green darken-1' : 'grey darken-2' });
                        }
                    }
                });
            });

            // Eliminar con SweetAlert2
            $('body').on('click', '.btn-delete-notif', function () {
                var btn = $(this);
                var id = btn.data('id');
                var title = btn.data('title');
                var url = btn.data('url');

                Swal.fire({
                    title: '¿Eliminar notificación?',
                    text: 'Se moverá a la papelera: "' + title + '"',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d32f2f',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed || result.value) {
                        $.ajax({
                            url: url,
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function (resp) {
                                if (resp.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Eliminada',
                                        text: resp.message,
                                        confirmButtonColor: '#6EB04F'
                                    }).then(function () {
                                        window.location.reload();
                                    });
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'No se pudo eliminar la notificación.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
