<?php

namespace Tests\Feature;

use App\Weather;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    // use RefreshDatabase; -- Permet de rafraîchir la base de données, d'exécuter les migrations entre chaque test

    public function test_the_application_returns_a_successful_response(): void
    {
        // On peut moker n'importe quelle class qui est dispo dans le service de laravel
        $this->partialMock(Weather::class, function(MockInterface $mock) {
            $mock->shouldReceive('isSunnyTomorrow')->once()->andReturn(true); // Je veux recevoir la méthode une fois dans mon mock et quand elle sera appélé qu'elle retourne la méthode true
        });
 
        $response = $this->get('/');
        $response->assertStatus(200);

        // -- Text -- //
        $response->assertSee('Agence lorem ipsum'); // Vérifie dans du contenu Html et gère l'échappement
        // $response->assertSeeText(); -- Permet de vérifier la présence de text dans notre reponse
        // $response->assertSeeTextInOrder(); -- &&

        // -- Api -- //
        // $response->assertJson.. -- Assertion pour l'api
        // $response->assertJsonPath('data.title', 'Obtenir moi');
    }
}
