@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Copropiedades y Propiedad Horizontal (Ley 675/2001)')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .ph-sync-panel {
            background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%);
            border: 1px solid #bbf7d0;
            border-left: 4px solid #1b5e20;
            border-radius: 12px;
            padding: 13px 16px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .ph-sync-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .ph-sync-select {
            height: 36px;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 0 10px !important;
            font-size: 12.5px !important;
            color: #0f172a !important;
            background: #ffffff !important;
            min-width: 240px;
            max-width: 340px;
        }
        .ph-sync-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            border: none;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            background: #1b5e20;
            color: #ffffff !important;
        }
        .ph-sync-btn:hover { background: #14532d; }
        .ph-sync-btn.is-secondary {
            background: #0369a1;
            color: #ffffff !important;
        }
        .ph-sync-btn.is-secondary:hover { background: #075985; }
        .ph-filter-select {
            height: 36px;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 0 10px !important;
            font-size: 12.5px !important;
            color: #0f172a !important;
            background: #ffffff !important;
            min-width: 155px;
        }
        .cmi-actions-wrap { display: inline-flex; align-items: center; gap: 5px; justify-content: center; }
        .cmi-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            text-decoration: none;
            transition: transform .12s ease;
        }
        .cmi-act-btn:hover { transform: translateY(-1px); }
        .cmi-act-btn i { font-size: 16px; }
        .cmi-act-view { background: #e0f2fe; color: #0369a1 !important; }
        .cmi-act-edit { background: #fef3c7; color: #b45309 !important; }
        .cmi-act-delete { background: #fee2e2; color: #b91c1c !important; }
        .cmi-act-restore { background: #dcfce7; color: #15803d !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item active">Copropiedades / Propiedad Horizontal (Ley 675/2001)</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.create') }}">Nueva Copropiedad P.H.</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typecomplex.index') }}">Tipos de Copropiedad</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.export') }}">Exportar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.import') }}">Importar Excel</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #86efac;border-left:4px solid #15803d;border-radius:10px;padding:12px 16px;margin-bottom:14px;color:#14532d;font-weight:600;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'domain',
        'title' => 'Copropiedades y Propiedad Horizontal (Ley 675 de 2001)',
        'subtitle' => 'Directorio oficial de conjuntos residenciales, edificios, condominios y centros comerciales en Tolima / Ibagué y Colombia con NIT, administrador vigente y vínculo directo a Inmuebles y Constancias P.H.',
        'actions' => [
            ['url' => route('backoffice.complex.create'), 'label' => 'Nueva Copropiedad P.H.', 'icon' => 'add_business', 'primary' => true],
            ['url' => route('backoffice.typecomplex.index'), 'label' => 'Tipos P.H.', 'icon' => 'category'],
            ['url' => route('backoffice.juridica.constancias.create', ['type' => 'paz_salvo_arriendo_con_ph']), 'label' => 'Paz y Salvo P.H.', 'icon' => 'verified_user'],
            ['url' => route('backoffice.complex.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">apartment</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Copropiedades Activas</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">location_city</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $tolimaCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Tolima / Ibagué</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">public</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $otherStatesCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Otros Departamentos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">manage_accounts</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $withAdminCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Con Administrador Actual</div>
            </div>
        </div>
    </div>

    {{-- SINCRONIZADOR OFICIAL DE DATOS ABIERTOS COLOMBIA (datos.gov.co) --}}
    <div class="ph-sync-panel">
        <div style="min-width:240px;flex:1;">
            <div style="font-size:13px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:6px;">
                <i class="material-icons" style="font-size:18px;color:#1b5e20;">cloud_sync</i>
                Actualización con Registros Oficiales (Cámara de Comercio de Ibagué &amp; Datos Abiertos Colombia · datos.gov.co)
            </div>
            <div style="font-size:11.5px;color:#475569;margin-top:2px;">
                Importa o enriquece copropiedades con NIT y administrador actual desde alcaldías municipales y cámaras de comercio sin sobrescribir cambios manuales.
            </div>
        </div>
        <div class="ph-sync-controls">
            <select id="syncSourceKey" class="browser-default ph-sync-select">
                <option value="all">Todas las fuentes oficiales (Tolima + 12 ciudades)</option>
                @foreach($openDataSources as $sKey => $sMeta)
                    <option value="{{ $sKey }}">{{ $sMeta['label'] }}</option>
                @endforeach
            </select>
            <button type="button" id="btnSyncBase" class="ph-sync-btn" title="Re-sincroniza el catálogo base de 450 copropiedades verificadas">
                <i class="material-icons" style="font-size:16px;">sync</i> Sincronizar Base (450)
            </button>
            <button type="button" id="btnSyncOpenData" class="ph-sync-btn is-secondary" title="Consulta en vivo el API oficial de datos.gov.co">
                <i class="material-icons" style="font-size:16px;">cloud_download</i> Importar datos.gov.co
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-bar" style="flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <div class="cmi-pill-group" id="phStatusTabs">
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'active' ? 'is-active' : '' }}" data-status="active">
                        Todas <span class="cmi-pill-cnt">{{ $activeCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'tolima' ? 'is-active' : '' }}" data-status="tolima">
                        Tolima / Ibagué <span class="cmi-pill-cnt">{{ $tolimaCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'other_states' ? 'is-active' : '' }}" data-status="other_states">
                        Otros Deptos. <span class="cmi-pill-cnt">{{ $otherStatesCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'with_admin' ? 'is-active' : '' }}" data-status="with_admin">
                        Con Administrador <span class="cmi-pill-cnt">{{ $withAdminCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'with_properties' ? 'is-active' : '' }}" data-status="with_properties">
                        Con Inmuebles <span class="cmi-pill-cnt">{{ $withPropsCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'trashed' ? 'is-active' : '' }}" data-status="trashed">
                        Papelera <span class="cmi-pill-cnt">{{ $trashedCount ?? 0 }}</span>
                    </button>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-left:auto;">
                    <select id="filterStateCode" class="browser-default ph-filter-select">
                        <option value="">Todos los Deptos.</option>
                        @foreach($states as $st)
                            <option value="{{ $st->state_code }}">{{ $st->state_name }}</option>
                        @endforeach
                    </select>
                    <select id="filterCityCode" class="browser-default ph-filter-select">
                        <option value="">Todas las ciudades</option>
                    </select>
                    <select id="filterRegime" class="browser-default ph-filter-select">
                        <option value="">Todos los regímenes</option>
                        @foreach($phRegimes as $rKey => $rLbl)
                            <option value="{{ $rKey }}">{{ $rKey }}</option>
                        @endforeach
                    </select>
                    <select id="filterTypeComplex" class="browser-default ph-filter-select">
                        <option value="">Todos los tipos</option>
                        @foreach($typeComplexes as $tc)
                            <option value="{{ $tc->id }}">{{ $tc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="responsive-table">
                <table id="complexesTable" class="display responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Copropiedad / NIT / Dirección</th>
                            <th>Ciudad / Departamento</th>
                            <th>Administrador(a) Actual</th>
                            <th>Régimen / Inmuebles</th>
                            <th class="center-align">Acciones</th>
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
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#complexesTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], ['10', '25', '50', '100', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.complex.index') }}",
                data: function (d) {
                    d.status = currentStatus;
                    d.state_code = $('#filterStateCode').val() || '';
                    d.city_code = $('#filterCityCode').val() || '';
                    d.ph_regime = $('#filterRegime').val() || '';
                    d.type_complex_id = $('#filterTypeComplex').val() || '';
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'complexes.id', orderable: false, searchable: false, className: 'center-align' },
                { data: 'copropiedad_info', name: 'complexes.complex_name' },
                { data: 'ubicacion_info', name: 'cities.city_name' },
                { data: 'admin_info', name: 'complexes.admin_name' },
                { data: 'regime_badge', name: 'complexes.ph_regime', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            order: [],
            buttons: [
                {
                    text: '<i class="material-icons">add_business</i> Nueva Copropiedad',
                    className: 'dt-button cmi-btn-add',
                    action: function () { window.location = "{{ route('backoffice.complex.create') }}"; }
                },
                { extend: 'pdfHtml5', text: '<i class="material-icons">picture_as_pdf</i> PDF', className: 'dt-button cmi-btn-pdf', orientation: 'landscape', pageSize: 'LEGAL', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'excelHtml5', text: '<i class="material-icons">grid_on</i> Excel', className: 'dt-button cmi-btn-excel', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'csvHtml5', text: '<i class="material-icons">description</i> CSV', className: 'dt-button cmi-btn-csv', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'print', text: '<i class="material-icons">print</i> Imprimir', className: 'dt-button cmi-btn-print', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'copyHtml5', text: '<i class="material-icons">content_copy</i> Copiar', className: 'dt-button cmi-btn-copy', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                'colvis',
                'pageLength'
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });

        $('#phStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#phStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('#filterCityCode, #filterRegime, #filterTypeComplex').on('change', function () {
            table.ajax.reload();
        });

        $('#filterStateCode').on('change', function () {
            var st = $(this).val();
            var $city = $('#filterCityCode');
            $city.html('<option value="">Todas las ciudades</option>');
            if (st) {
                $.get('/complex/geo/cities/' + encodeURIComponent(st), function (rows) {
                    if (Array.isArray(rows)) {
                        rows.forEach(function (c) {
                            $city.append('<option value="' + c.city_code + '">' + c.city_name + '</option>');
                        });
                    }
                });
            }
            table.ajax.reload();
        });

        function runSync(mode) {
            var srcKey = $('#syncSourceKey').val() || 'all';
            var label = (mode === 'opendata') ? 'Consultando Datos Abiertos Colombia (datos.gov.co)...' : 'Sincronizando catálogo base (450 copropiedades)...';
            Swal.fire({
                title: label,
                text: 'Este proceso respeta los registros que ya hayas editado manualmente.',
                allowOutsideClick: false,
                didOpen: function () { Swal.showLoading(); }
            });
            $.ajax({
                url: "{{ route('backoffice.complex.sync_catalog') }}",
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { mode: mode, source_key: srcKey, limit: 80 },
                success: function (resp) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Catálogo P.H. Actualizado',
                        text: (resp && resp.message) ? resp.message : 'Sincronización finalizada.',
                        confirmButtonColor: '#1b5e20'
                    }).then(function () {
                        window.location.reload();
                    });
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No se pudo completar la sincronización.';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                }
            });
        }

        $('#btnSyncBase').on('click', function () { runSync('base'); });
        $('#btnSyncOpenData').on('click', function () { runSync('opendata'); });

        $('body').on('click', '.botonEliminar', function () {
            var url = $(this).data('url');
            var name = $(this).data('complex_name') || 'esta copropiedad';
            Swal.fire({
                title: '¿Enviar a papelera?',
                html: 'La copropiedad <strong>' + name + '</strong> podrá restaurarse luego desde la pestaña Papelera.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (!r.isConfirmed) return;
                $.ajax({
                    url: url,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function (resp) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Eliminada', text: (resp && resp.message) || 'Registro eliminado.', timer: 2000, showConfirmButton: false });
                    },
                    error: function () {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo eliminar la copropiedad.' });
                    }
                });
            });
        });

        $('body').on('click', '.botonRestaurar', function () {
            var url = $(this).data('url');
            var name = $(this).data('complex_name') || 'esta copropiedad';
            $.ajax({
                url: url,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                success: function (resp) {
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Restaurada', text: (resp && resp.message) || ('Copropiedad ' + name + ' restaurada.'), timer: 2200, showConfirmButton: false });
                },
                error: function () {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo restaurar la copropiedad.' });
                }
            });
        });
    });
    </script>
@endsection
