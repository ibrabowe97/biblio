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
                    href="{{ Route::has('admin.documents.index') ? route('admin.documents.index') : route('admin.notifications.index') }}"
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

    <!-- Pied de sidebar : Utilisateur connecté ou Connexion -->
    <div class="p-3.5 m-3 rounded-xl bg-slate-50 border border-slate-200/80">
        @auth
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('profile.show') }}" class="min-w-0">
                    <p class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ '@' . auth()->user()->username }}</p>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        title="Déconnexion"
                        class="p-2 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors"
                    >
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        @else
            <div class="space-y-2">
                <p class="text-xs text-slate-500">Connectez-vous pour publier et sauvegarder vos lectures.</p>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('login') }}"
                        class="flex-1 text-center py-2 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
                    >
                        Connexion
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="flex-1 text-center py-2 px-3 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition-colors"
                    >
                        Inscription
                    </a>
                </div>
            </div>
        @endauth
    </div>
</aside>
