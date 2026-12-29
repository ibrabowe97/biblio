<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\IsolatedGuardSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Le contrôle du compte actif côté Back-Office est assuré par le
        // middleware "admin" sur le garde dédié (routes admin.*).
        if ($request->routeIs('admin.*')) {
            return $next($request);
        }

        $user = $request->user();

        if ($user instanceof User && ! $user->isActive()) {
            $message = self::inactiveAccountMessage($user);

            IsolatedGuardSession::logout($request, 'web');

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                ], 403);
            }

            return redirect()
                ->route('login')
                ->withErrors(['username' => $message]);
        }

        return $next($request);
    }

    public static function inactiveAccountMessage(User $user): string
    {
        $base = $user->isArchived()
            ? 'Votre compte a été archivé et ne peut plus accéder à BiblioHub.'
            : 'Votre compte est actuellement suspendu et ne peut pas accéder à BiblioHub.';

        if (filled($user->status_reason)) {
            return $base.' Motif : '.$user->status_reason;
        }

        return $base;
    }
}
