<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrenchLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_pagination_renders_french_labels_without_english_strings(): void
    {
        Document::factory()->approved()->count(13)->create();

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('Navigation de pagination');
        $response->assertSee('Affichage de');
        $response->assertSee('résultats');
        $response->assertSee('Aller à la page 2');
        $response->assertDontSee('Pagination Navigation');
        $response->assertDontSee('Showing');
        $response->assertDontSee('results');
        $response->assertDontSee('Go to page 2');
    }

    public function test_verify_email_notification_renders_fully_in_french(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => 'lecteur@bibliohub.fr',
        ]);

        $mailMessage = (new VerifyEmail)->toMail($user);
        $renderedHtml = $mailMessage->render()->toHtml();

        $this->assertSame("Vérifier l'adresse e-mail", $mailMessage->subject);
        $this->assertSame("Vérifier l'adresse e-mail", $mailMessage->actionText);
        $this->assertContains(
            'Veuillez cliquer sur le bouton ci-dessous pour vérifier votre adresse e-mail.',
            $mailMessage->introLines,
        );
        $this->assertContains(
            "Si vous n'avez pas créé de compte, aucune action supplémentaire n'est requise.",
            $mailMessage->outroLines,
        );

        $this->assertStringContainsString('Bonjour !', $renderedHtml);
        $this->assertStringContainsString('Cordialement,', $renderedHtml);
        $this->assertStringContainsString('Tous droits réservés.', $renderedHtml);
        $this->assertStringContainsString('Si vous ne parvenez pas à cliquer sur le bouton', $renderedHtml);

        $this->assertStringNotContainsString('Verify your email address', $renderedHtml);
        $this->assertStringNotContainsString('Verify Email Address', $renderedHtml);
        $this->assertStringNotContainsString('Please click the button below', $renderedHtml);
        $this->assertStringNotContainsString('Hello!', $renderedHtml);
        $this->assertStringNotContainsString('Regards,', $renderedHtml);
        $this->assertStringNotContainsString('All rights reserved.', $renderedHtml);
        $this->assertStringNotContainsString("If you're having trouble clicking", $renderedHtml);
    }

    public function test_validation_errors_use_french_attribute_names_for_reading_progress_login_and_moderation(): void
    {
        $client = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $document = Document::factory()->approved()->create();

        // Login (guest): remember -> "se souvenir de moi"
        $this->post(route('login.store'), [
            'username' => $client->username,
            'password' => 'password',
            'remember' => 'invalide',
        ])->assertSessionHasErrors([
            'remember' => 'Le champ se souvenir de moi doit être vrai ou faux.',
        ]);

        // Reading progress: current_page -> "page actuelle"
        $this->actingAs($client)
            ->postJson(route('history.store', $document), [
                'current_page' => 'invalide',
                'total_pages' => 10,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'current_page' => 'Le champ page actuelle doit être un entier.',
            ]);

        // Admin document moderation update: approve_after_save -> "approuver après enregistrement"
        $this->actingAs($admin, 'admin')
            ->put(route('admin.documents.update', $document), [
                'title' => $document->title,
                'author' => $document->author,
                'domain_id' => $document->domain_id,
                'publisher_id' => $document->publisher_id,
                'license_id' => $document->license_id,
                'published_year' => $document->published_year,
                'description' => $document->description,
                'approve_after_save' => 'invalide',
            ])
            ->assertSessionHasErrors([
                'approve_after_save' => 'Le champ approuver après enregistrement doit être vrai ou faux.',
            ]);
    }
}
