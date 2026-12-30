<?php

namespace Tests\Unit;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use LogicException;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_action_defines_stable_identifiers_and_french_labels(): void
    {
        $this->assertSame('admin.login.succeeded', AuditAction::AdminLoginSucceeded->value);
        $this->assertSame('admin.login.failed', AuditAction::AdminLoginFailed->value);
        $this->assertSame('admin.login.locked', AuditAction::AdminLoginLocked->value);
        $this->assertSame('admin.logout', AuditAction::AdminLogout->value);
        $this->assertSame('admin.session.revoked', AuditAction::AdminSessionRevoked->value);

        $this->assertSame('Connexion administrateur réussie', AuditAction::AdminLoginSucceeded->label());
        $this->assertSame('Échec de connexion administrateur', AuditAction::AdminLoginFailed->label());
        $this->assertSame('Verrouillage du Portail d’administration', AuditAction::AdminLoginLocked->label());
        $this->assertSame('Déconnexion du Back-Office', AuditAction::AdminLogout->label());
        $this->assertSame('Session Back-Office révoquée', AuditAction::AdminSessionRevoked->label());
    }

    public function test_audit_log_rejects_updates(): void
    {
        $log = AuditLog::query()->create([
            'action' => AuditAction::AdminLogout,
            'details' => ['source' => 'test'],
        ]);

        $this->expectException(LogicException::class);

        $log->update(['details' => ['source' => 'modifié']]);
    }

    public function test_audit_log_rejects_deletes(): void
    {
        $log = AuditLog::query()->create([
            'action' => AuditAction::AdminLogout,
            'details' => [],
        ]);

        try {
            $log->delete();
            $this->fail('La suppression d’une entrée du Journal d’audit aurait dû être refusée.');
        } catch (LogicException) {
            $this->assertDatabaseHas('audit_logs', ['id' => $log->id]);
        }
    }

    public function test_audit_logger_records_request_context_and_truncates_user_agent(): void
    {
        $user = User::factory()->admin()->create();
        $request = Request::create(
            '/admin/connexion',
            'POST',
            [],
            [],
            [],
            [
                'REMOTE_ADDR' => '203.0.113.10',
                'HTTP_USER_AGENT' => str_repeat('a', 600),
            ],
        );

        $log = (new AuditLogger)->record(
            AuditAction::AdminLoginSucceeded,
            $request,
            actor: $user,
            subject: $user,
            details: ['remember' => true],
        );

        $this->assertSame($user->id, $log->actor_id);
        $this->assertSame(AuditAction::AdminLoginSucceeded, $log->action);
        $this->assertSame(User::class, $log->subject_type);
        $this->assertSame($user->id, $log->subject_id);
        $this->assertSame('203.0.113.10', $log->ip_address);
        $this->assertSame(512, mb_strlen((string) $log->user_agent));
        $this->assertTrue($log->details['remember']);
        $this->assertNotNull($log->created_at);
    }
}
