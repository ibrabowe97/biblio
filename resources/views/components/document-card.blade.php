@props(['document'])

<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md hover:border-indigo-200 transition-all flex flex-col">
    <a href="{{ route('documents.show', $document) }}" class="block aspect-[3/4] relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 book-spine">
        @if ($document->cover_url)
            <img
                src="{{ $document->cover_url }}"
                alt="{{ $document->title }}"
                class="w-full h-full object-cover"
                loading="lazy"
            >
        @else
            <div class="h-full p-5 flex flex-col justify-between text-white">
                <span class="inline-flex w-fit px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/15 backdrop-blur-xs">
                    {{ $document->domain->name }}
                </span>
                <div>
                    <h3 class="font-serif font-bold text-lg leading-snug line-clamp-3">
                        {{ $document->title }}
                    </h3>
                    <p class="mt-2 text-xs text-indigo-100 truncate">{{ $document->author }}</p>
                </div>
            </div>
        @endif
    </a>

    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
        <div>
            <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                <span class="font-medium text-indigo-600 truncate">{{ $document->domain->name }}</span>
                <span>{{ $document->published_year }}</span>
            </div>
            <h2 class="mt-1 font-semibold text-slate-900 line-clamp-2">
                <a href="{{ route('documents.show', $document) }}" class="hover:text-indigo-600 transition-colors">
                    {{ $document->title }}
                </a>
            </h2>
            <p class="mt-0.5 text-xs text-slate-500 truncate">{{ $document->author }} · {{ $document->publisher?->name }}</p>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span class="inline-flex items-center gap-1 font-medium text-amber-600">
                <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                {{ number_format((float) ($document->reviews_avg_rating ?? 0), 1) }}
                <span class="text-slate-400 font-normal">({{ $document->reviews_count ?? 0 }})</span>
            </span>
            <a href="{{ route('documents.read', $document) }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                Lire
            </a>
        </div>
    </div>
</article>
