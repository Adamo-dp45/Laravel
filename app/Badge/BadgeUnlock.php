<?php

namespace App\Badge;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperBadgeUnlock
 */
class BadgeUnlock extends Model {

    protected $table = 'badge_user';
    protected $guarded = [];
}