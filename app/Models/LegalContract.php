<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LegalContract extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'legal_contracts';

    protected $fillable = [
        'code',
        'contract_type',
        'title',
        'template_id',
        'property_id',
        'service_id',
        'agency_id',
        'agent_id',
        'primary_party_user_id',
        'secondary_party_user_id',
        'guarantor_user_id',
        'parties_json',
        'financial_json',
        'variables_data',
        'rendered_html',
        'amount',
        'commission_amount',
        'start_date',
        'end_date',
        'signed_at',
        'status',
        'verification_hash',
        'attachments_json',
        'observations',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'float',
        'commission_amount' => 'float',
        'signed_at' => 'datetime',
    ];

    public const CONTRACT_TYPES = [
        'venta' => [
            'label' => 'Venta / Promesa',
            'full_label' => 'Contratación de Venta / Compraventa',
            'prefix' => 'VTA',
            'color' => '#1b5e20',
            'bg' => '#dcfce7',
            'icon' => 'home',
            'primary_role' => 'Promitente Vendedor / Propietario',
            'secondary_role' => 'Promitente Comprador',
            'law' => 'Código Civil Arts. 1611, 1849–1949 · Ley 1579/2012',
        ],
        'arriendo' => [
            'label' => 'Arrendamiento',
            'full_label' => 'Contratación de Arrendamiento',
            'prefix' => 'ARR',
            'color' => '#1d4ed8',
            'bg' => '#dbeafe',
            'icon' => 'vpn_key',
            'primary_role' => 'Arrendador / Propietario',
            'secondary_role' => 'Arrendatario',
            'law' => 'Ley 820 de 2003 (Vivienda) · Cód. de Comercio Arts. 518–524',
        ],
        'corretaje' => [
            'label' => 'Corretaje',
            'full_label' => 'Contratación de Corretaje / Consignación',
            'prefix' => 'COR',
            'color' => '#b45309',
            'bg' => '#fef3c7',
            'icon' => 'business_center',
            'primary_role' => 'Consignante / Propietario',
            'secondary_role' => 'Corredor Inmobiliario (Agencia)',
            'law' => 'Código de Comercio Arts. 1340–1346 · Ley 1480/2011',
        ],
        'avaluo' => [
            'label' => 'Avalúos R.A.A.',
            'full_label' => 'Contratación de Avalúo Certificado R.A.A.',
            'prefix' => 'AVA',
            'color' => '#6d28d9',
            'bg' => '#ede9fe',
            'icon' => 'verified_user',
            'primary_role' => 'Solicitante / Cliente',
            'secondary_role' => 'Perito Avaluador R.A.A. / A.N.A.',
            'law' => 'Ley 1673 de 2013 · Decreto 556 de 2014 · Res. IGAC 620/2008',
        ],
        'servicios_profesionales' => [
            'label' => 'Servicios Profesionales',
            'full_label' => 'Contratación de Prestación de Servicios Profesionales / Técnicos',
            'prefix' => 'SRV',
            'color' => '#0f766e',
            'bg' => '#ccfbf1',
            'icon' => 'work',
            'primary_role' => 'Contratante / Cliente',
            'secondary_role' => 'Contratista / Prestador del Servicio',
            'law' => 'Código Civil Arts. 2063–2069 · Cód. Comercio · Ley 1480/2011 · CST Art. 23',
        ],
    ];

    public const SERVICE_MODALITIES = [
        'Honorarios fijos por entregable / obra',
        'Honorarios mensuales / iguala profesional',
        'Tarifa por hora / sesión / inspección',
        'Porcentaje sobre resultado / gestión',
        'Llave en mano (mano de obra + materiales)',
        'Solo mano de obra calificada (materiales a cargo del contratante)',
    ];

    public const APPRAISAL_CATEGORIES = [
        '1. Inmuebles Urbanos',
        '2. Inmuebles Rurales',
        '3. Recursos Naturales y Suelos de Protección',
        '4. Obras de Infraestructura',
        '5. Edificaciones de Conservación Arqueológica y Monumentos Históricos',
        '6. Inmuebles Especiales',
        '7. Maquinaria Fija, Equipos y Maquinaria Móvil',
        '8. Maquinaria y Equipos Especiales',
        '9. Obras de Arte, Orfebrería, Patrimoniales y Similares',
        '10. Semovientes y Animales',
        '11. Activos Operacionales y Establecimientos de Comercio',
        '12. Intangibles',
        '13. Intangibles Especiales',
    ];

    public const STATUS_META = [
        'borrador' => ['label' => 'Borrador', 'bg' => '#f1f5f9', 'color' => '#475569', 'icon' => 'edit'],
        'en_revision' => ['label' => 'En Revisión Jurídica', 'bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'rate_review'],
        'enviado_firma' => ['label' => 'Enviado a Firma', 'bg' => '#dbeafe', 'color' => '#1e40af', 'icon' => 'border_color'],
        'vigente' => ['label' => 'Firmado / Vigente', 'bg' => '#dcfce7', 'color' => '#166534', 'icon' => 'verified_user'],
        'finalizado' => ['label' => 'Finalizado / Cumplido', 'bg' => '#e0e7ff', 'color' => '#3730a3', 'icon' => 'check_circle'],
        'anulado' => ['label' => 'Anulado', 'bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'block'],
    ];

    protected static bool $schemaChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('legal_contracts')) {
                Schema::create('legal_contracts', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 40)->unique();
                    $table->string('contract_type', 30)->index();
                    $table->string('title', 255);
                    $table->unsignedBigInteger('template_id')->nullable()->index();
                    $table->unsignedBigInteger('property_id')->nullable()->index();
                    $table->unsignedBigInteger('service_id')->nullable()->index();
                    $table->unsignedBigInteger('agency_id')->nullable()->index();
                    $table->unsignedBigInteger('agent_id')->nullable()->index();
                    $table->unsignedBigInteger('primary_party_user_id')->nullable()->index();
                    $table->unsignedBigInteger('secondary_party_user_id')->nullable()->index();
                    $table->unsignedBigInteger('guarantor_user_id')->nullable()->index();
                    $table->longText('parties_json')->nullable();
                    $table->longText('financial_json')->nullable();
                    $table->longText('variables_data')->nullable();
                    $table->longText('rendered_html')->nullable();
                    $table->decimal('amount', 15, 2)->default(0);
                    $table->decimal('commission_amount', 15, 2)->default(0);
                    $table->date('start_date')->nullable();
                    $table->date('end_date')->nullable();
                    $table->timestamp('signed_at')->nullable();
                    $table->string('status', 30)->default('borrador')->index();
                    $table->string('verification_hash', 64)->nullable()->index();
                    $table->longText('attachments_json')->nullable();
                    $table->text('observations')->nullable();
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->softDeletes();
                    $table->timestamps();
                });
            } elseif (!Schema::hasColumn('legal_contracts', 'service_id')) {
                Schema::table('legal_contracts', function (Blueprint $table) {
                    $table->unsignedBigInteger('service_id')->nullable()->index()->after('property_id');
                });
            }
        } catch (\Throwable $e) {
            // Silently ignore if DDL restricted
        }
    }

    public static function resetSchemaCache(): void
    {
        self::$schemaChecked = false;
    }

    // RELACIONES

    public function template()
    {
        return $this->belongsTo(LegalDocumentTemplate::class, 'template_id')->withTrashed();
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function primaryPartyUser()
    {
        return $this->belongsTo(User::class, 'primary_party_user_id');
    }

    public function secondaryPartyUser()
    {
        return $this->belongsTo(User::class, 'secondary_party_user_id');
    }

    public function guarantorUser()
    {
        return $this->belongsTo(User::class, 'guarantor_user_id');
    }

    public function signatureEnvelopes()
    {
        return $this->hasMany(SignatureEnvelope::class, 'signable_id')
            ->where('signable_type', self::class)
            ->latest('id');
    }

    // HELPERS

    public function typeMeta(): array
    {
        return self::CONTRACT_TYPES[$this->contract_type] ?? self::CONTRACT_TYPES['venta'];
    }

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status] ?? self::STATUS_META['borrador'];
    }

    public function partiesArray(): array
    {
        $decoded = json_decode((string) ($this->parties_json ?? ''), true);
        return is_array($decoded) ? $decoded : [];
    }

    public function financialArray(): array
    {
        $decoded = json_decode((string) ($this->financial_json ?? ''), true);
        return is_array($decoded) ? $decoded : [];
    }

    public function variablesArray(): array
    {
        $decoded = json_decode((string) ($this->variables_data ?? ''), true);
        return is_array($decoded) ? $decoded : [];
    }

    public function attachmentsArray(): array
    {
        $decoded = json_decode((string) ($this->attachments_json ?? ''), true);
        return is_array($decoded) ? $decoded : [];
    }

    public function formattedAmount(): string
    {
        return '$' . number_format((float) $this->amount, 0, ',', '.') . ' COP';
    }

    public function formattedCommission(): string
    {
        return '$' . number_format((float) $this->commission_amount, 0, ',', '.') . ' COP';
    }

    public static function generateCode(string $type): string
    {
        $meta = self::CONTRACT_TYPES[$type] ?? self::CONTRACT_TYPES['venta'];
        $prefix = 'CTR-' . $meta['prefix'] . '-' . date('Y') . '-';
        $count = self::withTrashed()->where('code', 'LIKE', $prefix . '%')->count() + 1;
        do {
            $code = $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $exists = self::withTrashed()->where('code', $code)->exists();
            $count++;
        } while ($exists);
        return $code;
    }

    public function refreshVerificationHash(): string
    {
        $payload = implode('|', [
            $this->code,
            $this->contract_type,
            $this->title,
            (string) $this->amount,
            sha1((string) $this->rendered_html),
            (string) ($this->created_at ?: now()),
        ]);
        $this->verification_hash = hash('sha256', $payload . '|' . config('app.key', 'cmi-juridica'));
        return $this->verification_hash;
    }
}
