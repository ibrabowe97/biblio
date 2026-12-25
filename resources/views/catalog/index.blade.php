@extends('layouts.app')

@section('title', 'Catalogue public — BiblioHub')
@section('page_title', 'Catalogue public')

@section('topbar_extra')
    <form method="GET" action="{{ route('catalog.index') }}" class="px-4 sm:px-6 pb-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
        <div class="relative lg:col-span-2">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Rechercher un titre, un auteur, un sujet..."
                class="w-full pl-9 pr-3 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:outline-none"
            >
        </div>

        <select name="domain" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:outline-none">
            <option value="">Tous les domaines</option>
            @foreach ($domains as $domain)
                <option value="{{ $domain->slug }}" @selected(($filters['domain'] ?? '') === $domain->slug)>
                    {{ $domain->name }}
                </option>
            @endforeach
        </select>

        <select name="publisher" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:outline-none">
            <option value="">Tous les éditeurs</option>
            @foreach ($publishers as $publisher)
                <option value="{{ $publisher }}" @selected(($filters['publisher'] ?? '') === $publisher)>
                    {{ $publisher }}
                </option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <select name="year" class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:outline-none">
                <option value="">Toutes années</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-colors">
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
