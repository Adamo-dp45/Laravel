<?php

namespace App\Data;

use App\Models\Post;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Lazy;
use Spatie\LaravelData\Optional;

class PostData extends Data
{
    // -- On peut étendre de 'Dto' pour représenter des données plus simple qui n'ont pas besoin d'être hydrater dépuis des models

    public function __construct(
        #[Min(3)]
        public string $name,
        public string $unit,
        public CarbonImmutable $created_at,
        public ?UploadedFile $image_file,
        public UploadedFile|Optional $image, // 'Optional' permet de représenter une abscence de valeur, un donnée optionel ne sera exporter si elle n'a été définie, mais dans ce cas dans notre condition on doit vérifier l'instanceof de la donnée
        public Lazy|string $url = '' // On voit qu'il sort mais il va falloir qu'on l'initialise, 'Lazy' permet de n'afficher le champ que si on l'inclus dans notre controller
    ) {}

    /*
        - On peut créer nos propres règle de validation dans la méthode rules ou au travers des attributs
    */

    public static function fromModel(Post $post): self
    {
        return self::from( // Pour rajouter des données supplémentaires
            $post,
            [
                // 'url' => $post->imageUrl(),
                'url' => Lazy::create(fn() => $post->imageUrl()), // Dans certaines situation on peut vouloir ne pas charger cette donnée la, typiquement ça fais appelle à une relation et on peut vouloir l'affiché que si la relation est appelé
                // 'url' => Lazy::whenLoaded('media', $post, fn() => $post->imageUrl()) -- Pour afficher la donnée seulement si la relation est charger, 'media' non de la relation et le model concerné $post
            ]
        );
    }

    // -- Pour l'utiliser avec Typescript voir documentation
}