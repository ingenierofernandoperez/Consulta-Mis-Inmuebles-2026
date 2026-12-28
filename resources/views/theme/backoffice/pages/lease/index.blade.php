@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Arrendamientos (Histórico)')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Gerencia</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.lease.index') }}" style="color:black;">Arrendamientos</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'vpn_key',
        'title' => 'Arrendamientos Históricos',
        'subtitle' => 'Consulta y gestión de registros de arrendamiento, inmuebles, partes, vigencias y cánones',
        'actions' => [
            ['url' => route('backoffice.lease.create'), 'label' => 'Nuevo Arrendamiento', 'icon' => 'add_circle', 'primary' => true],
            ['url' => route('backoffice.juridica.contrataciones.index', ['type' => 'arriendo']), 'label' => 'Central Jurídica Arriendos', 'icon' => 'gavel'],
            ['url' => route('backoffice.lease.restore'), 'label' => 'Papelera', 'icon' => 'restore_from_trash'],
        ],
    ])

    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="leases" class="display black-text" role="grid" aria-describedby="leases_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Inmueble</th>
                                <th class="centraTh">Propietario</th>
                                <th class="centraTh">Arrendatario</th>
                                <th class="centraTh">Deudor</th>
                                <th class="centraTh">Agente</th>
                                <th class="centraTh">Referido</th>
                                <th class="centraTh">Período</th>
                                <th class="centraTh">F. Inicio</th>
                                <th class="centraTh">F. Final</th>
                                <th class="centraTh">Canon</th>
                                <th class="centraTh">Activo</th>
                                <th class="centraTh">Acción</th>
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
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" charset="utf8">
    $(function () {
        function formatDateEs(val) {
            if (!val) return '—';
            var s = String(val).slice(0, 10);
            var parts = s.split('-');
            if (parts.length === 3) {
                return parts[2] + '/' + parts[1] + '/' + parts[0];
            }
            var d = new Date(val);
            return isNaN(d.getTime()) ? String(val) : d.toLocaleDateString('es-CO');
        }

        var table = $('#leases').DataTable({
            responsive: true,
            destroy: true,
            dom: 'Bfrtip',
            rowId: 'id',
            processing: true,
            serverSide: true,
            stateSave: false,
            ordering: true,
            paging: true,
            info: true,
            searching: true,
            autoWidth: false,
            lengthMenu: [
                [10, 25, 50, -1],
                ['10', '25', '50', 'Todos']
            ],
            pageLength: 10,
            pagingType: 'full_numbers',
            ajax: {
                url: "{{ route('backoffice.lease.index') }}",
                type: 'GET',
                error: function (xhr) {
                    console.error('DataTables /lease error:', xhr.status, xhr.responseText);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error cargando arrendamientos',
                            text: 'HTTP ' + xhr.status + '. Intenta recargar la página.',
                            confirmButtonColor: '#15803d'
                        });
                    }
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'code_lease', name: 'code_lease' },
                {
                    data: 'code',
                    name: 'code',
                    render: function (code, type, row) {
                        if (!code) return '<span style="color:#94a3b8;">—</span>';
                        var target = row && row.property_slug ? row.property_slug : code;
                        return '<a href="/property/' + encodeURIComponent(target) + '/show" target="_blank" title="Ver inmueble ' + code + '" style="font-weight:700;color:#15803d;">' + code + '</a>';
                    }
                },
                { data: 'owner', name: 'owner' },
                { data: 'tenant', name: 'tenant' },
                { data: 'debtor', name: 'debtor' },
                { data: 'agent', name: 'agent' },
                { data: 'referer', name: 'referer' },
                { data: 'periodo', name: 'periodo' },
                {
                    data: 'date_ini',
                    name: 'date_ini',
                    render: function (val) { return formatDateEs(val); }
                },
                {
                    data: 'date_end',
                    name: 'date_end',
                    render: function (val) { return formatDateEs(val); }
                },
                {
                    data: 'canon',
                    name: 'canon',
                    render: $.fn.dataTable.render.number('.', ',', 0, '$')
                },
                {
                    data: 'active',
                    name: 'active',
                    render: function (active) {
                        if (String(active).toLowerCase() === 'si') {
                            return '<span class="badge green lighten-5 green-text text-accent-4">Si</span>';
                        }
                        return '<span class="badge pink lighten-5 pink-text text-accent-2">' + (active || 'No') + '</span>';
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            buttons: [
                {
                    text: '<u>I</u>ngresar',
                    className: 'dt-button',
                    key: { key: 'i', altKey: true },
                    action: function () {
                        window.location = "{{ route('backoffice.lease.create') }}";
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'dt-button',
                    text: 'Pd<u>f</u>',
                    key: { key: 'f', altKey: true },
                    exportOptions: { columns: ':visible:not(:last-child)' }
                },
                {
                    extend: 'csvHtml5',
                    className: 'dt-button',
                    text: 'Cs<u>v</u>',
                    key: { key: 'v', altKey: true },
                    exportOptions: { columns: ':visible:not(:last-child)' }
                },
                {
                    text: 'E<u>x</u>portar',
                    className: 'dt-button',
                    key: { key: 'x', altKey: true },
                    action: function () {
                        window.location = "{{ route('backoffice.lease.export') }}";
                    }
                },
                {
                    text: 'Impo<u>r</u>tar',
                    className: 'dt-button',
                    key: { key: 'r', altKey: true },
                    action: function () {
                        window.location = "{{ route('backoffice.lease.import') }}";
                    }
                },
                {
                    extend: 'print',
                    className: 'dt-button',
                    text: 'Im<u>p</u>rimir',
                    key: { key: 'p', altKey: true },
                    exportOptions: { columns: ':visible:not(:last-child)' },
                    autoPrint: true
                },
                {
                    extend: 'copyHtml5',
                    text: 'C<u>o</u>piar',
                    className: 'dt-button copyButton',
                    key: { key: 'o', altKey: true },
                    exportOptions: { columns: ':visible:not(:last-child)' }
                },
                {
                    extend: 'excelHtml5',
                    className: 'dt-button',
                    text: '<u>E</u>xcel',
                    key: { key: 'e', altKey: true },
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
                { targets: 0, className: 'dt-center text-green cursorManito' },
                { targets: 1, className: 'dt-center', visible: true },
                { targets: 2, className: 'dt-center' },
                { targets: [9, 10, 11, 12, 13], className: 'dt-center' },
                { targets: 13, searchable: false, orderable: false }
            ],
            drawCallback: function () {
                if ($.fn.tooltip) {
                    $('[data-toggle="tooltip"]').tooltip({ html: true });
                }
            }
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var codeLease = $(this).data('code') || ('#' + id);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            Swal.fire({
                title: '¿Eliminar arrendamiento?',
                text: '¿Está seguro de eliminar el arrendamiento con código: ' + codeLease + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#15803d',
                cancelButtonColor: '#dc2626',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                width: 420,
                allowOutsideClick: false,
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: '/lease/' + id + '/destroy',
                        method: 'DELETE',
                        dataType: 'json',
                        success: function (resp) {
                            if (resp && resp.success) {
                                Swal.fire({
                                    text: resp.message || 'Arrendamiento eliminado.',
                                    icon: 'success',
                                    confirmButtonColor: '#15803d',
                                    confirmButtonText: 'Aceptar',
                                    width: 400
                                }).then(function () {
                                    table.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    text: (resp && resp.message) || 'No se pudo eliminar.',
                                    icon: 'error',
                                    confirmButtonColor: '#15803d'
                                });
                            }
                        },
                        error: function (xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error al eliminar el arrendamiento.';
                            Swal.fire({
                                text: msg,
                                icon: 'warning',
                                confirmButtonColor: '#15803d',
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
