@props([
    'pdfUrl',
    'progressUrl' => '',
    'initialPage' => 1,
    'showThemes' => false,
    'compact' => false,
])

@php
    $navBtnClasses = $compact
        ? 'px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100'
        : 'px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100';
    $zoomBtnClasses = $compact
        ? 'px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100'
        : 'px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100';
    $fullscreenBtnClasses = $compact
        ? 'px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100'
        : 'px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100';
    $pageTextClasses = $compact ? 'text-xs text-slate-600' : 'text-sm text-slate-600';
    $pageInputClasses = $compact
        ? 'w-14 mx-1 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-xs'
        : 'w-16 mx-1 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-sm';
    $stageClasses = $compact
        ? 'reader-light p-5 flex flex-col items-center justify-center overflow-auto min-h-[65vh] transition-colors'
        : 'reader-light p-6 flex flex-col items-center justify-center overflow-auto min-h-[70vh] transition-colors';
    $loadingText = $compact ? "Chargement de l'aperçu PDF…" : 'Chargement du document PDF…';
@endphp

<div
    id="pdf-reader-root"
    data-pdf-url="{{ $pdfUrl }}"
    data-progress-url="{{ $progressUrl }}"
    data-initial-page="{{ $initialPage }}"
    data-theme="light"
    {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200 overflow-hidden']) }}
>
    <div class="px-4 py-3 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
        <!-- Navigation de pages -->
        <div class="flex items-center gap-2">
            <button type="button" id="pdf-prev" class="{{ $navBtnClasses }}">
                Précédent
            </button>
            <span class="{{ $pageTextClasses }}">
                Page
                <input
                    id="pdf-page-input"
                    type="number"
                    min="1"
                    value="{{ $initialPage }}"
                    aria-label="Numéro de page"
                    class="{{ $pageInputClasses }}"
                >
                / <span id="pdf-page-count">-</span>
            </span>
            <button type="button" id="pdf-next" class="{{ $navBtnClasses }}">
                Suivant
            </button>
        </div>

        @if ($showThemes)
            <!-- Modes de lecture : Clair / Sépia / Sombre -->
            <div class="flex items-center gap-1.5" role="group" aria-label="Mode d'affichage du lecteur">
                <button type="button" data-reader-theme="light" aria-pressed="true" class="px-2.5 py-1.5 rounded-lg border border-indigo-600 bg-indigo-600 text-white text-xs font-semibold transition-colors">
                    Clair
                </button>
                <button type="button" data-reader-theme="sepia" aria-pressed="false" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors">
                    Sépia
                </button>
                <button type="button" data-reader-theme="dark" aria-pressed="false" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100 transition-colors">
                    Sombre
                </button>
            </div>
        @endif

        <!-- Zoom & Plein écran -->
        <div class="flex items-center {{ $compact ? 'gap-1.5' : 'gap-2' }}">
            <button type="button" id="pdf-zoom-out" aria-label="Zoom arrière" class="{{ $zoomBtnClasses }}">-</button>
            <span id="pdf-zoom-label" class="text-xs font-semibold text-slate-600 {{ $compact ? 'w-11' : 'w-12' }} text-center">120%</span>
            <button type="button" id="pdf-zoom-in" aria-label="Zoom avant" class="{{ $zoomBtnClasses }}">+</button>
            <button type="button" id="pdf-fullscreen" class="{{ $fullscreenBtnClasses }}">
                Plein écran
            </button>
        </div>
    </div>

    <div id="pdf-stage" class="{{ $stageClasses }}">
        <p id="pdf-status" class="text-sm text-slate-500 mb-3">{{ $loadingText }}</p>
        <canvas id="pdf-canvas" class="shadow-md bg-white max-w-full"></canvas>
    </div>
</div>
