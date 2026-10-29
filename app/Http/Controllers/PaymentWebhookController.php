<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\CashReceipt;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    /**
     * Webhook (Confirmación asíncrona) desde ePayco
     */
    public function epaycoConfirmation(Request $request)
    {
        try {
            $p_cust_id_cliente = $request->input('x_cust_id_cliente');
            $p_key             = $request->input('x_p_key'); // Esto se debe verificar, usualmente ePayco envía los datos y tú firmas.
            $x_ref_payco       = $request->input('x_ref_payco');
            $x_transaction_id  = $request->input('x_transaction_id');
            $x_amount          = $request->input('x_amount');
            $x_currency_code   = $request->input('x_currency_code');
            $x_signature       = $request->input('x_signature');
            $x_cod_response    = (int) $request->input('x_cod_response'); // 1: Aceptada, 2: Rechazada, 3: Pendiente, 4: Fallida
            $x_description     = $request->input('x_description'); // Aquí enviamos "Pago de Saldo - Recibo #ID"
            $x_extra1          = $request->input('x_extra1'); // Si pasamos el ID del recibo aquí, es mejor. Pero usemos el name por ahora si no hay extra.

            // Buscar la pasarela de ePayco para verificar la firma
            $gateway = PaymentGateway::where('type', 'ePayco')->orWhere('name', 'ePayco')->first();
            
            if (!$gateway) {
                Log::error('ePayco Webhook: Pasarela no encontrada en la base de datos.');
                return response()->json(['error' => 'Gateway no configurada'], 404);
            }

            // Validar firma de seguridad
            // La firma en ePayco es: hash('sha256', cust_id_cliente . '^' . p_key . '^' . x_ref_payco . '^' . x_transaction_id . '^' . x_amount . '^' . x_currency_code)
            $p_key = $gateway->extra_key; // La llave P_KEY
            if (!$p_key) {
                // Si no configuró la p_key en la BD, saltamos la validación en desarrollo (no recomendado en prod)
                Log::warning('ePayco Webhook: P_KEY no configurada en la pasarela.');
            } else {
                $signature_local = hash('sha256', $p_cust_id_cliente . '^' . $p_key . '^' . $x_ref_payco . '^' . $x_transaction_id . '^' . $x_amount . '^' . $x_currency_code);
                if ($signature_local != $x_signature) {
                    Log::warning("ePayco Webhook: Firma inválida. Recibida: $x_signature | Calculada: $signature_local");
                    return response()->json(['error' => 'Firma inválida'], 401);
                }
            }

            // Extraer el ID del recibo desde la descripción si no usamos extra1 (Ej: "Pago de Saldo - Recibo #15")
            $receipt_id = null;
            if (preg_match('/Recibo #(\d+)/', $x_description, $matches)) {
                $receipt_id = $matches[1];
            }
            
            if (!$receipt_id) {
                Log::error("ePayco Webhook: No se pudo determinar el ID del recibo. Descripción: $x_description");
                return response()->json(['error' => 'ID de recibo no encontrado'], 404);
            }

            $receipt = CashReceipt::find($receipt_id);
            if (!$receipt) {
                Log::error("ePayco Webhook: Recibo #$receipt_id no existe.");
                return response()->json(['error' => 'Recibo no encontrado'], 404);
            }

            // Guardar transacción
            $transaction = Transaction::where('gateway_reference', $x_ref_payco)->first();
            if (!$transaction) {
                $transaction = new Transaction();
                $transaction->cash_receipt_id = $receipt->id;
                $transaction->payment_gateway_id = $gateway->id;
                $transaction->reference = 'EPAYCO-' . $x_ref_payco;
                $transaction->gateway_reference = $x_ref_payco;
                $transaction->amount = $x_amount;
                $transaction->currency = $x_currency_code;
                $transaction->payment_method = $request->input('x_franchise'); // Visa, mastercard, etc.
            }
            
            $transaction->gateway_response = json_encode($request->all());

            // Procesar estado
            if ($x_cod_response == 1) { // Aceptada
                $transaction->status = 'approved';
                // Si estaba pendiente y ahora está aceptada, descontamos saldo
                if ($receipt->balance > 0) {
                    $receipt->balance = $receipt->balance - $x_amount;
                    if ($receipt->balance < 0) {
                        $receipt->balance = 0;
                    }
                    $receipt->save();
                    Log::info("ePayco Webhook: Pago aprobado para recibo #$receipt_id por $x_amount");
                }
            } elseif ($x_cod_response == 2) { // Rechazada
                $transaction->status = 'rejected';
            } elseif ($x_cod_response == 3) { // Pendiente
                $transaction->status = 'pending';
            } elseif ($x_cod_response == 4) { // Fallida
                $transaction->status = 'failed';
            } else {
                $transaction->status = 'unknown';
            }

            $transaction->save();

            return response()->json(['success' => true, 'message' => 'Webhook procesado exitosamente']);

        } catch (\Exception $e) {
            Log::error('ePayco Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno procesando webhook'], 500);
        }
    }

    /**
     * Respuesta (Redirección al usuario)
     */
    public function epaycoResponse(Request $request)
    {
        // ePayco devuelve ref_payco por GET en la URL
        $ref_payco = $request->input('ref_payco');

        return view('theme.backoffice.pages.paymentgateway.response', compact('ref_payco'));
    }
}
