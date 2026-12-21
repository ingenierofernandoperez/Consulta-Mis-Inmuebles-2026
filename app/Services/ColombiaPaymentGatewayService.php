<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Payment;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ColombiaPaymentGatewayService
{
    /**
     * Catálogo oficial de pasarelas y medios de recaudo líderes en Colombia.
     */
    public static function catalog(): array
    {
        return [
            'wompi' => [
                'code' => 'wompi',
                'name' => 'Wompi (Bancolombia)',
                'type' => 'Wompi',
                'category' => 'online',
                'badge' => 'PSE · Tarjetas · Nequi · Bancolombia',
                'color' => '#1e1b4b',
                'accent' => '#00c389',
                'icon' => 'fa-bolt',
                'material_icon' => 'flash_on',
                'methods' => ['PSE', 'Visa / Mastercard', 'Nequi', 'Botón Bancolombia', 'Daviplata', 'PCOL'],
                'commission_note' => 'Aprobación en línea inmediata',
                'description' => 'Pasarela oficial del Grupo Bancolombia. Permite pagos con PSE, tarjetas crédito/débito, Nequi, Botón Bancolombia y Daviplata.',
                'instructions' => 'Serás redirigido al checkout oficial encriptado de Wompi Bancolombia para completar tu pago en pesos colombianos (COP).',
                'fields' => [
                    'public_key' => ['label' => 'Llave Pública (pub_test_ / pub_prod_)', 'required' => true, 'hint' => 'Obtenida en comercios.wompi.co > Desarrolladores'],
                    'private_key' => ['label' => 'Llave Privada (prv_test_ / prv_prod_)', 'required' => false, 'hint' => 'Usada para consultas API de estado'],
                    'integrity_secret' => ['label' => 'Secreto de Integridad (test_integrity_ / prod_integrity_)', 'required' => true, 'hint' => 'Obligatorio para firmar el monto en Wompi'],
                    'events_secret' => ['label' => 'Secreto de Eventos / Webhook (test_events_ / prod_events_)', 'required' => false, 'hint' => 'Valida la firma de confirmación automática'],
                    'payment_url' => ['label' => 'Link de Pago Wompi Directo (Opcional)', 'required' => false, 'hint' => 'Solo si deseas redirigir a un enlace fijo de Wompi'],
                ],
                'display_order' => 1,
                'default_active' => 'No',
            ],
            'epayco' => [
                'code' => 'epayco',
                'name' => 'ePayco (Davivienda)',
                'type' => 'ePayco',
                'category' => 'online',
                'badge' => 'PSE · Tarjetas · Daviplata · Efecty',
                'color' => '#0f172a',
                'accent' => '#f97316',
                'icon' => 'fa-credit-card',
                'material_icon' => 'credit_card',
                'methods' => ['PSE', 'Visa / Mastercard / Amex', 'Daviplata', 'Efecty', 'Baloto', 'Gana'],
                'commission_note' => 'Checkout en ventana segura',
                'description' => 'Pasarela colombiana respaldada por Davivienda con soporte para PSE, tarjetas, Daviplata y convenios en efectivo (Efecty, Baloto, Su Red).',
                'instructions' => 'Se abrirá la ventana segura de ePayco para pagar con PSE, tarjeta o generar tu pin de pago en efectivo.',
                'fields' => [
                    'public_key' => ['label' => 'PUBLIC_KEY de ePayco', 'required' => true, 'hint' => 'Dashboard ePayco > Integraciones > Llaves API'],
                    'private_key' => ['label' => 'PRIVATE_KEY de ePayco', 'required' => false, 'hint' => 'Opcional para integraciones API avanzadas'],
                    'merchant_id' => ['label' => 'P_CUST_ID_CLIENTE', 'required' => true, 'hint' => 'ID numérico de comercio en ePayco'],
                    'extra_key' => ['label' => 'P_KEY (Firma de confirmación)', 'required' => true, 'hint' => 'Llave secreta para verificar la firma del webhook'],
                ],
                'display_order' => 2,
                'default_active' => 'No',
            ],
            'payu' => [
                'code' => 'payu',
                'name' => 'PayU Latam Colombia',
                'type' => 'PayU',
                'category' => 'online',
                'badge' => 'PSE · Tarjetas · Efecty · Codensa',
                'color' => '#14532d',
                'accent' => '#84cc16',
                'icon' => 'fa-shield',
                'material_icon' => 'verified_user',
                'methods' => ['PSE', 'Visa / Mastercard / Diners', 'Efecty', 'Su Red', 'Tarjeta Codensa'],
                'commission_note' => 'WebCheckout certificado PCI-DSS',
                'description' => 'Una de las pasarelas de mayor cobertura en Colombia con pagos PSE, tarjetas de crédito, Codensa y redes de recaudo en efectivo.',
                'instructions' => 'Serás dirigido al WebCheckout seguro de PayU Colombia con firma criptográfica del monto.',
                'fields' => [
                    'merchant_id' => ['label' => 'Merchant ID (ID de Comercio)', 'required' => true, 'hint' => 'Módulo PayU > Configuración técnica'],
                    'account_id' => ['label' => 'Account ID (ID de Cuenta Colombia)', 'required' => true, 'hint' => 'Ej: 512321 (Sandbox) o tu ID productivo COP'],
                    'private_key' => ['label' => 'API Key (Para firma MD5)', 'required' => true, 'hint' => 'Llave API para firmar WebCheckout y confirmación'],
                    'public_key' => ['label' => 'API Login (Opcional)', 'required' => false, 'hint' => 'Solo si usas consultas API adicionales'],
                ],
                'display_order' => 3,
                'default_active' => 'No',
            ],
            'bold' => [
                'code' => 'bold',
                'name' => 'Bold.co (Pagos Online)',
                'type' => 'Bold',
                'category' => 'online',
                'badge' => 'PSE · Tarjetas · Nequi · Bancolombia',
                'color' => '#1e3a8a',
                'accent' => '#ef4444',
                'icon' => 'fa-rocket',
                'material_icon' => 'flight_takeoff',
                'methods' => ['PSE', 'Tarjetas', 'Nequi', 'Botón Bancolombia'],
                'commission_note' => 'Rápido y optimizado para móvil',
                'description' => 'Botón de pagos y links en línea de Bold Colombia con acreditación ágil y soporte completo para PSE, tarjetas y Nequi.',
                'instructions' => 'Completa tu pago en segundos a través del botón seguro de Bold.co.',
                'fields' => [
                    'public_key' => ['label' => 'Llave de Identidad (API Key Bold)', 'required' => true, 'hint' => 'Panel Bold > Integraciones > Botón de pagos'],
                    'integrity_secret' => ['label' => 'Llave Secreta de Integridad Bold', 'required' => true, 'hint' => 'Firma SHA-256 para validar el monto'],
                    'events_secret' => ['label' => 'Secreto de Webhook Bold', 'required' => false, 'hint' => 'Firma HMAC para notificaciones automáticas'],
                    'payment_url' => ['label' => 'Link de Pago Bold Directo (Opcional)', 'required' => false, 'hint' => 'Alternativa directa si usas Link de Pago Bold'],
                ],
                'display_order' => 4,
                'default_active' => 'No',
            ],
            'mercadopago' => [
                'code' => 'mercadopago',
                'name' => 'Mercado Pago Colombia',
                'type' => 'MercadoPago',
                'category' => 'online',
                'badge' => 'PSE · Tarjetas · Efecty · Cuotas',
                'color' => '#0284c7',
                'accent' => '#38bdf8',
                'icon' => 'fa-handshake-o',
                'material_icon' => 'account_balance_wallet',
                'methods' => ['PSE', 'Tarjetas hasta 36 cuotas', 'Efecty', 'Dinero en Mercado Pago'],
                'commission_note' => 'Checkout Pro protegido',
                'description' => 'Checkout Pro de Mercado Pago Colombia con pago por PSE, tarjetas con cuotas y Efecty.',
                'instructions' => 'Te redirigiremos al Checkout Pro de Mercado Pago para pagar con tu medio preferido.',
                'fields' => [
                    'public_key' => ['label' => 'Public Key (TEST-... / APP_USR-...)', 'required' => false, 'hint' => 'Panel Mercado Pago > Tus integraciones'],
                    'private_key' => ['label' => 'Access Token (TEST-... / APP_USR-...)', 'required' => true, 'hint' => 'Necesario para crear la preferencia Checkout Pro'],
                    'payment_url' => ['label' => 'Link de Pago Mercado Pago (Opcional)', 'required' => false, 'hint' => 'Alternativa si prefieres enlace fijo'],
                ],
                'display_order' => 5,
                'default_active' => 'No',
            ],
            'transferencia' => [
                'code' => 'transferencia',
                'name' => 'Transferencia Bancaria / Consignación',
                'type' => 'Transferencia',
                'category' => 'manual',
                'badge' => 'Bancolombia · PSE · Sin Recargo',
                'color' => '#14532d',
                'accent' => '#6eb04f',
                'icon' => 'fa-university',
                'material_icon' => 'account_balance',
                'methods' => ['Transferencia Bancaria', 'Corresponsal Bancario', 'Consignación'],
                'commission_note' => '0% comisión · Adjunta tu comprobante',
                'description' => 'Realiza transferencia directa a la cuenta empresarial de Consulta Mis Inmuebles S.A.S. y adjunta tu soporte para verificación ágil.',
                'instructions' => 'Transfiere el valor exacto a nuestra cuenta empresarial, guarda el comprobante y adjúntalo aquí o compártelo por WhatsApp (+57 320 305 2255).',
                'fields' => [
                    'bank_name' => ['label' => 'Entidad Bancaria', 'required' => true, 'hint' => 'Ej: Bancolombia / Davivienda / Banco de Bogotá'],
                    'account_type' => ['label' => 'Tipo de Cuenta', 'required' => true, 'hint' => 'Ej: Cuenta de Ahorros / Cuenta Corriente'],
                    'account_id' => ['label' => 'Número de Cuenta', 'required' => true, 'hint' => 'Número oficial donde se reciben los pagos'],
                    'account_holder' => ['label' => 'Titular y NIT', 'required' => true, 'hint' => 'Ej: Consulta Mis Inmuebles S.A.S. — NIT 901.575.056-8'],
                    'payment_url' => ['label' => 'Enlace Sucursal / PSE del Banco (Opcional)', 'required' => false, 'hint' => 'URL directa si tu banco ofrece portal de pagos'],
                ],
                'display_order' => 6,
                'default_active' => 'Si',
            ],
            'nequi' => [
                'code' => 'nequi',
                'name' => 'Nequi / Llave Bre-B',
                'type' => 'Nequi',
                'category' => 'manual',
                'badge' => 'Inmediato · 0% Comisión · Bre-B',
                'color' => '#3b0764',
                'accent' => '#ec4899',
                'icon' => 'fa-mobile',
                'material_icon' => 'smartphone',
                'methods' => ['Nequi', 'Llave Bre-B', 'QR Bancolombia'],
                'commission_note' => 'Transferencia inmediata sin recargo',
                'description' => 'Paga al instante desde tu app Nequi o cualquier banco en Colombia usando nuestra línea o Llave Bre-B y adjunta el comprobante.',
                'instructions' => 'Envía el valor desde tu app Nequi o por Bre-B, copia el número de referencia y sube la captura del comprobante.',
                'fields' => [
                    'bank_name' => ['label' => 'Plataforma', 'required' => true, 'hint' => 'Nequi / Bre-B'],
                    'account_type' => ['label' => 'Tipo de Llave / Cuenta', 'required' => true, 'hint' => 'Celular Nequi / Llave Bre-B'],
                    'account_id' => ['label' => 'Número Nequi o Llave Bre-B', 'required' => true, 'hint' => 'Ej: 3203052255'],
                    'account_holder' => ['label' => 'Titular Registrado', 'required' => true, 'hint' => 'Consulta Mis Inmuebles S.A.S.'],
                ],
                'display_order' => 7,
                'default_active' => 'Si',
            ],
            'daviplata' => [
                'code' => 'daviplata',
                'name' => 'Daviplata / Transfiya',
                'type' => 'Daviplata',
                'category' => 'manual',
                'badge' => 'Daviplata · Transfiya · Inmediato',
                'color' => '#991b1b',
                'accent' => '#ef4444',
                'icon' => 'fa-exchange',
                'material_icon' => 'swap_horiz',
                'methods' => ['Daviplata', 'Transfiya', 'Llave Bre-B'],
                'commission_note' => 'Sin comisión · Verificación ágil',
                'description' => 'Recaudo directo mediante Daviplata o transferencia inmediata Transfiya con soporte de comprobante digital.',
                'instructions' => 'Realiza el envío por Daviplata o Transfiya y adjunta la captura de pantalla del movimiento.',
                'fields' => [
                    'bank_name' => ['label' => 'Plataforma', 'required' => true, 'hint' => 'Daviplata / Transfiya'],
                    'account_type' => ['label' => 'Tipo de Canal', 'required' => true, 'hint' => 'Celular Daviplata / Transfiya'],
                    'account_id' => ['label' => 'Número Daviplata', 'required' => true, 'hint' => 'Ej: 3203052255'],
                    'account_holder' => ['label' => 'Titular Registrado', 'required' => true, 'hint' => 'Consulta Mis Inmuebles S.A.S.'],
                ],
                'display_order' => 8,
                'default_active' => 'No',
            ],
        ];
    }

    public static function providerMeta(string $code): array
    {
        $catalog = self::catalog();
        $code = strtolower(trim($code));
        return $catalog[$code] ?? $catalog['transferencia'];
    }

    /**
     * Garantiza de forma idempotente las columnas extendidas en payment_gateways y payments
     * para evitar errores en producción si aún no se ejecutó php artisan migrate --force.
     */
    public static function ensureSchemaReady(): void
    {
        try {
            if (Schema::hasTable('payment_gateways') && !Schema::hasColumn('payment_gateways', 'code')) {
                Schema::table('payment_gateways', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!Schema::hasColumn('payment_gateways', 'code')) $table->string('code', 50)->nullable()->index();
                    if (!Schema::hasColumn('payment_gateways', 'merchant_id')) $table->string('merchant_id')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'account_id')) $table->string('account_id')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'integrity_secret')) $table->string('integrity_secret')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'events_secret')) $table->string('events_secret')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'payment_url')) $table->string('payment_url', 500)->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'bank_name')) $table->string('bank_name')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'account_type')) $table->string('account_type')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'account_holder')) $table->string('account_holder')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'supported_methods')) $table->text('supported_methods')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'commission_note')) $table->string('commission_note')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'instructions')) $table->text('instructions')->nullable();
                    if (!Schema::hasColumn('payment_gateways', 'display_order')) $table->integer('display_order')->default(10);
                });
            }

            if (Schema::hasTable('payments') && !Schema::hasColumn('payments', 'reference')) {
                Schema::table('payments', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!Schema::hasColumn('payments', 'reference')) $table->string('reference', 80)->nullable()->index();
                    if (!Schema::hasColumn('payments', 'payment_gateway_id')) $table->unsignedBigInteger('payment_gateway_id')->nullable()->index();
                    if (!Schema::hasColumn('payments', 'cash_receipt_id')) $table->unsignedBigInteger('cash_receipt_id')->nullable()->index();
                    if (!Schema::hasColumn('payments', 'gateway_code')) $table->string('gateway_code', 50)->nullable();
                    if (!Schema::hasColumn('payments', 'gateway_reference')) $table->string('gateway_reference', 120)->nullable()->index();
                    if (!Schema::hasColumn('payments', 'payment_method')) $table->string('payment_method', 80)->nullable();
                    if (!Schema::hasColumn('payments', 'currency')) $table->string('currency', 10)->default('COP');
                    if (!Schema::hasColumn('payments', 'receipt_file')) $table->string('receipt_file', 255)->nullable();
                    if (!Schema::hasColumn('payments', 'gateway_payload')) $table->longText('gateway_payload')->nullable();
                    if (!Schema::hasColumn('payments', 'paid_at')) $table->timestamp('paid_at')->nullable();
                    if (!Schema::hasColumn('payments', 'ip_address')) $table->string('ip_address', 45)->nullable();
                    if (!Schema::hasColumn('payments', 'deleted_at')) $table->softDeletes();
                });
            }
        } catch (\Throwable $e) {
            Log::warning('ColombiaPaymentGatewayService::ensureSchemaReady warning: ' . $e->getMessage());
        }
    }

    /**
     * Crea en la BD las 8 pasarelas estándar de Colombia que aún no existan.
     * Devuelve ['created' => int, 'total' => int].
     */
    public static function seedColombiaDefaults(bool $force = false): array
    {
        self::ensureSchemaReady();

        if (!Schema::hasTable('payment_gateways')) {
            return ['created' => 0, 'total' => 0];
        }

        $existingCount = PaymentGateway::withTrashed()->count();
        if (!$force && $existingCount > 0) {
            return ['created' => 0, 'total' => $existingCount];
        }

        $agency = null;
        try {
            $agency = Agency::where('active', 'Si')
                ->orWhere('id', 1)
                ->first();
        } catch (\Throwable $e) {
            $agency = null;
        }

        $agencyHolder = (optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.')
            . ' — NIT ' . (optional($agency)->nit ?: '901.575.056-8');
        $agencyBank = ($agency && method_exists($agency, 'bank') && optional($agency->bank)->name)
            ? $agency->bank->name
            : 'Bancolombia';
        $agencyAccountType = ($agency && method_exists($agency, 'type_account_bank') && optional($agency->type_account_bank)->name)
            ? $agency->type_account_bank->name
            : 'Cuenta de Ahorros';
        $agencyAccountNum = optional($agency)->account_number ?: 'Solicitar número de cuenta en WhatsApp +57 320 305 2255';
        $agencyPhone = preg_replace('/\D+/', '', (string) (optional($agency)->movil ?: '3203052255')) ?: '3203052255';

        $hasEnhancedCols = Schema::hasColumn('payment_gateways', 'code');
        $created = 0;

        foreach (self::catalog() as $code => $item) {
            $exists = PaymentGateway::withTrashed()->where(function ($q) use ($code, $item, $hasEnhancedCols) {
                if ($hasEnhancedCols) {
                    $q->where('code', $code)->orWhere('type', $item['type']);
                } else {
                    $q->where('type', $item['type'])->orWhere('name', $item['name']);
                }
            })->first();

            if ($exists) {
                if ($hasEnhancedCols && empty($exists->code)) {
                    $exists->code = $code;
                    $exists->display_order = $item['display_order'];
                    $exists->supported_methods = json_encode($item['methods'], JSON_UNESCAPED_UNICODE);
                    $exists->commission_note = $exists->commission_note ?: $item['commission_note'];
                    $exists->instructions = $exists->instructions ?: $item['instructions'];
                    $exists->save();
                }
                continue;
            }

            $payload = [
                'name' => $item['name'],
                'type' => $item['type'],
                'test_mode' => $item['category'] === 'online' ? 'Si' : 'No',
                'active' => $item['default_active'],
                'description' => $item['description'],
            ];

            if ($hasEnhancedCols) {
                $payload['code'] = $code;
                $payload['supported_methods'] = json_encode($item['methods'], JSON_UNESCAPED_UNICODE);
                $payload['commission_note'] = $item['commission_note'];
                $payload['instructions'] = $item['instructions'];
                $payload['display_order'] = $item['display_order'];

                if ($code === 'transferencia') {
                    $payload['bank_name'] = $agencyBank;
                    $payload['account_type'] = $agencyAccountType;
                    $payload['account_id'] = $agencyAccountNum;
                    $payload['account_holder'] = $agencyHolder;
                } elseif ($code === 'nequi') {
                    $payload['bank_name'] = 'Nequi / Bre-B';
                    $payload['account_type'] = 'Celular Nequi / Llave Bre-B';
                    $payload['account_id'] = $agencyPhone;
                    $payload['account_holder'] = $agencyHolder;
                } elseif ($code === 'daviplata') {
                    $payload['bank_name'] = 'Daviplata / Transfiya';
                    $payload['account_type'] = 'Celular Daviplata';
                    $payload['account_id'] = $agencyPhone;
                    $payload['account_holder'] = $agencyHolder;
                }
            }

            PaymentGateway::create($payload);
            $created++;
        }

        return [
            'created' => $created,
            'total' => PaymentGateway::withTrashed()->count(),
        ];
    }

    /**
     * Indica si la pasarela tiene las credenciales o datos mínimos para procesar un cobro real.
     */
    public static function readinessDetails(PaymentGateway $gateway): array
    {
        $code = $gateway->resolvedCode();
        $missing = [];

        if ($code === 'wompi') {
            if (empty($gateway->payment_url)) {
                if (empty($gateway->public_key)) $missing[] = 'Llave Pública Wompi';
                if (empty($gateway->integrity_secret)) $missing[] = 'Secreto de Integridad';
            }
        } elseif ($code === 'epayco') {
            if (empty($gateway->public_key)) $missing[] = 'PUBLIC_KEY ePayco';
        } elseif ($code === 'payu') {
            if (empty($gateway->merchant_id)) $missing[] = 'Merchant ID';
            if (empty($gateway->account_id)) $missing[] = 'Account ID';
            if (empty($gateway->private_key)) $missing[] = 'API Key';
        } elseif ($code === 'bold') {
            if (empty($gateway->payment_url)) {
                if (empty($gateway->public_key)) $missing[] = 'API Key Bold';
                if (empty($gateway->integrity_secret)) $missing[] = 'Llave Secreta de Integridad';
            }
        } elseif ($code === 'mercadopago') {
            if (empty($gateway->payment_url) && empty($gateway->private_key)) {
                $missing[] = 'Access Token o Link de Pago';
            }
        } else {
            // Manual: transferencia, nequi, daviplata
            if (empty($gateway->account_id) && empty($gateway->description)) {
                $missing[] = 'Número de cuenta o celular';
            }
        }

        return [
            'ready' => empty($missing),
            'missing' => $missing,
        ];
    }

    public static function isGatewayReady(PaymentGateway $gateway): bool
    {
        return self::readinessDetails($gateway)['ready'];
    }

    /**
     * Construye los datos firmados de Checkout para lanzar la pasarela seleccionada.
     */
    public static function buildCheckoutPayload(Payment $payment, PaymentGateway $gateway): array
    {
        $code = $gateway->resolvedCode();
        $amountCop = (int) round((float) $payment->amount);
        $amountCents = $amountCop * 100;
        $reference = $payment->reference ?: Payment::generateReference();
        $isTest = ($gateway->test_mode ?? 'Si') === 'Si';
        $responseUrl = url('/pagos/respuesta/' . $code) . '?ref=' . urlencode($reference);
        $confirmationUrl = $gateway->webhookUrl();

        if ($code === 'wompi') {
            if (!empty($gateway->payment_url) && empty($gateway->public_key)) {
                return [
                    'mode' => 'redirect',
                    'code' => 'wompi',
                    'action_url' => $gateway->payment_url,
                    'reference' => $reference,
                ];
            }

            $integrityHash = hash('sha256', $reference . $amountCents . 'COP' . trim((string) $gateway->integrity_secret));
            $legalType = strtoupper((string) ($payment->type_document ?: 'CC'));
            if (!in_array($legalType, ['CC', 'CE', 'NIT', 'PP', 'TI'], true)) {
                $legalType = $legalType === 'PASAPORTE' ? 'PP' : 'CC';
            }

            $fields = [
                'public-key' => trim((string) $gateway->public_key),
                'currency' => 'COP',
                'amount-in-cents' => (string) $amountCents,
                'reference' => $reference,
                'signature:integrity' => $integrityHash,
                'redirect-url' => $responseUrl,
                'customer-data:email' => (string) ($payment->email ?: ''),
                'customer-data:full-name' => (string) ($payment->name ?: ''),
                'customer-data:phone-number' => preg_replace('/\D+/', '', (string) ($payment->phone ?: '')),
                'customer-data:phone-number-prefix' => '+57',
                'customer-data:legal-id' => preg_replace('/[^A-Za-z0-9]/', '', (string) ($payment->document_number ?: '')),
                'customer-data:legal-id-type' => $legalType,
            ];

            return [
                'mode' => 'form_get',
                'code' => 'wompi',
                'action_url' => 'https://checkout.wompi.co/p/',
                'fields' => array_filter($fields, fn($v) => $v !== ''),
                'reference' => $reference,
                'test_mode' => $isTest,
            ];
        }

        if ($code === 'epayco') {
            return [
                'mode' => 'epayco_widget',
                'code' => 'epayco',
                'reference' => $reference,
                'test_mode' => $isTest,
                'widget' => [
                    'key' => trim((string) $gateway->public_key),
                    'name' => 'Pago ' . ($payment->concept ?: 'Consulta Mis Inmuebles'),
                    'description' => trim(($payment->concept ?: 'Pago en línea') . ' — Ref: ' . $reference),
                    'invoice' => $reference,
                    'currency' => 'cop',
                    'amount' => (string) $amountCop,
                    'tax_base' => (string) $amountCop,
                    'tax' => '0',
                    'country' => 'co',
                    'lang' => 'es',
                    'external' => 'false',
                    'test' => $isTest ? 'true' : 'false',
                    'response' => $responseUrl,
                    'confirmation' => $confirmationUrl,
                    'extra1' => (string) $payment->id,
                    'extra2' => (string) ($payment->cash_receipt_id ?? ''),
                    'extra3' => $reference,
                    'name_billing' => (string) ($payment->name ?: ''),
                    'email_billing' => (string) ($payment->email ?: ''),
                    'type_doc_billing' => strtolower((string) ($payment->type_document ?: 'cc')),
                    'number_doc_billing' => (string) ($payment->document_number ?: ''),
                    'mobilephone_billing' => preg_replace('/\D+/', '', (string) ($payment->phone ?: '')),
                ],
            ];
        }

        if ($code === 'payu') {
            $merchantId = trim((string) $gateway->merchant_id);
            $accountId = trim((string) $gateway->account_id);
            $apiKey = trim((string) $gateway->private_key);
            $amountStr = number_format((float) $amountCop, 0, '.', '');
            $signature = md5("{$apiKey}~{$merchantId}~{$reference}~{$amountStr}~COP");
            $actionUrl = $isTest
                ? 'https://sandbox.checkout.payulatam.com/ppp-web-gateway-payu/'
                : 'https://checkout.payulatam.com/ppp-web-gateway-payu/';

            return [
                'mode' => 'form_post',
                'code' => 'payu',
                'action_url' => $actionUrl,
                'reference' => $reference,
                'test_mode' => $isTest,
                'fields' => [
                    'merchantId' => $merchantId,
                    'accountId' => $accountId,
                    'description' => trim(($payment->concept ?: 'Pago Inmobiliario') . ' - ' . $reference),
                    'referenceCode' => $reference,
                    'amount' => $amountStr,
                    'tax' => '0',
                    'taxReturnBase' => '0',
                    'currency' => 'COP',
                    'signature' => $signature,
                    'test' => $isTest ? '1' : '0',
                    'buyerFullName' => (string) ($payment->name ?: 'Cliente'),
                    'buyerEmail' => (string) ($payment->email ?: 'pagos@consultamisinmuebles.com'),
                    'telephone' => preg_replace('/\D+/', '', (string) ($payment->phone ?: '')),
                    'responseUrl' => $responseUrl,
                    'confirmationUrl' => $confirmationUrl,
                    'extra1' => (string) $payment->id,
                    'extra2' => (string) ($payment->cash_receipt_id ?? ''),
                ],
            ];
        }

        if ($code === 'bold') {
            if (!empty($gateway->payment_url) && empty($gateway->public_key)) {
                return [
                    'mode' => 'redirect',
                    'code' => 'bold',
                    'action_url' => $gateway->payment_url,
                    'reference' => $reference,
                ];
            }

            $integritySignature = hash('sha256', $reference . $amountCop . 'COP' . trim((string) $gateway->integrity_secret));

            return [
                'mode' => 'bold_widget',
                'code' => 'bold',
                'reference' => $reference,
                'test_mode' => $isTest,
                'widget' => [
                    'api_key' => trim((string) $gateway->public_key),
                    'order_id' => $reference,
                    'amount' => (string) $amountCop,
                    'currency' => 'COP',
                    'integrity_signature' => $integritySignature,
                    'description' => trim(($payment->concept ?: 'Pago Inmobiliario') . ' - Ref ' . $reference),
                    'redirection_url' => $responseUrl,
                    'customer_data' => json_encode([
                        'email' => (string) ($payment->email ?: ''),
                        'fullName' => (string) ($payment->name ?: ''),
                        'phone' => preg_replace('/\D+/', '', (string) ($payment->phone ?: '')),
                        'dialCode' => '+57',
                        'documentNumber' => (string) ($payment->document_number ?: ''),
                        'documentType' => strtoupper((string) ($payment->type_document ?: 'CC')),
                    ], JSON_UNESCAPED_UNICODE),
                ],
            ];
        }

        if ($code === 'mercadopago') {
            if (!empty($gateway->private_key)) {
                try {
                    $mpResponse = Http::withToken(trim((string) $gateway->private_key))
                        ->timeout(15)
                        ->post('https://api.mercadopago.com/checkout/preferences', [
                            'items' => [[
                                'id' => $reference,
                                'title' => trim(($payment->concept ?: 'Pago Inmobiliario') . ' - ' . $reference),
                                'quantity' => 1,
                                'currency_id' => 'COP',
                                'unit_price' => (float) $amountCop,
                            ]],
                            'payer' => [
                                'name' => (string) ($payment->name ?: ''),
                                'email' => (string) ($payment->email ?: ''),
                            ],
                            'external_reference' => $reference,
                            'back_urls' => [
                                'success' => $responseUrl . '&status=approved',
                                'pending' => $responseUrl . '&status=pending',
                                'failure' => $responseUrl . '&status=rejected',
                            ],
                            'auto_return' => 'approved',
                            'notification_url' => $confirmationUrl,
                        ]);

                    if ($mpResponse->successful()) {
                        $body = $mpResponse->json();
                        $initUrl = $isTest
                            ? ($body['sandbox_init_point'] ?? $body['init_point'] ?? null)
                            : ($body['init_point'] ?? null);
                        if ($initUrl) {
                            return [
                                'mode' => 'redirect',
                                'code' => 'mercadopago',
                                'action_url' => $initUrl,
                                'reference' => $reference,
                                'test_mode' => $isTest,
                            ];
                        }
                    }
                    Log::warning('MercadoPago preference creation failed', ['status' => $mpResponse->status(), 'body' => $mpResponse->body()]);
                } catch (\Throwable $e) {
                    Log::error('MercadoPago API exception: ' . $e->getMessage());
                }
            }

            if (!empty($gateway->payment_url)) {
                return [
                    'mode' => 'redirect',
                    'code' => 'mercadopago',
                    'action_url' => $gateway->payment_url,
                    'reference' => $reference,
                ];
            }

            return [
                'mode' => 'manual',
                'code' => 'mercadopago',
                'reference' => $reference,
                'error' => 'No se pudo inicializar el checkout de Mercado Pago. Verifica el Access Token en el panel de pasarelas.',
            ];
        }

        // Medios manuales (Transferencia, Nequi, Daviplata)
        return [
            'mode' => 'manual',
            'code' => $code,
            'reference' => $reference,
        ];
    }

    /**
     * Consulta una transacción en Wompi API (útil en la URL de retorno ?id=...).
     */
    public static function fetchWompiTransaction(string $transactionId, PaymentGateway $gateway): ?array
    {
        $isTest = ($gateway->test_mode ?? 'Si') === 'Si';
        $base = $isTest ? 'https://sandbox.wompi.co/v1' : 'https://production.wompi.co/v1';

        try {
            $resp = Http::timeout(12)->get("{$base}/transactions/" . urlencode($transactionId));
            if ($resp->successful()) {
                return $resp->json('data');
            }
        } catch (\Throwable $e) {
            Log::warning('Wompi transaction lookup error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Aplica un cambio de estado confirmado a un Payment (y descuenta saldo si tiene CashReceipt vinculado).
     */
    public static function applyGatewayStatus(
        Payment $payment,
        string $normalizedStatus,
        ?string $gatewayRef = null,
        ?string $paymentMethod = null,
        $payload = null
    ): Payment {
        $wasApproved = strtolower((string) $payment->status) === 'approved';
        $payment->status = $normalizedStatus;
        if ($gatewayRef) {
            $payment->gateway_reference = $gatewayRef;
        }
        if ($paymentMethod) {
            $payment->payment_method = $paymentMethod;
        }
        if ($payload !== null) {
            $payment->gateway_payload = is_string($payload) ? $payload : json_encode($payload, JSON_UNESCAPED_UNICODE);
        }
        if ($normalizedStatus === 'approved' && empty($payment->paid_at)) {
            $payment->paid_at = now();
        }
        $payment->save();

        // Descontar saldo de Recibo de Caja vinculado solo una vez (idempotente)
        if ($normalizedStatus === 'approved' && !$wasApproved && !empty($payment->cash_receipt_id)) {
            $receipt = $payment->cashReceipt;
            if ($receipt && $receipt->balance > 0) {
                $receipt->payment = (float) $receipt->payment + (float) $payment->amount;
                $receipt->balance = max(0, (float) $receipt->balance - (float) $payment->amount);
                $receipt->save();
            }
        }

        return $payment;
    }
}
