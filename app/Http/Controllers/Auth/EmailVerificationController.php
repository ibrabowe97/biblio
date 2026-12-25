<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View
    {
        return view('auth.verify-email', [
            'user' => $request->user(),
        ]);
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()
            ->route('documents.create')
            ->with('status', 'Votre adresse e-mail a été vérifiée avec succès.');
    }

    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (blank($user->email)) {
            return back()->with(
                'warning',
                'Veuillez d’abord ajouter une adresse e-mail à votre compte avant de demander un lien de vérification.'
            );
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()
                ->route('documents.create')
                ->with('status', 'Votre adresse e-mail est déjà vérifiée.');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'Un nouveau lien de vérification a été envoyé à votre adresse e-mail.');
    }
}
