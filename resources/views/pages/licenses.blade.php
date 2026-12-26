@extends('layouts.public')

@section('title', 'Charte des licences libres — '.$brand->name())

@section('content')
    <section class="pt-16 pb-14 sm:pt-24 sm:pb-16 border-b border-hairline bg-paper">
        <div class="max-w-4xl mx-auto px-5 sm:px-8">
            <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted mb-4">Engagement éditorial</p>
            <h1 class="font-editorial text-[36px] sm:text-[48px] font-normal text-ink leading-[1.1] tracking-[-0.02em]">
                Charte des <span class="italic text-editorial">licences libres.</span>
            </h1>
            <p class="mt-5 text-[16px] text-muted leading-relaxed max-w-2xl">
                {{ $brand->name() }} accueille exclusivement des documents placés sous une licence ouverte reconnue ou appartenant au domaine public. La licence applicable est affichée de façon visible sur chaque fiche d'ouvrage.
            </p>
        </div>
    </section>

    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-5 sm:px-8 space-y-8">
            @if ($licenses->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($licenses as $license)
                        <article class="p-6 rounded-xl bg-paper border border-hairline flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-start justify-between gap-3 mb-2">
                                    <h2 class="font-editorial text-[20px] text-ink leading-snug">{{ $license->name }}</h2>
                                    <span class="px-2.5 py-0.5 rounded border border-hairline bg-white text-[11px] font-medium text-ink shrink-0">
                                        {{ $license->code }}
                                    </span>
                                </div>
                                @if ($license->description)
                                    <p class="text-[14px] text-muted leading-relaxed">{{ $license->description }}</p>
                                @endif
                            </div>

                            @if ($license->url)
                                <div>
                                    <a
                                        href="{{ $license->url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 text-[13px] font-medium text-editorial hover:text-editorial-hover transition-colors"
                                    >
                                        Texte officiel de la licence
                                        <i data-lucide="external-link" stroke-width="1.6" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="p-6 rounded-xl bg-paper border border-hairline text-[14.5px] text-muted leading-relaxed">
                    Les licences ouvertes reconnues comprennent notamment <strong class="text-ink">CC BY 4.0, CC BY-SA 4.0, CC0, MIT, GNU FDL</strong> et le <strong class="text-ink">Domaine Public</strong>.
                </div>
            @endif

            <div class="pt-8 border-t border-hairline flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-5 text-[14px]">
                    <a href="{{ route('legal.cgu') }}" class="text-editorial hover:underline font-medium">
                        Conditions Générales d'Utilisation (CGU)
                    </a>
                    <a href="{{ route('legal.tos') }}" class="text-editorial hover:underline font-medium">
                        Conditions de Service (ToS)
                    </a>
                </div>
                <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-lg bg-ink hover:bg-editorial text-white text-[13.5px] font-medium transition-colors">
                    Explorer le catalogue
                </a>
            </div>
        </div>
    </section>
@endsection
