@extends('layouts.app')

@section('title', 'Historique de lecture — BiblioHub')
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
    @if ($histories->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Aucun document lu récemment.</p>
            <a href="{{ route('catalog.index') }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Découvrir un document
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($histories as $history)
                @php
                    $document = $history->document;
                    $theme = \App\Support\BookCoverTheme::forDocument($document);
                @endphp
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:border-indigo-300 transition-colors">
                    <div class="flex items-start gap-4 min-w-0 flex-1">
                        <a href="{{ route('documents.show', $document) }}" class="w-16 shrink-0 block focus:outline-none">
                            @if ($document->cover_url)
                                <div class="h-20 w-16 rounded-lg overflow-hidden book-spine bg-slate-900 border border-slate-200">
                                    <img
                                        src="{{ $document->cover_url }}"
                                        alt="{{ $document->title }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                </div>
                            @else
                                <div class="h-20 w-16 rounded-lg bg-gradient-to-br {{ $theme['gradient'] }} book-spine flex items-center justify-center text-white font-bold text-[11px] p-1.5 text-center leading-tight select-none">
                                    {{ \Illuminate\Support\Str::limit($document->title, 18) }}
                                </div>
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $theme['badge'] }}">
                                    {{ $document->domain?->name ?? 'Document' }}
                                </span>
                                @if ($history->last_read_at)
                                    <span class="text-xs text-slate-400 inline-flex items-center gap-1">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        <span>{{ $history->last_read_at->diffForHumans() }}</span>
                                    </span>
                                @endif
                            </div>

                            <h2 class="font-bold text-slate-900 text-base truncate">
                                <a href="{{ route('documents.show', $document) }}" class="hover:text-indigo-600 transition-colors">
                                    {{ $document->title }}
                                </a>
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5 truncate">
                                {{ $document->author }}
                                @if ($document->publisher)
                                    · {{ $document->publisher->name }}
                                @endif
                                @if ($document->published_year)
                                    ({{ $document->published_year }})
                                @endif
                            </p>

                            <div class="mt-3 max-w-md">
                                <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 mb-1">
                                    <span>Page {{ $history->current_page }} sur {{ $history->total_pages }}</span>
                                    <span class="text-indigo-600 font-semibold tabular-nums">{{ $history->progress_percent }}%</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-600 rounded-full transition-all" style="width: {{ $history->progress_percent }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                        <a
                            href="{{ route('documents.read', $document) }}"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors whitespace-nowrap"
                        >
                            <i data-lucide="play" class="w-3.5 h-3.5"></i>
                            <span>Reprendre à la page {{ $history->current_page }}</span>
                        </a>
                        <a
                            href="{{ route('documents.show', $document) }}"
                            class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-medium transition-colors whitespace-nowrap"
                        >
                            Fiche
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $histories->links() }}
        </div>
    @endif
@endsection
