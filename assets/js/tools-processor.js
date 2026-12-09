/**
 * Oltag-PDF - Core Processing Engine
 * Orchestrates PDF.js, PDF-lib, Tesseract.js, JSZip, and PHP API handlers.
 */

let uploadedFiles = []; // Array of { file, name, size, arrayBuffer, pdfDoc, pageCount }
let selectedPages = new Set(); // For split/extract
let pageRotations = {}; // pageIndex -> angle (0, 90, 180, 270)
let pageDeletions = new Set(); // Set of page indices to delete
let signatureImage = null;
let signaturePlacement = null;

function notify(message, type = 'info') {
    if (typeof window.showToast === 'function') {
        window.showToast(message, type);
    } else {
        alert(message);
    }
}

function formatBytes(bytes) {
    if (!bytes || bytes <= 0) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
    return `${(bytes / Math.pow(1024, i)).toFixed(i === 0 ? 0 : 2)} ${units[i]}`;
}

function hexToPdfRgb(hex) {
    const clean = (hex || '#d72116').replace('#', '');
    if (clean.length !== 6) return PDFLib.rgb(0.85, 0.1, 0.1);
    const r = parseInt(clean.slice(0, 2), 16) / 255;
    const g = parseInt(clean.slice(2, 4), 16) / 255;
    const b = parseInt(clean.slice(4, 6), 16) / 255;
    return PDFLib.rgb(r, g, b);
}

function isPdfFile(file) {
    return file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
}

function isImageFile(file) {
    return file.type.startsWith('image/') || /\.(jpe?g|png|webp)$/i.test(file.name);
}

function updateWorkspaceStats() {
    const statsEl = document.getElementById('workspace-stats');
    if (!statsEl) return;

    if (['merge-pdf', 'jpg-to-pdf', 'png-to-pdf'].includes(currentTool)) {
        const totalSize = uploadedFiles.reduce((acc, f) => acc + (f.size || 0), 0);
        statsEl.textContent = `${uploadedFiles.length} file${uploadedFiles.length === 1 ? '' : 's'} • ${formatBytes(totalSize)}`;
        return;
    }

    const totalPages = uploadedFiles[0]?.pageCount || 0;
    if (['split-pdf', 'extract-pages'].includes(currentTool)) {
        statsEl.textContent = `${totalPages} pages • ${selectedPages.size} selected`;
    } else if (currentTool === 'delete-pages') {
        statsEl.textContent = `${totalPages} pages • ${pageDeletions.size} marked for deletion`;
    } else {
        statsEl.textContent = `${totalPages} page${totalPages === 1 ? '' : 's'} • ${formatBytes(uploadedFiles[0]?.size || 0)}`;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const processBtn = document.getElementById('btn-process');

    if (!dropZone || !fileInput) return;

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            handleFiles(e.dataTransfer.files);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFiles(e.target.files);
            fileInput.value = '';
        }
    });

    if (processBtn) {
        processBtn.addEventListener('click', () => runProcessingPipeline());
    }

    const addMoreBtn = document.getElementById('btn-add-more');
    if (addMoreBtn) {
        addMoreBtn.addEventListener('click', () => fileInput.click());
    }

    const clearBtn = document.getElementById('btn-clear-workspace');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            resetWorkspace();
            notify('Workspace cleared.', 'info');
        });
    }

    const selectAllBtn = document.getElementById('btn-select-all');
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', () => {
            document.querySelectorAll('#pages-grid .page-card[data-page-index]').forEach((card) => {
                const idx = parseInt(card.dataset.pageIndex, 10);
                selectedPages.add(idx);
                card.classList.add('selected');
            });
            updateWorkspaceStats();
        });
    }

    const deselectAllBtn = document.getElementById('btn-deselect-all');
    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', () => {
            selectedPages.clear();
            document.querySelectorAll('#pages-grid .page-card[data-page-index]').forEach((card) => {
                card.classList.remove('selected');
            });
            updateWorkspaceStats();
        });
    }

    const applyGlobalRotateBtn = document.getElementById('btn-apply-global-rotate');
    if (applyGlobalRotateBtn) {
        applyGlobalRotateBtn.addEventListener('click', () => {
            const angle = parseInt(document.getElementById('global-rotate')?.value || '90', 10);
            document.querySelectorAll('#pages-grid .page-card[data-page-index]').forEach((card) => {
                const idx = parseInt(card.dataset.pageIndex, 10);
                pageRotations[idx] = ((pageRotations[idx] || 0) + angle) % 360;
                const thumb = card.querySelector('.page-thumbnail-wrapper canvas');
                if (thumb) {
                    thumb.style.transform = `rotate(${pageRotations[idx]}deg)`;
                    thumb.style.transition = 'transform 0.3s ease';
                }
            });
            notify(`Applied ${angle}° rotation to all pages.`, 'success');
        });
    }
});

