@props([
    'hasSidebar' => false,
    'unreadCount' => 0,
    'notifications' => collect(),
])

@php
    $containerClass = $hasSidebar
        ? 'w-full px-4 sm:px-6 lg:px-8'
        : 'max-w-6xl mx-auto px-5 sm:px-8';

    $navItems = [
        ['label' => 'Accueil', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Catalogue', 'href' => route('catalog.index'), 'active' => request()->routeIs('catalog.*')],
        ['label' => 'Fonctionnalités', 'href' => route('pages.features'), 'active' => request()->routeIs('pages.features')],
        ['label' => 'Comment ça marche', 'href' => route('pages.how-it-works'), 'active' => request()->routeIs('pages.how-it-works')],
        ['label' => 'FAQ', 'href' => route('pages.faq'), 'active' => request()->routeIs('pages.faq')],
    ];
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
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="transition-colors whitespace-nowrap {{ $item['active'] ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                    @if ($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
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
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="py-1 {{ $item['active'] ? 'text-ink font-medium' : 'text-muted hover:text-ink' }}"
                    @if ($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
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
