@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recibos de Caja')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cashreceipt.index') }}" style="color:black;">Recibos de Caja</a></li>
    <li class="breadcrumb-item active">Ver</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.create') }}">Crear</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'receipt',
        'title' => 'Detalle de Recibo de Caja',
        'subtitle' => 'Visualiza e imprime el recibo de caja oficial.',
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
                            <legend class="w-auto"><h6 style="color: #0b5d1e; font-weight: bold;">&nbsp;&nbsp;&nbsp;{{ __(' Datos del Recibo ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="col s12 m12 l6">
                                    <p><strong style="color: #0b5d1e;">Recibí de:</strong> <span style="color: black;">{{ $cashreceipt->received_from }}</span></p>
                                </div>
                                <div class="col s12 m12 l6">
                                    <p><strong style="color: #0b5d1e;">C.C.:</strong> <span style="color: black;">{{ $cashreceipt->document_number }}</span></p>
                                </div>
                                <div class="col s12 m12 l12">
                                    <p><strong style="color: #0b5d1e;">Por Concepto De:</strong> <span style="color: black;">{{ $cashreceipt->concept }}</span></p>
                                </div>
                                <div class="col s12 m12 l3 center-align">
                                    <p><strong style="color: #0b5d1e;">Total:</strong> <br><span style="color: black;">${{ number_format($cashreceipt->total, 2) }}</span></p>
                                </div>
                                <div class="col s12 m12 l3 center-align">
                                    <p><strong style="color: #0b5d1e;">Abono:</strong> <br><span style="color: black;">${{ number_format($cashreceipt->payment, 2) }}</span></p>
                                </div>
                                <div class="col s12 m12 l3 center-align">
                                    <p><strong style="color: #0b5d1e;">Saldo:</strong> <br><span style="color: black;">${{ number_format($cashreceipt->balance, 2) }}</span></p>
                                </div>
                                <div class="col s12 m12 l3 center-align">
                                    <p><strong style="color: #0b5d1e;">Fecha:</strong> <br><span style="color: black;">{{ $cashreceipt->date }}</span></p>
                                </div>
                            </div>
                        </fieldset>
                        
                        @if(isset($cashreceipt) && $cashreceipt->balance > 0)
                        <div class="row" style="margin-top: 30px;">
                            <div class="col s12 center-align">
                                <h6 style="color: #0b5d1e; font-weight: bold; margin-bottom: 20px;">Pagar saldo en línea</h6>
                                
                                <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                                    @foreach($gateways as $gateway)
                                        @php
                                            $gwCode = method_exists($gateway, 'resolvedCode') ? $gateway->resolvedCode() : strtolower((string) $gateway->type);
                                            $refRecibo = 'RECIBO-' . $cashreceipt->id . '-' . time();
                                            $balCop = (int) round((float) $cashreceipt->balance);
                                            $balCents = $balCop * 100;
                                        @endphp
                                        @if($gwCode === 'epayco' && !empty($gateway->public_key))
                                            <form>
                                                <script
                                                    src="https://checkout.epayco.co/checkout.js"
                                                    class="epayco-button"
                                                    data-epayco-key="{{ $gateway->public_key }}"
                                                    data-epayco-amount="{{ $balCop }}"
                                                    data-epayco-name="Pago de Saldo - Recibo #{{ $cashreceipt->id }}"
                                                    data-epayco-description="Concepto: {{ $cashreceipt->concept }}"
                                                    data-epayco-currency="cop"
                                                    data-epayco-country="co"
                                                    data-epayco-test="{{ $gateway->test_mode == 'Si' ? 'true' : 'false' }}"
                                                    data-epayco-external="false"
                                                    data-epayco-response="{{ url('/epayco/response') }}"
                                                    data-epayco-confirmation="{{ url('/api/epayco/confirmation') }}"
                                                    data-epayco-methodconfirmation="post"
                                                    data-epayco-name-billing="{{ $cashreceipt->received_from }}"
                                                    data-epayco-type-doc-billing="CC"
                                                    data-epayco-number-doc-billing="{{ $cashreceipt->document_number }}">
                                                </script>
                                            </form>
                                        @elseif($gwCode === 'wompi' && (!empty($gateway->public_key) || !empty($gateway->payment_url)))
                                            @if(!empty($gateway->public_key))
                                                @php
                                                    $wompiHash = !empty($gateway->integrity_secret)
                                                        ? hash('sha256', $refRecibo . $balCents . 'COP' . trim((string) $gateway->integrity_secret))
                                                        : '';
                                                @endphp
                                                <form action="https://checkout.wompi.co/p/" method="GET">
                                                    <input type="hidden" name="public-key" value="{{ $gateway->public_key }}" />
                                                    <input type="hidden" name="currency" value="COP" />
                                                    <input type="hidden" name="amount-in-cents" value="{{ $balCents }}" />
                                                    <input type="hidden" name="reference" value="{{ $refRecibo }}" />
                                                    @if($wompiHash)
                                                        <input type="hidden" name="signature:integrity" value="{{ $wompiHash }}" />
                                                    @endif
                                                    <input type="hidden" name="redirect-url" value="{{ url('/pagos/respuesta/wompi?ref=' . $refRecibo) }}" />
                                                    <button type="submit" class="btn" style="background-color: #1e1b4b; color: #ffffff !important; border-radius: 10px; text-transform: none; font-weight: 700;">Pagar con Wompi</button>
                                                </form>
                                            @else
                                                <a href="{{ $gateway->payment_url }}" target="_blank" rel="noopener" class="btn" style="background-color: #1e1b4b; color: #ffffff !important; border-radius: 10px; text-transform: none; font-weight: 700;">Pagar con Wompi</a>
                                            @endif
                                        @elseif($gwCode === 'payu' && !empty($gateway->merchant_id) && !empty($gateway->account_id) && !empty($gateway->private_key))
                                            @php
                                                $payuSig = md5(trim($gateway->private_key) . '~' . trim($gateway->merchant_id) . '~' . $refRecibo . '~' . $balCop . '~COP');
                                                $payuUrl = $gateway->test_mode === 'Si'
                                                    ? 'https://sandbox.checkout.payulatam.com/ppp-web-gateway-payu/'
                                                    : 'https://checkout.payulatam.com/ppp-web-gateway-payu/';
                                            @endphp
                                            <form action="{{ $payuUrl }}" method="POST">
                                                <input type="hidden" name="merchantId" value="{{ $gateway->merchant_id }}">
                                                <input type="hidden" name="accountId" value="{{ $gateway->account_id }}">
                                                <input type="hidden" name="description" value="Pago de Saldo - Recibo #{{ $cashreceipt->id }}">
                                                <input type="hidden" name="referenceCode" value="{{ $refRecibo }}">
                                                <input type="hidden" name="amount" value="{{ $balCop }}">
                                                <input type="hidden" name="tax" value="0">
                                                <input type="hidden" name="taxReturnBase" value="0">
                                                <input type="hidden" name="currency" value="COP">
                                                <input type="hidden" name="signature" value="{{ $payuSig }}">
                                                <input type="hidden" name="test" value="{{ $gateway->test_mode === 'Si' ? '1' : '0' }}">
                                                <input type="hidden" name="buyerFullName" value="{{ $cashreceipt->received_from }}">
                                                <input type="hidden" name="buyerEmail" value="pagos@consultamisinmuebles.com">
                                                <input type="hidden" name="responseUrl" value="{{ url('/pagos/respuesta/payu?ref=' . $refRecibo) }}">
                                                <input type="hidden" name="confirmationUrl" value="{{ url('/api/pagos/webhook/payu') }}">
                                                <button type="submit" class="btn" style="background-color: #14532d; color: #ffffff !important; border-radius: 10px; text-transform: none; font-weight: 700;">Pagar con PayU</button>
                                            </form>
                                        @elseif(!empty($gateway->payment_url))
                                            <a href="{{ $gateway->payment_url }}" target="_blank" rel="noopener" class="btn" style="background-color: #1b5e20; color: #ffffff !important; border-radius: 10px; text-transform: none; font-weight: 700;">Pagar con {{ $gateway->name }}</a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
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
