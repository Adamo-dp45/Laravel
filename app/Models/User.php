<?php

namespace App\Models;

use App\Badge\Badgable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Contracts\OAuthenticatable;
// use Laravel\Passport\HasApiTokens; -- Passport
use Laravel\Sanctum\HasApiTokens; // Sanctum

/**
 * @mixin IdeHelperUser
 */
class User extends Authenticatable implements MustVerifyEmail // OAuthenticatable -- 'OAuthenticatable' pour oauth passport
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory,
        Notifiable,
        HasApiTokens; // Permet de rajouter les méthodes liées à l'authentification via le système d'api oauth de passport

    use Badgable; // Badge

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'api_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class); // L'utilisateur a plusieurs commentaires
    }

    /*
        public function isAdmin()
        {
            return $this->role === 'admin';
        }
    */

    /*
        protected function password(): Attribute
        {
            return Attribute::make(
                get: fn(?string $value) => '', -- Permet de cacher le mot de passe lorsqu'on récupère l'utilisateur
                set: fn(string $value) => Hash::make($value), -- Permet d'encoder le mot de passe lorsqu'on le définie
            );
        } -- Va m'empêcher de me connecter à cause du get ici
    */
}
