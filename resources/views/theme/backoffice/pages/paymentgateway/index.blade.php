@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Pasarelas de Pago')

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
    <li class="breadcrumb-item"><a href="{{ route('backoffice.paymentgateway.index') }}" style="color:black;">Pasarelas de Pago</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.paymentgateway.create') }}">Ingresar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'credit_card',
        'title' => 'Pasarelas de Pago Electrónico',
        'subtitle' => 'Configura credenciales, modo pruebas y disponibilidad de pasarelas de cobro.',
        'actions' => [
            ['label' => 'Nueva Pasarela', 'url' => route('backoffice.paymentgateway.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Ir a Recaudos', 'url' => route('backoffice.payment.index'), 'icon' => 'payments'],
        ],
    ])
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="gateways" class="display black-text" role="grid" aria-describedby="gateways_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Nombre</th>
                                <th class="centraTh">Tipo</th>
                                <th class="centraTh">Modo Prueba</th>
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
    <script type="text/javascript" charset="utf8">
    $('body').on('click', '.botonEliminar', function(e) {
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
            text: "¿Está seguro de eliminar la pasarela: "+ name +"?",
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
                    url: '/paymentgateway/' + id,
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
                            }).then(function(result) {
                                if (result.value) {
                                    btn.removeClass('botonEliminar').addClass('botonRestaurar');
                                    btn.text('Restaurar');
                                }
                            });
                        }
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
            text: "¿Está seguro de restaurar la pasarela: "+ name +"?",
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
                    url: '/paymentgateway/' + id + '/restore_ajax',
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
                            }).then(function(result) {
                                if (result.value) {
                                    btn.removeClass('botonRestaurar').addClass('botonEliminar');
                                    btn.text('Eliminar');
                                }
                            });
                        }
                    }
                });
            }
        });
    });
    
    $(function () {
        var table = $('#gateways').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('backoffice.paymentgateway.index') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'name', name: 'name'},
                {data: 'type', name: 'type'},
                {data: 'test_mode', name: 'test_mode'},
                {data: 'active', name: 'active'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });
    });
    </script>
@endsection
