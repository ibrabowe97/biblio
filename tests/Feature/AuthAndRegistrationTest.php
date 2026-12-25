<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_lightweight_credentials_only(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Créer un compte')
            ->assertDontSee('name="email"', false);

        $response = $this->post(route('register.store'), [
            'name' => 'Awa Diallo',
            'username' => 'awa_diallo',
            'password' => 'MotDePasseFort123!',
            'password_confirmation' => 'MotDePasseFort123!',
        ]);

        $response->assertRedirect(route('catalog.index'));
        $this->assertAuthenticated();

        $user = User::where('username', 'awa_diallo')->firstOrFail();

        $this->assertSame('Awa Diallo', $user->name);
        $this->assertSame(UserRole::Client, $user->role);
        $this->assertSame(UserStatus::Active, $user->status);
        $this->assertNull($user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertNull($user->terms_accepted_at);
        $this->assertNull($user->terms_version);
    }

    public function test_registration_ignores_extra_sensitive_fields_and_returns_french_validation_errors(): void
    {
        User::factory()->create(['username' => 'deja_pris']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'username' => 'deja_pris',
            'password' => 'court',
            'password_confirmation' => 'different',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'username', 'password']);

        $errors = session('errors');
        $this->assertStringContainsString('nom', mb_strtolower($errors->first('name')));
        $this->assertStringContainsString('utilis', mb_strtolower($errors->first('username')));
        $this->assertStringContainsString('mot de passe', mb_strtolower($errors->first('password')));
    }

    public function test_user_can_login_with_username_remember_me_and_logout(): void
    {
        $user = User::factory()->lightweight()->create([
            'username' => 'lecteur_actif',
            'password' => 'MotDePasse123!',
            'remember_token' => null,
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'username' => 'lecteur_actif',
            'password' => 'MotDePasse123!',
            'remember' => '1',
        ]);

        $loginResponse->assertRedirect(route('catalog.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);

        $this->post(route('logout'))
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHas('info', 'Vous avez été déconnecté avec succès.');

        $this->assertGuest();
    }

    public function test_login_with_invalid_credentials_returns_french_error(): void
    {
        User::factory()->create([
            'username' => 'lecteur_valide',
            'password' => 'BonMotDePasse123!',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'lecteur_valide',
            'password' => 'MauvaisMotDePasse',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertStringContainsString('Identifiants invalides', session('errors')->first('username'));
        $this->assertGuest();
    }
}
