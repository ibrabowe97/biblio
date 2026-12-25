<?php

namespace Tests\Unit;

use App\Enums\UserStatus;
use App\Models\User;
use App\Notifications\AccountStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserStatusTransitionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_suspend_updates_status_reason_timestamp_and_sends_notification(): void
    {
        $user = User::factory()->create();

        $user->suspend('  Non-respect de la charte  ');

        $user->refresh();
        $this->assertSame(UserStatus::Suspended, $user->status);
        $this->assertSame('Non-respect de la charte', $user->status_reason);
        $this->assertNotNull($user->suspended_at);

        $notification = $user->notifications()->firstOrFail();
        $this->assertSame(AccountStatusChangedNotification::TYPE, $notification->data['type']);
        $this->assertSame('suspended', $notification->data['status']);
        $this->assertSame('Non-respect de la charte', $notification->data['reason']);
    }

    public function test_archive_updates_status_reason_timestamp_and_sends_notification(): void
    {
        $user = User::factory()->create();

        $user->archive('  Compte inactif depuis 2 ans  ');

        $user->refresh();
        $this->assertSame(UserStatus::Archived, $user->status);
        $this->assertSame('Compte inactif depuis 2 ans', $user->status_reason);
        $this->assertNotNull($user->archived_at);

        $notification = $user->notifications()->firstOrFail();
        $this->assertSame(AccountStatusChangedNotification::TYPE, $notification->data['type']);
        $this->assertSame('archived', $notification->data['status']);
        $this->assertSame('Compte inactif depuis 2 ans', $notification->data['reason']);
    }

    public function test_reactivate_restores_active_status_clears_reason_and_timestamps_and_sends_notification(): void
    {
        $user = User::factory()->suspended('Abus temporaire')->create([
            'archived_at' => now()->subDay(),
        ]);

        $user->reactivate();

        $user->refresh();
        $this->assertSame(UserStatus::Active, $user->status);
        $this->assertNull($user->status_reason);
        $this->assertNull($user->suspended_at);
        $this->assertNull($user->archived_at);

        $notification = $user->notifications()->firstOrFail();
        $this->assertSame(AccountStatusChangedNotification::TYPE, $notification->data['type']);
        $this->assertSame('active', $notification->data['status']);
        $this->assertNull($notification->data['reason']);
    }
}
