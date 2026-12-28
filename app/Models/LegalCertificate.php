<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LegalCertificate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'legal_certificates';

    protected $fillable = [
        'code',
        'certificate_type',
        'has_ph',
        'title',
        'directed_to',
        'city_issued',
        'issued_date',
        'valid_until',
        'agency_id',
        'property_id',
        'contract_id',
        'inventory_id',
        'subject_user_id',
        'co_debtor_user_id',
        'owner_user_id',
        'subject_json',
        'co_debtor_json',
        'owner_json',
        'property_json',
        'checklist_json',
        'details_json',
        'legal_basis',
        'body_html',
        'observations',
        'include_manager_signature',
        'signer_name',
        'signer_title',
        'status',
        'verification_code',
        'verification_hash',
        'emitted_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'emitted_at' => 'datetime',
    ];

    public const TYPES = [
        'paz_salvo_arriendo_sin_ph' => [
            'label' => 'Paz y Salvo Arriendo (Sin P.H.)',
            'short' => 'Paz y Salvo Sin P.H.',
            'group' => 'Arrendamientos y Paz y Salvos',
            'prefix' => 'PSSP',
            'default_ph' => 'No',
            'icon' => 'verified_user',
            'color' => '#15803d',
            'bg' => '#dcfce7',
            'subject_role' => 'Arrendatario(a)',
            'law' => 'Ley 820 de 2003 (Arts. 14–16 y 22) · Ley 142 de 1994 · Código Civil Arts. 1625–1626',
            'desc' => 'Cánones, servicios públicos domiciliarios, inventario de restitución y liberación de codeudor/póliza en inmuebles SIN Propiedad Horizontal.',
        ],
        'paz_salvo_arriendo_con_ph' => [
            'label' => 'Paz y Salvo Arriendo (Con P.H.)',
            'short' => 'Paz y Salvo Con P.H.',
            'group' => 'Arrendamientos y Paz y Salvos',
            'prefix' => 'PSPH',
            'default_ph' => 'Si',
            'icon' => 'domain',
            'color' => '#0369a1',
            'bg' => '#e0f2fe',
            'subject_role' => 'Arrendatario(a)',
            'law' => 'Ley 820 de 2003 · Ley 675 de 2001 (Arts. 29 y 51) · Ley 142 de 1994',
            'desc' => 'Paz y salvo integral en conjuntos/edificios CON P.H.: cánones, cuotas de administración, multas convivencia, tags/controles y servicios públicos.',
        ],
        'buen_arrendatario_deudor' => [
            'label' => 'Certificado de Buen Arrendatario / Deudor',
            'short' => 'Buen Arrendatario',
            'group' => 'Arrendamientos y Paz y Salvos',
            'prefix' => 'CBA',
            'default_ph' => 'No',
            'icon' => 'thumb_up',
            'color' => '#0f766e',
            'bg' => '#ccfbf1',
            'subject_role' => 'Arrendatario(a) / Deudor Solidario',
            'law' => 'Ley 820 de 2003 · Ley 1266 de 2008 · Ley 2157 de 2021 · Ley 1581 de 2012',
            'desc' => 'Certifica cumplimiento puntual de cánones, antigüedad, excelente cuidado del inmueble y comportamiento comercial para aseguradoras o nuevos arriendos.',
        ],
        'autorizacion_mudanza_ph' => [
            'label' => 'Autorización de Mudanza / Trasteo (P.H.)',
            'short' => 'Autorización Mudanza',
            'group' => 'Propiedad Horizontal y Entregas',
            'prefix' => 'MUD',
            'default_ph' => 'Si',
            'icon' => 'local_shipping',
            'color' => '#b45309',
            'bg' => '#fef3c7',
            'subject_role' => 'Residente / Arrendatario(a)',
            'law' => 'Ley 675 de 2001 · Reglamento Interno de Propiedad Horizontal · Ley 820/2003',
            'desc' => 'Autoriza ante portería y administración el ingreso o salida de muebles/enseres con fecha, franja horaria, placa y validación de paz y salvo.',
        ],
        'entrega_restitucion_inmueble' => [
            'label' => 'Constancia de Entrega / Restitución de Inmueble',
            'short' => 'Entrega / Restitución',
            'group' => 'Propiedad Horizontal y Entregas',
            'prefix' => 'ENT',
            'default_ph' => 'No',
            'icon' => 'vpn_key',
            'color' => '#4338ca',
            'bg' => '#e0e7ff',
            'subject_role' => 'Arrendatario(a) / Comprador(a)',
            'law' => 'Ley 820 de 2003 (Arts. 8 y 9) · Código Civil Arts. 1880 y 2005 · Acta de Inventario',
            'desc' => 'Deja constancia formal de entrega material o restitución de llaves, controles, lecturas de servicios y vínculo con el Acta de Inventario.',
        ],
        'paz_salvo_administracion_ph' => [
            'label' => 'Paz y Salvo Administración P.H. (Escrituración)',
            'short' => 'Paz y Salvo Admin P.H.',
            'group' => 'Propiedad Horizontal y Entregas',
            'prefix' => 'ADPH',
            'default_ph' => 'Si',
            'icon' => 'account_balance',
            'color' => '#1d4ed8',
            'bg' => '#dbeafe',
            'subject_role' => 'Copropietario(a) / Vendedor(a)',
            'law' => 'Ley 675 de 2001 (Art. 29 Solidaridad en Expensas) · Decreto 960 de 1970',
            'desc' => 'Certifica estado al día de expensas comunes ordinarias y extraordinarias de P.H. para notaría, transferencia de dominio o trámites bancarios.',
        ],
        'certificacion_ingresos_canones' => [
            'label' => 'Certificación de Cánones (DIAN / Bancos)',
            'short' => 'Cert. Cánones DIAN',
            'group' => 'Financiero, Propietarios y Comercial',
            'prefix' => 'CAN',
            'default_ph' => 'No',
            'icon' => 'receipt_long',
            'color' => '#047857',
            'bg' => '#d1fae5',
            'subject_role' => 'Propietario(a) o Arrendatario(a)',
            'law' => 'Estatuto Tributario Nacional · Ley 820 de 2003 · Decreto 1625 de 2016',
            'desc' => 'Certifica cánones recibidos por propietarios (ingresos de renta) o pagados por arrendatarios para créditos, bancos o declaración de renta.',
        ],
        'constancia_visita_corretaje' => [
            'label' => 'Constancia de Visita / Presentación (Corretaje)',
            'short' => 'Constancia de Visita',
            'group' => 'Financiero, Propietarios y Comercial',
            'prefix' => 'VIS',
            'default_ph' => 'No',
            'icon' => 'visibility',
            'color' => '#7e22ce',
            'bg' => '#f3e8ff',
            'subject_role' => 'Visitante / Interesado(a)',
            'law' => 'Código de Comercio Arts. 1340–1346 (Corretaje) · Ley 1581 de 2012',
            'desc' => 'Prueba comercial de presentación de inmueble en visita guiada para resguardo de honorarios de corretaje e intermediación.',
        ],
        'constancia_administracion_vigente' => [
            'label' => 'Constancia de Administración / Consignación',
            'short' => 'Admin. Vigente',
            'group' => 'Financiero, Propietarios y Comercial',
            'prefix' => 'ADM',
            'default_ph' => 'No',
            'icon' => 'business_center',
            'color' => '#0f172a',
            'bg' => '#e2e8f0',
            'subject_role' => 'Propietario(a) / Mandante',
            'law' => 'Código Civil Art. 2142 (Mandato) · Código de Comercio Arts. 1262 y 1340',
            'desc' => 'Acredita ante copropiedades, bancos, aseguradoras y empresas de servicios que Consulta Mis Inmuebles S.A.S. administra el inmueble.',
        ],
        'notificacion_preaviso_canon' => [
            'label' => 'Notificación Legal IPC / Preaviso Terminación',
            'short' => 'Notif. IPC / Preaviso',
            'group' => 'Notificaciones y Cierres Jurídicos',
            'prefix' => 'NOT',
            'default_ph' => 'No',
            'icon' => 'notifications_active',
            'color' => '#c2410c',
            'bg' => '#ffedd5',
            'subject_role' => 'Arrendatario(a) / Propietario(a)',
            'law' => 'Ley 820 de 2003 (Arts. 20, 22 y 24) · Código de Comercio (Arts. 518–520)',
            'desc' => 'Comunicación formal de reajuste anual del canon (tope IPC DANE) o preaviso legal de terminación / no prórroga (3 meses vivienda / 6 meses comercial).',
        ],
        'paz_salvo_honorarios_servicio' => [
            'label' => 'Paz y Salvo de Comisión, Avalúo o Servicio',
            'short' => 'Paz y Salvo Servicios',
            'group' => 'Notificaciones y Cierres Jurídicos',
            'prefix' => 'PSSV',
            'default_ph' => 'No',
            'icon' => 'work',
            'color' => '#0f766e',
            'bg' => '#ccfbf1',
            'subject_role' => 'Cliente / Contratante',
            'law' => 'Código Civil Arts. 1625 y 2063–2069 · Código de Comercio · Ley 1673 de 2013',
            'desc' => 'Certifica cancelación total y cierre a satisfacción de comisiones de corretaje, avalúos certificados R.A.A. o servicios profesionales.',
        ],
        'constancia_personalizada' => [
            'label' => 'Constancia / Certificación Personalizada',
            'short' => 'Constancia Libre',
            'group' => 'Notificaciones y Cierres Jurídicos',
            'prefix' => 'CERT',
            'default_ph' => 'No',
            'icon' => 'description',
            'color' => '#475569',
            'bg' => '#f1f5f9',
            'subject_role' => 'Titular / Solicitante',
            'law' => 'Código Civil · Código de Comercio · Ley 1581 de 2012 (Habeas Data)',
            'desc' => 'Emite cualquier constancia especial con membrete oficial CMI, firma gerencial, código de barras, huella SHA-256 y verificación QR.',
        ],
    ];

    public const STATUS_META = [
        'borrador' => ['label' => 'Borrador', 'bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'edit'],
        'emitido' => ['label' => 'Emitida y Vigente', 'bg' => '#dcfce7', 'color' => '#166534', 'icon' => 'verified_user'],
        'anulado' => ['label' => 'Anulada', 'bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'block'],
    ];

    protected static bool $schemaChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('legal_certificates')) {
                Schema::create('legal_certificates', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 40)->unique();
                    $table->string('certificate_type', 50)->index();
                    $table->string('has_ph', 10)->default('No')->index();
                    $table->string('title', 255);
                    $table->string('directed_to', 220)->nullable();
                    $table->string('city_issued', 100)->default('Ibagué');
                    $table->date('issued_date')->nullable();
                    $table->date('valid_until')->nullable();
                    $table->unsignedBigInteger('agency_id')->nullable()->index();
                    $table->unsignedBigInteger('property_id')->nullable()->index();
                    $table->unsignedBigInteger('contract_id')->nullable()->index();
                    $table->unsignedBigInteger('inventory_id')->nullable()->index();
                    $table->unsignedBigInteger('subject_user_id')->nullable()->index();
                    $table->unsignedBigInteger('co_debtor_user_id')->nullable()->index();
                    $table->unsignedBigInteger('owner_user_id')->nullable()->index();
                    $table->longText('subject_json')->nullable();
                    $table->longText('co_debtor_json')->nullable();
                    $table->longText('owner_json')->nullable();
                    $table->longText('property_json')->nullable();
                    $table->longText('checklist_json')->nullable();
                    $table->longText('details_json')->nullable();
                    $table->string('legal_basis', 320)->nullable();
                    $table->longText('body_html')->nullable();
                    $table->text('observations')->nullable();
                    $table->string('include_manager_signature', 10)->default('Si');
                    $table->string('signer_name', 160)->nullable();
                    $table->string('signer_title', 180)->nullable();
                    $table->string('status', 30)->default('emitido')->index();
                    $table->string('verification_code', 50)->unique();
                    $table->string('verification_hash', 64)->nullable()->index();
                    $table->timestamp('emitted_at')->nullable();
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->softDeletes();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Silently ignore if DDL restricted
        }
    }

    // RELACIONES

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function contract()
    {
        return $this->belongsTo(LegalContract::class, 'contract_id')->withTrashed();
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id')->withTrashed();
    }

    public function subjectUser()
    {
        return $this->belongsTo(User::class, 'subject_user_id');
    }

    public function coDebtorUser()
    {
        return $this->belongsTo(User::class, 'co_debtor_user_id');
    }

    public function ownerUser()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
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
        return self::TYPES[$this->certificate_type] ?? self::TYPES['constancia_personalizada'];
    }

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status] ?? self::STATUS_META['emitido'];
    }

    public function subjectArray(): array
    {
        return self::decodeJson($this->subject_json);
    }

    public function coDebtorArray(): array
    {
        return self::decodeJson($this->co_debtor_json);
    }

    public function ownerArray(): array
    {
        return self::decodeJson($this->owner_json);
    }

    public function propertyArray(): array
    {
        return self::decodeJson($this->property_json);
    }

    public function checklistArray(): array
    {
        return self::decodeJson($this->checklist_json);
    }

    public function detailsArray(): array
    {
        return self::decodeJson($this->details_json);
    }

    public static function decodeJson($raw): array
    {
        if (is_array($raw)) return $raw;
        if (!is_string($raw) || trim($raw) === '') return [];
        $dec = json_decode($raw, true);
        return is_array($dec) ? $dec : [];
    }

    public static function generateCode(string $type): string
    {
        $prefix = self::TYPES[$type]['prefix'] ?? 'CERT';
        $year = date('Y');
        $seq = ((int) self::withTrashed()->count()) + 1;
        $code = 'CONST-' . $prefix . '-' . $year . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        while (self::withTrashed()->where('code', $code)->exists()) {
            $seq++;
            $code = 'CONST-' . $prefix . '-' . $year . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        }
        return $code;
    }

    public static function generateVerificationCode(): string
    {
        $year = date('Y');
        $seq = ((int) self::withTrashed()->count()) + 1;
        $rand = strtoupper(Str::random(4));
        $vCode = 'VER-CMI-' . $year . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT) . '-' . $rand;
        while (self::withTrashed()->where('verification_code', $vCode)->exists()) {
            $seq++;
            $rand = strtoupper(Str::random(4));
            $vCode = 'VER-CMI-' . $year . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT) . '-' . $rand;
        }
        return $vCode;
    }

    public function refreshVerificationHash(): string
    {
        $payload = implode('|', [
            (string) $this->code,
            (string) $this->certificate_type,
            (string) $this->has_ph,
            (string) $this->issued_date,
            (string) $this->verification_code,
            (string) $this->status,
            md5((string) $this->subject_json . (string) $this->property_json . strip_tags((string) $this->body_html)),
        ]);
        $this->verification_hash = hash('sha256', $payload);
        return $this->verification_hash;
    }

    public function publicVerifyUrl(): string
    {
        $base = rtrim((string) config('app.url', 'https://consultamisinmuebles.com'), '/');
        if ($base === '' || stripos($base, 'localhost') !== false || stripos($base, '127.0.0.1') !== false) {
            $base = 'https://consultamisinmuebles.com';
        }
        return $base . '/verificar-constancia/' . rawurlencode((string) $this->verification_code);
    }
}
