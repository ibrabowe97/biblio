<?php

namespace App\Http\Controllers;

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
            'history_count' => $user->readingHistories()->count(),
            'favorites_count' => $user->favorites()->count(),
            'reading_list_count' => $user->readingList()->count(),
        ];

        $publishedDocuments = $user->documents()
            ->with('domain')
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
}
