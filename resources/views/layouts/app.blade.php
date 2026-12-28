<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $brand->name().' — '.$brand->tagline())</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    x-data="{ sidebarOpen: false, mobileMenuOpen: false }"
    @keydown.escape.window="sidebarOpen = false; mobileMenuOpen = false"
    class="bg-paper text-ink font-sans antialiased selection:bg-editorial/10 selection:text-editorial overflow-x-hidden min-h-screen flex flex-col"
>
    <!-- Barre de navigation partagée (identique à la landing page) -->
    <x-public-navbar
        :has-sidebar="true"
        :unread-count="$unreadNotificationsCount ?? 0"
        :notifications="$recentNotifications ?? collect()"
    />

    <!-- Overlay mobile pour la sidebar -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-ink/40 backdrop-blur-xs z-40 lg:hidden"
        style="display: none;"
    ></div>

    <div class="flex-1 flex">
        <x-sidebar :counts="$sidebarCounts" />

        <div class="flex-1 lg:pl-[272px] flex flex-col min-w-0">
            @if (View::hasSection('topbar_actions') || View::hasSection('topbar_extra'))
                <div class="bg-white border-b border-hairline">
                    @hasSection('topbar_actions')
                        <div class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-3 @hasSection('topbar_extra') border-b border-hairline @endif">
                            <h1 class="font-editorial text-[20px] sm:text-[22px] font-medium text-ink tracking-[-0.01em] truncate">
                                @yield('page_title', 'Catalogue public')
                            </h1>
                            <div class="flex items-center gap-2 shrink-0">
                                @yield('topbar_actions')
                            </div>
                        </div>
                    @endif
                    @yield('topbar_extra')
                </div>
            @endif

            <main class="flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8 max-w-7xl w-full mx-auto">
                <x-flash-messages />
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
