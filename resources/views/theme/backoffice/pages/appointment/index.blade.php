@extends('theme.backoffice.layouts.admin')

@section('title', 'Calendario de Visitas y Citas')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/fullcalendar/css/fullcalendar.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/fullcalendar/daygrid/daygrid.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/fullcalendar/timegrid/timegrid.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .cmi-ag-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        @media (max-width: 992px) { .cmi-ag-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 576px) { .cmi-ag-kpis { grid-template-columns: minmax(0, 1fr); } }
        .cmi-ag-kpi {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }
        .cmi-ag-kpi-ico {
            width: 46px; height: 46px; border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .cmi-ag-kpi-val { font-size: 25px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .cmi-ag-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 3px; }

        .cmi-ag-toolbar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 14px 18px;
            margin-bottom: 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .cmi-ag-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .cmi-ag-select {
            height: 36px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-block !important;
        }
        .cmi-ag-view-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 10px;
            gap: 4px;
        }
        .cmi-ag-vtab {
            border: none;
            background: transparent;
            color: #334155 !important;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .cmi-ag-vtab.is-active {
            background: #1b5e20 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(27, 94, 32, 0.25);
        }

        .cmi-ag-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }
        .cmi-ag-legend-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        .cmi-ag-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        .cmi-ag-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            margin-bottom: 22px;
        }

        /* FullCalendar v4 Corporate Polish */
        #cmiFullCalendar .fc-toolbar { flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
        #cmiFullCalendar .fc-toolbar h2 { font-size: 19px; font-weight: 800; color: #14532d; text-transform: capitalize; margin: 0; }
        #cmiFullCalendar .fc-button-primary {
            background-color: #1b5e20 !important;
            border-color: #14532d !important;
            color: #ffffff !important;
            font-weight: 700;
            text-transform: capitalize;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            box-shadow: none !important;
        }
        #cmiFullCalendar .fc-button-primary:hover,
        #cmiFullCalendar .fc-button-primary.fc-button-active {
            background-color: #0f3f21 !important;
            color: #ffffff !important;
        }
        #cmiFullCalendar .fc-day-header {
            background: #f0fdf4;
            color: #14532d;
            font-weight: 800;
            font-size: 12px;
            padding: 8px 4px;
            text-transform: uppercase;
        }
        #cmiFullCalendar .fc-today { background: #fefce8 !important; }
        #cmiFullCalendar .fc-event {
            border-radius: 6px;
            padding: 2px 5px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            border: none;
        }

        /* Custom Accessible Modal Overlay (independiente de Materialize para evitar bugs de z-index/selects) */
        .cmi-ag-modal-bg {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9995;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(3px);
            align-items: center;
            justify-content: center;
            padding: 18px;
            overflow-y: auto;
        }
        .cmi-ag-modal-bg.is-open { display: flex; }
        .cmi-ag-modal {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 820px;
            max-height: 92vh;
            overflow-y: auto;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
            border: 1px solid #cbd5e1;
        }
        .cmi-ag-modal-head {
            background: linear-gradient(135deg, #0b2416 0%, #1b5e20 100%);
            color: #ffffff;
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 5;
        }
        .cmi-ag-modal-head h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-ag-modal-close {
            width: 34px; height: 34px; border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
            font-size: 20px; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .cmi-ag-modal-close:hover { background: #dc2626; border-color: #dc2626; }
        .cmi-ag-modal-body { padding: 20px 22px; color: #0f172a; }
        .cmi-ag-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }
        .cmi-ag-form-grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        @media (max-width: 680px) {
            .cmi-ag-form-grid, .cmi-ag-form-grid.cols-3 { grid-template-columns: minmax(0, 1fr); }
        }
        .cmi-ag-field label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .cmi-ag-input, .cmi-ag-sel, .cmi-ag-textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 8px 11px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            background: #ffffff !important;
            height: 40px !important;
            display: block !important;
            margin: 0 !important;
        }
        .cmi-ag-sel[multiple] { height: 108px !important; padding: 6px !important; }
        .cmi-ag-textarea { height: auto !important; min-height: 76px; }
        .cmi-ag-input:focus, .cmi-ag-sel:focus, .cmi-ag-textarea:focus {
            border-color: #1b5e20 !important;
            outline: none;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.14) !important;
        }
        .cmi-ag-section-lbl {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #1b5e20;
            margin: 16px 0 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .cmi-ag-avail {
            margin-top: 10px;
            padding: 10px 13px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
        }
        .cmi-ag-avail.is-ok { background: #ecfdf5; border-color: #86efac; color: #14532d; }
        .cmi-ag-avail.is-conflict { background: #fef2f2; border-color: #fca5a5; color: #991b1b; }
        .cmi-ag-avail.is-shared { background: #f0fdf4; border-color: #22c55e; color: #14532d; }
        .cmi-ag-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .cmi-ag-chip {
            border: 1px solid #cbd5e1; background: #fff; color: #0f172a;
            border-radius: 999px; padding: 4px 10px; font-size: 11.5px; font-weight: 700; cursor: pointer;
        }
        .cmi-ag-chip.is-same { border-color: #16a34a; background: #ecfdf5; color: #14532d; }
        .cmi-ag-chip:hover { border-color: #1b5e20; background: #1b5e20; color: #fff; }

        .cmi-ag-appraisal-box {
            display: none;
            margin-top: 10px;
            padding: 11px 14px;
            border-radius: 10px;
            background: linear-gradient(135deg, #faf5ff, #fefce8);
            border: 1px solid #d8b4fe;
            color: #4c1d95;
            font-size: 12.5px;
            line-height: 1.5;
        }
        .cmi-ag-appraisal-box.is-show { display: block; }
        .cmi-ag-modal-foot {
            padding: 14px 22px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }
        .cmi-ag-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none !important;
        }
        .cmi-ag-btn-primary { background: #1b5e20 !important; color: #ffffff !important; border-color: #14532d !important; }
        .cmi-ag-btn-primary:hover { background: #14532d !important; color: #ffffff !important; }
        .cmi-ag-btn-secondary { background: #ffffff !important; color: #1e293b !important; border-color: #cbd5e1 !important; }
        .cmi-ag-btn-secondary:hover { background: #f1f5f9 !important; }
        .cmi-ag-btn-wa { background: #16a34a !important; color: #ffffff !important; }
        .cmi-ag-btn-blue { background: #1d4ed8 !important; color: #ffffff !important; }
        .cmi-ag-btn-amber { background: #d97706 !important; color: #ffffff !important; }
        .cmi-ag-btn-red { background: #dc2626 !important; color: #ffffff !important; }

        .cmi-badge-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap;
        }
    </style>
@endsection

@section('breadcrumbs')
    <li><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li class="active">Agenda de Visitas y Citas</li>
@endsection

@section('content')
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'event',
        'title' => 'Calendario de Visitas y Citas',
        'subtitle' => 'Agenda visitas a inmuebles, citas en oficina, inspecciones de avalúos R.A.A. o en otro lugar con control automático de cruces, Google Calendar y notificaciones al equipo.',
        'actions' => [
            ['label' => 'Nueva Cita / Visita', 'url' => 'javascript:cmiOpenCreateModal()', 'icon' => 'add_circle', 'primary' => true],
            ['label' => 'Google Calendar', 'url' => 'https://calendar.google.com/calendar/u/0/r', 'icon' => 'open_in_new', 'blank' => true],
            ['label' => 'Notificaciones', 'url' => route('backoffice.notification.index'), 'icon' => 'notifications_active'],
            ['label' => 'Papelera (' . $kpis['trashed'] . ')', 'url' => route('backoffice.agenda.restore'), 'icon' => 'restore_from_trash'],
        ],
    ])

    {{-- KPIs --}}
    <div class="cmi-ag-kpis">
        <div class="cmi-ag-kpi">
            <div>
                <div class="cmi-ag-kpi-val">{{ $kpis['today'] }}</div>
                <div class="cmi-ag-kpi-lbl">Citas / Visitas Hoy</div>
            </div>
            <span class="cmi-ag-kpi-ico" style="background:#ecfdf5;color:#1b5e20;"><i class="material-icons">today</i></span>
        </div>
        <div class="cmi-ag-kpi">
            <div>
                <div class="cmi-ag-kpi-val">{{ $kpis['upcoming'] }}</div>
                <div class="cmi-ag-kpi-lbl">Próximos 7 Días</div>
            </div>
            <span class="cmi-ag-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">date_range</i></span>
        </div>
        <div class="cmi-ag-kpi">
            <div>
                <div class="cmi-ag-kpi-val">{{ $kpis['pending'] }}</div>
                <div class="cmi-ag-kpi-lbl">Pendientes por Confirmar</div>
            </div>
            <span class="cmi-ag-kpi-ico" style="background:#fef3c7;color:#b45309;"><i class="material-icons">schedule</i></span>
        </div>
        <div class="cmi-ag-kpi">
            <div>
                <div class="cmi-ag-kpi-val">{{ $kpis['confirmed'] }}</div>
                <div class="cmi-ag-kpi-lbl">Confirmadas y Realizadas</div>
            </div>
            <span class="cmi-ag-kpi-ico" style="background:#f3e8ff;color:#7e22ce;"><i class="material-icons">check_circle</i></span>
        </div>
    </div>

    {{-- Barra de filtros + Selector Vista Calendario / Lista --}}
    <div class="cmi-ag-toolbar">
        <div class="cmi-ag-filters">
            <select id="fltType" class="cmi-ag-select browser-default">
                <option value="all">Todos los tipos</option>
                @foreach($typeOptions as $k => $t)
                    <option value="{{ $k }}">{{ $t['label'] }}</option>
                @endforeach
            </select>
            <select id="fltStatus" class="cmi-ag-select browser-default">
                <option value="all">Todos los estados</option>
                @foreach($statusOptions as $k => $s)
                    <option value="{{ $k }}">{{ $s['label'] }}</option>
                @endforeach
            </select>
            <select id="fltAgent" class="cmi-ag-select browser-default">
                <option value="0">Todos los agentes</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->fullname ?: $u->name }}</option>
                @endforeach
            </select>
            <select id="fltProperty" class="cmi-ag-select browser-default" style="max-width:240px;">
                <option value="0">Todos los inmuebles</option>
                @foreach($properties as $pr)
                    <option value="{{ $pr->id }}">Cód. {{ $pr->code }} — {{ \Illuminate\Support\Str::limit($pr->title, 34) }}</option>
                @endforeach
            </select>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <div class="cmi-ag-view-tabs">
                <button type="button" class="cmi-ag-vtab is-active" id="btnViewCal"><i class="material-icons" style="font-size:17px;">calendar_month</i> Calendario</button>
                <button type="button" class="cmi-ag-vtab" id="btnViewList"><i class="material-icons" style="font-size:17px;">view_list</i> Lista ({{ $appointments->count() }})</button>
            </div>
            <button type="button" class="cmi-ag-btn cmi-ag-btn-primary" onclick="cmiOpenCreateModal()">
                <i class="material-icons" style="font-size:18px;">add</i> Agendar Cita
            </button>
        </div>
    </div>

    {{-- Leyenda de colores --}}
    <div class="cmi-ag-legend">
        @foreach($typeOptions as $k => $t)
            <span class="cmi-ag-legend-pill">
                <span class="cmi-ag-dot" style="background:{{ $t['color'] }};"></span> {{ $t['label'] }}
            </span>
        @endforeach
        <span class="cmi-ag-legend-pill" style="border-color:#d8b4fe;background:#faf5ff;color:#581c87;">
            <i class="material-icons" style="font-size:14px;">verified_user</i> Avalúos Certificados: WhatsApp +57 310 867 7862 · avaluadorfernandoperez@gmail.com
        </span>
    </div>

    {{-- VISTA 1: FULLCALENDAR INTERACTIVO --}}
    <div class="cmi-ag-panel" id="panelCalendar">
        <div id="cmiFullCalendar"></div>
    </div>

    {{-- VISTA 2: TABLA DATATABLE ESTANDARIZADA --}}
    <div class="cmi-ag-panel" id="panelList" style="display:none;">
        <table id="appointments-table" class="display responsive nowrap" style="width:100%;">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Fecha / Hora</th>
                    <th>Título y Tipo</th>
                    <th>Inmueble / Servicio</th>
                    <th>Lugar</th>
                    <th>Contacto y Agente</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $ap)
                    @php
                        $tm = $ap->typeMeta();
                        $sm = $ap->statusMeta();
                    @endphp
                    <tr>
                        <td><strong>{{ $ap->code ?: ('#' . $ap->id) }}</strong></td>
                        <td data-order="{{ $ap->dateString() }} {{ $ap->start_time }}">
                            <strong>{{ $ap->dateString() }}</strong><br>
                            <small style="color:#475569;">{{ $ap->start_time }} – {{ $ap->resolvedEndTime() }}</small>
                        </td>
                        <td>
                            <div style="font-weight:700;color:#0f172a;">{{ \Illuminate\Support\Str::limit($ap->title, 48) }}</div>
                            <span class="cmi-badge-pill" style="background:{{ $tm['bg'] }};color:{{ $tm['color'] }};border:1px solid {{ $tm['border'] }};">{{ $tm['label'] }}</span>
                        </td>
                        <td>
                            @if($ap->property)
                                <div><strong>Inmueble:</strong> Cód. {{ $ap->property->code }}</div>
                            @endif
                            @if($ap->service)
                                <div><strong>Servicio:</strong> {{ \Illuminate\Support\Str::limit($ap->service->name, 34) }}</div>
                            @endif
                            @if(!$ap->property && !$ap->service)
                                <span style="color:#64748b;">General</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($ap->resolvedLocationAddress(), 42) }}</td>
                        <td>
                            <div><strong>{{ $ap->resolvedClientDisplay() }}</strong></div>
                            @if($ap->resolvedClientPhone())
                                <small style="color:#15803d;">Tel: {{ $ap->resolvedClientPhone() }}</small><br>
                            @endif
                            <small style="color:#1e40af;font-weight:700;">Agente(s): {{ $ap->resolvedAgentNames() }}</small>
                        </td>
                        <td>
                            <span class="cmi-badge-pill" style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">{{ $sm['label'] }}</span>
                        </td>
                        <td>
                            <div style="display:inline-flex;gap:5px;flex-wrap:wrap;">
                                <a href="{{ route('backoffice.agenda.show', $ap->id) }}" class="btn btn-small green darken-3 white-text" style="padding:0 9px;height:28px;line-height:28px;" title="Ver detalle">Ver</a>
                                <button type="button" class="btn btn-small blue darken-2 white-text" style="padding:0 9px;height:28px;line-height:28px;" onclick="cmiOpenEditById({{ $ap->id }})" title="Editar">Editar</button>
                                @if($ap->googleCalendarUrl())
                                    <a href="{{ $ap->googleCalendarUrl() }}" target="_blank" rel="noopener" class="btn btn-small teal darken-2 white-text" style="padding:0 9px;height:28px;line-height:28px;" title="Google Calendar">GCal</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- MODAL 1: CREAR / EDITAR CITA O VISITA --}}
    <div class="cmi-ag-modal-bg" id="cmiFormModal" role="dialog" aria-modal="true">
        <div class="cmi-ag-modal">
            <div class="cmi-ag-modal-head">
                <h5 id="cmiFormModalTitle"><i class="material-icons">event_available</i> Agendar Nueva Visita o Cita</h5>
                <button type="button" class="cmi-ag-modal-close" onclick="cmiCloseModal('cmiFormModal')">&times;</button>
            </div>
            <form id="cmiAppointmentForm">
                @csrf
                <input type="hidden" id="ap_id" value="">
                <div class="cmi-ag-modal-body">
                    <div class="cmi-ag-form-grid">
                        <div class="cmi-ag-field" style="grid-column:1 / -1;">
                            <label for="ap_title">Título de la Cita o Visita *</label>
                            <input type="text" id="ap_title" name="title" class="cmi-ag-input browser-default" placeholder="Ej: Visita Apartamento Cód. 144 — Familia Gómez / Cita en oficina firma contrato" required>
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_type">Tipo de Cita *</label>
                            <select id="ap_type" name="appointment_type" class="cmi-ag-sel browser-default" required>
                                @foreach($typeOptions as $k => $t)
                                    <option value="{{ $k }}">{{ $t['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_location_type">Lugar de la Cita *</label>
                            <select id="ap_location_type" name="location_type" class="cmi-ag-sel browser-default" required>
                                @foreach($locationOptions as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-ag-field" style="grid-column:1 / -1;">
                            <label for="ap_location_address">Dirección / Enlace de Reunión</label>
                            <input type="text" id="ap_location_address" name="location_address" class="cmi-ag-input browser-default" placeholder="Se autocompleta con la oficina o el inmueble, o ingresa otra dirección / link de Meet">
                        </div>
                    </div>

                    <div class="cmi-ag-section-lbl"><i class="material-icons" style="font-size:16px;">schedule</i> Fecha, Horario y Comprobación de Cruces</div>
                    <div class="cmi-ag-form-grid cols-3">
                        <div class="cmi-ag-field">
                            <label for="ap_date">Fecha *</label>
                            <input type="date" id="ap_date" name="appointment_date" class="cmi-ag-input browser-default" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_time">Hora Inicio *</label>
                            <input type="time" id="ap_time" name="start_time" class="cmi-ag-input browser-default" value="10:00" required>
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_duration">Duración (min)</label>
                            <select id="ap_duration" name="duration_minutes" class="cmi-ag-sel browser-default">
                                <option value="30">30 minutos</option>
                                <option value="45">45 minutos</option>
                                <option value="60" selected>60 minutos (1 hora)</option>
                                <option value="90">90 minutos</option>
                                <option value="120">120 minutos (2 horas)</option>
                            </select>
                        </div>
                    </div>

                    <div id="apAvailBox" class="cmi-ag-avail">Selecciona fecha y hora para comprobar disponibilidad en tiempo real...</div>
                    <div id="apAvailSlots" class="cmi-ag-chips"></div>

                    <div class="cmi-ag-section-lbl"><i class="material-icons" style="font-size:16px;">apartment</i> Inmueble, Servicio y Personas Relacionadas</div>
                    <div class="cmi-ag-form-grid">
                        <div class="cmi-ag-field">
                            <label for="ap_property_id">Inmueble Relacionado (opcional si es oficina/otro lugar)</label>
                            <select id="ap_property_id" name="property_id" class="cmi-ag-sel browser-default">
                                <option value="">— Sin inmueble específico —</option>
                                @foreach($properties as $pr)
                                    <option value="{{ $pr->id }}" data-address="{{ e($pr->address) }}" data-agent="{{ $pr->agent_id }}" data-code="{{ e($pr->code) }}">
                                        Cód. {{ $pr->code }} · {{ \Illuminate\Support\Str::limit($pr->title, 52) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_service_id">Servicio Relacionado (opcional)</label>
                            <select id="ap_service_id" name="service_id" class="cmi-ag-sel browser-default">
                                <option value="">— Sin servicio específico —</option>
                                @foreach($services as $sv)
                                    <option value="{{ $sv->id }}" data-appraisal="{{ \App\Support\AppraisalContact::isAppraisalService($sv) ? '1' : '0' }}">
                                        {{ $sv->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="apPropAgentsBanner" style="display:none;margin-top:10px;padding:10px 14px;border-radius:10px;background:#ecfdf5;border:1px solid #86efac;color:#14532d;font-size:12.5px;line-height:1.45;">
                        <strong><i class="material-icons" style="font-size:15px;vertical-align:middle;">group</i> Agente(s) asociados al inmueble:</strong>
                        <span id="apPropAgentsNames" style="font-weight:800;"></span>
                        <div style="font-size:11.5px;color:#166534;margin-top:2px;">Se asociarán automáticamente a esta cita en la plataforma, recibirán notificación interna y quedarán invitados en Google Calendar.</div>
                    </div>

                    <div id="apAppraisalBox" class="cmi-ag-appraisal-box">
                        <strong><i class="material-icons" style="font-size:15px;vertical-align:middle;">verified_user</i> Canal Directo de Avalúos Certificados R.A.A. vinculado automáticamente:</strong><br>
                        WhatsApp: <a href="{{ \App\Support\AppraisalContact::whatsappUrl() }}" target="_blank" style="color:#15803d;font-weight:800;">+57 310 867 7862</a> ·
                        Correo: <a href="mailto:avaluadorfernandoperez@gmail.com" style="color:#4c1d95;font-weight:800;">avaluadorfernandoperez@gmail.com</a> ·
                        Web: <a href="https://www.avaluadorfernandoperez.com" target="_blank" style="color:#1d4ed8;font-weight:800;">www.avaluadorfernandoperez.com</a>
                    </div>

                    <div class="cmi-ag-form-grid" style="margin-top:12px;">
                        <div class="cmi-ag-field">
                            <label for="ap_agent_id">Agente / Asesor Responsable *</label>
                            <select id="ap_agent_id" name="agent_id" class="cmi-ag-sel browser-default">
                                @foreach($users as $u)
                                    @php $uPos = $u->positions ? $u->positions->pluck('name')->first() : null; @endphp
                                    <option value="{{ $u->id }}" {{ auth()->id() == $u->id ? 'selected' : '' }}>
                                        {{ $u->fullname ?: $u->name }}{{ $uPos ? (' — ' . $uPos) : '' }}{{ $u->document ? (' · Doc. ' . $u->document) : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_client_user_id">Persona / Cliente Registrado (opcional)</label>
                            <select id="ap_client_user_id" name="client_user_id" class="cmi-ag-sel browser-default">
                                <option value="">— Visitante externo / escribir abajo —</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" data-name="{{ e($u->fullname ?: $u->name) }}" data-phone="{{ e($u->phone) }}" data-email="{{ e($u->email) }}">
                                        {{ $u->fullname ?: $u->name }} {{ $u->document ? ('· ' . $u->document) : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="cmi-ag-form-grid cols-3" style="margin-top:12px;">
                        <div class="cmi-ag-field">
                            <label for="ap_client_name">Nombre Contacto / Visitante</label>
                            <input type="text" id="ap_client_name" name="client_name" class="cmi-ag-input browser-default" placeholder="Nombre completo">
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_client_phone">Celular / WhatsApp</label>
                            <input type="text" id="ap_client_phone" name="client_phone" class="cmi-ag-input browser-default" placeholder="3101234567">
                        </div>
                        <div class="cmi-ag-field">
                            <label for="ap_client_email">Correo Electrónico</label>
                            <input type="email" id="ap_client_email" name="client_email" class="cmi-ag-input browser-default" placeholder="correo@ejemplo.com">
                        </div>
                    </div>

                    <div class="cmi-ag-form-grid" style="margin-top:12px;">
                        <div class="cmi-ag-field">
                            <label for="ap_attendees">Otras Personas Participantes (Ctrl+clic para varios)</label>
                            <select id="ap_attendees" name="attendees_ids[]" class="cmi-ag-sel browser-default" multiple>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->fullname ?: $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <div class="cmi-ag-form-grid" style="margin-bottom:10px;">
                                <div class="cmi-ag-field">
                                    <label for="ap_status">Estado</label>
                                    <select id="ap_status" name="status" class="cmi-ag-sel browser-default">
                                        @foreach($statusOptions as $k => $s)
                                            <option value="{{ $k }}" {{ $k === 'confirmada' ? 'selected' : '' }}>{{ $s['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="cmi-ag-field">
                                    <label for="ap_priority">Prioridad</label>
                                    <select id="ap_priority" name="priority" class="cmi-ag-sel browser-default">
                                        @foreach($priorityOptions as $k => $pr)
                                            <option value="{{ $k }}">{{ $pr['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;padding:9px 11px;border-radius:9px;background:#f0fdf4;border:1px solid #86efac;color:#14532d;font-size:12.5px;font-weight:700;">
                                <input type="checkbox" id="ap_send_notif" name="send_notification" value="1" checked style="position:static;opacity:1;pointer-events:auto;margin-top:3px;width:16px;height:16px;accent-color:#1b5e20;">
                                <span>Enviar notificación interna al Dashboard y Modal de Inicio (con confirmación de lectura) al agente, participantes y administradores.</span>
                            </label>
                        </div>
                    </div>

                    <div class="cmi-ag-field" style="margin-top:12px;">
                        <label for="ap_notes">Observaciones / Notas de la Cita</label>
                        <textarea id="ap_notes" name="notes" class="cmi-ag-textarea browser-default" placeholder="Instrucciones de acceso, documentos requeridos, comentarios del cliente..."></textarea>
                    </div>
                </div>

                <div class="cmi-ag-modal-foot">
                    <button type="button" class="cmi-ag-btn cmi-ag-btn-secondary" onclick="cmiCloseModal('cmiFormModal')">Cancelar</button>
                    <button type="submit" id="apSubmitBtn" class="cmi-ag-btn cmi-ag-btn-primary">
                        <i class="material-icons" style="font-size:18px;">save</i> Guardar y Notificar
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: DETALLE RÁPIDO DE EVENTO AL HACER CLIC EN EL CALENDARIO --}}
    <div class="cmi-ag-modal-bg" id="cmiDetailModal" role="dialog" aria-modal="true">
        <div class="cmi-ag-modal" style="max-width:640px;">
            <div class="cmi-ag-modal-head">
                <h5 id="detTitle"><i class="material-icons">event_note</i> Detalle de Cita</h5>
                <button type="button" class="cmi-ag-modal-close" onclick="cmiCloseModal('cmiDetailModal')">&times;</button>
            </div>
            <div class="cmi-ag-modal-body" id="detBody"></div>
            <div class="cmi-ag-modal-foot" id="detFoot"></div>
        </div>
    </div>
@endsection

@section('foot')
    <script src="{{ asset('assets/backoffice/vendors/fullcalendar/js/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/vendors/fullcalendar/daygrid/daygrid.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/vendors/fullcalendar/timegrid/timegrid.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/vendors/fullcalendar/interaction/interaction.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/vendors/fullcalendar/locales/es.js') }}"></script>
    <script src="{{ asset('libs/DataTables/datatables.min.js') }}"></script>
    <script>
    (function () {
        var CSRF = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : @json(csrf_token());
        var OFFICE_ADDR = @json($officeAddress);
        var PROP_AGENTS_MAP = @json($propertyAgentsMap ?? []);
        var EVENTS_URL = @json(route('backoffice.agenda.events'));
        var AVAIL_URL = @json(route('backoffice.agenda.availability'));
        var STORE_URL = @json(route('backoffice.agenda.store'));
        var SHOW_BASE = @json(url('agenda'));
        var calendar = null;
        var currentDetailEvent = null;
        var slotAvailable = true;

        function esc(s) {
            return String(s || '').replace(/[&<>"']/g, function (m) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
            });
        }

        window.cmiCloseModal = function (id) {
            var el = document.getElementById(id);
            if (el) el.classList.remove('is-open');
        };

        function openModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.add('is-open');
        }

        // Inicializar FullCalendar v4
        function initCalendar() {
            var calEl = document.getElementById('cmiFullCalendar');
            if (!calEl || typeof FullCalendar === 'undefined') return;

            calendar = new FullCalendar.Calendar(calEl, {
                plugins: ['dayGrid', 'timeGrid', 'interaction'],
                locale: 'es',
                defaultView: window.innerWidth < 768 ? 'timeGridDay' : 'dayGridMonth',
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Día' },
                navLinks: true,
                editable: true,
                eventLimit: true,
                minTime: '06:00:00',
                maxTime: '21:00:00',
                events: function (info, successCallback, failureCallback) {
                    var params = new URLSearchParams({
                        start: info.startStr.slice(0, 10),
                        end: info.endStr.slice(0, 10),
                        appointment_type: document.getElementById('fltType').value,
                        status: document.getElementById('fltStatus').value,
                        agent_id: document.getElementById('fltAgent').value,
                        property_id: document.getElementById('fltProperty').value
                    });
                    fetch(EVENTS_URL + '?' + params.toString(), { headers: { 'Accept': 'application/json' } })
                        .then(function (r) { return r.json(); })
                        .then(successCallback)
                        .catch(failureCallback);
                },
                dateClick: function (info) {
                    var d = info.dateStr.slice(0, 10);
                    var t = info.dateStr.length >= 16 ? info.dateStr.slice(11, 16) : '10:00';
                    window.cmiOpenCreateModal(d, t);
                },
                eventClick: function (info) {
                    info.jsEvent.preventDefault();
                    showEventDetail(info.event.extendedProps, info.event.title);
                },
                eventDrop: function (info) {
                    var ev = info.event;
                    var ep = ev.extendedProps;
                    var dt = ev.start;
                    var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
                    var newDate = dt.getFullYear() + '-' + pad(dt.getMonth() + 1) + '-' + pad(dt.getDate());
                    var newTime = pad(dt.getHours()) + ':' + pad(dt.getMinutes());

                    fetch(ep.update_url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF
                        },
                        body: JSON.stringify({
                            _method: 'PUT',
                            quick_reschedule: true,
                            appointment_date: newDate,
                            start_time: newTime
                        })
                    })
                    .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                    .then(function (res) {
                        if (!res.ok || !res.data.ok) {
                            info.revert();
                            Swal.fire('Cruce detectado', res.data.message || 'No se pudo reprogramar a ese horario.', 'warning');
                        } else {
                            calendar.refetchEvents();
                            Swal.fire({ icon: 'success', title: 'Cita reprogramada', text: 'Se actualizó el calendario y se notificó al equipo.', timer: 2200, showConfirmButton: false });
                        }
                    })
                    .catch(function () { info.revert(); });
                }
            });
            calendar.render();
        }

        // Recargar eventos al cambiar filtros
        ['fltType', 'fltStatus', 'fltAgent', 'fltProperty'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('change', function () { if (calendar) calendar.refetchEvents(); });
        });

        // Alternar Calendario / Lista DataTable
        var dtInit = false;
        document.getElementById('btnViewCal').addEventListener('click', function () {
            this.classList.add('is-active');
            document.getElementById('btnViewList').classList.remove('is-active');
            document.getElementById('panelCalendar').style.display = 'block';
            document.getElementById('panelList').style.display = 'none';
            if (calendar) calendar.updateSize();
        });
        document.getElementById('btnViewList').addEventListener('click', function () {
            this.classList.add('is-active');
            document.getElementById('btnViewCal').classList.remove('is-active');
            document.getElementById('panelCalendar').style.display = 'none';
            document.getElementById('panelList').style.display = 'block';
            if (!dtInit && window.jQuery && jQuery.fn.DataTable) {
                dtInit = true;
                jQuery('#appointments-table').DataTable({
                    responsive: true,
                    order: [[1, 'desc']],
                    pageLength: 15,
                    dom: 'Bfrtip',
                    buttons: ['pdfHtml5', 'excelHtml5', 'csvHtml5', 'print', 'copyHtml5']
                });
            }
        });

        // Sincronizar campos dinámicos dentro del modal
        function syncAppraisalBanner() {
            var typeVal = document.getElementById('ap_type').value;
            var svcSel = document.getElementById('ap_service_id');
            var svcOpt = svcSel.options[svcSel.selectedIndex];
            var isApp = (typeVal === 'avaluo_inspeccion') || (svcOpt && svcOpt.getAttribute('data-appraisal') === '1');
            document.getElementById('apAppraisalBox').classList.toggle('is-show', !!isApp);
        }

        document.getElementById('ap_type').addEventListener('change', function () {
            var locSel = document.getElementById('ap_location_type');
            if (this.value === 'visita_inmueble') locSel.value = 'inmueble';
            else if (this.value === 'cita_oficina') locSel.value = 'oficina';
            else if (this.value === 'cita_otro_lugar') locSel.value = 'otro_lugar';
            else if (this.value === 'cita_virtual') locSel.value = 'virtual';
            locSel.dispatchEvent(new Event('change'));
            syncAppraisalBanner();
        });

        document.getElementById('ap_location_type').addEventListener('change', function () {
            var addr = document.getElementById('ap_location_address');
            if (this.value === 'oficina') {
                addr.value = OFFICE_ADDR;
            } else if (this.value === 'virtual') {
                addr.value = 'Reunión Virtual (Google Meet / Videollamada)';
            } else if (this.value === 'inmueble') {
                var pSel = document.getElementById('ap_property_id');
                var opt = pSel.options[pSel.selectedIndex];
                if (opt && opt.getAttribute('data-address')) addr.value = opt.getAttribute('data-address');
            }
        });

        function syncPropertyAgentsUI(propId, autoSelectFields) {
            var banner = document.getElementById('apPropAgentsBanner');
            var namesEl = document.getElementById('apPropAgentsNames');
            if (!banner || !namesEl) return;
            var meta = propId && PROP_AGENTS_MAP ? PROP_AGENTS_MAP[String(propId)] : null;
            if (meta && Array.isArray(meta.agent_ids) && meta.agent_ids.length > 0) {
                namesEl.textContent = meta.agents_label || '';
                banner.style.display = 'block';
                if (autoSelectFields) {
                    if (meta.primary_agent_id) {
                        document.getElementById('ap_agent_id').value = String(meta.primary_agent_id);
                    }
                    var attSel = document.getElementById('ap_attendees');
                    if (attSel) {
                        var agStrs = meta.agent_ids.map(String);
                        Array.prototype.forEach.call(attSel.options, function (o) {
                            if (agStrs.indexOf(o.value) !== -1) o.selected = true;
                        });
                    }
                }
            } else {
                banner.style.display = 'none';
                namesEl.textContent = '';
            }
        }

        document.getElementById('ap_property_id').addEventListener('change', function () {
            var opt = this.options[this.selectedIndex];
            if (opt && opt.value) {
                var addr = opt.getAttribute('data-address');
                if (addr && document.getElementById('ap_location_type').value === 'inmueble') {
                    document.getElementById('ap_location_address').value = addr;
                }
                var ag = opt.getAttribute('data-agent');
                if (ag) document.getElementById('ap_agent_id').value = ag;
                if (!document.getElementById('ap_title').value.trim()) {
                    document.getElementById('ap_title').value = 'Visita Inmueble Cód. ' + (opt.getAttribute('data-code') || '');
                }
            }
            syncPropertyAgentsUI(this.value, true);
            checkModalAvailability();
        });

        document.getElementById('ap_service_id').addEventListener('change', function () {
            var opt = this.options[this.selectedIndex];
            if (opt && opt.getAttribute('data-appraisal') === '1') {
                document.getElementById('ap_type').value = 'avaluo_inspeccion';
            }
            syncAppraisalBanner();
        });

        document.getElementById('ap_client_user_id').addEventListener('change', function () {
            var opt = this.options[this.selectedIndex];
            if (opt && opt.value) {
                document.getElementById('ap_client_name').value = opt.getAttribute('data-name') || '';
                document.getElementById('ap_client_phone').value = opt.getAttribute('data-phone') || '';
                document.getElementById('ap_client_email').value = opt.getAttribute('data-email') || '';
            }
        });

        // Comprobación de disponibilidad en tiempo real dentro del modal
        function checkModalAvailability() {
            var date = document.getElementById('ap_date').value;
            var time = document.getElementById('ap_time').value;
            var dur = document.getElementById('ap_duration').value;
            var propId = document.getElementById('ap_property_id').value;
            var ignoreId = document.getElementById('ap_id').value;
            var box = document.getElementById('apAvailBox');
            var chips = document.getElementById('apAvailSlots');
            if (!date || !time) return;

            box.className = 'cmi-ag-avail';
            box.textContent = 'Verificando cruces en agenda...';
            chips.innerHTML = '';

            var qs = new URLSearchParams({
                date: date,
                time: time,
                duration_minutes: dur || '60',
                property_id: propId || '0',
                ignore_id: ignoreId || '0'
            });

            fetch(AVAIL_URL + '?' + qs.toString(), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    slotAvailable = !!data.available;
                    box.className = 'cmi-ag-avail ' + (!data.available ? 'is-conflict' : (data.status === 'shared_same_property' ? 'is-shared' : 'is-ok'));
                    box.textContent = data.message || '';

                    var slots = Array.isArray(data.suggested_slots) ? data.suggested_slots : [];
                    chips.innerHTML = slots.map(function (s) {
                        return '<button type="button" class="cmi-ag-chip ' + (s.same_property ? 'is-same' : '') + '" data-t="' + esc(s.time) + '">'
                            + (s.same_property ? '★ ' : '') + esc(s.label) + '</button>';
                    }).join('');
                    chips.querySelectorAll('[data-t]').forEach(function (b) {
                        b.addEventListener('click', function () {
                            document.getElementById('ap_time').value = this.getAttribute('data-t');
                            checkModalAvailability();
                        });
                    });
                })
                .catch(function () { slotAvailable = true; });
        }

        ['ap_date', 'ap_time', 'ap_duration'].forEach(function (id) {
            document.getElementById(id).addEventListener('change', checkModalAvailability);
        });

        window.cmiOpenCreateModal = function (prefillDate, prefillTime) {
            document.getElementById('cmiAppointmentForm').reset();
            document.getElementById('ap_id').value = '';
            document.getElementById('cmiFormModalTitle').innerHTML = '<i class="material-icons">event_available</i> Agendar Nueva Visita o Cita';
            document.getElementById('ap_date').value = prefillDate || @json(date('Y-m-d', strtotime('+1 day')));
            document.getElementById('ap_time').value = prefillTime || '10:00';
            document.getElementById('ap_status').value = 'confirmada';
            document.getElementById('ap_send_notif').checked = true;
            syncAppraisalBanner();
            syncPropertyAgentsUI('', false);
            openModal('cmiFormModal');
            checkModalAvailability();
        };

        window.cmiOpenEditById = function (id) {
            fetch(SHOW_BASE + '/' + id, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res && res.appointment) {
                        openEditModal(res.appointment.extendedProps, res.appointment.title);
                    }
                });
        };

        function openEditModal(ep, title) {
            window.cmiCloseModal('cmiDetailModal');
            document.getElementById('ap_id').value = ep.id;
            document.getElementById('cmiFormModalTitle').innerHTML = '<i class="material-icons">edit_calendar</i> Editar Cita ' + esc(ep.code || ('#' + ep.id));
            document.getElementById('ap_title').value = title || '';
            document.getElementById('ap_type').value = ep.appointment_type || 'visita_inmueble';
            document.getElementById('ap_location_type').value = ep.location_type || 'oficina';
            document.getElementById('ap_location_address').value = ep.location_address || '';
            document.getElementById('ap_date').value = ep.date || '';
            document.getElementById('ap_time').value = ep.start_time || '10:00';
            document.getElementById('ap_duration').value = String(ep.duration_minutes || 60);
            document.getElementById('ap_status').value = ep.status || 'pendiente';
            document.getElementById('ap_priority').value = ep.priority || 'normal';
            document.getElementById('ap_property_id').value = ep.property_id ? String(ep.property_id) : '';
            document.getElementById('ap_service_id').value = ep.service_id ? String(ep.service_id) : '';
            document.getElementById('ap_agent_id').value = ep.agent_id ? String(ep.agent_id) : '';
            document.getElementById('ap_client_user_id').value = ep.client_user_id ? String(ep.client_user_id) : '';
            document.getElementById('ap_client_name').value = ep.client_name || '';
            document.getElementById('ap_client_phone').value = ep.client_phone || '';
            document.getElementById('ap_client_email').value = ep.client_email || '';
            document.getElementById('ap_notes').value = ep.notes || '';
            var attSel = document.getElementById('ap_attendees');
            var ids = Array.isArray(ep.attendees_ids) ? ep.attendees_ids.map(String) : [];
            Array.prototype.forEach.call(attSel.options, function (o) { o.selected = ids.indexOf(o.value) !== -1; });
            syncAppraisalBanner();
            syncPropertyAgentsUI(ep.property_id ? String(ep.property_id) : '', false);
            openModal('cmiFormModal');
            checkModalAvailability();
        }

        // Guardar (crear o editar) por AJAX
        document.getElementById('cmiAppointmentForm').addEventListener('submit', function (e) {
            e.preventDefault();
            var id = document.getElementById('ap_id').value;
            var url = id ? (SHOW_BASE + '/' + id) : STORE_URL;
            var fd = new FormData(this);
            if (id) fd.append('_method', 'PUT');

            var btn = document.getElementById('apSubmitBtn');
            btn.disabled = true;
            fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: fd
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                btn.disabled = false;
                if (!res.ok || !res.data.ok) {
                    Swal.fire('Revisa el horario o campos', res.data.message || 'No se pudo guardar la cita.', 'warning');
                    return;
                }
                window.cmiCloseModal('cmiFormModal');
                if (calendar) calendar.refetchEvents();
                Swal.fire({
                    icon: 'success',
                    title: id ? 'Cita actualizada' : '¡Cita agendada!',
                    html: '<p>' + esc(res.data.message) + '</p>'
                        + (res.data.gcal_url ? '<p style="margin-top:10px;"><a href="' + esc(res.data.gcal_url) + '" target="_blank" style="display:inline-block;padding:8px 14px;background:#1b5e20;color:#fff;border-radius:8px;text-decoration:none;font-weight:700;">Abrir en Google Calendar</a></p>' : ''),
                    confirmButtonColor: '#1b5e20'
                }).then(function () {
                    if (!id) window.location.reload();
                });
            })
            .catch(function () {
                btn.disabled = false;
                Swal.fire('Error', 'Ocurrió un error al comunicarse con el servidor.', 'error');
            });
        });

        function showEventDetail(ep, title) {
            currentDetailEvent = { ep: ep, title: title };
            document.getElementById('detTitle').innerHTML = '<i class="material-icons">event_note</i> ' + esc(ep.code || '') + ' · ' + esc(title);
            var html = '<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">'
                + '<span class="cmi-badge-pill" style="background:' + esc(ep.status_bg) + ';color:' + esc(ep.status_color) + ';">' + esc(ep.status_label) + '</span>'
                + '<span class="cmi-badge-pill" style="background:#f1f5f9;color:#0f172a;">' + esc(ep.type_label) + '</span>'
                + (ep.is_appraisal ? '<span class="cmi-badge-pill" style="background:#faf5ff;color:#7e22ce;border:1px solid #d8b4fe;">Avalúos R.A.A. · 3108677862</span>' : '')
                + '</div>'
                + '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13.5px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:11px;padding:14px;margin-bottom:12px;">'
                + '<div><small style="color:#64748b;display:block;font-weight:700;">FECHA Y HORA</small><strong>' + esc(ep.date) + ' · ' + esc(ep.start_time) + ' – ' + esc(ep.end_time) + '</strong></div>'
                + '<div><small style="color:#64748b;display:block;font-weight:700;">AGENTE(S) A CARGO</small><strong>' + esc(ep.agent_name || 'Sin asignar') + '</strong>'
                + (Array.isArray(ep.agents_list) && ep.agents_list.length > 0 ? '<div style="font-size:11px;color:#15803d;margin-top:2px;">✓ Invitados automáticamente en Google Calendar</div>' : '')
                + '</div>'
                + '<div style="grid-column:1 / -1;"><small style="color:#64748b;display:block;font-weight:700;">LUGAR (' + esc(ep.location_label) + ')</small><strong>' + esc(ep.location_address) + '</strong></div>'
                + '<div><small style="color:#64748b;display:block;font-weight:700;">CONTACTO / CLIENTE</small><strong>' + esc(ep.client_name) + '</strong>' + (ep.client_phone ? '<br>' + esc(ep.client_phone) : '') + (ep.client_email ? '<br>' + esc(ep.client_email) : '') + '</div>'
                + '<div><small style="color:#64748b;display:block;font-weight:700;">VINCULADO A</small>'
                + (ep.property_label ? ('<div><a href="' + esc(ep.property_url) + '" target="_blank" style="color:#1b5e20;font-weight:700;">' + esc(ep.property_label) + '</a></div>') : '')
                + (ep.service_name ? ('<div>Servicio: <strong>' + esc(ep.service_name) + '</strong></div>') : '')
                + (!ep.property_label && !ep.service_name ? 'Consulta / Oficina' : '')
                + '</div>'
                + '</div>';
            if (ep.notes) {
                html += '<div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:12px;font-size:13px;"><strong>Observaciones:</strong><br>' + esc(ep.notes) + '</div>';
            }
            document.getElementById('detBody').innerHTML = html;

            var foot = '';
            if (ep.status !== 'confirmada') {
                foot += '<button type="button" class="cmi-ag-btn cmi-ag-btn-primary" onclick="cmiQuickStatus(\'confirmada\')">Confirmar</button>';
            }
            if (ep.status !== 'realizada') {
                foot += '<button type="button" class="cmi-ag-btn cmi-ag-btn-blue" onclick="cmiQuickStatus(\'realizada\')">Marcar Realizada</button>';
            }
            if (ep.status !== 'cancelada') {
                foot += '<button type="button" class="cmi-ag-btn cmi-ag-btn-amber" onclick="cmiQuickStatus(\'cancelada\')">Cancelar Cita</button>';
            }
            if (ep.gcal_url) {
                foot += '<a href="' + esc(ep.gcal_url) + '" target="_blank" rel="noopener" class="cmi-ag-btn cmi-ag-btn-secondary">Google Calendar</a>';
            }
            if (ep.wa_client_url) {
                foot += '<a href="' + esc(ep.wa_client_url) + '" target="_blank" rel="noopener" class="cmi-ag-btn cmi-ag-btn-wa">WhatsApp Cliente</a>';
            }
            foot += '<button type="button" class="cmi-ag-btn cmi-ag-btn-secondary" onclick="cmiEditCurrent()">Editar</button>';
            foot += '<a href="' + esc(ep.show_url) + '" class="cmi-ag-btn cmi-ag-btn-secondary">Ficha Completa</a>';
            document.getElementById('detFoot').innerHTML = foot;
            openModal('cmiDetailModal');
        }

        window.cmiEditCurrent = function () {
            if (currentDetailEvent) openEditModal(currentDetailEvent.ep, currentDetailEvent.title);
        };

        window.cmiQuickStatus = function (newStatus) {
            if (!currentDetailEvent) return;
            fetch(currentDetailEvent.ep.status_url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ status: newStatus, notify: true })
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                window.cmiCloseModal('cmiDetailModal');
                if (calendar) calendar.refetchEvents();
                Swal.fire({ icon: 'success', title: 'Actualizado', text: d.message || 'Estado actualizado.', timer: 2000, showConfirmButton: false });
            });
        };

        document.addEventListener('DOMContentLoaded', initCalendar);
    })();
    </script>
@endsection
