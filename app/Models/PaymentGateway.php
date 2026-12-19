<?php

namespace App\Models;

use App\Services\ColombiaPaymentGatewayService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentGateway extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payment_gateways';

    protected $fillable = [
        'code',
        'name',
        'type',
        'public_key',
        'private_key',
        'extra_key',
        'merchant_id',
        'account_id',
        'integrity_secret',
        'events_secret',
        'payment_url',
        'bank_name',
        'account_type',
        'account_holder',
        'supported_methods',
        'commission_note',
        'test_mode',
        'active',
        'display_order',
        'description',
        'instructions',
    ];

    protected $dates = ['deleted_at'];

    public function payments()
    {
        return $this->hasMany(Payment::class, 'payment_gateway_id');
    }

    public function resolvedCode(): string
    {
        if (!empty($this->code)) {
            return strtolower(trim((string) $this->code));
        }

        $haystack = strtolower(trim((string) ($this->type . ' ' . $this->name)));
        if (str_contains($haystack, 'wompi')) return 'wompi';
        if (str_contains($haystack, 'epayco')) return 'epayco';
        if (str_contains($haystack, 'payu')) return 'payu';
        if (str_contains($haystack, 'bold')) return 'bold';
        if (str_contains($haystack, 'mercado')) return 'mercadopago';
        if (str_contains($haystack, 'nequi') || str_contains($haystack, 'bre-b') || str_contains($haystack, 'breb')) return 'nequi';
        if (str_contains($haystack, 'daviplata')) return 'daviplata';
        if (str_contains($haystack, 'transfer') || str_contains($haystack, 'bancolombia') || str_contains($haystack, 'consign')) return 'transferencia';

        return 'transferencia';
    }

    public function providerMeta(): array
    {
        return ColombiaPaymentGatewayService::providerMeta($this->resolvedCode());
    }

    public function isManualGateway(): bool
    {
        return in_array($this->resolvedCode(), ['transferencia', 'nequi', 'daviplata'], true);
    }

    public function isOnlineGateway(): bool
    {
        return !$this->isManualGateway();
    }

    public function isReadyForCheckout(): bool
    {
        return ColombiaPaymentGatewayService::isGatewayReady($this);
    }

    public function readinessSummary(): array
    {
        return ColombiaPaymentGatewayService::readinessDetails($this);
    }

    public function methodsList(): array
    {
        if (!empty($this->supported_methods)) {
            $decoded = json_decode((string) $this->supported_methods, true);
            if (is_array($decoded) && !empty($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
            return array_values(array_filter(array_map('trim', explode(',', (string) $this->supported_methods))));
        }

        return $this->providerMeta()['methods'] ?? ['PSE', 'Tarjetas'];
    }

    public function webhookUrl(): string
    {
        $code = $this->resolvedCode();
        if ($code === 'epayco') {
            return url('/api/epayco/confirmation');
        }
        return url('/api/pagos/webhook/' . $code);
    }

    public function responseUrl(): string
    {
        return url('/pagos/respuesta/' . $this->resolvedCode());
    }

    public function store($request)
    {
        $data = $request->only($this->fillable);
        if (empty($data['code']) && !empty($data['type'])) {
            $data['code'] = strtolower(trim((string) $data['type']));
        }
        $created = self::create($data);
        alert()->success('Éxito', 'La pasarela de pago se ha creado correctamente.');
        return $created;
    }

    public function my_update($request)
    {
        $data = $request->only($this->fillable);
        if (empty($data['code']) && !empty($data['type'])) {
            $data['code'] = strtolower(trim((string) $data['type']));
        }
        $this->update($data);
        alert()->success('Éxito', 'La pasarela de pago se ha actualizado correctamente.');
    }
}
