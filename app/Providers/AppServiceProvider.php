<?php

namespace App\Providers;

use App\Badge\EventSubscriber\BadgeSubscriber;
use App\Listeners\ContactEventSubscriber;
use App\Weather;
use Barryvdh\Debugbar\Facades\Debugbar;
use Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider;
use Carbon\CarbonInterval;
use Event;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // -- Debugbar
        if($this->app->environment() !== 'production') {
            $this->app->register(IdeHelperServiceProvider::class);
        }

        // -- Provider
        $this->app->singleton(Weather::class, fn() => new Weather('demo')); // Ou utiliser 'weather' au lieu du nom de la class, l'avantage de la class est qu'on pourra l'utiliser en params

        /*
            $this->app->bind(SomeInterface::class, SomeImplementation::class); -- Liaison interface -> implémentation
            $this->app->bind(CustomService::class, function ($app) { -- Liaison avec closure pour une instance personnalisée
                return new CustomService('param1', $app->make(AnotherService::class));
            });
            $this->app->alias(OriginalClass::class, AliasClass::class); -- Créer un alias de service
            $this->app->tag([ServiceA::class, ServiceB::class], 'tag'); -- Grouper plusieurs services par tag
        */
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive(); /*
            - Permet d'utiliser la pagination de bootstrap
        */
        // JsonResource::withoutWrapping(); -- Permet de désactiver le prefix 'data' dans la réponse de l'api

        // -- Subscriber -- //
        Event::subscribe(ContactEventSubscriber::class);
        Event::subscribe(BadgeSubscriber::class);

        // -- Passport -- //
        Passport::tokensExpireIn(CarbonInterval::days(15));
        Passport::refreshTokensExpireIn(CarbonInterval::days(30));
        Passport::personalAccessTokensExpireIn(CarbonInterval::months(6));
        // -- Scopes
        Passport::tokensCan([
            'hello' => 'Permet de dire bonjour',
            'goodbye' => 'Au revoir'
        ]);
        // -- Vue d'autorisation
        Passport::authorizationView('auth.oauth.authorize'); // En fournissant un nom de vue
        Passport::authorizationView( // En fournissant une fermeture
            fn ($parameters) => Inertia::render('Auth/OAuth/Authorize', [
                'request' => $parameters['request'],
                'authToken' => $parameters['authToken'],
                'client' => $parameters['client'],
                'user' => $parameters['user'],
                'scopes' => $parameters['scopes'],
            ])
        );

        if($this->app->environment() === 'production') {
            Debugbar::disable();
        }

        if($this->app->environment() === 'local') {
            /* 
                -- Permet d'écrire les requêtes qui passe dans le terminal
                DB::listen(function(QueryExecuted $query) {
                    file_put_contents('php://stdout', "\e[34m{$query->sql}\t\e[37m" . json_encode($query->bindings) . "\t\e[32m{$query->time}ms\e[0m\n");
                });

                -- Pour voir les requêtes qui passent dans l'application
                if(isset($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'])) {
                    file_put_contents('php://stdout', "\e[33m[HTTP::{$_SERVER['REQUEST_METHOD']}] \e[0m{$_SERVER['REQUEST_URI']}\n");
                }
            */
        }
    }
}
