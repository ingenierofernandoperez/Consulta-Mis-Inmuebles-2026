@extends('theme.frontoffice.layouts.template')

@section('title', 'Conectando con ' . $gateway->name . ' | ' . config('app.name'))
@section('meta_description', 'Pasarela de pago segura en línea de Consulta Mis Inmuebles S.A.S.')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-pagos.jpg')
@section('meta_robots', 'noindex, nofollow')
@section('disable_adsense', '1')
@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-chk-wrap { max-width: 640px; margin: 36px auto 54px; padding: 0 16px; }
        .cmi-chk-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden;
            box-shadow: 0 18px 42px rgba(15,23,42,.08);
        }
        .cmi-chk-top {
            padding: 24px 28px; color: #fff;
            background: linear-gradient(135deg, {{ $providerMeta['color'] ?? '#0f172a' }}, #1b5e20);
        }
        .cmi-chk-body { padding: 26px 28px; }
        .cmi-chk-summary { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; margin-bottom: 20px; }
        .cmi-chk-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13.5px; border-bottom: 1px solid #eef2f6; }
        .cmi-chk-row:last-child { border-bottom: none; }
    </style>
@endsection

@section('content')
<div class="cmi-mod-page">
    <div class="cmi-chk-wrap">
        <div class="cmi-chk-card">
            <div class="cmi-chk-top">
                <div style="font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#fde68a;">
                    <i class="fa fa-lock"></i> Pasarela Encriptada de Colombia {{ !empty($checkout['test_mode']) ? '· Modo Pruebas' : '' }}
                </div>
                <h1 style="margin:6px 0 4px;font-size:24px;font-weight:900;color:#ffffff;">{{ $gateway->name }}</h1>
                <p style="margin:0;font-size:13.5px;color:rgba(255,255,255,.88);">Verifica el resumen y presiona el botón para abrir el checkout oficial.</p>
            </div>
            <div class="cmi-chk-body">
                <div class="cmi-chk-summary">
                    <div class="cmi-chk-row"><span>Referencia</span><strong style="font-family:monospace;">{{ $payment->reference }}</strong></div>
                    <div class="cmi-chk-row"><span>Pagador</span><strong>{{ $payment->name }}</strong></div>
                    <div class="cmi-chk-row"><span>Concepto</span><strong>{{ $payment->concept }}</strong></div>
                    <div class="cmi-chk-row"><span>Valor Total</span><strong style="font-size:18px;color:#14532d;">{{ $payment->formattedAmount() }}</strong></div>
                </div>

                @if($checkout['mode'] === 'form_get' || $checkout['mode'] === 'form_post')
                    <form id="cmiAutoGatewayForm" action="{{ $checkout['action_url'] }}" method="{{ $checkout['mode'] === 'form_post' ? 'POST' : 'GET' }}">
                        @foreach($checkout['fields'] as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <button type="submit" class="cmi-btn-emerald" style="width:100%;justify-content:center;padding:14px 20px;font-size:15.5px;">
                            <i class="fa fa-lock"></i> Pagar {{ $payment->formattedAmount() }} en {{ $gateway->name }}
                        </button>
                    </form>
                    <p style="text-align:center;font-size:12px;color:#64748b;margin-top:12px;">
                        <i class="fa fa-spinner fa-spin"></i> Redirigiendo automáticamente en 2 segundos...
                    </p>
                    <script>
                        setTimeout(function () {
                            var f = document.getElementById('cmiAutoGatewayForm');
                            if (f) f.submit();
                        }, 1800);
                    </script>
                @elseif($checkout['mode'] === 'epayco_widget')
                    <div style="text-align:center;padding:10px 0;">
                        <form>
                            <script
                                src="https://checkout.epayco.co/checkout.js"
                                class="epayco-button"
                                data-epayco-key="{{ $checkout['widget']['key'] }}"
                                data-epayco-amount="{{ $checkout['widget']['amount'] }}"
                                data-epayco-tax="{{ $checkout['widget']['tax'] }}"
                                data-epayco-tax-base="{{ $checkout['widget']['tax_base'] }}"
                                data-epayco-name="{{ $checkout['widget']['name'] }}"
                                data-epayco-description="{{ $checkout['widget']['description'] }}"
                                data-epayco-currency="{{ $checkout['widget']['currency'] }}"
                                data-epayco-country="{{ $checkout['widget']['country'] }}"
                                data-epayco-test="{{ $checkout['widget']['test'] }}"
                                data-epayco-external="{{ $checkout['widget']['external'] }}"
                                data-epayco-invoice="{{ $checkout['widget']['invoice'] }}"
                                data-epayco-response="{{ $checkout['widget']['response'] }}"
                                data-epayco-confirmation="{{ $checkout['widget']['confirmation'] }}"
                                data-epayco-methodconfirmation="post"
                                data-epayco-extra1="{{ $checkout['widget']['extra1'] }}"
                                data-epayco-extra2="{{ $checkout['widget']['extra2'] }}"
                                data-epayco-extra3="{{ $checkout['widget']['extra3'] }}"
                                data-epayco-name-billing="{{ $checkout['widget']['name_billing'] }}"
                                data-epayco-email-billing="{{ $checkout['widget']['email_billing'] }}"
                                data-epayco-type-doc-billing="{{ $checkout['widget']['type_doc_billing'] }}"
                                data-epayco-number-doc-billing="{{ $checkout['widget']['number_doc_billing'] }}"
                                data-epayco-mobilephone-billing="{{ $checkout['widget']['mobilephone_billing'] }}">
                            </script>
                        </form>
                    </div>
                @elseif($checkout['mode'] === 'bold_widget')
                    <div style="text-align:center;padding:10px 0;">
                        <script
                            src="https://checkout.bold.co/library/boldPaymentButton.js"
                            data-bold-button="dark-L"
                            data-api-key="{{ $checkout['widget']['api_key'] }}"
                            data-order-id="{{ $checkout['widget']['order_id'] }}"
                            data-currency="{{ $checkout['widget']['currency'] }}"
                            data-amount="{{ $checkout['widget']['amount'] }}"
                            data-integrity-signature="{{ $checkout['widget']['integrity_signature'] }}"
                            data-description="{{ $checkout['widget']['description'] }}"
                            data-redirection-url="{{ $checkout['widget']['redirection_url'] }}"
                            data-customer-data="{{ $checkout['widget']['customer_data'] }}">
                        </script>
                    </div>
                @endif

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:14px;border-top:1px solid #f1f5f9;font-size:12.5px;">
                    <a href="{{ route('frontoffice.pagos.index') }}" style="color:#64748b;font-weight:700;"><i class="fa fa-arrow-left"></i> Cambiar medio de pago</a>
                    <a href="{{ route('frontoffice.pagos.comprobante', $payment->reference) }}" style="color:#1b5e20;font-weight:700;">Ver resumen / comprobante →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
