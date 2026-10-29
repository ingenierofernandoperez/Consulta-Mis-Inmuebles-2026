@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Permisos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" style="color:black;">Permisos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.show', $permission) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.export') }}">Exportar</a></li>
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
                        <!--
                        <div class="row">
                            <button id="modoLista" class="btn btn-primary" type="button">Modo Lista</button>&nbsp;&nbsp;&nbsp;&nbsp;
                            <button id="modoTexto" class="btn btn-primary" type="button">Modo Texto</button>
                        </div>
                        -->
                        <form class="row" method="post" action="{{ route('backoffice.permission.update', $permission) }}">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Permiso ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l4">
                                        <select id="role_id" name="role_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($roles as $role)
                                                @if($role->id == $permission->role_id)
                                                <option value="{{ $role->id }}" selected>{{ $role->name }}</option>
                                                @else
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="role_id">{{ __('Rol *') }}</label>
                                        @if ($errors->has('role_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('role_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="name" type="text" name="name" value="{{ $permission->name }}">
                                        <label for="name">{{ __('Permiso *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    {{--
                                    <div id="selectOptions1" class="display-none input-field col s12 m10 l4">
                                        <select id="name" name="name" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($permissions as $permission)
                                                @if($permission->name == $permission->name)
                                                <option value="{{ $permission->name }}" selected>{{ $permission->name }}</option>
                                                @else
                                                <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="name">{{ __('Permiso *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    --}}
                                    <div class="input-field col s12 m10 l4">
                                        <input id="slug" type="text" name="slug" value="{{ $permission->slug }}">
                                        <label for="slug">{{ __('Prefijo *') }}</label>
                                        @if ($errors->has('slug'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('slug') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    {{--
                                    <div id="selectOptions2" class="display-none input-field col s12 m10 l4">
                                        <select id="slug" name="slug" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($permissions as $permission)
                                                @if($permission->slug == $permission->slug)
                                                <option value="{{ $permission->slug }}" selected>{{ $permission->slug }}</option>
                                                @else
                                                <option value="{{ $permission->slug }}">{{ $permission->slug }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="slug">{{ __('Prefijo *') }}</label>
                                        @if ($errors->has('slug'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('slug') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    --}}
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ $permission->description }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
		              	        </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Editar
                                            <i class="material-icons right">send</i>
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>

<form method="post" action="{{ route('backoffice.permission.destroy', $permission) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script>
        
    </script>

    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <!--<script type="text/javascript">
        $(function() {
            $('#modoLista').on('click', function() {
                $('#selectOptions1').show();
                $('#selectOptions2').show();
                $('#txtInput1').hide();
                $('#txtInput2').hide();
                return false;

            });
            $('#modoTexto').on('click', function() {
                $('#selectOptions1').hide();
                $('#selectOptions2').hide();
                $('#txtInput1').show();
                $('#txtInput2').show();
                return false;

            });
        });
    </script>-->
    <script type="text/javascript">
    $(function() {
        $(".select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    });
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este permiso?",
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
