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

    public function test_home_page_renders_focused_editorial_sections_links_each_menu_to_dedicated_pages_and_shows_only_approved_documents(): void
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

        // Focused homepage sections
        $response->assertSee('Le savoir libre, pensé pour être lu', false);
        $response->assertSee('Bibliothèque numérique ouverte · Licences libres');
        $response->assertSee('Derniers ouvrages publiés');
        $response->assertSee('Un patrimoine documentaire libre, fiable et', false);

        // Dedicated menu URLs (not same-page #anchors)
        $response->assertSee('href="'.route('home').'"', false);
        $response->assertSee('href="'.route('catalog.index').'"', false);
        $response->assertSee('href="'.route('pages.features').'"', false);
        $response->assertSee('href="'.route('pages.how-it-works').'"', false);
        $response->assertSee('href="'.route('pages.faq').'"', false);
        $response->assertSee('href="'.route('pages.licenses').'"', false);
        $response->assertDontSee('href="#fonctionnalites"', false);
        $response->assertDontSee('href="#comment-ca-marche"', false);
        $response->assertDontSee('href="#faq"', false);
        $response->assertDontSee('href="#catalogue"', false);

        // Hero search submits directly to the dedicated catalog page
        $response->assertSee('action="'.route('catalog.index').'"', false);

        // Guest auth & legal links
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
        $response->assertSee(route('legal.cgu'), false);
        $response->assertSee(route('legal.tos'), false);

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

    public function test_each_public_menu_has_its_own_dedicated_page(): void
    {
        $license = License::factory()->create([
            'name' => 'Creative Commons Attribution 4.0',
            'code' => 'CC-BY-4.0',
            'url' => 'https://creativecommons.org/licenses/by/4.0/deed.fr',
            'description' => 'Partage libre avec attribution.',
        ]);
        License::factory()->inactive()->create([
            'name' => 'Licence Inactive',
            'code' => 'INACTIVE',
        ]);

        // 1. Fonctionnalités
        $this->get('/fonctionnalites')
            ->assertOk()
            ->assertSee('Lecteur PDF intégré')
            ->assertSee('Liste de lecture')
            ->assertSee('Recherche multicritères')
            ->assertSee('Notes &amp; avis vérifiés', false)
            ->assertSee('Inscription sans friction')
            ->assertSee('Partage sous licences libres');

        // 2. Comment ça marche
        $this->get('/comment-ca-marche')
            ->assertOk()
            ->assertSee('Créez votre compte en 15 secondes')
            ->assertSee('Lisez et organisez vos ouvrages')
            ->assertSee('Publiez librement')
            ->assertSee('Les 4 étapes pour contribuer au catalogue');

        // 3. FAQ
        $this->get('/faq')
            ->assertOk()
            ->assertSee('Questions fréquentes')
            ->assertSee("L'accès aux ouvrages est-il entièrement gratuit ?")
            ->assertSee('Quels sont les prérequis pour publier un document ?');

        // 4. Charte des licences libres
        $this->get('/charte-licences')
            ->assertOk()
            ->assertSee('Charte des')
            ->assertSee($license->name)
            ->assertSee($license->code)
            ->assertSee($license->description)
            ->assertSee($license->url, false)
            ->assertDontSee('Licence Inactive');

        // 5. Catalogue complet (shares the landing page navbar)
        $document = Document::factory()->approved()->create(['title' => 'Ouvrage Catalogue Complet']);
        $this->assertSame(url('/catalogue'), route('catalog.index'));
        $this->get('/catalogue')
            ->assertOk()
            ->assertSee('Catalogue public')
            ->assertSee($document->title)
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('pages.features').'"', false)
            ->assertSee('href="'.route('pages.how-it-works').'"', false)
            ->assertSee('href="'.route('pages.faq').'"', false);

        // 6. Auth pages also share the landing page navbar
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('href="'.route('catalog.index').'"', false)
            ->assertSee('href="'.route('pages.features').'"', false)
            ->assertSee('href="'.route('pages.faq').'"', false);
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

    public function test_brand_name_and_custom_logo_are_centralized_and_configurable_across_all_layouts(): void
    {
        $admin = User::factory()->admin()->create();

        config([
            'branding.name' => 'SavoirLibre',
            'branding.tagline' => 'Archives ouvertes',
            'branding.logo_path' => 'branding/custom-logo.png',
        ]);

        // Public layout (home & dedicated page)
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertSee('branding/custom-logo.png', false)
            ->assertDontSee('BiblioHub');

        $this->get(route('pages.features'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertSee('branding/custom-logo.png', false)
            ->assertDontSee('BiblioHub');

        // Front-office app sidebar layout (/catalogue)
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertSee('branding/custom-logo.png', false)
            ->assertDontSee('BiblioHub');

        // Guest auth layouts (/connexion, /inscription) and legal pages
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertSee('branding/custom-logo.png', false)
            ->assertDontSee('BiblioHub');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertDontSee('BiblioHub');

        $this->get(route('legal.cgu'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertDontSee('BiblioHub');

        $this->get(route('legal.tos'))
            ->assertOk()
            ->assertSee('SavoirLibre')
            ->assertDontSee('BiblioHub');

        // Back-office admin layout (/admin)
        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('SavoirLibre Admin')
            ->assertSee('branding/custom-logo.png', false)
            ->assertDontSee('BiblioHub');
    }

    public function test_landing_page_reuses_queried_documents_and_domains_for_hero_and_footer(): void
    {
        $domains = Domain::factory()->count(4)->create();
        Document::factory()->approved()->count(6)->create([
            'domain_id' => $domains->first()->id,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('heroDocuments', fn ($hero) => $hero->count() === 5);
        $response->assertViewHas('featuredDocuments', fn ($featured) => $featured->count() === 6);
        $response->assertViewHas('footerDomains', fn ($footer) => $footer->count() === 3);
    }
}
