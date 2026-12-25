@extends('layouts.app')

@section('title', $document->title.' — BiblioHub')
@section('page_title', $document->title)

@section('content')
    @if (! $document->status->isPublic())
        <div class="mb-6 rounded-2xl border p-4 sm:p-5 {{ $document->status->badgeClasses() }}">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-sm font-semibold">
                    Statut de modération : {{ $document->status->label() }}
                </p>
                @can('update', $document)
                    <a href="{{ route('documents.edit', $document) }}" class="text-xs font-semibold underline">
                        {{ $document->status === \App\Enums\DocumentStatus::ChangesRequested ? 'Modifier et re-soumettre →' : 'Modifier ce document →' }}
                    </a>
                @endcan
            </div>
            @if (filled($document->moderation_note))
                <p class="mt-2 text-xs leading-relaxed">
                    <span class="font-semibold">Note de modération :</span> {{ $document->moderation_note }}
                </p>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <div class="flex flex-col md:flex-row gap-8">
            <div class="w-full md:w-56 shrink-0">
                <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 book-spine">
                    @if ($document->cover_url)
                        <img src="{{ $document->cover_url }}" alt="{{ $document->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="h-full p-5 flex flex-col justify-between text-white">
                            <span class="inline-flex w-fit px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/15">
                                {{ $document->domain->name }}
                            </span>
                            <p class="font-serif font-bold text-lg leading-snug">{{ $document->title }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 font-semibold">{{ $document->domain->name }}</span>
                    @if ($document->license)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">{{ $document->license->code }}</span>
                    @endif
                    <span>{{ $document->published_year }}</span>
                    @if ($document->publisher)
                        <span>·</span>
                        <span>{{ $document->publisher->name }}</span>
                    @endif
                    <span>·</span>
                    <span>{{ $document->views_count }} vues</span>
                </div>

                <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $document->title }}</h1>
                <p class="mt-1 text-sm text-slate-600">Par <span class="font-semibold text-slate-800">{{ $document->author }}</span></p>
                @if ($document->license)
                    <p class="mt-1 text-xs text-slate-500">Licence libre : <span class="font-medium text-slate-700">{{ $document->license->name }}</span></p>
                @endif

                <div class="mt-3 flex items-center gap-2 text-sm">
                    <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
                    <span class="font-semibold text-slate-900">{{ number_format((float) ($document->reviews_avg_rating ?? 0), 1) }}</span>
                    <span class="text-slate-500">({{ $document->reviews_count }} avis)</span>
                </div>

                <p class="mt-5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $document->description }}</p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('documents.read', $document) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors"
                    >
                        <i data-lucide="book-open" class="w-4 h-4"></i>
                        <span>{{ $readingHistory ? 'Reprendre à la page '.$readingHistory->current_page : 'Lire le PDF' }}</span>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('reading-list.toggle', $document) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700">
                                <i data-lucide="bookmark" class="w-4 h-4 {{ $inReadingList ? 'fill-indigo-600 text-indigo-600' : '' }}"></i>
                                <span>{{ $inReadingList ? 'Dans ma liste' : 'Ajouter à ma liste de lecture' }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('favorites.toggle', $document) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700">
                                <i data-lucide="heart" class="w-4 h-4 {{ $isFavorite ? 'fill-rose-500 text-rose-500' : '' }}"></i>
                                <span>{{ $isFavorite ? 'Dans mes favoris' : 'Ajouter aux favoris' }}</span>
                            </button>
                        </form>

                        @can('update', $document)
                            <a href="{{ route('documents.edit', $document) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                <span>Modifier</span>
                            </a>
                        @endcan
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Section Avis -->
    <section class="mt-8 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <h2 class="text-lg font-bold text-slate-900">Avis des lecteurs ({{ $document->reviews_count }})</h2>

        @can('review', $document)
            <form method="POST" action="{{ route('reviews.store', $document) }}" class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                @csrf
                <div class="flex flex-wrap items-center gap-4">
                    <label for="rating" class="text-sm font-medium text-slate-700">Votre note</label>
                    <select id="rating" name="rating" required class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((int) old('rating', $userReview?->rating ?? 5) === $i)>
                                {{ $i }} / 5
                            </option>
                        @endfor
                    </select>
                </div>
                <textarea
                    name="comment"
                    rows="3"
                    placeholder="Partagez votre avis sur ce document..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                >{{ old('comment', $userReview?->comment) }}</textarea>
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    {{ $userReview ? 'Mettre à jour mon avis' : 'Publier mon avis' }}
                </button>
            </form>
        @endcan

        <div class="mt-6 space-y-4">
            @forelse ($document->reviews as $review)
                <div class="border-b border-slate-100 pb-4 last:border-b-0 last:pb-0">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-900">{{ $review->user->name }}</span>
                        <span class="text-amber-600 font-semibold">{{ $review->rating }} / 5</span>
                    </div>
                    @if ($review->comment)
                        <p class="mt-1.5 text-sm text-slate-600">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucun avis publié pour le moment.</p>
            @endforelse
        </div>
    </section>
@endsection
