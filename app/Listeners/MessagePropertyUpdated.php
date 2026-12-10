<?php

namespace App\Listeners;

use App\Events\PropertyUpdated;
use App\Mail\AlertaInmuebleActualizado;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MessagePropertyUpdated
{
    public function handle(PropertyUpdated $event)
    {
        if (!$event->property) {
            return;
        }

        try {
            $mail = Mail::to($event->email);

            $agentEmail = optional($event->property->agent)->email;
            if ($agentEmail && filter_var($agentEmail, FILTER_VALIDATE_EMAIL) && strtolower($agentEmail) !== strtolower($event->email)) {
                $mail->cc($agentEmail);
            }

            $mail->send(new AlertaInmuebleActualizado($event->property, $event->actor));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar correo AlertaInmuebleActualizado: ' . $e->getMessage(), [
                'property_id' => $event->property->id,
                'code' => $event->property->code,
            ]);
        }
    }
}
