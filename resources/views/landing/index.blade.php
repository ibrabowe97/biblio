<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BiblioHub — Bibliothèque numérique ouverte</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{ mobileMenuOpen: false, publishModalOpen: false, licensesModalOpen: false, openFaq: null }"
    @keydown.escape.window="publishModalOpen = false; licensesModalOpen = false; mobileMenuOpen = false"
    class="bg-paper text-ink font-sans antialiased selection:bg-editorial/10 selection:text-editorial overflow-x-hidden"
>
    @php
        $queryWithoutDomain = array_filter([
            'q' => $filters['q'] ?? null,
            'publisher' => $filters['publisher'] ?? null,
            'year' => $filters['year'] ?? null,
        ], fn ($value): bool => $value !== null && $value !== '');

        $activeCatalogParams = array_filter([
            'q' => $filters['q'] ?? null,
            'domain' => $filters['domain'] ?? null,
            'publisher' => $filters['publisher'] ?? null,
            'year' => $filters['year'] ?? null,
        ], fn ($value): bool => $value !== null && $value !== '');

        $editorialSelectClass = 'w-full px-3 py-2 text-[13px] bg-white border border-hairline rounded-lg text-ink focus:outline-none focus:border-editorial/60 cursor-pointer';
    @endphp

    <!-- ==================== 1. EN-TÊTE STICKY ÉPURÉ (68px) ==================== -->
    <header class="sticky top-0 z-40 h-[68px] bg-paper/90 backdrop-blur-md border-b border-hairline">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-full flex items-center justify-between gap-6">
            <!-- Logotype -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-ink hover:opacity-85 transition-opacity shrink-0">
                <i data-lucide="book-open" stroke-width="1.6" class="w-5 h-5 text-editorial"></i>
                <span class="font-editorial font-semibold text-[21px] tracking-[-0.01em] leading-none">BiblioHub</span>
            </a>

            <!-- Navigation centrale -->
            <nav class="hidden md:flex items-center gap-8 text-[14px] text-muted" aria-label="Navigation principale">
                <a href="#catalogue" class="hover:text-ink transition-colors">Catalogue</a>
                <a href="#fonctionnalites" class="hover:text-ink transition-colors">Fonctionnalités</a>
                <a href="#comment-ca-marche" class="hover:text-ink transition-colors">Comment ça marche</a>
                <a href="#faq" class="hover:text-ink transition-colors">FAQ</a>
            </nav>

            <!-- Actions droite -->
            <div class="hidden md:flex items-center gap-5 shrink-0">
                @auth
                    <a href="{{ route('catalog.index') }}" class="text-[14px] font-medium text-muted hover:text-ink transition-colors">
                        Catalogue complet
                    </a>
                    @if (auth()->user()->isAdmin() && auth()->user()->isActive())
                        <a href="{{ route('admin.dashboard') }}" class="text-[14px] font-medium text-muted hover:text-ink transition-colors">
                            Administration
                        </a>
                    @endif
                    <a href="{{ route('profile.show') }}" class="px-4 py-2 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors">
                        Mon espace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-[14px] font-medium text-muted hover:text-ink transition-colors">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors">
                        Créer un compte
                    </a>
                @endauth
            </div>

            <!-- Bouton menu mobile -->
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                class="md:hidden p-2 -mr-2 text-ink hover:text-editorial transition-colors"
                aria-label="Menu"
            >
                <i data-lucide="menu" stroke-width="1.6" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Menu mobile -->
        <div
            x-show="mobileMenuOpen"
            x-transition.opacity
            class="md:hidden bg-white border-b border-hairline px-5 py-5 space-y-4 shadow-sm"
            style="display: none;"
        >
            <div class="flex flex-col space-y-2.5 text-[15px] text-muted">
                <a href="#catalogue" @click="mobileMenuOpen = false" class="py-1 hover:text-ink">Catalogue</a>
                <a href="#fonctionnalites" @click="mobileMenuOpen = false" class="py-1 hover:text-ink">Fonctionnalités</a>
                <a href="#comment-ca-marche" @click="mobileMenuOpen = false" class="py-1 hover:text-ink">Comment ça marche</a>
                <a href="#faq" @click="mobileMenuOpen = false" class="py-1 hover:text-ink">FAQ</a>
            </div>
            <div class="pt-4 border-t border-hairline flex items-center gap-3">
                @auth
                    <a href="{{ route('catalog.index') }}" class="flex-1 text-center py-2.5 rounded-lg border border-hairline text-[14px] font-medium text-ink">
                        Catalogue complet
                    </a>
                    <a href="{{ route('profile.show') }}" class="flex-1 text-center py-2.5 rounded-lg bg-ink text-white text-[14px] font-medium">
                        Mon espace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-lg border border-hairline text-[14px] font-medium text-ink">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-lg bg-ink text-white text-[14px] font-medium">
                        Créer un compte
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if (session()->hasAny(['status', 'warning', 'error', 'info']))
        <div class="max-w-6xl mx-auto px-5 sm:px-8 pt-6">
            <x-flash-messages />
        </div>
    @endif

    <!-- ==================== 2. SECTION HERO CENTRÉE & VITRINE ÉDITORIALE ==================== -->
    <section class="pt-16 pb-20 sm:pt-24 sm:pb-24">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <!-- Sur-titre discret -->
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted mb-6">
                    Bibliothèque numérique ouverte · Licences libres
                </p>

                <!-- Grand titre serif -->
                <h1 class="font-editorial text-[38px] sm:text-[54px] lg:text-[60px] font-normal text-ink leading-[1.08] tracking-[-0.02em]">
                    Le savoir libre, pensé pour être lu <span class="italic text-editorial">simplement.</span>
                </h1>

                <!-- Sous-titre sobre -->
                <p class="mt-6 text-[16px] sm:text-[18px] text-muted leading-relaxed max-w-2xl mx-auto font-normal">
                    Consultez des ouvrages et documents vérifiés sous licences ouvertes, profitez d'une lecture PDF fluide avec reprise automatique à la page et partagez vos propres ressources avec la communauté.
                </p>

                <!-- Barre de recherche standard intégrée au Hero -->
                <form method="GET" action="{{ route('home') }}#catalogue" class="mt-9 max-w-2xl mx-auto">
                    @if (! empty($filters['domain']))
                        <input type="hidden" name="domain" value="{{ $filters['domain'] }}">
                    @endif
                    @if (! empty($filters['publisher']))
                        <input type="hidden" name="publisher" value="{{ $filters['publisher'] }}">
                    @endif
                    @if (! empty($filters['year']))
                        <input type="hidden" name="year" value="{{ $filters['year'] }}">
                    @endif

                    <div class="flex items-center bg-white border border-hairline rounded-xl p-1.5 shadow-[0_2px_10px_rgba(17,24,39,0.04)] focus-within:border-editorial/50 focus-within:ring-4 focus-within:ring-editorial/5 transition-all">
                        <div class="pl-3.5 pr-2 text-muted/70 flex items-center" aria-hidden="true">
                            <i data-lucide="search" stroke-width="1.6" class="w-4 h-4"></i>
                        </div>
                        <input
                            id="hero-search-input"
                            name="q"
                            type="text"
                            value="{{ $filters['q'] ?? '' }}"
                            placeholder="Rechercher un titre, un auteur, un domaine ou un établissement…"
                            aria-label="Rechercher un ouvrage"
                            class="w-full py-2.5 text-[14.5px] text-ink placeholder:text-muted/60 bg-transparent focus:outline-none"
                        >
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13.5px] font-medium transition-colors shrink-0">
                            Rechercher
                        </button>
                    </div>
                </form>

                <!-- Liens rapides discrets par domaine -->
                @if ($featuredDomains->isNotEmpty())
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-x-2 gap-y-1.5 text-[13px] text-muted">
                        @foreach ($featuredDomains->take(5) as $quickDomain)
                            @if (! $loop->first)
                                <span class="text-hairline" aria-hidden="true">·</span>
                            @endif
                            <a
                                href="{{ route('home', ['domain' => $quickDomain->slug]) }}#catalogue"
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

    <!-- ==================== 3. BANDEAU DE CHIFFRES CLÉS MINIMALISTE ==================== -->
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

    <!-- ==================== 4. SECTION CATALOGUE ==================== -->
    <section id="catalogue" class="py-20 sm:py-28">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <!-- En-tête section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2.5">Sélection ouverte</p>
                    <h2 class="font-editorial text-[32px] sm:text-[40px] text-ink leading-[1.15] tracking-[-0.015em]">
                        Explorer le catalogue
                    </h2>
                </div>
                <div class="flex items-center gap-4 text-[13.5px]">
                    <p id="catalog-count" class="text-muted">
                        {{ $catalogDocuments->count() }} ouvrage{{ $catalogDocuments->count() > 1 ? 's' : '' }} affiché{{ $catalogDocuments->count() > 1 ? 's' : '' }}
                        @if ($totalMatchingCount > $catalogDocuments->count())
                            sur {{ $totalMatchingCount }}
                        @endif
                    </p>
                    <a
                        href="{{ route('catalog.index', $activeCatalogParams) }}"
                        class="text-editorial hover:text-editorial-hover font-medium transition-colors"
                    >
                        Voir tout →
                    </a>
                </div>
            </div>

            <!-- Barre d'onglets domaines + filtres discrets -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 mb-10 border-b border-hairline">
                <!-- Onglets domaines -->
                <div id="domain-tabs" class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
                    @php
                        $isAllSelected = ($selectedFilters['domain'] ?? null) === null;
                    @endphp
                    <a
                        href="{{ route('home', $queryWithoutDomain) }}#catalogue"
                        class="px-3.5 py-1.5 rounded-lg text-[13.5px] whitespace-nowrap transition-colors {{ $isAllSelected ? 'bg-ink text-white font-medium' : 'text-muted hover:text-ink hover:bg-hairline/40' }}"
                    >
                        Tous
                    </a>

                    @foreach ($featuredDomains as $domain)
                        @php
                            $isSelected = (string) $domain->id === (string) ($selectedFilters['domain'] ?? '');
                        @endphp
                        <a
                            href="{{ route('home', [...$queryWithoutDomain, 'domain' => $domain->slug]) }}#catalogue"
                            class="px-3.5 py-1.5 rounded-lg text-[13.5px] whitespace-nowrap transition-colors {{ $isSelected ? 'bg-ink text-white font-medium' : 'text-muted hover:text-ink hover:bg-hairline/40' }}"
                        >
                            {{ $domain->name }}
                        </a>
                    @endforeach
                </div>

                <!-- Filtres discrets (Établissement/Éditeur & Année) via SmartSelect -->
                <form
                    method="GET"
                    action="{{ route('home') }}#catalogue"
                    class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0"
                >
                    @if (! empty($filters['q']))
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    @endif
                    @if (! empty($filters['domain']))
                        <input type="hidden" name="domain" value="{{ $filters['domain'] }}">
                    @endif

                    <div class="w-full sm:w-52">
                        <x-smart-select
                            name="publisher"
                            id="landing-filter-publisher"
                            :options="$publishers"
                            :selected="$selectedFilters['publisher'] ?? null"
                            placeholder="Tous les établissements"
                            empty-label="Tous les établissements"
                            :control-class="$editorialSelectClass"
                        />
                    </div>

                    <div class="w-full sm:w-40">
                        <x-smart-select
                            name="year"
                            id="landing-filter-year"
                            :options="$years->map(fn ($y) => ['id' => $y, 'label' => (string) $y])"
                            :selected="$selectedFilters['year'] ?? null"
                            placeholder="Toutes les années"
                            empty-label="Toutes les années"
                            :control-class="$editorialSelectClass"
                        />
                    </div>

                    <button
                        type="submit"
                        class="px-3.5 py-2 rounded-lg bg-ink hover:bg-editorial text-white text-[13px] font-medium transition-colors shrink-0"
                    >
                        Filtrer
                    </button>

                    @if ($hasActiveFilters)
                        <a
                            href="{{ route('home') }}#catalogue"
                            class="px-3 py-2 text-[13px] text-muted hover:text-ink transition-colors shrink-0"
                        >
                            Réinitialiser
                        </a>
                    @endif
                </form>
            </div>

            <!-- Grille 3 colonnes des ouvrages -->
            @if ($catalogDocuments->isEmpty())
                <div class="py-16 text-center bg-white border border-hairline rounded-xl">
                    <p class="font-editorial text-[20px] text-ink">Aucun ouvrage ne correspond à votre recherche.</p>
                    <p class="text-[14px] text-muted mt-1.5">Essayez un autre mot-clé ou réinitialisez les filtres.</p>
                    @if ($hasActiveFilters)
                        <a
                            href="{{ route('home') }}#catalogue"
                            class="mt-5 inline-block px-4 py-2 rounded-lg border border-hairline text-[13.5px] font-medium text-ink hover:bg-paper transition-colors"
                        >
                            Réinitialiser les filtres
                        </a>
                    @endif
                </div>
            @else
                <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-7 gap-y-10">
                    @foreach ($catalogDocuments as $document)
                        @php
                            $reviewsCount = (int) ($document->reviews_count ?? 0);
                            $averageRating = $reviewsCount > 0 ? number_format((float) ($document->reviews_avg_rating ?? 0), 1) : '—';
                            $isReading = in_array($document->id, $userReadingListIds, true);
                            $isFav = in_array($document->id, $userFavoriteIds, true);
                        @endphp
                        <article class="bg-white border border-hairline rounded-xl p-5 flex flex-col justify-between hover:border-ink/25 transition-colors">
                            <div>
                                <!-- Couverture -->
                                <a href="{{ route('documents.show', $document) }}" class="block max-w-[175px] mx-auto mb-6 focus:outline-none">
                                    <x-editorial-book-cover :document="$document" size="card" />
                                </a>

                                <!-- Métadonnées -->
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

                                <!-- Note étoilée discrète -->
                                <div class="mt-3 flex items-center gap-1.5 text-[13px]">
                                    <i data-lucide="star" stroke-width="1.6" class="w-3.5 h-3.5 {{ $reviewsCount > 0 ? 'text-star fill-star' : 'text-muted/40' }}"></i>
                                    <span class="font-medium text-ink tabular-nums">{{ $averageRating }}</span>
                                    <span class="text-muted">({{ $reviewsCount }} avis)</span>
                                </div>
                            </div>

                            <!-- Actions discrètes -->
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

                @if ($totalMatchingCount > $catalogDocuments->count())
                    <div class="mt-12 text-center">
                        <a
                            href="{{ route('catalog.index', $activeCatalogParams) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-hairline bg-white hover:border-ink/30 text-[13.5px] font-medium text-ink transition-colors"
                        >
                            Explorer les {{ $totalMatchingCount }} ouvrages du catalogue complet
                            <i data-lucide="arrow-right" stroke-width="1.6" class="w-4 h-4"></i>
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </section>

    <!-- ==================== 5. SECTION FONCTIONNALITÉS (GRILLE 3x2 AÉRÉE) ==================== -->
    <section id="fonctionnalites" class="py-20 sm:py-28 bg-white border-y border-hairline">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl mb-16">
                <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2.5">Confort de lecture</p>
                <h2 class="font-editorial text-[32px] sm:text-[40px] text-ink leading-[1.15] tracking-[-0.015em]">
                    Tout ce qu'il faut pour lire et partager
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12">
                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="book-open-text" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[16px] font-semibold text-ink">Lecteur PDF intégré</h3>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Lecture fluide directement dans le navigateur sans téléchargement obligatoire, avec reprise automatique à la dernière page.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="bookmark" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[16px] font-semibold text-ink">Liste de lecture &amp; favoris</h3>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Organisez vos ouvrages à consulter plus tard et conservez vos références essentielles à portée de main.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="sliders-horizontal" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[16px] font-semibold text-ink">Recherche multicritères</h3>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Filtrez instantanément par domaine, maison d'édition, établissement universitaire ou année de publication.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="star" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[16px] font-semibold text-ink">Notes &amp; avis vérifiés</h3>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Profitez des retours et évaluations de la communauté pour identifier rapidement les ressources les plus pertinentes.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="user-check" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[16px] font-semibold text-ink">Inscription sans friction</h3>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Uniquement votre nom complet, un identifiant et un mot de passe pour commencer à lire — aucune donnée sensible.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="share-2" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[16px] font-semibold text-ink">Partage sous licences libres</h3>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Publiez vos cours, mémoires, guides et ouvrages ouverts afin qu'ils bénéficient durablement à toute la communauté.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 6. SECTION « COMMENT ÇA FONCTIONNE » ==================== -->
    <section id="comment-ca-marche" class="py-20 sm:py-28">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl mb-16">
                <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2.5">Parcours simple</p>
                <h2 class="font-editorial text-[32px] sm:text-[40px] text-ink leading-[1.15] tracking-[-0.015em]">
                    Comment ça fonctionne
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-14">
                <div class="pt-6 border-t border-hairline">
                    <span class="font-editorial text-[44px] font-normal text-editorial/30 leading-none block mb-5">01</span>
                    <h3 class="text-[17px] font-semibold text-ink">Créez votre compte en 15 secondes</h3>
                    <p class="text-[14.5px] text-muted mt-2.5 leading-relaxed">
                        Renseignez simplement votre nom complet, un identifiant et un mot de passe. Vous accédez immédiatement à votre espace personnel.
                    </p>
                </div>

                <div class="pt-6 border-t border-hairline">
                    <span class="font-editorial text-[44px] font-normal text-editorial/30 leading-none block mb-5">02</span>
                    <h3 class="text-[17px] font-semibold text-ink">Lisez et organisez vos ouvrages</h3>
                    <p class="text-[14.5px] text-muted mt-2.5 leading-relaxed">
                        Ouvrez les documents dans le lecteur PDF intégré, retrouvez votre page exacte dans l'historique et enregistrez vos favoris.
                    </p>
                </div>

                <div class="pt-6 border-t border-hairline">
                    <span class="font-editorial text-[44px] font-normal text-editorial/30 leading-none block mb-5">03</span>
                    <h3 class="text-[17px] font-semibold text-ink">Publiez librement</h3>
                    <p class="text-[14.5px] text-muted mt-2.5 leading-relaxed">
                        Lorsque vous souhaitez partager un document, confirmez votre e-mail, acceptez les CGU et choisissez une licence libre reconnue.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 7. SECTION ÉDITORIALE CONTRASTÉE (#111827) ==================== -->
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
                    Chaque ouvrage publié sur BiblioHub est diffusé sous une licence ouverte reconnue —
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

                    <button
                        type="button"
                        @click="licensesModalOpen = true"
                        class="px-5 py-3 rounded-lg border border-white/25 hover:border-white/50 text-white text-[14px] font-medium transition-colors"
                    >
                        Consulter la charte
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 8. SECTION FAQ STANDARD ==================== -->
    <section id="faq" class="py-20 sm:py-28 bg-paper">
        <div class="max-w-3xl mx-auto px-5 sm:px-8">
            <div class="mb-12">
                <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2.5">Questions fréquentes</p>
                <h2 class="font-editorial text-[32px] sm:text-[38px] text-ink leading-[1.15] tracking-[-0.015em]">
                    Tout savoir sur BiblioHub
                </h2>
            </div>

            <div id="faq-list" class="border-t border-hairline divide-y divide-hairline">
                @foreach ($faqItems as $idx => $item)
                    <div class="py-5">
                        <button
                            type="button"
                            @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                            :aria-expanded="openFaq === {{ $idx }} ? 'true' : 'false'"
                            aria-controls="faq-body-{{ $idx }}"
                            class="w-full text-left flex items-center justify-between gap-6 group"
                        >
                            <span class="text-[15.5px] font-medium text-ink group-hover:text-editorial transition-colors">
                                {{ $item['q'] }}
                            </span>
                            <span
                                class="text-[20px] font-light text-muted leading-none shrink-0"
                                x-text="openFaq === {{ $idx }} ? '−' : '+'"
                                aria-hidden="true"
                            >+</span>
                        </button>
                        <div
                            id="faq-body-{{ $idx }}"
                            x-show="openFaq === {{ $idx }}"
                            x-transition.opacity
                            class="pt-3 pr-8 text-[14.5px] text-muted leading-relaxed"
                            style="display: none;"
                        >
                            {{ $item['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==================== 9. PIED DE PAGE STANDARD 4 COLONNES ==================== -->
    <footer class="bg-white border-t border-hairline py-16">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-hairline">
                <!-- Colonne 1 : Marque -->
                <div class="space-y-3.5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-ink">
                        <i data-lucide="book-open" stroke-width="1.6" class="w-4 h-4 text-editorial"></i>
                        <span class="font-editorial font-semibold text-[19px]">BiblioHub</span>
                    </a>
                    <p class="text-[13.5px] text-muted leading-relaxed">
                        Une bibliothèque numérique ouverte dédiée à la lecture sereine et au partage durable des savoirs sous licences libres.
                    </p>
                </div>

                <!-- Colonne 2 : Explorer -->
                <div>
                    <h4 class="text-[12px] font-semibold uppercase tracking-[0.12em] text-ink mb-4">Explorer</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-muted">
                        <li>
                            <a href="{{ route('catalog.index') }}" class="hover:text-ink transition-colors">Catalogue complet</a>
                        </li>
                        @foreach ($featuredDomains->take(3) as $footerDomain)
                            <li>
                                <a href="{{ route('home', ['domain' => $footerDomain->slug]) }}#catalogue" class="hover:text-ink transition-colors">
                                    {{ $footerDomain->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Colonne 3 : Communauté -->
                <div>
                    <h4 class="text-[12px] font-semibold uppercase tracking-[0.12em] text-ink mb-4">Communauté</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-muted">
                        @auth
                            <li>
                                <a href="{{ route('profile.show') }}" class="hover:text-ink transition-colors">Mon espace personnel</a>
                            </li>
                            <li>
                                <a href="{{ route('documents.create') }}" class="hover:text-ink transition-colors">Publier un document</a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('register') }}" class="hover:text-ink transition-colors">Créer un compte</a>
                            </li>
                            <li>
                                <button type="button" @click="publishModalOpen = true" class="hover:text-ink transition-colors">
                                    Publier un document
                                </button>
                            </li>
                        @endauth
                        <li><a href="#comment-ca-marche" class="hover:text-ink transition-colors">Comment ça marche</a></li>
                        <li><a href="#faq" class="hover:text-ink transition-colors">Questions fréquentes</a></li>
                    </ul>
                </div>

                <!-- Colonne 4 : Légal -->
                <div>
                    <h4 class="text-[12px] font-semibold uppercase tracking-[0.12em] text-ink mb-4">Légal</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-muted">
                        <li>
                            <a href="{{ route('legal.cgu') }}" class="hover:text-ink transition-colors">Conditions générales (CGU)</a>
                        </li>
                        <li>
                            <a href="{{ route('legal.tos') }}" class="hover:text-ink transition-colors">Conditions d'utilisation</a>
                        </li>
                        <li>
                            <button type="button" @click="licensesModalOpen = true" class="hover:text-ink transition-colors">
                                Charte des licences libres
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12.5px] text-muted">
                <p>© {{ now()->year }} BiblioHub. Tous droits réservés sur la plateforme ; ouvrages soumis à leurs licences libres respectives.</p>
                <p>Accès libre · Sans publicité</p>
            </div>
        </div>
    </footer>

    <!-- ==================== MODALE : PUBLIER UN DOCUMENT (VISITEURS) ==================== -->
    @guest
        <div
            x-show="publishModalOpen"
            x-transition.opacity
            @click.self="publishModalOpen = false"
            role="dialog"
            aria-modal="true"
            aria-labelledby="publish-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-xs"
            style="display: none;"
        >
            <div class="bg-white rounded-xl border border-hairline shadow-2xl w-full max-w-lg overflow-hidden modal-anim">
                <div class="px-6 py-5 border-b border-hairline flex items-center justify-between">
                    <h3 id="publish-modal-title" class="font-editorial text-[22px] text-ink">Publier un document</h3>
                    <button type="button" @click="publishModalOpen = false" class="p-1.5 text-muted hover:text-ink" aria-label="Fermer">
                        <i data-lucide="x" stroke-width="1.6" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-5">
                    <p class="text-[14px] text-muted leading-relaxed">
                        Partagez vos cours, mémoires, guides ou ouvrages littéraires avec tous les lecteurs. Pour garantir la fiabilité du catalogue, le dépôt suit quatre étapes simples :
                    </p>
                    <ol class="space-y-3.5 text-[13.5px]">
                        <li class="flex items-start gap-3">
                            <span class="font-editorial text-editorial font-semibold">1.</span>
                            <div>
                                <p class="font-medium text-ink">Disposer d'un compte connecté</p>
                                <p class="text-muted text-[13px]">Connectez-vous ou créez votre compte lecteur en quelques secondes.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-editorial text-editorial font-semibold">2.</span>
                            <div>
                                <p class="font-medium text-ink">Vérifier votre adresse e-mail</p>
                                <p class="text-muted text-[13px]">Une confirmation unique par e-mail est demandée avant votre première publication.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-editorial text-editorial font-semibold">3.</span>
                            <div>
                                <p class="font-medium text-ink">Accepter les CGU et Conditions d'utilisation</p>
                                <p class="text-muted text-[13px]">Vous vous engagez à respecter les droits d'auteur et la charte éditoriale.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-editorial text-editorial font-semibold">4.</span>
                            <div>
                                <p class="font-medium text-ink">Attester d'une licence libre</p>
                                <p class="text-muted text-[13px]">Choisissez la licence ouverte applicable (CC BY, CC BY-SA, CC0, MIT, GNU FDL ou Domaine Public).</p>
                            </div>
                        </li>
                    </ol>
                    <div class="pt-3 border-t border-hairline flex flex-col sm:flex-row gap-2.5">
                        <a
                            href="{{ route('register') }}"
                            class="flex-1 text-center py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13.5px] font-medium transition-colors"
                        >
                            Créer un compte pour publier
                        </a>
                        <a
                            href="{{ route('login') }}"
                            class="flex-1 text-center py-2.5 rounded-lg border border-hairline hover:bg-paper text-ink text-[13.5px] font-medium transition-colors"
                        >
                            J'ai déjà un compte
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    <!-- ==================== MODALE : CHARTE DES LICENCES LIBRES ==================== -->
    <div
        x-show="licensesModalOpen"
        x-transition.opacity
        @click.self="licensesModalOpen = false"
        role="dialog"
        aria-modal="true"
        aria-labelledby="licenses-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55 backdrop-blur-xs"
        style="display: none;"
    >
        <div class="bg-white rounded-xl border border-hairline shadow-2xl w-full max-w-xl max-h-[85vh] flex flex-col overflow-hidden modal-anim">
            <div class="px-6 py-5 border-b border-hairline flex items-center justify-between shrink-0">
                <h3 id="licenses-modal-title" class="font-editorial text-[22px] text-ink">Charte des licences libres</h3>
                <button type="button" @click="licensesModalOpen = false" class="p-1.5 text-muted hover:text-ink" aria-label="Fermer">
                    <i data-lucide="x" stroke-width="1.6" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-6 overflow-y-auto text-[14px] text-muted space-y-4 leading-relaxed">
                <p>
                    BiblioHub accueille exclusivement des documents placés sous une licence ouverte reconnue —
                    <strong class="text-ink">CC BY 4.0, CC BY-SA 4.0, CC0, MIT, GNU FDL</strong> ou relevant du
                    <strong class="text-ink">Domaine Public</strong>.
                </p>
                <p>
                    La licence applicable est affichée de façon visible sur chaque fiche d'ouvrage afin d'informer clairement les lecteurs de leurs droits d'utilisation et de partage.
                </p>

                @if ($licenses->isNotEmpty())
                    <div class="pt-2 space-y-2.5">
                        @foreach ($licenses as $license)
                            <div class="p-3.5 rounded-lg bg-paper border border-hairline">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-medium text-ink text-[13.5px]">{{ $license->name }}</span>
                                    <span class="px-2 py-0.5 rounded border border-hairline bg-white text-[11px] font-medium text-ink shrink-0">
                                        {{ $license->code }}
                                    </span>
                                </div>
                                @if ($license->description)
                                    <p class="text-[13px] text-muted mt-1">{{ $license->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="px-6 py-4 border-t border-hairline bg-paper flex items-center justify-between gap-3 shrink-0">
                <a href="{{ route('legal.cgu') }}" class="text-[13px] font-medium text-editorial hover:underline">
                    Lire les CGU complètes
                </a>
                <button type="button" @click="licensesModalOpen = false" class="px-4 py-2 rounded-lg bg-ink text-white text-[13px] font-medium">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</body>
</html>
