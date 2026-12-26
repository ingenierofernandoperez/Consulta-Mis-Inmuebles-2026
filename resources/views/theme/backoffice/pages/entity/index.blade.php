@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Entidades Inmobiliarias y Cercanas')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.entity.index') }}" style="color:black;">Entidades</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.create') }}">Nueva entidad</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeentity.index') }}">Categorías (Tipos de Entidad)</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('frontoffice.entidades.index') }}" target="_blank">Directorio Público Web</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.export') }}">Exportar Excel</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.import') }}">Importar Excel</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'account_balance',
        'title' => 'Directorio Nacional de Entidades Inmobiliarias y Entorno',
        'subtitle' => 'Gestiona Notarías, Curadurías Urbanas, ORIP, Casas de Justicia, Catastro, Lonjas, Servicios Públicos y Entidades Cercanas de toda Colombia.',
        'actions' => [
            ['url' => route('backoffice.entity.create'), 'label' => 'Nueva Entidad', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.typeentity.index'), 'label' => 'Categorías Web', 'icon' => 'category'],
            ['url' => route('frontoffice.entidades.index'), 'label' => 'DataTable Web', 'icon' => 'public'],
            ['url' => route('frontoffice.catalogo.entidades') . '#page/1', 'label' => 'Flipbook 3D', 'icon' => 'import_contacts'],
            ['url' => route('backoffice.entity.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">place</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Entidades Activas</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">gavel</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $realEstateCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Gestión Inmobiliaria</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">storefront</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $entornoCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Entorno Cercano</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">public</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $frontendVisibleCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Publicadas en Frontend</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-bar" style="flex-wrap:wrap;gap:12px;">
                <div class="cmi-pill-group" id="entityStatusTabs">
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'active' ? 'is-active' : '' }}" data-status="active">
                        Activas <span class="cmi-pill-cnt">{{ $activeCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'frontend' ? 'is-active' : '' }}" data-status="frontend">
                        Públicas Web <span class="cmi-pill-cnt">{{ $frontendVisibleCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'real_estate' ? 'is-active' : '' }}" data-status="real_estate">
                        Gestión Inmobiliaria <span class="cmi-pill-cnt">{{ $realEstateCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'entorno' ? 'is-active' : '' }}" data-status="entorno">
                        Entorno <span class="cmi-pill-cnt">{{ $entornoCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'trashed' ? 'is-active' : '' }}" data-status="trashed">
                        Papelera <span class="cmi-pill-cnt">{{ $trashedCount ?? 0 }}</span>
                    </button>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                    <select id="filterTypeEntity" class="cmi-filter-select browser-default" style="min-width:190px;">
                        <option value="">Todas las categorías</option>
                        @foreach($typeEntities ?? [] as $te)
                            <option value="{{ $te->id }}" {{ request('type_entity_id') == $te->id ? 'selected' : '' }}>
                                {{ ($te->is_real_estate === 'Si' ? '🏛 ' : '📍 ') . $te->name }}
                            </option>
                        @endforeach
                    </select>

                    <select id="filterStateCode" class="cmi-filter-select browser-default" style="min-width:165px;">
                        <option value="">Todos los departamentos</option>
                        @foreach($states ?? [] as $st)
                            <option value="{{ $st->state_code }}">{{ $st->state_name }}</option>
                        @endforeach
                    </select>

                    <select id="filterCityCode" class="cmi-filter-select browser-default" style="min-width:155px;">
                        <option value="">Todas las ciudades</option>
                    </select>

                    <button type="button" id="btnSyncColombiaCatalog" class="btn-small" style="background:#0f3d21;color:#ffffff !important;border-radius:10px;font-weight:700;text-transform:none;height:36px;line-height:36px;">
                        <i class="material-icons left" style="margin-right:5px;">sync</i> Sincronizar Catálogo Colombia
                    </button>
                </div>
            </div>

            <div class="responsive-table" style="overflow-x:auto;">
                <table id="entities" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Entidad / Dirección</th>
                            <th>Categoría</th>
                            <th>Representante / Titular</th>
                            <th>Ubicación</th>
                            <th>Contacto</th>
                            <th>Frontend</th>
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
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var table = $('#entities').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], ['10', '25', '50', '100', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.entity.index') }}",
                data: function (d) {
                    d.status = currentStatus;
                    d.type_entity_id = $('#filterTypeEntity').val() || '';
                    d.state_code = $('#filterStateCode').val() || '';
                    d.city_code = $('#filterCityCode').val() || '';
                }
            },
            columns: [
                { data: 'id', name: 'entities.id', className: 'center-align' },
                { data: 'entity_info', name: 'entities.name' },
                { data: 'type_badge', name: 'type_entities.name' },
                { data: 'representative', name: 'entities.representative_name' },
                { data: 'location', name: 'cities.city_name' },
                { data: 'contact', name: 'entities.phone' },
                { data: 'frontend_toggle', name: 'entities.show_in_frontend', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            order: [[1, 'asc']],
            buttons: [
                {
                    text: '<i class="material-icons">add_circle</i> Nueva Entidad',
                    className: 'dt-button cmi-btn-add',
                    action: function () { window.location = "{{ route('backoffice.entity.create') }}"; }
                },
                { extend: 'pdfHtml5', text: '<i class="material-icons">picture_as_pdf</i> PDF', className: 'dt-button cmi-btn-pdf', orientation: 'landscape', pageSize: 'LEGAL', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'excelHtml5', text: '<i class="material-icons">grid_on</i> Excel', className: 'dt-button cmi-btn-excel', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'csvHtml5', text: '<i class="material-icons">description</i> CSV', className: 'dt-button cmi-btn-csv', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'print', text: '<i class="material-icons">print</i> Imprimir', className: 'dt-button cmi-btn-print', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                { extend: 'copyHtml5', text: '<i class="material-icons">content_copy</i> Copiar', className: 'dt-button cmi-btn-copy', exportOptions: { columns: [0, 1, 2, 3, 4, 5] } },
                'colvis',
                'pageLength'
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });

        $('#entityStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#entityStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('#filterTypeEntity, #filterCityCode').on('change', function () {
            table.ajax.reload();
        });

        $('#filterStateCode').on('change', function () {
            var st = $(this).val();
            var $city = $('#filterCityCode');
            $city.html('<option value="">Todas las ciudades</option>');
            if (st) {
                $.get('/entity/geo/cities/' + encodeURIComponent(st), function (rows) {
                    if (Array.isArray(rows)) {
                        rows.forEach(function (c) {
                            $city.append('<option value="' + c.city_code + '">' + c.city_name + '</option>');
                        });
                    }
                });
            }
            table.ajax.reload();
        });

        $('body').on('click', '.btn-toggle-frontend', function () {
            var $btn = $(this);
            var id = $btn.data('id');
            $btn.prop('disabled', true);
            $.ajax({
                url: '/entity/' + id + '/toggle-frontend',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                success: function (resp) {
                    if (resp && resp.success) {
                        table.ajax.reload(null, false);
                        if (window.toastr) toastr.success(resp.message);
                    }
                },
                error: function () {
                    $btn.prop('disabled', false);
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo actualizar la visibilidad.' });
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: '¿Eliminar entidad?',
                text: 'Se enviará a la papelera: ' + name,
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
                        url: '/entity/' + id + '/destroy',
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        success: function (resp) {
                            Swal.fire({ icon: 'success', title: 'Eliminada', text: resp.message, confirmButtonColor: '#15803d' });
                            table.ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            Swal.fire({ icon: 'error', title: 'Error', text: (xhr.responseJSON && xhr.responseJSON.message) || 'No se pudo eliminar la entidad.' });
                        }
                    });
                }
            });
        });

        $('body').on('click', '.btn-restore-entity', function () {
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('backoffice.entity.make_restore') }}",
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { id: id },
                success: function () {
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Restaurada', text: 'La entidad volvió a estar activa.', confirmButtonColor: '#15803d' });
                }
            });
        });

        $('#btnSyncColombiaCatalog').on('click', function () {
            var $b = $(this);
            Swal.fire({
                title: '¿Sincronizar Catálogo Colombia?',
                text: 'Alimentará y actualizará notarías, curadurías urbanas, ORIP, casas de justicia, catastro, lonjas, servicios públicos y entidades cercanas (supermercados, droguerías, clínicas, bombas de gasolina, etc.) en todo Colombia sin sobrescribir tus ediciones.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#15803d',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, sincronizar',
                cancelButtonText: 'Cancelar'
            }).then(function (res) {
                if (!res.isConfirmed) return;
                $b.prop('disabled', true);
                Swal.fire({ title: 'Sincronizando entidades de Colombia...', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });
                $.ajax({
                    url: "{{ route('backoffice.entity.sync_catalog') }}",
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function (resp) {
                        Swal.fire({ icon: 'success', title: 'Catálogo sincronizado', text: resp.message, confirmButtonColor: '#15803d' }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function () {
                        $b.prop('disabled', false);
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo completar la sincronización.' });
                    }
                });
            });
        });
    });
    </script>
@endsection
