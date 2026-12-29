@extends('layouts.admin')

@section('title', 'Modifier administrateur — Administration '.$brand->name())
@section('page_title', 'Modifier l’administrateur')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-4">
            <a href="{{ route('admin.admins.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Retour à la liste des administrateurs</span>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom complet <span class="text-rose-500">*</span></label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $admin->name) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('name')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Nom d'utilisateur <span class="text-rose-500">*</span></label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username', $admin->username) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('username')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $admin->email) }}"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('email')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-3 border-t border-slate-200">
                @if ($admin->is(auth()->user()))
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Modification de votre mot de passe</p>
                            <p class="text-xs text-slate-600 mt-0.5">
                                Pour des raisons de sécurité, la modification de votre propre mot de passe s'effectue depuis votre espace personnel avec vérification du mot de passe actuel.
                            </p>
                        </div>
                        <a
                            href="{{ route('admin.account.show') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold shrink-0 transition-colors"
                        >
                            <i data-lucide="key-round" class="w-4 h-4"></i>
                            <span>Mon compte admin</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Mot de passe (laisser vide pour conserver l'actuel)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Nouveau mot de passe</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                            >
                            @error('password')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmation</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                            >
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <a href="{{ route('admin.admins.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-semibold text-slate-700">
                    Annuler
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
@endsection
