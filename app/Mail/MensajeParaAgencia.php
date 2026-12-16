<?php

namespace App\Mail;

use App\Models\Index;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MensajeParaAgencia extends Mailable
{
    use Queueable, SerializesModels;
    public $index;
    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct(Index $index)
    {
        $this->index = $index;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $index = $this->index;
        $senderName = ucwords(strtolower((string) $index->name));
        $typeFormName = optional($index->type_form)->name ?: 'Solicitud de Servicio';
        $agencyEmail = optional($index->agency)->email ?: 'consultamisinmuebles@gmail.com';
        $serviceName = optional($index->service)->name ?: 'Servicio Inmobiliario';

        $mail = $this->from(config('mail.from.address') ?: env('MAIL_FROM_ADDRESS'))
            ->to($agencyEmail, $typeFormName)
            ->cc('consultamisinmuebles@gmail.com')
            ->bcc('administrativa@consultamisinmuebles.com')
            ->view('mails.mensaje_para_agencia')
            ->subject('Mensaje de ' . $senderName)
            ->with([
                'type_form' => $typeFormName,
                'name' => $senderName,
                'phone' => $index->phone,
                'email' => $index->email,
                'subject' => $index->subject,
                'service' => $serviceName,
                'message' => $index->message,
                'redirect' => $index->email,
                'address_ip' => $index->address_ip,
            ]);

        if (!empty($index->email) && filter_var($index->email, FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($index->email, $senderName);
        }

        return $mail;
    }
}
