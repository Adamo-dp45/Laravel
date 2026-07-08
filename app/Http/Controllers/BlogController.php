<?php

namespace App\Http\Controllers;

use App\Forms\PostForm;
use App\Http\Requests\BlogFilterRequest;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\FormPostRequest;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Inertia\Inertia;
use Kris\LaravelFormBuilder\FormBuilder;

class BlogController extends Controller
{
    public function __construct(private FormBuilder $formBuilder)
    {
    }

    public function index(Request $request/*, BlogFilterRequest $blogFilterRequest */): View /*: Paginator */
    {
        /*
            'BlogFilterRequest' en faisant ça plus besoin d'utiliser le 'Validator' ici, va valider automatiquement, utiliser les champs au niveau du body ou des paramètre dans l'url, si '?title=ddddd' et que c'est valide, nous laisse passer
            $blogFilterRequest->validated(); -- Nous renvoi les données qui ont été validé
        */

        $validator = Validator::make([ // Permet de valider les données
            'id' => '',
            'title' => 'titre'
        ], [
            'id' => 'required|numeric',
            'title' => 'required|min:2|max:10', // Ou utiliser un tableau ['required', 'regex:']
            'dd' => [Rule::unique('posts')->ignore(2)] // Doit être unique dans la table posts, ignore le model qui l'id 2 - 'unique:posts'
        ]);
        /*
            $validator->failed(); -- Permet de renvoyer un boolean pour dire si Oui ou Non ça échoue
            $validator->errors(); -- !! une listes des messages d'erreurs
            $validator->validated(); -- !! un tableau correspondant au données qui ont été validé, si on ne valide pas champs il ne l'enverrai pas, et si un champ pose une erreur de validation, il renvoi une 'ValidationException' qui redirige vers la page précédente, Si on s'attend a avoir du json il nous envoi l'erreur en json
        */

        // --- Category --- //
        /*
            $post = Post::find(2);
            $post->category_id = 2; | $post->category()->associate($category);
            $post->save(); -- Va fonctionner, on peut le faire dans le model Post et j'aimerais que lorsque je récupère un article, pouvoir récupérer la catégorie associées

            -- $post->category->name - Grâce à la méthode 'category' dans 'Post', mais le problème avec cette façon est que dans le requête il récupère d'abord l'article ensuite fais une autre requête pour récupérer sa catégorie associée n+1
            $posts = Post::with('category')->get(); -- 'Eager loading' permet de précharger une relation, va faire une seule requête

            -- On peut aussi faire une relation inversé au niveau de 'Category'
            $category = Category::find(2); $category->posts; -- Va me donner les articles associés
            - On peut asusi $category->posts()->where('id', '>', '10')->get(); -- Va donner les articles avec un id supperieur 10 et qui sont liée à la categorie
        */

        // --- Tag --- //
        /*
            - Dans les deux models, on vas créer et associés des tags pour notre article
            $post = Post::find(1);
            $post->tags()->createMany([[
                'name' => 'Tag 1'
            ], [
                'name' => 'Tag 2'
            ]]); -- Va créer les tags et les assoiciés à mon article en insérant dans la table de liaison post_tag
            $post->tags(); -- Va me donner un tableau contenant l'ensemble de mes tags, ou $post->tags()->where('.')->get()

            -- Attachés ou déttaché un tag
            $post->tags()->detach([1, 2]); -- 'detach' prend en params un tableau d'id ou un id et va détaché le tag
            $post->tags()->attach(1); -- && va attaché le ou les tags
            $post->tags()->sync([1, 2]); -- Va syncorniser si on mais [] va tous déttacher, [1] ajoute seulement le 1, [1, 2] ajoute les deux
            -- On veut récupérer tous les articles qui ont au moins un tag
            Post::has('tags', '>=', '1')->get(); -- 2 si on veut deux tags dans ce cas il fera un count

        */

        $posts = Post::with('tags', 'category')->paginate(4); // On a préchargé les relations
        return view('blog.index', [
            'posts' => $posts
        ]);
    }

    public function admin()
    {
        return view('blog.admin', [
            'posts' => Post::paginate(25)
        ]);
    }

    public function show(Post $post, Request $request): RedirectResponse|View
    {
        /*
            $post a été automatiquement injecter dans l'objet request dd($request->post)|$request->rote()->parameter('post') va être rempli avec mon Post
            $post = Post::findOrFail($id); -- On peut l'éviter grâce au model binding
            if($post->slug !== $slug) {
                return to_route('blog.show', ['slug' => $slug, 'post' => $post]);
            }
        */
        return view('blog.show', [
            'post' => $post,
            'comments' => Comment::all()
        ]);
    }

