@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recibos de Caja')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cashreceipt.index') }}" style="color:black;">Recibos de Caja</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.create') }}">Ingresar</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'receipt_long',
        'title' => 'Recibos de Caja',
        'subtitle' => 'Emite, consulta, imprime en PDF y gestiona los recibos de caja de la inmobiliaria.',
        'actions' => [
            ['label' => 'Nuevo Recibo', 'url' => route('backoffice.cashreceipt.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Ir a Recaudos', 'url' => route('backoffice.payment.index'), 'icon' => 'payments'],
        ],
    ])
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="receiptstable" class="display black-text" role="grid" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Recibí de</th>
                                <th class="centraTh">Concepto</th>
                                <th class="centraTh">Total</th>
                                <th class="centraTh">Fecha</th>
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar el recibo id: "+ id +"?",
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
                    url: 'cashreceipt/' + id,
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
                        });
                    }
                });
            }
        });
    });
        $(function () {
        var table = $('#receiptstable').DataTable({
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
            "type": 'GET',
            "renderer": "bootstrap",
            "autoWidth": true,
            "lengthMenu": [
                [ 10, 25, 50, -1 ],
                [ '10', '25', '50', 'Todos' ],
            ],
            "pageLength": 10,
            "select": true,
            "pagingType": "full_numbers",
            "ajax": "{{ route('backoffice.cashreceipt.index') }}",
            "columns": [
                {"data": 'id', "name": 'id'},
                {"data": 'received_from', "name": 'received_from'},
                {"data": 'concept', "name": 'concept'},
                {"data": 'total', "name": 'total'},
                {"data": 'date', "name": 'date'},
                {"data": 'action', "name": 'action', "orderable": false, "searchable": false},
            ],
            "targets": [0, 1, 2, 3, 4, 5],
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
                        window.location = "{{ route('backoffice.cashreceipt.create') }}";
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
                "targets": [ 0, 3, 4 ],
                "className": "dt-center",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 1, 2 ],
                "className": "dt-left",
                "autoWidth": true,
                "visible": true,
                "searchable": true
            },
            {
                "targets": [ 5 ],
                "className": "dt-center",
                "autoWidth": false,
                "width": '15%',
                "visible": true,
                "searchable": true
            }
        ]
        });
    });
    </script>
@endsection
