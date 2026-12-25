@extends('layouts.app')

@section('title', 'Historique de lecture — BiblioHub')
@section('page_title', 'Historique de lecture')

@section('content')
    @if ($histories->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Aucun document lu récemment.</p>
            <a href="{{ route('catalog.index') }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Découvrir un document
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($histories as $history)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <span class="text-xs font-medium text-indigo-600">{{ $history->document->domain->name }}</span>
                        <h2 class="text-base font-semibold text-slate-900 truncate">
                            <a href="{{ route('documents.show', $history->document) }}" class="hover:text-indigo-600">
                                {{ $history->document->title }}
                            </a>
                        </h2>
                        <p class="text-xs text-slate-500">
                            {{ $history->document->author }}
                            @if ($history->document->publisher)
                                · {{ $history->document->publisher->name }}
                            @endif
                        </p>

                        <div class="mt-3 flex items-center gap-3">
                            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $history->progress_percent }}%"></div>
                            </div>
                            <span class="text-xs font-semibold text-slate-700 shrink-0">{{ $history->progress_percent }}%</span>
                        </div>
                    </div>

                    <a
                        href="{{ route('documents.read', $history->document) }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shrink-0 transition-colors"
                    >
                        <i data-lucide="book-open" class="w-4 h-4"></i>
                        <span>Reprendre à la page {{ $history->current_page }}</span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $histories->links() }}
        </div>
    @endif
@endsection
