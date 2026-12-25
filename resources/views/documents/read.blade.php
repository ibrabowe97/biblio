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
        data-pdf-url="{{ route('documents.pdf', $document) }}"
        data-progress-url="{{ auth()->check() ? route('history.store', $document) : '' }}"
        data-initial-page="{{ $initialPage }}"
        class="bg-white rounded-2xl border border-slate-200 overflow-hidden"
    >
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <button type="button" id="pdf-prev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium hover:bg-slate-100">
                    Précédent
                </button>
                <span class="text-sm text-slate-600">
                    Page
                    <input id="pdf-page-input" type="number" min="1" value="{{ $initialPage }}" class="w-16 mx-1 rounded-lg border border-slate-300 px-2 py-1 text-center text-sm">
                    / <span id="pdf-page-count">-</span>
                </span>
                <button type="button" id="pdf-next" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium hover:bg-slate-100">
                    Suivant
                </button>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="pdf-zoom-out" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium hover:bg-slate-100">-</button>
                <span id="pdf-zoom-label" class="text-xs font-semibold text-slate-600 w-12 text-center">120%</span>
                <button type="button" id="pdf-zoom-in" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium hover:bg-slate-100">+</button>
                <button type="button" id="pdf-fullscreen" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-sm font-medium hover:bg-slate-100">
                    Plein écran
                </button>
            </div>
        </div>

        <div class="p-6 bg-slate-100 flex justify-center overflow-auto min-h-[70vh]">
            <canvas id="pdf-canvas" class="shadow-md bg-white max-w-full"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const root = document.getElementById('pdf-reader-root');
            const canvas = document.getElementById('pdf-canvas');
            const ctx = canvas.getContext('2d');
            const pageInput = document.getElementById('pdf-page-input');
            const pageCountEl = document.getElementById('pdf-page-count');
            const zoomLabel = document.getElementById('pdf-zoom-label');

            const pdfUrl = root.dataset.pdfUrl;
            const progressUrl = root.dataset.progressUrl;
            let currentPage = Math.max(1, parseInt(root.dataset.initialPage || '1', 10));
            let scale = 1.2;
            let pdfDoc = null;
            let saveTimer = null;

            const syncProgress = () => {
                if (!progressUrl || !pdfDoc) return;
                clearTimeout(saveTimer);
                saveTimer = setTimeout(() => {
                    fetch(progressUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            current_page: currentPage,
                            total_pages: pdfDoc.numPages,
                        }),
                    });
                }, 400);
            };

            const renderPage = async (num) => {
                if (!pdfDoc) return;
                currentPage = Math.min(pdfDoc.numPages, Math.max(1, num));
                pageInput.value = currentPage;
                const page = await pdfDoc.getPage(currentPage);
                const viewport = page.getViewport({ scale });
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                await page.render({ canvasContext: ctx, viewport }).promise;
                syncProgress();
            };

            if (window.pdfjsLib) {
                pdfDoc = await window.pdfjsLib.getDocument(pdfUrl).promise;
                pageCountEl.textContent = pdfDoc.numPages;
                pageInput.max = pdfDoc.numPages;
                await renderPage(currentPage);
            }

            document.getElementById('pdf-prev').addEventListener('click', () => renderPage(currentPage - 1));
            document.getElementById('pdf-next').addEventListener('click', () => renderPage(currentPage + 1));
            pageInput.addEventListener('change', () => renderPage(parseInt(pageInput.value, 10) || 1));
            document.getElementById('pdf-zoom-in').addEventListener('click', () => {
                scale = Math.min(2.5, +(scale + 0.2).toFixed(1));
                zoomLabel.textContent = Math.round(scale * 100) + '%';
                renderPage(currentPage);
            });
            document.getElementById('pdf-zoom-out').addEventListener('click', () => {
                scale = Math.max(0.6, +(scale - 0.2).toFixed(1));
                zoomLabel.textContent = Math.round(scale * 100) + '%';
                renderPage(currentPage);
            });
            document.getElementById('pdf-fullscreen').addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    root.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            });
        });
    </script>
@endpush
