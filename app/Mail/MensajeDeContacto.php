<?php

namespace App\Mail;

use App\Models\Index;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MensajeDeContacto extends Mailable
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
        $typeFormName = optional($index->type_form)->name ?: 'Formulario De Contáctenos';
        $serviceName = optional($index->service)->name ?: 'Consulta general';
        $isAppraisal = \App\Support\AppraisalContact::isAppraisalService($index->service)
            || \App\Support\AppraisalContact::isAppraisalService($index->subject);

        $ccList = ['gerente@consultamisinmuebles.com'];
        if ($isAppraisal) {
            $ccList[] = \App\Support\AppraisalContact::EMAIL;
        }

        $mail = $this->from(config('mail.from.address') ?: env('MAIL_FROM_ADDRESS'))
            ->to($isAppraisal ? \App\Support\AppraisalContact::EMAIL : 'consultamisinmuebles@gmail.com', $typeFormName)
            ->cc(array_values(array_unique($ccList)))
            ->bcc('administrativa@consultamisinmuebles.com')
            ->view('mails.mensaje_de_contacto')
            ->subject(($isAppraisal ? '[Avalúos R.A.A.] ' : '') . 'Mensaje de ' . $senderName)
            ->with([
                'type_form' => $typeFormName,
                'name' => $senderName,
                'phone' => $index->phone,
                'email' => $index->email,
                'subject' => $index->subject,
                'date' => $index->date,
                'time' => $index->time,
                'service' => $serviceName,
                'isAppraisal' => $isAppraisal,
                'message' => $index->message,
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
