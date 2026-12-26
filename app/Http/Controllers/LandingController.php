<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Support\ActiveReferences;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        $approvedBaseQuery = Document::query()->approved();
        $filterData = ActiveReferences::filterData($request, $approvedBaseQuery);

        $heroDocuments = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license'])
            ->latest()
            ->take(5)
            ->get();

        $filteredQuery = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->filter($filterData['filters']);

        $totalMatchingCount = (clone $filteredQuery)->count();

        $catalogDocuments = $filteredQuery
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

        $selectedDomainId = $filterData['selectedFilters']['domain'];
        if ($selectedDomainId !== null && ! $featuredDomains->contains(fn (Domain $d): bool => (string) $d->id === $selectedDomainId)) {
            $selectedDomain = $domainsWithApprovedCounts->first(fn (Domain $d): bool => (string) $d->id === $selectedDomainId);
            if ($selectedDomain !== null) {
                $featuredDomains = $featuredDomains->push($selectedDomain);
            }
        }

        $user = Auth::user();
        $userReadingListIds = $user ? $user->readingList()->pluck('documents.id')->all() : [];
        $userFavoriteIds = $user ? $user->favorites()->pluck('documents.id')->all() : [];

        $hasActiveFilters = collect(['q', 'domain', 'publisher', 'license', 'year'])
            ->contains(fn (string $key): bool => ($filterData['filters'][$key] ?? null) !== null);

        $stats = [
            'approved_documents' => Document::query()->approved()->count(),
            'active_domains' => $domainsWithApprovedCounts->count(),
        ];

        $faqItems = [
            [
                'q' => "L'accès aux ouvrages sur BiblioHub est-il entièrement gratuit ?",
                'a' => 'Oui. La consultation du catalogue et la lecture dans le lecteur PDF intégré sont entièrement gratuites et sans publicité. Tous les ouvrages sont diffusés sous licences libres ou relèvent du domaine public.',
            ],
            [
                'q' => "Quelles informations sont demandées lors de l'inscription ?",
                'a' => "Uniquement votre nom complet, un identifiant de votre choix et un mot de passe. Aucune adresse e-mail ni donnée sensible n'est requise pour lire, enregistrer vos favoris ou suivre votre historique.",
            ],
            [
                'q' => 'Quels sont les prérequis pour publier un document ?',
                'a' => "Pour publier un ouvrage, il suffit d'être connecté, de vérifier votre adresse e-mail une première fois, d'accepter les CGU et Conditions d'utilisation, puis de sélectionner la licence libre applicable à votre document.",
            ],
            [
                'q' => 'Comment fonctionne le lecteur PDF et la reprise de page ?',
                'a' => "Les ouvrages s'ouvrent directement dans un lecteur épuré intégré à votre navigateur. Votre numéro de page est enregistré automatiquement afin que vous puissiez reprendre exactement là où vous vous êtes arrêté.",
            ],
            [
                'q' => 'Quelles licences libres sont acceptées sur la plateforme ?',
                'a' => 'BiblioHub accepte les licences ouvertes reconnues : CC BY 4.0, CC BY-SA 4.0, CC0, MIT, GNU FDL ainsi que les œuvres appartenant au Domaine Public.',
            ],
        ];

        return view('landing.index', [
            'heroDocuments' => $heroDocuments,
            'catalogDocuments' => $catalogDocuments,
            'totalMatchingCount' => $totalMatchingCount,
            'featuredDomains' => $featuredDomains,
            'hasActiveFilters' => $hasActiveFilters,
            'stats' => $stats,
            'faqItems' => $faqItems,
            'userReadingListIds' => $userReadingListIds,
            'userFavoriteIds' => $userFavoriteIds,
            ...$filterData,
        ]);
    }
}
