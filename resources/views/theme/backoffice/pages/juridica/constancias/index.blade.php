@extends('theme.backoffice.layouts.admin')

@section('title', 'Jurídica · Constancias, Certificados y Paz y Salvos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .cns-kpis { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        @media (max-width: 1150px) { .cns-kpis { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 640px) { .cns-kpis { grid-template-columns: repeat(2, 1fr); } }
        .cns-kpi { background: linear-gradient(135deg, #0f291e, #1b4332); color: #fff; border-radius: 14px; padding: 14px 16px; }
        .cns-kpi-v { font-size: 23px; font-weight: 900; line-height: 1.1; }
        .cns-kpi-l { font-size: 11.5px; color: #bbf7d0; font-weight: 600; margin-top: 4px; }

        .cns-catalog { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; margin-bottom: 18px; box-shadow: 0 4px 14px rgba(15,23,42,.04); }
        .cns-cat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-top: 12px; }
        @media (max-width: 1260px) { .cns-cat-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 860px) { .cns-cat-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .cns-cat-grid { grid-template-columns: 1fr; } }
        .cns-type-card { border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 11px 12px; text-decoration: none; color: #0f172a; display: flex; flex-direction: column; justify-content: space-between; background: #fff; transition: all .16s ease; }
        .cns-type-card:hover { border-color: #15803d; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(21,128,61,.12); background: #f0fdf4; }
        .cns-type-top { display: flex; align-items: center; gap: 9px; margin-bottom: 6px; }
        .cns-type-ico { width: 34px; height: 34px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cns-type-name { font-size: 12.5px; font-weight: 800; color: #0f172a; line-height: 1.25; }
        .cns-type-desc { font-size: 11px; color: #64748b; line-height: 1.35; margin-bottom: 7px; }
        .cns-type-foot { display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 800; }

        .cns-filter-bar { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px 16px; margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; }
        .cns-filter-sel { height: 36px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 10px; font-size: 12.5px; font-weight: 700; color: #0f172a; background: #fff; }
        .cns-pill { border: 1px solid #cbd5e1; background: #f8fafc; color: #1e293b; border-radius: 999px; padding: 5px 12px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .cns-pill.active { background: #14532d; border-color: #14532d; color: #fff; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Jurídica · Constancias y Paz y Salvos</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'verified_user',
        'title' => 'Jurídica · Constancias, Certificados y Paz y Salvos',
        'subtitle' => 'Genera paz y salvos (con y sin Propiedad Horizontal Ley 675/2001), certificados de buen arrendatario/deudor, mudanzas, entregas, certificaciones DIAN/bancos y preavisos con firma gerencial, membrete oficial y verificación QR.',
        'actions' => [
            ['label' => 'Emitir Nueva Constancia', 'url' => route('backoffice.juridica.constancias.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Verificador Público QR', 'url' => route('frontoffice.constancia.verify'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Central de Contrataciones', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'assignment_turned_in'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="cns-kpis">
        <div class="cns-kpi"><div class="cns-kpi-v">{{ $stats['total'] ?? 0 }}</div><div class="cns-kpi-l">Total Constancias</div></div>
        <div class="cns-kpi"><div class="cns-kpi-v">{{ $stats['emitido'] ?? 0 }}</div><div class="cns-kpi-l">Emitidas y Vigentes</div></div>
        <div class="cns-kpi"><div class="cns-kpi-v">{{ $stats['paz_salvos'] ?? 0 }}</div><div class="cns-kpi-l">Paz y Salvos</div></div>
        <div class="cns-kpi"><div class="cns-kpi-v">{{ $stats['con_ph'] ?? 0 }}</div><div class="cns-kpi-l">Con Propiedad Horiz.</div></div>
        <div class="cns-kpi"><div class="cns-kpi-v">{{ $stats['sin_ph'] ?? 0 }}</div><div class="cns-kpi-l">Sin Propiedad Horiz.</div></div>
    </div>

    {{-- CATÁLOGO RÁPIDO DE 12 CONSTANCIAS --}}
    <div class="cns-catalog">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <strong style="font-size:14.5px;color:#0f291e;display:flex;align-items:center;gap:7px;">
                <i class="material-icons green-text text-darken-3" style="font-size:20px;">flash_on</i>
                Emisión Rápida por Tipo de Constancia (12 Modelos con Marco Legal Colombia 2026)
            </strong>
            <button type="button" id="btnToggleCatalog" class="cns-pill">Ocultar catálogo rápido</button>
        </div>
        <div id="cnsCatalogBody">
            <div class="cns-cat-grid">
                @foreach($types as $tKey => $meta)
                    <a href="{{ route('backoffice.juridica.constancias.create', ['type' => $tKey]) }}" class="cns-type-card">
                        <div>
                            <div class="cns-type-top">
                                <span class="cns-type-ico" style="background:{{ $meta['bg'] }};color:{{ $meta['color'] }};">
                                    <i class="material-icons" style="font-size:19px;">{{ $meta['icon'] }}</i>
                                </span>
                                <div class="cns-type-name">{{ $meta['label'] }}</div>
                            </div>
                            <div class="cns-type-desc">{{ \Illuminate\Support\Str::limit($meta['desc'], 95) }}</div>
                        </div>
                        <div class="cns-type-foot">
                            <span style="color:{{ $meta['default_ph'] === 'Si' ? '#0369a1' : '#64748b' }};">
                                {{ $meta['default_ph'] === 'Si' ? '● Régimen Con P.H.' : '○ Sin P.H. / Flexible' }}
                            </span>
                            <span style="color:{{ $meta['color'] }};">+ Emitir</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FILTROS DEL HISTORIAL --}}
    <div class="cns-filter-bar">
        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <select id="cnsTypeFilter" class="browser-default cns-filter-sel">
                <option value="all">Todos los tipos (12)</option>
                @foreach($types as $tKey => $meta)
                    <option value="{{ $tKey }}" {{ $initialType === $tKey ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                @endforeach
            </select>
            <select id="cnsPhFilter" class="browser-default cns-filter-sel">
                <option value="all">Régimen P.H.: Todos</option>
                <option value="Si">Con Propiedad Horizontal (Ley 675)</option>
                <option value="No">Sin Propiedad Horizontal</option>
            </select>
            <select id="cnsStatusFilter" class="browser-default cns-filter-sel">
                <option value="all">Estado: Todos</option>
                @foreach($statusMeta as $stKey => $st)
                    <option value="{{ $stKey }}">{{ $st['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:6px;align-items:center;">
            <button type="button" class="cns-pill active" id="btnScopeActive">Activas ({{ $stats['total'] ?? 0 }})</button>
            @if(($stats['trashed'] ?? 0) > 0)
                <button type="button" class="cns-pill" id="btnScopeTrashed" style="border-color:#fca5a5;color:#991b1b;">Papelera ({{ $stats['trashed'] }})</button>
            @endif
        </div>
    </div>

    {{-- TABLA HISTORIAL --}}
    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="responsive-table">
                <table id="jurCertificatesTable" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th style="width:34px;">#</th>
                            <th style="width:185px;">Radicado / Tipo / P.H.</th>
                            <th>Constancia / Inmueble / Destinatario</th>
                            <th style="width:185px;">Titular / Codeudor</th>
                            <th style="width:110px;">Emisión</th>
                            <th style="width:155px;">Estado / Código QR</th>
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

        $('#btnToggleCatalog').on('click', function () {
            var $b = $('#cnsCatalogBody');
            $b.slideToggle(180);
            $(this).text($b.is(':visible') ? 'Ocultar catálogo rápido' : 'Mostrar catálogo rápido');
        });

        var state = {
            certificate_type: @json($initialType),
            has_ph: 'all',
            status: 'all',
            trashed: '0'
        };

        var table = $('#jurCertificatesTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 20,
            lengthMenu: [[10, 20, 50, 100, -1], ['10', '20', '50', '100', 'Todos']],
            buttons: [
                { text: 'Nueva Constancia', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.juridica.constancias.create') }}"; } },
                { extend: 'pdfHtml5', className: 'dt-button', text: 'PDF' },
                { extend: 'excelHtml5', className: 'dt-button', text: 'Excel' },
                { extend: 'csvHtml5', className: 'dt-button', text: 'CSV' },
                { extend: 'print', className: 'dt-button', text: 'Imprimir' },
                { extend: 'copyHtml5', className: 'dt-button', text: 'Copiar' },
                'colvis',
                'pageLength'
            ],
            ajax: {
                url: "{{ route('backoffice.juridica.constancias.index') }}",
                data: function (d) {
                    d.certificate_type = state.certificate_type;
                    d.has_ph = state.has_ph;
                    d.status = state.status;
                    d.trashed = state.trashed;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                { data: 'code_col', name: 'code' },
                { data: 'title_col', name: 'title' },
                { data: 'subject_col', name: 'subject_json', orderable: false },
                { data: 'date_col', name: 'issued_date' },
                { data: 'status_col', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        $('#cnsTypeFilter').on('change', function () { state.certificate_type = $(this).val(); table.ajax.reload(); });
        $('#cnsPhFilter').on('change', function () { state.has_ph = $(this).val(); table.ajax.reload(); });
        $('#cnsStatusFilter').on('change', function () { state.status = $(this).val(); table.ajax.reload(); });

        $('#btnScopeActive').on('click', function () {
            state.trashed = '0';
            $(this).addClass('active');
            $('#btnScopeTrashed').removeClass('active');
            table.ajax.reload();
        });
        $('#btnScopeTrashed').on('click', function () {
            state.trashed = '1';
            $(this).addClass('active');
            $('#btnScopeActive').removeClass('active');
            table.ajax.reload();
        });

        $('body').on('click', '.btnDeleteCert', function () {
            var id = $(this).data('id'), code = $(this).data('code');
            Swal.fire({
                title: '¿Enviar constancia a papelera?',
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
                        url: "{{ url('juridica/constancias') }}/" + id,
                        type: 'DELETE',
                        success: function (resp) {
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                            table.ajax.reload(null, false);
                        }
                    });
                }
            });
        });

        $('body').on('click', '.btnRestoreCert', function () {
            var id = $(this).data('id');
            $.post("{{ url('juridica/constancias') }}/" + id + "/restore_ajax", function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                    table.ajax.reload(null, false);
                }
            });
        });
    });
    </script>
@endsection
