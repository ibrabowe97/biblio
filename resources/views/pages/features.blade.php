@extends('layouts.public')

@section('title', 'Fonctionnalités — '.$brand->name())

@section('content')
    <section class="pt-16 pb-14 sm:pt-24 sm:pb-16 border-b border-hairline bg-paper">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl">
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted mb-4">Confort de lecture</p>
                <h1 class="font-editorial text-[36px] sm:text-[48px] font-normal text-ink leading-[1.1] tracking-[-0.02em]">
                    Tout ce qu'il faut pour lire et <span class="italic text-editorial">partager.</span>
                </h1>
                <p class="mt-5 text-[16px] sm:text-[17px] text-muted leading-relaxed">
                    {{ $brand->name() }} réunit un lecteur PDF pensé pour la concentration, des outils d'organisation personnels et une diffusion respectueuse des licences libres.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white border-b border-hairline">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12">
                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="book-open-text" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-[16px] font-semibold text-ink">Lecteur PDF intégré</h2>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Lecture fluide directement dans le navigateur sans téléchargement obligatoire, avec thèmes Clair, Sépia et Sombre, zoom et reprise automatique à la dernière page.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="bookmark" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-[16px] font-semibold text-ink">Liste de lecture &amp; favoris</h2>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Organisez vos ouvrages à consulter plus tard, conservez vos références essentielles à portée de main et retrouvez votre progression exacte dans votre historique.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="sliders-horizontal" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-[16px] font-semibold text-ink">Recherche multicritères</h2>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Filtrez instantanément par domaine, maison d'édition, établissement universitaire, licence libre ou année de publication.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="star" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-[16px] font-semibold text-ink">Notes &amp; avis vérifiés</h2>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Profitez des retours et évaluations de la communauté pour identifier rapidement les ressources les plus pertinentes.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="user-check" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-[16px] font-semibold text-ink">Inscription sans friction</h2>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Uniquement votre nom complet, un identifiant et un mot de passe pour commencer à lire — aucune donnée sensible demandée.
                    </p>
                </div>

                <div>
                    <div class="w-10 h-10 rounded-lg border border-hairline bg-paper flex items-center justify-center text-editorial mb-5">
                        <i data-lucide="share-2" stroke-width="1.6" class="w-5 h-5"></i>
                    </div>
                    <h2 class="text-[16px] font-semibold text-ink">Partage sous licences libres</h2>
                    <p class="text-[14.5px] text-muted mt-2 leading-relaxed">
                        Publiez vos cours, mémoires, guides et ouvrages ouverts afin qu'ils bénéficient durablement à toute la communauté après vérification éditoriale.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-paper">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <h2 class="font-editorial text-[26px] sm:text-[32px] text-ink leading-snug">
                    Prêt à explorer la bibliothèque ?
                </h2>
                <p class="text-[14.5px] text-muted mt-1.5">
                    Parcourez les ouvrages en accès libre ou découvrez comment publier votre premier document.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[14px] font-medium transition-colors">
                    Explorer le catalogue
                </a>
                <a href="{{ route('pages.how-it-works') }}" class="px-5 py-2.5 rounded-lg border border-hairline bg-white hover:border-ink/30 text-ink text-[14px] font-medium transition-colors">
                    Comment ça marche
                </a>
            </div>
        </div>
    </section>
@endsection
