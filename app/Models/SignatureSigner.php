<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SignatureSigner extends Model
{
    use HasFactory;

    protected $table = 'signature_signers';

    protected $fillable = [
        'envelope_id',
        'signing_order',
        'role_label',
        'name',
        'doc_type',
        'doc_number',
        'email',
        'phone',
        'token',
        'otp_code',
        'otp_expires_at',
        'otp_verified_at',
        'signature_type',
        'signature_image',
        'typed_signature',
        'accepted_terms',
        'status',
        'rejection_reason',
        'viewed_at',
        'signed_at',
        'ip_address',
        'user_agent',
        'geolocation',
        'signer_hash',
    ];

    protected $casts = [
        'accepted_terms' => 'boolean',
        'otp_expires_at' => 'datetime',
        'otp_verified_at' => 'datetime',
        'viewed_at' => 'datetime',
        'signed_at' => 'datetime',
    ];

    public function envelope()
    {
        return $this->belongsTo(SignatureEnvelope::class, 'envelope_id');
    }

    public static function generateToken(): string
    {
        do {
            $tok = Str::random(48);
        } while (self::where('token', $tok)->exists());
        return $tok;
    }

    public function publicSigningUrl(): string
    {
        return route('frontoffice.firma.sign', $this->token);
    }

    public function whatsappInviteUrl(): string
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $this->phone);
        if (strlen($cleanPhone) === 10 && substr($cleanPhone, 0, 1) === '3') {
            $cleanPhone = '57' . $cleanPhone;
        }
        $envTitle = optional($this->envelope)->title ?: 'Documento Oficial';
        $envCode = optional($this->envelope)->code ?: '';
        $text = "Hola {$this->name}, Consulta Mis Inmuebles S.A.S. te invita a revisar y firmar electrónicamente (Ley 527/1999 y Decreto 2364/2012) el documento \"{$envTitle}\" (Radicado {$envCode}) en calidad de {$this->role_label}.\n\nIngresa a tu enlace seguro personal:\n" . $this->publicSigningUrl();
        $base = $cleanPhone ? ('https://wa.me/' . $cleanPhone) : 'https://wa.me/';
        return $base . '?text=' . rawurlencode($text);
    }

    public function computeSignerHash(): string
    {
        $payload = implode('|', [
            (string) $this->envelope_id,
            (string) $this->role_label,
            (string) $this->name,
            (string) $this->doc_type,
            (string) $this->doc_number,
            (string) $this->signed_at,
            (string) $this->ip_address,
            sha1((string) ($this->signature_image ?: $this->typed_signature)),
        ]);
        $this->signer_hash = hash('sha256', $payload . '|' . config('app.key', 'cmi-signer'));
        return $this->signer_hash;
    }
}
