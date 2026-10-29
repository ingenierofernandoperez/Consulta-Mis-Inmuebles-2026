@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Inmuebles')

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
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Inmuebles</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="properties" class="display black-text" role="grid" aria-describedby="properties_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Foto</th>
                                <th class="centraTh">Estado</th>
                                <th class="centraTh">Categoría</th>
                                <th class="centraTh">Zona</th>
                                <th class="centraTh">Condición</th>
                                <th class="centraTh">Estratificación</th>
                                <th class="centraTh">Exclusivo</th>
                                <th class="centraTh">Destacado</th>
                                <th class="centraTh">Agente</th>
                                <th class="centraTh">Construido</th>
                                <th class="centraTh">País</th>
                                <th class="centraTh">Departamento</th>
                                <th class="centraTh">Ciudad</th>
                                <th class="centraTh">Barrio</th>
                                <th class="centraTh">Activo</th>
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
    $("body").on("click",".botonEliminar",function(e){
        e.preventDefault();
        var code = $(this).data('code');
        var id = $(this).data('id');
        var property = $(this).data('property');
        console.log(property);
        swal.fire({
            title: '<h4 class="mb-0;">¿Seguro que desea eliminar?</h4>',
            text: 'Esta acción eliminará el inmueble con código ' + code + ' del Sistema Integral Inmobiliario',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#57A24F',
            cancelButtonText: 'Cancelar',
            confirmButtonText: '¡Si, eliminar!',
            closeOnConfirm: false,
            closeOnCancel: true
        }, function(isConfirm){
                if(isConfirm){
                    eliminarInmueble(property);
            } else {
                swal.fire('Cancelado!', '<p class="mb-0;">La eliminación del inmueble ha sido cancelada.</p>', 'error');
            }
        });

        function eliminarInmueble(property){
            var property = $(this).data('property');
            $.ajax({
                "type": 'POST',
                "url": '{{ route("backoffice.property.destroy", '+property') }}',
                "dataType": 'json',
                "data":{
                    "id":id,
                    "property":property,
                    "_metohd":'POST',
                    "_token":'@csrf'
                },
                beforeSend:function(){
                    $('#botonEliminar').text('Eliminando...');
                },success:function(data){
                    setTimeout(function(){
                        $('#botonEliminar').modal('hide');
                        toastr.warning('<p class="mb-0;">El inmueble se eliminó correctamente.</p>',
                        '<p class="mb-0;">Inmueble Eliminado</p>',
                        {timeOut:4000});
                        $('#properties').DataTable().ajax.reload();
                    }, 2000);
                }

            })
            .done(function(data){
                $('#properties'+property).remove();
                console.log('correcto!');
                console.log(data);
                swal.fire('Eliminado!', '<p class="mb-0;">Este inmueble ha sido eliminado.</p>', 'success');
            });
        }
    });
    $(function () {
        var table = $('#properties').DataTable({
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
            "type": "POST",
            "renderer": "bootstrap",
            "autoWidth": true,
            "lengthMenu": [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', 'Todos' ],
            ],
            "pageLength": 10,
            "select": true,
            "pagingType": "full_numbers",
            "ajax": "{{ route('backoffice.property.index') }}",
            "columns": [
                {"data": 'id', "name": 'id'},
                {"data": 'code', "name": 'code'},
                {"data": 'main_photo', "name": 'main_photo',
                    "render": function (main_photo, type, row, meta) {
                        var status = status;
                        var category = category;
                        var condition = condition;
                        var code = code;
                        var imgsrc = main_photo;
                        if(imgsrc != null )
                        {
                            return '<img class="img-responsive" src="properties/images/main_photo/' + main_photo + '" title="" alt="" width="55px;" height="35px" class="z-depth-2"/>';
                        }
                        else
                        {
                            return '<img class="img-responsive" src="properties/images/main_photo/image_default.png" width="45px" height="25px" class="z-depth-2"/>';
                        }
                    }
                },
                {"data": 'statusName', "name": 'statusName'},
                {"data": 'categoryName', "name": 'categoryName'},
                {"data": 'conditionName', "name": 'conditionName'},
                {"data": 'zone', "name": 'zone'},
                {"data": 'stratum', "name": 'stratum'},
                {"data": 'exclusive', "name": 'exclusive'},
                {"data": 'featured', "name": 'featured'},
                {"data": 'agent', "name": 'agent'},
                {"data": 'antiquity', "name": 'antiquity'},
                {"data": 'country_name', "name": 'country_name'},
                {"data": 'state_name', "name": 'state_name'},
                {"data": 'city_name', "name": 'city_name'},
                {"data": 'neighborhood_name', "name": 'neighborhood_name'},
                {"data": 'active', "name": 'active'},
                {"data": 'action', "name": 'action', "orderable": false, "searchable": false},
            ],
            "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17],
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
                        window.location = "{{ route('backoffice.property.create') }}";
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
                        window.location = "{{ route('backoffice.property.export') }}";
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
                        window.location = "{{ route('backoffice.property.import') }}";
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
            [0, 'desc']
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
                "className": "dt-center",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 3 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 4 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 5 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 6 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": false,
                "searchable": true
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
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 9 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": false,
                "searchable": true
            },
            {
                "targets": [ 10 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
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
                "visible": true,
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
