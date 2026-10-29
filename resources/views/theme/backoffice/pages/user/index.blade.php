@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Usuarios')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.generate') }}">Pdf</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="users" class="display black-text" role="grid" aria-describedby="users_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Foto</th>
                                <th class="centraTh">Usuario</th>
                                <th class="centraTh">Documento</th>
                                <th class="centraTh">Celular</th>
                                <th class="centraTh">Email</th>
                                <th class="centraTh">Rol</th>
                                <th class="centraTh">Ciudad</th>
                                <th class="centraTh">Activo</th>
                                <th class="centraTh">Acción</th>
                            </tr>
                        </thead>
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
        var user = $(this).data('user');
        var slug = $(this).data('slug');
        var fullname = $(this).data('fullname');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar el usuario con nombre: "+ fullname +"?",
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
                    url: 'user/' + slug + '/destroy',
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
    $('body').on('click', '.botonRestaurar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var code = $(this).data('code');
        var user = $(this).data('user');
        var slug = $(this).data('slug');
        var fullname = $(this).data('fullname');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de restaurar al usuario: "+ fullname +"?",
            icon: 'warning',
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
                    url: 'user/'+slug+'/restore',
                    method: 'PUT',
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
        var table = $('#users').DataTable({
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
            "type": 'POST',
            "renderer": 'bootstrap',
            "fixedColumns": true,
            "searching": true,
            "autoWidth": true,
            "lengthMenu": [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', '100', 'Todos' ],
            ],
            "pageLength": 100,
            "select": true,
            "pagingType": "full_numbers",
            "ajax": "{{ route('backoffice.user.index') }}",
            "columns": [
                {"data": 'id', "name": 'id'},
                {"data": 'photo', "name": 'photo',
                    "render": function (photo, type, row, meta) {
                        var imgsrc = photo;
                        if(imgsrc != null )
                        {
                            return '<img class="z-depth-2 circle" src="images/users/photos/' + imgsrc + '" title="" alt="" height="45px" width="45px">';
                        }
                        else
                        {
                            return '<img class="z-depth-2 circle" src="images/users/photos/photo_default.jpg" height="45px" width="45px">';
                        }
                    }
                },
                {"data": 'fullname', "name": 'fullname'},
                {"data": 'document', "name": 'document'},
                {data: 'phone', name: 'phone',
                    render: function (phone, row, data) {
                        var phone = phone;
                        var ind = 57;
                        if(phone == null)
                        {
                                return '<a href="javascript:void(0);" title="No registrado" '+((data['active'] == 'No')? 'class="data-forced"' : 'class="text-green"')+' target="_self">No registrado</a>';
                        }
                        else
                        {
                            return '<a href="tel:'+ind+phone+'" target="_blank" '+((data['active'] == 'Si')? 'class="text-green"' : 'class="text-green"')+' title="Realizar llamada">'+phone+'</a>';
                        }
                    }
                },
                {data: 'email', name: 'email',
                    render: function (email, row, data) {
                        var email = email;
                        if(email == null)
                        {
                            return '<a href="javascript:void(0);" title="No registrado" '+((data['active'] == 'No')? 'class="data-forced"' : 'class="text-green"')+' target="_self">No registrado</a>';
                        }
                        else
                        {
                            return '<a href="mailto:'+email+'" target="_blank" '+((data['active'] == 'Si')? 'class="text-green"' : 'class="text-green"')+' title="Enviar mensaje">'+email+'</a>';
                        }
                    }
                },
                {"data": 'rol', "name": 'rol'},
                {"data": 'city_name', "name": 'city_name'},
                {data: 'active', name: 'active',
                    render: function (active) {
                        var active = active;
                        if(active == 'Si')
                        {
                            return '<span class="badge green lighten-5 green-text text-accent-4">'+active+'</span>';
                        }
                        else
                        {
                            return '<span class="badge pink lighten-5 pink-text text-accent-2">'+active+'</span>';
                        }
                    }
                },
                {"data": 'action', "name": 'action', "orderable": false, "searchable": false},
            ],
            "targets": [0,1,2,3,4,5,6,7,8,9],
            "buttons": [
            {
                "text": '<i class="material-icons" style="font-size: 10px;">add</i></a>',
                "className": "dt-button",
                "key": {
                    "key": 'i',
                    "altKey": true
                },
                action: function ( e, dt, node, config )
                {
                    window.location = "{{ route('backoffice.user.create') }}";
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
                text: 'Carn<u>e</u>ts',
                className: 'dt-button',
                key: {
                    key: 'e',
                    altKey: true
                },
                action: function ( e, dt, node, config )
                {
                    window.location = "{{ route('backoffice.user.carnets') }}";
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
                    window.location = "{{ route('backoffice.user.export') }}";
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
                    window.location = "{{ route('backoffice.user.import') }}";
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
                [6, 'asc']
            ],
            "columnDefs": [
                {
                    targets: 0,
                    className: 'dt-center text-green cursorManito',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 1,
                    className: 'dt-center',
                    autoWidth: true,
                    width:'1%',
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 2,
                    className: 'dt-left',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 3,
                    className: 'dt-center',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 4,
                    className: 'dt-left',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 5,
                    className: 'dt-left',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 6,
                    className: 'dt-left',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 7,
                    className: 'dt-left',
                    autoWidth: true,
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 8,
                    className: 'dt-center',
                    autoWidth: true,
                    width: '1%',
                    visible: true,
                    searchable: true,
                    orderable: true
                },
                {
                    targets: 9,
                    className: 'dt-center',
                    autoWidth: true,
                    width: '1%',
                    visible: true,
                    searchable: false,
                    orderable: false
                }
            ]
        }).ajax.reload();
    });
    </script>
@endsection
