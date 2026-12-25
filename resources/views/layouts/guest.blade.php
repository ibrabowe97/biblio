<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BiblioHub — Connexion')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Merriweather:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-900 font-sans antialiased min-h-screen flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-md">
        <a href="{{ route('catalog.index') }}" class="flex items-center justify-center gap-2.5 mb-8">
            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-200">
                <i data-lucide="book-open" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="font-bold text-slate-900 text-xl tracking-tight leading-none block">BiblioHub</span>
                <span class="text-[11px] font-medium text-slate-400 tracking-wide">BIBLIOTHÈQUE NUMÉRIQUE</span>
            </div>
        </a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8">
            @yield('content')
        </div>
    </div>
</body>
</html>