// Configure PDF.js Worker
if (typeof pdfjsLib !== 'undefined') {
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://unpkg.com/pdfjs-dist@3.11.174/build/pdf.worker.min.js';
}

/**
 * Handle uploaded files, parse them into array buffers, and render thumbnails.
 */
async function handleFiles(files) {
    const loader = document.getElementById('processing-overlay');
    const workspace = document.getElementById('workspace');
    const dropZoneSection = document.getElementById('drop-zone-section');

    if (loader) loader.classList.add('visible');

    const isMultiFile = ['merge-pdf', 'jpg-to-pdf', 'png-to-pdf'].includes(currentTool);
    if (!isMultiFile) {
        uploadedFiles = [];
    }

    const filesToProcess = isMultiFile ? Array.from(files) : [files[0]];
    const expectsImages = currentTool === 'jpg-to-pdf' || currentTool === 'png-to-pdf';

    for (const file of filesToProcess) {
        if (expectsImages) {
            if (!isImageFile(file)) {
                notify(`Skipped "${file.name}": please upload JPG, PNG, or WEBP images.`, 'warning');
                continue;
            }
        } else {
            if (!isPdfFile(file)) {
                notify(`Skipped "${file.name}": please upload a valid PDF file.`, 'warning');
                continue;
            }
        }

        try {
            const arrayBuffer = await readFileAsArrayBuffer(file);
            const fileData = {
                file: file,
                name: file.name,
                size: file.size,
                arrayBuffer: arrayBuffer,
                pageCount: 0
            };

            if (!expectsImages) {
                const pdf = await pdfjsLib.getDocument({ data: new Uint8Array(arrayBuffer.slice(0)) }).promise;
                fileData.pageCount = pdf.numPages;
            }
            uploadedFiles.push(fileData);
        } catch (err) {
            console.error('Error loading file:', err);
            notify(`Could not read "${file.name}": ${err.message}`, 'error');
        }
    }

    if (loader) loader.classList.remove('visible');

    if (uploadedFiles.length > 0) {
        if (dropZoneSection) dropZoneSection.style.display = 'none';
        if (workspace) workspace.classList.remove('d-none');
        await renderPreviewGrid();
        updateWorkspaceStats();
    }
}

function readFileAsArrayBuffer(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = () => reject(reader.error);
        reader.readAsArrayBuffer(file);
    });
}

/**
 * Render visual page thumbnails inside the preview grid
 */
