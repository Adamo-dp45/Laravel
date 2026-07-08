<?php

namespace App\Providers;

use App\Service\ImagePathGenerator;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Glide\Responses\LaravelResponseFactory;
use League\Glide\Server;
use League\Glide\ServerFactory;
use League\Glide\Signatures\Signature;

class GlideProvider extends ServiceProvider {

    public function register()
    {
        $this->app->singleton(ImagePathGenerator::class, fn() => new ImagePathGenerator(env('GLIDE_KEY'))); // On l'enregistre ensuite dans 'bootstrap/providers.php'
        $this->app->singleton(Signature::class, fn() => new Signature(env('GLIDE_KEY'))); // Si on veut faire des tests, au lieu d'utiliser SignatureFactory directement dans ImageController

        /* -- Si je veux utiliser ici au lieu de le faire dans ImageController
            $this->app->singleton(Server::class, function(Application $app) {
                $storage = $app->get(Storage::class)->disk('public');
                return ServerFactory::create([
                    'cache' => $storage->getDriver(),
                    'source' => $storage->getDriver(),
                    'cache_path_prefix' => '.cache',
                    -- 'base_url' => 'images', -- L'url de base, le chemin qu'on vas devoir retirer pour obtenir l'image, Ex /images/default.jpg - Retire /images
                    'response' => new LaravelResponseFactory($app->get(Request::class))
                ]);
            });
        */
    }
}