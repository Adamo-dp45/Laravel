<?php

namespace App\Badge;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait Badgable {

    public function badges(): BelongsToMany 
    {
        return $this->belongsToMany(Badge::class);
    }
}