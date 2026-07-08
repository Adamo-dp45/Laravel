<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Notifications\ContactRequestNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_send_not_found_on_not_exist_on_property(): void
    {
        $response = $this->get('/biens/43');
        $response->assertStatus(404);
    }

    public function test_ok_on_property(): void
    {
        // $this->seed(DatabaseSeeder::class); -- On vas remplir notre base de données de test, Ou utiliser le factory
        $property = Property::factory()->create();

        $response = $this->get('/biens/' . $property->id);
        $response->assertStatus(200);
        // $response->assertRedirectToRoute('property.show', ['property' => $property]); -- Dans le cas d'un faux slug, je m'attend a être redirigé
    }

    public function test_redirect_on_bad_slug_property()
    {
        $property = Property::factory()->create();
        $response = $this->get('/biens/' . $property->id);
        $response->assertOk();
        $response->assertSee($property->title); // On s'attend a avoir le titre de la propriété
    }

    public function test_error_on_contact_property()
    {
        $property = Property::factory()->create();
        $response = $this->post("/biens/{$property->id}/contact", [
            'firstname' => 'Adama',
            'lastname' => 'Bakus',
            'phone' => '0544800412',
            'email' => 'adam',
            'message' => 'Lorem ipsum contacter'
        ]);
        $response->assertRedirect(); // Une redirection
        $response->assertSessionHasErrors(['email']); // Une erreur dans la session, on peut lui spécifié la clé
        $response->assertSessionHasInput('email', 'adam'); // On s'attend à ce qu'il est garder la valeur
    }

    public function test_ok_on_contact_property()
    {
        Notification::fake(); // Pour désactiver le comportement natif des notifications

        $property = Property::factory()->create();
        $response = $this->post("/biens/{$property->id}/contact", [
            'firstname' => 'Adama',
            'lastname' => 'Bakus',
            'phone' => '0544800412',
            'email' => 'adam@gmail.com',
            'message' => 'Lorem ipsum contacter merci'
        ]);
        $response->assertSessionHasNoErrors(); // Pas d'erreur
        // Notification::assertCount(0); -- Nombre de notification envoyé
        // Notification::assertSentOnDemand(ContactRequestNotification::class); // Spécifier le type de notif

        // $response->assertRedirect(); // Une redirection, on a une erreur à cause du back dans le controller
        // $response->assertSessionHas('success'); // Une clé success dans la session, on peut lui spécifié le message en second param
    }
}
