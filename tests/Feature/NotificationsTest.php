<?php

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Notifications\AccountStatusChangedNotification;
use App\Notifications\DocumentSubmittedNotification;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_submission_notifies_all_active_admins_only(): void
    {
        Storage::fake('local');

        $activeAdmin1 = User::factory()->admin()->create();
        $activeAdmin2 = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();
        $archivedAdmin = User::factory()->admin()->archived()->create();
        $otherClient = User::factory()->create();
        $author = User::factory()->create();

        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $pdfFile = UploadedFile::fake()->createWithContent(
            'manuel-reseaux.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Manuel de reseaux informatiques']),
        );

        $response = $this->actingAs($author)->post(route('documents.store'), [
            'title' => 'Manuel de réseaux informatiques',
            'author' => 'Amina Diallo',
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'license_attestation' => '1',
            'published_year' => 2025,
            'description' => 'Un guide pratique sur les réseaux IP et le routage.',
            'pdf' => $pdfFile,
        ]);

        $document = Document::query()->where('title', 'Manuel de réseaux informatiques')->firstOrFail();
        $response->assertRedirect(route('documents.show', $document));

        $this->assertSame(1, $activeAdmin1->unreadNotifications()->count());
        $this->assertSame(1, $activeAdmin2->unreadNotifications()->count());
        $this->assertSame(0, $suspendedAdmin->notifications()->count());
        $this->assertSame(0, $archivedAdmin->notifications()->count());
        $this->assertSame(0, $otherClient->notifications()->count());
        $this->assertSame(0, $author->notifications()->count());

        $notification = $activeAdmin1->notifications()->firstOrFail();
        $this->assertSame('document_submitted', $notification->data['type']);
        $this->assertSame($document->id, $notification->data['document_id']);
        $this->assertSame(route('admin.documents.show', $document), $notification->data['url']);
        $this->assertStringContainsString('Manuel de réseaux informatiques', $notification->data['message']);
        $this->assertNotEmpty($notification->data['title']);
    }

    public function test_review_notifies_document_author_only_when_reviewer_is_different(): void
    {
        $author = User::factory()->create(['name' => 'Fatou Sow']);
        $reviewer = User::factory()->create(['name' => 'Koffi Mensah']);
        $document = Document::factory()->approved()->for($author)->create([
            'title' => 'Introduction à l’algorithmique',
        ]);

        // L'auteur note son propre document : aucune notification
        $this->actingAs($author)->post(route('reviews.store', $document), [
            'rating' => 5,
            'comment' => 'Auto-évaluation.',
        ])->assertRedirect();

        $this->assertSame(0, $author->unreadNotifications()->count());

        // Un autre utilisateur dépose un avis : notification envoyée à l'auteur
        $this->actingAs($reviewer)->post(route('reviews.store', $document), [
            'rating' => 4,
            'comment' => 'Très clair et pédagogique.',
        ])->assertRedirect();

        $this->assertSame(1, $author->unreadNotifications()->count());
        $this->assertSame(0, $reviewer->notifications()->count());

        $notification = $author->notifications()->firstOrFail();
        $this->assertSame('new_review', $notification->data['type']);
        $this->assertSame($document->id, $notification->data['document_id']);
        $this->assertSame(4, $notification->data['rating']);
        $this->assertSame('Koffi Mensah', $notification->data['reviewer_name']);
        $this->assertSame(route('documents.show', $document), $notification->data['url']);
        $this->assertStringContainsString('Koffi Mensah', $notification->data['message']);
        $this->assertStringContainsString('Introduction à l’algorithmique', $notification->data['message']);
    }

    public function test_user_can_view_and_mark_own_front_office_notifications_and_cannot_mark_others(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->notify(new AccountStatusChangedNotification(UserStatus::Active, 'Vérification terminée'));
        $user->notify(new AccountStatusChangedNotification(UserStatus::Suspended, 'Test suspension'));
        $otherUser->notify(new AccountStatusChangedNotification(UserStatus::Active, 'Notification autre compte'));

        $firstNotification = $user->notifications()->latest()->firstOrFail();
        $otherNotification = $otherUser->notifications()->firstOrFail();

        // La page front-office affiche le compteur dans la cloche et le contenu
        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('data-notification-bell', false)
            ->assertSee('data-unread-badge', false)
            ->assertSee('Vérification terminée')
            ->assertSee('Test suspension')
            ->assertDontSee('Notification autre compte');

        // Impossible de marquer comme lue la notification d'un autre utilisateur (404)
        $this->actingAs($user)
            ->post(route('notifications.read', $otherNotification->id))
            ->assertNotFound();

        $this->assertNull($otherNotification->fresh()->read_at);

        // Marquer une notification individuelle comme lue
        $this->actingAs($user)
            ->post(route('notifications.read', $firstNotification->id))
            ->assertRedirect();

        $this->assertNotNull($firstNotification->fresh()->read_at);
        $this->assertSame(1, $user->unreadNotifications()->count());

        // Marquer toutes les notifications restantes comme lues
        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $user->unreadNotifications()->count());
        $this->assertSame(1, $otherUser->unreadNotifications()->count());
    }

    public function test_admin_can_view_and_manage_back_office_notifications_with_bell_count(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $doc1 = Document::factory()->pending()->create(['title' => 'Cours d’algèbre']);
        $doc2 = Document::factory()->pending()->create(['title' => 'Cours de physique']);

        $admin->notify(new DocumentSubmittedNotification($doc1, resubmitted: false));
        $admin->notify(new DocumentSubmittedNotification($doc2, resubmitted: true));
        $otherAdmin->notify(new DocumentSubmittedNotification($doc1, resubmitted: false));

        $firstAdminNotification = $admin->notifications()->firstOrFail();
        $otherAdminNotification = $otherAdmin->notifications()->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('data-notification-bell', false)
            ->assertSee('data-unread-badge', false)
            ->assertSee('Cours d’algèbre')
            ->assertSee('Cours de physique');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.notifications.read', $otherAdminNotification->id))
            ->assertNotFound();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.notifications.read', $firstAdminNotification->id))
            ->assertRedirect();

        $this->assertSame(1, $admin->unreadNotifications()->count());

        $this->actingAs($admin, 'admin')
            ->post(route('admin.notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $admin->unreadNotifications()->count());
    }

    public function test_account_status_changed_notification_stores_expected_database_payload(): void
    {
        $user = User::factory()->create();

        $user->notify(new AccountStatusChangedNotification(UserStatus::Suspended, 'Non-respect de la charte'));

        $notification = $user->notifications()->firstOrFail();

        $this->assertSame('account_status_changed', $notification->data['type']);
        $this->assertSame('suspended', $notification->data['status']);
        $this->assertSame('Non-respect de la charte', $notification->data['reason']);
        $this->assertSame(route('profile.show'), $notification->data['url']);
        $this->assertStringContainsString('Non-respect de la charte', $notification->data['message']);
        $this->assertNotEmpty($notification->data['title']);
    }
}
