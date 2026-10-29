@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Asignación de Permisos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Asignación de Permisos</a></li>
    <li class="breadcrumb-item active">Asignar Permisos</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.show', $user) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <div class="text-center text-black"><h5><span class="text-green">Usuario:</span> {{ $user->fullname }}</h5></div>
                        <form id="permissions" class="row" method="post" action="{{ route('backoffice.user.permission_assignment', $user) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="col s12" style="margin-bottom: 20px;">
                                <label style="color: green; font-size:18px !important; margin-right: 20px;">
                                    <input type="checkbox" class="filled-in" id="checkAll" />
                                    <span></span> Seleccionar Todos
                                </label>
                                <button class="btn waves-effect waves-light right" type="submit">Asignar
                                    <i class="material-icons right">send</i>
                                </button>
                            </div>
						    <table id="page-length-option" class="display">
                                <thead>
                                  <tr style="color: black;">
                                    <th>{{ __('Rol') }}</th>
                                    <th>{{ __('CHECK') }}</th>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Permiso') }}</th>
                                    <th>{{ __('Prefijo') }}</th>
                                    <th>{{ __('Descripción') }}</th>
                                  </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        @foreach($role->permissions as $permission)
                                        <tr style="color: black;">
                                            <td><span class="badge new" data-badge-caption="" style="float: left;">{{ $role->name }}</span></td>
                                            <td>
                                                <label for="{{ $permission->id }}">
                                                    <input type="checkbox" class="filled-in" id="{{ $permission->id }}" name="permissions[]" value="{{ $permission->id }}" @if($user->has_permission($permission->id)) checked @endif>
                                                    <span> </span>
                                                </label>
                                            </td>
                                            <td>{{ $permission->id }}</td>
                                            <td>{{ $permission->name }}</td>
                                            <td>{{ $permission->slug }}</td>
                                            <td>{{ $permission->description }}</td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="col s12" style="margin-top: 20px;">
                                <button class="btn waves-effect waves-light right" type="submit">Asignar
                                    <i class="material-icons right">send</i>
                                </button>
                            </div>
                        </form>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>
@endsection

@section('foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('#page-length-option').DataTable({
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                "pageLength": 25, // Default show 25
                "responsive": true,
                "language": {
                    "sProcessing":     "Procesando...",
                    "sLengthMenu":     "Mostrar _MENU_ registros",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "Ningún dato disponible en esta tabla",
                    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix":    "",
                    "sSearch":         "Buscar:",
                    "sUrl":            "",
                    "sInfoThousands":  ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst":    "Primero",
                        "sLast":     "Último",
                        "sNext":     "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    }
                }
            });

            $("#checkAll").click(function(){
                var isChecked = this.checked;
                $('input[type="checkbox"]', table.rows().nodes()).prop('checked', isChecked);
            });

            // Append hidden inputs for checked boxes not on the current page before submit
            $('#permissions').on('submit', function(e){
                var form = this;
                table.$('input[type="checkbox"]').each(function(){
                    if(!$.contains(document, this)){
                        if(this.checked){
                            $(form).append(
                                $('<input>')
                                    .attr('type', 'hidden')
                                    .attr('name', this.name)
                                    .val(this.value)
                            );
                        }
                    }
                });
            });
        });
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este usuario?",
                text: "Esta acción no se puede deshacer",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                cancelButtonText: "No, cancelar",
            }).then((result) => {
                if(result.value) {
                    document.delete_form.submit();
                }else{
                    swal(
                        'Operación cancelada',
                        'Registro no eliminado',
                        'error'
                    )
                }
            });
        }
        </script>
@endsection
