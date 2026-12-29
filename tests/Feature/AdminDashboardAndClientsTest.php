<?php

namespace Tests\Feature;

use App\Enums\DocumentStatus;
use App\Enums\UserStatus;
use App\Models\Document;
use App\Models\Review;
use App\Models\User;
use App\Notifications\AccountStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardAndClientsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_real_kpis_and_latest_pending_documents(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->admin()->create(); // 2nd active admin
        User::factory()->admin()->suspended('Audit')->create(); // suspended admin (not counted in active admins)

        $activeClients = User::factory()->count(3)->create();
        User::factory()->suspended('Motif suspension')->count(2)->create();
        User::factory()->archived('Motif archivage')->create();

        $pendingDoc1 = Document::factory()->pending()->for($activeClients[0])->create([
            'title' => 'Manuscrit En Attente Alpha',
            'created_at' => now()->subHours(2),
        ]);
        $pendingDoc2 = Document::factory()->pending()->for($activeClients[1])->create([
            'title' => 'Manuscrit En Attente Beta',
            'created_at' => now()->subHour(),
        ]);
        $approvedDoc1 = Document::factory()->approved()->for($activeClients[0])->create();
        $approvedDoc2 = Document::factory()->approved()->for($activeClients[1])->create();
        $approvedDoc3 = Document::factory()->approved()->for($activeClients[2])->create();
        Document::factory()->changesRequested()->for($activeClients[0])->create();
        Document::factory()->rejected()->for($activeClients[1])->count(2)->create();

        Review::factory()->for($approvedDoc1)->for($activeClients[0])->create(['rating' => 5]);
        Review::factory()->for($approvedDoc1)->for($activeClients[1])->create(['rating' => 4]);
        Review::factory()->for($approvedDoc2)->for($activeClients[2])->create(['rating' => 3]);
        Review::factory()->for($approvedDoc3)->for($activeClients[0])->create(['rating' => 5]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('kpis', function (array $kpis): bool {
            return $kpis['documents_pending'] === 2
                && $kpis['documents_approved'] === 3
                && $kpis['documents_changes_requested'] === 1
                && $kpis['documents_rejected'] === 2
                && $kpis['clients_active'] === 3
                && $kpis['clients_suspended'] === 2
                && $kpis['clients_archived'] === 1
                && $kpis['reviews_total'] === 4
                && $kpis['admins_active'] === 2;
        });

        $response->assertSee('Manuscrit En Attente Beta');
        $response->assertSee('Manuscrit En Attente Alpha');
        $response->assertSee(route('admin.documents.show', $pendingDoc1));
        $response->assertSee(route('admin.documents.show', $pendingDoc2));
        $response->assertDontSee($approvedDoc1->title);

        $latestPending = $response->viewData('latestPendingDocuments');
        $this->assertCount(2, $latestPending);
        $this->assertSame($pendingDoc2->id, $latestPending->first()->id);
        $this->assertSame(DocumentStatus::Pending, $latestPending->first()->status);
    }

    public function test_admin_can_list_search_and_filter_clients_with_counts(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Principal',
            'username' => 'admin_principal',
        ]);
        User::factory()->admin()->create([
            'name' => 'Autre Admin',
            'username' => 'other_admin_user',
        ]);

        $alice = User::factory()->create([
            'name' => 'Alice Moreau',
            'username' => 'alice_moreau',
            'email' => 'alice@example.com',
        ]);
        $bob = User::factory()->suspended('Non-respect des CGU')->create([
            'name' => 'Bob Martin',
            'username' => 'bob_martin',
            'email' => 'bob@example.com',
        ]);
        $carole = User::factory()->archived('Compte inactif')->create([
            'name' => 'Carole Petit',
            'username' => 'carole_petit',
            'email' => 'carole@example.com',
        ]);

        $doc1 = Document::factory()->approved()->for($alice)->create();
        Document::factory()->pending()->for($alice)->create();
        Review::factory()->for($doc1)->for($alice)->create();

        // All clients (excluding admins)
        $response = $this->actingAs($admin, 'admin')->get(route('admin.clients.index'));
        $response->assertOk();
        $response->assertViewIs('admin.clients.index');
        $response->assertSee('Alice Moreau');
        $response->assertSee('Bob Martin');
        $response->assertSee('Carole Petit');
        $response->assertDontSee('other_admin_user');

        $clients = $response->viewData('clients');
        $this->assertSame(3, $clients->total());
        $aliceModel = $clients->firstWhere('id', $alice->id);
        $this->assertNotNull($aliceModel);
        $this->assertSame(2, $aliceModel->documents_count);
        $this->assertSame(1, $aliceModel->reviews_count);

        // Search by email/username/name
        $searchResponse = $this->actingAs($admin, 'admin')->get(route('admin.clients.index', ['q' => 'bob@example.com']));
        $searchResponse->assertOk();
        $searchResponse->assertSee('Bob Martin');
        $searchResponse->assertDontSee('Alice Moreau');
        $searchResponse->assertDontSee('Carole Petit');

        // Filter by status
        $archivedResponse = $this->actingAs($admin, 'admin')->get(route('admin.clients.index', ['status' => 'archived']));
        $archivedResponse->assertOk();
        $archivedResponse->assertSee('Carole Petit');
        $archivedResponse->assertDontSee('Alice Moreau');
        $archivedResponse->assertDontSee('Bob Martin');
    }

    public function test_admin_can_suspend_client_with_mandatory_reason_notifies_and_blocks_login(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create([
            'username' => 'client_suspendable',
            'password' => 'SecretPass123!',
        ]);

        // Missing reason fails validation
        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.suspend', $client), ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $client->refresh();
        $this->assertSame(UserStatus::Active, $client->status);

        // Valid reason suspends client and sends notification
        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.suspend', $client), [
                'reason' => 'Publication répétée de contenus non conformes.',
            ])
            ->assertRedirect(route('admin.clients.index'))
            ->assertSessionHas('status');

        $client->refresh();
        $this->assertSame(UserStatus::Suspended, $client->status);
        $this->assertSame('Publication répétée de contenus non conformes.', $client->status_reason);
        $this->assertNotNull($client->suspended_at);

        $notification = $client->notifications()->latest()->first();
        $this->assertNotNull($notification);
        $this->assertSame(AccountStatusChangedNotification::class, $notification->type);
        $this->assertSame('suspended', $notification->data['status']);
        $this->assertSame('Publication répétée de contenus non conformes.', $notification->data['reason']);

        // Suspended client cannot log in
        $this->post(route('admin.logout'));
        $this->post(route('login.store'), [
            'username' => 'client_suspendable',
            'password' => 'SecretPass123!',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_can_reactivate_client_and_clears_suspension_fields(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->suspended('Motif initial')->create([
            'archived_at' => now()->subDay(),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.reactivate', $client))
            ->assertRedirect(route('admin.clients.index'))
            ->assertSessionHas('status');

        $client->refresh();
        $this->assertSame(UserStatus::Active, $client->status);
        $this->assertNull($client->status_reason);
        $this->assertNull($client->suspended_at);
        $this->assertNull($client->archived_at);

        $notification = $client->notifications()->latest()->first();
        $this->assertNotNull($notification);
        $this->assertSame(AccountStatusChangedNotification::class, $notification->type);
        $this->assertSame('active', $notification->data['status']);
    }

    public function test_admin_can_archive_client_with_mandatory_reason_and_sends_notification(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.archive', $client), ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.clients.archive', $client), [
                'reason' => 'Clôture demandée par le lecteur.',
            ])
            ->assertRedirect(route('admin.clients.index'))
            ->assertSessionHas('status');

        $client->refresh();
        $this->assertSame(UserStatus::Archived, $client->status);
        $this->assertSame('Clôture demandée par le lecteur.', $client->status_reason);
        $this->assertNotNull($client->archived_at);

        $notification = $client->notifications()->latest()->first();
        $this->assertNotNull($notification);
        $this->assertSame(AccountStatusChangedNotification::class, $notification->type);
        $this->assertSame('archived', $notification->data['status']);
        $this->assertSame('Clôture demandée par le lecteur.', $notification->data['reason']);
    }

    public function test_admin_can_permanently_delete_client_removing_unique_document_files_while_keeping_shared_files(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $clientToDelete = User::factory()->create();
        $otherClient = User::factory()->create();

        Storage::disk('local')->put('pdfs/client-unique.pdf', '%PDF-1.4 unique');
        Storage::disk('public')->put('covers/client-unique.jpg', 'unique-cover-bytes');
        Storage::disk('local')->put('pdfs/shared-demo.pdf', '%PDF-1.4 shared');

        $uniqueDoc = Document::factory()->for($clientToDelete)->create([
            'pdf_path' => 'pdfs/client-unique.pdf',
            'cover_path' => 'covers/client-unique.jpg',
        ]);
        $sharedDocOfDeletedClient = Document::factory()->for($clientToDelete)->create([
            'pdf_path' => 'pdfs/shared-demo.pdf',
            'cover_path' => null,
        ]);
        $sharedDocOfOtherClient = Document::factory()->for($otherClient)->create([
            'pdf_path' => 'pdfs/shared-demo.pdf',
            'cover_path' => null,
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.clients.destroy', $clientToDelete))
            ->assertRedirect(route('admin.clients.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $clientToDelete->id]);
        $this->assertDatabaseMissing('documents', ['id' => $uniqueDoc->id]);
        $this->assertDatabaseMissing('documents', ['id' => $sharedDocOfDeletedClient->id]);
        $this->assertDatabaseHas('documents', ['id' => $sharedDocOfOtherClient->id]);

        Storage::disk('local')->assertMissing('pdfs/client-unique.pdf');
        Storage::disk('public')->assertMissing('covers/client-unique.jpg');
        Storage::disk('local')->assertExists('pdfs/shared-demo.pdf');
    }
}
