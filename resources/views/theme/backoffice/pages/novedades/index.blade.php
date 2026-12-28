@extends('theme.backoffice.layouts.admin')

@section('title', 'Novedades en Inmuebles · Administración')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .cmi-nov-act-group { display:inline-flex; align-items:center; justify-content:center; gap:5px; flex-wrap:nowrap; }
        .cmi-nov-act-btn {
            display:inline-flex !important; align-items:center !important; justify-content:center !important;
            width:32px !important; height:32px !important; min-width:32px !important; padding:0 !important;
            border:none !important; border-radius:8px !important; cursor:pointer; color:#ffffff !important;
            text-decoration:none !important; box-shadow:0 2px 6px rgba(15,23,42,.14); transition:transform .12s;
        }
        .cmi-nov-act-btn:hover { transform:translateY(-1px); filter:brightness(1.08); }
        .cmi-nov-act-btn i.material-icons { font-size:17px !important; color:#ffffff !important; margin:0 !important; line-height:1 !important; float:none !important; }
        .cmi-nov-act-btn.is-view { background:#15803d !important; }
        .cmi-nov-act-btn.is-edit { background:#1d4ed8 !important; }
        .cmi-nov-act-btn.is-pdf  { background:#334155 !important; }
        .cmi-nov-act-btn.is-del  { background:#dc2626 !important; }
        .cmi-send-pill {
            display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px;
            font-size:0.71rem; font-weight:800; margin-bottom:3px; white-space:nowrap;
        }
        .cmi-send-pill.is-sent { background:#dcfce7; color:#166534; }
        .cmi-send-pill.is-pend { background:#fef3c7; color:#92400e; }
        .cmi-send-pill.is-na   { background:#f1f5f9; color:#64748b; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Novedades en Inmuebles</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment_late',
        'title' => 'Novedades y Bitácora Operativa de Inmuebles',
        'subtitle' => 'Registra novedades por fecha y hora, digitaliza fotos, documentos, evidencias y chats, y envía reportes manualmente a la Inmobiliaria y al Propietario de cada inmueble',
        'actions' => [
            ['url' => route('backoffice.novedades.create'), 'label' => 'Registrar Novedad', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.novedades.reports', ['group_by' => 'month']), 'label' => 'Reportes (Día/Sem/Mes/Año)', 'icon' => 'assessment'],
            ['url' => route('backoffice.property.index'), 'label' => 'Inmuebles', 'icon' => 'location_city'],
        ],
    ])

    @include('theme.backoffice.pages.novedades.partials.subnav')

    {{-- KPIs --}}
    <div class="cmi-erp-kpi-grid">
        <div class="cmi-erp-kpi">
            <div class="cmi-erp-kpi-lbl">Total Novedades</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['total'] }}</div>
            <div class="cmi-erp-kpi-sub">{{ $kpis['total_evidencias'] }} archivo(s) de evidencia adjuntos</div>
        </div>
        <div class="cmi-erp-kpi is-red">
            <div class="cmi-erp-kpi-lbl">Abiertas / Urgentes</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['abiertas'] + $kpis['en_seguimiento'] }}</div>
            <div class="cmi-erp-kpi-sub">{{ $kpis['urgentes_altas'] }} alta/urgente · {{ $kpis['resueltas'] }} resueltas</div>
        </div>
        <div class="cmi-erp-kpi is-amber">
            <div class="cmi-erp-kpi-lbl">Pendiente Envío Inmobiliaria</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['pendiente_inmobiliaria'] }}</div>
            <div class="cmi-erp-kpi-sub">Envío 100% manual bajo revisión</div>
        </div>
        <div class="cmi-erp-kpi is-blue">
            <div class="cmi-erp-kpi-lbl">Pendiente Envío Propietario</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['pendiente_propietario'] }}</div>
            <div class="cmi-erp-kpi-sub">Correo SMTP o WhatsApp manual</div>
        </div>
    </div>

    {{-- FILTROS RÁPIDOS --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">filter_list</i> Filtrar Novedades</h6>
            @if(array_filter($filters, fn ($v) => $v !== null && $v !== '' && $v !== 'all'))
                <a href="{{ route('backoffice.novedades.index') }}" class="cmi-erp-btn is-light is-sm">Limpiar Filtros</a>
            @endif
        </div>
        <div class="cmi-erp-card-body">
            <form method="GET" action="{{ route('backoffice.novedades.index') }}">
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Inmueble</label>
                        <select name="property_id" class="cmi-erp-sel browser-default">
                            <option value="">Todos los inmuebles</option>
                            @foreach($properties as $pr)
                                <option value="{{ $pr->id }}" {{ (string) $filters['property_id'] === (string) $pr->id ? 'selected' : '' }}>
                                    {{ $pr->code }} · {{ \Illuminate\Support\Str::limit($pr->title ?: $pr->address, 42) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Categoría</label>
                        <select name="category" class="cmi-erp-sel browser-default">
                            <option value="all">Todas las categorías</option>
                            @foreach($categories as $ck => $cm)
                                <option value="{{ $ck }}" {{ $filters['category'] === $ck ? 'selected' : '' }}>{{ $cm['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Estado</label>
                        <select name="status" class="cmi-erp-sel browser-default">
                            <option value="all">Todos</option>
                            @foreach($statuses as $sk => $sm)
                                <option value="{{ $sk }}" {{ $filters['status'] === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Envío Manual</label>
                        <select name="delivery_status" class="cmi-erp-sel browser-default">
                            <option value="all" {{ $filters['delivery_status'] === 'all' ? 'selected' : '' }}>Todos</option>
                            <option value="pending_owner" {{ $filters['delivery_status'] === 'pending_owner' ? 'selected' : '' }}>Pendiente Propietario</option>
                            <option value="pending_agency" {{ $filters['delivery_status'] === 'pending_agency' ? 'selected' : '' }}>Pendiente Inmobiliaria</option>
                            <option value="sent_both" {{ $filters['delivery_status'] === 'sent_both' ? 'selected' : '' }}>Enviadas a Ambos</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Desde</label>
                        <input type="date" name="date_from" class="cmi-erp-inp browser-default" value="{{ $filters['date_from'] }}">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Hasta</label>
                        <input type="date" name="date_to" class="cmi-erp-inp browser-default" value="{{ $filters['date_to'] }}">
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">search</i> Aplicar Filtros</button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLA DATATABLE --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">table_view</i> Registro de Novedades ({{ $novelties->count() }})</h6>
            <a href="{{ route('backoffice.novedades.create') }}" class="cmi-erp-btn is-green is-sm">
                <i class="material-icons">add</i> Nueva Novedad
            </a>
        </div>
        <div class="cmi-erp-card-body">
            <div class="cmi-erp-table-wrap">
                <table id="cmiNoveltiesTable" class="cmi-erp-table display" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Código / Fecha</th>
                            <th>Inmueble y Propietario</th>
                            <th>Asunto y Categoría</th>
                            <th>Prioridad / Estado</th>
                            <th>Evidencias</th>
                            <th>Envío Manual</th>
                            <th style="text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($novelties as $nov)
                            @php
                                $cm = $categories[$nov->category] ?? ['label' => $nov->category, 'bg' => '#f1f5f9', 'color' => '#334155'];
                                $pm = $priorities[$nov->priority] ?? ['label' => $nov->priority, 'bg' => '#f1f5f9', 'color' => '#334155'];
                                $sm = $statuses[$nov->status] ?? ['label' => $nov->status, 'bg' => '#f1f5f9', 'color' => '#334155'];
                                $evCount = $nov->evidences->count();
                            @endphp
                            <tr>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('backoffice.novedades.show', $nov->id) }}" style="font-family:monospace;font-weight:800;color:#14532d;text-decoration:none;">
                                        {{ $nov->code }}
                                    </a>
                                    <div style="font-size:0.75rem;color:#475569;margin-top:2px;">
                                        {{ optional($nov->event_date)->format('d/m/Y') }} · <strong>{{ $nov->event_time }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @if($nov->property)
                                        <a href="{{ route('backoffice.property.show', $nov->property) }}" style="font-weight:800;color:#0f172a;text-decoration:none;">
                                            Cód. {{ $nov->property->code }}
                                        </a>
                                        <div style="font-size:0.74rem;color:#475569;">{{ \Illuminate\Support\Str::limit($nov->property->title ?: $nov->property->address, 42) }}</div>
                                    @else
                                        <span>Inmueble #{{ $nov->property_id }}</span>
                                    @endif
                                    <div style="font-size:0.73rem;color:#1d4ed8;font-weight:700;margin-top:2px;">
                                        Prop: {{ $nov->owner_name ?: 'Sin propietario' }}
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('backoffice.novedades.show', $nov->id) }}" style="font-weight:800;color:#0f172a;text-decoration:none;">
                                        {{ $nov->title }}
                                    </a>
                                    <div style="margin-top:4px;">
                                        <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:0.71rem;font-weight:800;background:{{ $cm['bg'] }};color:{{ $cm['color'] }};">
                                            {{ $cm['label'] }}
                                        </span>
                                    </div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:0.71rem;font-weight:800;background:{{ $pm['bg'] }};color:{{ $pm['color'] }};">
                                        {{ $pm['label'] }}
                                    </span><br>
                                    <span style="display:inline-block;margin-top:4px;padding:2px 8px;border-radius:999px;font-size:0.71rem;font-weight:800;background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">
                                        {{ $sm['label'] }}
                                    </span>
                                </td>
                                <td style="text-align:center;white-space:nowrap;">
                                    <span class="cmi-erp-badge {{ $evCount > 0 ? 'is-blue' : 'is-slate' }}">
                                        {{ $evCount }} archivo(s)
                                    </span>
                                    @if(!empty($nov->chat_transcript))
                                        <div style="font-size:0.69rem;color:#0f766e;font-weight:800;margin-top:3px;">+ Chat transcrito</div>
                                    @endif
                                </td>
                                <td>
                                    @if($nov->report_to_agency === 'Si')
                                        <div class="cmi-send-pill {{ $nov->agency_sent_at ? 'is-sent' : 'is-pend' }}">
                                            Inmob: {{ $nov->agency_sent_at ? ('Enviado ' . $nov->agency_sent_at->format('d/m')) : 'Pendiente' }}
                                        </div><br>
                                    @endif
                                    @if($nov->report_to_owner === 'Si')
                                        <div class="cmi-send-pill {{ $nov->owner_sent_at ? 'is-sent' : 'is-pend' }}">
                                            Prop: {{ $nov->owner_sent_at ? ('Enviado ' . $nov->owner_sent_at->format('d/m')) : 'Pendiente' }}
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align:center;white-space:nowrap;">
                                    <div class="cmi-nov-act-group">
                                        <a href="{{ route('backoffice.novedades.show', $nov->id) }}" class="cmi-nov-act-btn is-view" title="Ver detalle, evidencias y enviar manualmente">
                                            <i class="material-icons">visibility</i>
                                        </a>
                                        <a href="{{ route('backoffice.novedades.edit', $nov->id) }}" class="cmi-nov-act-btn is-edit" title="Editar novedad">
                                            <i class="material-icons">edit</i>
                                        </a>
                                        <a href="{{ route('backoffice.novedades.print', $nov->id) }}" target="_blank" class="cmi-nov-act-btn is-pdf" title="Imprimir / PDF oficial">
                                            <i class="material-icons">picture_as_pdf</i>
                                        </a>
                                        <form method="POST" action="{{ route('backoffice.novedades.destroy', $nov->id) }}" style="display:inline;margin:0;" onsubmit="return confirm('¿Eliminar la novedad {{ $nov->code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cmi-nov-act-btn is-del" title="Eliminar novedad">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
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
<script>
$(function () {
    if ($('#cmiNoveltiesTable').length && $.fn.DataTable) {
        $('#cmiNoveltiesTable').DataTable({
            responsive: true,
            destroy: true,
            dom: 'Bfrtip',
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], ['10', '25', '50', 'Todas']],
            order: [],
            autoWidth: false,
            columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 1, targets: 6, orderable: false, searchable: false },
                { responsivePriority: 2, targets: 1 },
                { responsivePriority: 2, targets: 2 },
                { responsivePriority: 3, targets: 5 }
            ],
            buttons: [
                { extend: 'copyHtml5', text: 'Copiar', className: 'dt-button' },
                { extend: 'excelHtml5', text: 'Excel', className: 'dt-button' },
                { extend: 'csvHtml5', text: 'CSV', className: 'dt-button' },
                { extend: 'pdfHtml5', text: 'PDF', className: 'dt-button' },
                { extend: 'print', text: 'Imprimir', className: 'dt-button' },
                'colvis',
                'pageLength'
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });
    }
});
</script>
@endsection