    public function new(): View
    {
        $post = new Post(); // Pour pouvoir inclure le fichier form.blade.php
        $post->title = 'Bonjour';

        $form = $this->getForm();

        return view('blog.new', [
            'post' => $post,
            'form' => $form,
            'categories' => Category::select('id', 'name')->get(),
            'tags' => Tag::select('id', 'name')->get()
        ]);
    }

    /**
     * Pour la validation de données
     */
    public function formBuilderPost(Request $request)
    {
        // $post = new Post();
        $form = $this->getForm(); // ($post)
        $form->redirectIfNotValid(); // Va rediriger en cas d'erreur, sinon il exécute le code suivant
        // $post->save();
        $form->getModel()->save();
        // $post->tags()->sync($request->get('tags')); -- Pour la partie update
        return redirect()->route('posts.index');
    }

    private function getForm(?Post $post = null)
    {
        $post = $post ?: new Post();
        return $this->formBuilder->create(PostForm::class, [
            'method' => 'POST',
            // 'url' => route(''), -- Route
            'model' => $post, // Pour avoir des valeurs par défaut
            'data' => [ // 'Auth' ou sécurité
                'admin' => true
            ]
        ]);
    }

    public function store(FormPostRequest $request): RedirectResponse
    {
        /*
            - On vas tomber sur une erreur de type 419 | Page Expired car par defaut laravel à des middelweares qui font des traitements avant de repondre, celui qui pose cette erreur est le 'VerifyCsrfToken', pour resoudre le problème il suffit d'utiliser une directive @csrf dans le formulaire

            dd($request->all());
        */

        /*
            $post = Post::create([
                'title' => $request->input('title'),
                'content' => $request->input('content'),
                'slug' => Str::slug($request->input('title')),
            ]);
        */
        $post = new Post();
        $post = Post::create($this->extractData($post, $request)); // Pour récupèrer seulement toutes les méthodes qui ont été validés
        $post->tags()->sync($request->validated('tags'));

        return redirect()->route('blog.show', ['post' => $post->slug])->with('success', 'L\'article a bien été sauvegarder'); // flash = with
    }

    public function edit(Post $post)
    {
        return view('blog.edit', [
            'post' => $post,
            'categories' => Category::select('id', 'name')->get(),
            'tags' => Tag::select('id', 'name')->get()
        ]);
    }

    public function update(Post $post, FormPostRequest $request): RedirectResponse
    {

        $post->update($this->extractData($post, $request));
        $post->tags()->sync($request->validated('tags'));
        return redirect()->route('blog.edit', ['post' => $post])->with('success', 'L\'article a bien été modifié');
    }

    private function extractData(Post $post, FormPostRequest $request): array
    {
        $data = $request->validated();
        /**
         * @var UploadedFile|null
         */
        $image = $request->validated('image'); // filesystems - disks : Pour la configuration
        if($image === null || $image->getError()) {
            return $data;
        }

        if($post->image) { // -- Suppression
            Storage::disk('public')->delete($post->image); // 'disk public' car c'est celui qu'on a choisi
            // Storage::disk('public')->path(); -- Permet d'avoir le chemin de l'url si on veut faire du rédimentionnemnt
        }

        $imagePath = $image->store('blog', 'public'); // Le chemin blog/, dossier public (disks - filesystems)
        // ->storeAs() - Permet de sauvegarder le fichier mais avec un nom particulier
        $data['image'] = $imagePath; // Ensuite on rend le champ fillable dans 'Post' et on créer une migration pour rajouter le champ
        return $data;
    }

    public function tags($id) // Mieux vaux le faire par le slug
    {
        $tag = Tag::where('id', $id)->first();
        $posts = $tag->posts()->get(); // On pourais utilisé le ->paginate()
        dump($posts); // On n'aura que les articles qui correspondent à ce tag
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        return to_route('blog.admin')->with('success', 'L\'article à été supprimé');
    }

    // -- Inertia -- //
    public function inertia()
    {
        $posts = Post::all();
        return Inertia::render('Post/PostIndex', [
            'posts' => Inertia::scroll(fn() => Post::paginate()) // 'scroll' va servir pour le défilement infini
        ]);
    }

    public function inertiashow(Post $post)
    {
        Session::flash('success', 'Merci'); // Dans le cas d'une session laravel nous renvoi une propriété 'errors' (Preview de l'inspecteur sur la page appellé) au composant qui est fais automatiquement par inertia que s'il y'a des erreurs dans la session il les envoi dans notre vue pour adapter les choses, pour envoyer d'autre propriétés on le fais dans le 'HandleInertiaRequests'
        return Inertia::render('Post/PostShow', [
            'post' => $post->toArray() // On peut l'envoyer directement et il va être serializé mais on doit penser n'envoyer que les données importants, 'toArray' si on veut convertir en tableau
        ]);
    }

    public function contact(Post $post, ContactRequest $request)
    {
        // Mail::send();
        return redirect()->back()->with('success', 'Votre message a bien été envoyé');
    }

}
