<?php

namespace App\Http\Controllers;

use App\Badge\Badge;
use App\Badge\BadgeUnlockedNotification;
use App\Data\PostData;
use App\Events\PostCreatedEvent;
use App\Jobs\ProcessImage;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Property;
use App\Models\User;
use App\Weather;
use Firebase\JWT\JWT;
use Illuminate\Auth\AuthManager;
use Illuminate\Cache\Repository;
use Illuminate\Cookie\CookieJar;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\Factory;
use Inertia\Inertia;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;
use Laravel\Sanctum\NewAccessToken;
use Response;

class HomeController extends Controller
{
    public function __construct(/* private Weather $weather */)
    {
    }

    public function home(
        /* Weather $weather */
        AuthManager $auth,
        CookieJar $cookie,
        Repository $repository,
        Redirector $redirector,
        Factory $view
    ): View
    {
        /* - Pour créer un enregistrement
            User::create([
                'name' => 'Adam',
                'email' => 'adam@gmail.com',
                'password' => Hash::make('adam')
            ]);

            $user = User::first(); -- Casting dans 'User'
            $user->password = 'adam';
            $user->syncChanges(); -- Permet de syncroniser les changements
            dd($user, $user->password) -- On obtient dans attributes de user le hash du mot de passe et pour le password il sera vide

            dd($auth->user()) -- Permet aussi de récupérer l'authentification, app('auth') permet d'avoir le 'AuthManager'
            dd($cookie) -- Permet de récuperer les informations sur les cookies
            abort(404); -- Permet de throw une exception

            return $redirector->route('index'); -- Permet de rediriger en utilisation l'injection de dépendance
            $view->make('auth.login'); -- !! pour la vue

            Session::flash('success', 'Merci'); -- Permet aussi de faire un flash
        */

        app(Weather::class); // Pour avoir une instance de cette class ou le faire dans le constructeur, va le construire grâce au service provider

        /* - Cache
            $result = Cache::get('weather') -- Pour récupérer une valeur, ou $repository
            if($result) {
                return $result
            }
            Cache::set() -- Pour définir une valeur
        */

        $properties = Property::with('pictures')->orderBy('created_at', 'desc')->available(false)->limit(4)->get(); // recent() - Si je veux utiliser ce scope

        /*
            $badge = Badge::create([
                'name' => 'Bssss',
                'action' => 'Bssss',
                'action_count' => 2,
            ]);
            $user = Auth::user();
            Comment::factory(3)->create([
                'user_id' => $user->id
            ]);
            $user->badges()->attach($badge);
            $user->notify(new BadgeUnlockedNotification($badge));
        */
        /*
            $comments_count = $user->comments()->count();
            $badge = Badge::where('action', 'comment') -- Pour trouver un badge qui correspond cet action et l'action_count correspond au nombre de commentaire de l'utilisateur
                ->where('action_count', $comments_count)
                ->first();
            dd($badge);
            if($badge && !$badge->isUnlockedFor($user)) {
                $user->badges()->attach($badge); -- On débloque le Badge
                $user->notify(new BadgeUnlockedNotification($badge));
            }
        */

        // -- Jwt - Système de présence -- //
        $user = $auth->user();
        $token = '';
        if($user) {
            $key = 'demo';
            $token = [
                'id' => $user->id,
                'name' => $user->name,
                'exp' => time() + 60 // Le temps d'expiration
            ];
            $token = JWT::encode($token, $key, 'HS256');
        }

        return view('index', [
            'properties' => $properties,
            'token' => $token
        ]); // 'view' nom du dossier . fichier
    }

    public function filemanager(): View
    {
        return view('package/filemanager', []);
    }

    public function data(/* PostData $postData */)
    {
        /*
            dd($postData); -- On peut injecter cet objet et il va automatiquement valider que les données sont juste et on peut l'utiliser à la place de l'objet request
            $postData->toArray(); -- Pour avoir les données validés sous forme de tableau
            if($postData->image_file) { -- On n'a pas besoin de faire la condition instanceof
            }

            - Si on tombe sur une erreur ou la date renvoyé par le formulaire est non comprise par le système on vas 'config/data.php' - date_format
        */

        /*
            $post = Post::first();
            $post->load('media') -- On charge la relation ce qui vas permet d'affiche le champ si on n'a utiliser 'whenLoaded' du Lazy dans PostData et on n'utilise pas le 'include'
            return PostData::from($post)->include('url'); -- include pour demander le champ 'url'

            $posts = Post::limit(3)->get();
            $posts = Post::paginate(3);
            return PostData::collect($posts); -- Pour lui envoyer une collection
        */

        $data = [
            'name' => 'Farine',
            'unit' => 'g',
            'created_at' => '2025-01-05T12:00:00+02:08'
        ];
        /*
            dd(PostData::from($data));
            dd(PostData::getValidationRules($data)); -- Va être capable de générer les règles de validations
            dd(PostData::validateAndCreate($data)); -- Si nos données ne sont correcte ça va générer une erreur
        */
        return PostData::from($data);
    }

