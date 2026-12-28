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
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 pb-6 border-b border-hairline">
        <div>
            <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2">Mon espace</p>
            <h2 class="font-editorial text-[30px] sm:text-[34px] font-normal text-ink leading-[1.15] tracking-[-0.015em]">
                Ma liste de lecture
            </h2>
            <p class="text-[14.5px] text-muted mt-1.5">
                Retrouvez les ouvrages mis de côté pour vos prochaines lectures.
            </p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12.5px] font-medium bg-white text-ink border border-hairline tabular-nums self-start sm:self-auto">
            {{ $documents->total() }} ouvrage{{ $documents->total() > 1 ? 's' : '' }}
        </span>
    </div>

    @if ($documents->isEmpty())
        <div class="bg-white rounded-xl border border-hairline p-12 text-center max-w-lg mx-auto my-8">
            <p class="font-editorial text-[20px] text-ink">Votre liste de lecture est vide</p>
            <p class="text-[14px] text-muted mt-1.5">Ajoutez des documents depuis le catalogue pour les retrouver facilement.</p>
            <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-[13.5px] font-medium text-white transition-colors">
                Explorer le catalogue
            </a>
        </div>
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
