<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Inventory;
use App\Models\LegalContract;
use App\Models\SignatureAuditLog;
use App\Models\SignatureEnvelope;
use App\Models\SignatureSigner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicSignatureController extends Controller
{
    /**
     * Sala pública y segura de firma electrónica para un firmante (sin login backoffice).
     */
    public function showSigningPage(string $token)
    {
        SignatureEnvelope::ensureSchemaReady();

        $signer = SignatureSigner::with(['envelope.signers', 'envelope.agency'])
            ->where('token', $token)
            ->firstOrFail();

        $envelope = $signer->envelope;
        if (!$envelope) {
            abort(404);
        }

        if (!$signer->viewed_at) {
            $signer->viewed_at = now();
            $signer->save();
            SignatureAuditLog::record(
                $envelope->id,
                'documento_abierto',
                $signer->name . ' (' . $signer->role_label . ') abrió el enlace personal del documento.',
                $signer->id
            );
        }

        $agency = $envelope->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.frontoffice.pages.firma.sign', [
            'signer' => $signer,
            'envelope' => $envelope,
            'agency' => $agency,
        ]);
    }

    /**
     * Genera y envía código OTP de 6 dígitos (Decreto 2364 de 2012 — doble factor de identidad).
     */
    public function requestOtp(Request $request, string $token)
    {
        SignatureEnvelope::ensureSchemaReady();

        $signer = SignatureSigner::with('envelope')->where('token', $token)->firstOrFail();
        $envelope = $signer->envelope;

        if ($signer->status === 'firmado') {
            return response()->json(['success' => false, 'message' => 'Este firmante ya suscribió el documento.'], 422);
        }

        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $signer->otp_code = $otp;
        $signer->otp_expires_at = now()->addMinutes(15);
        $signer->save();

        SignatureAuditLog::record($envelope->id, 'otp_solicitado', 'Código OTP de 6 dígitos generado para ' . $signer->name, $signer->id);

        $sentEmail = false;
        if (!empty($signer->email)) {
            try {
                Mail::raw(
                    "Código de verificación OTP para Firma Electrónica — Consulta Mis Inmuebles S.A.S.\n\n"
                    . "Documento: {$envelope->title} ({$envelope->code})\n"
                    . "Tu código de verificación es: {$otp}\n"
                    . "Vigencia: 15 minutos.\n\nSi no solicitaste este código, ignora este mensaje.",
                    function ($m) use ($signer, $envelope) {
                        $m->to($signer->email, $signer->name)
                            ->subject('Código OTP de Firma Electrónica · ' . $envelope->code);
                    }
                );
                $sentEmail = true;
            } catch (\Throwable $e) {
                $sentEmail = false;
            }
        }

        return response()->json([
            'success' => true,
            'sent_email' => $sentEmail,
            'message' => $sentEmail
                ? ('Código OTP enviado a ' . $signer->email . ' (vigente por 15 minutos).')
                : 'Código OTP generado. Si no recibes correo, solicita verificación directa al asesor en WhatsApp +57 320 305 2255.',
        ]);
    }

    /**
     * Registra la firma electrónica válida bajo Ley 527/1999, Decreto 2364/2012 y CGP Art. 244.
     */
    public function submitSignature(Request $request, string $token)
    {
        SignatureEnvelope::ensureSchemaReady();

        $signer = SignatureSigner::with(['envelope.signers'])->where('token', $token)->firstOrFail();
        $envelope = $signer->envelope;

        if (!$envelope || in_array($envelope->status, ['anulado', 'rechazado'], true) || $envelope->isExpired()) {
            return back()->with('error', 'Este proceso de firma ya no se encuentra disponible (anulado o vencido).');
        }
        if ($signer->status === 'firmado') {
            return back()->with('success', 'Ya registraste tu firma electrónica en este documento.');
        }

        $validated = $request->validate([
            'confirm_doc_number' => 'required|string|max:60',
            'signature_type' => 'required|in:manuscrita,tipografica',
            'signature_image' => 'nullable|string',
            'typed_signature' => 'nullable|string|max:180',
            'otp_input' => 'nullable|string|max:10',
            'accepted_terms' => 'required|accepted',
        ], [
            'confirm_doc_number.required' => 'Debes confirmar tu número de documento de identidad.',
            'accepted_terms.accepted' => 'Debes aceptar expresamente el consentimiento de firma electrónica (Ley 527/1999 y Decreto 2364/2012).',
        ]);

        // Verificar documento si ya fue pre-cargado en el sobre
        $expectedDoc = preg_replace('/[^a-zA-Z0-9]/', '', (string) $signer->doc_number);
        $givenDoc = preg_replace('/[^a-zA-Z0-9]/', '', (string) $validated['confirm_doc_number']);
        if ($expectedDoc !== '' && strcasecmp($expectedDoc, $givenDoc) !== 0) {
            return back()->withInput()->with('error', 'El número de documento ingresado no coincide con el registrado para este firmante.');
        }

        // Verificar OTP si el sobre exige doble factor
        if ($envelope->require_otp) {
            $otpGiven = trim((string) ($validated['otp_input'] ?? ''));
            if ($otpGiven === '' || $signer->otp_code !== $otpGiven || ($signer->otp_expires_at && $signer->otp_expires_at->isPast())) {
                return back()->withInput()->with('error', 'El código OTP de verificación es inválido o ha expirado. Solicita un nuevo código.');
            }
            $signer->otp_verified_at = now();
            SignatureAuditLog::record($envelope->id, 'otp_verificado', 'OTP verificado exitosamente por ' . $signer->name, $signer->id);
        }

        $sigType = $validated['signature_type'];
        $sigImg = trim((string) ($validated['signature_image'] ?? ''));
        $typed = trim((string) ($validated['typed_signature'] ?? ''));

        if ($sigType === 'manuscrita' && strpos($sigImg, 'data:image/') !== 0) {
            return back()->withInput()->with('error', 'Por favor dibuja tu firma manuscrita en el recuadro antes de confirmar.');
        }
        if ($sigType === 'tipografica' && $typed === '') {
            $typed = $signer->name;
        }

        $signer->doc_number = $signer->doc_number ?: trim($validated['confirm_doc_number']);
        $signer->signature_type = $sigType;
        $signer->signature_image = $sigType === 'manuscrita' ? $sigImg : null;
        $signer->typed_signature = $sigType === 'tipografica' ? $typed : null;
        $signer->accepted_terms = true;
        $signer->status = 'firmado';
        $signer->signed_at = now();
        $signer->ip_address = $request->ip();
        $signer->user_agent = substr((string) $request->userAgent(), 0, 500);
        $signer->geolocation = trim((string) $request->input('geolocation', '')) ?: null;
        $signer->computeSignerHash();
        $signer->save();

        SignatureAuditLog::record(
            $envelope->id,
            'documento_firmado',
            $signer->name . ' (' . $signer->role_label . ', ' . $signer->doc_type . ' ' . $signer->doc_number . ') firmó electrónicamente (' . $sigType . '). Hash firmante: ' . $signer->signer_hash,
            $signer->id,
            $signer->ip_address,
            $signer->user_agent
        );

        // Revisar si TODOS los firmantes ya completaron su firma
        $envelope->load('signers');
        $pending = $envelope->signers->where('status', '!=', 'firmado')->count();
        if ($pending === 0) {
            $envelope->status = 'completado';
            $envelope->completed_at = now();
            $envelope->computeFinalSealHash();
            $envelope->save();

            SignatureAuditLog::record(
                $envelope->id,
                'sobre_completado',
                'Todos los firmantes suscribieron el documento. Sello final SHA-256: ' . $envelope->final_hash
            );

            // Sincronizar automáticamente el estado en Contrataciones o Inventarios!
            if ($envelope->signable_type === LegalContract::class && $envelope->signable_id) {
                $contract = LegalContract::find($envelope->signable_id);
                if ($contract) {
                    $contract->status = 'vigente';
                    $contract->signed_at = $contract->signed_at ?: now();
                    $contract->refreshVerificationHash();
                    $contract->save();
                }
            } elseif ($envelope->signable_type === Inventory::class && $envelope->signable_id) {
                $inv = Inventory::find($envelope->signable_id);
                if ($inv) {
                    $inv->status = 'firmado';
                    $inv->refreshVerificationHash();
                    $inv->save();
                }
            }
        } else {
            $envelope->status = 'parcialmente_firmado';
            $envelope->save();
        }

        return redirect()
            ->route('frontoffice.firma.sign', $signer->token)
            ->with('success', '¡Tu firma electrónica fue registrada y sellada con validez jurídica (Ley 527/1999 y Decreto 2364/2012)!');
    }

    /**
     * Permite rechazar formalmente un documento dejando constancia en bitácora.
     */
    public function rejectSignature(Request $request, string $token)
    {
        SignatureEnvelope::ensureSchemaReady();

        $signer = SignatureSigner::with('envelope')->where('token', $token)->firstOrFail();
        $envelope = $signer->envelope;

        $request->validate(['rejection_reason' => 'required|string|min:5|max:500']);

        $signer->status = 'rechazado';
        $signer->rejection_reason = trim($request->input('rejection_reason'));
        $signer->ip_address = $request->ip();
        $signer->save();

        $envelope->status = 'rechazado';
        $envelope->save();

        SignatureAuditLog::record(
            $envelope->id,
            'documento_rechazado',
            $signer->name . ' rechazó firmar. Motivo: ' . $signer->rejection_reason,
            $signer->id
        );

        return redirect()
            ->route('frontoffice.firma.sign', $signer->token)
            ->with('error', 'Has registrado el rechazo formal del documento. Se notificará a la inmobiliaria.');
    }

    /**
     * Portal público de verificación de autenticidad por Código / QR (/verificar-firma/{code}).
     */
    public function verify(string $code)
    {
        SignatureEnvelope::ensureSchemaReady();

        $envelope = SignatureEnvelope::with(['signers', 'agency'])
            ->where('code', $code)
            ->first();

        return view('theme.frontoffice.pages.firma.verify', [
            'code' => $code,
            'envelope' => $envelope,
            'agency' => optional($envelope)->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first(),
        ]);
    }
}
