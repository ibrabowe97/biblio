<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubdomainRoutingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Boote l'application en mode routage "subdomain" : le Back-Office et
     * le Portail sont servis à la racine du domaine dédié.
     */
    public function createApplication()
    {
        $_ENV['ADMIN_ROUTING_MODE'] = 'subdomain';
        $_SERVER['ADMIN_ROUTING_MODE'] = 'subdomain';
        $_ENV['ADMIN_DOMAIN'] = 'admin.biblio.test';
        $_SERVER['ADMIN_DOMAIN'] = 'admin.biblio.test';

        $app = parent::createApplication();

        unset(
            $_ENV['ADMIN_ROUTING_MODE'],
            $_SERVER['ADMIN_ROUTING_MODE'],
            $_ENV['ADMIN_DOMAIN'],
            $_SERVER['ADMIN_DOMAIN'],
        );

        return $app;
    }

    public function test_back_office_and_portal_are_served_on_the_dedicated_subdomain(): void
    {
        $this->get('http://admin.biblio.test/connexion')
            ->assertOk()
            ->assertSee('Portail d\'administration', false);

        // Le chemin public /connexion du domaine admin est capturé par le
        // Portail (les routes admin.* sont enregistrées avant les publiques).
        $this->assertSame(route('admin.login'), 'http://admin.biblio.test/connexion');

        $this->get('http://admin.biblio.test/')
            ->assertRedirect(route('admin.login'));

        $this->getJson('http://admin.biblio.test/clients')
            ->assertUnauthorized();
    }

    public function test_admin_authentication_lifecycle_works_on_subdomain(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_sous_domaine',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $this->post('http://admin.biblio.test/connexion', [
            'username' => 'admin_sous_domaine',
            'password' => 'MotDePasseAdmin123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get('http://admin.biblio.test/')
            ->assertOk();

        $this->post('http://admin.biblio.test/deconnexion')
            ->assertRedirect('http://admin.biblio.test/connexion');

        $this->assertGuest('admin');
    }
}
