@extends('layouts.app')

@section('title', 'Ma liste de lecture — '.$brand->name())
@section('page_title', 'Ma liste de lecture')

@section('topbar_extra')
    <x-catalog-filters
        :action="route('reading-list.index')"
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
        eyebrow="Mon espace"
        title="Ma liste de lecture"
        subtitle="Retrouvez les ouvrages mis de côté pour vos prochaines lectures."
        :badge="$documents->total().' ouvrage'.($documents->total() > 1 ? 's' : '')"
    />

    @if ($documents->isEmpty())
        <x-empty-state
            title="Votre liste de lecture est vide"
            description="Ajoutez des documents depuis le catalogue pour les retrouver facilement."
            :action-href="route('catalog.index')"
            action-label="Explorer le catalogue"
        />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
            @foreach ($documents as $document)
                <x-document-card
                    :document="$document"
                    :in-reading-list="true"
                    :is-favorite="in_array($document->id, $userFavoriteIds ?? [], true)"
                />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $documents->links() }}
        </div>
    @endif
@endsection
