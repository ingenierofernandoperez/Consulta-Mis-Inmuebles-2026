<?php

namespace App\Support;

use App\Models\Service;

class AppraisalContact
{
    public const BRAND_NAME = 'Avaluador Fernando Pérez · Avalúos Certificados R.A.A.';
    public const WHATSAPP_RAW = '3108677862';
    public const WHATSAPP_E164 = '573108677862';
    public const WHATSAPP_DISPLAY = '+57 310 867 7862';
    public const EMAIL = 'avaluadorfernandoperez@gmail.com';
    public const WEBSITE_URL = 'https://www.avaluadorfernandoperez.com';
    public const WEBSITE_DISPLAY = 'www.avaluadorfernandoperez.com';

    /**
     * Determina si un servicio, objeto o texto corresponde a Avalúos Certificados.
     */
    public static function isAppraisalService($input): bool
    {
        if ($input === null || $input === '') {
            return false;
        }

        $parts = [];
        if ($input instanceof Service) {
            $parts[] = (string) ($input->name ?? '');
            $parts[] = (string) ($input->slug ?? '');
            $parts[] = (string) ($input->badge ?? '');
            if ($input->relationLoaded('type_service') || $input->type_service_id) {
                $parts[] = (string) optional($input->type_service)->name;
            }
        } elseif (is_object($input)) {
            foreach (['name', 'title', 'slug', 'subject', 'appointment_type', 'badge'] as $prop) {
                if (isset($input->{$prop})) {
                    $parts[] = (string) $input->{$prop};
                }
            }
        } elseif (is_array($input)) {
            foreach ($input as $v) {
                if (is_scalar($v)) {
                    $parts[] = (string) $v;
                }
            }
        } else {
            $parts[] = (string) $input;
        }

        $joined = mb_strtolower(implode(' ', $parts), 'UTF-8');
        $ascii = strtr($joined, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        ]);

        return (bool) preg_match('/\b(avaluo|avaluos|avaluador|avaluo_inspeccion|peritaje\s+valuatorio|r\.a\.a\.)\b/i', $ascii);
    }

    /**
     * Construye enlace directo al WhatsApp especializado de Avalúos Certificados (3108677862).
     */
    public static function whatsappUrl(?string $message = null): string
    {
        $text = trim((string) ($message ?: 'Hola Avaluador Fernando Pérez, deseo cotizar un Avalúo Certificado R.A.A.'));
        return 'https://wa.me/' . self::WHATSAPP_E164 . '?text=' . rawurlencode($text);
    }

    /**
     * Devuelve el paquete de canales de contacto apropiado (Avalúos vs Inmobiliaria general).
     */
    public static function resolveChannels(
        $serviceOrText = null,
        string $defaultWaE164 = '573203052255',
        string $defaultWaDisplay = '+57 320 305 2255',
        string $defaultEmail = 'info@consultamisinmuebles.com',
        string $defaultWebsiteUrl = 'https://consultamisinmuebles.com',
        string $defaultWebsiteDisplay = 'www.consultamisinmuebles.com'
    ): array {
        if (self::isAppraisalService($serviceOrText)) {
            return [
                'is_appraisal' => true,
                'brand' => self::BRAND_NAME,
                'whatsapp_raw' => self::WHATSAPP_RAW,
                'whatsapp_e164' => self::WHATSAPP_E164,
                'whatsapp_display' => self::WHATSAPP_DISPLAY,
                'email' => self::EMAIL,
                'website_url' => self::WEBSITE_URL,
                'website_display' => self::WEBSITE_DISPLAY,
            ];
        }

        return [
            'is_appraisal' => false,
            'brand' => 'Consulta Mis Inmuebles S.A.S.',
            'whatsapp_raw' => preg_replace('/^57/', '', $defaultWaE164),
            'whatsapp_e164' => $defaultWaE164,
            'whatsapp_display' => $defaultWaDisplay,
            'email' => $defaultEmail,
            'website_url' => $defaultWebsiteUrl,
            'website_display' => $defaultWebsiteDisplay,
        ];
    }
}
