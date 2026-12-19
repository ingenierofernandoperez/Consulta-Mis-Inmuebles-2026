<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\CashReceipt;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Services\ColombiaPaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    /**
     * Webhook (Confirmación asíncrona) desde ePayco — soporta Payment y CashReceipt.
     */
    public function epaycoConfirmation(Request $request)
    {
        try {
            $p_cust_id_cliente = (string) $request->input('x_cust_id_cliente', '');
            $x_ref_payco       = (string) $request->input('x_ref_payco', '');
            $x_transaction_id  = (string) $request->input('x_transaction_id', '');
            $x_amount          = (string) $request->input('x_amount', '');
            $x_currency_code   = (string) $request->input('x_currency_code', 'COP');
            $x_signature       = (string) $request->input('x_signature', '');
            $x_cod_response    = (int) $request->input('x_cod_response', 0);
            $x_description     = (string) $request->input('x_description', '');
            $x_extra1          = $request->input('x_extra1');
            $x_extra3          = $request->input('x_extra3');
            $x_id_invoice      = $request->input('x_id_invoice');
            $x_franchise       = (string) $request->input('x_franchise', 'ePayco');

            $gateway = PaymentGateway::where('code', 'epayco')
                ->orWhere('type', 'ePayco')
                ->orWhere('name', 'LIKE', '%ePayco%')
                ->first();

            if (!$gateway) {
                Log::error('ePayco Webhook: Pasarela no encontrada.');
                return response()->json(['error' => 'Gateway no configurada'], 404);
            }

            $p_key = trim((string) $gateway->extra_key);
            if ($p_key !== '' && $x_signature !== '') {
                $signature_local = hash('sha256', $p_cust_id_cliente . '^' . $p_key . '^' . $x_ref_payco . '^' . $x_transaction_id . '^' . $x_amount . '^' . $x_currency_code);
                if (!hash_equals($signature_local, $x_signature)) {
                    Log::warning("ePayco Webhook: Firma inválida. Ref: {$x_ref_payco}");
                    return response()->json(['error' => 'Firma inválida'], 401);
                }
            }

            $statusMap = [1 => 'approved', 2 => 'rejected', 3 => 'pending', 4 => 'rejected', 6 => 'cancelled'];
            $normalizedStatus = $statusMap[$x_cod_response] ?? 'pending';

            // 1) Intentar actualizar Payment público si existe
            $payment = null;
            if (!empty($x_extra1) && is_numeric($x_extra1)) {
                $payment = Payment::find((int) $x_extra1);
            }
            if (!$payment && !empty($x_extra3)) {
                $payment = Payment::where('reference', $x_extra3)->first();
            }
            if (!$payment && !empty($x_id_invoice)) {
                $payment = Payment::where('reference', $x_id_invoice)->first();
            }
            if ($payment) {
                ColombiaPaymentGatewayService::applyGatewayStatus(
                    $payment,
                    $normalizedStatus,
                    $x_ref_payco ?: $x_transaction_id,
                    $x_franchise,
                    $request->all()
                );
                return response()->json(['success' => true, 'message' => 'Pago ePayco actualizado', 'status' => $normalizedStatus]);
            }

            // 2) Flujo de Recibo de Caja (CashReceipt + Transaction)
            $receipt_id = null;
            if (preg_match('/Recibo #(\d+)/', $x_description, $matches)) {
                $receipt_id = (int) $matches[1];
            }
            if ($receipt_id) {
                $receipt = CashReceipt::find($receipt_id);
                if ($receipt) {
                    $transaction = Transaction::where('gateway_reference', $x_ref_payco)->first();
                    if (!$transaction) {
                        $transaction = new Transaction();
                        $transaction->cash_receipt_id = $receipt->id;
                        $transaction->payment_gateway_id = $gateway->id;
                        $transaction->reference = 'EPAYCO-' . $x_ref_payco;
                        $transaction->gateway_reference = $x_ref_payco;
                        $transaction->amount = (float) $x_amount;
                        $transaction->currency = $x_currency_code ?: 'COP';
                        $transaction->payment_method = $x_franchise;
                    }
                    $wasApproved = $transaction->status === 'approved';
                    $transaction->gateway_response = json_encode($request->all());
                    $transaction->status = $normalizedStatus;
                    $transaction->save();

                    if ($normalizedStatus === 'approved' && !$wasApproved && $receipt->balance > 0) {
                        $receipt->balance = max(0, (float) $receipt->balance - (float) $x_amount);
                        $receipt->save();
                    }
                    return response()->json(['success' => true, 'message' => 'Webhook Recibo ePayco procesado']);
                }
            }

            return response()->json(['success' => false, 'message' => 'Referencia no encontrada'], 404);
        } catch (\Throwable $e) {
            Log::error('ePayco Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno procesando webhook'], 500);
        }
    }

    /**
     * Webhook oficial de Wompi (Bancolombia).
     */
    public function wompiWebhook(Request $request)
    {
        try {
            $payload = $request->all();
            $tx = data_get($payload, 'data.transaction', []);
            if (empty($tx) || empty($tx['reference'])) {
                return response()->json(['error' => 'Payload inválido'], 400);
            }

            $gateway = PaymentGateway::where('code', 'wompi')
                ->orWhere('type', 'Wompi')
                ->orWhere('name', 'LIKE', '%Wompi%')
                ->first();

            // Validar checksum de eventos si events_secret está configurado
            $eventsSecret = trim((string) optional($gateway)->events_secret);
            $receivedChecksum = (string) data_get($payload, 'signature.checksum', '');
            $properties = data_get($payload, 'signature.properties', []);
            $timestamp = (string) ($payload['timestamp'] ?? '');

            if ($eventsSecret !== '' && $receivedChecksum !== '' && is_array($properties) && !empty($properties)) {
                $concat = '';
                foreach ($properties as $prop) {
                    $concat .= (string) data_get($payload['data'] ?? [], $prop, '');
                }
                $concat .= $timestamp . $eventsSecret;
                $expectedChecksum = hash('sha256', $concat);
                if (!hash_equals(strtolower($expectedChecksum), strtolower($receivedChecksum))) {
                    Log::warning('Wompi Webhook: Checksum inválido para ref ' . $tx['reference']);
                    return response()->json(['error' => 'Firma inválida'], 401);
                }
            }

            $wompiStatus = strtoupper((string) ($tx['status'] ?? 'PENDING'));
            $map = [
                'APPROVED' => 'approved',
                'DECLINED' => 'rejected',
                'ERROR' => 'rejected',
                'VOIDED' => 'cancelled',
                'PENDING' => 'pending',
            ];
            $normalized = $map[$wompiStatus] ?? 'pending';

            $payment = Payment::where('reference', $tx['reference'])->first();
            if ($payment) {
                ColombiaPaymentGatewayService::applyGatewayStatus(
                    $payment,
                    $normalized,
                    (string) ($tx['id'] ?? ''),
                    (string) ($tx['payment_method_type'] ?? 'Wompi'),
                    $payload
                );
                return response()->json(['success' => true, 'status' => $normalized]);
            }

            // Soporte para referencias de CashReceipt: RECIBO-{id}-{ts}
            if (preg_match('/^RECIBO-(\d+)/i', (string) $tx['reference'], $m)) {
                $receipt = CashReceipt::find((int) $m[1]);
                if ($receipt && $normalized === 'approved' && $receipt->balance > 0) {
                    $amountCop = ((float) ($tx['amount_in_cents'] ?? 0)) / 100;
                    $receipt->balance = max(0, (float) $receipt->balance - $amountCop);
                    $receipt->save();
                    return response()->json(['success' => true, 'receipt_updated' => true]);
                }
            }

            return response()->json(['success' => false, 'message' => 'Referencia no encontrada'], 404);
        } catch (\Throwable $e) {
            Log::error('Wompi Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno'], 500);
        }
    }

    /**
     * Webhook de confirmación de PayU Latam Colombia.
     */
    public function payuConfirmation(Request $request)
    {
        try {
            $reference = (string) $request->input('reference_sale', $request->input('referenceCode', ''));
            $statePol = (string) $request->input('state_pol', '');
            $merchantId = (string) $request->input('merchant_id', '');
            $value = (string) $request->input('value', '');
            $currency = (string) $request->input('currency', 'COP');
            $sign = (string) $request->input('sign', '');
            $txId = (string) $request->input('transaction_id', $request->input('reference_pol', ''));
            $method = (string) $request->input('payment_method_name', 'PayU');

            $gateway = PaymentGateway::where('code', 'payu')->orWhere('type', 'PayU')->first();
            $apiKey = trim((string) optional($gateway)->private_key);

            if ($apiKey !== '' && $sign !== '' && $value !== '') {
                $formattedVal = (fmod((float) $value, 1.0) == 0.0)
                    ? number_format((float) $value, 1, '.', '')
                    : rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                $expectedSign = md5("{$apiKey}~{$merchantId}~{$reference}~{$formattedVal}~{$currency}~{$statePol}");
                if (!hash_equals(strtolower($expectedSign), strtolower($sign))) {
                    Log::warning("PayU Webhook: Firma inválida para ref {$reference}");
                    return response()->json(['error' => 'Firma inválida'], 401);
                }
            }

            $map = ['4' => 'approved', '6' => 'rejected', '5' => 'cancelled', '7' => 'pending'];
            $normalized = $map[$statePol] ?? 'pending';

            $payment = Payment::where('reference', $reference)->first();
            if (!$payment && $request->filled('extra1')) {
                $payment = Payment::find((int) $request->input('extra1'));
            }
            if ($payment) {
                ColombiaPaymentGatewayService::applyGatewayStatus($payment, $normalized, $txId, $method, $request->all());
                return response()->json(['success' => true, 'status' => $normalized]);
            }

            return response()->json(['success' => false, 'message' => 'Pago no encontrado'], 404);
        } catch (\Throwable $e) {
            Log::error('PayU Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno'], 500);
        }
    }

    /**
     * Webhook oficial de Bold.co.
     */
    public function boldWebhook(Request $request)
    {
        try {
            $rawBody = $request->getContent();
            $payload = $request->all();
            $gateway = PaymentGateway::where('code', 'bold')->orWhere('type', 'Bold')->first();

            $secret = trim((string) optional($gateway)->events_secret);
            $sigHeader = (string) $request->header('x-bold-signature', '');
            if ($secret !== '' && $sigHeader !== '') {
                $expected = hash_hmac('sha256', base64_encode($rawBody), $secret);
                if (!hash_equals(strtolower($expected), strtolower($sigHeader))) {
                    Log::warning('Bold Webhook: Firma inválida.');
                    return response()->json(['error' => 'Firma inválida'], 401);
                }
            }

            $eventType = strtoupper((string) ($payload['type'] ?? ''));
            $orderId = (string) data_get($payload, 'data.metadata.reference', data_get($payload, 'data.order_id', ''));
            $boldId = (string) data_get($payload, 'data.payment_id', data_get($payload, 'id', ''));
            $method = (string) data_get($payload, 'data.payment_method', 'Bold');

            $map = [
                'SALE_APPROVED' => 'approved',
                'SALE_REJECTED' => 'rejected',
                'VOID_APPROVED' => 'cancelled',
            ];
            $normalized = $map[$eventType] ?? 'pending';

            $payment = $orderId ? Payment::where('reference', $orderId)->first() : null;
            if ($payment) {
                ColombiaPaymentGatewayService::applyGatewayStatus($payment, $normalized, $boldId, $method, $payload);
                return response()->json(['success' => true, 'status' => $normalized]);
            }

            return response()->json(['success' => false, 'message' => 'Orden no encontrada'], 404);
        } catch (\Throwable $e) {
            Log::error('Bold Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno'], 500);
        }
    }

    /**
     * Webhook de Mercado Pago Colombia.
     */
    public function mercadopagoWebhook(Request $request)
    {
        try {
            $paymentId = (string) ($request->input('data.id') ?: $request->input('id', ''));
            $gateway = PaymentGateway::where('code', 'mercadopago')->orWhere('type', 'MercadoPago')->first();
            $token = trim((string) optional($gateway)->private_key);

            if ($paymentId && $token !== '') {
                $resp = \Illuminate\Support\Facades\Http::withToken($token)
                    ->timeout(12)
                    ->get('https://api.mercadopago.com/v1/payments/' . urlencode($paymentId));

                if ($resp->successful()) {
                    $mp = $resp->json();
                    $ref = (string) ($mp['external_reference'] ?? '');
                    $mpStatus = strtolower((string) ($mp['status'] ?? 'pending'));
                    $map = [
                        'approved' => 'approved',
                        'rejected' => 'rejected',
                        'cancelled' => 'cancelled',
                        'refunded' => 'cancelled',
                        'in_process' => 'in_review',
                        'pending' => 'pending',
                    ];
                    $normalized = $map[$mpStatus] ?? 'pending';
                    $payment = $ref ? Payment::where('reference', $ref)->first() : null;
                    if ($payment) {
                        ColombiaPaymentGatewayService::applyGatewayStatus(
                            $payment,
                            $normalized,
                            $paymentId,
                            (string) ($mp['payment_method_id'] ?? 'MercadoPago'),
                            $mp
                        );
                        return response()->json(['success' => true, 'status' => $normalized]);
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Evento recibido']);
        } catch (\Throwable $e) {
            Log::error('MercadoPago Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno'], 500);
        }
    }

    /**
     * Página pública de respuesta al retornar el cliente desde cualquier pasarela colombiana.
     */
    public function gatewayResponse(Request $request, string $provider)
    {
        $provider = strtolower(trim($provider));
        $reference = (string) ($request->input('ref')
            ?: $request->input('referenceCode')
            ?: $request->input('external_reference')
            ?: $request->input('bold-order-id')
            ?: '');

        $payment = $reference ? Payment::with(['gateway', 'property'])->where('reference', $reference)->first() : null;
        $gateway = optional($payment)->gateway ?: PaymentGateway::where('code', $provider)->first();

        // Sincronizar estado inmediato según parámetros de retorno de cada pasarela
        if ($payment && $provider === 'wompi' && $request->filled('id') && $gateway) {
            $tx = ColombiaPaymentGatewayService::fetchWompiTransaction((string) $request->input('id'), $gateway);
            if ($tx) {
                $wMap = ['APPROVED' => 'approved', 'DECLINED' => 'rejected', 'ERROR' => 'rejected', 'VOIDED' => 'cancelled', 'PENDING' => 'pending'];
                $st = $wMap[strtoupper((string) ($tx['status'] ?? 'PENDING'))] ?? 'pending';
                ColombiaPaymentGatewayService::applyGatewayStatus($payment, $st, (string) ($tx['id'] ?? ''), (string) ($tx['payment_method_type'] ?? 'Wompi'), $tx);
            }
        } elseif ($payment && $provider === 'payu' && $request->filled('transactionState')) {
            $pMap = ['4' => 'approved', '6' => 'rejected', '7' => 'pending', '104' => 'rejected'];
            $st = $pMap[(string) $request->input('transactionState')] ?? $payment->status;
            ColombiaPaymentGatewayService::applyGatewayStatus($payment, $st, (string) $request->input('reference_pol', ''), (string) $request->input('lapPaymentMethod', 'PayU'), $request->all());
        } elseif ($payment && $provider === 'bold' && $request->filled('bold-tx-status')) {
            $bMap = ['approved' => 'approved', 'rejected' => 'rejected', 'processing' => 'pending'];
            $st = $bMap[strtolower((string) $request->input('bold-tx-status'))] ?? $payment->status;
            ColombiaPaymentGatewayService::applyGatewayStatus($payment, $st, (string) $request->input('bold-order-id', ''), 'Bold', $request->all());
        } elseif ($payment && $provider === 'mercadopago' && ($request->filled('collection_status') || $request->filled('status'))) {
            $rawSt = strtolower((string) ($request->input('collection_status') ?: $request->input('status')));
            $mMap = ['approved' => 'approved', 'rejected' => 'rejected', 'failure' => 'rejected', 'pending' => 'pending', 'in_process' => 'in_review'];
            $st = $mMap[$rawSt] ?? $payment->status;
            ColombiaPaymentGatewayService::applyGatewayStatus($payment, $st, (string) $request->input('payment_id', ''), 'MercadoPago', $request->all());
        } elseif ($payment && $provider === 'epayco' && $request->filled('ref_payco')) {
            $payment->gateway_reference = (string) $request->input('ref_payco');
            $payment->save();
        }

        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $providerMeta = ColombiaPaymentGatewayService::providerMeta($provider);
        $externalRef = $request->input('ref_payco') ?: $request->input('id') ?: $request->input('reference_pol') ?: $request->input('payment_id');

        return view('theme.frontoffice.pages.pagos.response', compact('payment', 'cmi', 'provider', 'providerMeta', 'externalRef'));
    }

    /**
     * Consulta pública del comprobante por código de referencia CMI-...
     */
    public function publicReceipt(string $reference)
    {
        $payment = Payment::with(['gateway', 'property'])->where('reference', $reference)->firstOrFail();
        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $provider = $payment->gateway_code ?: optional($payment->gateway)->resolvedCode() ?: 'transferencia';
        $providerMeta = ColombiaPaymentGatewayService::providerMeta($provider);
        $externalRef = $payment->gateway_reference;

        return view('theme.frontoffice.pages.pagos.response', compact('payment', 'cmi', 'provider', 'providerMeta', 'externalRef'));
    }

    /**
     * Compatibilidad con la ruta heredada /epayco/response
     */
    public function epaycoResponse(Request $request)
    {
        if ($request->filled('ref')) {
            return $this->gatewayResponse($request, 'epayco');
        }
        $ref_payco = $request->input('ref_payco');
        return view('theme.backoffice.pages.paymentgateway.response', compact('ref_payco'));
    }
}
