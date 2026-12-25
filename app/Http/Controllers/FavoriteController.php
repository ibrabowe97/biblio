<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $documents = $request->user()
            ->favorites()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('favorites.index', compact('documents'));
    }

    public function toggle(Request $request, Document $document): RedirectResponse
    {
        $changes = $request->user()->favorites()->toggle($document->id);
        $added = count($changes['attached']) > 0;

        return back()->with(
            'status',
            $added ? 'Ajouté à vos favoris.' : 'Retiré de vos favoris.',
        );
    }
}
