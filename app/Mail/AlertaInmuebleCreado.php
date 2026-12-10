<?php

namespace App\Mail;

use App\Models\Property;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlertaInmuebleCreado extends Mailable
{
    use Queueable, SerializesModels;

    public Property $property;
    public ?User $actor;

    public function __construct(Property $property, ?User $actor = null)
    {
        $this->property = $property;
        $this->actor = $actor;
    }

    public function build()
    {
        return $this->subject('Nuevo Inmueble Registrado - Código ' . $this->property->code)
            ->view('mails.alerta_inmueble_creado');
    }
}
