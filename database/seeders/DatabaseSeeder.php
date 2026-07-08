<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Option;
use App\Models\Post;
use App\Models\Property;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents; -- On peut désactiver les évènements sur les models en utilisant ce trait pour avoir un seeding plus rapide

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create(); // Va créer 10 utilisateurs en base de données
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin')
        ]);
        // Dans le cadre des factory le système de $fillable est désactiver
        User::factory()->unverified()->create(); // Pour créer un utilisateur non vérifié
        $options = Option::factory(10)->create();
        Property::factory(50)
            ->hasAttached($options->random(5)) // On vas en prendre 5 aléatoirement - ManyToMany
            ->create();

        $tags = Tag::factory(15)->create();
        Category::factory(5)->create()->each(function($category) use ($tags) {
            Post::factory(10)
                ->hasAttached($tags->random(10))
                // ->for(Category::factory()->create()) -- Ou.. Chaque article crée génère une categorie automatiquement
                ->create([
                    'category_id' => $category->id // -- Ici chaque catégorie crée genère 10 articles qui lui sont associés
                ]);
        });

        // Comment::factory( );

        // Ou .. Une catégorie au hasard pour chaque article
        // Category::factory(5)->create();
        // $categories = Category::all();
        // Post::factory(50)->create()->each(function ($post) use ($categories) {
        //    $post->category_id = $categories->random()->id;
        //    $post->save();
        // });

        // User::factory()->create([
        //    'name' => 'Test User', // Si je spécifié certains attributs pour écraser ceux du factory
        //    'email' => 'test@example.com',
        // ]);

        // $user = DB::table('users')->insert([]); -- Insertion
        // $userId = DB::table('users')->insertGetId([]); -- Retourne l'id

        // $this->call(UserTableSeeder::class); -- Permet d'appeler un autre seeder
    }
}
