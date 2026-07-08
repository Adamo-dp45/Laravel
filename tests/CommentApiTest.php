<?php

namespace Tests;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Request;

class CommentApiTest extends TestCase {

    use RefreshDatabase;

    public function test_get_comments()
    {
        $post = Post::factory()->create();
        $user = User::factory()->create();
        $comment1 = Comment::create([
            'content' => 'Salut',
            'user_id' => $user->id,
            'commentable_id' => $post->id,
            'commentable_type' => 'Post',
            'ip' => 'Ip'
        ]);
        $comment2 = Comment::create([
            'content' => 'Hello',
            'user_id' => $user->id,
            'commentable_id' => $post->id,
            'commentable_type' => 'Post',
            'ip' => 'Ip'
        ]);
        $comment3 = Comment::create([
            'content' => 'Hello 3',
            'user_id' => $user->id,
            'commentable_id' => $post->id,
            'commentable_type' => 'Post',
            'ip' => 'Ip',
            'reply' => $comment2->id
        ]);
        $this->assertEquals(3, Comment::count());

        $response = $this->call('GET', '/comment', ['type' => 'Post', 'id' => $post->id]);
        $comments = json_decode($response->getContent());
        $this->assertEquals(200, $response->getStatusCode(), $response->getContent()); // Si le test échoue il me renvoi la reponse
        $this->assertEquals(2, count($comments));
        $this->assertSame(0, $comments[0]->reply); // On vérifie que les valeurs sont exacte et aussi le type est identique
        $this->assertSame(1, count($comments[0]->replies));
        $this->assertSame($comment2->id, $comments[0]->id); // On veut que le dernier commentaire créer apparaîsse en premier
        $this->assertSame($comment1->id, $comments[1]->id);
    }

    public function test_fields_for_json()
    {
        $post = Post::factory()->create();
        $user = User::factory()->create();
        $comment1 = Comment::create([
            'content' => 'Salut',
            'user_id' => $user->id,
            'commentable_id' => $post->id,
            'commentable_type' => 'Post',
            'ip' => 'Ip'
        ]);
        $reply = Comment::create([
            'content' => 'Hello',
            'user_id' => $user->id,
            'commentable_id' => $post->id,
            'commentable_type' => 'Post',
            'ip' => 'Ip',
            'reply' => $comment1->id
        ]);
        $response = $this->call('GET', '/comment', ['type' => 'Post', 'id' => $post->id]);
        $comments = json_decode($response->getContent());
        // $this->assertObjectNotHasProperty('email', $comments[0]); -- On ne veut pas qu'il soit dans les attributs du commentaires
        $this->assertObjectNotHasProperty('ip', $comments[0]); // On ne veut pas qu'il soit dans les attributs du commentaires
        $this->assertObjectHasProperty('ip_md5', $comments[0]); // On veut avoir l'attribut
        $this->assertSame(md5($comment1->ip), $comments[0]->ip_md5);

        $this->assertObjectNotHasProperty('ip', $comments[0]->replies[0]);
    }

    public function test_create_comment()
    {
        $post = Post::factory()->create();
        /*
            $comment = Comment::make([ -- On créer les différents champs qui correspond à notre commentaires sans sauvegarder en base de données
                'content' => 'Salut',
                'commentable_id' => $post->id,
                'commentable_type' => 'Post',
                'ip' => 'Ip'
            ]);
            $response = $this->call('POST', '/comment', $comment->getAttributes());
            $comment = json_decode($response->getContent());
            $this->assertEquals(200, $response->getStatusCode());
            $this->assertEquals(1, Comment::count());
            $this->assertEquals(md5(Request::ip()), $comment->ip_md5); -- On veut l'ip de la personne en md5
        */
    }
}