<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlertaUsuarioRestaurado extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mails.alerta_usuario_restaurado')
        ->with([
            'name' => $this->user->name,
            'last_name' => $this->user->last_name,
            'fullname' => $this->user->fullname,
            'created_at' => $this->user->created_at,
        ]);
    }
}
