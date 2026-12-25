<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Domain;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'domain', 'publisher', 'year']);

        $documents = Document::query()
            ->with(['domain', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $domains = Domain::orderBy('name')->get();
        $publishers = Document::query()->select('publisher')->distinct()->orderBy('publisher')->pluck('publisher');
        $years = Document::query()->select('published_year')->distinct()->orderByDesc('published_year')->pluck('published_year');

        return view('catalog.index', compact('documents', 'domains', 'publishers', 'years', 'filters'));
    }
}
