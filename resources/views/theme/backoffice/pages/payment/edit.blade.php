@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recaudos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.payment.index') }}" style="color:black;">Recaudos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.payment.create') }}">Crear</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Registro de Pago',
        'subtitle' => 'Actualiza el concepto, valor o datos del comprobante de pago.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.payment.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.payment.update', $payment) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos del Recaudo ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m12 l4">
                                        <input id="name" type="text" name="name" value="{{ $payment->name }}" required>
                                        <label class="active" for="name">{{ __('Nombre / Recibí de *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l4">
                                        <input id="email" type="email" name="email" value="{{ $payment->email }}">
                                        <label class="active" for="email">{{ __('Correo Electrónico') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l4">
                                        <input id="phone" type="text" name="phone" value="{{ $payment->phone }}">
                                        <label class="active" for="phone">{{ __('Celular') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l12">
                                        <input id="concept" type="text" name="concept" value="{{ $payment->concept }}" required>
                                        <label class="active" for="concept">{{ __('Concepto De *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="amount" type="number" step="0.01" name="amount" value="{{ $payment->amount }}" required>
                                        <label class="active" for="amount">{{ __('Monto ($) *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="payment_date" type="date" name="payment_date" value="{{ $payment->payment_date }}" required>
                                        <label class="active" for="payment_date">{{ __('Fecha *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l6">
                                        <input id="observations" type="text" name="observations" value="{{ $payment->observations }}">
                                        <label class="active" for="observations">{{ __('Observaciones') }}</label>
                                    </div>
		              	        </div>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Actualizar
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