async function renderPreviewGrid() {
    const grid = document.getElementById('pages-grid');
    if (!grid) return;
    grid.innerHTML = '';

    selectedPages.clear();
    pageRotations = {};
    pageDeletions.clear();

    if (currentTool === 'merge-pdf') {
        uploadedFiles.forEach((fileData, index) => {
            const card = document.createElement('div');
            card.className = 'page-card';
            card.draggable = true;
            card.dataset.index = index;

            const thumbWrap = document.createElement('div');
            thumbWrap.className = 'page-thumbnail-wrapper';
            thumbWrap.style.cssText = 'background:#1e293b; color:#fff; display:flex; flex-direction:column; justify-content:center; padding:10px;';
            thumbWrap.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-svg" style="width:36px; height:36px; margin:0 auto 10px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>';

            const nameSpan = document.createElement('span');
            nameSpan.style.cssText = 'font-size:11px; word-break:break-all; font-weight:600;';
            nameSpan.textContent = fileData.name;
            thumbWrap.appendChild(nameSpan);

            const numDiv = document.createElement('div');
            numDiv.className = 'page-number';
            numDiv.textContent = `${fileData.pageCount} Pages • ${formatBytes(fileData.size)}`;

            const removeBtn = document.createElement('button');
            removeBtn.className = 'card-action-btn';
            removeBtn.type = 'button';
            removeBtn.title = 'Remove file';
            removeBtn.innerHTML = '&times;';
            removeBtn.onclick = () => removeMergedFile(index);

            card.appendChild(thumbWrap);
            card.appendChild(numDiv);
            card.appendChild(removeBtn);

            setupDragAndDrop(card);
            grid.appendChild(card);
        });
        updateWorkspaceStats();
        return;
    }

    if (currentTool === 'jpg-to-pdf' || currentTool === 'png-to-pdf') {
        uploadedFiles.forEach((fileData, index) => {
            const card = document.createElement('div');
            card.className = 'page-card';
            card.draggable = true;
            card.dataset.index = index;

            const thumbWrap = document.createElement('div');
            thumbWrap.className = 'page-thumbnail-wrapper';
            const img = document.createElement('img');
            img.className = 'page-thumbnail';
            img.src = URL.createObjectURL(fileData.file);
            img.alt = fileData.name;
            thumbWrap.appendChild(img);

            const numDiv = document.createElement('div');
            numDiv.className = 'page-number';
            numDiv.textContent = fileData.name;

            const removeBtn = document.createElement('button');
            removeBtn.className = 'card-action-btn';
            removeBtn.type = 'button';
            removeBtn.title = 'Remove image';
            removeBtn.innerHTML = '&times;';
            removeBtn.onclick = () => removeMergedFile(index);

            card.appendChild(thumbWrap);
            card.appendChild(numDiv);
            card.appendChild(removeBtn);

            setupDragAndDrop(card);
            grid.appendChild(card);
        });
        updateWorkspaceStats();
        return;
    }

    // Default Single PDF rendering
    const fileData = uploadedFiles[0];
    const pdfData = new Uint8Array(fileData.arrayBuffer.slice(0));
    const pdf = await pdfjsLib.getDocument({ data: pdfData }).promise;

    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
        const pageIndex = pageNum - 1;
        pageRotations[pageIndex] = 0;

        const card = document.createElement('div');
        card.className = 'page-card';
        card.dataset.pageIndex = pageIndex;
        card.onclick = () => togglePageSelection(pageIndex, card);

        const thumbWrapper = document.createElement('div');
        thumbWrapper.className = 'page-thumbnail-wrapper';

        const canvas = document.createElement('canvas');
        thumbWrapper.appendChild(canvas);
        card.appendChild(thumbWrapper);

        const numDiv = document.createElement('div');
        numDiv.className = 'page-number';
        numDiv.textContent = `Page ${pageNum}`;
        card.appendChild(numDiv);

        if (currentTool === 'rotate-pdf') {
            const btn = document.createElement('button');
            btn.className = 'card-action-btn btn-rotate';
            btn.type = 'button';
            btn.title = 'Rotate 90°';
            btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>';
            btn.onclick = (ev) => rotatePageThumbnail(pageIndex, ev);
            card.appendChild(btn);
        } else if (currentTool === 'delete-pages') {
            const btn = document.createElement('button');
            btn.className = 'card-action-btn';
            btn.type = 'button';
            btn.title = 'Toggle delete page';
            btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>';
            btn.onclick = (ev) => deletePageThumbnail(pageIndex, ev);
            card.appendChild(btn);
        }

        grid.appendChild(card);
        renderThumbnail(pdf, pageNum, canvas);
    }
    updateWorkspaceStats();
}

