@extends('layouts.public')

@section('title', 'FAQ — '.$brand->name())

@section('content')
    <section class="pt-16 pb-14 sm:pt-24 sm:pb-16 border-b border-hairline bg-paper">
        <div class="max-w-3xl mx-auto px-5 sm:px-8">
            <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted mb-4">Questions fréquentes</p>
            <h1 class="font-editorial text-[36px] sm:text-[48px] font-normal text-ink leading-[1.1] tracking-[-0.02em]">
                Tout savoir sur <span class="italic text-editorial">{{ $brand->name() }}.</span>
            </h1>
            <p class="mt-5 text-[16px] text-muted leading-relaxed">
                Retrouvez les réponses aux questions essentielles sur la lecture gratuite, la confidentialité des comptes, le lecteur PDF et la publication sous licences libres.
            </p>
        </div>
    </section>

    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-3xl mx-auto px-5 sm:px-8" x-data="{ openFaq: 0 }">
            <div id="faq-list" class="border-t border-hairline divide-y divide-hairline">
                @foreach ($faqItems as $idx => $item)
                    <div class="py-5">
                        <button
                            type="button"
                            @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                            :aria-expanded="openFaq === {{ $idx }} ? 'true' : 'false'"
                            aria-controls="faq-body-{{ $idx }}"
                            class="w-full text-left flex items-center justify-between gap-6 group"
                        >
                            <span class="text-[15.5px] font-medium text-ink group-hover:text-editorial transition-colors">
                                {{ $item['q'] }}
                            </span>
                            <span
                                class="text-[20px] font-light text-muted leading-none shrink-0"
                                x-text="openFaq === {{ $idx }} ? '−' : '+'"
                                aria-hidden="true"
                            >+</span>
                        </button>
                        <div
                            id="faq-body-{{ $idx }}"
                            x-show="openFaq === {{ $idx }}"
                            x-transition.opacity
                            class="pt-3 pr-8 text-[14.5px] text-muted leading-relaxed"
                            @if ($idx !== 0) style="display: none;" @endif
                        >
                            {{ $item['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-14 pt-8 border-t border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-[14px] text-muted">
                    Besoin d'en savoir plus sur les licences autorisées ou le parcours de dépôt ?
                </p>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('pages.how-it-works') }}" class="px-4 py-2 rounded-lg border border-hairline bg-paper hover:border-ink/30 text-[13.5px] font-medium text-ink transition-colors">
                        Comment ça marche
                    </a>
                    <a href="{{ route('pages.licenses') }}" class="px-4 py-2 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors">
                        Charte des licences
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
