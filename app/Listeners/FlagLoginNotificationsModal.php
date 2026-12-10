<?php

namespace App\Listeners;

use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class FlagLoginNotificationsModal
{
    /**
     * Al iniciar sesión (correo/contraseña o proveedor social), sincroniza
     * notificaciones masivas/por rol y habilita el modal de bienvenida/avisos.
     *
     * @param  \Illuminate\Auth\Events\Login  $event
     * @return void
     */
    public function handle(Login $event): void
    {
        try {
            if ($event->user instanceof User) {
                SystemNotification::syncForUser($event->user);
                session()->put('show_login_notifications_modal', true);
            }
        } catch (\Throwable $e) {
            Log::warning('No se pudo sincronizar notificaciones al iniciar sesión: ' . $e->getMessage());
        }
    }
}
