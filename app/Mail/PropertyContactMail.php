<?php

namespace App\Mail;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PropertyContactMail extends Mailable
{
    use Queueable, SerializesModels; // 'Queueable' peut être mis en fil d'attente pour être envoyer plutârd, 'SerializesModels' s'il y'a des model ils seront serializer

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Property $property,
        public array $data // Les propriétés qui sont public seront automatiquement accessible à la vue
    )
    {
    }

    /**
     * Permet de représenter l'email, défini à qui on vas envoyer l'email
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: ['damo45745@gmail.com'], // Le reçeveur
            replyTo: $this->data['email'], // Repondre à
            subject: 'Property Contact Mail'
        );
    }

    /**
     * Contenu de l'email
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.property.contact', // Envoyer à partir d'un markdown
            // view: 'view.name', -- Par défaut
            // html: 'nom d\'une vue' -- Pour utiliser du html
            // text: 'view.name' -- Pour envoyer simplement au format text
        );
    }

    /**
     * Pour envoyer des fichiers en plus
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
