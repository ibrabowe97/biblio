@props(['counts' => ['catalog' => 0, 'reading_list' => 0, 'favorites' => 0, 'history' => 0]])

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 lg:top-[68px] left-0 z-50 lg:z-30 w-[272px] bg-white border-r border-hairline flex flex-col transform transition-transform duration-200 ease-in-out"
>
    <!-- Logo & Bouton Fermer (tiroir mobile uniquement, déjà présent dans la navbar desktop) -->
    <div class="lg:hidden h-[68px] px-5 flex items-center justify-between border-b border-hairline">
        <x-brand-logo variant="sidebar" />
        <button
            type="button"
            @click="sidebarOpen = false"
            class="p-1.5 rounded-lg text-muted hover:text-ink hover:bg-paper transition-colors"
            aria-label="Fermer le menu"
        >
            <i data-lucide="x" stroke-width="1.6" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- CTA Principal : Publier -->
    <div class="p-4">
        <a
            href="{{ route('documents.create') }}"
            class="w-full py-2.5 px-4 bg-editorial hover:bg-editorial-hover active:scale-[0.99] text-white font-medium text-[13.5px] rounded-lg flex items-center justify-center gap-2 transition-colors"
        >
            <i data-lucide="plus-circle" stroke-width="1.6" class="w-4 h-4"></i>
            <span>Publier un document</span>
        </a>
    </div>

    <!-- Navigation Principale -->
    <nav class="flex-1 px-3 space-y-1 overflow-y-auto" aria-label="Navigation latérale">
        <p class="px-3 pt-2 pb-1.5 text-[11px] font-medium uppercase tracking-[0.14em] text-muted/80">Explorer</p>
        <a
            href="{{ route('catalog.index') }}"
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13.5px] border transition-colors {{ request()->routeIs('catalog.*') ? 'bg-paper text-editorial font-medium border-hairline' : 'text-muted border-transparent hover:bg-paper hover:text-ink' }}"
        >
            <span class="flex items-center gap-3">
                <i data-lucide="library" stroke-width="1.6" class="w-4 h-4"></i>
                Catalogue public
            </span>
            <span class="text-[11px] px-2 py-0.5 rounded-md font-medium tabular-nums {{ request()->routeIs('catalog.*') ? 'bg-editorial/10 text-editorial border border-editorial/15' : 'bg-paper border border-hairline text-muted' }}">
                {{ $counts['catalog'] ?? 0 }}
            </span>
        </a>

        @auth
            <p class="px-3 pt-5 pb-1.5 text-[11px] font-medium uppercase tracking-[0.14em] text-muted/80">Mon espace</p>
            <a
                href="{{ route('reading-list.index') }}"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13.5px] border transition-colors {{ request()->routeIs('reading-list.*') ? 'bg-paper text-editorial font-medium border-hairline' : 'text-muted border-transparent hover:bg-paper hover:text-ink' }}"
            >
                <span class="flex items-center gap-3">
                    <i data-lucide="bookmark" stroke-width="1.6" class="w-4 h-4"></i>
                    Ma liste de lecture
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-md font-medium tabular-nums {{ request()->routeIs('reading-list.*') ? 'bg-editorial/10 text-editorial border border-editorial/15' : 'bg-paper border border-hairline text-muted' }}">
                    {{ $counts['reading_list'] ?? 0 }}
                </span>
            </a>

            <a
                href="{{ route('favorites.index') }}"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13.5px] border transition-colors {{ request()->routeIs('favorites.*') ? 'bg-paper text-editorial font-medium border-hairline' : 'text-muted border-transparent hover:bg-paper hover:text-ink' }}"
            >
                <span class="flex items-center gap-3">
                    <i data-lucide="heart" stroke-width="1.6" class="w-4 h-4"></i>
                    Mes favoris
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-md font-medium tabular-nums {{ request()->routeIs('favorites.*') ? 'bg-editorial/10 text-editorial border border-editorial/15' : 'bg-paper border border-hairline text-muted' }}">
                    {{ $counts['favorites'] ?? 0 }}
                </span>
            </a>

            <a
                href="{{ route('history.index') }}"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13.5px] border transition-colors {{ request()->routeIs('history.*') ? 'bg-paper text-editorial font-medium border-hairline' : 'text-muted border-transparent hover:bg-paper hover:text-ink' }}"
            >
                <span class="flex items-center gap-3">
                    <i data-lucide="clock" stroke-width="1.6" class="w-4 h-4"></i>
                    Historique de lecture
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-md font-medium tabular-nums {{ request()->routeIs('history.*') ? 'bg-editorial/10 text-editorial border border-editorial/15' : 'bg-paper border border-hairline text-muted' }}">
                    {{ $counts['history'] ?? 0 }}
                </span>
            </a>

            <a
                href="{{ route('notifications.index') }}"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13.5px] border transition-colors {{ request()->routeIs('notifications.*') ? 'bg-paper text-editorial font-medium border-hairline' : 'text-muted border-transparent hover:bg-paper hover:text-ink' }}"
            >
                <span class="flex items-center gap-3">
                    <i data-lucide="bell" stroke-width="1.6" class="w-4 h-4"></i>
                    Notifications
                </span>
            </a>

            @if (auth()->user()->isAdmin() && auth()->user()->isActive())
                <p class="px-3 pt-5 pb-1.5 text-[11px] font-medium uppercase tracking-[0.14em] text-muted/80">Administration</p>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13.5px] font-medium text-ink bg-paper hover:border-ink/30 border border-hairline transition-colors"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="shield-check" stroke-width="1.6" class="w-4 h-4 text-editorial"></i>
                        Espace administration
                    </span>
                </a>
            @endif
        @endauth
    </nav>

    @auth
        <!-- Carte Profil Utilisateur & Déconnexion (Bas de sidebar) -->
        <div class="p-3.5 m-3 rounded-xl bg-paper border border-hairline">
            @php
                $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name ?: auth()->user()->username, 0, 2));
            @endphp
            <div class="space-y-2.5">
                <a
                    href="{{ route('profile.show') }}"
                    class="flex items-center gap-2.5 min-w-0 p-1.5 -m-1.5 rounded-lg transition-colors {{ request()->routeIs('profile.*') ? 'bg-white ring-1 ring-hairline' : 'hover:bg-white/80' }}"
                    title="Mon profil"
                >
                    <div class="w-9 h-9 rounded-full bg-editorial text-white text-xs font-semibold flex items-center justify-center shrink-0">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13.5px] font-medium text-ink truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] font-medium flex items-center gap-1 {{ request()->routeIs('profile.*') ? 'text-editorial' : 'text-muted' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('profile.*') ? 'bg-editorial' : 'bg-emerald-600' }}"></span>
                            Voir mon profil
                        </p>
                    </div>
                    <i data-lucide="chevron-right" stroke-width="1.6" class="w-4 h-4 {{ request()->routeIs('profile.*') ? 'text-editorial' : 'text-muted/70' }} shrink-0"></i>
                </a>

                <x-confirm-modal
                    id="modal-sidebar-logout"
                    title="Confirmer la déconnexion"
                    :description="'Voulez-vous vraiment vous déconnecter de votre session '.$brand->name().' ?'"
                    :action="route('logout')"
                    method="POST"
                    trigger-label="Déconnexion"
                    trigger-icon="log-out"
                    trigger-class="w-full py-2 px-3 bg-white hover:bg-rose-50 text-muted hover:text-rose-700 border border-hairline hover:border-rose-200 font-medium text-xs rounded-lg flex items-center justify-center gap-1.5 transition-colors"
                    confirm-label="Se déconnecter"
                    tone="danger"
                    class="block w-full"
                />
            </div>
        </div>
    @endauth
</aside>
