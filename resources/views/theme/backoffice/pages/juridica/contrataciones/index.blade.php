@extends('theme.backoffice.layouts.admin')

@section('title', 'Jurídica · Contrataciones (Venta, Arriendo, Corretaje, Avalúos y Servicios Profesionales)')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .ctr-pillars { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        @media (max-width: 1320px) { .ctr-pillars { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 860px) { .ctr-pillars { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .ctr-pillars { grid-template-columns: 1fr; } }
        .ctr-pillar-card { background: #fff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; box-shadow: 0 6px 16px rgba(15,23,42,.04); transition: all .18s ease; display: flex; flex-direction: column; justify-content: space-between; }
        .ctr-pillar-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(15,23,42,.08); }
        .ctr-pillar-card.active { border-color: #15803d; box-shadow: 0 8px 22px rgba(21,128,61,.16); }
        .ctr-pillar-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .ctr-pillar-ico { width: 44px; height: 44px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .ctr-pillar-num { font-size: 26px; font-weight: 900; color: #0f172a; line-height: 1; }
        .ctr-pillar-title { font-size: 14.5px; font-weight: 800; color: #0f172a; margin-top: 10px; }
        .ctr-pillar-law { font-size: 11px; color: #64748b; margin-top: 3px; line-height: 1.35; }
        .ctr-pillar-actions { display: flex; gap: 8px; margin-top: 12px; padding-top: 10px; border-top: 1px solid #f1f5f9; }
        .ctr-mini-btn { flex: 1; text-align: center; padding: 6px 8px; border-radius: 8px; font-size: 11.5px; font-weight: 800; text-decoration: none; cursor: pointer; border: none; }

        .ctr-kpi-strip { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        @media (max-width: 991px) { .ctr-kpi-strip { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .ctr-kpi-strip { grid-template-columns: 1fr; } }
        .ctr-kpi { background: linear-gradient(135deg, #0f291e, #1b4332); color: #fff; border-radius: 14px; padding: 14px 16px; }
        .ctr-kpi-val { font-size: 19px; font-weight: 900; line-height: 1.2; }
        .ctr-kpi-lbl { font-size: 11.5px; color: #bbf7d0; font-weight: 600; margin-top: 3px; }

        .ctr-filter-bar { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px 16px; margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; justify-content: space-between; }
        .ctr-pill { border: 1px solid #cbd5e1; background: #f8fafc; color: #1e293b; border-radius: 999px; padding: 5px 12px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .ctr-pill.active { background: #14532d; border-color: #14532d; color: #fff; }
        table.dataTable thead th { text-align: left !important; font-size: 12px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Jurídica · Contrataciones</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment_turned_in',
        'title' => 'Jurídica · Central de Contrataciones',
        'subtitle' => 'Genera, compila y controla contratos dinámicos de Venta/Promesa, Arrendamiento, Corretaje, Avalúos R.A.A. y Prestación de Servicios Profesionales con sello SHA-256 y exportación Word / PDF.',
        'actions' => [
            ['label' => 'Nueva Contratación', 'url' => route('backoffice.juridica.contrataciones.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Biblioteca de Modelos Dinámicos', 'url' => route('backoffice.juridica.documentos.index'), 'icon' => 'import_contacts'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="ctr-pillars">
        @foreach($contractTypes as $tKey => $meta)
            <div class="ctr-pillar-card {{ $initialType === $tKey ? 'active' : '' }}" data-pillar="{{ $tKey }}">
                <div>
                    <div class="ctr-pillar-top">
                        <span class="ctr-pillar-ico" style="background:{{ $meta['bg'] }};color:{{ $meta['color'] }};">
                            <i class="material-icons">{{ $meta['icon'] }}</i>
                        </span>
                        <span class="ctr-pillar-num">{{ $stats[$tKey] ?? 0 }}</span>
                    </div>
                    <div class="ctr-pillar-title">{{ $meta['label'] }}</div>
                    <div class="ctr-pillar-law">{{ $meta['law'] }}</div>
                </div>
                <div class="ctr-pillar-actions">
                    <button type="button" class="ctr-mini-btn btnFilterPillar" data-type="{{ $tKey }}" style="background:#f1f5f9;color:#0f172a;">Filtrar</button>
                    <a href="{{ route('backoffice.juridica.contrataciones.create', ['type' => $tKey]) }}" class="ctr-mini-btn" style="background:{{ $meta['color'] }};color:#fff;">+ Crear</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="ctr-kpi-strip">
        <div class="ctr-kpi">
            <div class="ctr-kpi-val">{{ $stats['total'] ?? 0 }}</div>
            <div class="ctr-kpi-lbl">Total Contrataciones Activas</div>
        </div>
        <div class="ctr-kpi">
            <div class="ctr-kpi-val">{{ $stats['vigentes'] ?? 0 }} <span style="font-size:12px;font-weight:600;color:#86efac;">({{ $stats['en_firma'] ?? 0 }} en firma)</span></div>
            <div class="ctr-kpi-lbl">Contratos Firmados / Vigentes</div>
        </div>
        <div class="ctr-kpi">
            <div class="ctr-kpi-val">${{ number_format((float) ($stats['total_amount'] ?? 0), 0, ',', '.') }}</div>
            <div class="ctr-kpi-lbl">Volumen Contratado (COP)</div>
        </div>
        <div class="ctr-kpi">
            <div class="ctr-kpi-val">${{ number_format((float) ($stats['total_commission'] ?? 0), 0, ',', '.') }}</div>
            <div class="ctr-kpi-lbl">Honorarios / Comisiones (COP)</div>
        </div>
    </div>

    <div class="ctr-filter-bar">
        <div style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;" id="ctrTypePills">
            <button type="button" class="ctr-pill {{ $initialType === 'all' ? 'active' : '' }}" data-type="all">Todos ({{ $stats['total'] ?? 0 }})</button>
            @foreach($contractTypes as $tKey => $meta)
                <button type="button" class="ctr-pill {{ $initialType === $tKey ? 'active' : '' }}" data-type="{{ $tKey }}">{{ $meta['label'] }} ({{ $stats[$tKey] ?? 0 }})</button>
            @endforeach
            @if(($stats['trashed'] ?? 0) > 0)
                <button type="button" class="ctr-pill" data-type="trashed" style="border-color:#fca5a5;color:#991b1b;">Papelera ({{ $stats['trashed'] }})</button>
            @endif
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <label for="ctrStatusFilter" style="font-size:12px;font-weight:700;color:#475569;margin:0;">Estado:</label>
            <select id="ctrStatusFilter" class="browser-default" style="height:36px;border:1px solid #cbd5e1;border-radius:9px;padding:0 10px;font-size:12.5px;font-weight:700;color:#0f172a;background:#fff;">
                <option value="all">Todos los estados</option>
                @foreach($statusMeta as $stKey => $st)
                    <option value="{{ $stKey }}">{{ $st['label'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="responsive-table">
                <table id="jurContractsTable" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th style="width:34px;">#</th>
                            <th style="width:145px;">Radicado / Pilar</th>
                            <th>Objeto / Inmueble / Plantilla</th>
                            <th style="width:185px;">Partes</th>
                            <th style="width:140px;">Valor / Comisión</th>
                            <th style="width:115px;">Vigencia</th>
                            <th style="width:130px;">Estado</th>
                            <th style="width:170px;text-align:center;">Acciones</th>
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
    <script src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $(function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        var state = {
            contract_type: @json($initialType),
            status: 'all',
            trashed: '0'
        };

        var table = $('#jurContractsTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 20,
            lengthMenu: [[10, 20, 50, 100, -1], ['10', '20', '50', '100', 'Todos']],
            buttons: [
                { text: 'Nueva Contratación', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.juridica.contrataciones.create') }}"; } },
                { extend: 'pdfHtml5', className: 'dt-button', text: 'PDF' },
                { extend: 'excelHtml5', className: 'dt-button', text: 'Excel' },
                { extend: 'csvHtml5', className: 'dt-button', text: 'CSV' },
                { extend: 'print', className: 'dt-button', text: 'Imprimir' },
                { extend: 'copyHtml5', className: 'dt-button', text: 'Copiar' },
                'colvis',
                'pageLength'
            ],
            ajax: {
                url: "{{ route('backoffice.juridica.contrataciones.index') }}",
                data: function (d) {
                    d.contract_type = state.contract_type;
                    d.status = state.status;
                    d.trashed = state.trashed;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                { data: 'code_col', name: 'code' },
                { data: 'title_col', name: 'title' },
                { data: 'parties_col', name: 'parties_json', orderable: false },
                { data: 'amount_col', name: 'amount' },
                { data: 'dates_col', name: 'start_date' },
                { data: 'status_col', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        function applyTypeFilter(type) {
            if (type === 'trashed') {
                state.trashed = '1';
                state.contract_type = 'all';
            } else {
                state.trashed = '0';
                state.contract_type = type;
            }
            $('#ctrTypePills .ctr-pill').removeClass('active');
            $('#ctrTypePills .ctr-pill[data-type="' + type + '"]').addClass('active');
            $('.ctr-pillar-card').removeClass('active');
            if (type !== 'all' && type !== 'trashed') {
                $('.ctr-pillar-card[data-pillar="' + type + '"]').addClass('active');
            }
            table.ajax.reload();
        }

        $('#ctrTypePills').on('click', '.ctr-pill', function () {
            applyTypeFilter($(this).data('type'));
        });

        $('.btnFilterPillar').on('click', function () {
            applyTypeFilter($(this).data('type'));
        });

        $('#ctrStatusFilter').on('change', function () {
            state.status = $(this).val();
            table.ajax.reload();
        });

        $('body').on('click', '.btnDeleteContract', function () {
            var id = $(this).data('id'), code = $(this).data('code');
            Swal.fire({
                title: '¿Enviar contratación a papelera?',
                text: 'Radicado ' + code,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed || r.value) {
                    $.ajax({
                        url: "{{ url('juridica/contrataciones') }}/" + id,
                        type: 'DELETE',
                        success: function (resp) {
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                            table.ajax.reload(null, false);
                        }
                    });
                }
            });
        });

        $('body').on('click', '.btnRestoreContract', function () {
            var id = $(this).data('id');
            $.post("{{ url('juridica/contrataciones') }}/" + id + "/restore_ajax", function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                    table.ajax.reload(null, false);
                }
            });
        });
    });
    </script>
@endsection
