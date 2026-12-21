@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Publicaciones de Inmuebles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.publication.index') }}" style="color:black;">Publicaciones</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="publications" class="display black-text" role="grid" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Inmueble</th>
                                <th class="centraTh">Tipo Publicación</th>
                                <th class="centraTh">Portales / Web</th>
                                <th class="centraTh">En Portal</th>
                                <th class="centraTh">Red Agentes</th>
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
    <script type="text/javascript">
    $(function () {
        var table = $('#publications').DataTable({
            dom: 'Bfrtip',
            processing: true,
            serverSide: true,
            ajax: "{{ route('backoffice.publication.index') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'property_label', name: 'property_id'},
                {data: 'type_label', name: 'type_publication_id'},
                {data: 'websites', name: 'websites'},
                {data: 'on_real_state_label', name: 'on_real_state'},
                {data: 'agents_share_label', name: 'agents_share'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            responsive: true,
            order: [[0, 'desc']],
            pageLength: 10,
            buttons: [
                { text: 'Ingresar', action: function () { window.location = "{{ route('backoffice.publication.create') }}"; } },
                { extend: 'pdfHtml5', text: 'Pdf', orientation: 'landscape', pageSize: 'LETTER', exportOptions: { columns: [0,1,2,3,4,5] } },
                { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0,1,2,3,4,5] } },
                { extend: 'csvHtml5', text: 'Csv', exportOptions: { columns: [0,1,2,3,4,5] } },
                { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0,1,2,3,4,5] } },
                { extend: 'copyHtml5', text: 'Copiar', exportOptions: { columns: [0,1,2,3,4,5] } },
                { text: 'Importar', action: function () { window.location = "{{ route('backoffice.publication.import') }}"; } },
                { extend: 'colvis', text: 'Columnas' },
                { extend: 'pageLength', text: 'Mostrar 10 filas' },
                { text: 'Restaurar', action: function () { window.location = "{{ route('backoffice.publication.restore') }}"; } }
            ]
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name') || ('#' + id);
            Swal.fire({
                text: '¿Está seguro de eliminar la publicación ' + name + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#15803d',
                cancelButtonColor: '#dc2626',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: '/publication/' + id + '/destroy',
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        dataType: 'json',
                        success: function (resp) {
                            Swal.fire({ text: resp.message || 'Publicación eliminada.', icon: 'success', confirmButtonColor: '#15803d' });
                            table.ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            Swal.fire({ text: (xhr.responseJSON && xhr.responseJSON.message) || 'No fue posible eliminar el registro.', icon: 'error' });
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
