<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Support\ActiveReferences;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filterData = ActiveReferences::filterData($request, Document::query()->approved());

        $documents = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->filter($filterData['filters'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'documents' => $documents,
            ...$filterData,
        ]);
    }
}
