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
        
        $date = $index->date ? \Carbon\Carbon::parse($index->date)->translatedFormat('d \d\e F \d\e Y') : null;
        $time = $index->time ? \Carbon\Carbon::parse($index->time)->format('g:i a') : null;
        
        if ($date && $time) {
            $subject = "Cita hoy " . $date . " con hora " . $time;
        } else {
            $subject = 'Mensaje de '.ucwords(strtolower($index->name));
        }

        return $this->from(env('MAIL_FROM_ADDRESS'))
        ->cc(['gerente@consultamisinmuebles.com', $index->email])
        ->bcc('administrativa@consultamisinmuebles.com')
        ->view('mails.mensaje_para_agente')
        ->text('mails.mensaje_para_agente_plain')
        ->subject($subject)
        ->to('consultamisinmuebles@gmail.com', $index->type_form->name)
        ->with([
            'type_form' => $index->type_form->name,
            'name' => ucwords(strtolower($index->name)),
            'phone' => $index->phone,
            'email' => $index->email,
            'subject' => $index->subject,
            'date' => $index->date,
            'time' => $index->time,
            'message' => $index->message,
            'title' => $index->property->title,
            'slug' => $index->property->slug,
            'code' => $index->property->code,
            'redirect' => $index->email,
            'address_ip' => $index->address_ip,
            'attachments' => $index->attachments,
        ]);
    }
}
