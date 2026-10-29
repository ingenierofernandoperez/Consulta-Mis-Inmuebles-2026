<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlguienInteresadoEnTuInmueble extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)
            ->view('mails.contact_message')
            ->to('inmobiliaria@consultamisinmuebles.com', $this->contact->type_form->name)
            ->with([
                'type_form' => $this->contact->type_form->name,
                'name' => $this->contact->name,
                'phone' => $this->contact->phone,
                'email' => $this->contact->email,
                'subject' => $this->contact->type_form->name,
                'message' => $this->contact->message,
                'redirect' => 'info@consultamisinmuebles.com',
                'address_ip' => $this->contact->address_ip,
            ]);
    }
}
