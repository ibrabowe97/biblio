<?php

namespace Tests\Unit;

use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\ReadingHistory;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DocumentMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_average_rating_returns_zero_without_reviews_and_rounds_to_one_decimal(): void
    {
        $document = Document::factory()->approved()->create();

        $this->assertSame(0.0, $document->averageRating());

        Review::factory()->for($document)->create(['rating' => 5]);
        Review::factory()->for($document)->create(['rating' => 4]);
        Review::factory()->for($document)->create(['rating' => 4]);

        $this->assertSame(4.3, $document->fresh()->averageRating());
    }

    public function test_reading_history_progress_percent_handles_zero_rounding_and_overflow(): void
    {
        $zeroTotal = new ReadingHistory(['current_page' => 5, 'total_pages' => 0]);
        $normal = new ReadingHistory(['current_page' => 1, 'total_pages' => 3]);
        $overflow = new ReadingHistory(['current_page' => 15, 'total_pages' => 10]);
        $zeroPage = new ReadingHistory(['current_page' => 0, 'total_pages' => 10]);

        $this->assertSame(0, $zeroTotal->progress_percent);
        $this->assertSame(33, $normal->progress_percent);
        $this->assertSame(100, $overflow->progress_percent);
        $this->assertSame(0, $zeroPage->progress_percent);
    }

    public function test_deleting_document_removes_unique_pdf_and_cover_files(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Storage::disk('local')->put('pdfs/unique.pdf', '%PDF-1.4 unique');
        Storage::disk('public')->put('covers/unique.jpg', 'image-bytes');

        $document = Document::factory()->approved()->create([
            'pdf_path' => 'pdfs/unique.pdf',
            'cover_path' => 'covers/unique.jpg',
        ]);

        $document->delete();

        Storage::disk('local')->assertMissing('pdfs/unique.pdf');
        Storage::disk('public')->assertMissing('covers/unique.jpg');
    }

    public function test_deleting_document_preserves_shared_pdf_and_cover_files(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Storage::disk('local')->put('pdfs/shared-demo.pdf', '%PDF-1.4 shared');
        Storage::disk('public')->put('covers/shared-cover.jpg', 'image-bytes');

        $first = Document::factory()->approved()->create([
            'pdf_path' => 'pdfs/shared-demo.pdf',
            'cover_path' => 'covers/shared-cover.jpg',
        ]);
        Document::factory()->approved()->create([
            'pdf_path' => 'pdfs/shared-demo.pdf',
            'cover_path' => 'covers/shared-cover.jpg',
        ]);

        $first->delete();

        Storage::disk('local')->assertExists('pdfs/shared-demo.pdf');
        Storage::disk('public')->assertExists('covers/shared-cover.jpg');
    }

    public function test_document_signed_pdf_url_generates_valid_temporary_signed_route(): void
    {
        $document = Document::factory()->approved()->create();

        $url = $document->signedPdfUrl();

        $this->assertStringContainsString("/documents/{$document->id}/pdf", $url);
        $this->assertStringContainsString('expires=', $url);
        $this->assertStringContainsString('signature=', $url);

        $request = Request::create($url);
        $this->assertTrue(URL::hasValidSignature($request));
    }

    public function test_document_approved_and_filter_scopes_support_all_catalog_criteria(): void
    {
        $domain = Domain::factory()->create(['slug' => 'informatique']);
        $otherDomain = Domain::factory()->create(['slug' => 'histoire']);
        $publisher = Publisher::factory()->create(['slug' => 'presses-dev']);
        $otherPublisher = Publisher::factory()->create(['slug' => 'editions-histoire']);
        $license = License::factory()->create(['code' => 'CC-BY-4.0']);
        $otherLicense = License::factory()->create(['code' => 'CC0-1.0']);

        $matching = Document::factory()->approved()->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Architecture Laravel 13',
            'published_year' => 2025,
        ]);

        Document::factory()->pending()->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Architecture Laravel 13 Brouillon',
            'published_year' => 2025,
        ]);

        Document::factory()->approved()->create([
            'domain_id' => $otherDomain->id,
            'publisher_id' => $otherPublisher->id,
            'license_id' => $otherLicense->id,
            'title' => 'Chroniques Antiques',
            'published_year' => 2020,
        ]);

        $filteredBySlugAndCode = Document::query()
            ->approved()
            ->filter([
                'q' => 'Laravel',
                'domain' => 'informatique',
                'publisher' => 'presses-dev',
                'license' => 'CC-BY-4.0',
                'year' => 2025,
            ])
            ->pluck('id')
            ->all();

        $this->assertSame([$matching->id], $filteredBySlugAndCode);

        $filteredByIds = Document::query()
            ->approved()
            ->filter([
                'domain' => $domain->id,
                'publisher' => $publisher->id,
                'license' => $license->id,
            ])
            ->pluck('id')
            ->all();

        $this->assertSame([$matching->id], $filteredByIds);
    }

    public function test_user_publication_eligibility_and_scopes(): void
    {
        $eligibleClient = User::factory()->create();
        $unverifiedClient = User::factory()->unverified()->create();
        $noTermsClient = User::factory()->withoutTerms()->create();
        $oldTermsClient = User::factory()->create(['terms_version' => '2025-01']);
        $suspendedClient = User::factory()->suspended()->create();
        $archivedAdmin = User::factory()->admin()->archived()->create();
        $activeAdmin = User::factory()->admin()->create();

        $this->assertTrue($eligibleClient->canPublishDocuments());
        $this->assertFalse($unverifiedClient->canPublishDocuments());
        $this->assertFalse($noTermsClient->canPublishDocuments());
        $this->assertFalse($oldTermsClient->canPublishDocuments());
        $this->assertFalse($suspendedClient->canPublishDocuments());
        $this->assertFalse($archivedAdmin->canPublishDocuments());
        $this->assertTrue($activeAdmin->canPublishDocuments());

        $this->assertTrue($suspendedClient->isSuspended());
        $this->assertTrue($archivedAdmin->isArchived());
        $this->assertSame(5, User::query()->active()->count());
        $this->assertSame(2, User::query()->admins()->count());
        $this->assertSame(5, User::query()->clients()->count());
    }
}
