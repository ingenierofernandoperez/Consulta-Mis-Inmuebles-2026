<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MassSubscriptionEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subscriberId;
    public $subscriberEmail;
    public $subscriberName;
    public $type;
    public $contentData;
    public $pdfPath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($subscriberId, $subscriberEmail, $subscriberName, $type, $contentData, $pdfPath = null)
    {
        $this->subscriberId = $subscriberId;
        $this->subscriberEmail = $subscriberEmail;
        $this->subscriberName = $subscriberName;
        $this->type = $type;
        $this->contentData = $contentData;
        $this->pdfPath = $pdfPath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Noticias Inmobiliarias - Consulta Mis Inmuebles';
        if ($this->type === 'glossary' && is_object($this->contentData)) {
            $subject = '¿Sabías Qué ' . $this->contentData->name . '?';
        } elseif ($this->type === 'faq' && is_object($this->contentData)) {
            $subject = 'Pregunta Frecuente: ' . $this->contentData->question;
        } elseif ($this->type === 'property' && is_object($this->contentData)) {
            $subject = 'Nuevo Inmueble Disponible: ' . $this->contentData->code;
        } elseif ($this->type === 'post' && is_object($this->contentData)) {
            $subject = 'Nueva Noticia: ' . $this->contentData->name;
        } elseif ($this->type === 'service' && is_object($this->contentData)) {
            $subject = 'Nuevo Servicio: ' . $this->contentData->name;
        } elseif ($this->type === 'custom' && is_array($this->contentData) && !empty($this->contentData['title'])) {
            $subject = $this->contentData['title'];
        }

        $mail = $this->from(config('mail.from.address'))
                    ->subject($subject)
                    ->view('mails.mass_subscription')
                    ->with([
                        'subscriberId' => $this->subscriberId,
                        'subscriberEmail' => $this->subscriberEmail,
                        'subscriberName' => $this->subscriberName,
                        'type' => $this->type,
                        'contentData' => $this->contentData
                    ]);

        if ($this->pdfPath && is_string($this->pdfPath) && file_exists($this->pdfPath)) {
            $mail->attach($this->pdfPath, [
                'as' => 'Ficha_Tecnica_Inmueble.pdf',
                'mime' => 'application/pdf',
            ]);
        } elseif ($this->pdfPath && is_array($this->pdfPath) && file_exists($this->pdfPath['path'])) {
            $mail->attach($this->pdfPath['path'], [
                'as' => $this->pdfPath['name'],
                'mime' => $this->pdfPath['mime'],
            ]);
        }

        return $mail;
    }
}
