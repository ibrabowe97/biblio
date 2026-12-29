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
    <x-reader-page-header
        eyebrow="Bibliothèque ouverte"
        title="Catalogue public"
        subtitle="Explorez les ouvrages en libre accès partagés et vérifiés par la communauté."
        :badge="$documents->total().' document'.($documents->total() > 1 ? 's' : '')"
    />

    @if ($documents->isEmpty())
        <x-empty-state
            icon="book-x"
            title="Aucun document trouvé"
            description="Essayez d'élargir vos critères de recherche ou réinitialisez les filtres du catalogue."
            :action-href="route('catalog.index')"
            action-label="Réinitialiser les filtres"
            action-icon="rotate-ccw"
        />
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
