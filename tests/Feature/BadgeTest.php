<?php

namespace Tests\Feature;

use App\Badge\Badge;
use App\Badge\BadgeUnlockedNotification;
use App\Events\PremiumEvent;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BadgeTest extends TestCase
{
    use DatabaseTransactions; // Permet d'éffectuer chaque test dans une transaction
    // use DatabaseMigrations; -- Permet de préparer la base de données pour nos tests

    /**
     * Au bout de deux commentaires l'utilisateur débloque ce badge
     */
    public function test_unlock_badge_automaticaly()
    {
        Badge::create([
            'name' => 'Pipelette',
            'action' => 'comment',
            'action_count' => 2
        ]);
        $user = User::factory()->create();
        Comment::factory(3)->create([
            'user_id' => $user->id
        ]);
        $this->assertEquals(1, $user->badges()->count());
    }

    /**
     * L'utilisateur n'a pas atteint 2 commentaires donc il n'aura pas de badge
     */
    public function test_dont_unlock_badge_for_not_enough_action()
    {
        Badge::create([ // Au bout de deux commentaires on débloque ce badge
            'name' => 'Pipelette',
            'action' => 'comment',
            'action_count' => 2
        ]);
        $user = User::factory()->create();
        Comment::factory(1)->create([
            'user_id' => $user->id
        ]);
        $this->assertEquals(0, $user->badges()->count());
    }

    public function test_unlock_double_badge()
    {
        Badge::create([
            'name' => 'Pipelette',
            'action' => 'comment',
            'action_count' => 2
        ]);
        $user = User::factory()->create();
        Comment::factory(2)->create([
            'user_id' => $user->id
        ]);
        $this->assertEquals(1, $user->badges()->count());
        Comment::first()->delete();
        Comment::factory(2)->create([
            'user_id' => $user->id
        ]);
        $this->assertEquals(1, $user->badges()->count());
    }

    public function test_badge_notification()
    {
        Notification::fake();
        Badge::create([
            'name' => 'Pipelette',
            'action' => 'comment',
            'action_count' => 2
        ]);
        $user = User::factory()->create();
        Comment::factory(3)->create([
            'user_id' => $user->id
        ]);
        Notification::assertSentTo([$user], BadgeUnlockedNotification::class);
    }

    public function test_unlock_premium_badge()
    {
        $user = User::factory()->create();
        Badge::create([
            'name' => 'Premium',
            'action' => 'premium',
            'action_count' => 0
        ]);
        event(new PremiumEvent($user));
        $this->assertEquals(1, $user->badges()->count());
    }
}
