@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Ciudades')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.city.index') }}" style="color:black;">Ciudades</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.city.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.city.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.city.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.city.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.city.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.city.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="cities" class="display black-text" role="grid" aria-describedby="cities_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">País</th>
                                <th class="centraTh">Departamento</th>
                                <th class="centraTh">Ciudad</th>
                                <th class="centraTh">Seo</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Bandera</th>
                                <th class="centraTh">Activo</th>
                                <th class="centraTh">Creado</th>
                                <th class="centraTh">Editado</th>
                                <th class="centraTh">Eliminado</th>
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
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" charset="utf8">
    $('body').on('click', '.botonEliminar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var city = $(this).data('city');
        var name = $(this).data('name');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar la ciudad con nombre: "+ name +"?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'green',
            cancelButtonColor: 'red',
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar',
            width: 400,
            allowOutsideClick: false,
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed || result.value) {
                $.ajax({
                    url: '/city/' + id + '/destroy',
                    method: 'DELETE',
                    dataType:'json',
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
                                if (result.isConfirmed || result.value) {
                                    $("#fila"+id).remove();
                                    window.location.reload();
                                }
                            });
                        } else {
                            toastr.error(resp.message);
                        }
                    },
                    error: function(response, status, xhr) {
                        Swal.fire({
                            text: response.responseJSON.message,
                            icon: 'warning',
                            confirmButtonText: 'Aceptar',
                        }).then(() => {
                            $("#fila"+id).remove();
                            //window.location.reload();
                        });
                    }
                });
            }
        });
    });
    $(function () {
        var table = $('#cities').DataTable({
            "responsive": true,
            "destroy": true,
            "dom": 'Bfrtip',
            "rowId": 'id',
            "processing": true,
            "serverSide": true,
            "stateSave": false,
            "altEditor": true,
            "ordering": true,
            "paging": true,
            "info": true,
            type: 'POST',
            renderer: 'bootstrap',
            "fixedColumns": true,
            "searching": true,
            "autoWidth": true,
            "lengthMenu": [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', 'Todos' ],
            ],
            "pageLength": 10,
            "select": true,
            "pagingType": "full_numbers",
            "ajax": "{{ route('backoffice.city.index') }}",
            "columns": [
                {"data": 'id', "name": 'id'},
                {"data": 'country_name', "name": 'country_name'},
                {"data": 'state_name', "name": 'state_name'},
                {"data": 'city_name', "name": 'city_name'},
                {"data": 'city_slug', "name": 'city_slug'},
                {"data": 'city_code', "name": 'city_code'},
                {"data": 'flag', "name": 'flag',
                    "render": function (flag, type, row, meta) {
                        var imgsrc = flag;
                        if(imgsrc != null )
                        {
                            return '<img class="z-depth-2" src="images/cities/flags/' + imgsrc + '" title="" alt="" height="25px" width="45px">';
                        }
                        else
                        {
                            return '<img class="z-depth-2" src="images/cities/flags/image_default.png" height="25px" width="45px">';
                        }
                    }
                },
                {"data": 'active', "name": 'active'},
                {"data": 'created_at', "name": 'created_at'},
                {"data": 'updated_at', "name": 'updated_at'},
                {"data": 'deleted_at', "name": 'deleted_at'},
                {"data": 'action', "name": 'action', "orderable": false, "searchable": false},
            ],
            "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
            "buttons": [
            {
                "text": '<u>I</u>ngresar',
                "className": "dt-button",
                "key": {
                    "key": 'i',
                    "altKey": true
                },
                action: function ( e, dt, node, config )
                {
                    window.location = "{{ route('backoffice.city.create') }}";
                }
            },
            {
                "extend": 'pdfHtml5',
                "className": "dt-button",
                "text": 'Pd<u>f</u>',
                "key": {
                    "key": 'f',
                    "altKey": true
                }
            },
            {
                "extend": 'csvHtml5',
                "className": "dt-button",
                "text": 'Cs<u>v</u>',
                "key": {
                    "key": 'v',
                    "altKey": true
                }
            },
            {
                "text": 'E<u>x</u>portar',
                "className": "dt-button",
                "key": {
                    "key": 'x',
                    "altKey": true
                },
                action: function ( e, dt, node, config )
                {
                    window.location = "{{ route('backoffice.city.export') }}";
                }
            },
            {
                "text": 'Impo<u>r</u>tar',
                "className": "dt-button",
                "key": {
                    "key": 'r',
                    "altKey": true
                },
                action: function ( e, dt, node, config )
                {
                    window.location = "{{ route('backoffice.city.import') }}";
                }
            },
            {
                "extend": 'print',
                "className": "dt-button",
                "text": 'Im<u>p</u>rimir',
                "exportOptions": {
                    "columns": ':visible'
                },
                "autoPrint": true,
                "key": {
                    "key": 'p',
                    "altKey": true
                },
                customize: function ( win ) {
                $(win.document.body)
                    .css( 'font-size', '10pt' )
                    .prepend(
                        '<img src="https://consultamisinmuebles.com/assets/frontoffice/img/logo.png" style="position:absolute; top:0; left:0;" /><br />'
                    );

                $(win.document.body).find( 'table' )
                    .addClass( 'compact' )
                    .css( 'font-size', 'inherit' );
                }
            },
            {
                "extend": 'copyHtml5',
                "text": 'C<u>o</u>piar',
                "className": "dt-button copyButton",
                "key": {
                    "key": 'o',
                    "altKey": true
                }
            },
            {
                "extend": 'excelHtml5',
                "className": "dt-button",
                "text": '<u>E</u>xcel',
                "key": {
                    "key": 'e',
                    "altKey": true
                }
            },
            'colvis',
            'pageLength',
            ],
            "language": {
                "url": "{{ asset('assets/backoffice/js/scripts/es_es.json') }}",
                "decimal": ",",
                "thousands": "."
            },
            "order": [
                [7, 'desc']
            ],
            "columnDefs": [
                {
                    "targets": [ 0 ],
                    "className": "dt-center text-green cursorManito",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 1 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 2 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 3 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 4 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 5 ],
                    "className": "dt-center",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": false,
                    "orderable": true
                },
                {
                    "targets": [ 6 ],
                    "className": "dt-center",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": false,
                    "orderable": true
                },
                {
                    "targets": [ 7 ],
                    "className": "dt-center",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 8 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": false,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 9 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": false,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 10 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": false,
                    "searchable": true,
                    "orderable": true
                },
                {
                    "targets": [ 11 ],
                    "className": "dt-left",
                    "autoWidth": true,
                    "visible": true,
                    "searchable": true,
                    "orderable": true
                }
            ]
        });
    });
    </script>
@endsection
