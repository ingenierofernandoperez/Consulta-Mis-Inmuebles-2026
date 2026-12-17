@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recibos de Caja')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cashreceipt.index') }}" style="color:black;">Recibos de Caja</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.create') }}">Crear</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Recibo de Caja',
        'subtitle' => 'Modifica la información registrada en el comprobante de ingreso.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.cashreceipt.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.cashreceipt.update', $cashreceipt) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos del Recibo ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m12 l6">
                                        <input id="received_from" type="text" name="received_from" value="{{ $cashreceipt->received_from }}" required>
                                        <label class="active" for="received_from">{{ __('Recibí de *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l6">
                                        <input id="document_number" type="text" name="document_number" value="{{ $cashreceipt->document_number }}" required>
                                        <label class="active" for="document_number">{{ __('C.C. *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l12">
                                        <input id="concept" type="text" name="concept" value="{{ $cashreceipt->concept }}" required>
                                        <label class="active" for="concept">{{ __('Por Concepto De *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="total" type="number" step="0.01" name="total" value="{{ $cashreceipt->total }}" required>
                                        <label class="active" for="total">{{ __('Total ($) *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="payment" type="number" step="0.01" name="payment" value="{{ $cashreceipt->payment }}" required>
                                        <label class="active" for="payment">{{ __('Abono ($) *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="balance" type="number" step="0.01" name="balance" value="{{ $cashreceipt->balance }}" required>
                                        <label class="active" for="balance">{{ __('Saldo ($) *') }}</label>
                                    </div>
                                    <div class="input-field col s12 m12 l3">
                                        <input id="date" type="date" name="date" value="{{ $cashreceipt->date }}" required>
                                        <label class="active" for="date">{{ __('Fecha *') }}</label>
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
