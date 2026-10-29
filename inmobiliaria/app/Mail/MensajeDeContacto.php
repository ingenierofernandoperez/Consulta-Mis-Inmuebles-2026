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
        return $this->from(env('MAIL_FROM_ADDRESS'))
            ->cc('gerente@consultamisinmuebles.com')
            ->bcc('administrativa@consultamisinmuebles.com')
            ->view('mails.mensaje_de_contacto')
            ->subject('Mensaje de '.ucwords(strtolower($index->name)))
            ->to('consultamisinmuebles@gmail.com', $index->type_form->name)
            ->with([
                'type_form' => $index->type_form->name,
                'name' => ucwords(strtolower($index->name)),
                'phone' => $index->phone,
                'email' => $index->email,
                'subject' => $index->subject,
                'date' => $index->date,
                'time' => $index->time,
                'service' => $index->service->name,
                'message' => $index->message,
                'redirect' => $index->email,
                'address_ip' => $index->address_ip,
                'attachments' => $index->attachments,
            ]);
    }
}
