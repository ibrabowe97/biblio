<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Support\IsolatedGuardSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('username', 'password');
        $remember = $request->boolean('remember');

        $authenticated = Auth::guard('admin')->attemptWhen(
            $credentials,
            fn (User $user): bool => $user->isAdmin() && $user->isActive(),
            $remember,
        );

        if (! $authenticated) {
            return back()
                ->withErrors(['username' => 'Identifiants invalides ou accès non autorisé.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        IsolatedGuardSession::logout($request, 'admin');

        return redirect()
            ->route('admin.login')
            ->with('info', 'Vous avez été déconnecté de l’administration.');
    }
}
