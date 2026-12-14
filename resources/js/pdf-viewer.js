
import * as pdfjsLib from 'pdfjs-dist';
import pdfWorker from 'pdfjs-dist/build/pdf.worker.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorker;

let currentZoom = 1;
let pdfContainer = null;

export async function renderPdf(url, container) {
    if (!url) {
        throw new Error('PDF URL is missing.');
    }

    if (!container) {
        throw new Error('PDF preview container was not found.');
    }

    pdfContainer = container;
    currentZoom = 1;

    const loadingTask = pdfjsLib.getDocument({
        url: url,
    });

    const pdf = await loadingTask.promise;

    container.innerHTML = '';

    for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
        const page = await pdf.getPage(pageNumber);

        const viewport = page.getViewport({ scale: 1.5 });

        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');

        canvas.width = viewport.width;
        canvas.height = viewport.height;

        canvas.style.width = '100%';
        canvas.style.height = 'auto';
        canvas.style.display = 'block';

        const pageWrapper = document.createElement('div');

        pageWrapper.className = 'relative w-full mb-6 bg-white shadow-sm';
        pageWrapper.dataset.page = pageNumber;

        pageWrapper.appendChild(canvas);
        container.appendChild(pageWrapper);

        await page.render({
            canvasContext: context,
            viewport: viewport,
        }).promise;
    }

    return pdf.numPages;
}

export function setPdfZoom(zoom) {
    if (!pdfContainer) {
        return;
    }

    currentZoom = Math.min(3, Math.max(0.5, zoom));

    const pages = pdfContainer.querySelectorAll('[data-page]');

    pages.forEach(page => {
        page.style.width = `${currentZoom * 100}%`;
    });
}

window.setPdfZoom = setPdfZoom;
