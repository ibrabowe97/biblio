@props(['counts' => ['catalog' => 0, 'reading_list' => 0, 'favorites' => 0, 'history' => 0]])

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-40 w-[272px] bg-white border-r border-[#E2E8F0] flex flex-col transform transition-transform duration-200 ease-in-out"
>
    <!-- Logo & Bouton Fermer mobile -->
    <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100">
        <a href="{{ route('catalog.index') }}" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-200">
                <i data-lucide="book-open" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="font-bold text-slate-900 text-lg tracking-tight leading-none block">BiblioHub</span>
                <span class="text-[11px] font-medium text-slate-400 tracking-wide">BIBLIOTHÈQUE NUMÉRIQUE</span>
            </div>
        </a>
        <button
            type="button"
            @click="sidebarOpen = false"
            class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100"
            aria-label="Fermer le menu"
        >
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- CTA Principal : Publier -->
    <div class="p-4">
        <a
            href="{{ route('documents.create') }}"
            class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-medium text-sm rounded-xl shadow-sm shadow-indigo-200 flex items-center justify-center gap-2 transition-all"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Publier un document</span>
        </a>
    </div>

    <!-- Navigation Principale -->
    <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
        <p class="px-3 pt-2 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Explorer</p>
        <a
            href="{{ route('catalog.index') }}"
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('catalog.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
        >
            <span class="flex items-center gap-3">
                <i data-lucide="library" class="w-4 h-4"></i>
                Catalogue public
            </span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">
                {{ $counts['catalog'] ?? 0 }}
            </span>
        </a>

        <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Mon espace</p>
        <a
            href="{{ route('reading-list.index') }}"
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('reading-list.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
        >
            <span class="flex items-center gap-3">
                <i data-lucide="bookmark" class="w-4 h-4"></i>
                Ma liste de lecture
            </span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">
                {{ $counts['reading_list'] ?? 0 }}
            </span>
        </a>

        <a
            href="{{ route('favorites.index') }}"
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('favorites.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
        >
            <span class="flex items-center gap-3">
                <i data-lucide="heart" class="w-4 h-4"></i>
                Mes favoris
            </span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">
                {{ $counts['favorites'] ?? 0 }}
            </span>
        </a>

        <a
            href="{{ route('history.index') }}"
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('history.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
        >
            <span class="flex items-center gap-3">
                <i data-lucide="clock" class="w-4 h-4"></i>
                Historique de lecture
            </span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">
                {{ $counts['history'] ?? 0 }}
            </span>
        </a>

        <a
            href="{{ route('profile.show') }}"
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('profile.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
        >
            <span class="flex items-center gap-3">
                <i data-lucide="user" class="w-4 h-4"></i>
                Mon profil
            </span>
        </a>

        @auth
            <a
                href="{{ route('notifications.index') }}"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('notifications.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
            >
                <span class="flex items-center gap-3">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    Notifications
                </span>
            </a>

            @if (auth()->user()->isAdmin() && auth()->user()->isActive())
                <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Administration</p>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="shield-check" class="w-4 h-4 text-indigo-600"></i>
                        Espace administration
                    </span>
                </a>
            @endif
        @endauth
    </nav>

    <!-- Carte Profil Utilisateur (Bas de sidebar) -->
    <div class="p-3.5 m-3 rounded-xl bg-slate-50 border border-slate-200/80">
        @auth
            @php
                $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name ?: auth()->user()->username, 0, 2));
            @endphp
            <div class="space-y-2.5">
                <a
                    href="{{ route('profile.show') }}"
                    class="flex items-center gap-2.5 min-w-0 p-1 -m-1 rounded-lg hover:bg-slate-200/60 transition-colors"
                    title="Voir mon profil"
                >
                    <div class="w-9 h-9 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-xs">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-emerald-600 font-medium flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Voir mon profil
                        </p>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 shrink-0"></i>
                </a>

                <x-confirm-modal
                    id="modal-sidebar-logout"
                    title="Confirmer la déconnexion"
                    description="Voulez-vous vraiment vous déconnecter de votre session BiblioHub ?"
                    :action="route('logout')"
                    method="POST"
                    trigger-label="Déconnexion"
                    trigger-icon="log-out"
                    trigger-class="w-full py-2 px-3 bg-white hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 hover:border-rose-200 font-semibold text-xs rounded-lg flex items-center justify-center gap-1.5 transition-colors"
                    confirm-label="Se déconnecter"
                    tone="danger"
                    class="block w-full"
                />
            </div>
        @else
            <div class="text-center space-y-2.5">
                <p class="text-xs text-slate-500">Mode visiteur — connectez-vous pour publier ou noter.</p>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('login') }}"
                        class="flex-1 py-2 px-3 bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 font-semibold text-xs rounded-lg flex items-center justify-center gap-1.5 transition-colors"
                    >
                        <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
                        Connexion
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="flex-1 text-center py-2 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
                    >
                        Inscription
                    </a>
                </div>
            </div>
        @endauth
    </div>
</aside>
