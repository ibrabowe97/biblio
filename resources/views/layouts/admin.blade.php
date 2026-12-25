<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration — BiblioHub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Merriweather:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body x-data="{ sidebarOpen: false }" class="bg-slate-100 text-slate-900 font-sans antialiased selection:bg-indigo-100 selection:text-indigo-700 overflow-x-hidden">
    <!-- Overlay mobile -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-slate-950/50 backdrop-blur-xs z-30 lg:hidden"
        style="display: none;"
    ></div>

    <div class="min-h-screen flex">
        <!-- Sidebar Administration -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-[272px] bg-slate-900 text-slate-200 border-r border-slate-800 flex flex-col transform transition-transform duration-200 ease-in-out"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : route('admin.documents.index') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-500 text-white flex items-center justify-center shadow-sm">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="font-bold text-white text-base tracking-tight leading-none block">BiblioHub Admin</span>
                        <span class="text-[11px] font-medium text-slate-400 tracking-wide">BACK-OFFICE</span>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800"
                    aria-label="Fermer le menu"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
                <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pilotage</p>

                <a
                    href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : (Route::has('admin.dashboard') ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        Tableau de bord
                    </span>
                </a>

                <a
                    href="{{ route('admin.documents.index') }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.documents.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="file-check-2" class="w-4 h-4"></i>
                        Modération documents
                    </span>
                    @if (($adminPendingDocumentsCount ?? 0) > 0)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-semibold">
                            {{ $adminPendingDocumentsCount }}
                        </span>
                    @endif
                </a>

                <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Utilisateurs</p>

                <a
                    href="{{ Route::has('admin.clients.index') ? route('admin.clients.index') : '#' }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.clients.*') ? 'bg-indigo-600 text-white' : (Route::has('admin.clients.index') ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        Comptes clients
                    </span>
                </a>

                <a
                    href="{{ Route::has('admin.admins.index') ? route('admin.admins.index') : '#' }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.admins.*') ? 'bg-indigo-600 text-white' : (Route::has('admin.admins.index') ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="shield" class="w-4 h-4"></i>
                        Administrateurs
                    </span>
                </a>

                <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Référentiels</p>

                <a
                    href="{{ Route::has('admin.domains.index') ? route('admin.domains.index') : '#' }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.domains.*') ? 'bg-indigo-600 text-white' : (Route::has('admin.domains.index') ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="folder-tree" class="w-4 h-4"></i>
                        Domaines
                    </span>
                </a>

                <a
                    href="{{ Route::has('admin.publishers.index') ? route('admin.publishers.index') : '#' }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.publishers.*') ? 'bg-indigo-600 text-white' : (Route::has('admin.publishers.index') ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        Maisons d'édition
                    </span>
                </a>

                <a
                    href="{{ Route::has('admin.licenses.index') ? route('admin.licenses.index') : '#' }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.licenses.*') ? 'bg-indigo-600 text-white' : (Route::has('admin.licenses.index') ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="scale" class="w-4 h-4"></i>
                        Licences
                    </span>
                </a>

                <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Espace admin</p>

                <a
                    href="{{ route('admin.notifications.index') }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.notifications.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        Notifications
                    </span>
                    @if (($unreadNotificationsCount ?? 0) > 0)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300 font-semibold">
                            {{ $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                <a
                    href="{{ Route::has('admin.profile.show') ? route('admin.profile.show') : route('profile.show') }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="user-cog" class="w-4 h-4"></i>
                        Mon compte admin
                    </span>
                </a>

                <a
                    href="{{ route('catalog.index') }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition-colors"
                >
                    <span class="flex items-center gap-3">
                        <i data-lucide="arrow-left-circle" class="w-4 h-4"></i>
                        Retour au catalogue
                    </span>
                </a>
            </nav>

            <div class="p-3.5 m-3 rounded-xl bg-slate-800/80 border border-slate-700/80">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ '@' . auth()->user()->username }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-indigo-500/20 text-indigo-300 text-[10px] font-semibold uppercase">Admin</span>
                </div>
            </div>
        </aside>

        <div class="flex-1 lg:pl-[272px] flex flex-col min-w-0">
            <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200">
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
                            @yield('page_title', 'Administration')
                        </h1>
                    </div>

                    <div class="flex items-center gap-2.5">
                        @yield('topbar_actions')

                        <x-notification-bell
                            :admin="true"
                            :unread-count="$unreadNotificationsCount ?? 0"
                            :notifications="$recentNotifications ?? collect()"
                        />

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 transition-colors"
                            >
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span class="hidden sm:inline">Déconnexion</span>
                            </button>
                        </form>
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
