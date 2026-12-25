<?php

namespace Tests\Feature;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class UploadGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_cgu_and_tos_pages_are_accessible_in_french(): void
    {
        $this->get('/cgu')
            ->assertOk()
            ->assertSee('Conditions Générales d’Utilisation')
            ->assertSee('BiblioHub');

        $this->get('/tos')
            ->assertOk()
            ->assertSee('Conditions de Service')
            ->assertSee('licence libre');

        $this->assertSame(url('/cgu'), route('legal.cgu'));
        $this->assertSame(url('/tos'), route('legal.tos'));
    }

    public function test_authenticated_user_must_check_box_and_can_accept_current_terms(): void
    {
        $user = User::factory()->withoutTerms()->create();

        // Sans la case cochée, la validation échoue
        $this->actingAs($user)
            ->from(route('documents.create'))
            ->post('/conditions/accepter', [])
            ->assertRedirect(route('documents.create'))
            ->assertSessionHasErrors('accept_terms');

        $this->assertNull($user->fresh()->terms_accepted_at);

        // Avec la case cochée, l'acceptation est enregistrée
        $response = $this->actingAs($user)
            ->from(route('documents.create'))
            ->post(route('terms.accept'), [
                'accept_terms' => '1',
            ]);

        $response->assertRedirect(route('documents.create'));
        $response->assertSessionHas('status');

        $user->refresh();
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertSame('2026-01', $user->terms_version);
        $this->assertTrue($user->hasAcceptedCurrentTerms());
    }

    public function test_user_can_add_and_update_email_which_resets_verification_and_sends_notification(): void
    {
        Notification::fake();

        $otherUser = User::factory()->create(['email' => 'pris@exemple.fr']);
        $user = User::factory()->lightweight()->create();

        // Rejette un email déjà utilisé
        $this->actingAs($user)
            ->from(route('profile.show'))
            ->put('/profil/email', ['email' => $otherUser->email])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();

        // Ajout d'un email sur un compte léger -> envoie la vérification
        $this->actingAs($user)
            ->from(route('documents.create'))
            ->put(route('profile.email'), ['email' => 'awa@bibliohub.fr'])
            ->assertRedirect(route('documents.create'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('awa@bibliohub.fr', $user->email);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentToTimes($user, VerifyEmail::class, 1);

        // Si l'utilisateur vérifie son email puis le change, email_verified_at est réinitialisé et un nouvel email est envoyé
        $user->markEmailAsVerified();
        $this->assertTrue($user->hasVerifiedEmail());

        $this->actingAs($user)
            ->from(route('profile.show'))
            ->put(route('profile.email'), ['email' => 'nouveau@bibliohub.fr'])
            ->assertRedirect(route('profile.show'));

        $user->refresh();
        $this->assertSame('nouveau@bibliohub.fr', $user->email);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentToTimes($user, VerifyEmail::class, 2);
    }

    public function test_email_verification_notice_signed_link_and_resend_work(): void
    {
        Notification::fake();

        // 1. Utilisateur sans email qui tente de renvoyer le lien -> warning en français, aucune notification envoyée
        $lightweightUser = User::factory()->lightweight()->create();

        $this->actingAs($lightweightUser)
            ->get('/email/verifier')
            ->assertOk()
            ->assertSee('Vérification de votre adresse e-mail');

        $this->actingAs($lightweightUser)
            ->from(route('verification.notice'))
            ->post('/email/verification-notification')
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('warning');

        $this->assertStringContainsString('adresse e-mail', mb_strtolower((string) session('warning')));
        Notification::assertNothingSent();

        // 2. Utilisateur avec email non vérifié -> peut renvoyer la notification
        $unverifiedUser = User::factory()->unverified()->create([
            'email' => 'contributeur@bibliohub.fr',
        ]);

        $this->actingAs($unverifiedUser)
            ->from(route('verification.notice'))
            ->post(route('verification.send'))
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status');

        Notification::assertSentTo($unverifiedUser, VerifyEmail::class);

        // 3. Lien signé invalide refusé (403)
        $this->actingAs($unverifiedUser)
            ->get('/email/verifier/'.$unverifiedUser->id.'/'.sha1($unverifiedUser->email))
            ->assertForbidden();

        // 4. Lien signé valide marque l'email comme vérifié
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $unverifiedUser->getKey(),
                'hash' => sha1($unverifiedUser->getEmailForVerification()),
            ]
        );

        $this->actingAs($unverifiedUser)
            ->get($verificationUrl)
            ->assertRedirect(route('documents.create'))
            ->assertSessionHas('status');

        $this->assertTrue($unverifiedUser->fresh()->hasVerifiedEmail());
    }

    public function test_upload_create_page_shows_readiness_checklist_until_user_unlocks_publishing(): void
    {
        $activeDomain = Domain::factory()->create(['name' => 'Informatique Active', 'is_active' => true]);
        $inactiveDomain = Domain::factory()->inactive()->create(['name' => 'Domaine Inactif']);
        $activePublisher = Publisher::factory()->create(['name' => 'Éditions Libres', 'is_active' => true]);
        $inactivePublisher = Publisher::factory()->inactive()->create(['name' => 'Éditeur Inactif']);
        $activeLicense = License::factory()->create(['name' => 'Creative Commons CC BY 4.0', 'code' => 'CC-BY-4.0', 'is_active' => true]);
        $inactiveLicense = License::factory()->inactive()->create(['name' => 'Licence Inactive', 'code' => 'INACTIVE']);

        $lightweightUser = User::factory()->lightweight()->create();

        // Utilisateur léger -> voit la checklist étape par étape avec liens CGU/ToS
        $this->actingAs($lightweightUser)
            ->get(route('documents.create'))
            ->assertOk()
            ->assertSee('Conditions préalables à la publication')
            ->assertSee(route('legal.cgu'), false)
            ->assertSee(route('legal.tos'), false)
            ->assertSee(route('terms.accept'), false)
            ->assertSee(route('profile.email'), false)
            ->assertDontSee('name="license_attestation"', false);

        // Utilisateur prêt -> voit le formulaire complet avec uniquement les référentiels actifs
        $readyUser = User::factory()->create();

        $this->actingAs($readyUser)
            ->get(route('documents.create'))
            ->assertOk()
            ->assertSee('name="domain_id"', false)
            ->assertSee('name="publisher_id"', false)
            ->assertSee('name="license_id"', false)
            ->assertSee('name="license_attestation"', false)
            ->assertSee($activeDomain->name)
            ->assertDontSee($inactiveDomain->name)
            ->assertSee($activePublisher->name)
            ->assertDontSee($inactivePublisher->name)
            ->assertSee($activeLicense->name)
            ->assertDontSee($inactiveLicense->name);
    }

    public function test_unlocked_user_can_submit_valid_pdf_which_is_stored_privately_as_pending(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $user = User::factory()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $pdf = UploadedFile::fake()->createWithContent(
            'cours-algorithmes.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Chapitre 1', 'Chapitre 2'])
        );

        $response = $this->actingAs($user)->post(route('documents.store'), [
            'title' => 'Algorithmique et Structures de Données',
            'author' => 'Dr. Amadou Bah',
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'license_attestation' => '1',
            'published_year' => 2025,
            'page_count' => 142,
            'description' => 'Un manuel complet en licence libre pour les étudiants.',
            'pdf' => $pdf,
        ]);

        $document = Document::firstOrFail();

        $response->assertRedirect(route('documents.show', $document));
        $response->assertSessionHas('status');
        $this->assertStringContainsString('modération', mb_strtolower((string) session('status')));

        $this->assertSame($user->id, $document->user_id);
        $this->assertSame($domain->id, $document->domain_id);
        $this->assertSame($publisher->id, $document->publisher_id);
        $this->assertSame($license->id, $document->license_id);
        $this->assertSame(DocumentStatus::Pending, $document->status);
        $this->assertStringStartsWith('pdfs/', $document->pdf_path);
        Storage::disk('local')->assertExists($document->pdf_path);
        Storage::disk('public')->assertMissing($document->pdf_path);
    }

    public function test_upload_rejects_missing_license_attestation_and_fake_pdf(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $fakePdf = UploadedFile::fake()->createWithContent(
            'faux-document.pdf',
            'Ceci est du texte brut renommé en .pdf.'
        );

        $response = $this->actingAs($user)
            ->from(route('documents.create'))
            ->post(route('documents.store'), [
                'title' => 'Faux document',
                'author' => 'Inconnu',
                'domain_id' => $domain->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
                'published_year' => 2025,
                'description' => 'Tentative de dépôt invalide.',
                'pdf' => $fakePdf,
            ]);

        $response->assertRedirect(route('documents.create'));
        $response->assertSessionHasErrors(['license_attestation', 'pdf']);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_update_document_validates_active_references_and_pdf_binary(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $domain = Domain::factory()->create();
        $newDomain = Domain::factory()->create();
        $inactiveDomain = Domain::factory()->inactive()->create();
        $publisher = Publisher::factory()->create();
        $newPublisher = Publisher::factory()->create();
        $license = License::factory()->create();
        $newLicense = License::factory()->create();

        $document = Document::factory()
            ->for($user)
            ->pending()
            ->create([
                'domain_id' => $domain->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
            ]);

        // Rejette un domaine inactif et un faux PDF lors de la modification
        $fakePdf = UploadedFile::fake()->createWithContent('fake.pdf', 'plain text');

        $this->actingAs($user)
            ->from(route('documents.edit', $document))
            ->put(route('documents.update', $document), [
                'title' => 'Titre modifié',
                'author' => 'Auteur modifié',
                'domain_id' => $inactiveDomain->id,
                'publisher_id' => 'texte-libre-invalide',
                'license_id' => 999999,
                'published_year' => 2025,
                'description' => 'Nouvelle description.',
                'pdf' => $fakePdf,
            ])
            ->assertRedirect(route('documents.edit', $document))
            ->assertSessionHasErrors(['domain_id', 'publisher_id', 'license_id', 'pdf']);

        // Accepte des référentiels actifs valides
        $this->actingAs($user)
            ->put(route('documents.update', $document), [
                'title' => 'Titre corrigé',
                'author' => 'Auteur corrigé',
                'domain_id' => $newDomain->id,
                'publisher_id' => $newPublisher->id,
                'license_id' => $newLicense->id,
                'published_year' => 2025,
                'description' => 'Description corrigée.',
            ])
            ->assertRedirect(route('documents.show', $document));

        $document->refresh();
        $this->assertSame('Titre corrigé', $document->title);
        $this->assertSame($newDomain->id, $document->domain_id);
        $this->assertSame($newPublisher->id, $document->publisher_id);
        $this->assertSame($newLicense->id, $document->license_id);
    }
}
