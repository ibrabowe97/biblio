<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $brand->name().' — Connexion')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{ mobileMenuOpen: false }"
    @keydown.escape.window="mobileMenuOpen = false"
    class="bg-paper text-ink font-sans antialiased selection:bg-editorial/10 selection:text-editorial min-h-screen flex flex-col"
>
    <x-public-navbar />

    <main class="flex-1 flex flex-col items-center justify-center px-4 py-10 sm:py-14">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-xl border border-hairline p-6 sm:p-8">
                @yield('content')
            </div>
        </div>
    </main>
</body>
</html>
