@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Contactos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.index.index') }}" style="color:black;">Contactos</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'contact_mail',
        'title' => 'Mensajes de Contáctanos y Formularios Web',
        'subtitle' => 'Consulta leads, citas agendadas y solicitudes protegidas por el escudo anti-spam.',
        'actions' => [
            ['label' => 'Registrar Contacto', 'url' => route('backoffice.index.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Ver Formulario Web', 'url' => route('frontoffice.contactanos.index_contact'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Restaurar', 'url' => route('backoffice.index.restore'), 'icon' => 'restore'],
        ],
    ])
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="contact" class="display black-text" role="grid" aria-describedby="contact_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th>Id</th>
                                <th>Tipo&nbsp;Formulario</th>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Asunto</th>
                                <th>Mensaje</th>
                                <th>Dirección&nbsp;IP</th>
                                <th>Reenvío</th>
                                <th>Activo</th>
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

</div>
@endsection

@section('foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/alt-string.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript">
    $('body').on('click', '.botonEliminar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var contact = $(this).data('contact');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar el mensaje con identificador: "+ id + "?",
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
                    url: '{{ url("index") }}/' + id + '/destroy',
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
    $('body').on('click', '.botonRestaurar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        Swal.fire({
            text: "¿Deseas restaurar el mensaje #" + id + "?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#15803d',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed || result.value) {
                $.ajax({
                    url: '{{ url("index_make_restore") }}/' + id,
                    method: 'POST',
                    dataType: 'json',
                    success: function(resp) {
                        Swal.fire({ text: resp.message || 'Restaurado', icon: 'success', confirmButtonColor: '#15803d' })
                            .then(function() { window.location.reload(); });
                    }
                });
            }
        });
    });

        $(function () {
            var table = $('#contact').DataTable({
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
            "ajax": "{{ route('backoffice.index.index') }}",
                "columns": [
                    {data: 'id', name: 'id'},
                    {data: 'type_form', name: 'type_form'},
                    {data: 'name', name: 'name'},
                    {data: 'phone', name: 'phone'},
                    {data: 'email', name: 'email'},
                    {data: 'subject', name: 'subject'},
                    {data: 'message', name: 'message'},
                    {data: 'address_ip', name: 'address_ip'},
                    {data: 'redirect', name: 'redirect'},
                    {data: 'active', name: 'active'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'updated_at', name: 'updated_at'},
                    {data: 'deleted_at', name: 'deleted_at'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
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
                                window.location = "{{ route('backoffice.index.create') }}";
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
                                window.location = "{{ route('backoffice.index.export') }}";
                            }
                        },
                        {
                            "text": 'Papelera',
                            "className": "dt-button",
                            "key": {
                                "key": 'r',
                                "altKey": true
                            },
                            action: function ( e, dt, node, config )
                            {
                                window.location = "{{ route('backoffice.index.restore') }}";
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
                    [0, 'desc']
                ],
                "columnDefs": [
                    {
                        "targets": [ 0 ],
                        "className": "dt-center text-green cursorManito",
                        "autoWidth": true,
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": [ 1 ],
                        "className": "dt-left",
                        "autoWidth": true,
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": [ 2 ],
                        "className": "dt-left",
                        "autoWidth": true,
                        "visible": true,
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
                        "className": "dt-left",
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
                        "className": "dt-left",
                        "autoWidth": true,
                        "visible": false,
                        "searchable": true
                    },
                    {
                        "targets": [ 7 ],
                        "className": "dt-left",
                        "autoWidth": true,
                        "visible": true,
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
                        "className": "dt-center",
                        "autoWidth": true,
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": [ 10 ],
                        "className": "dt-center",
                        "autoWidth": true,
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 11 ],
                        "className": "dt-center",
                        "autoWidth": true,
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": [ 12 ],
                        "className": "dt-center",
                        "autoWidth": true,
                        "visible": false,
                        "searchable": false
                    }
                ]
            });
        });
    </script>
@endsection
