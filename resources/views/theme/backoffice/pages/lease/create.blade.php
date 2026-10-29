@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Arrendamientos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.lease.index') }}" style="color:black;">Arrendamientos</a></li>
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.create') }}">Crear</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.lease.restore') }}" enctype="multipart/form-data">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form method="post" action="{{ route('backoffice.lease.store') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Arrendamiento ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="management_id" name="management_id" class="select2 browser-default">
                                            <!--<option value="" disabled="" selected="">Selecciona</option>-->
                                            @foreach($managements as $management)
                                                <option value="{{ $management->id }}">{{ $management->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="management_id">{{ __('Gestión') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('management_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('management_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    {{--
                                    <div class="input-field col s12 m10 l2">
                                        <input id="duration" type="number" name="duration" value="{{ old('duration') }}" placeholder="# Número Entero">
                                        <label for="duration">{{ __('Duración') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('duration'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('duration') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    --}}

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_period_id" name="type_period_id" class="select2 browser-default">
                                            <<option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($periods as $period)
                                                <option value="{{ $period->id }}">{{ $period->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_period_id">{{ __('Período') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_period_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('type_period_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="date_ini" type="date" class="datepicker" name="date_ini" value="{{ old('date_ini') }}" />
                                        <label for="date_ini">{{ __('Fecha Inicio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('date_ini'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('date_ini') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="date_end" type="date" class="datepicker" name="date_end" value="{{ old('date_end') }}" />
                                        <label for="date_end">{{ __('Fecha Final') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('date_end'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('date_end') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="input-field col s12 m10 l2">
                                        <input id="canon" type="number" name="canon" value="{{ old('canon') }}" placeholder="$ Valor Entero">
                                        <label for="canon">{{ __('Canon') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('canon'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('canon') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Amoblado <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" class="with-gap" id="furnished" name="furnished" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="furnished" name="furnished" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('furnished'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('furnished') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <select id="property_id" name="property_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($properties as $property)
                                                <option value="{{ $property->id }}">{{ $property->code.' - '.$property->status->name.' / '.$property->category->name.' / '.$property->country->country_name.' / '.$property->state->state_name.' / '.$property->city->city_name.' / '.$property->neighborhood->neighborhood_name.' / '.$property->owner->fullname.' / '.$property->enrollment }}</option>
                                            @endforeach
                                        </select>
                                        <label for="property_id">Inmueble<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('property_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('property_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="owners">{{ __('Propietario(s)') }}<strong class="data-forced"> *</strong></label>
                                        <p><br /><br />
                                            @foreach($owners as $owner)
                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                    <input type="checkbox" class="filled-in" id="owners" name="owners[]" value="{{ $owner->id }}" />
                                                    <span class="black-text">{{ $owner->id.'-'.$owner->fullname.'-'.$owner->document }}</span>
                                                </label>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="tenants">{{ __('Arrendatario(s)') }}<strong class="data-forced"> *</strong></label>
                                        <p><br /><br />
                                            @foreach($tenants as $tenant)
                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                    <input type="checkbox" class="filled-in" id="tenants" name="tenants[]" value="{{ $tenant->id }}" />
                                                    <span class="black-text">{{ $tenant->id.'-'.$tenant->fullname.'-'.$tenant->document }}</span>
                                                </label>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="debtors">{{ __('Deudor(es)') }}<strong class="data-forced"> *</strong></label>
                                        <p><br /><br />
                                            @foreach($debtors as $debtor)
                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                    <input type="checkbox" class="filled-in" id="debtors" name="debtors[]" value="{{ $debtor->id }}" />
                                                    <span class="black-text">{{ $debtor->id.'-'.$debtor->fullname.'-'.$debtor->document }}</span>
                                                </label>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="agents">{{ __('Agente(s)') }}<strong class="data-forced"> *</strong></label>
                                        <p><br /><br />
                                            @foreach($agents as $agent)
                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                    <input type="checkbox" class="filled-in" id="agents" name="agents[]" value="{{ $agent->id }}" />
                                                    <span class="black-text">{{ $agent->id.'-'.$agent->fullname.'-'.$agent->document }}</span>
                                                </label>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="referers">{{ __('Referido(s)') }}<strong class="data-forced"> *</strong></label>
                                        <p><br /><br />
                                            @foreach($referers as $referer)
                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                    <input type="checkbox" class="filled-in" id="referers" name="referers[]" value="{{ $referer->id }}" />
                                                    <span class="black-text">{{ $referer->id.'-'.$referer->fullname.'-'.$referer->document }}</span>
                                                </label>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description') }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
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
                                        <input type="hidden" id="creator_id" name="creator_id" value="{{ Auth::user()->id }} "/>
                                        <button class="btn waves-effect waves-light right" type="submit">Crear</button>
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

    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript" src="{{ asset('inspections/inspections.js') }}"></script>
    <script type="text/javascript" src="{{ asset('neighborhoods/neighborhoods.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
            $('.datepicker').datepicker({
                container: '#date_ini',
                firstDay: true,
                autoClose: false,
                isOpen: true,
                format: 'dd/mm/yyyy',
                i18n: {
                    monthsFull: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    monthsShort: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    weekdays: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                    weekdaysFull: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                    weekdaysShort: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                    weekdaysAbbrev: ["D","L", "M", "M", "J", "V", "S"],
                    selectMonths: true,
                    selectYears: 100,
                    cancel: 'Cancelar',
                    done: 'OK',
                    today: 'Hoy',
                    clear: 'Limpiar',
                    close: 'Ok',
                    labelMonthNext: 'Siguiente mes',
                    labelMonthPrev: 'Mes anterior',
                    labelMonthSelect: 'Seleccionar mes',
                    labelYearSelect: 'Seleccionar año',
                    formatSubmit: 'yyyy-mm-dd'
                }
            });
            $('.datepicker').datepicker({
                container: '#date_end',
                firstDay: true,
                autoClose: false,
                isOpen: true,
                format: 'dd/mm/yyyy',
                i18n: {
                    monthsFull: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    monthsShort: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    weekdays: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                    weekdaysFull: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                    weekdaysShort: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                    weekdaysAbbrev: ["D","L", "M", "M", "J", "V", "S"],
                    selectMonths: true,
                    selectYears: 100,
                    cancel: 'Cancelar',
                    done: 'OK',
                    today: 'Hoy',
                    clear: 'Limpiar',
                    close: 'Ok',
                    labelMonthNext: 'Siguiente mes',
                    labelMonthPrev: 'Mes anterior',
                    labelMonthSelect: 'Seleccionar mes',
                    labelYearSelect: 'Seleccionar año',
                    formatSubmit: 'yyyy-mm-dd'
                }

            });
        });
    </script>
@endsection
