<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'content',
        'from_id',
        'to_id',
        'read_at',
        'created_at'
    ];

    // -- Par défaut laravel croit qu'il y'a un champ 'updated_at' sur notre model donc si on ne l'utilise pas on peut désactiver les système automatique de timestamps
    public $timestamps = false;

    // protected $dates = ['created_at', 'read_at']; -- Pour préciser les champs qui sont des dates - ??

    public function from()
    {
        return $this->belongsTo(User::class, 'from_id'); // On indique qu'il y'a une relation avec users, un message est écrit par un utilisateur
    }
}
