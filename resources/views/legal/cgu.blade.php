@extends('layouts.app')

@section('title', 'Conditions Générales d’Utilisation (CGU) — '.$brand->name())
@section('page_title', 'Conditions Générales d’Utilisation (CGU)')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Conditions Générales d’Utilisation</h2>
                <p class="mt-1 text-sm text-slate-500">Version {{ $termsVersion }} — Plateforme collaborative {{ $brand->name() }}</p>
            </div>
            <a href="{{ route('legal.tos') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Consulter les Conditions de Service (ToS) →
            </a>
        </div>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">1. Objet de la plateforme</h3>
            <p>
                {{ $brand->name() }} est une bibliothèque numérique collaborative dédiée à la lecture, au partage et à la valorisation
                de documents éducatifs, scientifiques et culturels librement diffusables au format PDF.
            </p>
        </section>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">2. Inscription et compte utilisateur</h3>
            <p>
                L’inscription de base ne requiert qu’un nom, un nom d’utilisateur et un mot de passe afin de préserver la
                confidentialité des lecteurs. Pour déposer un document, l’utilisateur doit disposer d’une adresse e-mail vérifiée
                et avoir accepté les présentes CGU ainsi que les Conditions de Service.
            </p>
        </section>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">3. Droits d’auteur et licences libres</h3>
            <p>
                Tout document déposé sur {{ $brand->name() }} doit relever du domaine public ou d’une licence libre autorisant sa diffusion
                (par exemple Creative Commons, Licence Ouverte ou autorisation explicite de l’ayant droit). L’auteur du dépôt
                atteste sur l’honneur détenir les droits nécessaires à la publication.
            </p>
        </section>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">4. Modération et sanctions</h3>
            <p>
                Chaque document soumis passe par une file de modération avant toute diffusion publique. L’équipe de modération
                peut approuver, demander des corrections ou rejeter tout contenu non conforme. En cas d’abus répété ou de violation
                des droits d’auteur, un compte peut être suspendu ou archivé.
            </p>
        </section>
    </div>
@endsection
