<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        $heroDocuments = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license'])
            ->latest()
            ->take(5)
            ->get();

        $featuredDocuments = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(6)
            ->get();

        $domainsWithApprovedCounts = Domain::query()
            ->active()
            ->withCount(['documents' => fn ($query) => $query->where('status', DocumentStatus::Approved->value)])
            ->orderByDesc('documents_count')
            ->orderBy('name')
            ->get();

        $featuredDomains = $domainsWithApprovedCounts
            ->take(5)
            ->values();

        $user = Auth::user();
        $userReadingListIds = $user ? $user->readingList()->pluck('documents.id')->all() : [];
        $userFavoriteIds = $user ? $user->favorites()->pluck('documents.id')->all() : [];

        $stats = [
            'approved_documents' => Document::query()->approved()->count(),
            'active_domains' => $domainsWithApprovedCounts->count(),
        ];

        return view('landing.index', [
            'heroDocuments' => $heroDocuments,
            'featuredDocuments' => $featuredDocuments,
            'featuredDomains' => $featuredDomains,
            'stats' => $stats,
            'userReadingListIds' => $userReadingListIds,
            'userFavoriteIds' => $userFavoriteIds,
        ]);
    }
}
