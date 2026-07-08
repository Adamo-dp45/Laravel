<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use League\Glide\Responses\LaravelResponseFactory;
use League\Glide\Responses\ResponseFactoryInterface;
use League\Glide\Server;
use League\Glide\ServerFactory;
use League\Glide\Signatures\Signature;
use League\Glide\Signatures\SignatureFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageController extends Controller
{
    public function show(Request $request, string $path, Filesystem $filesystem, Signature $signature, /*Server $server*/): StreamedResponse
    {
        $server = ServerFactory::create([
            'source' => Storage::disk('public')->getDriver(), // On n'a mis les sources et le dossier de cache au même niveau
            'cache' => Storage::disk('local')->getDriver(), // Le dossier ou le système qui va servir de cache ou '$storage->getDriver()', 'local' car on ne veut pas que les images redimenssionnées soit accessible publiquement
            'cache_path_prefix' => '.cache', // On crée un dossier .cache pour ne pas avoir déposer les images au même niveau
            'response' => new LaravelResponseFactory($request), // Permet de générer une reponse lorsqu'il va faire le traitement, implémente du 'ResponseFactoryInterface' de Glide ou implémenter nous même 'ResponseFactory'

            // 'source_path_prefix' => '/images', -- Pour ajouter ce prefix avant le chemin source - voir la doc
            'base_url' => '/image' // La partie avant l'image, le chemin qu'on vas devoir retirer pour obtenir l'image, ex '/images/default.jpg' et vas retirer '/images'
        ]); // -- Ou utiliser $server

        SignatureFactory::create(config('glide.key'))->validateRequest($request->path(), $request->all()); // Permet de valider la requête, 'config' trouve l'index 'key' dans le fichier de config 'glide.php'

        // $signature->validateRequest($request->path(), $request->all()); -- La méthode avec ImagePathGenerator

        /* - Pour supprimer le cache
            $server = app(Server::class);
            $server->deleteCache($post->image);
            -- Ou plusieurs images
            $post->images->each(function($img) use($server){
                Storage::disk('public')->delete($img->path);
                $server->deleteCache($img->path);
            });
        */

        return $server->getImageResponse($path, $request->all()); // Pour génèrer l'image, ?w=500&h=500&fit=crop&blur=20&border=10,5000,overlay
    }
}
