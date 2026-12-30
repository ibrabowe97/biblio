<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Support\AuditLogger;
use App\Support\IsolatedGuardSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __construct(private AuditLogger $auditLogger) {}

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
            $attemptedUser = Auth::guard('admin')->getLastAttempted();
            $attemptedUser = $attemptedUser instanceof User ? $attemptedUser : null;

            $this->auditLogger->record(
                AuditAction::AdminLoginFailed,
                $request,
                subject: $attemptedUser,
                details: ['username' => trim((string) $credentials['username'])],
            );

            return back()
                ->withErrors(['username' => 'Identifiants invalides ou accès non autorisé.'])
                ->onlyInput('username');
        }

        /** @var User $admin */
        $admin = Auth::guard('admin')->user();

        $request->session()->regenerate();

        $this->auditLogger->record(
            AuditAction::AdminLoginSucceeded,
            $request,
            actor: $admin,
            subject: $admin,
            details: ['remember' => $remember],
        );

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user('admin');

        IsolatedGuardSession::logout($request, 'admin');

        if ($user instanceof User) {
            $this->auditLogger->record(
                AuditAction::AdminLogout,
                $request,
                actor: $user,
                subject: $user,
            );
        }

        return redirect()
            ->route('admin.login')
            ->with('info', 'Vous avez été déconnecté de l’administration.');
    }
}
