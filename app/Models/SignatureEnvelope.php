<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SignatureEnvelope extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'signature_envelopes';

    protected $fillable = [
        'code',
        'title',
        'document_type',
        'signable_type',
        'signable_id',
        'agency_id',
        'document_hash',
        'final_hash',
        'document_html_snapshot',
        'attachment_path',
        'require_otp',
        'status',
        'message',
        'expires_at',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'require_otp' => 'boolean',
        'expires_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const STATUS_META = [
        'borrador' => ['label' => 'Borrador', 'bg' => '#f1f5f9', 'color' => '#475569', 'icon' => 'edit'],
        'pendiente' => ['label' => 'Pendiente de Firmas', 'bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'hourglass_empty'],
        'parcialmente_firmado' => ['label' => 'Parcialmente Firmado', 'bg' => '#dbeafe', 'color' => '#1d4ed8', 'icon' => 'border_color'],
        'completado' => ['label' => 'Completado / Sellado', 'bg' => '#dcfce7', 'color' => '#166534', 'icon' => 'verified_user'],
        'rechazado' => ['label' => 'Rechazado', 'bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'cancel'],
        'expirado' => ['label' => 'Expirado', 'bg' => '#f3e8ff', 'color' => '#6b21a8', 'icon' => 'schedule'],
        'anulado' => ['label' => 'Anulado', 'bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'block'],
    ];

    public const DOC_TYPES = [
        'contrato' => ['label' => 'Contratación Jurídica', 'color' => '#15803d', 'bg' => '#dcfce7', 'icon' => 'gavel'],
        'constancia' => ['label' => 'Constancia / Paz y Salvo', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'icon' => 'verified_user'],
        'inventario' => ['label' => 'Acta de Inventario', 'color' => '#1d4ed8', 'bg' => '#dbeafe', 'icon' => 'assignment_turned_in'],
        'recibo_caja' => ['label' => 'Recibo de Caja', 'color' => '#047857', 'bg' => '#d1fae5', 'icon' => 'receipt'],
        'modelo' => ['label' => 'Modelo Jurídico', 'color' => '#b45309', 'bg' => '#fef3c7', 'icon' => 'description'],
        'libre' => ['label' => 'Documento Libre / PDF', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'icon' => 'attach_file'],
    ];

    protected static bool $schemaChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('signature_envelopes')) {
                Schema::create('signature_envelopes', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 40)->unique();
                    $table->string('title', 255);
                    $table->string('document_type', 40)->default('contrato')->index();
                    $table->string('signable_type', 120)->nullable()->index();
                    $table->unsignedBigInteger('signable_id')->nullable()->index();
                    $table->unsignedBigInteger('agency_id')->nullable()->index();
                    $table->string('document_hash', 64)->nullable()->index();
                    $table->string('final_hash', 64)->nullable()->index();
                    $table->longText('document_html_snapshot')->nullable();
                    $table->string('attachment_path', 255)->nullable();
                    $table->boolean('require_otp')->default(false);
                    $table->string('status', 30)->default('pendiente')->index();
                    $table->text('message')->nullable();
                    $table->timestamp('expires_at')->nullable();
                    $table->timestamp('completed_at')->nullable();
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->softDeletes();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('signature_signers')) {
                Schema::create('signature_signers', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('envelope_id')->index();
                    $table->unsignedSmallInteger('signing_order')->default(1);
                    $table->string('role_label', 120);
                    $table->string('name', 180);
                    $table->string('doc_type', 30)->default('C.C.');
                    $table->string('doc_number', 60)->nullable();
                    $table->string('email', 180)->nullable();
                    $table->string('phone', 40)->nullable();
                    $table->string('token', 80)->unique();
                    $table->string('otp_code', 10)->nullable();
                    $table->timestamp('otp_expires_at')->nullable();
                    $table->timestamp('otp_verified_at')->nullable();
                    $table->string('signature_type', 30)->nullable();
                    $table->longText('signature_image')->nullable();
                    $table->string('typed_signature', 180)->nullable();
                    $table->boolean('accepted_terms')->default(false);
                    $table->string('status', 30)->default('pendiente')->index();
                    $table->text('rejection_reason')->nullable();
                    $table->timestamp('viewed_at')->nullable();
                    $table->timestamp('signed_at')->nullable();
                    $table->string('ip_address', 64)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->string('geolocation', 120)->nullable();
                    $table->string('signer_hash', 64)->nullable();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('signature_audit_logs')) {
                Schema::create('signature_audit_logs', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('envelope_id')->index();
                    $table->unsignedBigInteger('signer_id')->nullable()->index();
                    $table->string('event', 60)->index();
                    $table->text('description')->nullable();
                    $table->string('ip_address', 64)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->string('event_hash', 64)->nullable();
                    $table->timestamp('created_at')->useCurrent();
                });
            }
        } catch (\Throwable $e) {
        }
    }

    public static function resetSchemaCache(): void
    {
        self::$schemaChecked = false;
    }

    public function signers()
    {
        return $this->hasMany(SignatureSigner::class, 'envelope_id')->orderBy('signing_order')->orderBy('id');
    }

    public function auditLogs()
    {
        return $this->hasMany(SignatureAuditLog::class, 'envelope_id')->orderBy('id');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status ?: 'pendiente'] ?? self::STATUS_META['pendiente'];
    }

    public function docTypeMeta(): array
    {
        return self::DOC_TYPES[$this->document_type ?: 'contrato'] ?? self::DOC_TYPES['contrato'];
    }

    public function signedCount(): int
    {
        return $this->signers->where('status', 'firmado')->count();
    }

    public function totalSignersCount(): int
    {
        return $this->signers->count();
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast() && $this->status !== 'completado';
    }

    public static function generateCode(): string
    {
        $prefix = 'FRM-' . date('Y') . '-';
        $n = self::withTrashed()->where('code', 'LIKE', $prefix . '%')->count() + 1;
        do {
            $code = $prefix . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
            $exists = self::withTrashed()->where('code', $code)->exists();
            $n++;
        } while ($exists);
        return $code;
    }

    public function computeDocumentHash(): string
    {
        $payload = implode('|', [
            (string) $this->code,
            (string) $this->title,
            (string) $this->signable_type,
            (string) $this->signable_id,
            sha1((string) $this->document_html_snapshot),
            (string) $this->attachment_path,
        ]);
        $this->document_hash = hash('sha256', $payload . '|' . config('app.key', 'cmi-sign'));
        return $this->document_hash;
    }

    public function computeFinalSealHash(): string
    {
        $signerHashes = $this->signers()->orderBy('id')->pluck('signer_hash')->implode('|');
        $payload = implode('|', [
            (string) $this->code,
            (string) $this->document_hash,
            $signerHashes,
            (string) ($this->completed_at ?: now()),
        ]);
        $this->final_hash = hash('sha256', $payload . '|' . config('app.key', 'cmi-seal'));
        return $this->final_hash;
    }
}
