@extends('layouts.app')

@section('title', 'Catalogue public — BiblioHub')
@section('page_title', 'Catalogue public')

@section('topbar_extra')
    <form method="GET" action="{{ route('catalog.index') }}" class="px-4 sm:px-6 pb-3.5 space-y-2.5">
        <!-- Ligne 1 : Barre de recherche + Bouton Filtrer + Bouton Réinitialiser -->
        <div class="flex items-center gap-2.5">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Rechercher un titre, un auteur, un sujet..."
                    class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                >
            </div>

            <button
                type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition-colors whitespace-nowrap shrink-0"
            >
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                <span>Filtrer</span>
            </button>

            <a
                href="{{ route('catalog.index') }}"
                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-600 hover:text-indigo-600 bg-white hover:bg-indigo-50 border border-slate-200 rounded-xl transition-colors whitespace-nowrap shrink-0"
            >
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                <span class="hidden sm:inline">Réinitialiser</span>
            </a>
        </div>

        <!-- Ligne 2 : Filtres rapides multi-critères -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-start">
            <div class="hidden lg:flex lg:col-span-1 items-center gap-1.5 text-xs font-medium text-slate-400 py-2.5">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 shrink-0"></i>
                <span>Filtres</span>
            </div>

            <div class="lg:col-span-3">
                <x-smart-select
                    name="domain"
                    id="filter-domain"
                    :options="$domains"
                    :selected="$selectedFilters['domain'] ?? null"
                    placeholder="Tous les domaines"
                    empty-label="Tous les domaines"
                />
            </div>

            <div class="lg:col-span-3">
                <x-smart-select
                    name="publisher"
                    id="filter-publisher"
                    :options="$publishers"
                    :selected="$selectedFilters['publisher'] ?? null"
                    placeholder="Toutes les maisons / étab."
                    empty-label="Toutes les maisons / étab."
                />
            </div>

            <div class="lg:col-span-3">
                <x-smart-select
                    name="license"
                    id="filter-license"
                    :options="$licenses->map(fn ($l) => ['id' => $l->id, 'label' => $l->name.' ('.$l->code.')'])"
                    :selected="$selectedFilters['license'] ?? null"
                    placeholder="Toutes les licences"
                    empty-label="Toutes les licences"
                />
            </div>

            <div class="lg:col-span-2">
                <x-smart-select
                    name="year"
                    id="filter-year"
                    :options="$years->map(fn ($y) => ['id' => $y, 'label' => (string) $y])"
                    :selected="$selectedFilters['year'] ?? null"
                    placeholder="Toutes années"
                    empty-label="Toutes années"
                />
            </div>
        </div>
    </form>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Catalogue public</h2>
            <p class="text-sm text-slate-500 mt-0.5">Explorez les ouvrages en libre accès partagés et modérés par la communauté.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                {{ $documents->total() }} document{{ $documents->total() > 1 ? 's' : '' }}
            </span>
        </div>
    </div>

    @if ($documents->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center max-w-lg mx-auto my-8">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="book-x" class="w-6 h-6"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800">Aucun document trouvé</h3>
            <p class="text-sm text-slate-500 mt-1">Essayez de modifier vos filtres de recherche ou réinitialisez le catalogue.</p>
            <a
                href="{{ route('catalog.index') }}"
                class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-xs font-semibold text-indigo-700 transition-colors"
            >
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                Réinitialiser les filtres
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($documents as $document)
                <x-document-card
                    :document="$document"
                    :in-reading-list="in_array($document->id, $userReadingListIds ?? [], true)"
                    :is-favorite="in_array($document->id, $userFavoriteIds ?? [], true)"
                />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $documents->links() }}
        </div>
    @endif
@endsection
