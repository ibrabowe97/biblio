<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\ReadingHistory;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class UiPolishAndConfirmModalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_and_document_delete_use_confirm_modal_without_raw_browser_confirm(): void
    {
        $owner = User::factory()->create(['name' => 'Awa Diallo', 'username' => 'awa_diallo']);
        $admin = User::factory()->admin()->create(['name' => 'Admin Test', 'username' => 'admin_test']);
        $document = Document::factory()->approved()->for($owner)->create(['title' => 'Guide Libre']);

        // Front-office sidebar logout -> confirm modal + prototype initials avatar + active status dot
        $catalogHtml = $this->actingAs($owner)
            ->get(route('catalog.index'))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('data-confirm-modal="modal-sidebar-logout"', $catalogHtml);
        $this->assertStringContainsString('Voir mon profil', $catalogHtml);
        $this->assertStringNotContainsString('return confirm(', $catalogHtml);

        // Profile page logout + document delete -> both use confirm modal
        $profileHtml = $this->actingAs($owner)
            ->get(route('profile.show'))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('data-confirm-modal="modal-profile-logout"', $profileHtml);
        $this->assertStringContainsString('data-confirm-modal="modal-delete-document-'.$document->id.'"', $profileHtml);
        $this->assertStringNotContainsString('return confirm(', $profileHtml);

        // Document show page delete button for owner -> uses confirm modal
        $showHtml = $this->actingAs($owner)
            ->get(route('documents.show', $document))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('data-confirm-modal="modal-show-delete-document-'.$document->id.'"', $showHtml);
        $this->assertStringNotContainsString('return confirm(', $showHtml);

        // Back-office admin layout logout -> uses confirm modal
        $adminHtml = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('data-confirm-modal="modal-admin-logout"', $adminHtml);
        $this->assertStringNotContainsString('return confirm(', $adminHtml);

        // Audit every Blade template in resources/views: zero raw browser confirm()
        $bladeFiles = File::allFiles(resource_path('views'));
        foreach ($bladeFiles as $file) {
            $contents = File::get($file->getPathname());
            $this->assertStringNotContainsString(
                'return confirm(',
                $contents,
                'Raw return confirm() found in '.$file->getRelativePathname(),
            );
            $this->assertStringNotContainsString(
                'window.confirm(',
                $contents,
                'Raw window.confirm() found in '.$file->getRelativePathname(),
            );
        }
    }

    public function test_document_card_and_catalog_topbar_match_prototype_cover_filters_and_quick_actions(): void
    {
        $user = User::factory()->create();
        $domain = Domain::factory()->create(['name' => 'Sciences', 'slug' => 'sciences']);
        $publisher = Publisher::factory()->create(['name' => 'MIT Press', 'slug' => 'mit-press']);
        $license = License::factory()->create(['name' => 'Creative Commons BY 4.0', 'code' => 'CC-BY-4.0']);

        $document = Document::factory()->approved()->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Astrophysique Moderne',
            'author' => 'Dr. Léa Vasseur',
            'published_year' => 2025,
            'cover_path' => null,
        ]);

        Review::factory()->create([
            'document_id' => $document->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Remarquable.',
        ]);

        $user->readingList()->attach($document->id);
        $user->favorites()->attach($document->id);

        $response = $this->actingAs($user)->get(route('catalog.index'));
        $response->assertOk();

        $html = $response->getContent();

        // Book-spine SVG dot pattern + deterministic domain gradient (Sciences -> emerald/teal)
        $this->assertStringContainsString('book-spine', $html);
        $this->assertStringContainsString('pat-doc-'.$document->id, $html);
        $this->assertStringContainsString('from-emerald-600 via-teal-700 to-slate-900', $html);

        // Card metadata & quick actions matching prototype
        $this->assertStringContainsString('Lire le PDF', $html);
        $this->assertStringContainsString(route('documents.read', $document), $html);
        $this->assertStringContainsString(route('reading-list.toggle', $document), $html);
        $this->assertStringContainsString(route('favorites.toggle', $document), $html);
        $this->assertStringContainsString('fill-indigo-600', $html);
        $this->assertStringContainsString('fill-rose-600', $html);

        // Catalog topbar: Reset button + SmartSelect filters + results badge
        $this->assertStringContainsString('Réinitialiser', $html);
        $this->assertStringContainsString('id="filter-domain"', $html);
        $this->assertStringContainsString('id="filter-publisher"', $html);
        $this->assertStringContainsString('id="filter-license"', $html);
        $this->assertStringContainsString('id="filter-year"', $html);
        $this->assertStringContainsString('1 document', $html);
    }

    public function test_document_show_renders_interactive_star_picker_license_link_and_accessible_flash_messages(): void
    {
        $user = User::factory()->create();
        $domain = Domain::factory()->create(['name' => 'Design', 'slug' => 'design']);
        $publisher = Publisher::factory()->create(['name' => 'Dunod', 'slug' => 'dunod']);
        $license = License::factory()->create([
            'name' => 'Creative Commons Attribution 4.0',
            'code' => 'CC-BY-4.0',
            'url' => 'https://creativecommons.org/licenses/by/4.0/deed.fr',
            'description' => 'Partage libre avec attribution.',
        ]);

        $document = Document::factory()->approved()->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Design Systems Modernes',
            'cover_path' => null,
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'status' => 'Document ajouté avec succès.',
                'warning' => 'Vérifiez vos préférences.',
                'error' => 'Action impossible.',
                'info' => 'Nouvelle version disponible.',
            ])
            ->get(route('documents.show', $document));

        $response->assertOk();
        $html = $response->getContent();

        // Book-spine detail cover with SVG dot pattern + Design -> violet gradient
        $this->assertStringContainsString('pat-doc-detail-'.$document->id, $html);
        $this->assertStringContainsString('from-violet-600 via-purple-700 to-slate-900', $html);

        // Interactive 1-5 star picker synced to hidden rating input
        $this->assertStringContainsString('data-star-picker', $html);
        $this->assertStringContainsString('<input type="hidden" name="rating"', $html);
        $this->assertStringContainsString('aria-label="Noter 1 sur 5"', $html);
        $this->assertStringContainsString('aria-label="Noter 5 sur 5"', $html);

        // License details badge + external URL
        $this->assertStringContainsString('CC-BY-4.0', $html);
        $this->assertStringContainsString('https://creativecommons.org/licenses/by/4.0/deed.fr', $html);
        $this->assertStringContainsString('Partage libre avec attribution.', $html);

        // Accessible dismissible flash messages for all 4 tones
        $this->assertStringContainsString('role="status"', $html);
        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringContainsString('Document ajouté avec succès.', $html);
        $this->assertStringContainsString('Vérifiez vos préférences.', $html);
        $this->assertStringContainsString('Action impossible.', $html);
        $this->assertStringContainsString('Nouvelle version disponible.', $html);
        $this->assertStringContainsString('aria-label="Fermer la notification"', $html);
    }

    public function test_admin_document_approve_and_save_and_approve_use_confirm_modals(): void
    {
        $admin = User::factory()->admin()->create();
        $pendingDoc = Document::factory()->pending()->create(['title' => 'Document à Modérer']);

        $showHtml = $this->actingAs($admin)
            ->get(route('admin.documents.show', $pendingDoc))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('data-confirm-modal="modal-approve-document"', $showHtml);
        $this->assertStringContainsString('action="'.route('admin.documents.approve', $pendingDoc).'"', $showHtml);

        $editHtml = $this->actingAs($admin)
            ->get(route('admin.documents.edit', $pendingDoc))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('id="admin-document-edit-form"', $editHtml);
        $this->assertStringContainsString('data-confirm-modal="modal-save-and-approve-document"', $editHtml);
        $this->assertStringContainsString('form="admin-document-edit-form"', $editHtml);
        $this->assertStringContainsString('name="approve_after_save"', $editHtml);
    }

    public function test_guest_navigation_hides_profile_and_visitor_card_from_sidebar_and_places_auth_buttons_top_right(): void
    {
        $guestHtml = $this->get(route('catalog.index'))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, preg_match('/<aside\b[^>]*>(.*?)<\/aside>/s', $guestHtml, $sidebarMatches));
        $this->assertSame(1, preg_match('/<header\b[^>]*>(.*?)<\/header>/s', $guestHtml, $headerMatches));

        $sidebar = $sidebarMatches[1];
        $header = $headerMatches[1];

        // Sidebar must not show profile, visitor card, or login/register buttons to guests
        $this->assertStringNotContainsString('Mon profil', $sidebar);
        $this->assertStringNotContainsString('Voir mon profil', $sidebar);
        $this->assertStringNotContainsString('Mode visiteur', $sidebar);
        $this->assertStringNotContainsString(route('profile.show'), $sidebar);
        $this->assertStringNotContainsString('modal-sidebar-logout', $sidebar);
        $this->assertStringNotContainsString('Connexion', $sidebar);
        $this->assertStringNotContainsString('Inscription', $sidebar);
        $this->assertStringNotContainsString(route('login'), $sidebar);
        $this->assertStringNotContainsString(route('register'), $sidebar);

        // Top-right header must expose Connexion and Inscription buttons for guests
        $this->assertStringContainsString(route('login'), $header);
        $this->assertStringContainsString('Connexion', $header);
        $this->assertStringContainsString(route('register'), $header);
        $this->assertStringContainsString('Inscription', $header);
    }

    public function test_guest_sidebar_hides_mon_espace_section_until_authenticated(): void
    {
        $guestHtml = $this->get(route('catalog.index'))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, preg_match('/<aside\b[^>]*>(.*?)<\/aside>/s', $guestHtml, $guestSidebarMatches));
        $guestSidebar = $guestSidebarMatches[1];

        // Guest sidebar must still show public exploration links
        $this->assertStringContainsString('Explorer', $guestSidebar);
        $this->assertStringContainsString('Catalogue public', $guestSidebar);

        // Guest sidebar must hide the entire "Mon espace" section and its personal routes
        $this->assertStringNotContainsString('Mon espace', $guestSidebar);
        $this->assertStringNotContainsString('Ma liste de lecture', $guestSidebar);
        $this->assertStringNotContainsString('Mes favoris', $guestSidebar);
        $this->assertStringNotContainsString('Historique de lecture', $guestSidebar);
        $this->assertStringNotContainsString('Notifications', $guestSidebar);
        $this->assertStringNotContainsString(route('reading-list.index'), $guestSidebar);
        $this->assertStringNotContainsString(route('favorites.index'), $guestSidebar);
        $this->assertStringNotContainsString(route('history.index'), $guestSidebar);
        $this->assertStringNotContainsString(route('notifications.index'), $guestSidebar);

        // Authenticated user sidebar must show the full "Mon espace" section and its routes
        $user = User::factory()->create();
        $authHtml = $this->actingAs($user)
            ->get(route('catalog.index'))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, preg_match('/<aside\b[^>]*>(.*?)<\/aside>/s', $authHtml, $authSidebarMatches));
        $authSidebar = $authSidebarMatches[1];

        $this->assertStringContainsString('Mon espace', $authSidebar);
        $this->assertStringContainsString('Ma liste de lecture', $authSidebar);
        $this->assertStringContainsString('Mes favoris', $authSidebar);
        $this->assertStringContainsString('Historique de lecture', $authSidebar);
        $this->assertStringContainsString('Notifications', $authSidebar);
        $this->assertStringContainsString(route('reading-list.index'), $authSidebar);
        $this->assertStringContainsString(route('favorites.index'), $authSidebar);
        $this->assertStringContainsString(route('history.index'), $authSidebar);
        $this->assertStringContainsString(route('notifications.index'), $authSidebar);
    }

    public function test_authenticated_navigation_places_profile_and_logout_at_bottom_left_without_header_auth_buttons(): void
    {
        $user = User::factory()->create(['name' => 'Awa Diallo', 'username' => 'awa_diallo']);

        $authHtml = $this->actingAs($user)
            ->get(route('catalog.index'))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, preg_match('/<aside\b[^>]*>(.*?)<\/aside>/s', $authHtml, $sidebarMatches));
        $this->assertSame(1, preg_match('/<header\b[^>]*>(.*?)<\/header>/s', $authHtml, $headerMatches));

        $sidebar = $sidebarMatches[1];
        $header = $headerMatches[1];

        $this->assertSame(1, preg_match('/<nav\b[^>]*>(.*?)<\/nav>(.*)/s', $sidebar, $sidebarParts));
        $sidebarNav = $sidebarParts[1];
        $sidebarFooter = $sidebarParts[2];

        // Header must not show guest auth buttons when connected
        $this->assertStringNotContainsString(route('login'), $header);
        $this->assertStringNotContainsString(route('register'), $header);
        $this->assertStringNotContainsString('Connexion', $header);
        $this->assertStringNotContainsString('Inscription', $header);

        // Profile should live at the bottom-left with disconnection, not duplicated in the middle nav
        $this->assertStringNotContainsString(route('profile.show'), $sidebarNav);
        $this->assertStringContainsString(route('profile.show'), $sidebarFooter);
        $this->assertStringContainsString('Voir mon profil', $sidebarFooter);
        $this->assertStringContainsString('Awa Diallo', $sidebarFooter);
        $this->assertStringContainsString('data-confirm-modal="modal-sidebar-logout"', $sidebarFooter);
        $this->assertStringContainsString('Déconnexion', $sidebarFooter);
        $this->assertStringNotContainsString('Mode visiteur', $sidebar);
    }

    public function test_profile_identity_header_clickable_stats_history_cards_and_personal_filter_bars_match_prototype(): void
    {
        $user = User::factory()->create([
            'name' => 'Awa Diallo',
            'username' => 'awa_diallo',
            'bio' => 'Chercheuse passionnée de sciences ouvertes.',
        ]);
        $domain = Domain::factory()->create(['name' => 'Sciences', 'slug' => 'sciences']);
        $publisher = Publisher::factory()->create(['name' => 'Presses Libres']);
        $license = License::factory()->create(['name' => 'CC BY 4.0', 'code' => 'CC-BY-4.0']);

        $document = Document::factory()->approved()->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Biologie Cellulaire Ouverte',
            'author' => 'Dr. Fatou Sow',
            'published_year' => 2025,
            'cover_path' => null,
        ]);

        $user->readingList()->attach($document->id);
        $user->favorites()->attach($document->id);
        $history = ReadingHistory::create([
            'user_id' => $user->id,
            'document_id' => $document->id,
            'current_page' => 7,
            'total_pages' => 20,
            'last_read_at' => now()->subHours(2),
        ]);

        // 1. Profile identity header card & clickable stat links
        $profileHtml = $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('AW', $profileHtml);
        $this->assertStringContainsString('Awa Diallo', $profileHtml);
        $this->assertStringContainsString('@awa_diallo', $profileHtml);
        $this->assertStringContainsString('Membre actif', $profileHtml);
        $this->assertStringContainsString('Chercheuse passionnée de sciences ouvertes.', $profileHtml);

        $this->assertMatchesRegularExpression('/<a[^>]*href="'.preg_quote(route('reading-list.index'), '/').'"[^>]*>.*?Liste de lecture.*?<\/a>/s', $profileHtml);
        $this->assertMatchesRegularExpression('/<a[^>]*href="'.preg_quote(route('favorites.index'), '/').'"[^>]*>.*?Favoris.*?<\/a>/s', $profileHtml);
        $this->assertMatchesRegularExpression('/<a[^>]*href="'.preg_quote(route('history.index'), '/').'"[^>]*>.*?Livres lus.*?<\/a>/s', $profileHtml);

        // 2. History prototype layout: thumbnail, domain badge, relative timestamp, Page X sur Y, %, Reprendre + Fiche
        $historyHtml = $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('book-spine', $historyHtml);
        $this->assertStringContainsString('from-emerald-600 via-teal-700 to-slate-900', $historyHtml);
        $this->assertStringContainsString('data-lucide="clock"', $historyHtml);
        $this->assertStringContainsString($history->last_read_at->diffForHumans(), $historyHtml);
        $this->assertStringContainsString('Page 7 sur 20', $historyHtml);
        $this->assertStringContainsString('35%', $historyHtml);
        $this->assertStringContainsString('Reprendre à la page 7', $historyHtml);
        $this->assertMatchesRegularExpression('/<a[^>]*href="'.preg_quote(route('documents.show', $document), '/').'"[^>]*>\s*Fiche\s*<\/a>/s', $historyHtml);

        // 3. Personal-space filter bars present on reading-list, favorites, and history
        foreach (['reading-list.index', 'favorites.index', 'history.index'] as $routeName) {
            $html = $this->actingAs($user)->get(route($routeName))->assertOk()->getContent();
            $this->assertStringContainsString('action="'.route($routeName).'"', $html);
            $this->assertStringContainsString('id="filter-domain"', $html);
            $this->assertStringContainsString('id="filter-publisher"', $html);
            $this->assertStringContainsString('id="filter-license"', $html);
            $this->assertStringContainsString('id="filter-year"', $html);
            $this->assertStringContainsString('Réinitialiser', $html);
        }
    }

    public function test_reusable_pdf_reader_component_supports_full_and_compact_modes_across_front_and_back_office(): void
    {
        $fullHtml = Blade::render(
            '<x-pdf-reader pdf-url="/signed.pdf" progress-url="/history/1" :initial-page="4" :show-themes="true" :compact="false" />'
        );

        $this->assertStringContainsString('id="pdf-reader-root"', $fullHtml);
        $this->assertStringContainsString('data-pdf-url="/signed.pdf"', $fullHtml);
        $this->assertStringContainsString('data-progress-url="/history/1"', $fullHtml);
        $this->assertStringContainsString('data-initial-page="4"', $fullHtml);
        $this->assertStringContainsString('data-reader-theme="light"', $fullHtml);
        $this->assertStringContainsString('data-reader-theme="sepia"', $fullHtml);
        $this->assertStringContainsString('data-reader-theme="dark"', $fullHtml);
        $this->assertStringContainsString('min-h-[70vh]', $fullHtml);

        $compactHtml = Blade::render(
            '<x-pdf-reader pdf-url="/admin-preview.pdf" :compact="true" />'
        );

        $this->assertStringContainsString('id="pdf-reader-root"', $compactHtml);
        $this->assertStringContainsString('data-pdf-url="/admin-preview.pdf"', $compactHtml);
        $this->assertStringContainsString('data-progress-url=""', $compactHtml);
        $this->assertStringContainsString('data-initial-page="1"', $compactHtml);
        $this->assertStringNotContainsString('data-reader-theme="sepia"', $compactHtml);
        $this->assertStringContainsString('min-h-[65vh]', $compactHtml);

        // Both templates reuse <x-pdf-reader instead of duplicating #pdf-reader-root markup
        $this->assertStringContainsString('<x-pdf-reader', File::get(resource_path('views/documents/read.blade.php')));
        $this->assertStringContainsString('<x-pdf-reader', File::get(resource_path('views/admin/documents/show.blade.php')));
    }
}
