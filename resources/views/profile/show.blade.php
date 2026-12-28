@extends('layouts.app')

@section('title', 'Mon profil — '.$brand->name())
@section('page_title', 'Mon profil')

@section('topbar_actions')
    <x-confirm-modal
        id="modal-profile-logout"
        title="Confirmer la déconnexion"
        :description="'Voulez-vous vraiment vous déconnecter de votre compte '.$brand->name().' ?'"
        :action="route('logout')"
        method="POST"
        trigger-label="Déconnexion"
        trigger-icon="log-out"
        trigger-class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-rose-200 bg-white text-rose-700 hover:bg-rose-50 text-xs font-medium transition-colors"
        confirm-label="Se déconnecter"
        tone="danger"
    />
@endsection

@section('content')
    @php
        $profileInitials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name ?: $user->username, 0, 2));
    @endphp

    <!-- Carte d'identité Profil -->
    <div class="mb-6 bg-white rounded-xl border border-hairline p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-start sm:items-center gap-4 min-w-0">
            <div class="w-16 h-16 rounded-xl bg-editorial text-white text-xl font-editorial font-medium flex items-center justify-center shrink-0">
                {{ $profileInitials }}
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="font-editorial text-[26px] font-normal text-ink leading-tight truncate">{{ $user->name }}</h2>
                    <span class="text-[11px] font-medium px-2.5 py-0.5 rounded border border-emerald-200 bg-emerald-50 text-emerald-800">
                        Membre actif
                    </span>
                </div>
                <p class="text-xs font-medium text-editorial mt-1">{{ '@'.$user->username }}</p>
                @if (filled($user->bio))
                    <p class="text-[14px] text-muted mt-1.5 max-w-2xl leading-relaxed">{{ $user->bio }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-xl border border-hairline p-5">
            <div class="flex items-center justify-between text-muted mb-2">
                <span class="text-xs font-medium">Documents publiés</span>
                <i data-lucide="file-text" stroke-width="1.6" class="w-4 h-4 text-editorial shrink-0"></i>
            </div>
            <p class="font-editorial text-[28px] text-ink leading-none tabular-nums">{{ $stats['documents_count'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-hairline p-5">
            <div class="flex items-center justify-between text-muted mb-2">
                <span class="text-xs font-medium">Documents approuvés</span>
                <i data-lucide="check-circle-2" stroke-width="1.6" class="w-4 h-4 text-emerald-700 shrink-0"></i>
            </div>
            <p class="font-editorial text-[28px] text-emerald-800 leading-none tabular-nums">{{ $stats['approved_documents_count'] }}</p>
        </div>
        <a
            href="{{ route('reading-list.index') }}"
            class="block bg-white rounded-xl border border-hairline p-5 hover:border-ink/30 transition-colors group"
        >
            <div class="flex items-center justify-between text-muted mb-2">
                <span class="text-xs font-medium group-hover:text-editorial transition-colors">Liste de lecture</span>
                <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4 text-editorial shrink-0"></i>
            </div>
            <p class="font-editorial text-[28px] text-ink leading-none tabular-nums">{{ $stats['reading_list_count'] }}</p>
        </a>
        <a
            href="{{ route('favorites.index') }}"
            class="block bg-white rounded-xl border border-hairline p-5 hover:border-ink/30 transition-colors group"
        >
            <div class="flex items-center justify-between text-muted mb-2">
                <span class="text-xs font-medium group-hover:text-editorial transition-colors">Favoris</span>
                <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4 text-editorial shrink-0"></i>
            </div>
            <p class="font-editorial text-[28px] text-ink leading-none tabular-nums">{{ $stats['favorites_count'] }}</p>
        </a>
        <a
            href="{{ route('history.index') }}"
            class="block bg-white rounded-xl border border-hairline p-5 hover:border-ink/30 transition-colors group"
        >
            <div class="flex items-center justify-between text-muted mb-2">
                <span class="text-xs font-medium group-hover:text-editorial transition-colors">Livres lus</span>
                <i data-lucide="clock" stroke-width="1.6" class="w-4 h-4 text-editorial shrink-0"></i>
            </div>
            <p class="font-editorial text-[28px] text-ink leading-none tabular-nums">{{ $stats['history_count'] }}</p>
        </a>
        <div class="bg-white rounded-xl border border-hairline p-5">
            <div class="flex items-center justify-between text-muted mb-2">
                <span class="text-xs font-medium">Avis publiés</span>
                <i data-lucide="star" stroke-width="1.6" class="w-4 h-4 text-star shrink-0"></i>
            </div>
            <p class="font-editorial text-[28px] text-ink leading-none tabular-nums">{{ $stats['reviews_count'] }}</p>
        </div>
    </div>

    <!-- Formulaires Profil & Mot de passe -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-hairline p-6">
            <h2 class="font-editorial text-[22px] font-normal text-ink">Informations du profil</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-[13px] font-medium text-ink">Nom complet</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5">
                </div>

                <div>
                    <label for="username" class="block text-[13px] font-medium text-ink">Nom d'utilisateur</label>
                    <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5">
                </div>

                <div>
                    <label for="bio" class="block text-[13px] font-medium text-ink">Biographie</label>
                    <textarea id="bio" name="bio" rows="3" class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <button type="submit" class="px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13.5px] font-medium transition-colors">
                    Mettre à jour le profil
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-hairline p-6">
            <h2 class="font-editorial text-[22px] font-normal text-ink">Changer le mot de passe</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-[13px] font-medium text-ink">Mot de passe actuel</label>
                    <input id="current_password" name="current_password" type="password" required class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5">
                </div>

                <div>
                    <label for="password" class="block text-[13px] font-medium text-ink">Nouveau mot de passe</label>
                    <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[13px] font-medium text-ink">Confirmer le nouveau mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5">
                </div>

                <button type="submit" class="px-4 py-2.5 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors">
                    Modifier le mot de passe
                </button>
            </form>
        </div>
    </div>

    <!-- Adresse e-mail & statut contributeur -->
    <div class="mt-6 bg-white rounded-xl border border-hairline p-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-editorial text-[22px] font-normal text-ink">Adresse e-mail &amp; statut contributeur</h2>
                <p class="mt-1 text-[13px] text-muted">
                    Requis uniquement pour déposer des documents PDF et recevoir les notifications de modération.
                </p>
            </div>
            @if ($user->hasVerifiedEmail())
                <span class="text-xs font-medium px-2.5 py-1 rounded border border-emerald-200 bg-emerald-50 text-emerald-800">E-mail vérifié</span>
            @elseif (filled($user->email))
                <span class="text-xs font-medium px-2.5 py-1 rounded border border-amber-200 bg-amber-50 text-amber-800">En attente de vérification</span>
            @else
                <span class="text-xs font-medium px-2.5 py-1 rounded border border-hairline bg-paper text-muted">Non renseigné</span>
            @endif
        </div>

        <form method="POST" action="{{ route('profile.email') }}" class="mt-4 flex flex-col sm:flex-row gap-3">
            @csrf
            @method('PUT')
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                placeholder="prenom.nom@exemple.fr"
                required
                class="flex-1 rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-[14px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5"
            >
            <button type="submit" class="px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-white text-[13.5px] font-medium transition-colors">
                Enregistrer l’e-mail
            </button>
        </form>

        @if (filled($user->email) && ! $user->hasVerifiedEmail())
            <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
                @csrf
                <button type="submit" class="text-xs font-medium text-editorial hover:text-editorial-hover">
                    Renvoyer le lien de vérification →
                </button>
            </form>
        @endif
    </div>

    <!-- Mes documents publiés -->
    <section class="mt-8 bg-white rounded-xl border border-hairline p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-editorial text-[22px] font-normal text-ink">Mes documents publiés</h2>
            <a href="{{ route('documents.create') }}" class="text-[13.5px] font-medium text-editorial hover:text-editorial-hover transition-colors">
                + Publier un document
            </a>
        </div>

        <div class="mt-4 divide-y divide-hairline">
            @forelse ($publishedDocuments as $document)
                <div class="py-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('documents.show', $document) }}" class="font-editorial text-[19px] text-ink hover:text-editorial transition-colors">
                                {{ $document->title }}
                            </a>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $document->status->badgeClasses() }}">
                                {{ $document->status->label() }}
                            </span>
                        </div>
                        <p class="text-[12.5px] text-muted">
                            {{ $document->domain->name }}
                            @if ($document->publisher)
                                · {{ $document->publisher->name }}
                            @endif
                            · {{ $document->published_year }}
                            · {{ $document->views_count }} vues
                        </p>
                        @if (in_array($document->status, [\App\Enums\DocumentStatus::ChangesRequested, \App\Enums\DocumentStatus::Rejected], true) && filled($document->moderation_note))
                            <div class="mt-2 rounded-lg border px-3 py-2 text-xs {{ $document->status->badgeClasses() }}">
                                <span class="font-semibold">Note de modération :</span> {{ $document->moderation_note }}
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @can('update', $document)
                            <a href="{{ route('documents.edit', $document) }}" class="px-3 py-1.5 rounded-lg border border-hairline bg-paper hover:bg-white text-xs font-medium text-ink transition-colors">
                                {{ $document->status === \App\Enums\DocumentStatus::ChangesRequested ? 'Modifier et re-soumettre' : 'Modifier' }}
                            </a>
                        @endcan
                        @can('delete', $document)
                            <x-confirm-modal
                                :id="'modal-delete-document-'.$document->id"
                                title="Supprimer ce document"
                                :description="'Voulez-vous vraiment supprimer « '.$document->title.' » ? Cette action est irréversible.'"
                                :action="route('documents.destroy', $document)"
                                method="DELETE"
                                trigger-label="Supprimer"
                                trigger-icon="trash-2"
                                trigger-class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-medium text-rose-700 hover:bg-rose-50 transition-colors"
                                confirm-label="Supprimer définitivement"
                                tone="danger"
                            />
                        @endcan
                    </div>
                </div>
            @empty
                <p class="py-6 text-[14px] text-muted">Vous n'avez encore publié aucun document.</p>
            @endforelse
        </div>
    </section>
@endsection
