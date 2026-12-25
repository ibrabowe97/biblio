<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BiblioHub — Bibliothèque Numérique Collaborative')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Merriweather:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body x-data="{ sidebarOpen: false }" class="bg-[#F8FAFC] text-slate-900 font-sans antialiased selection:bg-indigo-100 selection:text-indigo-700 overflow-x-hidden">
    <!-- Overlay mobile pour la sidebar -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 lg:hidden"
        style="display: none;"
    ></div>

    <div class="min-h-screen flex">
        <x-sidebar :counts="$sidebarCounts" />

        <div class="flex-1 lg:pl-[272px] flex flex-col min-w-0">
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-[#E2E8F0]">
                <div class="px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50"
                            aria-label="Ouvrir le menu"
                        >
                            <i data-lucide="menu" class="w-5 h-5"></i>
                        </button>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">
                            @yield('page_title', 'Catalogue public')
                        </h1>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @yield('topbar_actions')
                        @auth
                            <x-notification-bell
                                :admin="false"
                                :unread-count="$unreadNotificationsCount ?? 0"
                                :notifications="$recentNotifications ?? collect()"
                            />
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 font-semibold text-xs transition-colors whitespace-nowrap"
                            >
                                <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
                                <span>Connexion</span>
                            </a>
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-3 sm:px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition-colors whitespace-nowrap"
                            >
                                Inscription
                            </a>
                        @endauth
                    </div>
                </div>
                @yield('topbar_extra')
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <x-flash-messages />
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
