<?php

namespace Tests\Regression;

use App\Http\Middleware\EnsureUserIsActive;
use App\Models\Document;
use App\Models\User;
use App\Notifications\DocumentSubmittedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_or_receives_401_json_on_all_admin_routes(): void
    {
        $document = Document::factory()->pending()->create();
        $admin = User::factory()->admin()->create();
        $admin->notify(new DocumentSubmittedNotification($document));
        $notification = $admin->notifications()->firstOrFail();

        $endpoints = [
            ['GET', route('admin.documents.index')],
            ['GET', route('admin.documents.show', $document)],
            ['GET', route('admin.documents.edit', $document)],
            ['PUT', route('admin.documents.update', $document)],
            ['DELETE', route('admin.documents.destroy', $document)],
            ['POST', route('admin.documents.approve', $document)],
            ['POST', route('admin.documents.reject', $document)],
            ['POST', route('admin.documents.request-changes', $document)],
            ['GET', route('admin.notifications.index')],
            ['POST', route('admin.notifications.read', $notification->id)],
            ['POST', route('admin.notifications.read-all')],
        ];

        foreach ($endpoints as [$method, $url]) {
            $this->call($method, $url)->assertRedirect(route('login'));
            $this->json($method, $url)->assertUnauthorized();
        }
    }

    public function test_authenticated_client_receives_403_on_every_admin_document_and_notification_route(): void
    {
        $client = User::factory()->create();
        $document = Document::factory()->pending()->for($client)->create();
        $admin = User::factory()->admin()->create();
        $admin->notify(new DocumentSubmittedNotification($document));
        $notification = $admin->notifications()->firstOrFail();

        $endpoints = [
            ['GET', route('admin.documents.index'), []],
            ['GET', route('admin.documents.show', $document), []],
            ['GET', route('admin.documents.edit', $document), []],
            ['PUT', route('admin.documents.update', $document), ['title' => 'Tentative']],
            ['DELETE', route('admin.documents.destroy', $document), []],
            ['POST', route('admin.documents.approve', $document), []],
            ['POST', route('admin.documents.reject', $document), ['moderation_note' => 'Motif']],
            ['POST', route('admin.documents.request-changes', $document), ['moderation_note' => 'Motif']],
            ['GET', route('admin.notifications.index'), []],
            ['POST', route('admin.notifications.read', $notification->id), []],
            ['POST', route('admin.notifications.read-all'), []],
        ];

        foreach ($endpoints as [$method, $url, $payload]) {
            $this->actingAs($client)
                ->call($method, $url, $payload)
                ->assertForbidden();
        }
    }

    public function test_suspended_and_archived_admins_are_blocked_from_admin_routes(): void
    {
        $document = Document::factory()->pending()->create();
        $suspendedAdmin = User::factory()->admin()->suspended('Audit sécurité')->create();
        $archivedAdmin = User::factory()->admin()->archived('Départ de l’équipe')->create();

        foreach ([$suspendedAdmin, $archivedAdmin] as $inactiveAdmin) {
            $this->actingAs($inactiveAdmin)
                ->get(route('admin.documents.index'))
                ->assertRedirect(route('login'));
            $this->assertGuest();

            $this->actingAs($inactiveAdmin)
                ->post(route('admin.documents.approve', $document))
                ->assertRedirect(route('login'));
            $this->assertGuest();

            $this->actingAs($inactiveAdmin)
                ->getJson(route('admin.notifications.index'))
                ->assertForbidden();
            $this->assertGuest();
        }
    }

    public function test_ensure_user_is_admin_middleware_rejects_inactive_admins_with_403_directly(): void
    {
        $suspendedAdmin = User::factory()->admin()->suspended('Audit sécurité')->create();
        $archivedAdmin = User::factory()->admin()->archived('Départ de l’équipe')->create();

        $this->withoutMiddleware(EnsureUserIsActive::class);

        foreach ([$suspendedAdmin, $archivedAdmin] as $inactiveAdmin) {
            $this->actingAs($inactiveAdmin)
                ->get(route('admin.documents.index'))
                ->assertForbidden();
        }
    }
}
