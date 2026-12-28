@extends('layouts.app')

@section('title', 'Historique de lecture — '.$brand->name())
@section('page_title', 'Historique de lecture')

@section('topbar_extra')
    <x-catalog-filters
        :action="route('history.index')"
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
                Historique de lecture
            </h2>
            <p class="text-[14.5px] text-muted mt-1.5">
                Reprenez vos lectures exactement à la dernière page consultée.
            </p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12.5px] font-medium bg-white text-ink border border-hairline tabular-nums self-start sm:self-auto">
            {{ $histories->total() }} lecture{{ $histories->total() > 1 ? 's' : '' }}
        </span>
    </div>

    @if ($histories->isEmpty())
        <div class="bg-white rounded-xl border border-hairline p-12 text-center max-w-lg mx-auto my-8">
            <p class="font-editorial text-[20px] text-ink">Aucun document lu récemment</p>
            <p class="text-[14px] text-muted mt-1.5">Votre progression s'enregistre automatiquement dès que vous ouvrez un ouvrage.</p>
            <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-[13.5px] font-medium text-white transition-colors">
                Découvrir un document
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($histories as $history)
                @php
                    $document = $history->document;
                @endphp
                <div class="bg-white rounded-xl border border-hairline p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 hover:border-ink/25 transition-colors">
                    <div class="flex items-start gap-4 min-w-0 flex-1">
                        <a href="{{ route('documents.show', $document) }}" class="w-16 shrink-0 block focus:outline-none">
                            <x-editorial-book-cover :document="$document" size="thumb" />
                        </a>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded border border-hairline bg-paper text-ink">
                                    {{ $document->domain?->name ?? 'Document' }}
                                </span>
                                @if ($history->last_read_at)
                                    <span class="text-xs text-muted inline-flex items-center gap-1">
                                        <i data-lucide="clock" stroke-width="1.6" class="w-3 h-3"></i>
                                        <span>{{ $history->last_read_at->diffForHumans() }}</span>
                                    </span>
                                @endif
                            </div>

                            <h2 class="font-editorial text-[19px] text-ink leading-snug truncate">
                                <a href="{{ route('documents.show', $document) }}" class="hover:text-editorial transition-colors">
                                    {{ $document->title }}
                                </a>
                            </h2>
                            <p class="text-[13px] text-muted mt-0.5 truncate">
                                {{ $document->author }}
                                @if ($document->publisher)
                                    · {{ $document->publisher->name }}
                                @endif
                                @if ($document->published_year)
                                    ({{ $document->published_year }})
                                @endif
                            </p>

                            <div class="mt-3.5 max-w-md">
                                <div class="flex items-center justify-between text-[11.5px] font-medium text-muted mb-1.5">
                                    <span>Page {{ $history->current_page }} sur {{ $history->total_pages }}</span>
                                    <span class="text-editorial font-semibold tabular-nums">{{ $history->progress_percent }}%</span>
                                </div>
                                <div class="w-full h-1.5 bg-paper border border-hairline/70 rounded-full overflow-hidden">
                                    <div class="h-full bg-editorial rounded-full transition-all" style="width: {{ $history->progress_percent }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                        <a
                            href="{{ route('documents.read', $document) }}"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13px] font-medium transition-colors whitespace-nowrap"
                        >
                            <i data-lucide="play" stroke-width="1.6" class="w-3.5 h-3.5"></i>
                            <span>Reprendre à la page {{ $history->current_page }}</span>
                        </a>
                        <a
                            href="{{ route('documents.show', $document) }}"
                            class="px-3.5 py-2 rounded-lg bg-paper hover:bg-white text-ink border border-hairline hover:border-ink/25 text-[13px] font-medium transition-colors whitespace-nowrap"
                        >
                            Fiche
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $histories->links() }}
        </div>
    @endif
@endsection
