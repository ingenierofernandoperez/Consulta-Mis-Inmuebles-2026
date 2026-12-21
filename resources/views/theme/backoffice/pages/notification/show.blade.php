@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Notificación #' . $notification->id)

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <style>
        .ns-card {
            border-radius: 12px !important;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06) !important;
            border: 1px solid #edf2f7;
            overflow: hidden;
        }
        .ns-banner {
            padding: 22px 26px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }
        .ns-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ns-icon-box i { font-size: 28px; color: #ffffff; }
        .ns-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 99px;
            font-size: 11.5px;
            font-weight: 600;
        }
        .ns-pill i { font-size: 14px; }
        .ns-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        @media (max-width: 768px) {
            .ns-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .ns-stat-box {
            background: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 10px;
            padding: 14px 16px;
            text-align: center;
        }
        .ns-stat-val { font-size: 22px; font-weight: 700; color: #0f172a; }
        .ns-stat-lbl { font-size: 12px; color: #64748b; margin-top: 2px; }
        .ns-filter-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .ns-filter-btn.active {
            background: #6EB04F;
            color: #ffffff;
            border-color: #6EB04F;
        }
        #recipients-audit-table {
            width: 100% !important;
            display: table !important;
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        #recipients-audit-table thead th {
            background: #f8fafc !important;
            color: #334155 !important;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 2px solid #e2e8f0 !important;
        }
        #recipients-audit-table tbody tr {
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        #recipients-audit-table tbody tr:hover {
            background-color: #f8fafc !important;
        }
        #recipients-audit-table tbody td {
            color: #1e293b !important;
            font-size: 13px;
            vertical-align: middle;
        }
        #recipients-audit-table tbody td strong {
            color: #0f172a !important;
        }
        #recipients-audit-table tbody td code {
            color: #334155 !important;
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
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
    <li class="breadcrumb-item">
        <a href="{{ $canManage ? route('backoffice.notification.index') : route('backoffice.notification.inbox') }}" style="color:black;">Notificaciones</a>
    </li>
    <li class="breadcrumb-item active">#{{ $notification->id }}</li>
@endsection

@section('dropdowns')
    @if($canManage)
        <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.edit', $notification->id) }}">Editar</a></li>
        <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.create') }}">Nueva Notificación</a></li>
        <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.index') }}">Ver Listado</a></li>
    @else
        <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.inbox') }}">Mis Notificaciones</a></li>
    @endif
@endsection

@section('content')
@php
    $tMeta = $notification->typeMeta();
    $pMeta = $notification->priorityMeta();
@endphp

