<?php

namespace App\Listeners;

use App\Events\ContactDispatched;
use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class MessageContactDispatched
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(ContactDispatched $event)
    {
        $event->contact;
    }
}
