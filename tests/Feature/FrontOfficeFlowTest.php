<?php

namespace Tests\Feature;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\ReadingHistory;
use App\Models\Review;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FrontOfficeFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_shows_only_approved_documents_and_applies_combined_filters(): void
    {
        $domainMatch = Domain::factory()->create(['name' => 'Informatique', 'slug' => 'informatique']);
        $domainOther = Domain::factory()->create(['name' => 'Histoire', 'slug' => 'histoire']);
        $inactiveDomain = Domain::factory()->inactive()->create(['name' => 'Domaine Inactif']);

        $publisherMatch = Publisher::factory()->create(['name' => 'Presses Open', 'slug' => 'presses-open']);
        $publisherOther = Publisher::factory()->create(['name' => 'Éditions Autre', 'slug' => 'editions-autre']);
        $inactivePublisher = Publisher::factory()->inactive()->create(['name' => 'Éditeur Inactif']);

        $licenseMatch = License::factory()->create(['name' => 'CC Attribution 4.0', 'code' => 'CC-BY-4.0']);
        $licenseOther = License::factory()->create(['name' => 'Domaine Public', 'code' => 'CC0-1.0']);
        $inactiveLicense = License::factory()->inactive()->create(['name' => 'Licence Inactive', 'code' => 'INACTIVE']);

        $target = Document::factory()->approved()->create([
            'domain_id' => $domainMatch->id,
            'publisher_id' => $publisherMatch->id,
            'license_id' => $licenseMatch->id,
            'title' => 'Architecture Laravel Moderne',
            'author' => 'Amina Ndiaye',
            'published_year' => 2025,
        ]);

        // Approved but doesn't match filters
        Document::factory()->approved()->create([
            'domain_id' => $domainOther->id,
            'publisher_id' => $publisherOther->id,
            'license_id' => $licenseOther->id,
            'title' => 'Histoire du Commerce',
            'published_year' => 2021,
        ]);

        // Matches all filters EXCEPT status is pending
        Document::factory()->pending()->create([
            'domain_id' => $domainMatch->id,
            'publisher_id' => $publisherMatch->id,
            'license_id' => $licenseMatch->id,
            'title' => 'Architecture Laravel En Attente',
            'published_year' => 2025,
        ]);

        // Filter by slug/code
        $responseBySlug = $this->get(route('catalog.index', [
            'q' => 'Laravel',
            'domain' => 'informatique',
            'publisher' => 'presses-open',
            'license' => 'CC-BY-4.0',
            'year' => 2025,
        ]));

        $responseBySlug->assertOk();
        $responseBySlug->assertSee($target->title);
        $responseBySlug->assertSee('Presses Open');
        $responseBySlug->assertDontSee('Histoire du Commerce');
        $responseBySlug->assertDontSee('Architecture Laravel En Attente');
        $responseBySlug->assertDontSee($inactiveDomain->name);
        $responseBySlug->assertDontSee($inactivePublisher->name);
        $responseBySlug->assertDontSee($inactiveLicense->name);

        // Filter by numeric IDs
        $responseById = $this->get(route('catalog.index', [
            'q' => 'Amina',
            'domain' => $domainMatch->id,
            'publisher' => $publisherMatch->id,
            'license' => $licenseMatch->id,
            'year' => 2025,
        ]));

        $responseById->assertOk();
        $responseById->assertSee($target->title);
        $responseById->assertDontSee('Histoire du Commerce');
    }

    public function test_signed_pdf_streaming_returns_range_and_security_headers_and_reader_renders_toolbar(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('pdfs/guide.pdf', SamplePdfGenerator::buildMultiPagePdf(['Page 1', 'Page 2']));

        $document = Document::factory()->approved()->create([
            'pdf_path' => 'pdfs/guide.pdf',
            'views_count' => 10,
        ]);

        // Show page increments views_count
        $this->get(route('documents.show', $document))
            ->assertOk()
            ->assertSee($document->publisher->name)
            ->assertSee($document->license->code);

        $this->assertSame(11, $document->fresh()->views_count);

        // Reader page includes toolbar controls (Light/Sepia/Dark, Prev/Next, Zoom, Fullscreen) & signed URL
        $readResponse = $this->get(route('documents.read', $document));
        $readResponse->assertOk();
        $readResponse->assertSee('data-reader-theme="light"', false);
        $readResponse->assertSee('data-reader-theme="sepia"', false);
        $readResponse->assertSee('data-reader-theme="dark"', false);
        $readResponse->assertSee('id="pdf-prev"', false);
        $readResponse->assertSee('id="pdf-next"', false);
        $readResponse->assertSee('id="pdf-page-input"', false);
        $readResponse->assertSee('id="pdf-zoom-in"', false);
        $readResponse->assertSee('id="pdf-zoom-out"', false);
        $readResponse->assertSee('id="pdf-fullscreen"', false);
        $readResponse->assertSee('signature=', false);

        // Signed PDF streaming response headers
        $this->get($document->signedPdfUrl())
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('accept-ranges', 'bytes')
            ->assertHeader('x-content-type-options', 'nosniff')
            ->assertHeader('content-disposition', 'inline; filename="document-'.$document->id.'.pdf"');

        // Missing PDF file returns 404
        $missingDoc = Document::factory()->approved()->create(['pdf_path' => 'pdfs/non-existent.pdf']);
        $this->get($missingDoc->signedPdfUrl())->assertNotFound();
    }

    public function test_user_can_manage_favorites_reading_list_history_and_review_approved_document(): void
    {
        $user = User::factory()->create();
        $document = Document::factory()->approved()->create();

        // Toggle favorite ON
        $this->actingAs($user)
            ->post(route('favorites.toggle', $document))
            ->assertRedirect();

        // Toggle reading list ON
        $this->actingAs($user)
            ->post(route('reading-list.toggle', $document))
            ->assertRedirect();

        // Save reading progress
        $this->actingAs($user)
            ->postJson(route('history.store', $document), [
                'current_page' => 3,
                'total_pages' => 12,
            ])
            ->assertOk()
            ->assertJson([
                'current_page' => 3,
                'total_pages' => 12,
                'progress_percent' => 25,
            ]);

        // Submit review on approved document
        $this->actingAs($user)
            ->post(route('reviews.store', $document), [
                'rating' => 5,
                'comment' => 'Très clair et bien structuré.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'document_id' => $document->id,
            'rating' => 5,
        ]);

        // Lists & history pages load with eager-loaded publisher/domain and sidebar counts
        $favoritesPage = $this->actingAs($user)->get(route('favorites.index'));
        $favoritesPage->assertOk();
        $favoritesPage->assertSee($document->title);
        $favoritesPage->assertSee($document->publisher->name);
        $this->assertMatchesRegularExpression(
            '/Mes favoris\s*<\/span>\s*<span[^>]*>\s*1\s*<\/span>/s',
            $favoritesPage->getContent()
        );

        $readingListPage = $this->actingAs($user)->get(route('reading-list.index'));
        $readingListPage->assertOk();
        $readingListPage->assertSee($document->title);
        $this->assertMatchesRegularExpression(
            '/Ma liste de lecture\s*<\/span>\s*<span[^>]*>\s*1\s*<\/span>/s',
            $readingListPage->getContent()
        );

        $historyPage = $this->actingAs($user)->get(route('history.index'));
        $historyPage->assertOk();
        $historyPage->assertSee($document->title);
        $historyPage->assertSee('Reprendre à la page 3');
        $this->assertMatchesRegularExpression(
            '/Historique de lecture\s*<\/span>\s*<span[^>]*>\s*1\s*<\/span>/s',
            $historyPage->getContent()
        );
    }

    public function test_author_editing_changes_requested_document_resubmits_it_to_pending(): void
    {
        $author = User::factory()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $document = Document::factory()->changesRequested('Merci de préciser la bibliographie.')->for($author)->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Titre initial',
        ]);

        // Edit page shows moderation note & resubmit guidance
        $this->actingAs($author)->get(route('documents.edit', $document))
            ->assertOk()
            ->assertSee('Merci de préciser la bibliographie.');

        // Submitting update transitions status back to pending
        $response = $this->actingAs($author)->put(route('documents.update', $document), [
            'title' => 'Titre corrigé avec bibliographie',
            'author' => $document->author,
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'published_year' => $document->published_year,
            'description' => 'Description complétée avec références bibliographiques.',
            'page_count' => $document->page_count,
        ]);

        $response->assertRedirect(route('documents.show', $document));
        $response->assertSessionHas('status', 'Document modifié et re-soumis pour modération.');

        $document->refresh();
        $this->assertSame(DocumentStatus::Pending, $document->status);
        $this->assertSame('Titre corrigé avec bibliographie', $document->title);
    }

    public function test_profile_displays_status_badges_moderation_notes_policy_gated_actions_and_real_stats(): void
    {
        $author = User::factory()->create();

        $approvedDoc = Document::factory()->approved()->for($author)->create(['title' => 'Doc Approuvé']);
        $pendingDoc = Document::factory()->pending()->for($author)->create(['title' => 'Doc En Attente']);
        $changesDoc = Document::factory()->changesRequested('Ajouter le résumé exécutif.')->for($author)->create(['title' => 'Doc À Corriger']);
        $rejectedDoc = Document::factory()->rejected('Licence non conforme.')->for($author)->create(['title' => 'Doc Rejeté']);

        $otherApproved = Document::factory()->approved()->create();
        $author->readingList()->attach($otherApproved->id);
        $author->favorites()->attach([$otherApproved->id, $approvedDoc->id]);
        ReadingHistory::create([
            'user_id' => $author->id,
            'document_id' => $otherApproved->id,
            'current_page' => 2,
            'total_pages' => 10,
            'last_read_at' => now(),
        ]);
        Review::create([
            'user_id' => $author->id,
            'document_id' => $otherApproved->id,
            'rating' => 5,
            'comment' => 'Excellent.',
        ]);

        $response = $this->actingAs($author)->get(route('profile.show'));

        $response->assertOk();

        // Status badges for all 4 statuses
        $response->assertSee('Approuvé');
        $response->assertSee('En attente');
        $response->assertSee('Modifications demandées');
        $response->assertSee('Rejeté');

        // Moderation notes visible for changes_requested & rejected
        $response->assertSee('Ajouter le résumé exécutif.');
        $response->assertSee('Licence non conforme.');

        // Edit links only present for editable docs (pending & changes_requested), NOT approved or rejected
        $response->assertSee(route('documents.edit', $pendingDoc), false);
        $response->assertSee(route('documents.edit', $changesDoc), false);
        $response->assertDontSee(route('documents.edit', $approvedDoc), false);
        $response->assertDontSee(route('documents.edit', $rejectedDoc), false);

        // Real stats passed & rendered
        $response->assertViewHas('stats', [
            'documents_count' => 4,
            'approved_documents_count' => 1,
            'reading_list_count' => 1,
            'favorites_count' => 2,
            'history_count' => 1,
            'reviews_count' => 1,
        ]);
        $response->assertSee('Documents approuvés');
        $response->assertSee('Avis publiés');
    }
}
