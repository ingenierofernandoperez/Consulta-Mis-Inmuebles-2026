@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Departamentos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.state.index') }}" class="black-text">Departamentos</a></li>
    <li class="breadcrumb-item">Editar</li>
    <li class="breadcrumb-item active">{{ $state->name }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.state.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.state.show', $state) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.state.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.state.export') }}">Exportar</a></li>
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
                        <form class="row" method="post" action="{{ route('backoffice.state.update', $state) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Departamento ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_code" name="country_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                @if($country->country_code == $state->country_code)
                                                <option value="{{ $country->country_code }}" selected>{{ $country->country_name }}</option>
                                                @else
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="country">{{ __('País *') }}</label>
                                        @if ($errors->has('country_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('country_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="state_name" type="text" name="state_name" value="{{ $state->state_name }}">
                                        <label for="state_name">{{ __('Departamento *') }}</label>
                                        @if ($errors->has('state_name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('state_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="state_code" type="text" name="state_code" value="{{ $state->state_code }}">
                                        <label for="state_code">{{ __('Código *') }}</label>
                                        @if ($errors->has('state_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('state_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <span>{{ __('Cargar') }}</span>
                                            <input type="file" id="flag" name="flag" value="{{ $state->flag }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                            <label for="flag" class="text-white">{{ __('Bandera') }}</label>
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('flag'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('flag') }}</strong>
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

<form method="post" action="{{ route('backoffice.state.destroy', $state) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
            $('input#description, textarea#description').characterCounter();
        });

        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este departamento?",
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
