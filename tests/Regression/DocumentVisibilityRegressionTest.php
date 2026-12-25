<?php

namespace Tests\Regression;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DocumentVisibilityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_approved_documents_never_appear_in_public_catalog_or_sidebar_count(): void
    {
        $approved = Document::factory()->approved()->create(['title' => 'Document Approuvé Visible']);
        Document::factory()->pending()->create(['title' => 'Document En Attente Caché']);
        Document::factory()->changesRequested()->create(['title' => 'Document Modifs Caché']);
        Document::factory()->rejected()->create(['title' => 'Document Rejeté Caché']);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee($approved->title);
        $response->assertDontSee('Document En Attente Caché');
        $response->assertDontSee('Document Modifs Caché');
        $response->assertDontSee('Document Rejeté Caché');
        $this->assertMatchesRegularExpression(
            '/Catalogue public\s*<\/span>\s*<span[^>]*>\s*1\s*<\/span>/s',
            $response->getContent()
        );
    }

    public function test_non_approved_documents_return_forbidden_for_guests_and_other_clients(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('pdfs/secret.pdf', SamplePdfGenerator::buildMultiPagePdf(['Confidentiel']));

        $owner = User::factory()->create();
        $otherClient = User::factory()->create();

        $documents = [
            Document::factory()->pending()->for($owner)->create(['pdf_path' => 'pdfs/secret.pdf', 'views_count' => 0]),
            Document::factory()->changesRequested()->for($owner)->create(['pdf_path' => 'pdfs/secret.pdf', 'views_count' => 0]),
            Document::factory()->rejected()->for($owner)->create(['pdf_path' => 'pdfs/secret.pdf', 'views_count' => 0]),
        ];

        foreach ($documents as $document) {
            $signedUrl = $document->signedPdfUrl();

            // Guest
            $this->get(route('documents.show', $document))->assertForbidden();
            $this->get(route('documents.read', $document))->assertForbidden();
            $this->get($signedUrl)->assertForbidden();

            // Other client
            $this->actingAs($otherClient)->get(route('documents.show', $document))->assertForbidden();
            $this->actingAs($otherClient)->get(route('documents.read', $document))->assertForbidden();
            $this->actingAs($otherClient)->get($signedUrl)->assertForbidden();

            // Views count must NOT increment on forbidden show
            $this->assertSame(0, $document->fresh()->views_count);
        }
    }

    public function test_unsigned_or_expired_pdf_urls_return_forbidden_even_for_approved_documents(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('pdfs/public.pdf', SamplePdfGenerator::buildMultiPagePdf(['Public']));

        $approved = Document::factory()->approved()->create(['pdf_path' => 'pdfs/public.pdf']);

        // Unsigned URL
        $this->get(route('documents.pdf', $approved))->assertForbidden();

        // Expired signed URL
        $expiredUrl = URL::temporarySignedRoute(
            'documents.pdf',
            now()->subMinute(),
            ['document' => $approved]
        );
        $this->get($expiredUrl)->assertForbidden();

        // Valid signed URL works
        $this->get($approved->signedPdfUrl())->assertOk();
    }

    public function test_owner_and_active_admin_can_view_read_and_stream_non_approved_documents_via_signed_url(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('pdfs/draft.pdf', SamplePdfGenerator::buildMultiPagePdf(['Brouillon']));

        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $documents = [
            Document::factory()->pending()->for($owner)->create(['pdf_path' => 'pdfs/draft.pdf']),
            Document::factory()->changesRequested()->for($owner)->create(['pdf_path' => 'pdfs/draft.pdf']),
            Document::factory()->rejected()->for($owner)->create(['pdf_path' => 'pdfs/draft.pdf']),
        ];

        foreach ($documents as $document) {
            $signedUrl = $document->signedPdfUrl();

            // Owner
            $this->actingAs($owner)->get(route('documents.show', $document))
                ->assertOk()
                ->assertSee($document->publisher->name)
                ->assertDontSee('"slug":');

            $this->actingAs($owner)->get(route('documents.read', $document))
                ->assertOk()
                ->assertSee('signature=', false);

            $this->actingAs($owner)->get($signedUrl)
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');

            // Active Admin
            $this->actingAs($admin)->get(route('documents.show', $document))->assertOk();
            $this->actingAs($admin)->get(route('documents.read', $document))
                ->assertOk()
                ->assertSee('signature=', false);
            $this->actingAs($admin)->get($signedUrl)
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
        }
    }

    public function test_submitting_review_on_non_approved_document_returns_forbidden(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $documents = [
            Document::factory()->pending()->for($owner)->create(),
            Document::factory()->changesRequested()->for($owner)->create(),
            Document::factory()->rejected()->for($owner)->create(),
        ];

        foreach ($documents as $document) {
            $this->actingAs($reviewer)->post(route('reviews.store', $document), [
                'rating' => 5,
                'comment' => 'Tentative d’avis sur document non approuvé.',
            ])->assertForbidden();

            $this->actingAs($owner)->post(route('reviews.store', $document), [
                'rating' => 4,
                'comment' => 'Auto-avis sur brouillon.',
            ])->assertForbidden();

            $this->actingAs($admin)->post(route('reviews.store', $document), [
                'rating' => 3,
                'comment' => 'Avis admin sur non approuvé.',
            ])->assertForbidden();

            // Unauthorized user cannot pollute reading history for hidden document
            $this->actingAs($reviewer)->postJson(route('history.store', $document), [
                'current_page' => 2,
                'total_pages' => 10,
            ])->assertForbidden();
        }

        $this->assertDatabaseCount('reviews', 0);
        $this->assertDatabaseCount('reading_histories', 0);
    }

    public function test_other_client_cannot_toggle_favorite_or_reading_list_on_non_approved_document(): void
    {
        $owner = User::factory()->create();
        $otherClient = User::factory()->create();

        $documents = [
            Document::factory()->pending()->for($owner)->create(),
            Document::factory()->changesRequested()->for($owner)->create(),
            Document::factory()->rejected()->for($owner)->create(),
        ];

        foreach ($documents as $document) {
            $this->actingAs($otherClient)
                ->post(route('favorites.toggle', $document))
                ->assertForbidden();

            $this->actingAs($otherClient)
                ->post(route('reading-list.toggle', $document))
                ->assertForbidden();
        }

        $this->assertDatabaseCount('favorites', 0);
        $this->assertDatabaseCount('reading_lists', 0);
    }

    public function test_previously_saved_document_disappears_from_other_users_favorites_and_reading_list_when_not_approved(): void
    {
        $owner = User::factory()->create();
        $otherClient = User::factory()->create();

        $rejectedDoc = Document::factory()->approved()->for($owner)->create([
            'title' => 'Ouvrage Ensuite Rejeté',
        ]);
        $changesDoc = Document::factory()->approved()->for($owner)->create([
            'title' => 'Ouvrage Ensuite En Révision',
        ]);
        $visibleDoc = Document::factory()->approved()->for($owner)->create([
            'title' => 'Ouvrage Toujours Approuvé',
        ]);

        // Other client saves all three while approved
        foreach ([$rejectedDoc, $changesDoc, $visibleDoc] as $doc) {
            $this->actingAs($otherClient)->post(route('favorites.toggle', $doc))->assertRedirect();
            $this->actingAs($otherClient)->post(route('reading-list.toggle', $doc))->assertRedirect();
        }

        // Later, two documents are moved out of approved status
        $rejectedDoc->update(['status' => DocumentStatus::Rejected]);
        $changesDoc->update(['status' => DocumentStatus::ChangesRequested]);

        // Other client must no longer see their metadata in /favoris or /liste-de-lecture
        $this->actingAs($otherClient)
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Ouvrage Toujours Approuvé')
            ->assertDontSee('Ouvrage Ensuite Rejeté')
            ->assertDontSee('Ouvrage Ensuite En Révision');

        $this->actingAs($otherClient)
            ->get(route('reading-list.index'))
            ->assertOk()
            ->assertSee('Ouvrage Toujours Approuvé')
            ->assertDontSee('Ouvrage Ensuite Rejeté')
            ->assertDontSee('Ouvrage Ensuite En Révision');

        // Owner can still see their own saved documents regardless of status
        $owner->favorites()->attach($changesDoc->id);
        $this->actingAs($owner)
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Ouvrage Ensuite En Révision');
    }

    public function test_profile_stats_only_count_documents_visible_to_user(): void
    {
        $owner = User::factory()->create();
        $otherClient = User::factory()->create();

        $rejectedDoc = Document::factory()->approved()->for($owner)->create();
        $changesDoc = Document::factory()->approved()->for($owner)->create();
        $visibleDoc = Document::factory()->approved()->for($owner)->create();

        // Other client interacts with all three documents while they are approved
        foreach ([$rejectedDoc, $changesDoc, $visibleDoc] as $doc) {
            $this->actingAs($otherClient)->post(route('favorites.toggle', $doc))->assertRedirect();
            $this->actingAs($otherClient)->post(route('reading-list.toggle', $doc))->assertRedirect();
            $this->actingAs($otherClient)->postJson(route('history.store', $doc), [
                'current_page' => 2,
                'total_pages' => 10,
            ])->assertOk();
        }

        // Owner also saves and reads their own document before it becomes non-approved
        $this->actingAs($owner)->post(route('favorites.toggle', $changesDoc))->assertRedirect();
        $this->actingAs($owner)->post(route('reading-list.toggle', $changesDoc))->assertRedirect();
        $this->actingAs($owner)->postJson(route('history.store', $changesDoc), [
            'current_page' => 3,
            'total_pages' => 10,
        ])->assertOk();

        // Two documents become non-approved
        $rejectedDoc->update(['status' => DocumentStatus::Rejected]);
        $changesDoc->update(['status' => DocumentStatus::ChangesRequested]);

        // Other client's /profil stats must exclude hidden documents (matching sidebar & lists)
        $otherResponse = $this->actingAs($otherClient)
            ->get(route('profile.show'))
            ->assertOk();

        $otherStats = $otherResponse->viewData('stats');
        $this->assertSame(1, $otherStats['reading_list_count']);
        $this->assertSame(1, $otherStats['favorites_count']);
        $this->assertSame(1, $otherStats['history_count']);

        // Owner's /profil stats must still count their own non-approved document
        $ownerResponse = $this->actingAs($owner)
            ->get(route('profile.show'))
            ->assertOk();

        $ownerStats = $ownerResponse->viewData('stats');
        $this->assertSame(1, $ownerStats['reading_list_count']);
        $this->assertSame(1, $ownerStats['favorites_count']);
        $this->assertSame(1, $ownerStats['history_count']);
    }
}
