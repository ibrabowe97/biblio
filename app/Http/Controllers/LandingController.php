<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Domain;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $featuredDocuments = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(6)
            ->get();

        $heroDocuments = $featuredDocuments
            ->take(5)
            ->values();

        $domainsWithApprovedCounts = Domain::query()
            ->active()
            ->withApprovedDocumentsCount()
            ->get();

        $featuredDomains = $domainsWithApprovedCounts
            ->take(5)
            ->values();

        $footerDomains = $domainsWithApprovedCounts
            ->take(3)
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
            'footerDomains' => $footerDomains,
            'stats' => $stats,
            'userReadingListIds' => $userReadingListIds,
            'userFavoriteIds' => $userFavoriteIds,
        ]);
    }
}
