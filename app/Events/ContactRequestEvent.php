<?php

namespace App\Events;

use App\Models\Property;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ContactRequestEvent
{
    use Dispatchable, SerializesModels /* InteractsWithSockets */;

    /*
        - 'Dispatchable' permet de rajouter des méthodes static pour pouvoir dispatcher l'évènement
        - 'SerializesModels' permet d'expliquer comment serializer les models
        - 'InteractsWithSockets' permet de gérer les évènements qui ont attré au socket    
    */

    /**
     * Create a new event instance.
     */
    public function __construct(public Property $property, public array $data)
    {
    }

    /*
     * Websocket
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     *
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
    */
}
