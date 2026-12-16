<?php

namespace App\Mail;

use App\Models\Index;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MensajeParaAgente extends Mailable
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
        $typeFormName = optional($index->type_form)->name ?: 'Formulario de Inmueble';

        $date = $index->date ? \Carbon\Carbon::parse($index->date)->translatedFormat('d \d\e F \d\e Y') : null;
        $time = $index->time ? \Carbon\Carbon::parse($index->time)->format('g:i a') : null;

        if ($date && $time) {
            $subject = 'Cita programada ' . $date . ' a las ' . $time;
        } else {
            $subject = 'Mensaje de ' . $senderName;
        }

        $mail = $this->from(config('mail.from.address') ?: env('MAIL_FROM_ADDRESS'))
            ->to('consultamisinmuebles@gmail.com', $typeFormName)
            ->cc('gerente@consultamisinmuebles.com')
            ->bcc('administrativa@consultamisinmuebles.com')
            ->view('mails.mensaje_para_agente')
            ->text('mails.mensaje_para_agente_plain')
            ->subject($subject)
            ->with([
                'type_form' => $typeFormName,
                'name' => $senderName,
                'phone' => $index->phone,
                'email' => $index->email,
                'subject' => $index->subject,
                'date' => $index->date,
                'time' => $index->time,
                'message' => $index->message,
                'title' => optional($index->property)->title,
                'slug' => optional($index->property)->slug,
                'code' => optional($index->property)->code,
                'redirect' => $index->email,
                'address_ip' => $index->address_ip,
                'attachments' => $index->attachments,
            ]);

        if (!empty($index->email) && filter_var($index->email, FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($index->email, $senderName);
        }

        return $mail;
    }
}
