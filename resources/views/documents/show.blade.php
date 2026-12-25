@extends('layouts.app')

@section('title', $document->title.' — BiblioHub')
@section('page_title', $document->title)

@php
    $theme = \App\Support\BookCoverTheme::forDocument($document);
    $initialRating = (int) old('rating', $userReview?->rating ?? 5);
@endphp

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

    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Couverture style tranche de livre -->
            <div class="w-full md:w-60 shrink-0">
                @if ($document->cover_url)
                    <div class="aspect-[3/4] rounded-xl overflow-hidden book-spine bg-slate-900">
                        <img src="{{ $document->cover_url }}" alt="{{ $document->title }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="relative overflow-hidden rounded-xl bg-gradient-to-br {{ $theme['gradient'] }} book-spine text-white flex flex-col justify-between select-none h-72 w-full p-5">
                        <svg class="absolute inset-0 w-full h-full opacity-15 pointer-events-none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <pattern id="pat-doc-detail-{{ $document->id }}" width="24" height="24" patternUnits="userSpaceOnUse">
                                    <circle cx="2" cy="2" r="1.2" fill="white" />
                                </pattern>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#pat-doc-detail-{{ $document->id }})" />
                            <circle cx="95%" cy="15%" r="55" fill="{{ $theme['accent'] }}" opacity="0.25" />
                        </svg>

                        <div class="relative z-10 flex items-center justify-between gap-2">
                            <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-md bg-white/15 backdrop-blur-xs border border-white/15 truncate">
                                {{ $document->domain->name }}
                            </span>
                            <span class="text-[11px] font-bold text-white/80 tabular-nums shrink-0">{{ $document->published_year }}</span>
                        </div>

                        <div class="relative z-10 my-auto py-3">
                            <p class="font-bold text-xl leading-snug tracking-tight drop-shadow-xs">
                                {{ $document->title }}
                            </p>
                        </div>

                        <div class="relative z-10 pt-2.5 border-t border-white/15 flex items-center justify-between gap-2">
                            <span class="text-xs text-white/90 font-medium truncate">{{ $document->author }}</span>
                            @if ($document->publisher)
                                <span class="text-[11px] text-white/65 font-medium truncate max-w-[45%]">{{ $document->publisher->name }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="px-2.5 py-0.5 rounded-md border font-semibold {{ $theme['badge'] }}">{{ $document->domain->name }}</span>
                    @if ($document->license)
                        @if (filled($document->license->url))
                            <a
                                href="{{ $document->license->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-semibold hover:bg-emerald-100 transition-colors"
                            >
                                <i data-lucide="scale" class="w-3 h-3"></i>
                                <span>{{ $document->license->code }}</span>
                                <i data-lucide="external-link" class="w-3 h-3"></i>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-semibold">
                                <i data-lucide="scale" class="w-3 h-3"></i>
                                <span>{{ $document->license->code }}</span>
                            </span>
                        @endif
                    @endif
                    <span>{{ $document->published_year }}</span>
                    @if ($document->publisher)
                        <span>·</span>
                        <span>{{ $document->publisher->name }}</span>
                    @endif
                    <span>·</span>
                    <span>{{ $document->views_count }} vues</span>
                </div>

                <h1 class="mt-3 text-2xl font-bold text-slate-900 tracking-tight">{{ $document->title }}</h1>
                <p class="mt-1 text-sm text-slate-600">Par <span class="font-semibold text-slate-800">{{ $document->author }}</span></p>

                <div class="mt-3 flex items-center gap-2 text-sm">
                    <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                        @php $roundedAvg = (int) round((float) ($document->reviews_avg_rating ?? 0)); @endphp
                        @for ($s = 1; $s <= 5; $s++)
                            <i data-lucide="star" class="w-4 h-4 {{ $s <= $roundedAvg && $document->reviews_count > 0 ? 'fill-amber-400 text-amber-400' : 'text-slate-300' }}"></i>
                        @endfor
                    </span>
                    <span class="font-semibold text-slate-900">{{ $document->reviews_count > 0 ? number_format((float) ($document->reviews_avg_rating ?? 0), 1) : '—' }}</span>
                    <span class="text-slate-500">({{ $document->reviews_count }} avis)</span>
                </div>

                <p class="mt-5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $document->description }}</p>

                @if ($document->license)
                    <div class="mt-5 rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-600 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-800 flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                                <span>Licence libre : {{ $document->license->name }} ({{ $document->license->code }})</span>
                            </p>
                            @if (filled($document->license->description))
                                <p class="mt-1 text-slate-500 leading-relaxed">{{ $document->license->description }}</p>
                            @endif
                        </div>
                        @if (filled($document->license->url))
                            <a
                                href="{{ $document->license->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-700 font-semibold whitespace-nowrap shrink-0"
                            >
                                <span>Consulter la licence</span>
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('documents.read', $document) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-xs transition-colors"
                    >
                        <i data-lucide="book-open-check" class="w-4 h-4"></i>
                        <span>{{ $readingHistory ? 'Reprendre à la page '.$readingHistory->current_page : 'Lire le PDF' }}</span>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('reading-list.toggle', $document) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border transition-colors text-sm font-medium {{ $inReadingList ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'border-slate-200 hover:bg-slate-50 text-slate-700' }}">
                                <i data-lucide="bookmark" class="w-4 h-4 {{ $inReadingList ? 'fill-indigo-600 text-indigo-600' : '' }}"></i>
                                <span>{{ $inReadingList ? 'Dans ma liste' : 'Ajouter à ma liste de lecture' }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('favorites.toggle', $document) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border transition-colors text-sm font-medium {{ $isFavorite ? 'bg-rose-50 border-rose-200 text-rose-700' : 'border-slate-200 hover:bg-slate-50 text-slate-700' }}">
                                <i data-lucide="heart" class="w-4 h-4 {{ $isFavorite ? 'fill-rose-600 text-rose-600' : '' }}"></i>
                                <span>{{ $isFavorite ? 'Dans mes favoris' : 'Ajouter aux favoris' }}</span>
                            </button>
                        </form>

                        @can('update', $document)
                            <a href="{{ route('documents.edit', $document) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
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
                                trigger-class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-rose-200 hover:bg-rose-50 text-sm font-medium text-rose-600 transition-colors"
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
    <section class="mt-8 bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">Avis des lecteurs ({{ $document->reviews_count }})</h2>

        @can('review', $document)
            <form method="POST" action="{{ route('reviews.store', $document) }}" class="mt-4 p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
                @csrf
                <div
                    x-data="{ rating: {{ $initialRating }}, hover: 0 }"
                    data-star-picker
                    class="flex flex-wrap items-center gap-3"
                >
                    <span class="text-sm font-semibold text-slate-700">Votre note :</span>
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
                                class="p-1 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/40 transition-transform hover:scale-110 cursor-pointer"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    class="w-6 h-6 transition-colors"
                                    :class="(hover || rating) >= {{ $star }} ? 'text-amber-400 fill-amber-400' : 'text-slate-300 fill-transparent'"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <span class="text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200/70 px-2.5 py-0.5 rounded-full tabular-nums" x-text="rating + ' / 5'">{{ $initialRating }} / 5</span>
                </div>

                <textarea
                    name="comment"
                    rows="3"
                    placeholder="Partagez votre avis sur ce document..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >{{ old('comment', $userReview?->comment) }}</textarea>

                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-xs transition-colors">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>{{ $userReview ? 'Mettre à jour mon avis' : 'Publier mon avis' }}</span>
                </button>
            </form>
        @endcan

        <div class="mt-6 space-y-4">
            @forelse ($document->reviews as $review)
                <div class="border-b border-slate-100 pb-4 last:border-b-0 last:pb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold flex items-center justify-center shrink-0">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($review->user->name ?: $review->user->username, 0, 2)) }}
                            </div>
                            <div>
                                <span class="font-semibold text-slate-900">{{ $review->user->name }}</span>
                                <span class="text-xs text-slate-400 ml-1.5">{{ $review->created_at?->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                                @for ($s = 1; $s <= 5; $s++)
                                    <i data-lucide="star" class="w-3.5 h-3.5 {{ $s <= $review->rating ? 'text-amber-400 fill-amber-400' : 'text-slate-300' }}"></i>
                                @endfor
                            </span>
                            <span class="text-xs font-semibold text-amber-700 tabular-nums">{{ $review->rating }} / 5</span>
                        </div>
                    </div>
                    @if ($review->comment)
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucun avis publié pour le moment.</p>
            @endforelse
        </div>
    </section>
@endsection
