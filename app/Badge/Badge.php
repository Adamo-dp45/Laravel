<?php

namespace App\Badge;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperBadge
 */
class Badge extends Model
{
    protected $guarded = []; // On n'a pas de champ qui sont gardés

    public $timestamps = false; // Vu qu'on n'a pas de timestamps pour cette table

    public function unlock()
    {
        return $this->hasMany(BadgeUnlock::class);
    }

    public function isUnlockedFor(User $user): bool
    {
        // return $user->badges->contains($this); -- Ou utiliser la table de liaison
        return $this->unlock()
            ->where('user_id', $user->id)
            ->exists();
    }
}