    public function echo()
    {
        $event = new PostCreatedEvent([
            'name' => 'post' // Si on a besoin de paramètres supplémentaires
        ]);
        // event($event); -- broadcast à tous le monde
        broadcast($event)->toOthers(); // 'toOthers' pour ne pas broadcast à l'émetteur, celui connecté au moment ou l'évènement est émis, si on soumet un formulaire de manière classique pour émettre ça peut poser des problèmes donc il est préférable de le faire en javascript
    }

    public function image(Request $request)
    {
        // -- Intervention image laravel -- //
        /*
            $upload = $request->file('image');
            $image = Image::read($upload)->resize(300, 200);
            Storage::put(
                Str::random() . '.' . $upload->getClientOriginalExtension(), -- Un nom aléatoire
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );

            - On peut faire un macro de réponse qui permet d'encoder une ressource image et de la convertir en réponse http en une seule étape et gère automatiquement les entêtes http de la réponse qui correspondent à l'image et au format de sortie souhaité

            $image = Image::read(Storage::get('panel.jpg'))->scale(300, 200);
            return response()->image($image, Format::WEBP, quality: 65);
        */

        // -- Horizon -- //
        $time = microtime(true);
        $directory = Storage::disk('public')->path('blog'); // Ou 'storage_path('app/public/blog')'
        $images = array_merge(
            glob("$directory/*.jpg"), // 'glob' pour trouver tous les fichiers dans ce dossier
            glob("$directory/*.png")
        );
        foreach($images as $image) {
            ProcessImage::dispatch($image, 'large', 1000); // 'dispatch' pour l'envoyer dans la fil d'attente
            ProcessImage::dispatch($image, 'medium', 500, 500);
            ProcessImage::dispatch($image, 'small', 250, 250);
        }

        return 'Processus géré en ' . round(microtime(true) - $time, 2) . ' s';
    }

    public function inertia()
    {
        /*
            - 'render' permet de rendre une vue inertia, prend en 1er param un composant
        */
        return Inertia::render('Home', [ // Dans notre cas on vas demandé au front de rendre un composant
            'name' => Str::random(10),
            'date' => new \DateTime() // 'DateTime' va automatiquement être serializé
        ]);
    }

    public function demo()
    {
        return Inertia::render('Demo');
    }

    public function sanctom(Request $request): array
    {
        $tokenName = $request->token_name; // Un moyen pour générer un token !!
        /**
         * @var NewAccessToken
         */
        $token = $request->user()->createToken($tokenName);
        return [
            'token' => $token->plainTextToken // 'plainTextToken' pour avoir la valeur en clair du jeton
        ];
    }

    public function passport(int $userId)
    {
        $user = User::find($userId);
        /**
         * @var Client
         */
        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient(
            user: $user,
            name: 'App',
            redirectUris: ['http://localhost:8000/oauth/redirect'],
            confidential: false,
            enableDeviceFlow: true
        );
        /*
            $clients = $user->oauthApps()->get(); -- Pour récupérer tous les clients de l'utilisateur
            $client->id -- L'identifiant du client
            $client->plainSecret -- Le secret du client
        */
        dd($client->id, $client->plainSecret);
    }

    public function redirect(Request $request)
    {
        $request->session()->put('state', $state = Str::random(40));
        $query = http_build_query([
            'client_id' => '019b1948-6d11-717b-ae8a-e90e7a6dbaca',
            'redirect_uri' => 'http://localhost:8000/oauth/redirect',
            'response_type' => 'code',
            // 'scope' => 'user:read orders:create', -- Si on n'a configurer les scopes
            'state' => $state,
            // 'prompt' => 'none'
        ]);
        return redirect('http://localhost:8000/oauth/authorize?' . $query);
    }
}
