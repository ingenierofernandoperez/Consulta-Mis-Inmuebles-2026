@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Tipos de Entidades')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeentity.index') }}" style="color:black;">Tipos de Entidades</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeentity.create') }}">Nueva categoría</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.index') }}">Ver Entidades</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('frontoffice.entidades.index') }}" target="_blank">Directorio Público Web</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeentity.export') }}">Exportar Excel</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeentity.import') }}">Importar Excel</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeentity.restore') }}">Papelera</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'category',
        'title' => 'Categorías / Tipos de Entidades',
        'subtitle' => 'Controla en 1 clic qué categorías inmobiliarias o de entorno se publican en el Directorio Web Frontend.',
        'actions' => [
            ['url' => route('backoffice.typeentity.create'), 'label' => 'Nueva Categoría', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.entity.index'), 'label' => 'Ver Entidades', 'icon' => 'place'],
            ['url' => route('frontoffice.entidades.index'), 'label' => 'Ver Frontend', 'icon' => 'public'],
            ['url' => route('backoffice.typeentity.export'), 'label' => 'Exportar', 'icon' => 'file_download'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">category</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activeCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Categorías Activas</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">public</i></div>
            <div>
                <div class="cmi-kpi-val" id="kpiFrontendCats">{{ $frontendCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Visibles en Frontend</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">account_balance</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $realEstateCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Gestión Inmobiliaria</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">storefront</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $entornoCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Entorno Cercano</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-bar">
                <div class="cmi-pill-group" id="teStatusTabs">
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'active' ? 'is-active' : '' }}" data-status="active">
                        Activas <span class="cmi-pill-cnt">{{ $activeCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'frontend' ? 'is-active' : '' }}" data-status="frontend">
                        Publicadas en Frontend <span class="cmi-pill-cnt">{{ $frontendCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'real_estate' ? 'is-active' : '' }}" data-status="real_estate">
                        Gestión Inmobiliaria <span class="cmi-pill-cnt">{{ $realEstateCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'entorno' ? 'is-active' : '' }}" data-status="entorno">
                        Entorno Cercano <span class="cmi-pill-cnt">{{ $entornoCount ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn {{ ($initialStatus ?? 'active') === 'trashed' ? 'is-active' : '' }}" data-status="trashed">
                        Papelera <span class="cmi-pill-cnt">{{ $trashedCount ?? 0 }}</span>
                    </button>
                </div>
                <div>
                    <button type="button" id="btnSyncCatalogFromCat" class="btn-small" style="background:#0f3d21;color:#ffffff !important;border-radius:10px;font-weight:700;text-transform:none;height:36px;line-height:36px;">
                        <i class="material-icons left" style="margin-right:6px;">sync</i> Sincronizar Catálogo Colombia
                    </button>
                </div>
            </div>

            <div class="responsive-table" style="overflow-x:auto;">
                <table id="typeentities" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Categoría / Descripción</th>
                            <th>Clasificación</th>
                            <th>Entidades</th>
                            <th>Mostrar en Frontend</th>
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

        var table = $('#typeentities').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], ['10', '25', '50', 'Todos']],
            ajax: {
                url: "{{ route('backoffice.typeentity.index') }}",
                data: function (d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'id', name: 'id', className: 'center-align' },
                { data: 'name_badge', name: 'name' },
                { data: 'scope_badge', name: 'is_real_estate', className: 'center-align' },
                { data: 'entities_count_badge', name: 'entities_count', className: 'center-align', searchable: false },
                { data: 'frontend_toggle', name: 'show_in_frontend', className: 'center-align' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
            ],
            order: [[1, 'asc']],
            buttons: [
                {
                    text: '<i class="material-icons">add_circle</i> Nueva Categoría',
                    className: 'dt-button cmi-btn-add',
                    action: function () { window.location = "{{ route('backoffice.typeentity.create') }}"; }
                },
                { extend: 'pdfHtml5', text: '<i class="material-icons">picture_as_pdf</i> PDF', className: 'dt-button cmi-btn-pdf', exportOptions: { columns: [0, 1, 2, 3, 4] } },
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

        $('#teStatusTabs').on('click', '.cmi-pill-btn', function () {
            $('#teStatusTabs .cmi-pill-btn').removeClass('is-active');
            $(this).addClass('is-active');
            currentStatus = $(this).data('status');
            table.ajax.reload();
        });

        $('body').on('click', '.btn-toggle-cat-frontend', function () {
            var $btn = $(this);
            var id = $btn.data('id');
            $btn.prop('disabled', true);
            $.ajax({
                url: '/typeentity/' + id + '/toggle-frontend',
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
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo actualizar la visibilidad en el frontend.' });
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: '¿Eliminar categoría?',
                text: 'Se moverá a la papelera: ' + name,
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
                        url: '/typeentity/' + id + '/destroy',
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        success: function (resp) {
                            Swal.fire({ icon: 'success', title: 'Eliminada', text: resp.message, confirmButtonColor: '#15803d' });
                            table.ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            Swal.fire({ icon: 'error', title: 'Error', text: (xhr.responseJSON && xhr.responseJSON.message) || 'No se pudo eliminar.' });
                        }
                    });
                }
            });
        });

        $('body').on('click', '.btn-restore-cat', function () {
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('backoffice.typeentity.make_restore') }}",
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { id: id },
                success: function () {
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Restaurada', text: 'La categoría ha sido restaurada.', confirmButtonColor: '#15803d' });
                }
            });
        });

        $('#btnSyncCatalogFromCat').on('click', function () {
            var $b = $(this);
            Swal.fire({
                title: '¿Sincronizar Catálogo Colombia?',
                text: 'Creará y enriquecerá categorías inmobiliarias, notarías, curadurías, ORIP, casas de justicia y entidades de entorno sin sobreescribir tus ediciones manuales.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#15803d',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, sincronizar ahora',
                cancelButtonText: 'Cancelar'
            }).then(function (res) {
                if (!res.isConfirmed) return;
                $b.prop('disabled', true);
                Swal.fire({ title: 'Sincronizando catálogo...', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });
                $.ajax({
                    url: "{{ route('backoffice.entity.sync_catalog') }}",
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function (resp) {
                        Swal.fire({ icon: 'success', title: 'Catálogo actualizado', text: resp.message, confirmButtonColor: '#15803d' }).then(function () {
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
