<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_guard_is_a_dedicated_session_guard_on_the_users_provider(): void
    {
        $adminGuard = config('auth.guards.admin');

        $this->assertSame('session', $adminGuard['driver']);
        $this->assertSame('users', $adminGuard['provider']);
        $this->assertArrayHasKey('web', config('auth.guards'));
    }

    public function test_portal_is_served_on_prefix_mode_and_renders_restricted_entry_point(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Portail d\'administration', false)
            ->assertSee('noindex, nofollow', false)
            ->assertSee(route('admin.login.store'), false)
            ->assertDontSee(route('register'), false)
            ->assertDontSee(route('login').'"', false);
    }

    public function test_authenticated_admin_visiting_portal_is_redirected_to_back_office_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_sign_in_on_portal_and_lands_on_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_portal',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'username' => 'admin_portal',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('web');
    }

    public function test_admin_login_redirects_back_to_the_intended_back_office_url(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_deep_link',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $this->get(route('admin.clients.index'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.store'), [
            'username' => 'admin_deep_link',
            'password' => 'MotDePasseAdmin123!',
        ])->assertRedirect(route('admin.clients.index'));
    }

    public function test_every_failed_login_mode_returns_the_same_generic_error(): void
    {
        User::factory()->admin()->suspended('Audit')->create([
            'username' => 'admin_suspendu',
            'password' => 'MotDePasseAdmin123!',
        ]);
        User::factory()->admin()->archived('Départ')->create([
            'username' => 'admin_archive',
            'password' => 'MotDePasseAdmin123!',
        ]);
        User::factory()->create([
            'username' => 'client_lambda',
            'password' => 'MotDePasseAdmin123!',
        ]);
        User::factory()->admin()->create([
            'username' => 'admin_mdp_faux',
            'password' => 'VraiMotDePasse123!',
        ]);

        $attempts = [
            ['inconnu', 'u-n-e-x-i-s-t-e-p-a-s'],
            ['admin_mdp_faux', 'mauvais-mot-de-passe'],
            ['client_lambda', 'MotDePasseAdmin123!'],
            ['admin_suspendu', 'MotDePasseAdmin123!'],
            ['admin_archive', 'MotDePasseAdmin123!'],
        ];

        foreach ($attempts as [$username, $password]) {
            $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
                'username' => $username,
                'password' => $password,
            ]);

            $response->assertRedirect(route('admin.login'));
            $response->assertSessionHasErrors('username');
            $this->assertSame(
                'Identifiants invalides ou accès non autorisé.',
                session('errors')->first('username'),
            );
            $this->assertGuest('admin');
        }
    }

    public function test_remember_me_persists_a_dedicated_admin_recaller_token(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_souvenir',
            'password' => 'MotDePasseAdmin123!',
            'remember_token' => null,
        ]);

        $response = $this->post(route('admin.login.store'), [
            'username' => 'admin_souvenir',
            'password' => 'MotDePasseAdmin123!',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertNotNull($admin->fresh()->remember_token);

        $recallerNames = collect($response->headers->getCookies())->map->getName();
        $this->assertTrue(
            $recallerNames->contains(fn (string $name): bool => str_starts_with($name, 'remember_admin_')),
            'Une fiche remember_admin_* dédiée doit être émise.',
        );
    }

    public function test_web_and_admin_sessions_are_fully_independent(): void
    {
        // Un Administrateur peut aussi être lecteur sur le front-office.
        $admin = User::factory()->admin()->create([
            'username' => 'admin_double',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $this->post(route('login.store'), [
            'username' => 'admin_double',
            'password' => 'MotDePasseAdmin123!',
        ])->assertRedirect(route('catalog.index'));

        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertGuest('admin');

        // La connexion Back-Office ne touche pas la session lecteur.
        $this->post(route('admin.login.store'), [
            'username' => 'admin_double',
            'password' => 'MotDePasseAdmin123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertAuthenticatedAs($admin, 'admin');

        // Déconnexion Back-Office : la session lecteur survit.
        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('info');

        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($admin, 'web');

        // Le middleware "auth:admin" a basculé le garde par défaut de
        // l'instance de test ; en production chaque requête repart sur
        // le garde "web" par défaut.
        auth()->shouldUse('web');

        // Déconnexion front-office : la session admin n'est plus active non plus.
        $this->post(route('logout'))->assertRedirect(route('catalog.index'));

        $this->assertGuest('web');
        $this->assertGuest('admin');
    }

    public function test_admin_logout_clears_admin_session_and_preserves_web_session(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_logout',
            'password' => 'MotDePasseAdmin123!',
            'remember_token' => null,
        ]);
        $reader = User::factory()->create([
            'username' => 'lecteur_logout',
            'password' => 'MotDePasse123!',
        ]);

        $this->post(route('login.store'), [
            'username' => 'lecteur_logout',
            'password' => 'MotDePasse123!',
        ]);
        $this->assertAuthenticatedAs($reader, 'web');

        $this->post(route('admin.login.store'), [
            'username' => 'admin_logout',
            'password' => 'MotDePasseAdmin123!',
            'remember' => '1',
        ]);
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($reader, 'web');

        $response = $this->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('info', 'Vous avez été déconnecté de l’administration.');
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($reader, 'web');
    }

    public function test_back_office_layout_emits_noindex_nofollow(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_admin_portal_has_no_public_registration_or_reset_links(): void
    {
        $html = $this->get(route('admin.login'))->assertOk()->getContent();

        $this->assertStringNotContainsString('inscription', $html);
        $this->assertStringNotContainsString('mot-de-passe-oublie', $html);
        $this->assertStringNotContainsString('reset', $html);
        $this->assertStringNotContainsString(route('register'), $html);
    }
}
