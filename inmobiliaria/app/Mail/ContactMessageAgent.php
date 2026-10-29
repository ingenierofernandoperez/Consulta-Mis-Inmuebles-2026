<?php
namespace App\Mail;
use App\Models\Index;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessageAgent extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $index;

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
        return $this->subject($this->subject)->view('theme.frontoffice.pages.gracias-por-contactarme.index')
                    ->with([
                        'type_form' => $this->index->type_form->name,
                        'name' => $this->index->name,
                        'phone' => $this->index->phone,
                        'email' => $this->index->email,
                        'subject' => $this->index->type_form->name,
                        'message' => $this->index->message,
                        'redirect' => 'consultamisinmuebles@gmail.com',
                        'address_ip' => $this->index->address_ip,
                    ]);
    }
}
