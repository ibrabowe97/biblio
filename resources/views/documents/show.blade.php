@extends('layouts.app')

@section('title', $document->title.' — '.$brand->name())
@section('page_title', $document->title)

@php
    $initialRating = (int) old('rating', $userReview?->rating ?? 5);
@endphp

@section('content')
    @if (! $document->status->isPublic())
        <div class="mb-6 rounded-xl border p-4 sm:p-5 {{ $document->status->badgeClasses() }}">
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

    <div class="bg-white rounded-xl border border-hairline p-6 sm:p-8">
        <div class="flex flex-col md:flex-row gap-8 lg:gap-10">
            <!-- Couverture éditoriale réaliste 2:3 -->
            <div class="w-48 sm:w-56 md:w-60 mx-auto md:mx-0 shrink-0">
                <x-editorial-book-cover :document="$document" size="detail" />
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 text-[12.5px] text-muted">
                    <span class="px-2.5 py-0.5 rounded border border-hairline bg-paper font-medium text-ink">
                        {{ $document->domain->name }}
                    </span>
                    @if ($document->license)
                        @if (filled($document->license->url))
                            <a
                                href="{{ $document->license->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-paper text-editorial border border-editorial/25 font-medium hover:bg-editorial/5 transition-colors"
                            >
                                <i data-lucide="scale" stroke-width="1.6" class="w-3 h-3"></i>
                                <span>{{ $document->license->code }}</span>
                                <i data-lucide="external-link" stroke-width="1.6" class="w-3 h-3"></i>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-paper text-ink border border-hairline font-medium">
                                <i data-lucide="scale" stroke-width="1.6" class="w-3 h-3 text-editorial"></i>
                                <span>{{ $document->license->code }}</span>
                            </span>
                        @endif
                    @endif
                    <span class="tabular-nums">{{ $document->published_year }}</span>
                    @if ($document->publisher)
                        <span>·</span>
                        <span>{{ $document->publisher->name }}</span>
                    @endif
                    <span>·</span>
                    <span class="tabular-nums">{{ $document->views_count }} vues</span>
                </div>

                <h1 class="mt-3.5 font-editorial text-[28px] sm:text-[34px] font-normal text-ink leading-[1.15] tracking-[-0.015em]">
                    {{ $document->title }}
                </h1>
                <p class="mt-1.5 text-[14.5px] text-muted">
                    Par <span class="font-medium text-ink">{{ $document->author }}</span>
                </p>

                <div class="mt-3.5 flex items-center gap-2 text-sm">
                    <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                        @php $roundedAvg = (int) round((float) ($document->reviews_avg_rating ?? 0)); @endphp
                        @for ($s = 1; $s <= 5; $s++)
                            <i data-lucide="star" stroke-width="1.6" class="w-4 h-4 {{ $s <= $roundedAvg && $document->reviews_count > 0 ? 'fill-star text-star' : 'text-muted/35' }}"></i>
                        @endfor
                    </span>
                    <span class="font-medium text-ink tabular-nums">{{ $document->reviews_count > 0 ? number_format((float) ($document->reviews_avg_rating ?? 0), 1) : '—' }}</span>
                    <span class="text-muted">({{ $document->reviews_count }} avis)</span>
                </div>

                <p class="mt-5 text-[14.5px] text-ink/85 leading-relaxed whitespace-pre-line">{{ $document->description }}</p>

                @if ($document->license)
                    <div class="mt-6 rounded-xl bg-paper border border-hairline p-4 text-[13px] text-muted flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="font-medium text-ink flex items-center gap-1.5">
                                <i data-lucide="shield-check" stroke-width="1.6" class="w-4 h-4 text-editorial"></i>
                                <span>Licence libre : {{ $document->license->name }} ({{ $document->license->code }})</span>
                            </p>
                            @if (filled($document->license->description))
                                <p class="mt-1 text-muted leading-relaxed">{{ $document->license->description }}</p>
                            @endif
                        </div>
                        @if (filled($document->license->url))
                            <a
                                href="{{ $document->license->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 text-editorial hover:text-editorial-hover font-medium whitespace-nowrap shrink-0"
                            >
                                <span>Consulter la licence</span>
                                <i data-lucide="external-link" stroke-width="1.6" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                @endif

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('documents.read', $document) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[14px] font-medium transition-colors"
                    >
                        <i data-lucide="book-open-check" stroke-width="1.6" class="w-4 h-4"></i>
                        <span>{{ $readingHistory ? 'Reprendre à la page '.$readingHistory->current_page : 'Lire le PDF' }}</span>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('reading-list.toggle', $document) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border transition-colors text-[13.5px] font-medium {{ $inReadingList ? 'bg-editorial/5 border-editorial/40 text-editorial' : 'border-hairline hover:border-ink/25 bg-white hover:bg-paper text-ink' }}">
                                <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4 {{ $inReadingList ? 'fill-editorial text-editorial' : 'text-muted' }}"></i>
                                <span>{{ $inReadingList ? 'Dans ma liste' : 'Ajouter à ma liste de lecture' }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('favorites.toggle', $document) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border transition-colors text-[13.5px] font-medium {{ $isFavorite ? 'bg-editorial/5 border-editorial/40 text-editorial' : 'border-hairline hover:border-ink/25 bg-white hover:bg-paper text-ink' }}">
                                <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4 {{ $isFavorite ? 'fill-editorial text-editorial' : 'text-muted' }}"></i>
                                <span>{{ $isFavorite ? 'Dans mes favoris' : 'Ajouter aux favoris' }}</span>
                            </button>
                        </form>

                        @can('update', $document)
                            <a href="{{ route('documents.edit', $document) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-hairline hover:border-ink/25 bg-white hover:bg-paper text-[13.5px] font-medium text-ink transition-colors">
                                <i data-lucide="pencil" stroke-width="1.6" class="w-4 h-4 text-muted"></i>
                                <span>Modifier</span>
                            </a>
                        @endcan

                        @can('delete', $document)
                            <x-confirm-modal
                                :id="'modal-show-delete-document-'.$document->id"
                                title="Supprimer ce document"
                                :description="'Voulez-vous vraiment supprimer « '.$document->title.' » ? Le fichier PDF et la couverture associés seront supprimés.'"
                                :action="route('documents.destroy', $document)"
                                method="DELETE"
                                trigger-label="Supprimer"
                                trigger-icon="trash-2"
                                trigger-class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-rose-200 hover:bg-rose-50 text-[13.5px] font-medium text-rose-700 transition-colors"
                                confirm-label="Supprimer définitivement"
                                tone="danger"
                            />
                        @endcan
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Section Avis -->
    <section class="mt-8 bg-white rounded-xl border border-hairline p-6 sm:p-8">
        <h2 class="font-editorial text-[24px] font-normal text-ink">
            Avis des lecteurs <span class="text-muted text-[18px] tabular-nums">({{ $document->reviews_count }})</span>
        </h2>

        @can('review', $document)
            <form method="POST" action="{{ route('reviews.store', $document) }}" class="mt-5 p-5 rounded-xl bg-paper border border-hairline space-y-4">
                @csrf
                <div
                    x-data="{ rating: {{ $initialRating }}, hover: 0 }"
                    data-star-picker
                    class="flex flex-wrap items-center gap-3"
                >
                    <span class="text-[13.5px] font-medium text-ink">Votre note :</span>
                    <input type="hidden" name="rating" x-model="rating" value="{{ $initialRating }}">
                    <div class="inline-flex items-center gap-1" @mouseleave="hover = 0" role="radiogroup" aria-label="Note de 1 à 5 étoiles">
                        @for ($star = 1; $star <= 5; $star++)
                            <button
                                type="button"
                                @click="rating = {{ $star }}"
                                @mouseenter="hover = {{ $star }}"
                                aria-label="Noter {{ $star }} sur 5"
                                :aria-checked="rating === {{ $star }} ? 'true' : 'false'"
                                role="radio"
                                class="p-1 rounded-lg focus:outline-none focus:ring-2 focus:ring-editorial/30 transition-transform hover:scale-110 cursor-pointer"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    class="w-6 h-6 transition-colors"
                                    :class="(hover || rating) >= {{ $star }} ? 'text-star fill-star' : 'text-muted/35 fill-transparent'"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <span class="text-xs font-medium text-star bg-white border border-hairline px-2.5 py-0.5 rounded-md tabular-nums" x-text="rating + ' / 5'">{{ $initialRating }} / 5</span>
                </div>

                <textarea
                    name="comment"
                    rows="3"
                    placeholder="Partagez votre avis sur ce document…"
                    class="w-full rounded-lg border border-hairline bg-white px-3.5 py-2.5 text-[14px] text-ink placeholder:text-muted/60 focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5"
                >{{ old('comment', $userReview?->comment) }}</textarea>

                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13.5px] font-medium transition-colors">
                    <i data-lucide="send" stroke-width="1.6" class="w-4 h-4"></i>
                    <span>{{ $userReview ? 'Mettre à jour mon avis' : 'Publier mon avis' }}</span>
                </button>
            </form>
        @endcan

        <div class="mt-6 space-y-5">
            @forelse ($document->reviews as $review)
                <div class="border-b border-hairline pb-5 last:border-b-0 last:pb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-paper border border-hairline text-editorial text-xs font-semibold flex items-center justify-center shrink-0">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($review->user->name ?: $review->user->username, 0, 2)) }}
                            </div>
                            <div>
                                <span class="font-medium text-ink">{{ $review->user->name }}</span>
                                <span class="text-xs text-muted ml-1.5">{{ $review->created_at?->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                                @for ($s = 1; $s <= 5; $s++)
                                    <i data-lucide="star" stroke-width="1.6" class="w-3.5 h-3.5 {{ $s <= $review->rating ? 'text-star fill-star' : 'text-muted/35' }}"></i>
                                @endfor
                            </span>
                            <span class="text-xs font-medium text-ink tabular-nums">{{ $review->rating }} / 5</span>
                        </div>
                    </div>
                    @if ($review->comment)
                        <p class="mt-2.5 text-[14px] text-muted leading-relaxed">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-[14px] text-muted">Aucun avis publié pour le moment.</p>
            @endforelse
        </div>
    </section>
@endsection
