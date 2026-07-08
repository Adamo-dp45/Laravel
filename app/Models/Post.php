<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin IdeHelperPost
 */
class Post extends Model
{
    use HasFactory; // Un trait qui permet de générer des données et d'utiliser la méthode ::factory() sur nos models

    // public $password = "0000"; -- On doit l'évité dans laravel, car il pourrait poser des problème si il coinside avec une propriété, il n'y aura plus toutes la logique qui va venir modifier les attributs

    protected $fillable = [ // Permet d'autoriser la création par un tableau
        'title',
        'slug',
        'content',
        'category_id',
        'image'
    ];

    protected $guarded = [ // Permet d'indiquer les champs qui ne sont pas remplissable par un tableau

    ];

    public function category()
    {
        return $this->belongsTo(Category::class); // 'belongsTo' permet de dire que cet article appartient à une catégorie
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class); // On vas avoir plusieurs tags
    }

    /**
     * Pour générer le chemin de l'image plus simplement
     * @return string
     */
    public function imageUrl(): string
    {
        return Storage::disk('public')->url($this->image); // Si on l'utilise il faudra modifier la variable d'environnement APP_URL pour qu'il corresponde à cause de la méthode url
    }

    /*
        protected static function booted() -- Observer
        {
            static::deleting(function (Post $post) {
                if ($post->image_path) {
                    Storage::disk('public')->delete($post->image_path);
                }
            });
        }
    */
}
