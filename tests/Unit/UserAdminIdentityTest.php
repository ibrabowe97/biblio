<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserAdminIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_admin_identity_normalizes_fields_verifies_new_email_and_ignores_blank_password(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Initial Admin',
            'username' => 'initial_admin',
            'email' => null,
            'email_verified_at' => null,
            'password' => 'InitialPass123!',
        ]);

        $admin->updateAdminIdentity(
            name: '  Claire Modératrice  ',
            username: '  claire_mod  ',
            email: '  Claire.Mod@BiblioHub.FR  ',
            password: '',
        );

        $admin->refresh();

        $this->assertSame('Claire Modératrice', $admin->name);
        $this->assertSame('claire_mod', $admin->username);
        $this->assertSame('claire.mod@bibliohub.fr', $admin->email);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue(Hash::check('InitialPass123!', $admin->password));
    }

    public function test_update_admin_identity_preserves_existing_verification_updates_non_empty_password_and_normalizes_blank_email_to_null(): void
    {
        $verifiedAt = now()->subDays(10)->startOfSecond();

        $verifiedAdmin = User::factory()->admin()->create([
            'name' => 'Admin Vérifié',
            'username' => 'admin_verifie',
            'email' => 'ancien@bibliohub.fr',
            'email_verified_at' => $verifiedAt,
            'password' => 'OldPass123!',
        ]);

        // Updating with null password preserves password and keeps original email_verified_at timestamp
        $verifiedAdmin->updateAdminIdentity(
            name: 'Admin Vérifié',
            username: 'admin_verifie',
            email: 'NOUVEAU@BIBLIOHUB.FR',
            password: null,
        );

        $verifiedAdmin->refresh();
        $this->assertSame('nouveau@bibliohub.fr', $verifiedAdmin->email);
        $this->assertTrue($verifiedAt->equalTo($verifiedAdmin->email_verified_at));
        $this->assertTrue(Hash::check('OldPass123!', $verifiedAdmin->password));

        // Updating with non-empty password hashes and stores the new password
        $verifiedAdmin->updateAdminIdentity(
            name: 'Admin Vérifié',
            username: 'admin_verifie',
            email: 'nouveau@bibliohub.fr',
            password: 'NewStrongPass999!',
        );

        $verifiedAdmin->refresh();
        $this->assertTrue(Hash::check('NewStrongPass999!', $verifiedAdmin->password));

        // Whitespace-only email normalizes to null and does not verify an unverified admin
        $unverifiedAdmin = User::factory()->admin()->create([
            'email' => null,
            'email_verified_at' => null,
        ]);

        $unverifiedAdmin->updateAdminIdentity(
            name: 'Sans Email',
            username: 'sans_email',
            email: '   ',
        );

        $unverifiedAdmin->refresh();
        $this->assertNull($unverifiedAdmin->email);
        $this->assertNull($unverifiedAdmin->email_verified_at);
    }

    public function test_clearing_verified_admin_email_revokes_email_verification_and_publish_eligibility(): void
    {
        $adminClearingWithEmptyString = User::factory()->admin()->create([
            'name' => 'Admin Vérifié',
            'username' => 'admin_clear_empty',
            'email' => 'verified1@bibliohub.fr',
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
            'terms_version' => User::CURRENT_TERMS_VERSION,
        ]);

        $this->assertTrue($adminClearingWithEmptyString->hasVerifiedEmail());
        $this->assertTrue($adminClearingWithEmptyString->canPublishDocuments());

        $adminClearingWithEmptyString->updateAdminIdentity(
            name: 'Admin Vérifié',
            username: 'admin_clear_empty',
            email: '',
        );

        $adminClearingWithEmptyString->refresh();

        $this->assertNull($adminClearingWithEmptyString->email);
        $this->assertNull($adminClearingWithEmptyString->email_verified_at);
        $this->assertFalse($adminClearingWithEmptyString->hasVerifiedEmail());
        $this->assertFalse($adminClearingWithEmptyString->canPublishDocuments());

        $adminClearingWithNull = User::factory()->admin()->create([
            'name' => 'Admin Vérifié Deux',
            'username' => 'admin_clear_null',
            'email' => 'verified2@bibliohub.fr',
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
            'terms_version' => User::CURRENT_TERMS_VERSION,
        ]);

        $adminClearingWithNull->updateAdminIdentity(
            name: 'Admin Vérifié Deux',
            username: 'admin_clear_null',
            email: null,
        );

        $adminClearingWithNull->refresh();

        $this->assertNull($adminClearingWithNull->email);
        $this->assertNull($adminClearingWithNull->email_verified_at);
        $this->assertFalse($adminClearingWithNull->hasVerifiedEmail());
        $this->assertFalse($adminClearingWithNull->canPublishDocuments());
    }
}
