<?php

use App\Http\Middleware\ApiCustomMiddleware;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\HTMXMiddleware;
use App\Http\Middleware\SetLocaleFromUrl;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(['/api/folders/*', 'mcp']); // Permet de désactiver le csrf token pour une route
        // $middleware->prepend(SetLocaleFromUrl::class); -- Un middleware global aussi
        $middleware->append(HTMXMiddleware::class); // Ou.. middleware global appliqué à toutes les requêtes
        // $middleware->append(ApiCustomMiddleware::class);
        $middleware->alias([ // Alias pour le middleware
            'api:token' => ApiCustomMiddleware::class
        ]);

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
