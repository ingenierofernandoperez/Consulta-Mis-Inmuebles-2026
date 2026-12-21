@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: PQRSF')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.pqrsf.index') }}" style="color:black;">PQRSF</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'headset_mic',
        'title' => 'Gestión de PQRSF (Atención al Cliente)',
        'subtitle' => 'Administra peticiones, quejas, reclamos, sugerencias y felicitaciones recibidas desde el sitio web.',
        'actions' => [
            ['url' => route('frontoffice.atencion-al-cliente.index'), 'label' => 'Ver Formulario Público', 'icon' => 'open_in_new', 'blank' => true],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">inbox</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['total'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Total Radicados</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">hourglass_empty</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['pendiente'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Pendientes</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">sync</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['en_proceso'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">En Proceso</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">check_circle</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['resuelto'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Resueltas</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-bar">
                <div class="cmi-pill-group" id="pqrsfStatusTabs">
                    <button type="button" class="cmi-pill-btn is-active" data-status="all">
                        Todos <span class="cmi-pill-cnt">{{ $stats['total'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-status="Pendiente">
                        Pendientes <span class="cmi-pill-cnt">{{ $stats['pendiente'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-status="En Proceso">
                        En Proceso <span class="cmi-pill-cnt">{{ $stats['en_proceso'] ?? 0 }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-status="Resuelto">
                        Resueltas <span class="cmi-pill-cnt">{{ $stats['resuelto'] ?? 0 }}</span>
                    </button>
                </div>
            </div>

            <div class="responsive-table">
                <table id="pqrsf-table" class="display" role="grid" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tipo</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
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
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            var currentStatus = 'all';
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            var table = $('#pqrsf-table').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                dom: 'Bfrtip',
                pageLength: 15,
                order: [[0, 'desc']],
                ajax: {
                    url: "{{ route('backoffice.pqrsf.index') }}",
                    data: function (d) {
                        d.status_filter = currentStatus;
                    }
                },
                columns: [
                    { data: 'id', name: 'id', className: 'center-align' },
                    { data: 'type', name: 'type', className: 'center-align' },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'subject', name: 'subject' },
                    { data: 'status', name: 'status', className: 'center-align' },
                    { data: 'created_at', name: 'created_at', className: 'center-align' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'center-align' }
                ],
                language: {
                    url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
                }
            });

            $('#pqrsfStatusTabs').on('click', '.cmi-pill-btn', function () {
                $('#pqrsfStatusTabs .cmi-pill-btn').removeClass('is-active');
                $(this).addClass('is-active');
                currentStatus = $(this).data('status');
                table.ajax.reload();
            });

            $('body').on('click', '.botonEliminar', function (e) {
                e.preventDefault();
                var id = $(this).data('id');
                var name = $(this).data('name');
                Swal.fire({
                    title: 'Eliminar PQRSF #' + id,
                    text: '¿Deseas eliminar la solicitud de "' + name + '"? Esta acción no se puede deshacer.',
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
                            url: "{{ url('pqrsf') }}/" + id,
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                            success: function (resp) {
                                Swal.fire({ text: resp.message || 'Registro eliminado.', icon: 'success', confirmButtonColor: '#15803d' })
                                    .then(function () { window.location.reload(); });
                            },
                            error: function () {
                                Swal.fire({ text: 'No se pudo eliminar el registro.', icon: 'error', confirmButtonColor: '#b91c1c' });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
