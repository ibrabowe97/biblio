<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_renders_all_editorial_sections_and_only_approved_documents(): void
    {
        $domain = Domain::factory()->create(['name' => 'Informatique', 'slug' => 'informatique']);
        Domain::factory()->create(['name' => 'Sciences', 'slug' => 'sciences']);
        Domain::factory()->inactive()->create(['name' => 'Domaine Inactif']);

        $publisher = Publisher::factory()->create(['name' => 'Institut Polytechnique', 'slug' => 'institut-polytechnique']);
        $license = License::factory()->create(['name' => 'Licence MIT', 'code' => 'MIT']);

        $approved = Document::factory()->approved()->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Fondements des Systèmes Distribués',
            'author' => 'Pr. Karim Benali',
            'published_year' => 2026,
        ]);

        Review::factory()->create([
            'document_id' => $approved->id,
            'rating' => 5,
        ]);

        Document::factory()->pending()->create(['domain_id' => $domain->id, 'title' => 'Manuscrit En Attente']);
        Document::factory()->changesRequested('À corriger')->create(['domain_id' => $domain->id, 'title' => 'Manuscrit À Corriger']);
        Document::factory()->rejected('Rejeté')->create(['domain_id' => $domain->id, 'title' => 'Manuscrit Rejeté']);

        $response = $this->get(route('home'));

        $response->assertOk();

        // Editorial sections & headings
        $response->assertSee('Le savoir libre, pensé pour être lu', false);
        $response->assertSee('Bibliothèque numérique ouverte · Licences libres');
        $response->assertSee('Explorer le catalogue');
        $response->assertSee("Tout ce qu'il faut pour lire et partager", false);
        $response->assertSee('Comment ça fonctionne');
        $response->assertSee('Un patrimoine documentaire libre, fiable et', false);
        $response->assertSee('Tout savoir sur BiblioHub');

        // Guest auth & legal links
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
        $response->assertSee(route('legal.cgu'), false);
        $response->assertSee(route('legal.tos'), false);
        $response->assertSee(route('catalog.index'), false);

        // Approved document is rendered with real links and metadata; non-approved documents are hidden
        $response->assertSee($approved->title);
        $response->assertSee($approved->author);
        $response->assertSee($publisher->name);
        $response->assertSee($license->code);
        $response->assertSee(route('documents.show', $approved), false);
        $response->assertSee(route('documents.read', $approved), false);
        $response->assertDontSee('Manuscrit En Attente');
        $response->assertDontSee('Manuscrit À Corriger');
        $response->assertDontSee('Manuscrit Rejeté');
        $response->assertDontSee('Domaine Inactif');

        // Real KPI stats passed to view
        $response->assertViewHas('stats', [
            'approved_documents' => 1,
            'active_domains' => 2,
        ]);
    }

    public function test_landing_page_filters_approved_documents_by_search_domain_publisher_and_year(): void
    {
        $domainMatch = Domain::factory()->create(['name' => 'Informatique', 'slug' => 'informatique']);
        $domainOther = Domain::factory()->create(['name' => 'Littérature', 'slug' => 'litterature']);
        $publisherMatch = Publisher::factory()->create(['name' => 'CNRS Ouvert', 'slug' => 'cnrs-ouvert']);
        $publisherOther = Publisher::factory()->create(['name' => 'Éditions du Savoir', 'slug' => 'editions-du-savoir']);
        $license = License::factory()->create(['code' => 'CC-BY-4.0']);

        $matching = Document::factory()->approved()->create([
            'domain_id' => $domainMatch->id,
            'publisher_id' => $publisherMatch->id,
            'license_id' => $license->id,
            'title' => 'Systèmes Distribués Ouverts',
            'author' => 'Dr. Hélène Laurent',
            'published_year' => 2025,
        ]);

        Document::factory()->approved()->create([
            'domain_id' => $domainOther->id,
            'publisher_id' => $publisherOther->id,
            'license_id' => $license->id,
            'title' => 'Carnets de Saint-Louis',
            'author' => 'Aminata Sow-Mbaye',
            'published_year' => 2023,
        ]);

        $filtered = $this->get(route('home', [
            'q' => 'Distribués',
            'domain' => 'informatique',
            'publisher' => $publisherMatch->id,
            'year' => 2025,
        ]));

        $filtered->assertOk();
        $filtered->assertSee($matching->title);
        $filtered->assertSee('Réinitialiser');
        $filtered->assertViewHas('totalMatchingCount', 1);

        $empty = $this->get(route('home', [
            'q' => 'IntrouvableXYZ',
        ]));

        $empty->assertOk();
        $empty->assertSee('Aucun ouvrage ne correspond à votre recherche.');
        $empty->assertSee('Réinitialiser les filtres');
    }

    public function test_authenticated_user_and_admin_see_personal_navigation_and_action_forms_on_landing_page(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $document = Document::factory()->approved()->create(['title' => 'Guide Ouvert']);

        $user->readingList()->attach($document->id);
        $user->favorites()->attach($document->id);

        $userResponse = $this->actingAs($user)->get(route('home'));
        $userResponse->assertOk();
        $userResponse->assertSee(route('profile.show'), false);
        $userResponse->assertSee(route('documents.create'), false);
        $userResponse->assertSee(route('reading-list.toggle', $document), false);
        $userResponse->assertSee(route('favorites.toggle', $document), false);
        $userResponse->assertDontSee(route('admin.dashboard'), false);

        $adminResponse = $this->actingAs($admin)->get(route('home'));
        $adminResponse->assertOk();
        $adminResponse->assertSee(route('admin.dashboard'), false);
    }

    public function test_full_catalog_is_served_at_catalogue_route(): void
    {
        $document = Document::factory()->approved()->create(['title' => 'Ouvrage Catalogue Complet']);

        $this->assertSame(url('/catalogue'), route('catalog.index'));

        $this->get('/catalogue')
            ->assertOk()
            ->assertSee('Catalogue public')
            ->assertSee($document->title);
    }
}
