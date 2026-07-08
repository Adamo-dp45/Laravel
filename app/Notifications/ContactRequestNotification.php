<?php

namespace App\Notifications;

use App\Models\Property;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private Property $property, private array $data)
    {
    }

    /**
     * Permet de spécifier quels canaux vont être utiliser pour envoyer les informations
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        /*
            if($notifiable instanceof User && $notifiable->accept_email) {
                return ['mail', 'database'];
            }
            return ['database']; -- On pourrait
        */

        return ['mail', 'database']; // Canal - Envoi par email - database : Sauvegarde les notif en base de données
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage // On peut aussi utiliser un Mailable
    {
        sleep(5); // Pour tester la fil d'attente
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Permet de serializer notre notification pour d'autre canaux, Ex bd
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array // database - $notifiable correspond au sujet sur lequel on envoi la notif, ici c'est l'utilisateur qui censé recevoir
    {
        return [
            'property_id' => $this->property->id,
            'title' => $this->property->title,
            ...$this->data
        ];
    }

}
