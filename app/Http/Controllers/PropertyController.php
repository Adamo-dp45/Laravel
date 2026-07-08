<?php

namespace App\Http\Controllers;

use App\Events\ContactRequestEvent;
use App\Http\Requests\PropertyContactRequest;
use App\Http\Requests\SearchPropertyRequest;
use App\Jobs\DemoJob;
use App\Mail\PropertyContactMail;
use App\Models\Property;
use App\Models\User;
use App\Notifications\ContactRequestNotification;
use Illuminate\Events\Dispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class PropertyController extends Controller
{
    public function index(SearchPropertyRequest $request)
    {
        $query = Property::query()->with('pictures')->orderBy('created_at', 'desc');
        if($request->validated('price')) {
            $query = $query->where('price', '<=', $request->validated('price'));
        }
        if($request->validated('surface')) {
            $query = $query->where('surface', '>=', $request->validated('surface'));
        }
        if($request->validated('rooms')) {
            $query = $query->where('rooms', '>=', $request->validated('rooms'));
        }
        if($request->validated('title')) {
            $query = $query->where('title', 'like', "%{$request->validated('title')}%");
        }

        $view = 'property.index';
        if($request->attributes->get('htmx-trigger')) { // Ou ->header('hx-request'), 'htmx-trigger' pour dire que c'est du htmx qui n'est pas boosté si on n'a utilisé hx-boost dans la nav, 'htmx' pour les requêtes htmx non boosté
            $view = 'property.index-htmx';
        }

        return view($view, [
            'properties' => $query->paginate(25),
            'input' => $request->validated()
        ]);
    }

    public function show(Property $property)
    {
        DemoJob::dispatch($property)->delay(now()->addSeconds(10)); // Va lancer la tâche, delay() pour donner un délai, now() methode gloable qui permet d'utiliser le type de date 'Carbon' de laravel, la tâche ne sera exécuter qu'au bout de 10s
        /*
            dispatchAfterResponse() -- Permet d'attendre que la reponse soit envoyé à l'utilisateur avant d'envoyer la tâche
            dispatchSync() -- Permet de traiter la tâche sans utiliser la fil d'attente
        */

        // -- On peut utiliser un slug
        return view('property.show', [
            'property' => $property
        ]);
    }

    public function contact(PropertyContactRequest $request, Property $property, Dispatcher $dispatcher)
    {
        // -- Emettre un évènement
        event(new ContactRequestEvent($property, $request->validated())); // Ou utiliser 'Dispatcher'
        // ContactRequestEvent::dispatch($property, $request->validated()) -- Grâce au trait 'Dispatchable'
        // ContactRequestEvent::dispatchIf() -- Permet de mettre une condition avant le dispatch

        // -- Notification
        /**
         * @var User
         */
        $user = User::first();
        $user->notify(new ContactRequestNotification($property, $request->validated())); // Grâce au trait 'Notifiable' permet d'envoyer des notifications à nos utilisateurs
        /*
            dd($user->notifications()); -- Nous liste les notifications de l'utilisateur
            dd($user->unreadNotifications()); -- Pour récupérer les notifications qui ne sont lues, ->first()->markAsRead() va changer la valeur de 'read_at' pour dire que cette notif est lue, notifications()->markAsRead() toutes lues
            ->delete() pour supprimer
        */

        Notification::route('mail', 'aleatoire@gmail.com')->notify(new ContactRequestNotification($property, $request->validated())); // Pour le canal mail envoi a .. permet d'envoyer une notif arbitraire
        // ->route('slack', 'https'); 

        // Mail::send(new PropertyContactMail($property, $request->validated())); -- Pour envoyer un email
        return back()->with('success', 'Votre demande de contact a bien été envoyé'); // 'back' retourne vers la page précédente
    }
}
