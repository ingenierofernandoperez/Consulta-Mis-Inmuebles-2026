@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Asignación de Permisos')

@section('head')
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
						    <table id="page-length-option" class="display">
                                <tr>
                                    <td colspan="5"><button class="btn waves-effect waves-light right" type="submit">Asignar
                                        <i class="material-icons right">send</i>
                                    </button></td>
                                </tr>
                                <thead>
                                  <tr style="color: black;">
                                    <th>{{ __('CHECK') }}</th>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Permiso') }}</th>
                                    <th>{{ __('Prefijo') }}</th>
                                    <th>{{ __('Descripción') }}</th>
                                  </tr>
                                </thead>
                                <tbody>
                                    <tr style="color: black;">
                                        <td colspan="5"><label style="color: green; font-size:18px !important;"><input type="checkbox" class="filled-in" id="checkAll" />
                                            <span></span> Seleccionar Todos</label></td>
                                    </tr>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td colspan="5"><div align="center"><h5>{{ 'Rol: '.$role->name }}</h5></div></td>
                                        </tr>
                                        @foreach($role->permissions as $permission)
                                        <tr style="color: black;">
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
                                    <tr>
                                        <td colspan="5"><button class="btn waves-effect waves-light right" type="submit">Asignar
                                            <i class="material-icons right">send</i>
                                        </button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>
@endsection

@section('foot')
    <script type="text/javascript">
        $(function() {
            $("#checkAll").click(function(){
                $('input:checkbox').not(this).prop('checked', this.checked);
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
