<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_admin_login_records_audit_entry_with_actor_subject_ip_and_remember_flag(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_audit_ok',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '198.51.100.20',
            'HTTP_USER_AGENT' => 'AuditFeatureAgent/1.0',
        ])->post(route('admin.login.store'), [
            'username' => 'admin_audit_ok',
            'password' => 'MotDePasseAdmin123!',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $log = AuditLog::query()
            ->where('action', AuditAction::AdminLoginSucceeded->value)
            ->firstOrFail();

        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame(User::class, $log->subject_type);
        $this->assertSame($admin->id, $log->subject_id);
        $this->assertSame('198.51.100.20', $log->ip_address);
        $this->assertSame('AuditFeatureAgent/1.0', $log->user_agent);
        $this->assertTrue($log->details['remember']);
        $this->assertNotNull($log->created_at);
    }

    public function test_failed_admin_login_records_attempted_username_without_actor_or_password(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_audit_fail',
            'password' => 'MotDePasseAdmin123!',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '198.51.100.21',
            'HTTP_USER_AGENT' => 'AuditFeatureAgent/1.0',
        ])->from(route('admin.login'))->post(route('admin.login.store'), [
            'username' => 'admin_audit_fail',
            'password' => 'mauvais-mot-de-passe',
        ])->assertRedirect(route('admin.login'));

        $knownUsernameLog = AuditLog::query()
            ->where('action', AuditAction::AdminLoginFailed->value)
            ->firstOrFail();

        $this->assertNull($knownUsernameLog->actor_id);
        $this->assertSame(User::class, $knownUsernameLog->subject_type);
        $this->assertSame($admin->id, $knownUsernameLog->subject_id);
        $this->assertSame('198.51.100.21', $knownUsernameLog->ip_address);
        $this->assertSame('AuditFeatureAgent/1.0', $knownUsernameLog->user_agent);
        $this->assertSame('admin_audit_fail', $knownUsernameLog->details['username']);
        $this->assertArrayNotHasKey('password', $knownUsernameLog->details);

        $this->post(route('admin.login.store'), [
            'username' => 'inconnu_aba',
            'password' => 'u-n-e-x-i-s-t-e-p-a-s',
        ])->assertRedirect(route('admin.login'));

        $logs = AuditLog::query()
            ->where('action', AuditAction::AdminLoginFailed->value)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $logs);
        $this->assertNull($logs[1]->actor_id);
        $this->assertNull($logs[1]->subject_type);
        $this->assertNull($logs[1]->subject_id);
        $this->assertSame('inconnu_aba', $logs[1]->details['username']);
    }

    public function test_admin_logout_records_audit_entry(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->withServerVariables([
                'REMOTE_ADDR' => '198.51.100.22',
                'HTTP_USER_AGENT' => 'AuditFeatureAgent/1.0',
            ])
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $log = AuditLog::query()
            ->where('action', AuditAction::AdminLogout->value)
            ->firstOrFail();

        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame(User::class, $log->subject_type);
        $this->assertSame($admin->id, $log->subject_id);
        $this->assertSame('198.51.100.22', $log->ip_address);
        $this->assertSame('AuditFeatureAgent/1.0', $log->user_agent);
    }

    public function test_revoked_admin_session_records_current_role_and_status(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin->fresh(), 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk();

        $admin->suspend('Audit sécurité');

        $this->actingAs($admin->fresh(), 'admin')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $log = AuditLog::query()
            ->where('action', AuditAction::AdminSessionRevoked->value)
            ->firstOrFail();

        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame(User::class, $log->subject_type);
        $this->assertSame($admin->id, $log->subject_id);
        $this->assertSame('admin', $log->details['role']);
        $this->assertSame('suspended', $log->details['status']);
        $this->assertNotNull($log->created_at);
    }
}
