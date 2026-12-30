<?php

namespace App\Support;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    private const USER_AGENT_MAX_LENGTH = 512;

    /**
     * @param  array<string, mixed>  $details
     */
    public function record(
        AuditAction $action,
        Request $request,
        ?User $actor = null,
        ?Model $subject = null,
        array $details = [],
    ): AuditLog {
        return AuditLog::query()->create([
            'actor_id' => $actor?->getKey(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'ip_address' => $request->ip(),
            'user_agent' => $this->userAgent($request),
            'details' => $details,
        ]);
    }

    private function userAgent(Request $request): ?string
    {
        $userAgent = $request->userAgent();

        if ($userAgent === null) {
            return null;
        }

        return mb_substr($userAgent, 0, self::USER_AGENT_MAX_LENGTH);
    }
}
