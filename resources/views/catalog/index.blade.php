@extends('layouts.app')

@section('title', 'Catalogue public — '.$brand->name())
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
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 pb-6 border-b border-hairline">
        <div>
            <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2">Bibliothèque ouverte</p>
            <h2 class="font-editorial text-[30px] sm:text-[36px] font-normal text-ink leading-[1.15] tracking-[-0.015em]">
                Catalogue public
            </h2>
            <p class="text-[14.5px] text-muted mt-1.5">
                Explorez les ouvrages en libre accès partagés et vérifiés par la communauté.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12.5px] font-medium bg-white text-ink border border-hairline tabular-nums">
                {{ $documents->total() }} document{{ $documents->total() > 1 ? 's' : '' }}
            </span>
        </div>
    </div>

    @if ($documents->isEmpty())
        <div class="bg-white rounded-xl border border-hairline p-12 text-center max-w-lg mx-auto my-8">
            <div class="w-11 h-11 rounded-lg bg-paper border border-hairline text-muted flex items-center justify-center mx-auto mb-4">
                <i data-lucide="book-x" stroke-width="1.6" class="w-5 h-5"></i>
            </div>
            <h3 class="font-editorial text-[22px] text-ink">Aucun document trouvé</h3>
            <p class="text-[14px] text-muted mt-1.5 leading-relaxed">
                Essayez d'élargir vos critères de recherche ou réinitialisez les filtres du catalogue.
            </p>
            <a
                href="{{ route('catalog.index') }}"
                class="mt-5 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-[13.5px] font-medium text-white transition-colors"
            >
                <i data-lucide="rotate-ccw" stroke-width="1.6" class="w-3.5 h-3.5"></i>
                Réinitialiser les filtres
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
            @foreach ($documents as $document)
                <x-document-card
                    :document="$document"
                    :in-reading-list="in_array($document->id, $userReadingListIds ?? [], true)"
                    :is-favorite="in_array($document->id, $userFavoriteIds ?? [], true)"
                />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $documents->links() }}
        </div>
    @endif
@endsection
