@extends('layouts.public')

@section('title', 'Comment ça marche — '.$brand->name())

@section('content')
    <section class="pt-16 pb-14 sm:pt-24 sm:pb-16 border-b border-hairline bg-paper">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl">
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted mb-4">Parcours simple</p>
                <h1 class="font-editorial text-[36px] sm:text-[48px] font-normal text-ink leading-[1.1] tracking-[-0.02em]">
                    Comment ça <span class="italic text-editorial">fonctionne.</span>
                </h1>
                <p class="mt-5 text-[16px] sm:text-[17px] text-muted leading-relaxed">
                    De la consultation libre au partage de vos propres ressources sous licence ouverte, chaque étape est conçue pour rester claire et sans friction.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white border-b border-hairline">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-14">
                <div class="pt-6 border-t border-hairline">
                    <span class="font-editorial text-[44px] font-normal text-editorial/30 leading-none block mb-5">01</span>
                    <h2 class="text-[17px] font-semibold text-ink">Créez votre compte en 15 secondes</h2>
                    <p class="text-[14.5px] text-muted mt-2.5 leading-relaxed">
                        Renseignez simplement votre nom complet, un identifiant et un mot de passe. Vous accédez immédiatement à votre espace personnel.
                    </p>
                </div>

                <div class="pt-6 border-t border-hairline">
                    <span class="font-editorial text-[44px] font-normal text-editorial/30 leading-none block mb-5">02</span>
                    <h2 class="text-[17px] font-semibold text-ink">Lisez et organisez vos ouvrages</h2>
                    <p class="text-[14.5px] text-muted mt-2.5 leading-relaxed">
                        Ouvrez les documents dans le lecteur PDF intégré, retrouvez votre page exacte dans l'historique et enregistrez vos favoris et votre liste de lecture.
                    </p>
                </div>

                <div class="pt-6 border-t border-hairline">
                    <span class="font-editorial text-[44px] font-normal text-editorial/30 leading-none block mb-5">03</span>
                    <h2 class="text-[17px] font-semibold text-ink">Publiez librement</h2>
                    <p class="text-[14.5px] text-muted mt-2.5 leading-relaxed">
                        Lorsque vous souhaitez partager un document, confirmez votre e-mail, acceptez les CGU et choisissez une licence libre reconnue.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-paper border-b border-hairline">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl mb-12">
                <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2.5">Publication &amp; modération</p>
                <h2 class="font-editorial text-[30px] sm:text-[36px] text-ink leading-[1.15]">
                    Les 4 étapes pour contribuer au catalogue
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white border border-hairline rounded-xl p-6">
                    <span class="font-editorial text-editorial font-semibold text-[18px]">1. Compte actif</span>
                    <p class="text-[14px] text-muted mt-2 leading-relaxed">
                        Connectez-vous ou créez votre compte lecteur en quelques secondes pour accéder à votre espace de publication.
                    </p>
                </div>
                <div class="bg-white border border-hairline rounded-xl p-6">
                    <span class="font-editorial text-editorial font-semibold text-[18px]">2. Vérification d'adresse e-mail</span>
                    <p class="text-[14px] text-muted mt-2 leading-relaxed">
                        Une confirmation unique de votre adresse e-mail sécurise l'identité des contributeurs et permet le suivi des notifications de modération.
                    </p>
                </div>
                <div class="bg-white border border-hairline rounded-xl p-6">
                    <span class="font-editorial text-editorial font-semibold text-[18px]">3. Acceptation des CGU et ToS</span>
                    <p class="text-[14px] text-muted mt-2 leading-relaxed">
                        En validant les conditions générales, vous confirmez respecter les droits d'auteur et la charte éditoriale de la plateforme.
                    </p>
                </div>
                <div class="bg-white border border-hairline rounded-xl p-6">
                    <span class="font-editorial text-editorial font-semibold text-[18px]">4. Attestation de licence libre &amp; validation</span>
                    <p class="text-[14px] text-muted mt-2 leading-relaxed">
                        Sélectionnez la licence libre applicable puis soumettez votre PDF. Un modérateur vérifie le document avant sa mise en ligne publique.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <h2 class="font-editorial text-[26px] sm:text-[32px] text-ink leading-snug">
                    Commencez à lire ou partagez un ouvrage
                </h2>
                <p class="text-[14.5px] text-muted mt-1.5">
                    Créez votre compte gratuitement ou consultez la charte des licences libres acceptées.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('documents.create') }}" class="px-5 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[14px] font-medium transition-colors">
                        Publier un document
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[14px] font-medium transition-colors">
                        Créer un compte
                    </a>
                @endauth
                <a href="{{ route('pages.licenses') }}" class="px-5 py-2.5 rounded-lg border border-hairline bg-paper hover:border-ink/30 text-ink text-[14px] font-medium transition-colors">
                    Charte des licences
                </a>
            </div>
        </div>
    </section>
@endsection
