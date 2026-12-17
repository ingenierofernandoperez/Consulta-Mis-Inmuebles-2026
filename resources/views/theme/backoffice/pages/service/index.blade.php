@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Servicios')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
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
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" style="color:black;">Servicios</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'stars',
        'title' => 'Gestión de Servicios Inmobiliarios',
        'subtitle' => 'Crea, edita, ordena y publica el portafolio de servicios visibles en el sitio web.',
        'actions' => [
            ['label' => 'Nuevo Servicio', 'url' => route('backoffice.service.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Ver en Sitio Web', 'url' => route('frontoffice.servicios.index'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Restaurar', 'url' => route('backoffice.service.restore'), 'icon' => 'restore_from_trash'],
        ],
    ])
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="services" class="display black-text" role="grid" aria-describedby="services_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Imagen</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Tipo</th>
                                <th class="centraTh">Servicio</th>
                                <th class="centraTh">Descripción</th>
                                <th class="centraTh">Precio</th>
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
    <script type="text/javascript" charset="utf8">
    $('body').on('click', '.botonEliminar', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.data('id');
        var service = btn.data('service');
        var name = btn.data('name');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar el servicio: "+ name +"?",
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
            if (result.value) {
                $.ajax({
                    url: '/service/' + id + '/destroy_ajax',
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
                                if (result.value) {
                                    btn.removeClass('botonEliminar').addClass('botonRestaurar');
                                    btn.text('Restaurar');
                                    btn.closest('tr').find('.col-active').text('No');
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
                        });
                    }
                });
            }
        });
    });

    $('body').on('click', '.botonRestaurar', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de restaurar el servicio: "+ name +"?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: 'green',
            cancelButtonColor: 'red',
            confirmButtonText: 'Si, restaurar',
            cancelButtonText: 'Cancelar',
            width: 400,
            allowOutsideClick: false,
            reverseButtons: true
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    url: '/service/' + id + '/restore_ajax',
                    method: 'POST',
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
                                if (result.value) {
                                    btn.removeClass('botonRestaurar').addClass('botonEliminar');
                                    btn.text('Eliminar');
                                    btn.closest('tr').find('.col-active').text('Si');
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
                        });
                    }
                });
            }
        });
    });
    $(function () {
        var table = $('#services').DataTable({
            responsive: true,
            destroy: true,
            dom: 'Bfrtip',
            rowId: 'id',
            processing: true,
            serverSide: true,
            stateSave: false,
            altEditor: true,
            ordering: true,
            paging: true,
            info: true,
            fixedColumns: true,
            searching: true,
            info: true,
            type: 'POST',
            renderer: 'bootstrap',
            autoWidth: true,
            lengthMenu: [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', 'Todos' ],
            ],
            pageLength: 10,
            select: true,
            pagingType: 'full_numbers',
            ajax: "{{ route('backoffice.service.index') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data:'image', name:'image', className:'thumbnail zoom',
                    render:function (image,id,row,meta) {
                        if(image != null)
                        {
                            return '<img class="thumbnail zoom z-depth-2" src="images/services/image/'+image+'" title="" alt="" width="55px;" height="35px" />';
                        }
                        else
                        {
                            return '<img class="thumbnail zoom z-depth-2" src="images/services/image/image_default.png" width="55px" height="35px" />';
                        }
                    }
                },
                {data: 'code', name: 'code'},
                {data: 'type', name: 'type'},
                {data: 'name', name: 'name'},
                {data: 'description', name: 'description'},
                {data: 'sale_price', name: 'sale_price', 'render': $.fn.dataTable.render.number('.',',',0,'$')},
                {data: 'active', name: 'active', className: 'col-active'},
                {data: 'action', name: 'action'},
            ],
            targets: [0,1,2,3,4,5,6,7,8],
            buttons: [
                {
                    text: '<u>I</u>ngresar',
                    className: 'dt-button',
                    key: {
                        key: 'i',
                        altKey: true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.service.create') }}";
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
                    extend: 'csvHtml5',
                    className: 'dt-button',
                    text: 'Cs<u>v</u>',
                    key: {
                        key: 'v',
                        altKey: true
                    }
                },
                {
                    text: 'E<u>x</u>portar',
                    className: 'dt-button',
                    key: {
                        key: 'x',
                        altKey: true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.service.export') }}";
                    }
                },
                {
                    text: 'Impo<u>r</u>tar',
                    className: 'dt-button',
                    key: {
                        key: 'r',
                        altKey: true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.service.import') }}";
                    }
                },
                {
                    extend: 'print',
                    className: 'dt-button',
                    text: 'Im<u>p</u>rimir',
                    exportOptions: {
                        "columns": ':visible'
                    },
                    autoPrint: true,
                    key: {
                        key: 'p',
                        altKey: true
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
                    extend: 'copyHtml5',
                    text: 'C<u>o</u>piar',
                    className: "dt-button copyButton",
                    key: {
                        key: 'o',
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
            url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}",
            decimal: ",",
            thousands: "."
        },
        order: [
            [0, 'desc']
        ],
        columnDefs: [
            {
                targets: 0,
                className: 'dt-center text-green cursorManito',
                autoWidth: true,
                width:'1%',
                visible: true,
                searchable: true
            },
            {
                targets: 1,
                className: 'dt-center',
                autoWidth: true,
                width: '3%',
                visible: true,
                searchable: true
            },
            {
                targets: 2,
                className: 'dt-left',
                autoWidth: true,
                width:'3%',
                visible: true,
                searchable: true
            },
            {
                targets: 3,
                className: 'dt-center',
                autoWidth: true,
                width:'5%',
                visible: true,
                searchable: true
            },
            {
                targets: 4,
                className: 'dt-left',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: 5,
                className: 'dt-justify',
                autoWidth: true,
                visible: false,
                searchable: true
            },
            {
                targets: 6,
                className: 'dt-right',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: 7,
                className: 'dt-center',
                autoWidth: true,
                width:'1%',
                visible: true,
                searchable: true
            },
            {
                targets: 8,
                className: 'dt-center',
                autoWidth: true,
                width:'2%',
                visible: true,
                searchable: false
            }
        ]
        });
    });
    </script>
@endsection
