@extends('layouts.admin')

@section('title', 'Mon compte administrateur — Administration '.$brand->name())
@section('page_title', 'Mon compte administrateur')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Informations du compte -->
        <section class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="mb-5">
                <h2 class="text-base font-bold text-slate-900">Informations personnelles</h2>
                <p class="text-xs text-slate-500 mt-0.5">Mettez à jour votre nom, votre identifiant de connexion et votre adresse e-mail.</p>
            </div>

            <form method="POST" action="{{ route('admin.account.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="account-name" class="block text-sm font-medium text-slate-700 mb-1">Nom complet <span class="text-rose-500">*</span></label>
                    <input
                        id="account-name"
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
                    <label for="account-username" class="block text-sm font-medium text-slate-700 mb-1">Nom d'utilisateur <span class="text-rose-500">*</span></label>
                    <input
                        id="account-username"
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
                    <label for="account-email" class="block text-sm font-medium text-slate-700 mb-1">Adresse e-mail</label>
                    <input
                        id="account-email"
                        type="email"
                        name="email"
                        value="{{ old('email', $admin->email) }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                        Enregistrer
                    </button>
                </div>
            </form>
        </section>

        <!-- Sécurité & Mot de passe -->
        <section class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="mb-5">
                <h2 class="text-base font-bold text-slate-900">Changer de mot de passe</h2>
                <p class="text-xs text-slate-500 mt-0.5">Saisissez votre mot de passe actuel pour définir un nouveau mot de passe sécurisé.</p>
            </div>

            <form method="POST" action="{{ route('admin.account.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe actuel <span class="text-rose-500">*</span></label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('current_password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-slate-700 mb-1">Nouveau mot de passe <span class="text-rose-500">*</span></label>
                    <input
                        id="new_password"
                        type="password"
                        name="password"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmation <span class="text-rose-500">*</span></label>
                    <input
                        id="new_password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors">
                        Mettre à jour le mot de passe
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
