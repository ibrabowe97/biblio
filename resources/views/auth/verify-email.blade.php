@extends('layouts.app')

@section('title', 'Vérification de votre adresse e-mail — '.$brand->name())
@section('page_title', 'Vérification de votre adresse e-mail')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Vérification de votre adresse e-mail</h2>
            <p class="mt-1 text-sm text-slate-600">
                Une adresse e-mail vérifiée est indispensable pour publier des documents sur {{ $brand->name() }} et recevoir les retours de modération.
            </p>
        </div>

        @if ($user->hasVerifiedEmail())
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                <p class="font-semibold">Adresse vérifiée : {{ $user->email }}</p>
                <p class="mt-1">Votre adresse e-mail est confirmée. Vous pouvez poursuivre vers la publication.</p>
            </div>
            <div>
                <a href="{{ route('documents.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    Accéder au dépôt de document
                </a>
            </div>
        @elseif (filled($user->email))
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm space-y-1">
                <p class="font-semibold">En attente de confirmation pour : {{ $user->email }}</p>
                <p>Consultez votre boîte de réception et cliquez sur le lien de vérification reçu.</p>
            </div>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    Renvoyer l’e-mail de vérification
                </button>
            </form>
        @else
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-sm">
                Aucune adresse e-mail n’est encore associée à votre compte. Ajoutez-en une ci-dessous pour recevoir un lien de confirmation.
            </div>
        @endif

        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900">
                {{ filled($user->email) ? 'Modifier mon adresse e-mail' : 'Ajouter une adresse e-mail' }}
            </h3>
            <form method="POST" action="{{ route('profile.email') }}" class="mt-3 flex flex-col sm:flex-row gap-3">
                @csrf
                @method('PUT')
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="prenom.nom@exemple.fr"
                    required
                    class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
                    Enregistrer l’e-mail
                </button>
            </form>
        </div>
    </div>
@endsection