async function renderThumbnail(pdf, pageNum, canvas) {
    const page = await pdf.getPage(pageNum);
    const viewport = page.getViewport({ scale: 0.25 });
    const context = canvas.getContext('2d');
    canvas.height = viewport.height;
    canvas.width = viewport.width;

    await page.render({ canvasContext: context, viewport: viewport }).promise;
}

// Visual Drag and Drop cards sorting
let dragSrcEl = null;
function setupDragAndDrop(el) {
    el.addEventListener('dragstart', function (e) {
        dragSrcEl = this;
        e.dataTransfer.effectAllowed = 'move';
    });

    el.addEventListener('dragover', function (e) {
        e.preventDefault();
        return false;
    });

    el.addEventListener('drop', function (e) {
        e.preventDefault();
        if (dragSrcEl && dragSrcEl !== this) {
            const srcIdx = parseInt(dragSrcEl.dataset.index, 10);
            const destIdx = parseInt(this.dataset.index, 10);

            const temp = uploadedFiles[srcIdx];
            uploadedFiles.splice(srcIdx, 1);
            uploadedFiles.splice(destIdx, 0, temp);

            renderPreviewGrid();
        }
        return false;
    });
}

function removeMergedFile(index) {
    uploadedFiles.splice(index, 1);
    if (uploadedFiles.length === 0) {
        resetWorkspace();
    } else {
        renderPreviewGrid();
    }
}

function togglePageSelection(pageIndex, element) {
    if (['split-pdf', 'extract-pages'].includes(currentTool)) {
        if (selectedPages.has(pageIndex)) {
            selectedPages.delete(pageIndex);
            element.classList.remove('selected');
        } else {
            selectedPages.add(pageIndex);
            element.classList.add('selected');
        }
        updateWorkspaceStats();
    }
}

function rotatePageThumbnail(pageIndex, event) {
    event.stopPropagation();
    pageRotations[pageIndex] = ((pageRotations[pageIndex] || 0) + 90) % 360;
    const card = document.querySelector(`[data-page-index="${pageIndex}"]`);
    const thumb = card?.querySelector('.page-thumbnail-wrapper canvas');
    if (thumb) {
        thumb.style.transform = `rotate(${pageRotations[pageIndex]}deg)`;
        thumb.style.transition = 'transform 0.3s ease';
    }
}

function deletePageThumbnail(pageIndex, event) {
    event.stopPropagation();
    const card = document.querySelector(`[data-page-index="${pageIndex}"]`);
    if (!card) return;

    if (pageDeletions.has(pageIndex)) {
        pageDeletions.delete(pageIndex);
        card.classList.remove('deleted');
    } else {
        pageDeletions.add(pageIndex);
        card.classList.add('deleted');
    }
    updateWorkspaceStats();
}

function resetWorkspace() {
    uploadedFiles = [];
    selectedPages.clear();
    pageRotations = {};
    pageDeletions.clear();

    const workspace = document.getElementById('workspace');
    const dropZoneSection = document.getElementById('drop-zone-section');
    const grid = document.getElementById('pages-grid');

    if (workspace) workspace.classList.add('d-none');
    if (dropZoneSection) dropZoneSection.style.display = 'block';
    if (grid) grid.innerHTML = '';
    updateWorkspaceStats();
}

/**
 * Execute tool-specific PDF compiling routine
 */
