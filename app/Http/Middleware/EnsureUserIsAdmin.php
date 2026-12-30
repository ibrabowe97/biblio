<?php

namespace App\Http\Middleware;

use App\Enums\AuditAction;
use App\Models\User;
use App\Support\AuditLogger;
use App\Support\IsolatedGuardSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function __construct(private AuditLogger $auditLogger) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('admin');

        if (! $user instanceof User) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Authentification requise pour accéder à l’espace d’administration.',
                ], 401);
            }

            return redirect()->route('admin.login');
        }

        // Révocation immédiate si le compte a été suspendu, archivé ou
        // si le rôle Administrateur a été retiré depuis la connexion.
        if (! $user->isAdmin() || ! $user->isActive()) {
            IsolatedGuardSession::logout($request, 'admin');

            $this->auditLogger->record(
                AuditAction::AdminSessionRevoked,
                $request,
                actor: $user,
                subject: $user,
                details: [
                    'role' => $user->role->value,
                    'status' => $user->status->value,
                ],
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Accès refusé. Votre session administrateur a été révoquée.',
                ], 403);
            }

            return redirect()
                ->route('admin.login')
                ->withErrors(['username' => 'Votre accès au Back-Office a été révoqué.']);
        }

        return $next($request);
    }
}
