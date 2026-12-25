<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && ! $user->isActive()) {
            $message = self::inactiveAccountMessage($user);

            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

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
