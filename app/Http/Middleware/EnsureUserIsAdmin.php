<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\IsolatedGuardSession;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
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
