@props([
    'document',
    'inReadingList' => null,
    'isFavorite' => null,
])

@php
    $theme = \App\Support\BookCoverTheme::forDocument($document);
    $reviewsCount = (int) ($document->reviews_count ?? 0);
    $averageRating = $reviewsCount > 0 ? number_format((float) ($document->reviews_avg_rating ?? 0), 1) : '—';
    $readingIds = $userReadingListIds ?? [];
    $favIds = $userFavoriteIds ?? [];
    $isInReadingList = $inReadingList ?? in_array($document->id, $readingIds, true);
    $isInFavorites = $isFavorite ?? in_array($document->id, $favIds, true);
@endphp

<article class="group bg-white rounded-2xl border border-[#E2E8F0] hover:border-indigo-300 hover:shadow-md hover:shadow-indigo-100/50 transition-all flex flex-col overflow-hidden">
    <!-- Couverture cliquable -->
    <a href="{{ route('documents.show', $document) }}" class="block p-3 pb-0 relative focus:outline-none">
        @if ($document->cover_url)
            <div class="relative overflow-hidden rounded-xl h-48 w-full book-spine bg-slate-900">
                <img
                    src="{{ $document->cover_url }}"
                    alt="{{ $document->title }}"
                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                    loading="lazy"
                >
            </div>
        @else
            <div class="relative overflow-hidden rounded-xl bg-gradient-to-br {{ $theme['gradient'] }} book-spine text-white flex flex-col justify-between select-none h-48 w-full p-4">
                <!-- Motif géométrique SVG subtil -->
                <svg class="absolute inset-0 w-full h-full opacity-15 pointer-events-none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <pattern id="pat-doc-{{ $document->id }}" width="24" height="24" patternUnits="userSpaceOnUse">
                            <circle cx="2" cy="2" r="1.2" fill="white" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#pat-doc-{{ $document->id }})" />
                    <circle cx="95%" cy="15%" r="55" fill="{{ $theme['accent'] }}" opacity="0.25" />
                </svg>

                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-md bg-white/15 backdrop-blur-xs border border-white/15 truncate">
                        {{ $document->domain?->name ?? 'Document' }}
                    </span>
                    <span class="text-[11px] font-bold text-white/80 tabular-nums shrink-0">{{ $document->published_year }}</span>
                </div>

                <div class="relative z-10 my-auto py-2">
                    <h3 class="font-bold leading-snug tracking-tight text-sm line-clamp-3 drop-shadow-xs">
                        {{ $document->title }}
                    </h3>
                </div>

                <div class="relative z-10 pt-2 border-t border-white/15 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-white/85 font-medium truncate">{{ $document->author }}</span>
                    @if ($document->publisher)
                        <span class="text-[10px] text-white/65 font-medium truncate max-w-[45%]">{{ $document->publisher->name }}</span>
                    @endif
                </div>
            </div>
        @endif
    </a>

    <!-- Métadonnées & Actions -->
    <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border truncate {{ $theme['badge'] }}">
                {{ $document->domain?->name ?? 'Document' }}
            </span>
            <div class="flex items-center gap-1 text-xs text-slate-600 font-semibold shrink-0">
                <i data-lucide="star" class="w-3.5 h-3.5 {{ $reviewsCount > 0 ? 'text-amber-400 fill-amber-400' : 'text-slate-300' }}"></i>
                <span>{{ $averageRating }}</span>
                <span class="text-slate-400 font-normal">({{ $reviewsCount }})</span>
            </div>
        </div>

        <h2 class="font-bold text-slate-900 text-base leading-snug group-hover:text-indigo-600 transition-colors line-clamp-1">
            <a href="{{ route('documents.show', $document) }}" class="focus:outline-none">
                {{ $document->title }}
            </a>
        </h2>
        <p class="text-xs text-slate-500 mt-1 truncate">
            {{ $document->author }}
            @if ($document->publisher)
                · <span class="text-slate-400">{{ $document->publisher->name }}, {{ $document->published_year }}</span>
            @else
                · <span class="text-slate-400">{{ $document->published_year }}</span>
            @endif
        </p>

        @if ($document->description)
            <p class="text-xs text-slate-600 mt-2.5 line-clamp-2 leading-relaxed flex-1">
                {{ $document->description }}
            </p>
        @else
            <div class="flex-1"></div>
        @endif

        <!-- Actions pied de carte -->
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
            <a
                href="{{ route('documents.read', $document) }}"
                class="flex-1 py-2 px-3 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-semibold rounded-xl flex items-center justify-center gap-1.5 transition-colors"
            >
                <i data-lucide="book-open-check" class="w-3.5 h-3.5"></i>
                <span>Lire le PDF</span>
            </a>

            @auth
                <form method="POST" action="{{ route('reading-list.toggle', $document) }}">
                    @csrf
                    <button
                        type="submit"
                        title="{{ $isInReadingList ? 'Retirer de la liste de lecture' : 'Ajouter à la liste de lecture' }}"
                        aria-label="{{ $isInReadingList ? 'Retirer de la liste de lecture' : 'Ajouter à la liste de lecture' }}"
                        class="p-2 rounded-xl border transition-colors {{ $isInReadingList ? 'bg-indigo-50 border-indigo-200 text-indigo-600' : 'bg-white border-slate-200 text-slate-400 hover:text-indigo-600 hover:border-indigo-200' }}"
                    >
                        <i data-lucide="bookmark" class="w-4 h-4 {{ $isInReadingList ? 'fill-indigo-600' : '' }}"></i>
                    </button>
                </form>

                <form method="POST" action="{{ route('favorites.toggle', $document) }}">
                    @csrf
                    <button
                        type="submit"
                        title="{{ $isInFavorites ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                        aria-label="{{ $isInFavorites ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                        class="p-2 rounded-xl border transition-colors {{ $isInFavorites ? 'bg-rose-50 border-rose-200 text-rose-600' : 'bg-white border-slate-200 text-slate-400 hover:text-rose-600 hover:border-rose-200' }}"
                    >
                        <i data-lucide="heart" class="w-4 h-4 {{ $isInFavorites ? 'fill-rose-600' : '' }}"></i>
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    title="Connectez-vous pour enregistrer dans votre liste de lecture"
                    aria-label="Liste de lecture"
                    class="p-2 rounded-xl border bg-white border-slate-200 text-slate-400 hover:text-indigo-600 hover:border-indigo-200 transition-colors"
                >
                    <i data-lucide="bookmark" class="w-4 h-4"></i>
                </a>
                <a
                    href="{{ route('login') }}"
                    title="Connectez-vous pour ajouter aux favoris"
                    aria-label="Favoris"
                    class="p-2 rounded-xl border bg-white border-slate-200 text-slate-400 hover:text-rose-600 hover:border-rose-200 transition-colors"
                >
                    <i data-lucide="heart" class="w-4 h-4"></i>
                </a>
            @endauth
        </div>
    </div>
</article>
