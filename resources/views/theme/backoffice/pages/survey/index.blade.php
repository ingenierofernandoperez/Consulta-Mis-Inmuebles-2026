@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Encuestas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .sv-kpi-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
        @media (max-width: 780px) { .sv-kpi-grid { grid-template-columns: 1fr; } }
        .sv-kpi {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 20px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }
        .sv-kpi strong { display: block; font-size: 25px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .sv-kpi span { display: block; font-size: 12px; color: #64748b; font-weight: 600; margin-top: 4px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Encuestas</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.survey.create') }}">Nueva Encuesta</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    <div class="cmi-bo-hero">
        <div class="cmi-bo-hero-left">
            <div class="cmi-bo-hero-icon"><i class="material-icons">assignment</i></div>
            <div>
                <h5>Gestión de Encuestas Inmobiliarias</h5>
                <p>Crea encuestas personalizadas, analiza respuestas de tus clientes o carga nuestro catálogo sugerido con 1 clic.</p>
            </div>
        </div>
        <div class="cmi-bo-actions">
            <a href="{{ route('frontoffice.encuestas.index') }}" target="_blank" class="cmi-bo-btn">
                <i class="material-icons">open_in_new</i> Ver Públicas
            </a>
            <form action="{{ route('backoffice.survey.seed_defaults') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="cmi-bo-btn" style="cursor:pointer;">
                    <i class="material-icons">stars</i> Sincronizar Catálogo (102+ Encuestas)
                </button>
            </form>
            <a href="{{ route('backoffice.survey.create') }}" class="cmi-bo-btn cmi-bo-btn-primary">
                <i class="material-icons">add_circle</i> Nueva Encuesta
            </a>
        </div>
    </div>

    <div class="sv-kpi-grid">
        <div class="sv-kpi">
            <div><strong>{{ $totalSurveys ?? 0 }}</strong><span>Total Encuestas</span></div>
            <i class="material-icons" style="font-size:32px;color:#1d4ed8;">assignment</i>
        </div>
        <div class="sv-kpi">
            <div><strong>{{ $activeSurveys ?? 0 }}</strong><span>Activas en Sitio Web</span></div>
            <i class="material-icons" style="font-size:32px;color:#15803d;">check_circle</i>
        </div>
        <div class="sv-kpi">
            <div><strong>{{ $totalResponses ?? 0 }}</strong><span>Participaciones Recibidas</span></div>
            <i class="material-icons" style="font-size:32px;color:#a16207;">assessment</i>
        </div>
    </div>

    <section class="users-list-wrapper section" style="padding-top:0;">
        <div class="users-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="responsive-table">
                        <table id="surveys" class="display black-text" role="grid" aria-describedby="surveys_info" style="width:100%">
                            <thead>
                                <tr class="green-text">
                                    <th class="centraTh">#</th>
                                    <th class="centraTh">Nombre de la Encuesta</th>
                                    <th class="centraTh">Resumen</th>
                                    <th class="centraTh">Estado</th>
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
        var name = $(this).data('name');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar la encuesta: " + name + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'green',
            cancelButtonColor: 'red',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            width: 400,
            allowOutsideClick: false,
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed || result.value) {
                $.ajax({
                    url: '{{ url("survey") }}/' + id,
                    method: 'DELETE',
                    dataType: 'json',
                    success: function() {
                        $('#surveys').DataTable().ajax.reload();
                        Swal.fire({
                            text: 'Eliminada con éxito',
                            icon: 'success',
                            confirmButtonColor: 'green',
                            confirmButtonText: 'Aceptar',
                            width: 400,
                            allowOutsideClick: false,
                            reverseButtons: true
                        });
                    },
                    error: function() {
                        $('#surveys').DataTable().ajax.reload();
                    }
                });
            }
        });
    });

    $(document).ready(function(){
        $('#surveys').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('backoffice.survey.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'stats', name: 'stats', orderable: false, searchable: false, className: "centraTd" },
                { data: 'active', name: 'active', className: "centraTd" },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: "centraTd" },
            ],
            language: {
                "sProcessing":     "Procesando...",
                "sLengthMenu":     "Mostrar _MENU_ registros",
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "Ningún dato disponible en esta tabla",
                "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                "sSearch":         "Buscar:",
                "oPaginate": {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                }
            }
        });
    });
    </script>
@endsection
