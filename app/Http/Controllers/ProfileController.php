<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateEmailRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'documents_count' => $user->documents()->count(),
            'approved_documents_count' => $user->documents()->approved()->count(),
            'reading_list_count' => $user->readingList()->visibleTo($user)->count(),
            'favorites_count' => $user->favorites()->visibleTo($user)->count(),
            'history_count' => $user->readingHistories()
                ->whereHas('document', fn ($query) => $query->visibleTo($user))
                ->count(),
            'reviews_count' => $user->reviews()->count(),
        ];

        $publishedDocuments = $user->documents()
            ->with(['domain', 'publisher', 'license'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->get();

        return view('profile.show', compact('user', 'stats', 'publishedDocuments'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('status', 'Profil mis à jour.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->string('password')->toString(),
        ]);

        return back()->with('status', 'Mot de passe modifié avec succès.');
    }

    public function updateEmail(UpdateEmailRequest $request): RedirectResponse
    {
        $user = $request->user();
        $newEmail = mb_strtolower($request->string('email')->trim()->toString());
        $emailChanged = mb_strtolower((string) $user->email) !== $newEmail;

        if ($emailChanged) {
            $user->forceFill([
                'email' => $newEmail,
                'email_verified_at' => null,
            ])->save();

            $user->sendEmailVerificationNotification();

            return back()->with('status', 'Adresse e-mail enregistrée. Un lien de vérification vient de vous être envoyé.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();

            return back()->with('status', 'Un nouveau lien de vérification a été envoyé à votre adresse e-mail.');
        }

        return back()->with('status', 'Votre adresse e-mail est déjà vérifiée.');
    }
}
