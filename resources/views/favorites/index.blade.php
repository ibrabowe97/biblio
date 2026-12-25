@extends('layouts.app')

@section('title', 'Mes favoris — BiblioHub')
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
    @if ($documents->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Vous n'avez aucun favori enregistré.</p>
            <a href="{{ route('catalog.index') }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Explorer le catalogue
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($documents as $document)
                <x-document-card
                    :document="$document"
                    :in-reading-list="in_array($document->id, $userReadingListIds ?? [], true)"
                    :is-favorite="true"
                />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $documents->links() }}
        </div>
    @endif
@endsection
