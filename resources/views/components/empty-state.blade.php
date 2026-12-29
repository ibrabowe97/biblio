@props([
    'title',
    'description',
    'actionHref' => null,
    'actionLabel' => null,
    'icon' => null,
    'actionIcon' => null,
])

<div class="bg-white rounded-xl border border-hairline p-12 text-center max-w-lg mx-auto my-8">
    @if ($icon)
        <div class="w-11 h-11 rounded-lg bg-paper border border-hairline text-muted flex items-center justify-center mx-auto mb-4">
            <i data-lucide="{{ $icon }}" stroke-width="1.6" class="w-5 h-5"></i>
        </div>
    @endif
    <h3 class="font-editorial text-[20px] sm:text-[22px] text-ink">{{ $title }}</h3>
    <p class="text-[14px] text-muted mt-1.5 leading-relaxed">{{ $description }}</p>

    @if ($actionHref && $actionLabel)
        <a
            href="{{ $actionHref }}"
            class="mt-5 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-editorial hover:bg-editorial-hover text-[13.5px] font-medium text-white transition-colors"
        >
            @if ($actionIcon)
                <i data-lucide="{{ $actionIcon }}" stroke-width="1.6" class="w-3.5 h-3.5"></i>
            @endif
            <span>{{ $actionLabel }}</span>
        </a>
    @endif
</div>
