@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Categorías de Noticias')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .dt-head-center {
            text-align: center;
        }
        thead, th {
            text-align: center;
        }

    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.categorypost.index') }}" style="color:black;">Categorías de Noticias</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="categorypost" class="display black-text" role="grid" aria-describedby="categorypost_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th>Id</th>
                                <th>Imagen</th>
                                <th>Categoría</th>
                                <th>Prefijo</th>
                                <th>Descripción</th>
                                <th>Creado</th>
                                <th>Editado</th>
                                <th>Eliminado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            var table = $('#categorypost').DataTable({
                "dom": 'Bfrtip',
                "processing": true,
                "serverSide": true,
                "ajax": "{{ route('backoffice.categorypost.index') }}",
                "columns": [
                    {data: 'id', name: 'id'},
                    {data: 'image', name: 'image',
                        render: function (image, type, row, meta) {
                            var imgsrc = image;
                            if(imgsrc == null)
                            {
                                return '<img class="img-responsive" src="images/categories/images/image_default.png" alt="" height="35px" width="35px">';
                            }
                            else
                            {
                                return '<img class="img-responsive" src="images/categories/images/' + imgsrc +'" alt="" height="35px" width="35px">';
                            }
                        }
                    },
                    {data: 'name', name: 'name'},
                    {data: 'slug', name: 'slug'},
                    {data: 'description', name: 'description'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'updated_at', name: 'updated_at'},
                    {data: 'deleted_at', name: 'deleted_at'},
                    {data: 'action', name: 'action', orderable: true, searchable: true},
                ],
                "responsive": true,
                "stateSave": false,
                "altEditor": true,
                "ordering": true,
                "paging": true,
                "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8],
                "searching": true,
                "info": true,
                "autoWidth": false,
                "pageLength": 10,
                "select": false,
                "details": true,
                "buttons": [
                    {
                        "text": 'Crear',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.categorypost.create') }}";
                        }
                    },
                    {
                        "text": 'Pdf',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.categorypost.generate') }}";
                        }
                    },
                    {
                        "text": 'Exportar',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.categorypost.export') }}";
                        }
                    },
                    {
                        "text": 'Importar',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.categorypost.import') }}";
                        }
                    },
                    'colvis',
                ],
                "language": {
                    "url": "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
                },
                "order": [
                    [0, 'asc']
                ],
                "columnDefs": [
                    {
                        "targets": [ 0 ],
                        "className": "dt-center",
                        "width": "1%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": [ 1 ],
                        "className": "dt-center",
                        "width": "5%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": [ 2 ],
                        "className": "dt-left",
                        "width": "20%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": [ 3 ],
                        "className": "dt-left",
                        "width": "5%",
                        "visible": false,
                        "searchable": true
                    },
                    {
                        "targets": [ 4 ],
                        "className": "dt-center",
                        "width": "5%",
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 5 ],
                        "className": "dt-center",
                        "width": "5%",
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 6 ],
                        "className": "dt-center",
                        "width": "5%",
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 7 ],
                        "className": "dt-center",
                        "width": "5%",
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 8 ],
                        "className": "dt-center",
                        "width": "5%",
                        "visible": true,
                        "searchable": false
                    }
                ]
            });
        });
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar esta categoría?",
                text: "Solo los administradores pueden deshacer esta acción.",
                type: "warning",
                icon: "warning",
                buttons: [
                    'No, cancelar!',
                    'Si, eliminar categoría!'
                ],
                dangerMode: true,
                showCancelButton: true,
                showConfirmButton: true,
                showLoaderOnConfirm: true,
                cancelButtonColor: '#6EB04F',
                confirmButtonColor: 'red',
                cancelButtonClass: "btn-white",
                confirmButtonClass: "btn-danger",
                cancelButtonText: "No, cancelar!",
                confirmButtonText: "Si, eliminar categoría!",
                closeOnConfirm: false,
                closeOnCancel: false
            }).then(function(isConfirm) {
                if (isConfirm) {
                    document.delete_form.submit();
                    swal("Eliminado!", "La categoría se ha eliminado!", "success");
                } else {
                    swal("Cancelado", "la categoría no se eliminó", "error");
                }
            });
        }
    </script>
@endsection
