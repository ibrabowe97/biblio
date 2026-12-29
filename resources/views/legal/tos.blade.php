@extends('layouts.app')

@section('title', 'Conditions de Service (ToS) — '.$brand->name())
@section('page_title', 'Conditions de Service (ToS)')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Conditions de Service</h2>
                <p class="mt-1 text-sm text-slate-500">Version {{ $termsVersion }} — Engagements de publication {{ $brand->name() }}</p>
            </div>
            <a href="{{ route('legal.cgu') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                ← Consulter les CGU
            </a>
        </div>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">1. Règles de dépôt et format des fichiers</h3>
            <p>
                Seuls les fichiers PDF valides (taille maximale de 50 Mo) accompagnés de métadonnées exactes (domaine, maison
                d’édition ou établissement et licence libre référencée) sont acceptés sur la plateforme.
            </p>
        </section>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">2. Responsabilité du contributeur</h3>
            <p>
                En publiant un ouvrage, vous garantissez que celui-ci est placé sous une licence libre compatible ou dans le
                domaine public et qu’il ne porte atteinte à aucun droit de tiers, ni aux lois en vigueur.
            </p>
        </section>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">3. Disponibilité et sécurité</h3>
            <p>
                Les fichiers PDF déposés sont conservés sur un stockage privé et diffusés via le lecteur intégré sécurisé de
                {{ $brand->name() }}. L’administration se réserve le droit de retirer sans préavis tout document signalé ou non conforme.
            </p>
        </section>

        <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
            <h3 class="text-base font-semibold text-slate-900">4. Protection des données</h3>
            <p>
                Votre adresse e-mail est utilisée uniquement pour la vérification de votre compte contributeur et les notifications
                liées à la modération de vos dépôts. Elle n’est jamais communiquée à des tiers.
            </p>
        </section>
    </div>
@endsection
