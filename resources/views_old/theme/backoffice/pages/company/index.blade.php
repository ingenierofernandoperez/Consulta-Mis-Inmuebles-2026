@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Agencia')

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
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" style="color:black;">Agencia</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="agencies" class="display black-text" role="grid" aria-describedby="agencies_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Agencia</th>
                                <th class="centraTh">Prefijo</th>
                                <th class="centraTh">Nit</th>
                                <th class="centraTh">Eslogan</th>
                                <th class="centraTh">Sede</th>
                                <th class="centraTh">Contacto</th>
                                <th class="centraTh">País</th>
                                <th class="centraTh">Departamento</th>
                                <th class="centraTh">Ciudad</th>
                                <th class="centraTh">Tipo Dirección</th>
                                <th class="centraTh">Complemento</th>
                                <th class="centraTh">Númeral</th>
                                <th class="centraTh">Guión</th>
                                <th class="centraTh">Dirección</th>
                                <th class="centraTh">Latitud</th>
                                <th class="centraTh">Longitud</th>
                                <th class="centraTh">Link Mapa</th>
                                <th class="centraTh">Código Mapa</th>
                                <th class="centraTh">Teléfono</th>
                                <th class="centraTh">Email</th>
                                <th class="centraTh">Sitio Web</th>
                                <th class="centraTh">Código Postal</th>
                                <th class="centraTh">Descripción</th>
                                <th class="centraTh">Logo1</th>
                                <th class="centraTh">Logo2</th>
                                <th class="centraTh">Rut</th>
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
    $(function () {
        var table = $('#agencies').DataTable({
            "responsive": true,
            "destroy": true,
            "dom": "Bfrtip",
            "rowId": "id",
            "processing": true,
            "serverSide": true,
            "stateSave": false,
            "altEditor": true,
            "ordering": true,
            "paging": true,
            "info": true,
            "fixedColumns": true,
            "searching": true,
            "info": true,
            "renderer": "bootstrap",
            "autoWidth": true,
            "lengthMenu": [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', 'Todos' ],
            ],
            "pageLength": 10,
            "select": true,
            "pagingType": "full_numbers",
            "ajax": "{{ route('backoffice.agency.index') }}",
            "columns": [
                {"data": 'id', "name": 'id'},
                {"data": 'name', "name": 'name'},
                {"data": 'slug', "name": 'slug'},
                {"data": 'nit', "name": 'nit'},
                {"data": 'slogan', "name": 'slogan'},
                {"data": 'typeagency', "name": 'typeagency'},
                {"data": 'contact', "name": 'contact'},
                {"data": 'country_name', "name": 'country_name'},
                {"data": 'state_name', "name": 'state_name'},
                {"data": 'city_name', "name": 'city_name'},
                {"data": 'typedirection', "name": 'typedirection'},
                {"data": 'complement', "name": 'complement'},
                {"data": 'numeral', "name": 'numeral'},
                {"data": 'stripe', "name": 'stripe'},
                {"data": 'address', "name": 'address'},
                {"data": 'latitude', "name": 'latitude'},
                {"data": 'longitude', "name": 'longitude'},
                {"data": 'map_link', "name": 'map_link'},
                {"data": 'map_code', "name": 'map_code'},
                {"data": 'movil', "name": 'movil'},
                {"data": 'phone', "name": 'phone'},
                {"data": 'email', "name": 'email'},
                {"data": 'url', "name": 'url'},
                {"data": 'zipcode', "name": 'zipcode'},
                {"data": 'description', "name": 'description'},
                {"data": 'long_logo', "name": 'long_logo',
                    render: function (long_logo, type, row, meta) {
                        var imgsrc1 = long_logo;
                        if(imgsrc1 == null)
                        {
                            return '<img class="img-responsive" src="images/agencies/images/image_default.png" alt="" height="60px" width="60px">';
                        }
                        else
                        {
                            return '<img class="img-responsive" src="images/agencies/long_logo/' + imgsrc1 +'" alt="" height="30px" width="100px">';
                        }
                    }
                },
                {"data": 'short_logo', "name": 'short_logo',
                    render: function (short_logo, type, row, meta) {
                        var imgsrc2 = short_logo;
                        if(imgsrc2 == null)
                        {
                            return '<img class="img-responsive" src="images/agencies/images/image_default.png" alt="" height="60px" width="60px">';
                        }
                        else
                        {
                            return '<img class="img-responsive" src="images/agencies/short_logo/' + imgsrc2 +'" alt="" height="60px" width="60px">';
                        }
                    }
                },
                {"data": 'rut', "name": 'rut'},
                {"data": 'created_at', "name": 'created_at'},
                {"data": 'updated_at', "name": 'updated_at'},
                {"data": 'deleted_at', "name": 'deleted_at'},
                {"data": 'action', "name": 'action', "orderable": false, "searchable": false},
            ],
            "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31],
            "buttons": [
                {
                    "text": '<u>I</u>ngresar',
                    "className": "text-green",
                    "key": {
                        "key": 'i',
                        "altKey": true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.agency.create') }}";
                    }
                },
                {
                    "extend": 'pdfHtml5',
                    "className": "text-green",
                    "text": 'Pd<u>f</u>',
                    "key": {
                        "key": 'f',
                        "altKey": true
                    }
                },
                {
                    "extend": 'csvHtml5',
                    "className": "text-green",
                    "text": 'Cs<u>v</u>',
                    "key": {
                        "key": 'v',
                        "altKey": true
                    }
                },
                {
                    "text": 'E<u>x</u>portar',
                    "className": "text-green",
                    "key": {
                        "key": 'x',
                        "altKey": true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.agency.export') }}";
                    }
                },
                {
                    "text": 'Impo<u>r</u>tar',
                    "className": "text-green",
                    "key": {
                        "key": 'r',
                        "altKey": true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.agency.import') }}";
                    }
                },
                {
                    "extend": 'print',
                    "className": "text-green",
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
                    "className": "text-green copyButton",
                    "key": {
                        "key": 'o',
                        "altKey": true
                    }
                },
                {
                    "extend": 'excelHtml5',
                    "className": "text-green",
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
            [1, 'asc']
        ],
        "columnDefs": [
            {
                "targets": [ 0 ],
                "className": "dt-center text-blue cursorManito",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 1 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 2 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 3 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 4 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 5 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 6 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": false
            },
            {
                "targets": [ 7 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 8 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 9 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 10 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 11 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 12 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 13 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 14 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 15 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 16 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 17 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 18 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 19 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 20 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 21 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 22 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 23 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 24 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 25 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 26 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 27 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 28 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 29 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 30 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 31 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": true,
                "searchable": false
            }
        ]
        });
    });
    </script>
@endsection
