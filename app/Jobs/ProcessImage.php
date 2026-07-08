<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Intervention\Image\Laravel\Facades\Image;

class ProcessImage implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance
     */
    public function __construct(
        private string $imagePath,
        private string $suffix,
        private int $width,
        private ?int $height = null
    )
    {
        //
    }

    /**
     * Permet de gérer le déroulement du job
     */
    public function handle(): void
    {
        $extension = pathinfo($this->imagePath, PATHINFO_EXTENSION);
        $basename = pathinfo($this->imagePath, PATHINFO_BASENAME); // Le nom du fichier avec l'extension
        $manager = Image::read($this->imagePath);
        if($this->height) {
            $image = $manager->cover($this->width, $this->height); // 'fit()' est remplacé par 'cover()' et 'coverDown()' dans la v3
        } else {
            $image = $manager->resize($this->width, null);
        }
        $image->save(
            storage_path('dist/' . preg_replace( // 'preg_replace' pour retirer l'extension et ajouter le suffixe
                "/(\.$extension)$/",
                "_{$this->suffix}.jpg", // On convertit tout en .jpg
                $basename
            ))
        );
    }
}
