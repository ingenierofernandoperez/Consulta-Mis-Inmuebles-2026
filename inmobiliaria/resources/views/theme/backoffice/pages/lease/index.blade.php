@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Arrendamientos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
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
<section class="users-list-wrapper section">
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
                                <th class="centraTh">Período</th>
                                <th class="centraTh">F.Inicio</th>
                                <th class="centraTh">F.Final</th>
                                <th class="centraTh">Canon</th>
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
    $('body').on('click', '.botonEliminar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var lease = $(this).data('lease');
        var name = $(this).data('name');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar el arrendamiento con código: "+ code_lease +"?",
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
                    url: 'lease/' + id + '/destroy',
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
                    error: function(response, lease, xhr) {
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
        var table = $('#leases').DataTable({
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
            "type": 'POST',
            "renderer": "bootstrap",
            "autoWidth": true,
            "lengthMenu": [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', 'Todos' ],
            ],
            "pageLength": 10,
            "select": true,
            "pagingType": "full_numbers",
            "ajax": "{{ route('backoffice.lease.index') }}",
            "columns": [
                {"data": 'id', "name": 'id'},
                {"data": 'code_lease', "name": 'code_lease'},
                {"data": 'code',
                "render": function (code, type, row) {
                    return `<a href="/property/${code}/show'" target="_blank" title="Ver inmueble">${code}</a>`;
                },
                "name": 'code'},
                {"data": 'periodo', "name": 'periodo'},
                {"data": 'date_ini',
                "render": function (date_ini) {
                    if (!date_ini) return '';
                    let date = new Date(date_ini);
                    let day = date.getDate().toString().padStart(2, '0'); // Asegura que tenga dos dígitos
                    let month = (date.getMonth() + 1).toString().padStart(2, '0'); // Mes en base 1
                    let year = date.getFullYear();

                    return `${day}-${month}-${year}`; // Formato "DD-MM-YYYY"
                },
                "name": 'date_ini'},
                {"data": 'date_end',
                "render": function (date_end) {
                    if (!date_end) return '';
                    let date = new Date(date_end);
                    let day = date.getDate().toString().padStart(2, '0'); // Asegura que tenga dos dígitos
                    let month = (date.getMonth() + 1).toString().padStart(2, '0'); // Mes en base 1
                    let year = date.getFullYear();

                    return `${day}-${month}-${year}`; // Formato "DD-MM-YYYY"
                },
                "name": 'date_end'},
                {"data": 'canon',
                render: $.fn.dataTable.render.number('.','.',0,'$'),
                "name": 'canon'},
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
            "targets": [0,1,2,3,4,5,6,7,8],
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
                        window.location = "{{ route('backoffice.lease.create') }}";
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
                        window.location = "{{ route('backoffice.lease.export') }}";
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
                        window.location = "{{ route('backoffice.lease.import') }}";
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
            [0, 'asc']
        ],
        "columnDefs": [
            {
                "targets": 0,
                "className": "dt-center text-green cursorManito",
                "autoWidth": false,
                "width": '1%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 1,
                "className": "dt-center",
                "width": '3%',
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": 2,
                "className": "dt-center",
                "autoWidth": true,
                "width": '2%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 3,
                "className": "dt-center",
                "autoWidth": true,
                "width": '3%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 4,
                "className": "dt-center",
                "autoWidth": true,
                "width": '2%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 5,
                "className": "dt-center",
                "autoWidth": true,
                "width": '2%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 6,
                "className": "dt-right",
                "autoWidth": true,
                "width": '1%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 7,
                "className": "dt-center",
                "autoWidth": true,
                "width": '1%',
                "visible": true,
                "searchable": true
            },
            {
                "targets": 8,
                "className": "dt-center",
                "autoWidth": false,
                "width": '1%',
                "visible": true,
                "searchable": false
            }
        ],
        "drawCallback": function() {
            $('[data-toggle="tooltip"]').tooltip({
                html: true // Permite contenido HTML en el tooltip
            });
        }
        });
    });
    </script>
@endsection
