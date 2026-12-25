<?php

namespace Tests\Unit;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class DocumentPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_view_and_stream_pdf_visibility_rules_by_status_and_actor(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $activeAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();

        $approved = Document::factory()->for($owner)->approved()->create();
        $pending = Document::factory()->for($owner)->pending()->create();
        $changesRequested = Document::factory()->for($owner)->changesRequested()->create();
        $rejected = Document::factory()->for($owner)->rejected()->create();

        $this->assertTrue(Gate::forUser(null)->allows('viewAny', Document::class));

        // Approved documents are visible and streamable to everyone
        foreach ([null, $otherUser, $owner, $activeAdmin, $suspendedAdmin] as $actor) {
            $this->assertTrue(Gate::forUser($actor)->allows('view', $approved));
            $this->assertTrue(Gate::forUser($actor)->allows('streamPdf', $approved));
        }

        // Non-approved documents are visible only to owner or active admin
        foreach ([$pending, $changesRequested, $rejected] as $nonPublicDocument) {
            $this->assertFalse(Gate::forUser(null)->allows('view', $nonPublicDocument));
            $this->assertFalse(Gate::forUser(null)->allows('streamPdf', $nonPublicDocument));

            $this->assertFalse(Gate::forUser($otherUser)->allows('view', $nonPublicDocument));
            $this->assertFalse(Gate::forUser($otherUser)->allows('streamPdf', $nonPublicDocument));

            $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('view', $nonPublicDocument));
            $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('streamPdf', $nonPublicDocument));

            $this->assertTrue(Gate::forUser($owner)->allows('view', $nonPublicDocument));
            $this->assertTrue(Gate::forUser($owner)->allows('streamPdf', $nonPublicDocument));

            $this->assertTrue(Gate::forUser($activeAdmin)->allows('view', $nonPublicDocument));
            $this->assertTrue(Gate::forUser($activeAdmin)->allows('streamPdf', $nonPublicDocument));
        }
    }

    public function test_create_requires_active_verified_user_with_current_terms(): void
    {
        $eligible = User::factory()->create();
        $unverified = User::factory()->unverified()->create();
        $withoutTerms = User::factory()->withoutTerms()->create();
        $lightweight = User::factory()->lightweight()->create();
        $suspended = User::factory()->suspended()->create();
        $archived = User::factory()->archived()->create();
        $activeAdmin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($eligible)->allows('create', Document::class));
        $this->assertTrue(Gate::forUser($activeAdmin)->allows('create', Document::class));
        $this->assertFalse(Gate::forUser($unverified)->allows('create', Document::class));
        $this->assertFalse(Gate::forUser($withoutTerms)->allows('create', Document::class));
        $this->assertFalse(Gate::forUser($lightweight)->allows('create', Document::class));
        $this->assertFalse(Gate::forUser($suspended)->allows('create', Document::class));
        $this->assertFalse(Gate::forUser($archived)->allows('create', Document::class));
    }

    public function test_update_delete_moderate_and_review_rules(): void
    {
        $owner = User::factory()->create();
        $suspendedOwner = User::factory()->suspended()->create();
        $otherUser = User::factory()->create();
        $activeAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();

        $pending = Document::factory()->for($owner)->pending()->create();
        $changesRequested = Document::factory()->for($owner)->changesRequested()->create();
        $approved = Document::factory()->for($owner)->approved()->create();
        $rejected = Document::factory()->for($owner)->rejected()->create();
        $suspendedOwnerPending = Document::factory()->for($suspendedOwner)->pending()->create();

        // Update: active owner can edit only Pending and ChangesRequested
        $this->assertTrue(Gate::forUser($owner)->allows('update', $pending));
        $this->assertTrue(Gate::forUser($owner)->allows('update', $changesRequested));
        $this->assertFalse(Gate::forUser($owner)->allows('update', $approved));
        $this->assertFalse(Gate::forUser($owner)->allows('update', $rejected));

        // Update: suspended owner, other user, suspended admin denied; active admin allowed for all statuses
        $this->assertFalse(Gate::forUser($suspendedOwner)->allows('update', $suspendedOwnerPending));
        $this->assertFalse(Gate::forUser($otherUser)->allows('update', $pending));
        $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('update', $pending));
        foreach ([$pending, $changesRequested, $approved, $rejected] as $doc) {
            $this->assertTrue(Gate::forUser($activeAdmin)->allows('update', $doc));
        }

        // Delete: active owner or active admin; suspended owner / other / suspended admin denied
        $this->assertTrue(Gate::forUser($owner)->allows('delete', $approved));
        $this->assertTrue(Gate::forUser($owner)->allows('delete', $rejected));
        $this->assertTrue(Gate::forUser($activeAdmin)->allows('delete', $approved));
        $this->assertFalse(Gate::forUser($suspendedOwner)->allows('delete', $suspendedOwnerPending));
        $this->assertFalse(Gate::forUser($otherUser)->allows('delete', $approved));
        $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('delete', $approved));

        // Moderate: active admin only
        $this->assertTrue(Gate::forUser($activeAdmin)->allows('moderate', $pending));
        $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('moderate', $pending));
        $this->assertFalse(Gate::forUser($owner)->allows('moderate', $pending));
        $this->assertFalse(Gate::forUser($otherUser)->allows('moderate', $pending));

        // Review: active user on approved documents only
        $this->assertTrue(Gate::forUser($otherUser)->allows('review', $approved));
        $this->assertTrue(Gate::forUser($owner)->allows('review', $approved));
        $this->assertFalse(Gate::forUser($suspendedOwner)->allows('review', $approved));
        $this->assertFalse(Gate::forUser($otherUser)->allows('review', $pending));
        $this->assertFalse(Gate::forUser($otherUser)->allows('review', $changesRequested));
        $this->assertFalse(Gate::forUser($otherUser)->allows('review', $rejected));
    }
}
