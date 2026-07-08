<?php

namespace App\Service;

use League\Glide\Urls\UrlBuilder;
use League\Glide\Urls\UrlBuilderFactory;

class ImagePathGenerator {

    private UrlBuilder $urlBuilder;

    public function __construct(string $signature) // Pour l'utiliser de cette manière il faut créer un provider pour l'initialiser - GlideProvider
    {
        $this->urlBuilder = UrlBuilderFactory::create('/image/', $signature); // Le chemin de base pour les images
    }

    public function generate(string $path, int $width, int $height): string
    {
        // $urlBuilder = UrlBuilderFactory::create('/image/'); -- Le chemin de base pour les images
        return $this->urlBuilder->getUrl($path, ['w' => $width, 'h' => $height, 'fit' => 'crop']);
    }
}