@extends('layouts.public')

@section('title', $brand->name().' — '.$brand->tagline())

@section('content')
    <!-- ==================== 1. SECTION HERO CENTRÉE & VITRINE ÉDITORIALE ==================== -->
    <section class="pt-16 pb-20 sm:pt-24 sm:pb-24">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted mb-6">
                    {{ $brand->tagline() }} · Licences libres
                </p>

                <h1 class="font-editorial text-[38px] sm:text-[54px] lg:text-[60px] font-normal text-ink leading-[1.08] tracking-[-0.02em]">
                    Le savoir libre, pensé pour être lu <span class="italic text-editorial">simplement.</span>
                </h1>

                <p class="mt-6 text-[16px] sm:text-[18px] text-muted leading-relaxed max-w-2xl mx-auto font-normal">
                    Consultez des ouvrages et documents vérifiés sous licences ouvertes, profitez d'une lecture PDF fluide avec reprise automatique à la page et partagez vos propres ressources avec la communauté.
                </p>

                <!-- Barre de recherche redirigeant vers la page dédiée du catalogue -->
                <form method="GET" action="{{ route('catalog.index') }}" class="mt-9 max-w-2xl mx-auto">
                    <div class="flex items-center bg-white border border-hairline rounded-xl p-1.5 shadow-[0_2px_10px_rgba(17,24,39,0.04)] focus-within:border-editorial/50 focus-within:ring-4 focus-within:ring-editorial/5 transition-all">
                        <div class="pl-3.5 pr-2 text-muted/70 flex items-center" aria-hidden="true">
                            <i data-lucide="search" stroke-width="1.6" class="w-4 h-4"></i>
                        </div>
                        <input
                            id="hero-search-input"
                            name="q"
                            type="text"
                            placeholder="Rechercher un titre, un auteur, un domaine ou un établissement…"
                            aria-label="Rechercher un ouvrage dans le catalogue"
                            class="w-full py-2.5 text-[14.5px] text-ink placeholder:text-muted/60 bg-transparent focus:outline-none"
                        >
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13.5px] font-medium transition-colors shrink-0">
                            Rechercher
                        </button>
                    </div>
                </form>

                <!-- Liens rapides discrets par domaine vers le catalogue dédié -->
                @if ($featuredDomains->isNotEmpty())
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-x-2 gap-y-1.5 text-[13px] text-muted">
                        @foreach ($featuredDomains as $quickDomain)
                            @if (! $loop->first)
                                <span class="text-hairline" aria-hidden="true">·</span>
                            @endif
                            <a
                                href="{{ route('catalog.index', ['domain' => $quickDomain->slug]) }}"
                                class="hover:text-editorial transition-colors"
                            >
                                {{ $quickDomain->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Vitrine éditoriale sobre : jusqu'à 5 couvertures réalistes -->
            @if ($heroDocuments->isNotEmpty())
                <div class="mt-16 sm:mt-20">
                    <div id="hero-books-shelf" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5 sm:gap-7 items-end max-w-5xl mx-auto">
                        @foreach ($heroDocuments as $heroDocument)
                            <a
                                href="{{ route('documents.show', $heroDocument) }}"
                                class="text-left group focus:outline-none {{ $loop->index === 4 ? 'hidden lg:block' : '' }}"
                                title="Consulter {{ $heroDocument->title }}"
                            >
                                <x-editorial-book-cover :document="$heroDocument" size="hero" />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== 2. BANDEAU DE CHIFFRES CLÉS MINIMALISTE ==================== -->
    <section class="border-y border-hairline bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x lg:divide-hairline">
                <div class="lg:pr-8">
                    <p class="font-editorial text-[30px] sm:text-[34px] text-ink leading-none tabular-nums">
                        {{ number_format($stats['approved_documents'], 0, ',', ' ') }}
                    </p>
                    <p class="text-[13px] text-muted mt-2">
                        Document{{ $stats['approved_documents'] > 1 ? 's' : '' }} vérifié{{ $stats['approved_documents'] > 1 ? 's' : '' }}
                    </p>
                </div>
                <div class="lg:px-8">
                    <p class="font-editorial text-[30px] sm:text-[34px] text-ink leading-none tabular-nums">
                        {{ number_format($stats['active_domains'], 0, ',', ' ') }}
                    </p>
                    <p class="text-[13px] text-muted mt-2">
                        Domaine{{ $stats['active_domains'] > 1 ? 's' : '' }} d'étude
                    </p>
                </div>
                <div class="lg:px-8">
                    <p class="font-editorial text-[30px] sm:text-[34px] text-ink leading-none">100 %</p>
                    <p class="text-[13px] text-muted mt-2">Licences libres</p>
                </div>
                <div class="lg:pl-8">
                    <p class="font-editorial text-[30px] sm:text-[34px] text-ink leading-none">Gratuit</p>
                    <p class="text-[13px] text-muted mt-2">Accès ouvert sans publicité</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 3. APERÇU SÉLECTION OUVERTE ==================== -->
    <section class="py-20 sm:py-28">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2.5">Sélection ouverte</p>
                    <h2 class="font-editorial text-[32px] sm:text-[40px] text-ink leading-[1.15] tracking-[-0.015em]">
                        Derniers ouvrages publiés
                    </h2>
                </div>
                <a
                    href="{{ route('catalog.index') }}"
                    class="inline-flex items-center gap-1.5 text-[14px] font-medium text-editorial hover:text-editorial-hover transition-colors"
                >
                    Explorer tout le catalogue
                    <i data-lucide="arrow-right" stroke-width="1.6" class="w-4 h-4"></i>
                </a>
            </div>

            @if ($featuredDocuments->isEmpty())
                <div class="py-16 text-center bg-white border border-hairline rounded-xl">
                    <p class="font-editorial text-[20px] text-ink">Aucun ouvrage publié pour le moment.</p>
                    <p class="text-[14px] text-muted mt-1.5">Revenez bientôt ou contribuez en partageant un document sous licence libre.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-7 gap-y-10">
                    @foreach ($featuredDocuments as $document)
                        @php
                            $reviewsCount = (int) ($document->reviews_count ?? 0);
                            $averageRating = $reviewsCount > 0 ? number_format((float) ($document->reviews_avg_rating ?? 0), 1) : '—';
                            $isReading = in_array($document->id, $userReadingListIds, true);
                            $isFav = in_array($document->id, $userFavoriteIds, true);
                        @endphp
                        <article class="bg-white border border-hairline rounded-xl p-5 flex flex-col justify-between hover:border-ink/25 transition-colors">
                            <div>
                                <a href="{{ route('documents.show', $document) }}" class="block max-w-[175px] mx-auto mb-6 focus:outline-none">
                                    <x-editorial-book-cover :document="$document" size="card" />
                                </a>

                                <div class="flex items-center justify-between gap-2 text-[12px] text-muted mb-2">
                                    <span class="truncate">{{ $document->domain?->name ?? 'Document' }} · {{ $document->published_year }}</span>
                                    @if ($document->license)
                                        <span class="px-2 py-0.5 rounded border border-hairline bg-paper text-[11px] font-medium text-ink shrink-0">
                                            {{ $document->license->code }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="font-editorial text-[20px] text-ink leading-snug hover:text-editorial transition-colors">
                                    <a href="{{ route('documents.show', $document) }}" class="focus:outline-none">
                                        {{ $document->title }}
                                    </a>
                                </h3>

                                <p class="text-[13.5px] text-muted mt-1.5">
                                    {{ $document->author }}
                                    @if ($document->publisher)
                                        · <span class="text-muted/80">{{ $document->publisher->name }}</span>
                                    @endif
                                </p>

                                <div class="mt-3 flex items-center gap-1.5 text-[13px]">
                                    <i data-lucide="star" stroke-width="1.6" class="w-3.5 h-3.5 {{ $reviewsCount > 0 ? 'text-star fill-star' : 'text-muted/40' }}"></i>
                                    <span class="font-medium text-ink tabular-nums">{{ $averageRating }}</span>
                                    <span class="text-muted">({{ $reviewsCount }} avis)</span>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-t border-hairline flex items-center justify-between gap-2">
                                <a
                                    href="{{ route('documents.read', $document) }}"
                                    class="flex-1 text-center py-2 px-3 rounded-lg bg-paper hover:bg-editorial hover:text-white border border-hairline hover:border-editorial text-ink text-[13px] font-medium transition-colors"
                                >
                                    Lire l'ouvrage
                                </a>

                                @auth
                                    <form method="POST" action="{{ route('reading-list.toggle', $document) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            title="{{ $isReading ? 'Retirer de la liste de lecture' : 'Ajouter à la liste de lecture' }}"
                                            aria-label="{{ $isReading ? 'Retirer de la liste de lecture' : 'Ajouter à la liste de lecture' }}"
                                            class="p-2 rounded-lg border transition-colors {{ $isReading ? 'border-editorial/40 bg-editorial/5 text-editorial' : 'border-hairline text-muted hover:text-ink' }}"
                                        >
                                            <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4 {{ $isReading ? 'fill-editorial' : '' }}"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('favorites.toggle', $document) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            title="{{ $isFav ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                            aria-label="{{ $isFav ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                            class="p-2 rounded-lg border transition-colors {{ $isFav ? 'border-editorial/40 bg-editorial/5 text-editorial' : 'border-hairline text-muted hover:text-ink' }}"
                                        >
                                            <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4 {{ $isFav ? 'fill-editorial' : '' }}"></i>
                                        </button>
                                    </form>
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        title="Connectez-vous pour ajouter à la liste de lecture"
                                        aria-label="Ajouter à la liste de lecture"
                                        class="p-2 rounded-lg border border-hairline text-muted hover:text-ink transition-colors"
                                    >
                                        <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4"></i>
                                    </a>

                                    <a
                                        href="{{ route('login') }}"
                                        title="Connectez-vous pour ajouter aux favoris"
                                        aria-label="Ajouter aux favoris"
                                        class="p-2 rounded-lg border border-hairline text-muted hover:text-ink transition-colors"
                                    >
                                        <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4"></i>
                                    </a>
                                @endauth
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== 4. SECTION ÉDITORIALE CONTRASTÉE (#111827) ==================== -->
    <section class="bg-ink text-white py-20 sm:py-24">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-3xl">
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-white/50 mb-4">
                    Engagement éditorial
                </p>
                <h2 class="font-editorial text-[32px] sm:text-[44px] font-normal text-white leading-[1.12] tracking-[-0.015em]">
                    Un patrimoine documentaire libre, fiable et <span class="italic text-white/85">durable.</span>
                </h2>
                <p class="mt-5 text-[15.5px] sm:text-[16.5px] text-white/70 leading-relaxed max-w-2xl">
                    Chaque ouvrage publié sur {{ $brand->name() }} est diffusé sous une licence ouverte reconnue —
                    <span class="text-white/95">CC BY 4.0, CC BY-SA, CC0, MIT, GNU FDL</span> ou <span class="text-white/95">Domaine Public</span> —
                    et fait l'objet d'une vérification attentive avant sa mise en ligne afin de garantir la qualité du catalogue.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3.5">
                    @auth
                        <a
                            href="{{ route('documents.create') }}"
                            class="px-5 py-3 rounded-lg bg-white hover:bg-paper text-ink text-[14px] font-medium transition-colors"
                        >
                            Publier un document
                        </a>
                    @else
                        <button
                            type="button"
                            @click="publishModalOpen = true"
                            class="px-5 py-3 rounded-lg bg-white hover:bg-paper text-ink text-[14px] font-medium transition-colors"
                        >
                            Publier un document
                        </button>
                    @endauth

                    <a
                        href="{{ route('pages.licenses') }}"
                        class="px-5 py-3 rounded-lg border border-white/25 hover:border-white/50 text-white text-[14px] font-medium transition-colors"
                    >
                        Consulter la charte
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
