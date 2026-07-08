<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiCustomMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // -- On doit d'abord vérifié l'url
        $token = $request->header('Authorization');
        if (!$token) {
            return response()->json([
                'message' => 'Token manquant'
            ], 401);
        }
        $token = str_replace('Bearer ', '', $token);
        $user = User::where('api_token', $token)->first();
        if (!$user) {
            return response()->json([
                'message' => 'Token invalide'
            ], 401);
        }
        dd($user);
        // -- Authentifié l'utilisateur
        return $next($request);
    }
}
