<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SignatureAuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'signature_audit_logs';

    protected $fillable = [
        'envelope_id',
        'signer_id',
        'event',
        'description',
        'ip_address',
        'user_agent',
        'event_hash',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function envelope()
    {
        return $this->belongsTo(SignatureEnvelope::class, 'envelope_id');
    }

    public function signer()
    {
        return $this->belongsTo(SignatureSigner::class, 'signer_id');
    }

    public static function record(
        int $envelopeId,
        string $event,
        string $description,
        ?int $signerId = null,
        ?string $ip = null,
        ?string $ua = null
    ): self {
        $now = now();
        $ip = $ip ?: (request() ? request()->ip() : '127.0.0.1');
        $ua = $ua ?: (request() ? substr((string) request()->userAgent(), 0, 500) : 'CLI');
        $hash = hash('sha256', implode('|', [$envelopeId, (string) $signerId, $event, $description, (string) $ip, $now->toIso8601String()]));

        return self::create([
            'envelope_id' => $envelopeId,
            'signer_id' => $signerId,
            'event' => $event,
            'description' => $description,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'event_hash' => $hash,
            'created_at' => $now,
        ]);
    }
}
