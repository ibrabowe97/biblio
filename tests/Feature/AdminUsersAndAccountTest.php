<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUsersAndAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_and_create_new_admin_account(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Super Admin',
            'username' => 'super_admin',
        ]);
        $client = User::factory()->create([
            'name' => 'Client Lambda',
            'username' => 'client_lambda',
        ]);

        // List admins (must exclude clients)
        $indexResponse = $this->actingAs($admin, 'admin')->get(route('admin.admins.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.admins.index');
        $indexResponse->assertSee('Super Admin');
        $indexResponse->assertDontSee($client->username);

        // Create form
        $this->actingAs($admin, 'admin')
            ->get(route('admin.admins.create'))
            ->assertOk()
            ->assertViewIs('admin.admins.create');

        // Validation failure on duplicate username
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.store'), [
                'name' => 'Doublon',
                'username' => 'super_admin',
                'email' => 'doublon@bibliohub.fr',
                'password' => 'MotDePasseFort123!',
                'password_confirmation' => 'MotDePasseFort123!',
            ])
            ->assertSessionHasErrors('username');

        // Store valid admin with email (must be active, role=admin, email_verified_at set)
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.store'), [
                'name' => 'Nadia Modératrice',
                'username' => 'nadia_mod',
                'email' => 'nadia@bibliohub.fr',
                'password' => 'MotDePasseFort123!',
                'password_confirmation' => 'MotDePasseFort123!',
            ])
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('status');

        $created = User::query()->where('username', 'nadia_mod')->first();
        $this->assertNotNull($created);
        $this->assertSame('Nadia Modératrice', $created->name);
        $this->assertSame('nadia@bibliohub.fr', $created->email);
        $this->assertSame(UserRole::Admin, $created->role);
        $this->assertSame(UserStatus::Active, $created->status);
        $this->assertNotNull($created->email_verified_at);
        $this->assertTrue(Hash::check('MotDePasseFort123!', $created->password));
    }

    public function test_admin_can_edit_and_update_another_admin_and_cannot_edit_client_via_admin_route(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create([
            'name' => 'Ancien Nom',
            'username' => 'ancien_admin',
            'email' => 'ancien@bibliohub.fr',
            'password' => 'InitialPass123!',
        ]);
        $client = User::factory()->create();

        // Guard: non-admin target returns 404
        $this->actingAs($admin, 'admin')
            ->get(route('admin.admins.edit', $client))
            ->assertNotFound();

        $this->actingAs($admin, 'admin')
            ->put(route('admin.admins.update', $client), [
                'name' => 'Piraté',
                'username' => $client->username,
                'email' => $client->email,
            ])
            ->assertNotFound();

        // Edit form loads for admin target
        $this->actingAs($admin, 'admin')
            ->get(route('admin.admins.edit', $otherAdmin))
            ->assertOk()
            ->assertViewIs('admin.admins.edit')
            ->assertSee('Ancien Nom');

        // Update without changing password
        $this->actingAs($admin, 'admin')
            ->put(route('admin.admins.update', $otherAdmin), [
                'name' => 'Nouveau Nom',
                'username' => 'nouveau_admin',
                'email' => 'nouveau@bibliohub.fr',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('status');

        $otherAdmin->refresh();
        $this->assertSame('Nouveau Nom', $otherAdmin->name);
        $this->assertSame('nouveau_admin', $otherAdmin->username);
        $this->assertSame('nouveau@bibliohub.fr', $otherAdmin->email);
        $this->assertTrue(Hash::check('InitialPass123!', $otherAdmin->password));

        // Update with new password
        $this->actingAs($admin, 'admin')
            ->put(route('admin.admins.update', $otherAdmin), [
                'name' => 'Nouveau Nom',
                'username' => 'nouveau_admin',
                'email' => 'nouveau@bibliohub.fr',
                'password' => 'UpdatedPass999!',
                'password_confirmation' => 'UpdatedPass999!',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $otherAdmin->refresh();
        $this->assertTrue(Hash::check('UpdatedPass999!', $otherAdmin->password));
    }

    public function test_admin_can_suspend_with_reason_and_reactivate_another_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        // Missing reason fails validation
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.suspend', $otherAdmin), ['reason' => ''])
            ->assertSessionHasErrors('reason');

        // Suspend other admin
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.suspend', $otherAdmin), [
                'reason' => 'Pause temporaire des droits de modération.',
            ])
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('status');

        $otherAdmin->refresh();
        $this->assertSame(UserStatus::Suspended, $otherAdmin->status);
        $this->assertSame('Pause temporaire des droits de modération.', $otherAdmin->status_reason);
        $this->assertNotNull($otherAdmin->suspended_at);

        // Reactivate other admin
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.reactivate', $otherAdmin))
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('status');

        $otherAdmin->refresh();
        $this->assertSame(UserStatus::Active, $otherAdmin->status);
        $this->assertNull($otherAdmin->status_reason);
        $this->assertNull($otherAdmin->suspended_at);
    }

    public function test_admin_can_delete_another_admin_when_multiple_active_admins_exist(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        // UI renders delete modal for otherAdmin, NOT for self
        $indexResponse = $this->actingAs($admin, 'admin')->get(route('admin.admins.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('delete-admin-'.$otherAdmin->id);
        $indexResponse->assertDontSee('delete-admin-'.$admin->id);
        $indexResponse->assertDontSee('suspend-admin-'.$admin->id);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.admins.destroy', $otherAdmin))
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $otherAdmin->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_view_and_update_own_account_and_change_password(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Initial',
            'username' => 'admin_initial',
            'email' => 'initial@bibliohub.fr',
            'password' => 'CurrentPass123!',
        ]);

        // View own account page
        $this->actingAs($admin, 'admin')
            ->get(route('admin.account.show'))
            ->assertOk()
            ->assertViewIs('admin.account.show')
            ->assertSee('Admin Initial')
            ->assertSee('admin_initial');

        // Update name, username, email
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.update'), [
                'name' => 'Admin Renommé',
                'username' => 'admin_renomme',
                'email' => 'renomme@bibliohub.fr',
            ])
            ->assertRedirect(route('admin.account.show'))
            ->assertSessionHas('status');

        $admin->refresh();
        $this->assertSame('Admin Renommé', $admin->name);
        $this->assertSame('admin_renomme', $admin->username);
        $this->assertSame('renomme@bibliohub.fr', $admin->email);

        // Wrong current_password rejected
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.password'), [
                'current_password' => 'WrongPassword!',
                'password' => 'NewSecurePass456!',
                'password_confirmation' => 'NewSecurePass456!',
            ])
            ->assertSessionHasErrors('current_password');

        $admin->refresh();
        $this->assertTrue(Hash::check('CurrentPass123!', $admin->password));

        // Valid current_password updates password
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.password'), [
                'current_password' => 'CurrentPass123!',
                'password' => 'NewSecurePass456!',
                'password_confirmation' => 'NewSecurePass456!',
            ])
            ->assertRedirect(route('admin.account.show'))
            ->assertSessionHas('status');

        $admin->refresh();
        $this->assertTrue(Hash::check('NewSecurePass456!', $admin->password));
    }

    public function test_password_update_returns_french_validation_messages_for_invalid_inputs(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'CurrentPass123!',
        ]);
        $client = User::factory()->create([
            'password' => 'CurrentPass123!',
        ]);

        // Invalid current_password returns French message
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.password'), [
                'current_password' => 'WrongPassword!',
                'password' => 'NewSecurePass456!',
                'password_confirmation' => 'NewSecurePass456!',
            ])
            ->assertSessionHasErrors([
                'current_password' => 'Le mot de passe actuel saisi est incorrect.',
            ]);

        // Mismatched password confirmation returns French message
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.password'), [
                'current_password' => 'CurrentPass123!',
                'password' => 'NewSecurePass456!',
                'password_confirmation' => 'DifferentPass789!',
            ])
            ->assertSessionHasErrors([
                'password' => 'La confirmation du mot de passe ne correspond pas.',
            ]);

        // Short password returns French message
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.password'), [
                'current_password' => 'CurrentPass123!',
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertSessionHasErrors([
                'password' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            ]);

        // Missing fields on /profil also return French messages
        $this->actingAs($client)
            ->put(route('profile.password'), [
                'current_password' => '',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertSessionHasErrors([
                'current_password' => 'Le mot de passe actuel est obligatoire.',
                'password' => 'Le nouveau mot de passe est obligatoire.',
            ]);
    }

    public function test_non_string_password_and_fallback_validation_payloads_return_french_messages(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'CurrentPass123!',
        ]);
        $client = User::factory()->create([
            'password' => 'CurrentPass123!',
        ]);

        // Non-string password payload on admin password route
        $adminPasswordResponse = $this->actingAs($admin, 'admin')
            ->put(route('admin.account.password'), [
                'current_password' => 'CurrentPass123!',
                'password' => ['invalid'],
                'password_confirmation' => ['invalid'],
            ]);

        $adminPasswordResponse->assertSessionHasErrors([
            'password' => 'Le nouveau mot de passe doit être une chaîne de caractères.',
        ]);
        $this->assertStringNotContainsString(
            'must be a string',
            (string) session('errors')->first('password'),
        );

        // Non-string current_password payload on client password route (must not crash or leak English)
        $clientPasswordResponse = $this->actingAs($client)
            ->put(route('profile.password'), [
                'current_password' => ['invalid'],
                'password' => ['invalid'],
                'password_confirmation' => ['invalid'],
            ]);

        $clientPasswordResponse->assertSessionHasErrors([
            'current_password' => 'Le mot de passe actuel doit être une chaîne de caractères.',
            'password' => 'Le nouveau mot de passe doit être une chaîne de caractères.',
        ]);
        $this->assertStringNotContainsString(
            'must be a string',
            (string) session('errors')->first('current_password'),
        );

        // Crafted non-string payload on an endpoint relying on Laravel's default validation messages
        $accountResponse = $this->actingAs($admin, 'admin')
            ->put(route('admin.account.update'), [
                'name' => ['invalid'],
                'username' => $admin->username,
                'email' => $admin->email,
            ]);

        $accountResponse->assertSessionHasErrors('name');
        $nameError = (string) session('errors')->first('name');
        $this->assertStringNotContainsString('must be a string', $nameError);
        $this->assertStringContainsString('chaîne de caractères', $nameError);

        // French Laravel translation files loaded for auth and pagination
        $this->assertSame('fr', app()->getLocale());
        $this->assertStringNotContainsString('credentials', __('auth.failed'));
        $this->assertStringNotContainsString('Previous', __('pagination.previous'));
        $this->assertStringNotContainsString('Next', __('pagination.next'));
    }

    public function test_admin_clearing_email_via_account_or_admin_management_revokes_verification_and_store_allows_blank_email(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin.verified@bibliohub.fr',
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
            'terms_version' => User::CURRENT_TERMS_VERSION,
        ]);
        $otherAdmin = User::factory()->admin()->create([
            'email' => 'other.verified@bibliohub.fr',
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
            'terms_version' => User::CURRENT_TERMS_VERSION,
        ]);

        // Clearing own email via /admin/account clears email_verified_at and publish eligibility
        $this->actingAs($admin, 'admin')
            ->put(route('admin.account.update'), [
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => '',
            ])
            ->assertRedirect(route('admin.account.show'));

        $admin->refresh();
        $this->assertNull($admin->email);
        $this->assertNull($admin->email_verified_at);
        $this->assertFalse($admin->hasVerifiedEmail());
        $this->assertFalse($admin->canPublishDocuments());

        // Clearing another admin's email via /admin/admins/{admin} clears email_verified_at
        $this->actingAs($admin, 'admin')
            ->put(route('admin.admins.update', $otherAdmin), [
                'name' => $otherAdmin->name,
                'username' => $otherAdmin->username,
                'email' => '',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $otherAdmin->refresh();
        $this->assertNull($otherAdmin->email);
        $this->assertNull($otherAdmin->email_verified_at);
        $this->assertFalse($otherAdmin->hasVerifiedEmail());
        $this->assertFalse($otherAdmin->canPublishDocuments());

        // Creating an admin with blank email stores null email and null email_verified_at
        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.store'), [
                'name' => 'Admin Sans Email',
                'username' => 'admin_sans_email',
                'email' => '',
                'password' => 'MotDePasseFort123!',
                'password_confirmation' => 'MotDePasseFort123!',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $created = User::query()->where('username', 'admin_sans_email')->firstOrFail();
        $this->assertNull($created->email);
        $this->assertNull($created->email_verified_at);
    }
}
