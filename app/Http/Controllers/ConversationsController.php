<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageRecieved;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ConversationsController extends Controller
{
    public function index(): View
    {
        $users = User::select(['name', 'id'])->where('id', '!=', Auth::user()->id)->get();
        $unread = $this->unreadCount(Auth::user()->id);
        return view('conversations/index', compact('users', 'unread'));
    }

    public function show(User $user): View
    {
        $users = User::select(['name', 'id'])->where('id', '!=', Auth::user()->id)->get();
        $from = Auth::user()->id;
        $to = $user->id;
        $messages = Message::whereRaw("((from_id = $from AND to_id = $to) OR (from_id = $to AND to_id = $from))")->orderBy('created_at', 'DESC')->with([
            'from' => function($query) { // Pour spécifier les champs à récupérer dans la relation
                return $query->select('name', 'id');
            }
        ])->paginate(5);

        $unread = $this->unreadCount(Auth::user()->id);
        if(isset($unread[$user->id])) {
            $this->readAllFrom($user->id, Auth::user()->id);
            // $unread[$user->id] = 0; -- Ou
            unset($unread[$user->id]);
        }

        return view('conversations/show', [
            'users' => $users,
            'user' => $user,
            'messages' => $messages,
            'unread' => $unread
        ]);
    }

    public function store(User $user, StoreMessageRequest $request): RedirectResponse
    {
        $message = Message::create([
            'content' => $request->get('content'),
            'from_id' => Auth::user()->id, // Lui qui envoi le message
            'to_id' => $user->id, // Lui qui reçoit
            'created_at' => Carbon::now() // La date du jour
        ]);
        $user->notify(new MessageRecieved($message)); // Permet de notifier un utilisateur mais pour que ça fonctionne il faut avoir le trait 'Notifiable' sur 'User'

        return redirect(route('conversations.show', [$user->id]));
    }

    /**
     * Permet de récupérer le nombre de message non lues de chaque conversation
     */
    private function unreadCount(int $userId)
    {
        return Message::where('to_id', $userId)
            ->groupBy('from_id') // 'groupBy' groupe par personne qui m'a envoyé des messages
            ->selectRaw('from_id, COUNT(id) as count')
            ->whereRaw('read_at IS NULL')
            ->get()
            ->pluck('count', 'from_id'); // On crée un tableau associatif - valeur,clé
    }

    /**
     * Permet de marquer tous les messages de cet utilisateur comme lues
     * @param int $userId
     * @return void
     */
    private function readAllFrom(int $from, int $to)
    {
        Message::where('from_id', $from)->where('to_id', $to)
            ->update([
                'read_at' => Carbon::now()
            ]);
    }
}
