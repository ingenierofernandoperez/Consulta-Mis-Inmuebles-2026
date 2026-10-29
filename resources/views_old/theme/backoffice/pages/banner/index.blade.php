@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Banners')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}"
            style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.banner.index') }}" style="color:black;">Banners</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.export') }}">Exportar</a></li>
@endsection

@section('content')
    <section class="users-list-wrapper section">
        <div class="users-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="responsive-table">
                        <table id="banners" class="display black-text" role="grid" aria-describedby="banners_info"
                            style="width:100%">
                            <thead>
                                <tr class="green-text">
                                    <th class="centraTh">Id</th>
                                    <th class="centraTh">Código</th>
                                    <th class="centraTh">Nombre</th>
                                    <th class="centraTh">Subtítulo</th>
                                    <th class="centraTh">Teléfono</th>
                                    <th class="centraTh">Email</th>
                                    <th class="centraTh">Enlace (URL)</th>
                                    <th class="centraTh">Banner Móvil</th>
                                    <th class="centraTh">Banner PC</th>
                                    <th class="centraTh">Acción</th>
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
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8"
        src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}">
    </script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}">
    </script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}">
    </script>
    <script type="text/javascript" charset="utf8">
        $('body').on('click', '.botonEliminar', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var banner = $(this).data('banner');
            var name = $(this).data('name');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            Swal.fire({
                text: "¿Está seguro de eliminar el banner con nombre: " + name + "?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: 'green',
                cancelButtonColor: 'red',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                width: 400,
                allowOutsideClick: false,
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        // Ajustamos la URL para que concuerde con un estándar resource.
                        // Si tu ruta es distinta, avísame.
                        url: 'banner/' + id,
                        method: 'DELETE',
                        dataType: 'json',
                        success: function(resp) {
                            if (resp.success) {
                                Swal.fire({
                                    text: resp.message,
                                    icon: 'success',
                                    confirmButtonColor: 'green',
                                    confirmButtonText: 'Aceptar',
                                    width: 400,
                                    allowOutsideClick: false,
                                    reverseButtons: true
                                }).then(function(result) {
                                    if (result.value) {
                                        $("#fila" + id).remove();
                                        $('#banners').DataTable().ajax
                                            .reload(); // Recarga la tabla sin refrescar la web entera
                                    }
                                });
                            } else {
                                toastr.error(resp.message);
                            }
                        },
                        error: function(response, status, xhr) {
                            Swal.fire({
                                text: response.responseJSON ? response.responseJSON
                                    .message : 'Error al eliminar',
                                icon: 'error',
                                confirmButtonText: 'Aceptar',
                            });
                        }
                    });
                }
            });
        });

        $(function() {
            var table = $('#banners').DataTable({
                responsive: true,
                destroy: true,
                dom: 'Bfrtip',
                rowId: 'id',
                processing: true,
                serverSide: true,
                ordering: true,
                paging: true,
                info: true,
                fixedColumns: true,
                searching: true,
                type: 'POST',
                autoWidth: true,
                lengthMenu: [
                    [10, 25, 50, -1],
                    ['10', '25', '50', 'Todos'],
                ],
                pageLength: 10,
                ajax: "{{ route('backoffice.banner.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'subtitle',
                        name: 'subtitle'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'link',
                        name: 'link',
                        render: function(data) {
                            return data ? '<a href="' + data + '" target="_blank">Enlace</a>' :
                                '<span class="grey-text">N/A</span>';
                        }
                    },
                    {
                        data: 'short_banner',
                        name: 'short_banner',
                        render: function(data) {
                            if (!data) return '<span class="grey-text">Sin Imagen</span>';
                            // Usamos una ruta absoluta absoluta garantizada
                            return '<img src="{{ asset('images/banners/short_banner/') }}/' +
                                data +
                                '" style="height:50px; width:50px; object-fit:cover; border-radius:4px;">';
                        }
                    },
                    {
                        data: 'long_banner',
                        name: 'long_banner',
                        render: function(data) {
                            if (!data) return '<span class="grey-text">Sin Imagen</span>';
                            return '<img src="{{ asset('images/banners/long_banner/') }}/' + data +
                                '" style="height:50px; width:100px; object-fit:cover; border-radius:4px;">';
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                buttons: [{
                        text: '<u>I</u>ngresar',
                        className: 'dt-button',
                        key: {
                            key: 'i',
                            altKey: true
                        },
                        action: function(e, dt, node, config) {
                            window.location = "{{ route('backoffice.banner.create') }}";
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        className: 'dt-button',
                        text: 'Pd<u>f</u>',
                        key: {
                            key: 'f',
                            altKey: true
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        className: 'dt-button',
                        text: '<u>E</u>xcel',
                        key: {
                            key: 'E',
                            altKey: true
                        }
                    },
                    'colvis',
                    'pageLength',
                ],
                language: {
                    url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
                },
                order: [
                    [0, 'desc']
                ],
                columnDefs: [{
                        targets: [0],
                        className: 'dt-center text-green'
                    },
                    {
                        targets: [1, 4, 5, 6],
                        className: 'dt-center'
                    },
                    {
                        targets: [2, 3],
                        className: 'dt-left'
                    },
                    {
                        targets: [7, 8],
                        className: 'dt-center',
                        orderable: false,
                        searchable: false
                    },
                    {
                        targets: [9],
                        className: 'dt-center',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
    </script>
@endsection
