@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Agencias')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" style="color:black;">Agencias</a></li>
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
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'business',
        'title' => 'Agencias e Información Institucional (Nosotros)',
        'subtitle' => 'Administra los datos corporativos, sedes, logotipos, mapas y perfil institucional visible en el sitio web.',
        'actions' => [
            ['label' => 'Nueva Agencia', 'url' => route('backoffice.agency.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Ver Nosotros', 'url' => route('frontoffice.nosotros.index'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Restaurar', 'url' => route('backoffice.agency.restore'), 'icon' => 'restore_from_trash'],
        ],
    ])
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="agencies" class="display black-text" role="grid" aria-describedby="agencies_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Agencia</th>
                                <th class="centraTh">Nit</th>
                                <th class="centraTh">Celular</th>
                                <th class="centraTh">Teléfono</th>
                                <th class="centraTh">Email</th>
                                <th class="centraTh">Web</th>
                                <th class="centraTh">Logo</th>
                                <th class="centraTh">Rut</th>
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
        var id = $(this).data('id');
        var agency = $(this).data('agency');
        var name = $(this).data('name');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar la agencia con nombre: "+ name +"?",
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
                    url: '/agency/' + id + '/destroy',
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
        var table = $('#agencies').DataTable({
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
            ajax: "{{ route('backoffice.agency.index') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'code', name: 'code'},
                {data: 'name', name: 'name'},
                {data: 'nit', name: 'nit'},
                {data: 'movil', name: 'movil'},
                {data: 'phone', name: 'phone'},
                {data: 'email', name: 'email'},
                {data: 'url', name: 'url'},
                {data: 'short_logo', name: 'short_logo',
                    render: function (short_logo, type, row, meta) {
                        var imgsrc2 = short_logo;
                        if(imgsrc2 == null)
                        {
                            return '<img class="img-responsive" src="images/agencies/image_default.png" alt="" height="60px" width="60px">';
                        }
                        else
                        {
                            return '<img class="img-responsive" src="images/agencies/short_logo/' + imgsrc2 +'" alt="" height="60px" width="60px">';
                        }
                    }
                },
                {data: 'rut', name: 'rut',
                    render: function (rut, type, row, meta) {
                        var pdfrut = rut;
                        if(pdfrut == null)
                        {
                            return '<a href="archives/agencies/image_default.png" alt="" target="_blank">' + pdfrut +'</a>';
                        }
                        else
                        {
                            return '<a href="archives/agencies/rut/' + pdfrut +'" alt="" target="_blank">' + pdfrut +'</a>';
                        }
                    }
                },
                {data: 'action', name: 'action'},
            ],
            targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
            buttons: [
                {
                    text: '<i class="material-icons" style="font-size:10px;">add</i>',
                    className: 'dt-button',
                    key: {
                        key: 'i',
                        altKey: true
                    },
                    action: function ( e, dt, node, config )
                    {
                        window.location = "{{ route('backoffice.agency.create') }}";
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
                        window.location = "{{ route('backoffice.agency.export') }}";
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
                        window.location = "{{ route('backoffice.agency.import') }}";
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
                targets: [ 0 ],
                className: 'dt-center text-green cursorManito',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 1 ],
                className: 'dt-center',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 2 ],
                className: 'dt-left',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 3 ],
                className: 'dt-left',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 4 ],
                className: 'dt-center',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 5 ],
                className: 'dt-center',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 6 ],
                className: 'dt-left',
                autoWidth: true,
                visible: true,
                searchable: false
            },
            {
                targets: [ 7 ],
                className: 'dt-left',
                autoWidth: true,
                visible: false,
                searchable: true
            },
            {
                targets: [ 8 ],
                className: 'dt-left',
                autoWidth: true,
                visible: true,
                searchable: true
            },
            {
                targets: [ 9 ],
                className: 'dt-left',
                autoWidth: true,
                visible: false,
                searchable: true
            },
            {
                targets: [ 10 ],
                className: 'dt-left',
                autoWidth: true,
                visible: true,
                searchable: true
            }
        ]
        });
    });
    </script>
@endsection
