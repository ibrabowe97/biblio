@extends('layouts.app')

@section('title', 'Catalogue public — BiblioHub')
@section('page_title', 'Catalogue public')

@section('topbar_extra')
    <x-catalog-filters
        :action="route('catalog.index')"
        :filters="$filters"
        :selected-filters="$selectedFilters"
        :domains="$domains"
        :publishers="$publishers"
        :licenses="$licenses"
        :years="$years"
    />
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
