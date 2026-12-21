@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Tipos de Período')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeperiod.index') }}" style="color:black;">Tipos de Período</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeperiod.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeperiod.show', $typeperiod) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeperiod.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeperiod.export') }}">Exportar</a></li>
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
                        <form class="row" method="post" action="{{ route('backoffice.typeperiod.update', $typeperiod) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Tipo de Período ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ $typeperiod->name }}">
                                        <label for="name">{{ __('Tipo de Período *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" typeservice="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ $typeperiod->description }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l4">
                                        <div class="btn">
                                            <span>{{ __('Cargar') }}</span>
                                            <input type="file" id="icon" name="icon" value="{{ $typeperiod->icon }}" accept="image/*,.dng,.DNG" data-default-file=".jpeg, .png, .jpg, .gif, .bmp, .svg, .webp, .tiff, .wbmp,.dng" />
                                            <label for="icon" class="text-white">{{ __('Imagen') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="Resolución de imagen 200 x 200 (Pixeles)">
                                        </div>
                                        @if ($errors->has('icon'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('icon') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <select id="active" name="active" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            <option value="Si" @if($typeperiod->active == 'Si') selected='selected' @endif> {{ __('Si') }}</option>
                                            <option value="No" @if($typeperiod->active == 'No') selected='selected' @endif> {{ __('No') }}</option>
                                        </select>
                                    <label for="active">{{ __('Activo') }}<strong class="data-forced"> *</strong></label>
                                    @if ($errors->has('active'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                        </span>
                                    @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Editar</button>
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
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
        });
    </script>
@endsection
