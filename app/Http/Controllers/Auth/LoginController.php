<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('username', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['username' => 'Identifiants invalides. Vérifiez votre nom d\'utilisateur et votre mot de passe.'])
                ->onlyInput('username');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isActive()) {
            $message = EnsureUserIsActive::inactiveAccountMessage($user);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['username' => $message])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('catalog.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('catalog.index')
            ->with('info', 'Vous avez été déconnecté avec succès.');
    }
}
