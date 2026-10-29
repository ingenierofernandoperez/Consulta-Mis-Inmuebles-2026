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
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <div class="row">
                            <button id="modoLista" class="btn btn-primary" type="button">Modo Lista</button>&nbsp;&nbsp;&nbsp;&nbsp;
                            <button id="modoTexto" class="btn btn-primary" type="button">Modo Texto</button>
                        </div>
                        <form class="row" method="post" action="{{ route('backoffice.permission.store') }}">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Permiso ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="role_id" name="role_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="role_id">{{ __('Rol *') }}</label>
                                        @if ($errors->has('role_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('role_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div id="txtInput1" class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Permiso *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div id="selectOptions1" class="display-none input-field col s12 m10 l2">
                                        <select id="name" name="name" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($permissions as $permission)
                                                <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="name">{{ __('Permiso *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div id="txtInput2" class="input-field col s12 m10 l2">
                                        <input id="slug" type="text" name="slug" value="{{ old('slug') }}">
                                        <label for="slug">{{ __('Prefijo *') }}</label>
                                        @if ($errors->has('slug'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('slug') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div id="selectOptions2" class="display-none input-field col s12 m10 l2">
                                        <select id="slug" name="slug" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($permissions as $permission)
                                                <option value="{{ $permission->slug }}">{{ $permission->slug }}</option>
                                            @endforeach
                                        </select>
                                        <label for="slug">{{ __('Prefijo *') }}</label>
                                        @if ($errors->has('slug'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('slug') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description') }}</textarea>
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
                                        <button class="btn waves-effect waves-light right" type="submit">Ingresar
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
@endsection

@section('foot')
    <script>
        
    </script>

    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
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
    </script>
@endsection
