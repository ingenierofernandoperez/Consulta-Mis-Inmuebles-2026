@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recaudos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.payment.index') }}" style="color:black;">Recaudos</a></li>
    <li class="breadcrumb-item active">Ver</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.payment.create') }}">Crear</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'receipt',
        'title' => 'Detalle del Pago / Recaudo',
        'subtitle' => 'Consulta el soporte completo del pago registrado.',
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
                        
                        <div class="row" style="margin-bottom: 30px;">
                            <div class="col s12 m6">
                                <img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" alt="Inmobiliaria" style="max-width: 250px;">
                            </div>
                            <div class="col s12 m6 right-align">
                                <strong style="color: #0b5d1e;">Dirección:</strong> <span style="color: black;">Cra 3 #8-39 Edificio El Escorial</span><br>
                                <span style="color: black;">Oficina T-6, Ibagué - Tolima.</span><br>
                                <strong style="color: #0b5d1e;">Celular:</strong> <span style="color: black;">3203052255</span><br>
                                <strong style="color: #0b5d1e;">Email:</strong> <span style="color: black;">inmobiliaria@consultamisinmuebles.com</span><br>
                                <strong style="color: #0b5d1e;">NIT:</strong> <span style="color: black;">901.575.056-8</span>
                            </div>
                        </div>

                        <fieldset class="border p-2">
                            <legend class="w-auto"><h6 style="color: #0b5d1e; font-weight: bold;">&nbsp;&nbsp;&nbsp;{{ __(' Datos del Recaudo ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="col s12 m12 l6">
                                    <p><strong style="color: #0b5d1e;">Nombre / Recibí de:</strong> <span style="color: black;">{{ $payment->name }}</span></p>
                                </div>
                                <div class="col s12 m12 l6">
                                    <p><strong style="color: #0b5d1e;">Correo Electrónico:</strong> <span style="color: black;">{{ $payment->email }}</span></p>
                                </div>
                                <div class="col s12 m12 l6">
                                    <p><strong style="color: #0b5d1e;">Celular:</strong> <span style="color: black;">{{ $payment->phone }}</span></p>
                                </div>
                                <div class="col s12 m12 l6">
                                    <p><strong style="color: #0b5d1e;">Concepto De:</strong> <span style="color: black;">{{ $payment->concept }}</span></p>
                                </div>
                                <div class="col s12 m12 l4 center-align">
                                    <p><strong style="color: #0b5d1e;">Monto:</strong> <br><span style="color: black;">${{ number_format($payment->amount, 2) }}</span></p>
                                </div>
                                <div class="col s12 m12 l4 center-align">
                                    <p><strong style="color: #0b5d1e;">Fecha:</strong> <br><span style="color: black;">{{ $payment->payment_date }}</span></p>
                                </div>
                                <div class="col s12 m12 l4 center-align">
                                    <p><strong style="color: #0b5d1e;">Observaciones:</strong> <br><span style="color: black;">{{ $payment->observations }}</span></p>
                                </div>
                            </div>
                        </fieldset>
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