<div class="section cmi-show-card">
    <!-- Tarjeta principal de la notificación -->
    <div class="card ns-card">
        <div class="ns-banner" style="background: linear-gradient(135deg, {{ $tMeta['color'] }}, #1e293b);">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div class="ns-icon-box">
                    <i class="material-icons">{{ $notification->resolvedIcon() }}</i>
                </div>
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px; opacity: 0.9; font-weight: 700;">
                        {{ $tMeta['label'] }} · Prioridad {{ $pMeta['label'] }}
                        · {{ $notification->active === 'Si' ? 'Activa' : 'Inactiva' }}
                    </div>
                    <h5 style="margin: 3px 0 0 0; color: #ffffff; font-weight: 700; font-size: 1.45rem;">
                        {{ $notification->title }}
                    </h5>
                    <div style="font-size: 12px; opacity: 0.85; margin-top: 4px;">
                        Enviada por <strong>{{ optional($notification->sender)->fullname ?: 'Administración' }}</strong>
                        · {{ $notification->created_at ? $notification->created_at->format('d/m/Y h:i A') : '' }}
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @if($canManage)
                    <a href="{{ route('backoffice.notification.edit', $notification->id) }}" class="btn waves-effect waves-light white black-text" style="border-radius: 8px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">edit</i>Editar
                    </a>
                    <a href="{{ route('backoffice.notification.index') }}" class="btn waves-effect waves-light" style="background: rgba(255,255,255,0.18); border-radius: 8px; text-transform: none;">
                        <i class="material-icons left">arrow_back</i>Volver
                    </a>
                @else
                    <a href="{{ route('backoffice.notification.inbox') }}" class="btn waves-effect waves-light white black-text" style="border-radius: 8px; text-transform: none;">
                        <i class="material-icons left">arrow_back</i>Mis Notificaciones
                    </a>
                @endif
            </div>
        </div>

        <div class="card-content" style="padding: 24px 26px;">
            <div style="font-size: 15px; line-height: 1.7; color: #1e293b; background: #f8fafc; border-radius: 10px; padding: 20px; border: 1px solid #e2e8f0;">
                {!! nl2br(e($notification->message)) !!}
            </div>

            @if($notification->action_url)
                <div style="margin-top: 16px;">
                    <a href="{{ $notification->action_url }}" target="_blank" rel="noopener noreferrer" class="btn waves-effect waves-light" style="background: {{ $tMeta['color'] }}; border-radius: 8px; text-transform: none; font-weight: 600;">
                        <i class="material-icons right">open_in_new</i>
                        {{ $notification->action_label ?: 'Abrir enlace relacionado' }}
                    </a>
                </div>
            @endif

            <!-- Metadatos -->
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; padding-top: 16px; border-top: 1px solid #edf2f7;">
                <span class="ns-pill" style="background: #f1f5f9; color: #334155;">
                    <i class="material-icons">group</i>
                    @if($notification->target_type === 'all')
                        Destinatarios: Masivo (Todos los roles)
                    @elseif($notification->target_type === 'roles')
                        Roles: {{ !empty($rolesSelected) ? implode(', ', $rolesSelected) : 'Personalizados' }}
                    @else
                        Usuarios / Agentes específicos ({{ $readStats['total'] }})
                    @endif
                </span>
                @if($notification->show_on_dashboard)
                    <span class="ns-pill" style="background: #eef2ff; color: #4338ca;"><i class="material-icons">dashboard</i>Visible en Dashboard</span>
                @endif
                @if($notification->show_on_login_modal)
                    <span class="ns-pill" style="background: #fef3c7; color: #b45309;"><i class="material-icons">open_in_new</i>Modal al iniciar sesión</span>
                @endif
                @if($notification->require_read_confirmation)
                    <span class="ns-pill" style="background: #dcfce7; color: #15803d;"><i class="material-icons">verified_user</i>Confirmación obligatoria</span>
                @endif
                @if($notification->starts_at)
                    <span class="ns-pill" style="background: #f1f5f9; color: #475569;"><i class="material-icons">schedule</i>Desde: {{ $notification->starts_at->format('d/m/Y H:i') }}</span>
                @endif
                @if($notification->expires_at)
                    <span class="ns-pill" style="background: #fff3e0; color: #e65100;"><i class="material-icons">event_busy</i>Vence: {{ $notification->expires_at->format('d/m/Y H:i') }}</span>
                @endif
            </div>

            <!-- Confirmación de lectura para el usuario actual (si es destinatario) -->
            @if($myRecipient)
                <div id="my-read-confirmation-box" style="margin-top: 20px; padding: 16px 20px; border-radius: 10px; border: 1px solid {{ $myRecipient->is_read ? '#bbf7d0' : '#fed7aa' }}; background: {{ $myRecipient->is_read ? '#f0fdf4' : '#fff7ed' }}; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                    @if($myRecipient->is_read)
                        <div style="display: flex; align-items: center; gap: 10px; color: #166534;">
                            <i class="material-icons" style="font-size: 28px; color: #16a34a;">verified_user</i>
                            <div>
                                <strong style="display: block;">Lectura confirmada</strong>
                                <span style="font-size: 12px;">Confirmaste haber leído este mensaje el {{ $myRecipient->formattedReadAt() }}.</span>
                            </div>
                        </div>
                    @else
                        <div style="display: flex; align-items: center; gap: 10px; color: #9a3412;">
                            <i class="material-icons" style="font-size: 28px; color: #ea580c;">mail_outline</i>
                            <div>
                                <strong style="display: block;">Pendiente de confirmación de lectura</strong>
                                <span style="font-size: 12px;">Haz clic en el botón para dejar registro de que leíste esta notificación.</span>
                            </div>
                        </div>
                        <button type="button"
                                id="btn-confirm-read-show"
                                data-url="{{ route('backoffice.notification.read', $notification->id) }}"
                                class="btn waves-effect waves-light"
                                style="background: #6EB04F; border-radius: 8px; text-transform: none; font-weight: 600;">
                            <i class="material-icons left">done_all</i>Confirmar que he leído este mensaje
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Panel de Acuses de Lectura (solo Gestores / Admin) -->
    @if($canManage)
        <div class="ns-stat-grid">
            <div class="ns-stat-box">
                <div class="ns-stat-val">{{ $readStats['total'] }}</div>
                <div class="ns-stat-lbl">Total Destinatarios</div>
            </div>
            <div class="ns-stat-box">
                <div class="ns-stat-val" style="color: #16a34a;">{{ $readStats['read'] }}</div>
                <div class="ns-stat-lbl">Confirmaron Lectura</div>
            </div>
            <div class="ns-stat-box">
                <div class="ns-stat-val" style="color: #ea580c;">{{ $readStats['unread'] }}</div>
                <div class="ns-stat-lbl">Pendientes por Leer</div>
            </div>
            <div class="ns-stat-box">
                <div class="ns-stat-val" style="color: #1976d2;">{{ $readStats['percentage'] }}%</div>
                <div class="ns-stat-lbl">Porcentaje de Cumplimiento</div>
            </div>
        </div>

        <div class="card ns-card">
            <div style="padding: 16px 22px; border-bottom: 1px solid #edf2f7; background: #fafbfc; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h6 style="margin: 0; font-weight: 700; color: #0f172a; font-size: 15px; display: flex; align-items: center; gap: 8px;">
                        <i class="material-icons" style="color: #6EB04F; font-size: 22px;">playlist_add_check</i>
                        Control de Acuses de Lectura por Destinatario
                    </h6>
                </div>
                <div style="display: flex; gap: 6px;">
                    <button type="button" class="ns-filter-btn active" data-filter="all">Todos ({{ $readStats['total'] }})</button>
                    <button type="button" class="ns-filter-btn" data-filter="read">Confirmados ({{ $readStats['read'] }})</button>
                    <button type="button" class="ns-filter-btn" data-filter="unread">Pendientes ({{ $readStats['unread'] }})</button>
                </div>
            </div>

            <div style="padding: 18px 20px;">
                <div style="height: 10px; background: #e2e8f0; border-radius: 99px; overflow: hidden; margin-bottom: 18px;">
                    <div style="height: 100%; width: {{ $readStats['percentage'] }}%; background: linear-gradient(90deg, #2e7d32, #6EB04F); border-radius: 99px;"></div>
                </div>

                <div class="responsive-table">
                    <table id="recipients-audit-table" class="display hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Usuario / Agente</th>
                                <th>Correo</th>
                                <th>Rol(es)</th>
                                <th class="center-align">Estado</th>
                                <th>Fecha de Confirmación</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notification->recipients as $rec)
                                @php
                                    $recUser = $rec->user;
                                    $recRoles = $recUser ? $recUser->roles->pluck('name')->implode(', ') : '—';
                                @endphp
                                <tr data-read-state="{{ $rec->is_read ? 'read' : 'unread' }}">
                                    <td><strong>{{ $recUser ? ($recUser->fullname ?: $recUser->name) : 'Usuario eliminado' }}</strong></td>
                                    <td>{{ optional($recUser)->email ?: '—' }}</td>
                                    <td>{{ $recRoles ?: 'Sin rol' }}</td>
                                    <td class="center-align">
                                        @if($rec->is_read)
                                            <span class="ns-pill" style="background: #dcfce7; color: #15803d;">
                                                <i class="material-icons">done_all</i>Confirmado
                                            </span>
                                        @else
                                            <span class="ns-pill" style="background: #fff3e0; color: #c2410c;">
                                                <i class="material-icons">schedule</i>Pendiente
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $rec->formattedReadAt() }}</td>
                                    <td><code style="font-size: 11px;">{{ $rec->read_ip ?: '—' }}</code></td>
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
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            var auditTable = null;
            if ($('#recipients-audit-table').length && $.fn.DataTable) {
                auditTable = $('#recipients-audit-table').DataTable({
                    responsive: true,
                    pageLength: 15,
                    order: [[3, 'asc']],
                    language: {
                        url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
                    }
                });

                $('.ns-filter-btn').on('click', function () {
                    $('.ns-filter-btn').removeClass('active');
                    $(this).addClass('active');
                    var filter = $(this).data('filter');
                    if (filter === 'read') {
                        auditTable.column(3).search('Confirmado').draw();
                    } else if (filter === 'unread') {
                        auditTable.column(3).search('Pendiente').draw();
                    } else {
                        auditTable.column(3).search('').draw();
                    }
                });
            }

            $('#btn-confirm-read-show').on('click', function () {
                var btn = $(this);
                btn.prop('disabled', true);
                $.ajax({
                    url: btn.data('url'),
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (resp) {
                        if (resp.success) {
                            $('#my-read-confirmation-box').css({
                                background: '#f0fdf4',
                                borderColor: '#bbf7d0'
                            }).html(
                                '<div style="display:flex;align-items:center;gap:10px;color:#166534;">' +
                                '<i class="material-icons" style="font-size:28px;color:#16a34a;">verified_user</i>' +
                                '<div><strong style="display:block;">Lectura confirmada</strong>' +
                                '<span style="font-size:12px;">Confirmaste haber leído este mensaje el ' + resp.read_at + '.</span></div></div>'
                            );
                            if (typeof window.cmiUpdateNotificationBadges === 'function') {
                                window.cmiUpdateNotificationBadges(resp.unread_count);
                            }
                            M.toast({ html: 'Lectura confirmada correctamente', classes: 'green darken-1' });
                        }
                    },
                    error: function () {
                        btn.prop('disabled', false);
                        M.toast({ html: 'Error al confirmar lectura', classes: 'red darken-1' });
                    }
                });
            });
        });
    </script>
@endsection
