import * as pdfjsLib from 'pdfjs-dist';
import pdfjsWorker from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfjsWorker;

window.pdfjsLib = pdfjsLib;

const initPdfReader = async () => {
    const root = document.getElementById('pdf-reader-root');
    if (!root) {
        return;
    }

    const canvas = document.getElementById('pdf-canvas');
    const stage = document.getElementById('pdf-stage');
    const pageInput = document.getElementById('pdf-page-input');
    const pageCountEl = document.getElementById('pdf-page-count');
    const zoomLabel = document.getElementById('pdf-zoom-label');
    const statusEl = document.getElementById('pdf-status');
    const themeButtons = root.querySelectorAll('[data-reader-theme]');

    if (!canvas) {
        return;
    }

    const ctx = canvas.getContext('2d');
    const pdfUrl = root.dataset.pdfUrl;
    const progressUrl = root.dataset.progressUrl;
    let currentPage = Math.max(1, parseInt(root.dataset.initialPage || '1', 10));
    let scale = 1.2;
    let pdfDoc = null;
    let renderTask = null;
    let saveTimer = null;

    const applyTheme = (theme) => {
        const validThemes = ['light', 'sepia', 'dark'];
        const selected = validThemes.includes(theme) ? theme : 'light';

        root.dataset.theme = selected;
        if (stage) {
            stage.classList.remove('reader-light', 'reader-sepia', 'reader-dark');
            stage.classList.add(`reader-${selected}`);
        }

        themeButtons.forEach((btn) => {
            const active = btn.dataset.readerTheme === selected;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.classList.toggle('bg-indigo-600', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('border-indigo-600', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-slate-700', !active);
            btn.classList.toggle('border-slate-200', !active);
        });
    };

    themeButtons.forEach((btn) => {
        btn.addEventListener('click', () => applyTheme(btn.dataset.readerTheme));
    });
    applyTheme('light');

    const syncProgress = () => {
        if (!progressUrl || !pdfDoc) {
            return;
        }

        clearTimeout(saveTimer);
        saveTimer = setTimeout(() => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            fetch(progressUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    current_page: currentPage,
                    total_pages: pdfDoc.numPages,
                }),
            }).catch(() => {});
        }, 400);
    };

    const renderPage = async (num) => {
        if (!pdfDoc) {
            return;
        }

        currentPage = Math.min(pdfDoc.numPages, Math.max(1, num));
        if (pageInput) {
            pageInput.value = String(currentPage);
        }

        if (renderTask) {
            renderTask.cancel();
        }

        const page = await pdfDoc.getPage(currentPage);
        const viewport = page.getViewport({ scale });
        canvas.width = viewport.width;
        canvas.height = viewport.height;

        renderTask = page.render({ canvasContext: ctx, viewport });
        try {
            await renderTask.promise;
        } catch (error) {
            if (error?.name !== 'RenderingCancelledException') {
                throw error;
            }
            return;
        }

        syncProgress();
    };

    try {
        pdfDoc = await pdfjsLib.getDocument({
            url: pdfUrl,
            isEvalSupported: false,
        }).promise;

        if (pageCountEl) {
            pageCountEl.textContent = String(pdfDoc.numPages);
        }
        if (pageInput) {
            pageInput.max = String(pdfDoc.numPages);
        }
        if (statusEl) {
            statusEl.classList.add('hidden');
        }

        await renderPage(currentPage);
    } catch {
        if (statusEl) {
            statusEl.textContent = 'Impossible de charger ce document PDF.';
            statusEl.classList.remove('hidden');
        }
    }

    document.getElementById('pdf-prev')?.addEventListener('click', () => renderPage(currentPage - 1));
    document.getElementById('pdf-next')?.addEventListener('click', () => renderPage(currentPage + 1));
    pageInput?.addEventListener('change', () => renderPage(parseInt(pageInput.value, 10) || 1));

    document.getElementById('pdf-zoom-in')?.addEventListener('click', () => {
        scale = Math.min(2.5, +(scale + 0.2).toFixed(1));
        if (zoomLabel) {
            zoomLabel.textContent = `${Math.round(scale * 100)}%`;
        }
        renderPage(currentPage);
    });

    document.getElementById('pdf-zoom-out')?.addEventListener('click', () => {
        scale = Math.max(0.6, +(scale - 0.2).toFixed(1));
        if (zoomLabel) {
            zoomLabel.textContent = `${Math.round(scale * 100)}%`;
        }
        renderPage(currentPage);
    });

    document.getElementById('pdf-fullscreen')?.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            root.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPdfReader);
} else {
    initPdfReader();
}
