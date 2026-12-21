<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payments';

    protected $fillable = [
        'reference',
        'property_id',
        'user_id',
        'payment_gateway_id',
        'cash_receipt_id',
        'gateway_code',
        'gateway_reference',
        'payment_method',
        'type_document',
        'document_number',
        'name',
        'email',
        'phone',
        'concept',
        'amount',
        'currency',
        'payment_date',
        'paid_at',
        'status',
        'observations',
        'receipt_file',
        'gateway_payload',
        'ip_address',
    ];

    protected $casts = [
        'amount' => 'float',
        'paid_at' => 'datetime',
    ];

    public const STATUS_META = [
        'approved' => [
            'label' => 'Aprobado',
            'badge_bg' => '#dcfce7',
            'badge_color' => '#166534',
            'icon' => 'check_circle',
            'fa' => 'fa-check-circle',
        ],
        'in_review' => [
            'label' => 'En verificación',
            'badge_bg' => '#fef3c7',
            'badge_color' => '#92400e',
            'icon' => 'hourglass_empty',
            'fa' => 'fa-clock-o',
        ],
        'pending' => [
            'label' => 'Pendiente',
            'badge_bg' => '#dbeafe',
            'badge_color' => '#1e40af',
            'icon' => 'schedule',
            'fa' => 'fa-hourglass-half',
        ],
        'rejected' => [
            'label' => 'Rechazado',
            'badge_bg' => '#fee2e2',
            'badge_color' => '#991b1b',
            'icon' => 'cancel',
            'fa' => 'fa-times-circle',
        ],
        'cancelled' => [
            'label' => 'Anulado',
            'badge_bg' => '#f1f5f9',
            'badge_color' => '#475569',
            'icon' => 'block',
            'fa' => 'fa-ban',
        ],
    ];

    public const CONCEPTS = [
        'Canon de Arrendamiento',
        'Cuota de Administración',
        'Avalúo Certificado R.A.A.',
        'Factura / Recibo de Caja',
        'Corretaje / Comisión Inmobiliaria',
        'Asesoría Jurídica Inmobiliaria',
        'Depósito / Separación de Inmueble',
        'Foto Estudio / Marketing',
        'Otros Conceptos',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function gateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'payment_gateway_id')->withTrashed();
    }

    public function cashReceipt()
    {
        return $this->belongsTo(CashReceipt::class, 'cash_receipt_id')->withTrashed();
    }

    public static function generateReference(): string
    {
        return 'CMI-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }

    public function statusMeta(): array
    {
        $st = strtolower((string) ($this->status ?: 'pending'));
        return self::STATUS_META[$st] ?? self::STATUS_META['pending'];
    }

    public function formattedAmount(): string
    {
        return '$' . number_format((float) $this->amount, 0, ',', '.') . ' ' . ($this->currency ?: 'COP');
    }

    public function receiptUrl(): ?string
    {
        if (empty($this->receipt_file)) {
            return null;
        }
        return asset('payments/receipts/' . ltrim($this->receipt_file, '/'));
    }
}
