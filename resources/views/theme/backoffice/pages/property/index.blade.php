@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Inmuebles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
    <style>
        .swal2-icon, .no-border, .swal2-icon-show, .swal2-icon-content {
            text-decoration: none !important;
            border: 0 !important;
        }
        .prop-idx-header {
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 65%, #43a047 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 6px 18px rgba(27, 94, 32, 0.16);
        }
        .prop-idx-header h5 {
            margin: 0;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .prop-idx-header p {
            margin: 3px 0 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.88rem;
        }
        .prop-idx-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .prop-idx-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.16s ease;
        }
        .prop-idx-btn-white {
            background: #ffffff;
            color: #1b5e20;
        }
        .prop-idx-btn-white:hover { background: #e8f5e9; color: #1b5e20; }
        .prop-idx-btn-ghost {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .prop-idx-btn-ghost:hover { background: rgba(255, 255, 255, 0.28); color: #ffffff; }

        /* KPI Filtros Rápidos */
        .prop-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }
        .prop-kpi-card {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.16s ease;
            text-align: left;
        }
        .prop-kpi-card:hover { border-color: #86efac; transform: translateY(-1px); }
        .prop-kpi-card.is-active {
            border-color: #2e7d32;
            background: #f0fdf4;
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.12);
        }
        .prop-kpi-num {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }
        .prop-kpi-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 3px;
        }
        .prop-kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Barra de filtros */
        .prop-filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }
        .prop-filter-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .prop-filter-item label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
        }
        .prop-filter-select {
            height: 36px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 0 10px !important;
            background: #ffffff !important;
            color: #0f172a !important;
            font-size: 0.85rem !important;
            min-width: 170px;
        }
        .prop-filter-reset {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .prop-filter-reset:hover { background: #e2e8f0; color: #0f172a; }

        /* Contraste limpio para DataTable (nunca texto blanco sobre blanco) */
        #properties {
            color: #1e293b !important;
            border-collapse: collapse;
        }
        #properties thead th {
            background: #2e7d32 !important;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.82rem;
            white-space: nowrap;
            border-bottom: 2px solid #1b5e20 !important;
        }
        #properties tbody td {
            color: #1e293b !important;
            vertical-align: middle !important;
            font-size: 0.86rem;
        }
        #properties tbody tr:hover td {
            background-color: #f0fdf4 !important;
            color: #0f172a !important;
        }
        #properties tbody tr.row-trashed td {
            background-color: #fef2f2 !important;
            color: #7f1d1d !important;
        }
        .prop-thumb {
            width: 56px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: block;
            margin: 0 auto;
        }
        .prop-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .prop-pill-active { background: #dcfce7; color: #166534; }
        .prop-pill-inactive { background: #fef3c7; color: #92400e; }
        .prop-pill-trashed { background: #fee2e2; color: #991b1b; }

        /* Botones de acción en fila */
        .prop-actions-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-wrap: nowrap;
        }
        .prop-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.14s ease, opacity 0.14s ease;
        }
        .prop-act-btn:hover { transform: scale(1.08); }
        .prop-act-btn i { font-size: 16px; }
        .prop-act-view { background: #e0f2fe; color: #0369a1 !important; }
        .prop-act-edit { background: #fef3c7; color: #b45309 !important; }
        .prop-act-pdf { background: #f3e8ff; color: #7e22ce !important; }
        .prop-act-delete { background: #fee2e2; color: #b91c1c !important; }
        .prop-act-restore { background: #dcfce7; color: #15803d !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Inmuebles</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Ingresar Nuevo</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.print') }}" target="_blank">Imprimir Listado</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.import') }}">Importar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar Excel</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.generate') }}">Descargar PDF</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="prop-idx-header">
        <div>
            <h5><i class="material-icons">home</i> Gestión de Inmuebles</h5>
            <p>Consulta, filtra, edita, elimina o restaura propiedades registradas en la plataforma.</p>
        </div>
        <div class="prop-idx-cta">
            @can('create', \App\Models\Property::class)
                <a href="{{ route('backoffice.property.create') }}" class="prop-idx-btn prop-idx-btn-white">
                    <i class="material-icons">add</i> Nuevo Inmueble
                </a>
            @endcan
            <a href="{{ route('backoffice.property.export') }}" class="prop-idx-btn prop-idx-btn-ghost">
                <i class="material-icons">file_download</i> Exportar
            </a>
            <a href="{{ route('backoffice.property.import') }}" class="prop-idx-btn prop-idx-btn-ghost">
                <i class="material-icons">file_upload</i> Importar
            </a>
        </div>
    </div>

    {{-- Tarjetas KPI filtrables --}}
    <div class="prop-kpi-grid">
        <button type="button" class="prop-kpi-card is-active" data-scope="">
            <div>
                <div class="prop-kpi-num">{{ $stats['total'] ?? 0 }}</div>
                <div class="prop-kpi-label">Todos los inmuebles</div>
            </div>
            <span class="prop-kpi-icon" style="background:#e0f2fe;color:#0369a1;"><i class="material-icons">domain</i></span>
        </button>

        <button type="button" class="prop-kpi-card" data-scope="active">
            <div>
                <div class="prop-kpi-num" style="color:#166534;">{{ $stats['active'] ?? 0 }}</div>
                <div class="prop-kpi-label">Activos en portal</div>
            </div>
            <span class="prop-kpi-icon" style="background:#dcfce7;color:#15803d;"><i class="material-icons">check_circle</i></span>
        </button>

        <button type="button" class="prop-kpi-card" data-scope="inactive">
            <div>
                <div class="prop-kpi-num" style="color:#b45309;">{{ $stats['inactive'] ?? 0 }}</div>
                <div class="prop-kpi-label">Inactivos</div>
            </div>
            <span class="prop-kpi-icon" style="background:#fef3c7;color:#b45309;"><i class="material-icons">pause_circle_outline</i></span>
        </button>

        @if(!empty($isAdmin))
            <button type="button" class="prop-kpi-card" data-scope="trashed">
                <div>
                    <div class="prop-kpi-num" style="color:#b91c1c;">{{ $stats['trashed'] ?? 0 }}</div>
                    <div class="prop-kpi-label">En papelera (Restaurables)</div>
                </div>
                <span class="prop-kpi-icon" style="background:#fee2e2;color:#b91c1c;"><i class="material-icons">restore_from_trash</i></span>
            </button>
        @endif
    </div>

    <div class="users-list-table">
        <div class="card" style="border-radius:12px;">
            <div class="card-content">
                {{-- Filtros rápidos --}}
                <div class="prop-filter-bar">
                    <div class="prop-filter-item">
                        <label for="filterStatus">Estado:</label>
                        <select id="filterStatus" class="browser-default prop-filter-select">
                            <option value="">Todos los estados</option>
                            @foreach($statuses ?? [] as $st)
                                <option value="{{ $st->id }}">{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="prop-filter-item">
                        <label for="filterCategory">Categoría:</label>
                        <select id="filterCategory" class="browser-default prop-filter-select">
                            <option value="">Todas las categorías</option>
                            @foreach($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="btnResetFilters" class="prop-filter-reset">
                        <i class="material-icons" style="font-size:16px;">refresh</i> Limpiar filtros
                    </button>
                </div>

                <div class="responsive-table">
                    <table id="properties" cellpadding="0" cellspacing="0" class="display striped" role="grid" style="width:100%">
                        <thead>
                            <tr>
                                <th class="centraTh">ID</th>
                                <th class="centraTh">Foto</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Estado</th>
                                <th class="centraTh">Categoría</th>
                                <th class="centraTh">Departamento</th>
                                <th class="centraTh">Ciudad</th>
                                <th class="centraTh">Condición</th>
                                <th class="centraTh">Zona</th>
                                <th class="centraTh">Estrato</th>
                                <th class="centraTh">Exclusivo</th>
                                <th class="centraTh">Destacado</th>
                                <th class="centraTh">Agente</th>
                                <th class="centraTh">Publicación</th>
                                <th class="centraTh">Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('foot')
    <script src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('libs/DataTables/alt-string.js') }}"></script>
    <script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $(function () {
        var currentScope = '';
        var defaultImg = "{{ asset('properties/images/main_photo/image_default.png') }}";
        var photosBaseUrl = "{{ url('properties/photos') }}";
        var logoAlertUrl = "{{ asset('assets/logoalerta.png') }}";

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#properties').DataTable({
            responsive: true,
            destroy: true,
            dom: 'Bfrtip',
            rowId: 'id',
            processing: true,
            serverSide: true,
            stateSave: false,
            ordering: true,
            paging: true,
            searching: true,
            info: true,
            autoWidth: false,
            lengthMenu: [
                [10, 25, 50, 100],
                ['10', '25', '50', '100']
            ],
            pageLength: 10,
            pagingType: 'full_numbers',
            ajax: {
                url: "{{ route('backoffice.property.index') }}",
                data: function (d) {
                    d.scope_filter = currentScope;
                    d.status_filter = $('#filterStatus').val();
                    d.category_filter = $('#filterCategory').val();
                }
            },
            createdRow: function (row, data) {
                if (data.deleted_at) {
                    $(row).addClass('row-trashed');
                }
            },
            columns: [
                { data: 'id', name: 'properties.id' },
                {
                    data: 'main_photo',
                    name: 'properties.main_photo',
                    orderable: false,
                    searchable: false,
                    render: function (main_photo, type, row) {
                        var src = (main_photo && row.code)
                            ? (photosBaseUrl + '/' + row.code + '/main/' + main_photo)
                            : defaultImg;
                        return '<img class="prop-thumb" src="' + src + '" onerror="this.onerror=null;this.src=\'' + defaultImg + '\';" alt="Foto" />';
                    }
                },
                { data: 'code', name: 'properties.code' },
                {
                    data: 'statusName',
                    name: 'status.name',
                    defaultContent: '-',
                    render: function (statusName, type) {
                        var label = statusName || '-';
                        if (type !== 'display') {
                            return label;
                        }
                        var norm = String(label).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                        if (/(vend|vent)/.test(norm) && /(arriend|rent|alquil)/.test(norm)) {
                            return '<span class="prop-pill" style="background:linear-gradient(135deg,#0369a1,#15803d);color:#fff;">★ ' + $('<div>').text(label).html() + '</span>';
                        }
                        return $('<div>').text(label).html();
                    }
                },
                { data: 'categoryName', name: 'categories.name', defaultContent: '-' },
                { data: 'stateName', name: 'states.state_name', defaultContent: '-' },
                { data: 'cityName', name: 'cities.city_name', defaultContent: '-' },
                { data: 'conditionName', name: 'conditions.name', defaultContent: '-' },
                { data: 'zoneName', name: 'zones.name', defaultContent: '-' },
                { data: 'stratum', name: 'stratums.name', defaultContent: '-' },
                { data: 'exclusive', name: 'properties.exclusive', defaultContent: 'No' },
                { data: 'featured', name: 'properties.featured', defaultContent: 'No' },
                { data: 'agent', name: 'agents.fullname', defaultContent: 'Sin asignar' },
                {
                    data: 'active',
                    name: 'properties.active',
                    render: function (active, type, row) {
                        if (row.deleted_at) {
                            return '<span class="prop-pill prop-pill-trashed">Papelera</span>';
                        }
                        if (active === 'Si') {
                            return '<span class="prop-pill prop-pill-active">Activo</span>';
                        }
                        return '<span class="prop-pill prop-pill-inactive">Inactivo</span>';
                    }
                },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            buttons: [
                {
                    text: '<i class="material-icons" style="font-size:14px;vertical-align:middle;">add</i> Nuevo',
                    className: 'dt-button',
                    action: function () {
                        window.location = "{{ route('backoffice.property.create') }}";
                    }
                },
                { extend: 'excelHtml5', className: 'dt-button', text: 'Excel', exportOptions: { columns: ':visible:not(:last-child)' } },
                { extend: 'csvHtml5', className: 'dt-button', text: 'CSV', exportOptions: { columns: ':visible:not(:last-child)' } },
                { extend: 'pdfHtml5', className: 'dt-button', text: 'PDF', exportOptions: { columns: ':visible:not(:last-child)' } },
                {
                    extend: 'print',
                    className: 'dt-button',
                    text: 'Imprimir',
                    exportOptions: { columns: ':visible:not(:last-child)' }
                },
                'colvis',
                'pageLength'
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}",
                decimal: ',',
                thousands: '.'
            },
            order: [[0, 'desc']],
            columnDefs: [
                { targets: [0, 1, 2, 9, 10, 11, 13, 14], className: 'dt-center' },
                { targets: [7, 8, 9, 10, 11], visible: false }
            ]
        });

        // Filtros KPI y selectores
        $('.prop-kpi-card').on('click', function () {
            $('.prop-kpi-card').removeClass('is-active');
            $(this).addClass('is-active');
            currentScope = $(this).data('scope') || '';
            table.ajax.reload();
        });

        $('#filterStatus, #filterCategory').on('change', function () {
            table.ajax.reload();
        });

        $('#btnResetFilters').on('click', function () {
            currentScope = '';
            $('#filterStatus').val('');
            $('#filterCategory').val('');
            $('.prop-kpi-card').removeClass('is-active');
            $('.prop-kpi-card[data-scope=""]').addClass('is-active');
            table.search('').ajax.reload();
        });

        function buildPropertyThumbHtml(code, mainPhoto) {
            if (!mainPhoto || !code) return '';
            var src = photosBaseUrl + '/' + code + '/main/' + mainPhoto;
            return '<img src="' + src + '" onerror="this.style.display=\'none\'" style="max-width:220px;max-height:140px;object-fit:cover;border-radius:8px;margin-bottom:10px;border:1px solid #e2e8f0;" /><br>';
        }

        function extractAjaxError(xhr) {
            if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                return xhr.responseJSON.message;
            }
            if (xhr && xhr.status === 403) {
                return 'No tienes permisos para realizar esta acción.';
            }
            if (xhr && xhr.status === 419) {
                return 'Tu sesión ha expirado. Recarga la página e intenta nuevamente.';
            }
            return 'Ocurrió un error inesperado al procesar la solicitud.';
        }

        // Eliminar inmueble (SoftDelete)
        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var url = $btn.data('url');
            var code = $btn.data('code') || '';
            var title = $btn.data('title') || '';
            var agent = $btn.data('agent') || 'Sin asignar';
            var mainPhoto = $btn.data('main_photo') || '';

            Swal.fire({
                html: buildPropertyThumbHtml(code, mainPhoto) +
                    '¿Está seguro de enviar a papelera el inmueble con código <b>' + $('<div>').text(code).html() + '</b><br>' +
                    '<b style="color:#1b5e20;">' + $('<div>').text(title).html() + '</b><br>' +
                    'Agente: <b>' + $('<div>').text(agent).html() + '</b>?',
                iconHtml: '<img src="' + logoAlertUrl + '" style="max-width:280px;height:auto;" /><hr />',
                customClass: { icon: 'no-border' },
                showCancelButton: true,
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                width: 440,
                allowOutsideClick: false,
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: url,
                        method: 'DELETE',
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({
                                text: resp.message || 'Inmueble eliminado exitosamente.',
                                icon: 'success',
                                confirmButtonColor: '#2e7d32',
                                confirmButtonText: 'Aceptar'
                            }).then(function () {
                                window.location.reload();
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({
                                text: extractAjaxError(xhr),
                                icon: 'warning',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    });
                }
            });
        });

        // Restaurar inmueble
        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var url = $btn.data('url');
            var code = $btn.data('code') || '';
            var title = $btn.data('title') || '';
            var agent = $btn.data('agent') || 'Sin asignar';
            var mainPhoto = $btn.data('main_photo') || '';

            Swal.fire({
                html: buildPropertyThumbHtml(code, mainPhoto) +
                    '¿Está seguro de restaurar el inmueble con código <b>' + $('<div>').text(code).html() + '</b><br>' +
                    '<b style="color:#1b5e20;">' + $('<div>').text(title).html() + '</b><br>' +
                    'Agente: <b>' + $('<div>').text(agent).html() + '</b>?',
                iconHtml: '<img src="' + logoAlertUrl + '" style="max-width:280px;height:auto;" /><hr />',
                customClass: { icon: 'no-border' },
                showCancelButton: true,
                confirmButtonColor: '#2e7d32',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, restaurar',
                cancelButtonText: 'Cancelar',
                width: 440,
                allowOutsideClick: false,
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: url,
                        method: 'POST',
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({
                                text: resp.message || 'Inmueble restaurado exitosamente.',
                                icon: 'success',
                                confirmButtonColor: '#2e7d32',
                                confirmButtonText: 'Aceptar'
                            }).then(function () {
                                window.location.reload();
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({
                                text: extractAjaxError(xhr),
                                icon: 'warning',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
