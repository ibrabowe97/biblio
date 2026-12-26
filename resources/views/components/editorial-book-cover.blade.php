@props([
    'document',
    'size' => 'card',
])

@php
    $palette = \App\Support\BookCoverTheme::editorialPaletteForDocument($document);
    $isHero = $size === 'hero';
    $paddingClass = $isHero ? 'p-4' : 'p-5';
    $titleClass = $isHero ? 'text-[15px] leading-snug' : 'text-[17px] leading-snug';
    $ivoryClass = $palette['ivory'] ? 'book-cover-ivory border border-hairline' : '';
@endphp

@if ($document->cover_url)
    <div class="book-cover rounded-[6px] overflow-hidden bg-ink select-none">
        <img
            src="{{ $document->cover_url }}"
            alt="{{ $document->title }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
    </div>
@else
    <div
        class="book-cover {{ $ivoryClass }} rounded-[6px] {{ $paddingClass }} flex flex-col justify-between select-none overflow-hidden"
        style="background-color: {{ $palette['bg'] }}; color: {{ $palette['text'] }};"
    >
        <div
            class="flex items-center justify-between gap-2 text-[10px] uppercase tracking-[0.14em]"
            style="color: {{ $palette['sub'] }};"
        >
            <span class="truncate">{{ $document->domain?->name ?? 'Document' }}</span>
            <span class="tabular-nums shrink-0">{{ $document->published_year }}</span>
        </div>

        <div class="my-auto py-3">
            <div class="w-6 h-[1px] mb-3" style="background-color: {{ $palette['rule'] }};"></div>
            <h3 class="font-editorial font-medium {{ $titleClass }} line-clamp-3">
                {{ $document->title }}
            </h3>
        </div>

        <div class="pt-3" style="border-top: 1px solid {{ $palette['rule'] }};">
            <p class="text-[11px] font-medium truncate" style="color: {{ $palette['text'] }};">
                {{ $document->author }}
            </p>
            @if ($document->publisher)
                <p class="text-[10px] truncate mt-0.5" style="color: {{ $palette['sub'] }};">
                    {{ $document->publisher->name }}
                </p>
            @endif
        </div>
    </div>
@endif
