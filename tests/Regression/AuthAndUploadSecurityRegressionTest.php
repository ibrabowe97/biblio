<?php

namespace Tests\Regression;

use App\Enums\UserStatus;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndUploadSecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_suspended_user_is_blocked_at_login_with_reason(): void
    {
        $user = User::factory()->suspended('Non-respect des droits d’auteur')->create([
            'username' => 'user_suspendu',
            'password' => 'MotDePasse123!',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'MotDePasse123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();

        $error = session('errors')->first('username');
        $this->assertStringContainsString('suspendu', mb_strtolower($error));
        $this->assertStringContainsString('Non-respect des droits d’auteur', $error);
    }

    public function test_archived_user_is_blocked_at_login_with_reason(): void
    {
        $user = User::factory()->archived('Clôture du compte demandée')->create([
            'username' => 'user_archive',
            'password' => 'MotDePasse123!',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'MotDePasse123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();

        $error = session('errors')->first('username');
        $this->assertStringContainsString('archivé', mb_strtolower($error));
        $this->assertStringContainsString('Clôture du compte demandée', $error);
    }

    public function test_logged_in_user_suspended_mid_session_is_kicked_out_on_next_request(): void
    {
        $user = User::factory()->create();

        // L'utilisateur est connecté puis suspendu par un administrateur
        $user->update([
            'status' => UserStatus::Suspended,
            'status_reason' => 'Activité suspecte détectée',
            'suspended_at' => now(),
        ]);

        $webResponse = $this->actingAs($user)->get(route('profile.show'));

        $webResponse->assertRedirect(route('login'));
        $webResponse->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertStringContainsString('Activité suspecte détectée', session('errors')->first('username'));

        // Requête JSON également rejetée en 403
        $jsonResponse = $this->actingAs($user)->getJson(route('profile.show'));

        $jsonResponse->assertForbidden()
            ->assertJsonFragment(['message' => 'Votre compte est actuellement suspendu et ne peut pas accéder à BiblioHub. Motif : Activité suspecte détectée']);
        $this->assertGuest();
    }

    public function test_logged_in_user_archived_mid_session_is_kicked_out_on_next_request(): void
    {
        $user = User::factory()->create();

        $user->update([
            'status' => UserStatus::Archived,
            'status_reason' => 'Compte archivé par l’administration',
            'archived_at' => now(),
        ]);

        $webResponse = $this->actingAs($user)->get(route('catalog.index'));

        $webResponse->assertRedirect(route('login'));
        $webResponse->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertStringContainsString('archivé', mb_strtolower(session('errors')->first('username')));
        $this->assertStringContainsString('Compte archivé par l’administration', session('errors')->first('username'));

        $jsonResponse = $this->actingAs($user)->getJson(route('catalog.index'));

        $jsonResponse->assertForbidden()
            ->assertJsonFragment(['message' => 'Votre compte a été archivé et ne peut plus accéder à BiblioHub. Motif : Compte archivé par l’administration']);
        $this->assertGuest();
    }

    public function test_unverified_user_cannot_bypass_upload_form_via_direct_post(): void
    {
        Storage::fake('local');

        $unverifiedUser = User::factory()->unverified()->create();
        $payload = $this->validUploadPayload();

        $this->actingAs($unverifiedUser)
            ->post(route('documents.store'), $payload)
            ->assertForbidden();

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_verified_user_without_terms_cannot_bypass_upload_form_via_direct_post(): void
    {
        Storage::fake('local');

        $userWithoutTerms = User::factory()->withoutTerms()->create();
        $payload = $this->validUploadPayload();

        $this->actingAs($userWithoutTerms)
            ->post(route('documents.store'), $payload)
            ->assertForbidden();

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_direct_post_with_free_text_or_nonexistent_references_fails_validation(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $inactiveDomain = Domain::factory()->inactive()->create();
        $pdf = UploadedFile::fake()->createWithContent(
            'valide.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Page 1'])
        );

        $badPayload = [
            'title' => 'Tentative Injection Référentiels',
            'author' => 'Auteur Test',
            'domain_id' => $inactiveDomain->id,
            'publisher_id' => 'Maison Libre Non Référencée',
            'license_id' => 999999,
            'license_attestation' => '1',
            'published_year' => 2025,
            'description' => 'Tentative avec valeurs hors référentiel.',
            'pdf' => $pdf,
        ];

        $this->actingAs($user)
            ->from(route('documents.create'))
            ->post(route('documents.store'), $badPayload)
            ->assertRedirect(route('documents.create'))
            ->assertSessionHasErrors(['domain_id', 'publisher_id', 'license_id']);

        $this->actingAs($user)
            ->postJson(route('documents.store'), [
                ...$badPayload,
                'domain_id' => 'Domaine Inventé',
                'pdf' => UploadedFile::fake()->createWithContent(
                    'valide2.pdf',
                    SamplePdfGenerator::buildMultiPagePdf(['Page 1'])
                ),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['domain_id', 'publisher_id', 'license_id']);

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_direct_post_with_text_file_renamed_to_pdf_fails_validation(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $payload = $this->validUploadPayload();
        $payload['pdf'] = UploadedFile::fake()->createWithContent(
            'virus.pdf',
            'Ceci est un simple fichier .txt renommé en .pdf'
        );

        $this->actingAs($user)
            ->from(route('documents.create'))
            ->post(route('documents.store'), $payload)
            ->assertRedirect(route('documents.create'))
            ->assertSessionHasErrors('pdf');

        $payload['pdf'] = UploadedFile::fake()->createWithContent(
            'virus-json.pdf',
            'Ceci est un simple fichier .txt renommé en .pdf'
        );

        $this->actingAs($user)
            ->postJson(route('documents.store'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('pdf');

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_upload_create_view_renders_cleanly_for_all_active_user_readiness_states(): void
    {
        Domain::factory()->create();
        Publisher::factory()->create();
        License::factory()->create();

        $lightweight = User::factory()->lightweight()->create();
        $unverified = User::factory()->unverified()->create();
        $withoutTerms = User::factory()->withoutTerms()->create();
        $ready = User::factory()->create();

        foreach ([$lightweight, $unverified, $withoutTerms, $ready] as $user) {
            $this->actingAs($user)
                ->get(route('documents.create'))
                ->assertOk();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validUploadPayload(): array
    {
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        return [
            'title' => 'Manuel de Référence',
            'author' => 'Dr. Fatou Ndiaye',
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'license_attestation' => '1',
            'published_year' => 2025,
            'description' => 'Un document scientifique sous licence libre.',
            'pdf' => UploadedFile::fake()->createWithContent(
                'manuel.pdf',
                SamplePdfGenerator::buildMultiPagePdf(['Page 1'])
            ),
        ];
    }
}
