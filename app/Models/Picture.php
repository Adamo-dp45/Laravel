<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use League\Glide\Urls\UrlBuilderFactory;

/**
 * @mixin IdeHelperPicture
 */
class Picture extends Model
{
    protected $fillable = [
        'filename'
    ];

    public function getImageURL(?int $width = null, ?int $height = null): string
    {
        if($width === null) {
            return Storage::disk('public')->url($this->filename);
        }
        $urlBuilder = UrlBuilderFactory::create('/image/', config('glide.key')); // Url de base
        return $urlBuilder->getUrl($this->filename, ['w' => $width, 'h' => $height, 'fit' => 'crop']);

        // Pour la signature on n'a créer dans 'config/glide.php' - ImageController
    }

    // -- Pour supprimer les images on vas utilisé le principe des évènements au niveau du model qui sont des fonctions qu'on vas pouvoir appelé lorsqu'il y'a une opération au niveau du model
    protected static function booted()
    {
        static::deleting(function(Picture $picture) { // Avant que le model soit supprimé
            Storage::disk('public')->delete($picture->filename);
        });
    }
    // -- Quand on supprime un bien il faudra faire attention à supprimer toutes les images associées et le faire avant - PropertyController - destroy

}