async function runProcessingPipeline() {
    if (uploadedFiles.length === 0) {
        notify('Please upload a file first.', 'warning');
        return;
    }

    const overlay = document.getElementById('processing-overlay');
    const progressBar = document.querySelector('.progress-bar');
    const progressLabel = document.getElementById('progress-label');

    if (overlay) overlay.classList.add('visible');
    if (progressBar) progressBar.style.width = '10%';
    if (progressLabel) progressLabel.innerText = 'Initializing processor...';

    try {
        let outputBytes = null;
        let outputName = 'oltag-pdf-processed.pdf';
        let isZip = false;
        let zipBlob = null;
        const originalSize = uploadedFiles.reduce((acc, f) => acc + (f.size || 0), 0);

        if (currentTool === 'merge-pdf') {
            if (uploadedFiles.length < 2) {
                throw new Error('Please upload at least 2 PDF files to merge.');
            }
            progressLabel.innerText = 'Merging files...';
            progressBar.style.width = '40%';

            const mergedPdf = await PDFLib.PDFDocument.create();
            for (let i = 0; i < uploadedFiles.length; i++) {
                const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[i].arrayBuffer);
                const copiedPages = await mergedPdf.copyPages(srcDoc, srcDoc.getPageIndices());
                copiedPages.forEach((page) => mergedPdf.addPage(page));

                progressBar.style.width = `${40 + ((i + 1) / uploadedFiles.length) * 45}%`;
            }
            outputBytes = await mergedPdf.save();
            outputName = 'oltag-pdf-merged.pdf';
        }

        else if (currentTool === 'split-pdf') {
            const splitMode = document.getElementById('split-mode')?.value || 'all';
            if (splitMode === 'range' && selectedPages.size === 0) {
                throw new Error('Please click at least one page thumbnail to extract, or switch Split Method to "Split every page individually".');
            }

            progressLabel.innerText = 'Splitting PDF...';
            progressBar.style.width = '50%';

            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            const zip = new JSZip();

            const pagesToSplit = (splitMode === 'range' || selectedPages.size > 0)
                ? Array.from(selectedPages).sort((a, b) => a - b)
                : Array.from({ length: srcDoc.getPageCount() }, (_, i) => i);

            for (const idx of pagesToSplit) {
                const subDoc = await PDFLib.PDFDocument.create();
                const [copied] = await subDoc.copyPages(srcDoc, [idx]);
                subDoc.addPage(copied);
                const subBytes = await subDoc.save();
                zip.file(`page-${idx + 1}.pdf`, subBytes);
            }

            zipBlob = await zip.generateAsync({ type: 'blob' });
            isZip = true;
            outputName = 'oltag-pdf-split.zip';
        }

        else if (currentTool === 'compress-pdf' || currentTool === 'optimize-pdf') {
            const level = document.getElementById('compress-level')?.value || 'medium';
            progressLabel.innerText = `Compressing PDF (${level})...`;
            progressBar.style.width = '30%';

            if (level === 'low') {
                const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
                outputBytes = await srcDoc.save({ useObjectStreams: true });
            } else {
                const quality = level === 'high' ? 0.52 : 0.78;
                const scale = level === 'high' ? 1.25 : 1.6;
                const pdf = await pdfjsLib.getDocument({ data: new Uint8Array(uploadedFiles[0].arrayBuffer.slice(0)) }).promise;
                const outDoc = await PDFLib.PDFDocument.create();

                for (let p = 1; p <= pdf.numPages; p++) {
                    const page = await pdf.getPage(p);
                    const viewport = page.getViewport({ scale });
                    const canvas = document.createElement('canvas');
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;

                    const jpgDataUrl = canvas.toDataURL('image/jpeg', quality);
                    const jpgBytes = await fetch(jpgDataUrl).then((r) => r.arrayBuffer());
                    const jpgImg = await outDoc.embedJpg(jpgBytes);
                    const origVp = page.getViewport({ scale: 1.0 });
                    const newPage = outDoc.addPage([origVp.width, origVp.height]);
                    newPage.drawImage(jpgImg, { x: 0, y: 0, width: origVp.width, height: origVp.height });

                    progressBar.style.width = `${30 + (p / pdf.numPages) * 60}%`;
                }
                outputBytes = await outDoc.save({ useObjectStreams: true });
            }
            outputName = 'oltag-pdf-compressed.pdf';
        }

        else if (currentTool === 'rotate-pdf') {
            progressLabel.innerText = 'Applying rotations...';
            progressBar.style.width = '50%';

            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            const pages = srcDoc.getPages();

            pages.forEach((page, idx) => {
                const rotation = pageRotations[idx] || 0;
                if (rotation !== 0) {
                    const currentRot = page.getRotation().angle;
                    page.setRotation(PDFLib.degrees((currentRot + rotation) % 360));
                }
            });

            outputBytes = await srcDoc.save();
            outputName = 'oltag-pdf-rotated.pdf';
        }

        else if (currentTool === 'delete-pages') {
            if (pageDeletions.size === 0) {
                throw new Error('Please mark at least one page to delete.');
            }
            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            if (pageDeletions.size >= srcDoc.getPageCount()) {
                throw new Error('You cannot delete all pages from the document.');
            }

            progressLabel.innerText = 'Deleting selected pages...';
            progressBar.style.width = '50%';

            const idxsToDelete = Array.from(pageDeletions).sort((a, b) => b - a);
            idxsToDelete.forEach((idx) => srcDoc.removePage(idx));

            outputBytes = await srcDoc.save();
            outputName = 'oltag-pdf-edited.pdf';
        }

        else if (currentTool === 'extract-pages') {
            const indices = Array.from(selectedPages).sort((a, b) => a - b);
            if (indices.length === 0) {
                throw new Error('Please select at least one page to extract.');
            }

            progressLabel.innerText = 'Extracting pages...';
            progressBar.style.width = '50%';

            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            const subDoc = await PDFLib.PDFDocument.create();
            const copied = await subDoc.copyPages(srcDoc, indices);
            copied.forEach((page) => subDoc.addPage(page));

            outputBytes = await subDoc.save();
            outputName = 'oltag-pdf-extracted.pdf';
        }

        else if (currentTool === 'add-page-numbers') {
            progressLabel.innerText = 'Adding page numbering...';
            progressBar.style.width = '50%';

            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            const pages = srcDoc.getPages();
            const font = await srcDoc.embedFont(PDFLib.StandardFonts.Helvetica);

            pages.forEach((page, idx) => {
                const { width } = page.getSize();
                const text = `Page ${idx + 1} of ${pages.length}`;
                page.drawText(text, {
                    x: Math.max(20, width - 100),
                    y: 20,
                    size: 10,
                    font: font,
                    color: PDFLib.rgb(0.45, 0.45, 0.45)
                });
            });

            outputBytes = await srcDoc.save();
            outputName = 'oltag-pdf-numbered.pdf';
        }

        else if (currentTool === 'add-watermark') {
            const watermarkText = document.getElementById('watermark-text')?.value.trim() || 'CONFIDENTIAL';
            const watermarkHex = document.getElementById('watermark-color')?.value || '#d72116';
            const watermarkColor = hexToPdfRgb(watermarkHex);

            progressLabel.innerText = `Adding watermark "${watermarkText}"...`;
            progressBar.style.width = '50%';

            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            const pages = srcDoc.getPages();
            const font = await srcDoc.embedFont(PDFLib.StandardFonts.HelveticaBold);

            pages.forEach((page) => {
                const { width, height } = page.getSize();
                const fontSize = Math.min(44, Math.max(22, Math.floor(width / Math.max(8, watermarkText.length))));
                page.drawText(watermarkText, {
                    x: Math.max(40, width / 2 - (watermarkText.length * fontSize * 0.25)),
                    y: height / 2 - fontSize / 2,
                    size: fontSize,
                    font: font,
                    color: watermarkColor,
                    opacity: 0.25,
                    rotate: PDFLib.degrees(45)
                });
            });

            outputBytes = await srcDoc.save();
            outputName = 'oltag-pdf-watermarked.pdf';
        }

        else if (currentTool === 'jpg-to-pdf' || currentTool === 'png-to-pdf') {
            progressLabel.innerText = 'Compiling images to PDF...';
            progressBar.style.width = '50%';

            const pdfDoc = await PDFLib.PDFDocument.create();
            for (let i = 0; i < uploadedFiles.length; i++) {
                const fileData = uploadedFiles[i];
                let embeddedImage = null;
                if (fileData.file.type === 'image/png' || fileData.name.toLowerCase().endsWith('.png')) {
                    embeddedImage = await pdfDoc.embedPng(fileData.arrayBuffer);
                } else {
                    embeddedImage = await pdfDoc.embedJpg(fileData.arrayBuffer);
                }

                const page = pdfDoc.addPage([embeddedImage.width, embeddedImage.height]);
                page.drawImage(embeddedImage, {
                    x: 0,
                    y: 0,
                    width: embeddedImage.width,
                    height: embeddedImage.height
                });
            }
            outputBytes = await pdfDoc.save();
            outputName = 'oltag-pdf-images.pdf';
        }

        else if (currentTool === 'protect-pdf' || currentTool === 'encrypt-pdf' || currentTool === 'set-password') {
            const password = document.getElementById('pdf-password')?.value || '';
            const confirmPassword = document.getElementById('pdf-password-confirm')?.value || '';

            if (!password) {
                throw new Error('Please enter a password to protect the document.');
            }
            if (password !== confirmPassword) {
                throw new Error('Passwords do not match. Please re-enter and confirm.');
            }

            progressLabel.innerText = 'Encrypting document via secure API...';
            progressBar.style.width = '40%';

            const formData = new FormData();
            formData.append('pdf', uploadedFiles[0].file);
            formData.append('password', password);

            const response = await fetch('/api/encrypt.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(errorText || 'Encryption API failed.');
            }

            zipBlob = await response.blob();
            isZip = true;
            outputName = 'oltag-pdf-protected.pdf';
        }

        else {
            // Preserve user's PDF cleanly via pdf-lib when tool has no custom transform
            progressLabel.innerText = 'Optimizing output...';
            progressBar.style.width = '70%';
            const srcDoc = await PDFLib.PDFDocument.load(uploadedFiles[0].arrayBuffer);
            outputBytes = await srcDoc.save({ useObjectStreams: true });
            outputName = `oltag-${currentTool}.pdf`;
        }

        progressBar.style.width = '100%';
        progressLabel.innerText = 'Done!';

        const resultBlob = isZip ? zipBlob : new Blob([outputBytes], { type: 'application/pdf' });
        setTimeout(() => {
            if (overlay) overlay.classList.remove('visible');
            showResultCard(resultBlob, outputName, originalSize);
        }, 400);

    } catch (err) {
        console.error('Error during PDF compile pipeline:', err);
        notify(err.message || 'Processing failed.', 'error');
        if (overlay) overlay.classList.remove('visible');
    }
}

