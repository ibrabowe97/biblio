<?php

namespace Tests\Regression;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Notifications\DocumentSubmittedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_portal_or_receives_401_json_on_all_admin_routes(): void
    {
        $document = Document::factory()->pending()->create();
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();
        $admin->notify(new DocumentSubmittedNotification($document));
        $notification = $admin->notifications()->firstOrFail();

        $endpoints = [
            ['GET', route('admin.dashboard')],
            ['GET', route('admin.documents.index')],
            ['GET', route('admin.documents.show', $document)],
            ['GET', route('admin.documents.edit', $document)],
            ['PUT', route('admin.documents.update', $document)],
            ['DELETE', route('admin.documents.destroy', $document)],
            ['POST', route('admin.documents.approve', $document)],
            ['POST', route('admin.documents.reject', $document)],
            ['POST', route('admin.documents.request-changes', $document)],
            ['GET', route('admin.clients.index')],
            ['POST', route('admin.clients.suspend', $client)],
            ['POST', route('admin.clients.reactivate', $client)],
            ['POST', route('admin.clients.archive', $client)],
            ['DELETE', route('admin.clients.destroy', $client)],
            ['GET', route('admin.admins.index')],
            ['GET', route('admin.admins.create')],
            ['POST', route('admin.admins.store')],
            ['GET', route('admin.admins.edit', $admin)],
            ['PUT', route('admin.admins.update', $admin)],
            ['POST', route('admin.admins.suspend', $admin)],
            ['POST', route('admin.admins.reactivate', $admin)],
            ['DELETE', route('admin.admins.destroy', $admin)],
            ['GET', route('admin.account.show')],
            ['PUT', route('admin.account.update')],
            ['PUT', route('admin.account.password')],
            ['GET', route('admin.domains.index')],
            ['GET', route('admin.domains.create')],
            ['POST', route('admin.domains.store')],
            ['GET', route('admin.domains.edit', $domain)],
            ['PUT', route('admin.domains.update', $domain)],
            ['DELETE', route('admin.domains.destroy', $domain)],
            ['GET', route('admin.publishers.index')],
            ['GET', route('admin.publishers.create')],
            ['POST', route('admin.publishers.store')],
            ['GET', route('admin.publishers.edit', $publisher)],
            ['PUT', route('admin.publishers.update', $publisher)],
            ['DELETE', route('admin.publishers.destroy', $publisher)],
            ['GET', route('admin.licenses.index')],
            ['GET', route('admin.licenses.create')],
            ['POST', route('admin.licenses.store')],
            ['GET', route('admin.licenses.edit', $license)],
            ['PUT', route('admin.licenses.update', $license)],
            ['DELETE', route('admin.licenses.destroy', $license)],
            ['GET', route('admin.notifications.index')],
            ['POST', route('admin.notifications.read', $notification->id)],
            ['POST', route('admin.notifications.read-all')],
        ];

        foreach ($endpoints as [$method, $url]) {
            $this->call($method, $url)->assertRedirect(route('admin.login'));
            $this->json($method, $url)->assertUnauthorized();
        }
    }

    public function test_reader_authenticated_on_web_guard_is_redirected_to_admin_portal_on_every_admin_route(): void
    {
        $client = User::factory()->create();
        $otherClient = User::factory()->create();
        $document = Document::factory()->pending()->for($client)->create();
        $admin = User::factory()->admin()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();
        $admin->notify(new DocumentSubmittedNotification($document));
        $notification = $admin->notifications()->firstOrFail();

        $endpoints = [
            ['GET', route('admin.dashboard'), []],
            ['GET', route('admin.documents.index'), []],
            ['GET', route('admin.documents.show', $document), []],
            ['GET', route('admin.documents.edit', $document), []],
            ['PUT', route('admin.documents.update', $document), ['title' => 'Tentative']],
            ['DELETE', route('admin.documents.destroy', $document), []],
            ['POST', route('admin.documents.approve', $document), []],
            ['POST', route('admin.documents.reject', $document), ['moderation_note' => 'Motif']],
            ['POST', route('admin.documents.request-changes', $document), ['moderation_note' => 'Motif']],
            ['GET', route('admin.clients.index'), []],
            ['POST', route('admin.clients.suspend', $otherClient), ['reason' => 'Test']],
            ['POST', route('admin.clients.reactivate', $otherClient), []],
            ['POST', route('admin.clients.archive', $otherClient), ['reason' => 'Test']],
            ['DELETE', route('admin.clients.destroy', $otherClient), []],
            ['GET', route('admin.admins.index'), []],
            ['GET', route('admin.admins.create'), []],
            ['POST', route('admin.admins.store'), ['name' => 'Hack', 'username' => 'hack_admin', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!']],
            ['GET', route('admin.admins.edit', $admin), []],
            ['PUT', route('admin.admins.update', $admin), ['name' => 'Hack', 'username' => $admin->username]],
            ['POST', route('admin.admins.suspend', $admin), ['reason' => 'Hack']],
            ['POST', route('admin.admins.reactivate', $admin), []],
            ['DELETE', route('admin.admins.destroy', $admin), []],
            ['GET', route('admin.account.show'), []],
            ['PUT', route('admin.account.update'), ['name' => 'Hack', 'username' => $client->username]],
            ['PUT', route('admin.account.password'), ['current_password' => 'password', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!']],
            ['GET', route('admin.domains.index'), []],
            ['GET', route('admin.domains.create'), []],
            ['POST', route('admin.domains.store'), ['name' => 'Hack']],
            ['GET', route('admin.domains.edit', $domain), []],
            ['PUT', route('admin.domains.update', $domain), ['name' => 'Hack']],
            ['DELETE', route('admin.domains.destroy', $domain), []],
            ['GET', route('admin.publishers.index'), []],
            ['GET', route('admin.publishers.create'), []],
            ['POST', route('admin.publishers.store'), ['name' => 'Hack', 'type' => 'edition']],
            ['GET', route('admin.publishers.edit', $publisher), []],
            ['PUT', route('admin.publishers.update', $publisher), ['name' => 'Hack', 'type' => 'edition']],
            ['DELETE', route('admin.publishers.destroy', $publisher), []],
            ['GET', route('admin.licenses.index'), []],
            ['GET', route('admin.licenses.create'), []],
            ['POST', route('admin.licenses.store'), ['name' => 'Hack', 'code' => 'HACK']],
            ['GET', route('admin.licenses.edit', $license), []],
            ['PUT', route('admin.licenses.update', $license), ['name' => 'Hack', 'code' => 'HACK']],
            ['DELETE', route('admin.licenses.destroy', $license), []],
            ['GET', route('admin.notifications.index'), []],
            ['POST', route('admin.notifications.read', $notification->id), []],
            ['POST', route('admin.notifications.read-all'), []],
        ];

        foreach ($endpoints as [$method, $url, $payload]) {
            // Un lecteur authentifié sur le garde "web" reste un invité
            // sur le garde "admin" : il est renvoyé vers le Portail.
            $this->actingAs($client, 'web')
                ->call($method, $url, $payload)
                ->assertRedirect(route('admin.login'));

            // Un compte non-Administrateur forcé sur le garde "admin"
            // voit sa session révoquée : redirection Portail / 403 JSON.
            $this->actingAs($client, 'admin')
                ->call($method, $url, $payload)
                ->assertRedirect(route('admin.login'));
            $this->assertGuest('admin');

            $this->actingAs($client, 'admin')
                ->json($method, $url, $payload)
                ->assertForbidden();
            $this->assertGuest('admin');
        }
    }

    public function test_suspended_and_archived_admins_are_revoked_from_admin_routes(): void
    {
        $document = Document::factory()->pending()->create();
        $suspendedAdmin = User::factory()->admin()->suspended('Audit sécurité')->create();
        $archivedAdmin = User::factory()->admin()->archived('Départ de l’équipe')->create();

        foreach ([$suspendedAdmin, $archivedAdmin] as $inactiveAdmin) {
            $this->actingAs($inactiveAdmin, 'admin')
                ->get(route('admin.documents.index'))
                ->assertRedirect(route('admin.login'));
            $this->assertGuest('admin');

            $this->actingAs($inactiveAdmin, 'admin')
                ->post(route('admin.documents.approve', $document))
                ->assertRedirect(route('admin.login'));
            $this->assertGuest('admin');

            $this->actingAs($inactiveAdmin, 'admin')
                ->getJson(route('admin.notifications.index'))
                ->assertForbidden();
            $this->assertGuest('admin');
        }
    }

    public function test_admin_losing_role_or_being_suspended_is_revoked_on_next_back_office_request(): void
    {
        $document = Document::factory()->pending()->create();
        $demotedAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->create();

        // Rôle Administrateur retiré depuis la connexion
        $this->actingAs($demotedAdmin, 'admin')
            ->get(route('admin.documents.index'))
            ->assertOk();

        $demotedAdmin->forceFill(['role' => UserRole::Client])->save();

        $this->actingAs($demotedAdmin->fresh(), 'admin')
            ->get(route('admin.documents.index'))
            ->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');

        // Compte suspendu depuis la connexion
        $this->actingAs($suspendedAdmin, 'admin')
            ->get(route('admin.documents.index'))
            ->assertOk();

        $suspendedAdmin->suspend('Audit sécurité');

        $this->actingAs($suspendedAdmin->fresh(), 'admin')
            ->post(route('admin.documents.approve', $document))
            ->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');

        // JSON : 403 explicite
        $this->actingAs($suspendedAdmin->fresh(), 'admin')
            ->getJson(route('admin.documents.index'))
            ->assertForbidden();
    }

    public function test_forged_admin_self_delete_and_self_suspend_return_403_and_preserve_admin(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->admin()->create(); // Even with a 2nd active admin, self-actions are forbidden

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.admins.destroy', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.suspend', $admin), [
                'reason' => 'Tentative auto-suspension',
            ])
            ->assertForbidden();

        // Also forbidden without reason payload
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.suspend', $admin), [])
            ->assertForbidden();

        $admin->refresh();
        $this->assertSame(UserStatus::Active, $admin->status);
    }

    public function test_forged_delete_or_suspend_of_last_active_admin_returns_403(): void
    {
        $lastActiveAdmin = User::factory()->admin()->create();
        $transientActor = User::factory()->admin()->make(['id' => 999999]);

        $this->actingAs($transientActor, 'admin')
            ->delete(route('admin.admins.destroy', $lastActiveAdmin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $lastActiveAdmin->id]);

        $this->actingAs($transientActor, 'admin')
            ->post(route('admin.admins.suspend', $lastActiveAdmin), [
                'reason' => 'Tentative suppression dernier admin actif',
            ])
            ->assertForbidden();

        $lastActiveAdmin->refresh();
        $this->assertSame(UserStatus::Active, $lastActiveAdmin->status);
    }

    public function test_forged_client_routes_cannot_delete_or_modify_an_admin_account(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.clients.destroy', $otherAdmin))
            ->assertNotFound();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.suspend', $otherAdmin), ['reason' => 'Via route clients'])
            ->assertNotFound();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.archive', $otherAdmin), ['reason' => 'Via route clients'])
            ->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id' => $otherAdmin->id,
            'status' => UserStatus::Active->value,
        ]);
    }

    public function test_forged_admin_self_update_cannot_bypass_current_password_check(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'AncienMotDePasse123!',
        ]);
        $otherAdmin = User::factory()->admin()->create([
            'password' => 'AutreMotDePasse123!',
        ]);

        // Self-edit view hides direct password field and links to "Mon compte admin"
        $this->actingAs($admin, 'admin')
            ->get(route('admin.admins.edit', $admin))
            ->assertOk()
            ->assertDontSee('name="password"', false)
            ->assertSee(route('admin.account.show'), false);

        // Forged PUT without current_password fails validation and leaves password untouched
        $this->actingAs($admin, 'admin')
            ->from(route('admin.admins.edit', $admin))
            ->put(route('admin.admins.update', $admin), [
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => $admin->email,
                'password' => 'NouveauPirate123!',
                'password_confirmation' => 'NouveauPirate123!',
            ])
            ->assertRedirect(route('admin.admins.edit', $admin))
            ->assertSessionHasErrors('current_password');

        // JSON request also returns 422
        $this->actingAs($admin, 'admin')
            ->putJson(route('admin.admins.update', $admin), [
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => $admin->email,
                'current_password' => 'MauvaisMotDePasse!',
                'password' => 'NouveauPirate123!',
                'password_confirmation' => 'NouveauPirate123!',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('current_password');

        $admin->refresh();
        $this->assertTrue(Hash::check('AncienMotDePasse123!', $admin->password));
        $this->assertFalse(Hash::check('NouveauPirate123!', $admin->password));

        // Updating another admin's password still works without current_password
        $this->actingAs($admin, 'admin')
            ->put(route('admin.admins.update', $otherAdmin), [
                'name' => $otherAdmin->name,
                'username' => $otherAdmin->username,
                'email' => $otherAdmin->email,
                'password' => 'ResetParPair123!',
                'password_confirmation' => 'ResetParPair123!',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $this->assertTrue(Hash::check('ResetParPair123!', $otherAdmin->fresh()->password));
    }
}
