<?php

namespace App\Mail;

use App\Models\BonLivraison;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;

class BonLivraisonMail extends Mailable
{
    use Queueable, SerializesModels;
    public $pdfFilePath;
    public $name;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct( $pdfFilePath ,$name)
    {
        $this->pdfFilePath = $pdfFilePath;
        $this->name = $name;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            from: new Address('mohamedstage2023@gmail.com', $this->name),
            subject: 'Bon Livraison Mail',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.bonLivraison',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [
            Attachment::fromPath($this->pdfFilePath)
             ->as($this->name)
             ->withMime('application/pdf'),
        ];
    }
}
