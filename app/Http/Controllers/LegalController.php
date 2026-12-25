<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function cgu(): View
    {
        return view('legal.cgu', [
            'termsVersion' => User::CURRENT_TERMS_VERSION,
        ]);
    }

    public function tos(): View
    {
        return view('legal.tos', [
            'termsVersion' => User::CURRENT_TERMS_VERSION,
        ]);
    }

    public function acceptTerms(Request $request): RedirectResponse
    {
        $request->validate(
            [
                'accept_terms' => ['required', 'accepted'],
            ],
            [
                'accept_terms.required' => 'Vous devez accepter les CGU et les Conditions de Service pour continuer.',
                'accept_terms.accepted' => 'Vous devez accepter les CGU et les Conditions de Service pour continuer.',
            ]
        );

        $request->user()->update([
            'terms_accepted_at' => now(),
            'terms_version' => User::CURRENT_TERMS_VERSION,
        ]);

        return back()->with('status', 'Merci, vous avez accepté les CGU et les Conditions de Service.');
    }
}
