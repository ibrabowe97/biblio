@extends('layouts.app')

@section('title', 'Publier un document — BiblioHub')
@section('page_title', 'Publier un document')

@section('content')
    @if (! $canPublish)
        <div class="max-w-3xl space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
                <h2 class="text-lg font-bold text-slate-900">Conditions préalables à la publication</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Pour garantir la qualité éditoriale et le respect du droit d’auteur, complétez les étapes ci-dessous avant de déposer un document PDF.
                </p>

                <div class="mt-6 space-y-5">
                    <!-- Étape 1 : Email vérifié -->
                    <div class="p-5 rounded-xl border {{ $user->hasVerifiedEmail() ? 'bg-emerald-50/60 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    1. Ajouter et vérifier votre adresse e-mail
                                </p>
                                <p class="mt-1 text-xs text-slate-600">
                                    @if ($user->hasVerifiedEmail())
                                        Adresse vérifiée : <span class="font-medium text-emerald-800">{{ $user->email }}</span>
                                    @elseif (filled($user->email))
                                        Lien de confirmation en attente pour <span class="font-medium text-slate-900">{{ $user->email }}</span>.
                                    @else
                                        Ajoutez une adresse e-mail valide pour recevoir un lien de confirmation.
                                    @endif
                                </p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->hasVerifiedEmail() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $user->hasVerifiedEmail() ? 'Validée' : 'À faire' }}
                            </span>
                        </div>

                        @if (! $user->hasVerifiedEmail())
                            <form method="POST" action="{{ route('profile.email') }}" class="mt-4 flex flex-col sm:flex-row gap-2.5">
                                @csrf
                                @method('PUT')
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="votre.email@exemple.fr"
                                    required
                                    class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm"
                                >
                                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                                    {{ filled($user->email) ? 'Mettre à jour et envoyer' : 'Enregistrer et vérifier' }}
                                </button>
                            </form>

                            @if (filled($user->email))
                                <form method="POST" action="{{ route('verification.send') }}" class="mt-2.5">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                                        Renvoyer le lien de vérification →
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <!-- Étape 2 : CGU / ToS -->
                    <div class="p-5 rounded-xl border {{ $user->hasAcceptedCurrentTerms() ? 'bg-emerald-50/60 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    2. Accepter les CGU et Conditions de Service
                                </p>
                                <p class="mt-1 text-xs text-slate-600">
                                    Consultez nos
                                    <a href="{{ route('legal.cgu') }}" class="font-semibold text-indigo-600 hover:underline">Conditions Générales d’Utilisation (CGU)</a>
                                    et nos
                                    <a href="{{ route('legal.tos') }}" class="font-semibold text-indigo-600 hover:underline">Conditions de Service (ToS)</a>.
                                </p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->hasAcceptedCurrentTerms() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $user->hasAcceptedCurrentTerms() ? 'Validée' : 'À faire' }}
                            </span>
                        </div>

                        @if (! $user->hasAcceptedCurrentTerms())
                            <form method="POST" action="{{ route('terms.accept') }}" class="mt-4 space-y-3">
                                @csrf
                                <label class="flex items-start gap-2.5 text-xs text-slate-700">
                                    <input
                                        type="checkbox"
                                        name="accept_terms"
                                        value="1"
                                        required
                                        class="mt-0.5 rounded border-slate-300 text-indigo-600"
                                    >
                                    <span>
                                        J’ai lu et j’accepte les CGU et les Conditions de Service de BiblioHub (version {{ \App\Models\User::CURRENT_TERMS_VERSION }}).
                                    </span>
                                </label>
                                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                    Accepter les conditions
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Étape 3 : Licence libre & modération -->
                    <div class="p-5 rounded-xl border bg-slate-50 border-slate-200">
                        <p class="text-sm font-semibold text-slate-900">
                            3. Sélectionner une licence libre lors du dépôt
                        </p>
                        <p class="mt-1 text-xs text-slate-600">
                            Une fois les deux premières étapes validées, le formulaire de dépôt se débloque automatiquement. Vous devrez choisir une licence libre référencée et attester détenir les droits de diffusion avant l’examen par l’équipe de modération.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700">Titre</label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="author" class="block text-sm font-medium text-slate-700">Auteur</label>
                        <input id="author" name="author" type="text" value="{{ old('author') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="domain_id" class="block text-sm font-medium text-slate-700">Domaine</label>
                        <select id="domain_id" name="domain_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                            <option value="">Sélectionner un domaine</option>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}" @selected((int) old('domain_id') === $domain->id)>{{ $domain->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="publisher_id" class="block text-sm font-medium text-slate-700">Maison d’édition / Établissement</label>
                        <select id="publisher_id" name="publisher_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                            <option value="">Sélectionner un éditeur</option>
                            @foreach ($publishers as $publisher)
                                <option value="{{ $publisher->id }}" @selected((int) old('publisher_id') === $publisher->id)>{{ $publisher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="license_id" class="block text-sm font-medium text-slate-700">Licence libre</label>
                        <select id="license_id" name="license_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                            <option value="">Sélectionner une licence</option>
                            @foreach ($licenses as $license)
                                <option value="{{ $license->id }}" @selected((int) old('license_id') === $license->id)>{{ $license->name }} ({{ $license->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="published_year" class="block text-sm font-medium text-slate-700">Année de publication</label>
                        <input id="published_year" name="published_year" type="number" value="{{ old('published_year', date('Y')) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="page_count" class="block text-sm font-medium text-slate-700">Nombre de pages (optionnel)</label>
                        <input id="page_count" name="page_count" type="number" min="1" value="{{ old('page_count') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea id="description" name="description" rows="4" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="pdf" class="block text-sm font-medium text-slate-700">Fichier PDF (max 50 Mo)</label>
                        <input id="pdf" name="pdf" type="file" accept="application/pdf" required class="mt-1 w-full text-sm text-slate-600">
                    </div>
                    <div>
                        <label for="cover" class="block text-sm font-medium text-slate-700">Image de couverture (optionnelle, max 4 Mo)</label>
                        <input id="cover" name="cover" type="file" accept="image/*" class="mt-1 w-full text-sm text-slate-600">
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="flex items-start gap-2.5 text-xs text-slate-700">
                        <input
                            type="checkbox"
                            name="license_attestation"
                            value="1"
                            @checked(old('license_attestation'))
                            required
                            class="mt-0.5 rounded border-slate-300 text-indigo-600"
                        >
                        <span>
                            J’atteste sur l’honneur que ce document relève du domaine public ou de la licence libre sélectionnée et que je dispose des droits nécessaires pour le diffuser sur BiblioHub.
                        </span>
                    </label>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                        Soumettre à la modération
                    </button>
                    <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Annuler</a>
                </div>
            </form>
        </div>
    @endif
@endsection
