<?php

namespace App\Events;

use App\Models\Property;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PropertyPublished
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ?Property $property = null;
    public string $email;
    public ?User $actor = null;

    /**
     * Acepta un modelo Property o un string de correo (compatibilidad heredada).
     *
     * @param  \App\Models\Property|string  $propertyOrEmail
     * @param  string|null  $email
     * @param  \App\Models\User|null  $actor
     */
    public function __construct($propertyOrEmail, ?string $email = null, ?User $actor = null)
    {
        if ($propertyOrEmail instanceof Property) {
            $this->property = $propertyOrEmail;
            $this->email = $email ?: config('mail.admin_address', 'consultamisinmuebles@gmail.com');
        } else {
            $this->property = null;
            $this->email = is_string($propertyOrEmail) && filter_var($propertyOrEmail, FILTER_VALIDATE_EMAIL)
                ? $propertyOrEmail
                : config('mail.admin_address', 'consultamisinmuebles@gmail.com');
        }

        $this->actor = $actor;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
