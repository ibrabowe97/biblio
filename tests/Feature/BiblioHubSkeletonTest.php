<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Domain;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BiblioHubSkeletonTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_loads_and_filters_documents(): void
    {
        $domain = Domain::factory()->create(['name' => 'Informatique', 'slug' => 'informatique']);
        $otherDomain = Domain::factory()->create(['name' => 'Histoire', 'slug' => 'histoire']);

        Document::factory()->create([
            'domain_id' => $domain->id,
            'title' => 'Laravel en Pratique',
            'publisher' => 'Presses Dev',
            'published_year' => 2025,
        ]);

        Document::factory()->create([
            'domain_id' => $otherDomain->id,
            'title' => 'Chroniques Antiques',
            'publisher' => 'Éditions Histoire',
            'published_year' => 2020,
        ]);

        $response = $this->get(route('catalog.index', [
            'q' => 'Laravel',
            'domain' => 'informatique',
            'publisher' => 'Presses Dev',
            'year' => 2025,
        ]));

        $response->assertOk();
        $response->assertSee('Laravel en Pratique');
        $response->assertDontSee('Chroniques Antiques');
    }

    public function test_user_can_register_login_and_logout_with_username(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Awa Diallo',
            'username' => 'awa_diallo',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect(route('catalog.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['username' => 'awa_diallo']);

        $this->post(route('logout'))->assertRedirect(route('catalog.index'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'username' => 'awa_diallo',
            'password' => 'secret1234',
        ])->assertRedirect(route('catalog.index'));

        $this->assertAuthenticated();
    }

    public function test_authenticated_user_can_publish_document_and_stream_private_pdf(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $user = User::factory()->create();
        $domain = Domain::factory()->create();

        $pdfContent = SamplePdfGenerator::buildMultiPagePdf(['Page 1', 'Page 2']);
        $pdf = UploadedFile::fake()->createWithContent('manuel.pdf', $pdfContent);

        $response = $this->actingAs($user)->post(route('documents.store'), [
            'title' => 'Guide Laravel 13',
            'author' => 'Auteur Test',
            'domain_id' => $domain->id,
            'publisher' => 'BiblioPress',
            'published_year' => 2025,
            'description' => 'Un guide pratique complet.',
            'pdf' => $pdf,
        ]);

        $document = Document::firstOrFail();
        $response->assertRedirect(route('documents.show', $document));
        Storage::disk('local')->assertExists($document->pdf_path);

        $this->get(route('documents.pdf', $document))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_can_toggle_lists_save_reading_progress_and_review(): void
    {
        $user = User::factory()->create();
        $document = Document::factory()->create();

        $this->actingAs($user)
            ->post(route('reading-list.toggle', $document))
            ->assertRedirect();
        $this->assertDatabaseHas('reading_lists', [
            'user_id' => $user->id,
            'document_id' => $document->id,
        ]);

        $this->actingAs($user)
            ->post(route('favorites.toggle', $document))
            ->assertRedirect();
        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'document_id' => $document->id,
        ]);

        $this->actingAs($user)
            ->postJson(route('history.store', $document), [
                'current_page' => 2,
                'total_pages' => 10,
            ])
            ->assertOk()
            ->assertJson([
                'current_page' => 2,
                'total_pages' => 10,
                'progress_percent' => 20,
            ]);

        $this->actingAs($user)
            ->post(route('reviews.store', $document), [
                'rating' => 5,
                'comment' => 'Excellent ouvrage.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'document_id' => $document->id,
            'rating' => 5,
        ]);
    }

    public function test_document_policy_restricts_edit_and_delete_to_owner_or_admin(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $document = Document::factory()->for($owner)->create();

        $this->actingAs($otherUser)
            ->delete(route('documents.destroy', $document))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('documents.destroy', $document))
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
    }
}
