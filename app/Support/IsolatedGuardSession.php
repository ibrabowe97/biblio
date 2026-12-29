<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Déconnexion ciblée d'un garde de session sans détruire la session
 * des autres gardes (isolation front-office / Back-Office, ADR 0001).
 *
 * - Si un autre garde reste authentifié : on migre l'identifiant de
 *   session (protection fixation) et on régénère le jeton CSRF.
 * - Sinon : la session est entièrement invalidée.
 */
class IsolatedGuardSession
{
    /** @var list<string> */
    public const GUARDS = ['web', 'admin'];

    public static function logout(Request $request, string $guard): void
    {
        Auth::guard($guard)->logout();

        if (! $request->hasSession()) {
            return;
        }

        $otherGuardStillAuthenticated = collect(self::GUARDS)
            ->reject(fn (string $name): bool => $name === $guard)
            ->contains(fn (string $name): bool => Auth::guard($name)->check());

        if ($otherGuardStillAuthenticated) {
            $request->session()->migrate(true);
            $request->session()->regenerateToken();
        } else {
            $request->session()->invalidate();
        }
    }
}
