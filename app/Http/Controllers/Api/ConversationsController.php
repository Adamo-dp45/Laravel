<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageRecieved;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /*
            - On recupère le 'Request' car dans le cas d'un controller d'api on récupère l'utilisateur depuis la requête
        */
        $users = User::select(['name', 'id'])->where('id', '!=', $request->user()->id)->get();
        return response()
            ->json([
                'conversations' => $users
            ])
        ;
    }

    public function show(Request $request, User $user)
    {
        $users = User::select(['name', 'id'])->where('id', '!=', $request->user()->id)->get();
        return [
            'messages' => array_reverse($users->toArray())
        ];
    }

    public function store(User $user, StoreMessageRequest $request)
    {
        $message = Message::create([
            'content' => $request->get('content'),
            'from_id' => $request->user()->id, // Lui qui envoi le message
            'to_id' => $user->id, // Lui qui reçoit
            'created_at' => Carbon::now() // La date du jour
        ]);
        broadcast(new MessageEvent($message));

        return [
            'message' => $message
        ];
    }

}