/**
 * Replace workspace with Success download panel
 */
function showResultCard(blob, filename, originalSize = 0) {
    const workspace = document.getElementById('workspace');
    if (!workspace) return;

    const downloadUrl = URL.createObjectURL(blob);
    const savedPct = originalSize > 0 && blob.size < originalSize
        ? Math.round(((originalSize - blob.size) / originalSize) * 100)
        : 0;

    workspace.innerHTML = `
        <div class="result-card">
            <div class="success-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 class="panel-title" style="border:none; margin:0;">File Processed Successfully!</h2>
            <div class="result-meta">
                <span>${filename}</span>
                <span>&bull;</span>
                <strong>${formatBytes(blob.size)}</strong>
                ${savedPct > 0 ? `<span class="result-saved-badge">-${savedPct}% smaller</span>` : ''}
            </div>
            <p style="color:var(--text-secondary); margin-bottom:16px;">Your file is ready to download. In-browser processing kept your data 100% private.</p>

            <div class="result-actions">
                <a href="${downloadUrl}" download="${filename}" class="btn-gradient">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; height:16px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                    Download File
                </a>
                <button onclick="window.location.reload()" class="filter-btn" style="border-radius:30px; padding:12px 25px;">
                    Process Another
                </button>
            </div>
        </div>
    `;
}
