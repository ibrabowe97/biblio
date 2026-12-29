@extends('layouts.app')

@section('title', 'Mes favoris — '.$brand->name())
@section('page_title', 'Mes favoris')

@section('topbar_extra')
    <x-catalog-filters
        :action="route('favorites.index')"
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
        title="Mes favoris"
        subtitle="Vos ouvrages essentiels conservés à portée de main."
        :badge="$documents->total().' ouvrage'.($documents->total() > 1 ? 's' : '')"
    />

    @if ($documents->isEmpty())
        <x-empty-state
            title="Aucun favori enregistré"
            description="Marquez vos références préférées d'un cœur pour les retrouver ici."
            :action-href="route('catalog.index')"
            action-label="Explorer le catalogue"
        />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
            @foreach ($documents as $document)
                <x-document-card
                    :document="$document"
                    :in-reading-list="in_array($document->id, $userReadingListIds ?? [], true)"
                    :is-favorite="true"
                />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $documents->links() }}
        </div>
    @endif
@endsection
