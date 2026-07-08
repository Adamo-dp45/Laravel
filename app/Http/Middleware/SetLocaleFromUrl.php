<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*
            $locale = $request->segment(1); -- On suppose que l'url commence par /fr ou /en
            if (in_array($locale, ['fr', 'en', 'es'])) {
                App::setLocale($locale);
            } else {
                App::setLocale('fr');
            } -- Global
        */
        return $next($request);
    }
}
