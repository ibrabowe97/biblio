<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AdminUserPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_active_admins_can_view_and_create_admins(): void
    {
        $activeAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();
        $archivedAdmin = User::factory()->admin()->archived()->create();
        $client = User::factory()->create();

        $this->assertTrue(Gate::forUser($activeAdmin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($activeAdmin)->allows('create', User::class));

        foreach ([$suspendedAdmin, $archivedAdmin, $client] as $actor) {
            $this->assertFalse(Gate::forUser($actor)->allows('viewAny', User::class));
            $this->assertFalse(Gate::forUser($actor)->allows('create', User::class));
        }
    }

    public function test_active_admin_can_update_admin_accounts_but_not_clients(): void
    {
        $activeAdmin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();
        $client = User::factory()->create();

        $this->assertTrue(Gate::forUser($activeAdmin)->allows('update', $otherAdmin));
        $this->assertTrue(Gate::forUser($activeAdmin)->allows('update', $activeAdmin));
        $this->assertFalse(Gate::forUser($activeAdmin)->allows('update', $client));
        $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('update', $otherAdmin));
        $this->assertFalse(Gate::forUser($client)->allows('update', $otherAdmin));
    }

    public function test_admin_cannot_self_suspend_or_self_delete(): void
    {
        $adminA = User::factory()->admin()->create();
        User::factory()->admin()->create();

        $this->assertFalse(Gate::forUser($adminA)->allows('suspend', $adminA));
        $this->assertFalse(Gate::forUser($adminA)->allows('delete', $adminA));
    }

    public function test_other_active_admin_can_suspend_and_delete_when_more_than_one_active_admin_exists(): void
    {
        $adminA = User::factory()->admin()->create();
        $adminB = User::factory()->admin()->create();
        $client = User::factory()->create();

        $this->assertTrue(Gate::forUser($adminA)->allows('suspend', $adminB));
        $this->assertTrue(Gate::forUser($adminA)->allows('delete', $adminB));
        $this->assertFalse(Gate::forUser($adminA)->allows('suspend', $client));
        $this->assertFalse(Gate::forUser($adminA)->allows('delete', $client));
    }

    public function test_last_active_admin_cannot_be_suspended_or_deleted(): void
    {
        $lastActiveAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();

        // Self-action on the last active admin is denied
        $this->assertFalse(Gate::forUser($lastActiveAdmin)->allows('suspend', $lastActiveAdmin));
        $this->assertFalse(Gate::forUser($lastActiveAdmin)->allows('delete', $lastActiveAdmin));

        // Suspended admin cannot suspend or delete the last active admin
        $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('suspend', $lastActiveAdmin));
        $this->assertFalse(Gate::forUser($suspendedAdmin)->allows('delete', $lastActiveAdmin));

        // Even an unsaved active admin instance cannot delete/suspend the sole persisted active admin
        $transientAdmin = User::factory()->admin()->make(['id' => 999999]);
        $this->assertFalse(Gate::forUser($transientAdmin)->allows('suspend', $lastActiveAdmin));
        $this->assertFalse(Gate::forUser($transientAdmin)->allows('delete', $lastActiveAdmin));
    }

    public function test_inactive_admin_target_is_deletable_when_only_one_active_admin_remains(): void
    {
        $soleActiveAdmin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();
        $archivedAdmin = User::factory()->admin()->archived()->create();

        $this->assertTrue(Gate::forUser($soleActiveAdmin)->allows('delete', $suspendedAdmin));
        $this->assertTrue(Gate::forUser($soleActiveAdmin)->allows('delete', $archivedAdmin));
    }
}
