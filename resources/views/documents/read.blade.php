@extends('layouts.app')

@section('title', 'Lecture : '.$document->title.' — BiblioHub')
@section('page_title', $document->title)

@push('head')
    @vite(['resources/js/pdf-reader.js'])
@endpush

@section('topbar_actions')
    <a href="{{ route('documents.show', $document) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Fiche document</span>
    </a>
@endsection

@section('content')
    <div
        id="pdf-reader-root"
        data-pdf-url="{{ $pdfUrl }}"
        data-progress-url="{{ auth()->check() ? route('history.store', $document) : '' }}"
        data-initial-page="{{ $initialPage }}"
        data-theme="light"
        class="bg-white rounded-2xl border border-slate-200 overflow-hidden"
    >
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
            <!-- Navigation de pages -->
            <div class="flex items-center gap-2">
                <button type="button" id="pdf-prev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Précédent
                </button>
                <span class="text-sm text-slate-600">
                    Page
                    <input
                        id="pdf-page-input"
                        type="number"
                        min="1"
                        value="{{ $initialPage }}"
                        aria-label="Numéro de page"
                        class="w-16 mx-1 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-sm"
                    >
                    / <span id="pdf-page-count">-</span>
                </span>
                <button type="button" id="pdf-next" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Suivant
                </button>
            </div>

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

            <!-- Zoom & Plein écran -->
            <div class="flex items-center gap-2">
                <button type="button" id="pdf-zoom-out" aria-label="Zoom arrière" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100">-</button>
                <span id="pdf-zoom-label" class="text-xs font-semibold text-slate-600 w-12 text-center">120%</span>
                <button type="button" id="pdf-zoom-in" aria-label="Zoom avant" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100">+</button>
                <button type="button" id="pdf-fullscreen" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Plein écran
                </button>
            </div>
        </div>

        <div id="pdf-stage" class="reader-light p-6 flex flex-col items-center justify-center overflow-auto min-h-[70vh] transition-colors">
            <p id="pdf-status" class="text-sm text-slate-500 mb-3">Chargement du document PDF…</p>
            <canvas id="pdf-canvas" class="shadow-md bg-white max-w-full"></canvas>
        </div>
    </div>
@endsection
