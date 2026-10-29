@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Glosario')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.glossary.index') }}" style="color:black;">Glosario</a></li>
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.glossary.store') }}">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Glosario ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l4">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Término') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_glossary_id" name="type_glossary_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_glossaries as $type_glossary)
                                                <option value="{{ $type_glossary->id }}">{{ $type_glossary->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_glossary_id">{{ __('Tipo Glosario') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_glossary_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('type_glossary_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="font" type="text" name="font" value="{{ old('font') }}">
                                        <label for="font">{{ __('Fuente') }}</label>
                                        @if ($errors->has('font'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('font') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="link" type="text" name="link" value="{{ old('link') }}">
                                        <label for="link">{{ __('Link') }}</label>
                                        @if ($errors->has('link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('link') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="description">{{ __('Descripción') }}<strong class="data-forced"> *</strong></label><br /><br />
                                        <textarea id="description" name="description" class="materialize-textarea" cols="500" data-length="500">{{ old('description') }}</textarea>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <input type="hidden" id="active" name="active" value="Si">
                                        <button class="btn waves-effect waves-light right" type="submit">Ingresar</button>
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
    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/tinymce/js/tinymce/tinymce.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/tinymce/js/tinymce/langs/es.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            tinymce.init({
                selector: '#description',
                plugins: 'a_tinymce_plugin',
                language_url: '/assets/tinymce/js/tinymce/langs/es.js',
                language: 'es',
                a_plugin_option: true,
                a_configuration_option: 400
            });
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
            $('input#description, textarea#description').characterCounter();
        });
    </script>
@endsection
