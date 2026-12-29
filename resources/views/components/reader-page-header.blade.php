@props([
    'eyebrow',
    'title',
    'subtitle',
    'badge' => null,
])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 pb-6 border-b border-hairline">
    <div>
        <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted mb-2">{{ $eyebrow }}</p>
        <h2 class="font-editorial text-[30px] sm:text-[34px] font-normal text-ink leading-[1.15] tracking-[-0.015em]">
            {{ $title }}
        </h2>
        <p class="text-[14.5px] text-muted mt-1.5">
            {{ $subtitle }}
        </p>
    </div>

    @if ($badge !== null)
        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[12.5px] font-medium bg-white text-ink border border-hairline tabular-nums self-start sm:self-auto shrink-0">
            {{ $badge }}
        </span>
    @endif
</div>
