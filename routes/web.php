<?php

use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Api\PropertyController as ApiPropertyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ConversationsController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MCPController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController as ControllersPropertyController;
use App\Models\Post;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;

$idRegex = '[0-9]+';
$slugRegex = '[a-z0-9\-]+';

/*
    - $request->all() permet de renvoyer tous les paramètre
    - $request->input() !! un seule paramètre

    - La méthode 'middleware' au niveau des routes permet de sécuriser la route
    - La méthode 'paginate' renvoi quelque chose du type 'LenghtAwarePaginator' pour plus de facilité
*/

Route::get('/', [HomeController::class, 'home']); // ->middleware('can:delete,property') permission au niveau des routes ou '->can('delete', 'property')' et on peut le faire aussi dans les vues
Route::get('/filemanager', [HomeController::class, 'filemanager'])->name('filemanager');
Route::get('/data', [HomeController::class, 'data'])->name('data');
Route::get('/tokens/create', [HomeController::class, 'sanctom'])->name('sanctom');
Route::get('/echo', [HomeController::class, 'echo'])->name('echo');
Route::post('/intervention', [HomeController::class, 'image'])->name('intervention');
Route::get('/inertia', [HomeController::class, 'inertia'])->name('inertia');
Route::get('/demo', [HomeController::class, 'demo']);
Route::get('/inertia/blog', [BlogController::class, 'inertia']);
Route::get('/inertia/blog/{post}', [BlogController::class, 'inertiashow'])
    ->where([
        'post' => $idRegex
    ]);
Route::post('/inertia/blog/{post}/contact', [BlogController::class, 'contact']);
Route::get('/passport/{user}', [HomeController::class, 'passport'])->name('passport')
    ->where([
        'user' => $idRegex
    ]);
Route::get('/redirect', [HomeController::class, 'redirect'])->name('redirect');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// --- Auth --- //
Route::get('/connexion', [AuthController::class, 'login'])->name('user.login')->middleware('guest'); // Le 'name' est une convention ici, ou si je veux 'auth.login' il faudra changer dans le middleware 'Authenticate' ou utiliser 'login' la configuration de base de laravel
Route::post('/connexion', [AuthController::class, 'doLogin'])->middleware('guest');
Route::delete('/deconnexion', [AuthController::class, 'logout'])->name('user.logout')->middleware('auth'); // Le 'name' est une convention ici

// --- Notification --- //
Route::resource('notification', NotificationController::class, ['only' => 'show']); // On n'utilisera que l'action show

// --- Blog --- //
Route::prefix('/blogs')->name('blog.')->group(function() { // 'group' permet de grouper des routes et 'prefix' pour ajouter un préfixe à leur url
    Route::get('', function (Request $request) {

        /*
            return 'Bonjour' . $request->input('name', 'Adama'); -- Si on renvoi un tableau il va repondre avec un json

            -- Pour créer un article
            $post = new Post();
            $post->title = 'Mon article';
            $post->slug = 'mon-article';
            $post->content = 'Description de mon article';
            $post->save(); -- Permet de sauvegarder l'article
            $post->delete(); -- Permet de supprimer l'article

            -- Ou
            $post = Post::create([ -- Par défaut dans laravel lorsqu'on essai de créer avec un tableau, il ne l'autorise pas, il faut lui indiquer dans le model Post - $fillable, $guarded pour les champs qui ne sont pas remplissable par un tableau
                'title' => 'Titre',
                'slug' => 'Slug'
            ]); -- Pour modifier un article on a 'update([])'

            -- Pour récupérer un article
            $post = Post::find(1); -- 'find' article par id, si n'existe pas il renvoi null, 'findOrFail' nous renvoi une erreur si il n'existe pas
            $post->title = 'Nouveau titre';
            $post->save();

            -- Pour récuépérer plusieurs articles
            $posts = Post::all(['id', 'title']);
            return $posts[0]->title; -- Pour avoir le premier article $posts->first() car ce sont des collections
            return $posts; -- 'all' pour récupérer l'ensemble des articles, on peut lui spécifié des champs

            -- Une condition
            $postWhere = Post::where('id', '>', 0)->limit(1)->get(); -- 'get' tous, 'first' premier, on peut faire aussi 'where()->update()' ou 'where()->delete()'
        */

        $paginate = Post::paginate(1, ['id', 'title']); // On peut avoir moins de champ utile pour les api
        return Post::paginate(25);
    })->name('index');

    Route::get('/{slug}-{id}', function (string $slug, string $id) {
        $post = Post::findOrFail($id);
        if($post->slug !== $slug) {
            return to_route('blog.show', ['slug' => $slug, 'id' => $id]); // Pour une redirection
        }
        return $post;
    })->where([
        'id' => '[0-9]+',
        'slug' => '[a-z0-9\-]+',
        // 'link' => '' -- \route('blog.index' /*,['slug' => '', 'id' => 1] */)
    ])->name('show');
});

