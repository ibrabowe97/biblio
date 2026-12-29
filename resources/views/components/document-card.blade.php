@props([
    'document',
    'inReadingList' => null,
    'isFavorite' => null,
    'showDescription' => true,
    'headingTag' => 'h2',
    'readLabel' => 'Lire le PDF',
])

@php
    $reviewsCount = (int) ($document->reviews_count ?? 0);
    $averageRating = $reviewsCount > 0 ? number_format((float) ($document->reviews_avg_rating ?? 0), 1) : '—';
    $readingIds = $userReadingListIds ?? [];
    $favIds = $userFavoriteIds ?? [];
    $isInReadingList = $inReadingList ?? in_array($document->id, $readingIds, true);
    $isInFavorites = $isFavorite ?? in_array($document->id, $favIds, true);
    $resolvedHeadingTag = in_array($headingTag, ['h2', 'h3', 'h4'], true) ? $headingTag : 'h2';
@endphp

<article class="group bg-white border border-hairline rounded-xl p-5 flex flex-col justify-between hover:border-ink/25 transition-colors">
    <div>
        <!-- Couverture éditoriale réaliste 2:3 -->
        <a href="{{ route('documents.show', $document) }}" class="block max-w-[175px] mx-auto mb-6 focus:outline-none">
            <x-editorial-book-cover :document="$document" size="card" />
        </a>

        <!-- Domaine, année & licence -->
        <div class="flex items-center justify-between gap-2 text-[12px] text-muted mb-2">
            <span class="truncate">{{ $document->domain?->name ?? 'Document' }} · {{ $document->published_year }}</span>
            @if ($document->license)
                <span class="px-2 py-0.5 rounded border border-hairline bg-paper text-[11px] font-medium text-ink shrink-0">
                    {{ $document->license->code }}
                </span>
            @endif
        </div>

        <!-- Titre & auteur -->
        <{{ $resolvedHeadingTag }} class="font-editorial text-[20px] text-ink leading-snug group-hover:text-editorial transition-colors line-clamp-2">
            <a href="{{ route('documents.show', $document) }}" class="focus:outline-none">
                {{ $document->title }}
            </a>
        </{{ $resolvedHeadingTag }}>

        <p class="text-[13.5px] text-muted mt-1.5 truncate">
            {{ $document->author }}
            @if ($document->publisher)
                · <span class="text-muted/80">{{ $document->publisher->name }}</span>
            @endif
        </p>

        @if ($showDescription && $document->description)
            <p class="text-[13px] text-muted/90 mt-2.5 line-clamp-2 leading-relaxed">
                {{ $document->description }}
            </p>
        @endif

        <!-- Note & avis -->
        <div class="mt-3 flex items-center gap-1.5 text-[13px]">
            <i data-lucide="star" stroke-width="1.6" class="w-3.5 h-3.5 {{ $reviewsCount > 0 ? 'text-star fill-star' : 'text-muted/40' }}"></i>
            <span class="font-medium text-ink tabular-nums">{{ $averageRating }}</span>
            <span class="text-muted">({{ $reviewsCount }} avis)</span>
        </div>
    </div>

    <!-- Actions pied de carte -->
    <div class="mt-5 pt-4 border-t border-hairline flex items-center justify-between gap-2">
        <a
            href="{{ route('documents.read', $document) }}"
            class="flex-1 py-2 px-3 rounded-lg bg-paper hover:bg-editorial hover:text-white border border-hairline hover:border-editorial text-ink text-[13px] font-medium flex items-center justify-center gap-1.5 transition-colors"
        >
            <i data-lucide="book-open-check" stroke-width="1.6" class="w-3.5 h-3.5"></i>
            <span>{{ $readLabel }}</span>
        </a>

        @auth
            <form method="POST" action="{{ route('reading-list.toggle', $document) }}">
                @csrf
                <button
                    type="submit"
                    title="{{ $isInReadingList ? 'Retirer de la liste de lecture' : 'Ajouter à la liste de lecture' }}"
                    aria-label="{{ $isInReadingList ? 'Retirer de la liste de lecture' : 'Ajouter à la liste de lecture' }}"
                    class="p-2 rounded-lg border transition-colors {{ $isInReadingList ? 'border-editorial/40 bg-editorial/5 text-editorial' : 'border-hairline text-muted hover:text-ink hover:border-ink/25' }}"
                >
                    <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4 {{ $isInReadingList ? 'fill-editorial' : '' }}"></i>
                </button>
            </form>

            <form method="POST" action="{{ route('favorites.toggle', $document) }}">
                @csrf
                <button
                    type="submit"
                    title="{{ $isInFavorites ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                    aria-label="{{ $isInFavorites ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                    class="p-2 rounded-lg border transition-colors {{ $isInFavorites ? 'border-editorial/40 bg-editorial/5 text-editorial' : 'border-hairline text-muted hover:text-ink hover:border-ink/25' }}"
                >
                    <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4 {{ $isInFavorites ? 'fill-editorial' : '' }}"></i>
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                title="Connectez-vous pour enregistrer dans votre liste de lecture"
                aria-label="Liste de lecture"
                class="p-2 rounded-lg border border-hairline text-muted hover:text-ink hover:border-ink/25 transition-colors"
            >
                <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4"></i>
            </a>
            <a
                href="{{ route('login') }}"
                title="Connectez-vous pour ajouter aux favoris"
                aria-label="Favoris"
                class="p-2 rounded-lg border border-hairline text-muted hover:text-ink hover:border-ink/25 transition-colors"
            >
                <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4"></i>
            </a>
        @endauth
    </div>
</article>
