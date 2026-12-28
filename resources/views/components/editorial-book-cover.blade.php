@props([
    'document',
    'size' => 'card',
])

@php
    $palette = \App\Support\BookCoverTheme::editorialPaletteForDocument($document);
    $isHero = $size === 'hero';
    $isThumb = $size === 'thumb';
    $isDetail = $size === 'detail';
    $paddingClass = match ($size) {
        'thumb' => 'p-2',
        'hero' => 'p-4',
        'detail' => 'p-6',
        default => 'p-5',
    };
    $titleClass = match ($size) {
        'thumb' => 'text-[10px] leading-tight line-clamp-3',
        'hero' => 'text-[15px] leading-snug line-clamp-3',
        'detail' => 'text-[21px] leading-snug line-clamp-4',
        default => 'text-[17px] leading-snug line-clamp-3',
    };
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
        @if (! $isThumb)
            <div
                class="flex items-center justify-between gap-2 text-[10px] uppercase tracking-[0.14em]"
                style="color: {{ $palette['sub'] }};"
            >
                <span class="truncate">{{ $document->domain?->name ?? 'Document' }}</span>
                <span class="tabular-nums shrink-0">{{ $document->published_year }}</span>
            </div>
        @endif

        <div class="my-auto {{ $isThumb ? 'py-1' : 'py-3' }}">
            @if (! $isThumb)
                <div class="w-6 h-[1px] mb-3" style="background-color: {{ $palette['rule'] }};"></div>
            @endif
            <{{ $isDetail ? 'p' : 'h3' }} class="font-editorial font-medium {{ $titleClass }}">
                {{ $document->title }}
            </{{ $isDetail ? 'p' : 'h3' }}>
        </div>

        @if (! $isThumb)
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
        @endif
    </div>
@endif