Route::prefix('/blog')->name('blog.')->controller(BlogController::class)->group(function() {
    Route::get('', 'index')->name('index');
    Route::get('/new', 'new')->name('new')->middleware('auth');
    Route::post('/new', 'store')->middleware('auth');
    Route::get('/{post}/edit', 'edit')->name('edit')->middleware('auth');
    Route::patch('/{post}/edit', 'update')->middleware('auth'); // Pour faire une requête 'patch' il faut utiliser la directive '@method('PATCH')' au niveau du formulaire
    Route::get('/{post:slug}', 'show')->name('show'); // {post} pour utiliser le model binding, {post:slug} si on veut qu'il cherche l'article par le slug
});
Route::get('/admin/blog', [BlogController::class, 'admin'])->name('blog.admin');
Route::get('/tag/{id}', [BlogController::class, 'tags'])->name('posts.tags');

// --- Tp Agence --- //
Route::prefix('/admin')->middleware('auth')->name('admin.')->group(function() use ($idRegex) {
    Route::resource('property', PropertyController::class)->except(['show']); // Dans le cas d'une ressource, on ne précise pas d'action mais juste le nom du controller, va nous donner toutes les routes qui correspondent à la gestion des biens CRUD - php artisan route:list, 'except' pour définir les méthodes qu'on veut supprimer
    Route::resource('option', OptionController::class)->except(['show']);
    Route::delete('/pictures/{picture}', [PictureController::class, 'destroy'])->name('picture.destroy')->where([
        'picture' => $idRegex
    ]);
});

Route::get('/biens', [ControllersPropertyController::class, 'index'])->name('property.index');
Route::post('/biens/{property}/contact', [ControllersPropertyController::class, 'contact'])->name('property.contact')->where([
    'property' => $idRegex
]);
Route::get('/biens/{property}', [ControllersPropertyController::class, 'show'])->name('property.show')->where([
    'property' => $idRegex
]);

// --- Api Ressource --- //
Route::get('/api/property', [ApiPropertyController::class, 'index'])->name('api.property.index');
Route::get('/api/property/show', [ApiPropertyController::class, 'show'])->name('api.property.show');

// --- Glide --- //
Route::get('/image/{path}', [ImageController::class, 'show'])->name('image')->where('path', '.*');

// --- Api Filemanager --- //
Route::get('/api/folders/folders', [FolderController::class, 'index']);
Route::post('/api/folders/folders', [FolderController::class, 'store']);
Route::delete('/api/folders/folders/{folder}', [FolderController::class, 'delete'])->where(['file' => '.*']);
// -- File
Route::get('/api/folders/files', [FileController::class, 'index']);
Route::post('/api/folders/files', [FileController::class, 'store']);
Route::delete('/api/folders/files/{file}', [FileController::class, 'delete'])->where(['file' => '.*']);

// --- Messagerie interne --- //
Route::get('/conversations', [ConversationsController::class, 'index'])
    ->name('conversations')
    ->middleware('auth');
// Route::get('/conversations/{user}', [ConversationsController::class, 'index']) -- On doit commenter tous ce qui est en bas de celui là mais pas lui si on veut utiliser vue pour que quand on actualise la page ça ramène vers l'index
Route::get('/conversations/{user}', [ConversationsController::class, 'show'])
    ->name('conversations.show')
    ->middleware('can:talkTo,user'); /* 'middleware' prend en 2 params la propriété qu'il doit injecter */
Route::post('/conversations/{user}', [ConversationsController::class, 'store'])
    ->middleware('can:talkTo,user');

Route::resource('comment', CommentController::class);

// --- Fortify - RateLimiter --- //
RateLimiter::for('login', function ($request) {
    return Limit::perMinute(5)->by($request->email.$request->ip());
});

// -- Mcp -- //
Route::post('/mcp', [MCPController::class, 'entry'])->name('mcp.entry');