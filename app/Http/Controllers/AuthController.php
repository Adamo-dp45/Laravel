<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        // Auth::user(); -- Permet de savoir si l'utilisateur est connecté
        return view('user.login');
    }

    public function doLogin(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        if(Auth::attempt($credentials)) { // 'attempt' va essayer de connecter l'utilisateur, vérifie si les informations sont valides et sauvegarde l'utilisateur en session
            $request->session()->regenerate(); // Permet de régénérer la session, on peut aussi utiliser 'session()->regenerate()'

            // -- Api custom
            $token = bin2hex(random_bytes(40));
            $user = Auth::user();
            $user->api_token = $token;
            $user->save();

            return redirect()->intended(route('blog.index')); // 'intended' va rediriger l'utilisateur vers la route qu'il avait démander à l'origine sinon il va sur 'blog.index'
        }
        /*
            - Auth::login(User::find(1)) -- Peut nous permettre de connecter un utilisateur qu'on récupère directement dépuis la base de données
            - Auth::loginUsingId() -- Permet de connecter un utilisateur arbitrairement à partir d'un id
            - Hash::check($request->password, $user->password) -- Permet de vérifier le mot de passe
        */
        return to_route('user.login')->withErrors([ // 'withErrors' indique l'erreur au nvieau de l'email
            'email' => 'Identifiants incorrect'
        ])->onlyInput('email'); // 'onlyInput' si je veux que l'email soit conserver, on peut lui donner d'autres champs
    }

    public function logout()
    {
        Auth::logout();

        $user = Auth::user();
        $user->api_token = null;
        $user->save();

        return to_route('user.login');
    }
}
