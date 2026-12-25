<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Authentification requise pour accéder à l’espace d’administration.',
                ], 401);
            }

            return redirect()->route('login');
        }

        if (! $user->isAdmin() || ! $user->isActive()) {
            abort(403, 'Accès refusé. Cet espace est strictement réservé aux administrateurs actifs.');
        }

        return $next($request);
    }
}
