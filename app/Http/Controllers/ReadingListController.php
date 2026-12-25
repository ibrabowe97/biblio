<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReadingListController extends Controller
{
    public function index(Request $request): View
    {
        $documents = $request->user()
            ->readingList()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('reading-list.index', compact('documents'));
    }

    public function toggle(Request $request, Document $document): RedirectResponse
    {
        $changes = $request->user()->readingList()->toggle($document->id);
        $added = count($changes['attached']) > 0;

        return back()->with(
            'status',
            $added ? 'Ajouté à votre liste de lecture.' : 'Retiré de votre liste de lecture.',
        );
    }
}
