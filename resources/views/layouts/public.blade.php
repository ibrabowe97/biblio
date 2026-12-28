<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $brand->name().' — '.$brand->tagline())</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    x-data="{ mobileMenuOpen: false, publishModalOpen: false }"
    @keydown.escape.window="publishModalOpen = false; mobileMenuOpen = false"
    class="bg-paper text-ink font-sans antialiased selection:bg-editorial/10 selection:text-editorial overflow-x-hidden min-h-screen flex flex-col"
>
    <x-public-navbar
        :unread-count="$unreadNotificationsCount ?? 0"
        :notifications="$recentNotifications ?? collect()"
    />

    @if (session()->hasAny(['status', 'warning', 'error', 'info']))
        <div class="max-w-6xl mx-auto w-full px-5 sm:px-8 pt-6">
            <x-flash-messages />
        </div>
    @endif

    <!-- ==================== CONTENU PRINCIPAL ==================== -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- ==================== PIED DE PAGE STANDARD 4 COLONNES ==================== -->
    <footer class="bg-white border-t border-hairline py-16">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-hairline">
                <!-- Colonne 1 : Marque -->
                <div class="space-y-3.5">
                    <x-brand-logo variant="editorial-footer" />
                    <p class="text-[13.5px] text-muted leading-relaxed">
                        Une bibliothèque numérique ouverte dédiée à la lecture sereine et au partage durable des savoirs sous licences libres.
                    </p>
                </div>

                <!-- Colonne 2 : Explorer -->
                <div>
                    <h4 class="text-[12px] font-semibold uppercase tracking-[0.12em] text-ink mb-4">Explorer</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-muted">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-ink transition-colors">Accueil</a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index') }}" class="hover:text-ink transition-colors">Catalogue complet</a>
                        </li>
                        @foreach (($footerDomains ?? collect()) as $footerDomain)
                            <li>
                                <a href="{{ route('catalog.index', ['domain' => $footerDomain->slug]) }}" class="hover:text-ink transition-colors">
                                    {{ $footerDomain->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Colonne 3 : Plateforme & Communauté -->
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
                        <li><a href="{{ route('pages.features') }}" class="hover:text-ink transition-colors">Fonctionnalités</a></li>
                        <li><a href="{{ route('pages.how-it-works') }}" class="hover:text-ink transition-colors">Comment ça marche</a></li>
                        <li><a href="{{ route('pages.faq') }}" class="hover:text-ink transition-colors">Questions fréquentes</a></li>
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
                            <a href="{{ route('pages.licenses') }}" class="hover:text-ink transition-colors">Charte des licences libres</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12.5px] text-muted">
                <p>© {{ now()->year }} {{ $brand->name() }}. Tous droits réservés sur la plateforme ; ouvrages soumis à leurs licences libres respectives.</p>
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

    @stack('scripts')
</body>
</html>
