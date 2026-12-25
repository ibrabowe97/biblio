@extends('layouts.app')

@section('title', 'Catalogue public — BiblioHub')
@section('page_title', 'Catalogue public')

@section('topbar_extra')
    <form method="GET" action="{{ route('catalog.index') }}" class="px-4 sm:px-6 pb-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 items-start">
        <div class="relative sm:col-span-2 lg:col-span-2">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Rechercher un titre, un auteur, un sujet..."
                class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-slate-300 bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
            >
        </div>

        <x-smart-select
            name="domain"
            id="filter-domain"
            :options="$domains"
            :selected="$selectedFilters['domain'] ?? null"
            placeholder="Tous les domaines"
            empty-label="Tous les domaines"
        />

        <x-smart-select
            name="publisher"
            id="filter-publisher"
            :options="$publishers"
            :selected="$selectedFilters['publisher'] ?? null"
            placeholder="Tous les éditeurs"
            empty-label="Tous les éditeurs"
        />

        <x-smart-select
            name="license"
            id="filter-license"
            :options="$licenses->map(fn ($l) => ['id' => $l->id, 'label' => $l->name.' ('.$l->code.')'])"
            :selected="$selectedFilters['license'] ?? null"
            placeholder="Toutes licences"
            empty-label="Toutes licences"
        />

        <div class="flex gap-2 items-start">
            <x-smart-select
                name="year"
                id="filter-year"
                :options="$years->map(fn ($y) => ['id' => $y, 'label' => (string) $y])"
                :selected="$selectedFilters['year'] ?? null"
                placeholder="Toutes années"
                empty-label="Toutes années"
                class="flex-1 min-w-0"
            />
            <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-colors shrink-0">
                Filtrer
            </button>
        </div>
    </form>
@endsection

@section('content')
    @if ($documents->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Aucun document ne correspond à votre recherche.</p>
            <a href="{{ route('catalog.index') }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Réinitialiser les filtres
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($documents as $document)
                <x-document-card :document="$document" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $documents->links() }}
        </div>
    @endif
@endsection
