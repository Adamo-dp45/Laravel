<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PostCreatedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    /*
        - On peut envoyer en params des tableaux, des choses facilement serializable ou des model qui le sont à travers le trait 'SerializesModels'
    */

    /**
     * Create a new event instance.
     */
    public function __construct(
        public array $posts // 'public' pour que ça passe dans l'évènement
    )
    {
        //
    }

    /**
     * Permet d'envoyer un évènement sur un canal
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('chan-demo')
            // new PrivateChannel('channel-name'),
        ];
    }

    /*
     * Permet d'envoyer spécifiquement des choses
     *
        public function broadcastWith(): array
        {
            return [
                'title' => $this->posts['title'] -- On veut qu'il broadcast seulement le titre de l'article
            ];
        }
    */
}
