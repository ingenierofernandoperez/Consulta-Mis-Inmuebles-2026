@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recaudos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.payment.index') }}" style="color:black;">Recaudos</a></li>
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.payment.create') }}">Crear</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_card',
        'title' => 'Registrar Nuevo Pago / Recaudo',
        'subtitle' => 'Diligencia el pagador, concepto, monto y fecha del recaudo.',
        'actions' => [
            ['label' => 'Listado de Pagos', 'url' => route('backoffice.payment.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.payment.store') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos del Recaudo ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m12 l4">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                                        <label for="name">{{ __('Nombre / Recibí de *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l4">
                                        <input id="email" type="email" name="email" value="{{ old('email') }}">
                                        <label for="email">{{ __('Correo Electrónico') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l4">
                                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}">
                                        <label for="phone">{{ __('Celular') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l12">
                                        <input id="concept" type="text" name="concept" value="{{ old('concept') }}" required>
                                        <label for="concept">{{ __('Concepto De *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="amount" type="number" step="0.01" name="amount" value="{{ old('amount') }}" required>
                                        <label for="amount">{{ __('Monto ($) *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="payment_date" type="date" name="payment_date" value="{{ old('payment_date') }}" required>
                                        <label class="active" for="payment_date">{{ __('Fecha *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l6">
                                        <input id="observations" type="text" name="observations" value="{{ old('observations') }}">
                                        <label for="observations">{{ __('Observaciones') }}</label>
                                    </div>
		              	        </div>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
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
@endsection
