<?php

namespace App\Badge\EventSubscriber;

use App\Badge\Badge;
use App\Badge\BadgeUnlockedNotification;
use App\Events\PremiumEvent;
use App\Models\Comment;
use Illuminate\Events\Dispatcher;
use Illuminate\Mail\Mailer;

class BadgeSubscriber {

    public function __construct(private Mailer $mailer)
    {
    }

    public function onNewComment(Comment $comment)
    {
        $user = $comment->user;
        $comments_count = $user->comments()->count();
        $badge = Badge::where('action', 'comment') // Trouve un badge qui correspond cet action et l'action_count correspond au nombre de commentaire de l'utilisateur
            ->where('action_count', $comments_count)
            ->first();
        if($badge && !$badge->isUnlockedFor($user)) {
            $user->badges()->attach($badge); // On débloque le Badge
            $user->notify(new BadgeUnlockedNotification($badge));
        }
    }

    public function onPremium(PremiumEvent $event)
    {
        $badge = Badge::where('action', 'premium')
            ->where('action_count', 0)
            ->first();
        if($badge && !$badge->isUnlockedFor($event->user)) {
            $event->user->badges()->attach($badge); // On débloque le Badge
            $event->user->notify(new BadgeUnlockedNotification($badge));
        }
    }

    public function subscribe(Dispatcher $dispatcher)
    {
        // return $dispatcher->listen('eloquent.saved: App\Models\Comment', [$this, 'onNewComment']); -- Par défaut quand éloquent fait une sauvegarde il fais un évènement, pas idéal bas niveau

        return [
            'eloquent.saved: App\Models\Comment' => 'onNewComment',
            PremiumEvent::class => 'onPremium'
        ];
    }
}