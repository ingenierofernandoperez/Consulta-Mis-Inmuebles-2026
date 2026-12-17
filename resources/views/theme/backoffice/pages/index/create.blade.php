@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Inicio')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.index.index') }}" style="color:black;">Inicio</a></li>
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.create') }}">Crear</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="!#">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'person_add',
        'title' => 'Registrar Mensaje / Contacto Manual',
        'subtitle' => 'Ingresa manualmente una solicitud de cliente o seguimiento comercial.',
        'actions' => [
            ['label' => 'Listado de Contactos', 'url' => route('backoffice.index.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.index.store') }}">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Inicio ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l3">
                                        <select id="type_form_id" name="type_form_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_forms as $type_form)
                                                <option value="{{ $type_form->id }}">{{ $type_form->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_form_id">{{ __('Tipo Formulario') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_form_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('type_form_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Nombre') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone" type="number" name="phone" value="{{ old('phone') }}">
                                        <label for="phone">{{ __('Teléfono') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('phone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('phone') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email" type="text" name="email" value="{{ old('email') }}">
                                        <label for="email">{{ __('Email') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="subject" type="text" name="subject" value="{{ old('subject') }}">
                                        <label for="subject">{{ __('Asunto') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('subject'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('subject') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="message" name="message" class="ckeditor" cols="50" rows="10">{{ old('message') }}</textarea>
                                        <label for="message" style="font-size: 1rem; color: #9e9e9e;">{{ __('Mensaje') }}<strong class="data-forced"> *</strong></label><br /><br />
                                        @if ($errors->has('message'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('message') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="address_ip" type="text" name="address_ip" readonly value="{{ request()->ip() }}">
                                        <label for="address_ip">{{ __('Dirección IP') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('address_ip'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('address_ip') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="redirect" type="text" name="redirect" value="{{ old('redirect') }}">
                                        <label for="redirect">{{ __('Reenvío') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('redirect'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('redirect') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Activo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" class="with-gap" id="active" name="active" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="active" name="active" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('active'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}"/>
                                        <button class="btn waves-effect waves-light right" type="submit">Crear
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
        });
    </script>
@endsection
