@extends('theme.backoffice.layouts.administracion')
@section('title')
    {{__('global.Module.List of')}}  {{__('menu.Companies.Agencies')}}
@endsection
@section('link')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-select-bs5/select.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-fixedheader-bs5/fixedheader.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <style>
/* Centrar el resumen de registros */
.dataTables_info, .pagination, .dt-info, .select-info, .dt-paging, .paging_full_numbers {
    text-align: center !important;
    float: center !important;
}

.dt-buttons, .btn-group, .flex-wrap, .card-datatable, .text-nowrap, .pagination, .dt-paging-button, .page-item, .disabled, .active {
    text-align: center !important;
    float: center !important;
}

/* Estilo general para los botones de paginación */
.dataTables_wrapper .dataTables_paginate .paginate_button {
  display: flex;
  justify-content: center;
  padding-top: 1rem;
  padding: 0.4rem 0.75rem;
  margin: 0 4px;
  border: 1px solid #dee2e6;
  background-color: #f8f9fa;
  border-radius: 0.375rem;
  color: #212529 !important;
  font-size: 0.9rem;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

/* Hover */
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background-color: #e9ecef;
}

/* Botón activo */
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background-color: #0d6efd !important;
  color: white !important;
  border-color: #0d6efd;
}

/* Deshabilitados */
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Ajax Sourced Server-side -->
    <div class="card">
      <h5 class="card-header text-md-start text-center">{{__('global.Module.List of')}}  {{__('menu.Companies.Agencies')}}</h5>
      <div class="card-datatable text-nowrap">
        <table id="agencies" class="datatables-ajax dt-select-table table table-bordered table-responsive" aria-describedby="agencies_info">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Prefijo</th>
                    <th>Logo</th>
                    <th>Agencia</th>
                    <th>Nit</th>
                    <th>Email</th>
                    <th>Celular</th>
                    <th>Web</th>
                    <th>Acción</th>
                </tr>
            </thead>

        </table>
      </div>
    </div>
    <!--/ Ajax Sourced Server-side -->
  </div>
@endsection

@section('foot')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/js/tables-datatables-advanced.js') }}"></script>
    <script src="{{ asset('assets/js/tables-datatables-extensions.js') }}"></script>
    <script>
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
                if (result.value) {
                    $.ajax({
                        url: 'agency/' + id + '/destroy',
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
        $(function () {
            if ($.fn.DataTable.isDataTable('#agencies')) {
                $('#agencies tbody').empty();
                $('#agencies').DataTable().clear().destroy();
            }
            var table = $('#agencies').DataTable({
                responsive: true,
               // destroy: true,
               // retrieve: true,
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
                autoWidth: true,
                lengthMenu: [
                    [ 10, 25, 50, -1 ],
                    [ '10', '25', '50', 'Todos' ],
                ],
                pageLength: 10,
                select: true,
                pagingType: 'full_numbers',
                renderer: 'bootstrap5',
                className: 'dt-button',
                ajax: "{{ route('backoffice.agency.index') }}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'slug', name: 'slug'},
                    {data: 'short_logo', name: 'short_logo',
                        render: function (short_logo, type, row, meta) {
                            var imgsrc2 = short_logo;
                            if(imgsrc2 == null) {
                                return '<img class="img-responsive" src="images/agencies/image_default.png" alt="" height="60px" width="60px">';
                            }
                            else {
                                return '<img class="img-responsive" src="images/agencies/short_logo/' + imgsrc2 +'" alt="" height="60px" width="60px">';
                            }
                        }
                    },
                    {data: 'name', name: 'name'},
                    {data: 'nit', name: 'nit'},
                    {data: 'email', name: 'email'},
                    {data: 'movil', name: 'movil'},
                    {data: 'url', name: 'url'},
                    {data: 'action', name: 'action'}
                ],
                targets: [0,1,2,3,4,5,6,7,8],
                buttons: [
                    {
                        text: '<small><u>A</u>gregar</small>',
                        key: {
                            key: 'i',
                            altKey: true
                        },
                        action: function ( e, dt, node, config ) {
                            window.location = "{{ route('backoffice.agency.create') }}";
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        className: 'dt-button',
                        text: '<small>Pd<u>f</u></small>',
                        key: {
                            key: 'f',
                            altKey: true
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        className: 'dt-button',
                        text: '<small>Cs<u>v</u></small>',
                        key: {
                            key: 'v',
                            altKey: true
                        }
                    },
                    {
                        text: '<small>E<u>x</u>portar</small>',
                        className: 'dt-button',
                        key: {
                            key: 'x',
                            altKey: true
                        },
                        action: function ( e, dt, node, config ) {
                            window.location = "{{ route('backoffice.agency.export') }}";
                        }
                    },
                    {
                        text: '<small>Impo<u>r</u>tar</small>',
                        className: 'dt-button',
                        key: {
                            key: 'r',
                            altKey: true
                        },
                        action: function ( e, dt, node, config ) {
                            window.location = "{{ route('backoffice.agency.import') }}";
                        }
                    },
                    {
                        extend: 'print',
                        className: 'dt-button',
                        text: '<small>Im<u>p</u>rimir</small>',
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
                                '<img src="https://inmobiliaria.consultamisinmuebles.com/assets/img/logo/logo.png" style="position:absolute; top:0; left:0;" /><br />'
                            );

                        $(win.document.body).find( 'table' )
                            .addClass( 'compact' )
                            .css( 'font-size', 'inherit' );
                        }
                    },
                    {
                        extend: 'copyHtml5',
                        text: '<small>C<u>o</u>piar</small>',
                        className: "dt-button copyButton",
                        key: {
                            key: 'o',
                            altKey: true
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        className: 'dt-button',
                        text: '<small><u>E</u>xcel</small>',
                        key: {
                            key: 'E',
                            altKey: true
                        }
                    },
                    'colvis',
                    'pageLength',
                ],
                language: {
                    url: "{{ asset('assets/js/es_es.json') }}",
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
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 1,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 2,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 3,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 4,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 5,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 6,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 7,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    },
                    {
                        targets: 8,
                        className: 'dt-center',
                        autoWidth: true,
                        visible: true,
                        searchable: true
                    }
                ]
            });
        });
    </script>
@endsection
