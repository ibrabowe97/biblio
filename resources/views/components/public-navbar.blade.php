@props([
    'hasSidebar' => false,
    'unreadCount' => 0,
    'notifications' => collect(),
])

@php
    $containerClass = $hasSidebar
        ? 'w-full px-4 sm:px-6 lg:px-8'
        : 'max-w-6xl mx-auto px-5 sm:px-8';
@endphp

<!-- ==================== EN-TÊTE STICKY PARTAGÉ (68px) ==================== -->
<header class="sticky top-0 z-40 bg-paper/90 backdrop-blur-md border-b border-hairline">
    <div class="{{ $containerClass }} h-[68px] flex items-center justify-between gap-4 sm:gap-6">
        <div class="flex items-center gap-3 min-w-0 shrink-0">
            @if ($hasSidebar)
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="lg:hidden p-2 -ml-1.5 rounded-lg border border-hairline bg-white text-ink hover:border-ink/30 transition-colors"
                    aria-label="Ouvrir le menu latéral"
                >
                    <i data-lucide="panel-left" stroke-width="1.6" class="w-4 h-4"></i>
                </button>
            @endif

            <!-- Logotype configurable depuis le Back-Office -->
            <x-brand-logo variant="editorial" />
        </div>

        <!-- Navigation centrale : identique sur toutes les pages publiques et le catalogue -->
        <nav class="hidden md:flex items-center gap-6 lg:gap-7 text-[14px]" aria-label="Navigation principale">
            <a
                href="{{ route('home') }}"
                class="transition-colors whitespace-nowrap {{ request()->routeIs('home') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                @if (request()->routeIs('home')) aria-current="page" @endif
            >
                Accueil
            </a>
            <a
                href="{{ route('catalog.index') }}"
                class="transition-colors whitespace-nowrap {{ request()->routeIs('catalog.*') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                @if (request()->routeIs('catalog.*')) aria-current="page" @endif
            >
                Catalogue
            </a>
            <a
                href="{{ route('pages.features') }}"
                class="transition-colors whitespace-nowrap {{ request()->routeIs('pages.features') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                @if (request()->routeIs('pages.features')) aria-current="page" @endif
            >
                Fonctionnalités
            </a>
            <a
                href="{{ route('pages.how-it-works') }}"
                class="transition-colors whitespace-nowrap {{ request()->routeIs('pages.how-it-works') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                @if (request()->routeIs('pages.how-it-works')) aria-current="page" @endif
            >
                Comment ça marche
            </a>
            <a
                href="{{ route('pages.faq') }}"
                class="transition-colors whitespace-nowrap {{ request()->routeIs('pages.faq') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                @if (request()->routeIs('pages.faq')) aria-current="page" @endif
            >
                FAQ
            </a>
        </nav>

        <!-- Actions droite -->
        <div class="hidden md:flex items-center gap-3.5 shrink-0">
            @auth
                @if (auth()->user()->isAdmin() && auth()->user()->isActive())
                    <a href="{{ route('admin.dashboard') }}" class="text-[14px] font-medium text-muted hover:text-ink transition-colors whitespace-nowrap">
                        Administration
                    </a>
                @endif
                <x-notification-bell
                    :admin="false"
                    :unread-count="$unreadCount"
                    :notifications="$notifications"
                />
                <a href="{{ route('profile.show') }}" class="px-4 py-2 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors whitespace-nowrap">
                    Mon espace
                </a>
            @else
                <a href="{{ route('login') }}" class="text-[14px] font-medium text-muted hover:text-ink transition-colors whitespace-nowrap">
                    Connexion
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors whitespace-nowrap">
                    Inscription
                </a>
            @endauth
        </div>

        <!-- Actions & bouton menu mobile -->
        <div class="flex md:hidden items-center gap-2 shrink-0">
            @auth
                <x-notification-bell
                    :admin="false"
                    :unread-count="$unreadCount"
                    :notifications="$notifications"
                />
            @endauth
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                class="p-2 -mr-1.5 text-ink hover:text-editorial transition-colors"
                aria-label="Menu"
            >
                <i data-lucide="menu" stroke-width="1.6" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    <!-- Menu mobile -->
    <div
        x-show="mobileMenuOpen"
        x-transition.opacity
        class="md:hidden bg-white border-t border-hairline px-5 py-5 space-y-4 shadow-sm"
        style="display: none;"
    >
        <div class="flex flex-col space-y-2.5 text-[15px]">
            <a href="{{ route('home') }}" class="py-1 {{ request()->routeIs('home') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}">Accueil</a>
            <a href="{{ route('catalog.index') }}" class="py-1 {{ request()->routeIs('catalog.*') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}">Catalogue</a>
            <a href="{{ route('pages.features') }}" class="py-1 {{ request()->routeIs('pages.features') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}">Fonctionnalités</a>
            <a href="{{ route('pages.how-it-works') }}" class="py-1 {{ request()->routeIs('pages.how-it-works') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}">Comment ça marche</a>
            <a href="{{ route('pages.faq') }}" class="py-1 {{ request()->routeIs('pages.faq') ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}">FAQ</a>
        </div>
        <div class="pt-4 border-t border-hairline flex items-center gap-3">
            @auth
                @if (auth()->user()->isAdmin() && auth()->user()->isActive())
                    <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center py-2.5 rounded-lg border border-hairline text-[14px] font-medium text-ink">
                        Administration
                    </a>
                @else
                    <a href="{{ route('catalog.index') }}" class="flex-1 text-center py-2.5 rounded-lg border border-hairline text-[14px] font-medium text-ink">
                        Catalogue
                    </a>
                @endif
                <a href="{{ route('profile.show') }}" class="flex-1 text-center py-2.5 rounded-lg bg-ink text-white text-[14px] font-medium">
                    Mon espace
                </a>
            @else
                <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-lg border border-hairline text-[14px] font-medium text-ink">
                    Connexion
                </a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-lg bg-ink text-white text-[14px] font-medium">
                    Inscription
                </a>
            @endauth
        </div>
    </div>
</header>
