<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PropertyPolicy
{
    /*
        public function before(User $user, $ability) -- Doc - permet de dire du genre si l'utilisateur est admin il a le droit de passer partout, 'ability' nom de la permission à vérifié
        { -- Exécuter avant de vérifier
            if($user->isAdmin()) {
                return true;
            }
        }
    */

    /**
     * Voir tous les bien
     */
    public function viewAny(User $user): bool
    {
        return true; // Tous le monde a le droit
    }

    /**
     * Voir un bien
     */
    public function view(User $user): bool
    {
        return true;
    }

    /**
     * Créer un bien
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Mettre à jour un bien
     */
    public function update(User $user, Property $property): bool
    {
        return true;
    }

    /**
     * Supprimer un bien
     */
    public function delete(User $user, Property $property): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Pour restaurer un bien
     */
    public function restore(User $user, Property $property): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Suppression definitive
     */
    public function forceDelete(User $user, Property $property): bool
    {
        return $user->role === 'admin';
    }
}
