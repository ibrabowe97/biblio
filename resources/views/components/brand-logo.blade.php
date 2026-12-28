@props([
    'variant' => 'editorial',
    'href' => null,
])

@php
    $branding = $brand ?? \App\Support\SiteBranding::current();
    $targetHref = $href ?? ($variant === 'admin' ? route('admin.dashboard') : route('home'));
    $logoUrl = $branding->logoUrl();
@endphp

@if ($variant === 'editorial')
    <a href="{{ $targetHref }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5 text-ink hover:opacity-85 transition-opacity shrink-0']) }}>
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $branding->logoAlt() }}" class="h-7 w-auto max-w-[140px] object-contain">
        @else
            <i data-lucide="{{ $branding->logoIcon() }}" stroke-width="1.6" class="w-5 h-5 text-editorial"></i>
        @endif
        <span class="font-editorial font-semibold text-[21px] tracking-[-0.01em] leading-none">{{ $branding->name() }}</span>
    </a>
@elseif ($variant === 'editorial-footer')
    <a href="{{ $targetHref }}" {{ $attributes->merge(['class' => 'flex items-center gap-2 text-ink']) }}>
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $branding->logoAlt() }}" class="h-6 w-auto max-w-[120px] object-contain">
        @else
            <i data-lucide="{{ $branding->logoIcon() }}" stroke-width="1.6" class="w-4 h-4 text-editorial"></i>
        @endif
        <span class="font-editorial font-semibold text-[19px]">{{ $branding->name() }}</span>
    </a>
@elseif ($variant === 'sidebar')
    <a href="{{ $targetHref }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5 text-ink hover:opacity-85 transition-opacity']) }}>
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $branding->logoAlt() }}" class="h-8 w-auto max-w-[120px] rounded-md object-contain bg-paper border border-hairline p-1 shrink-0">
        @else
            <div class="w-8 h-8 rounded-lg bg-paper border border-hairline text-editorial flex items-center justify-center shrink-0">
                <i data-lucide="{{ $branding->logoIcon() }}" stroke-width="1.6" class="w-4 h-4"></i>
            </div>
        @endif
        <div class="min-w-0">
            <span class="font-editorial font-semibold text-ink text-[20px] tracking-[-0.01em] leading-none block truncate">{{ $branding->name() }}</span>
            <span class="text-[11px] font-medium text-muted tracking-wide block mt-0.5 truncate">{{ $branding->sidebarTagline() }}</span>
        </div>
    </a>
@elseif ($variant === 'guest')
    <a href="{{ $targetHref }}" {{ $attributes->merge(['class' => 'flex items-center justify-center gap-2.5 mb-8']) }}>
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $branding->logoAlt() }}" class="w-10 h-10 rounded-xl object-contain bg-white border border-slate-200 p-1 shrink-0">
        @else
            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-200 shrink-0">
                <i data-lucide="{{ $branding->logoIcon() }}" class="w-5 h-5"></i>
            </div>
        @endif
        <div>
            <span class="font-bold text-slate-900 text-xl tracking-tight leading-none block">{{ $branding->name() }}</span>
            <span class="text-[11px] font-medium text-slate-400 tracking-wide">{{ $branding->sidebarTagline() }}</span>
        </div>
    </a>
@elseif ($variant === 'admin')
    <a href="{{ $targetHref }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $branding->logoAlt() }}" class="w-9 h-9 rounded-xl object-contain bg-slate-800 border border-slate-700 p-1 shrink-0">
        @else
            <div class="w-9 h-9 rounded-xl bg-indigo-500 text-white flex items-center justify-center shadow-sm shrink-0">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        @endif
        <div>
            <span class="font-bold text-white text-base tracking-tight leading-none block">{{ $branding->name() }} Admin</span>
            <span class="text-[11px] font-medium text-slate-400 tracking-wide">{{ $branding->adminTagline() }}</span>
        </div>
    </a>
@endif
