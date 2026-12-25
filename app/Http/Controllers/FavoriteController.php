<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $documents = $user
            ->favorites()
            ->visibleTo($user)
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('favorites.index', compact('documents'));
    }

    public function toggle(Request $request, Document $document): RedirectResponse
    {
        Gate::authorize('view', $document);

        $changes = $request->user()->favorites()->toggle($document->id);
        $added = count($changes['attached']) > 0;

        return back()->with(
            'status',
            $added ? 'Ajouté à vos favoris.' : 'Retiré de vos favoris.',
        );
    }
}
