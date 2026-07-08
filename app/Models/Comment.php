<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperComment
 */
class Comment extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $hidden = ['ip']; // On veut cacher ses champs
    protected $appends = ['ip_md5']; // Permet de rajouter un attribut au model

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // Un commentaire appartient à un utilisateur
    }

    public function getIpMd5Attribute() {
        return md5($this->attributes['ip']);
    }

    public static function allFor($model, $model_id)
    {
        $records = self::where(['commentable_id' => $model_id, 'commentable_type' => $model])->orderBy('created_at', 'ASC')->get();
        $comments = [];
        $by_id = [];
        foreach($records as $record) {
            if($record->reply) {
                $by_id[$record->reply]->attributes['replies'][] = $record;
            } else {
                $record->attributes['replies'] = [];
                $by_id[$record->id] = $record;
                $comments[] = $record;
            }
        }
        return array_reverse($comments); // Car je veux envoyer de manière croissant
    }
}
