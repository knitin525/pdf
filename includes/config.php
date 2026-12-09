<?php
/**
 * Oltag-PDF - App Configuration
 * Defines site configuration, categories, tool list metadata, and FAQ database.
 */

define('SITE_NAME', 'Oltag-PDF');
define('SITE_TAGLINE', 'Premium Deep-Space PDF Tools');
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $protocol . $domainName);
define('CONTACT_EMAIL', 'support@oltag-pdf.com');

// Define Categories
$GLOBALS['CATEGORIES'] = [
    'convert-to' => [
        'name' => 'Convert to PDF',
        'desc' => 'Convert documents, sheets, and images to high-fidelity PDF format.',
        'color' => 'var(--category-convert-to)'
    ],
    'convert-from' => [
        'name' => 'Convert from PDF',
        'desc' => 'Extract text, images, and office documents directly from your PDF.',
        'color' => 'var(--category-convert-from)'
    ],
    'edit' => [
        'name' => 'Edit PDF',
        'desc' => 'Merge, split, crop, rotate, delete, or organize your pages visually.',
        'color' => 'var(--category-edit)'
    ],
    'security-utility' => [
        'name' => 'Security & Utilities',
        'desc' => 'Sign, encrypt, unlock, compress, repair, and scan PDFs in-browser.',
        'color' => 'var(--category-security)'
    ]
];

// Inline SVG templates for beautiful custom icons
$svg_icons = [
    'merge' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M12 22V12h10M2 12h10V2"/></svg>',
    'split' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="12" y1="3" x2="12" y2="21"/></svg>',
    'compress' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M4 14h16M4 10h16M12 4v6M12 20v-6"/></svg>',
    'rotate' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>',
    'delete' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>',
    'extract' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M4 22V4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v18M12 18V8M9 11l3-3 3 3"/></svg>',
    'organize' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>',
    'word' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15l2 2 2-2M9 11l2 2 2-2"/></svg>',
    'excel' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M8 13h8M8 17h8M8 9h2"/></svg>',
    'ppt' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M8 12h8M12 16h4"/></svg>',
    'image' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="12" y1="2" x2="12" y2="22"/></svg>',
    'txt' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>',
    'security' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
    'unlock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>',
    'watermark' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
    'crop' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M6 1v17h17M1 6h17v17"/></svg>',
    'resize' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M21 15v6h-6M9 21H3v-6M21 9V3h-6M9 3H3v6"/></svg>',
    'ocr' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6M4 4h16v16H4z"/></svg>',
    'sign' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    'repair' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
    'view' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
    'compare' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M16 3h5v5M8 21H3v-5M12 12m-3 0a3 3 0 1 0 6 0 3 3 0 1 0-6 0"/></svg>',
    'redact' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>',
    'scan' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>',
    'number' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-svg"><line x1="10" y1="9" x2="14" y2="9"/><line x1="10" y1="13" x2="14" y2="13"/><line x1="10" y1="17" x2="14" y2="17"/><path d="M12 2v20M5 5h14v14H5z"/></svg>'
];

// Tools Catalog List
$GLOBALS['TOOLS'] = [
    // 1. Edit PDF Category
    'merge-pdf' => [
        'name' => 'Merge PDF',
        'category' => 'edit',
        'desc' => 'Combine multiple PDF files into one clean document, in any page order.',
        'icon' => $svg_icons['merge'],
        'seo_title' => 'Merge PDF Files Online - Combine PDFs For Free | Oltag-PDF',
        'seo_desc' => 'Merge PDF files online. Drag & drop to combine multiple PDF documents into a single file easily and securely in your browser. No registration required.',
        'faqs' => [
            ['q' => 'Is there a file limit when merging PDFs?', 'a' => 'Oltag-PDF supports merging up to 20 files at once for free.'],
            ['q' => 'Can I change the order of files after uploading?', 'a' => 'Yes, you can drag and drop file thumbnails to reorder them before merging.'],
            ['q' => 'Are my files uploaded to a server?', 'a' => 'No. Oltag-PDF merges files completely in your browser. Your files never leave your computer.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'split-pdf' => [
        'name' => 'Split PDF',
        'category' => 'edit',
        'desc' => 'Extract ranges of pages or split every page into separate PDF files.',
        'icon' => $svg_icons['split'],
        'seo_title' => 'Split PDF Online - Extract Pages from PDF | Oltag-PDF',
        'seo_desc' => 'Split PDF files online easily. Extract specific page ranges or save all pages individually into a ZIP archive. Fast and 100% secure.',
        'faqs' => [
            ['q' => 'How do I extract only specific pages?', 'a' => 'Upload your file, click on the thumbnail previews of the pages you want, and click Extract.'],
            ['q' => 'Can I download the split pages as a single ZIP?', 'a' => 'Yes, if you split a PDF into individual pages, they will be bundled in a ZIP file automatically.'],
            ['q' => 'Is my data secure?', 'a' => 'Yes. All splitting takes place locally in your browser using JavaScript.']
        ],
        'action_type' => 'pdf-to-zip'
    ],
    'compress-pdf' => [
        'name' => 'Compress PDF',
        'category' => 'edit',
        'desc' => 'Reduce the file size of your PDF while maintaining optimal quality.',
        'icon' => $svg_icons['compress'],
        'seo_title' => 'Compress PDF Online - Shrink PDF File Size | Oltag-PDF',
        'seo_desc' => 'Reduce PDF file size online. Compress PDF documents without losing quality. Completely client-side, secure, and fast.',
        'faqs' => [
            ['q' => 'Does compressing a PDF ruin its image quality?', 'a' => 'Oltag-PDF optimizes text and slightly compresses high-res images to achieve smaller sizes while keeping text sharp.'],
            ['q' => 'What is the file size limit?', 'a' => 'You can upload files up to 200MB for client-side compression.'],
            ['q' => 'Is it secure?', 'a' => 'Yes, the compression is done entirely in your browser.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'rotate-pdf' => [
        'name' => 'Rotate PDF',
        'category' => 'edit',
        'desc' => 'Rotate PDF pages individually or all together in clockwise/counterclockwise directions.',
        'icon' => $svg_icons['rotate'],
        'seo_title' => 'Rotate PDF Online - Turn PDF Pages Free | Oltag-PDF',
        'seo_desc' => 'Rotate individual or all pages inside a PDF file. Save changes permanently. Processed client-side for absolute privacy.',
        'faqs' => [
            ['q' => 'Can I rotate only one page inside a PDF?', 'a' => 'Yes. Our preview screen allows you to hover over a specific page and rotate it independently.'],
            ['q' => 'Can I rotate all pages at once?', 'a' => 'Yes, there is a global rotate button to turn all pages in one click.'],
            ['q' => 'How do I download the rotated PDF?', 'a' => 'After rotating, click "Save Changes" to download the PDF instantly.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'delete-pages' => [
        'name' => 'Delete Pages',
        'category' => 'edit',
        'desc' => 'Remove unwanted pages from your PDF file before sharing or printing.',
        'icon' => $svg_icons['delete'],
        'seo_title' => 'Remove Pages from PDF Online - Delete PDF Pages | Oltag-PDF',
        'seo_desc' => 'Delete pages from PDF documents online. Upload your file, select pages to remove, and download the clean PDF.',
        'faqs' => [
            ['q' => 'Can I select multiple pages to delete?', 'a' => 'Yes, you can click on multiple pages or enter page ranges to delete.'],
            ['q' => 'Is it possible to undo a deletion?', 'a' => 'Yes, as long as you haven\'t clicked "Process", you can deselect or restore the deleted pages.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'extract-pages' => [
        'name' => 'Extract Pages',
        'category' => 'edit',
        'desc' => 'Select specific pages and save them as a separate, new PDF document.',
        'icon' => $svg_icons['extract'],
        'seo_title' => 'Extract PDF Pages Online - Split PDF Pages | Oltag-PDF',
        'seo_desc' => 'Extract specific pages from your PDF and create a new document in one click. Fully secure local processing.',
        'faqs' => [
            ['q' => 'How do I select pages to extract?', 'a' => 'Just upload your file and click the page thumbnails you want to extract.'],
            ['q' => 'Does this modify the original PDF?', 'a' => 'No, your original PDF remains untouched. Oltag-PDF generates a new PDF with your selected pages.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'organize-pages' => [
        'name' => 'Organize Pages',
        'category' => 'edit',
        'desc' => 'Drag & drop pages to reorder, add, rotate, or delete them in your PDF.',
        'icon' => $svg_icons['organize'],
        'seo_title' => 'Organize PDF Pages - Reorder PDF Online | Oltag-PDF',
        'seo_desc' => 'Reorder, rotate, delete, or add pages in a PDF document visually. Drag and drop layout editor operating locally inside your browser.',
        'faqs' => [
            ['q' => 'How do I drag and drop pages?', 'a' => 'Upload a PDF, click and hold any page thumbnail, move it to the new position, and release.'],
            ['q' => 'Can I organize multiple files together?', 'a' => 'Yes, you can upload multiple PDFs, merge them, and then reorder the combined page list.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'add-page-numbers' => [
        'name' => 'Add Page Numbers',
        'category' => 'edit',
        'desc' => 'Add customized page numbers to your PDF headers or footers in multiple styles.',
        'icon' => $svg_icons['number'],
        'seo_title' => 'Add Page Numbers to PDF Online - Free PDF Numbering | Oltag-PDF',
        'seo_desc' => 'Number PDF pages online. Select font size, numbering format, placement, and offset. Operates locally in your browser.',
        'faqs' => [
            ['q' => 'Can I choose the starting page number?', 'a' => 'Yes. You can configure the first page number to start at 1, 0, or any other integer.'],
            ['q' => 'Where will the page numbers appear?', 'a' => 'You can place them in the top-left, top-center, top-right, bottom-left, bottom-center, or bottom-right.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'add-watermark' => [
        'name' => 'Add Watermark',
        'category' => 'edit',
        'desc' => 'Stamps an image or custom text over your PDF with transparency and rotation control.',
        'icon' => $svg_icons['watermark'],
        'seo_title' => 'Add Watermark to PDF - Stamp PDF Online | Oltag-PDF',
        'seo_desc' => 'Watermark PDF files online with text or images. Customize transparency, size, position, and angle. 100% browser-based security.',
        'faqs' => [
            ['q' => 'Can I use an image as a watermark?', 'a' => 'Yes, you can upload PNG, JPG, or SVG images to act as your watermark.'],
            ['q' => 'Can I control the transparency?', 'a' => 'Yes, you can adjust the opacity slider from 0% (fully hidden) to 100% (fully opaque).']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'remove-watermark' => [
        'name' => 'Remove Watermark',
        'category' => 'edit',
        'desc' => 'Erase unwanted watermark stamps or logo overlays from your PDF documents.',
        'icon' => $svg_icons['watermark'],
        'seo_title' => 'Remove Watermark from PDF Online - Delete Watermark | Oltag-PDF',
        'seo_desc' => 'Remove text or image watermarks from PDF. Select watermark coordinates or redact them visually. Works completely offline.',
        'faqs' => [
            ['q' => 'Can I delete any watermark?', 'a' => 'You can draw a redaction block over the watermark to mask it, or use automatic element removal.'],
            ['q' => 'Is this safe?', 'a' => 'Absolutely. The file is processed locally in your browser.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'crop-pdf' => [
        'name' => 'Crop PDF',
        'category' => 'edit',
        'desc' => 'Select a custom canvas area and crop your PDF margins to focus on content.',
        'icon' => $svg_icons['crop'],
        'seo_title' => 'Crop PDF Online - Trim PDF Margins Free | Oltag-PDF',
        'seo_desc' => 'Crop PDF pages online. Select custom margins or a bounding box to trim your pages instantly in-browser.',
        'faqs' => [
            ['q' => 'Will this crop all pages?', 'a' => 'You can choose to crop only the active page, a specific range, or all pages in the document.'],
            ['q' => 'Does this reduce file size?', 'a' => 'It can, as it updates the page boundaries and hides margins.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'resize-pdf' => [
        'name' => 'Resize PDF',
        'category' => 'edit',
        'desc' => 'Change page sizes to standard Letter, A4, or custom margins in one click.',
        'icon' => $svg_icons['resize'],
        'seo_title' => 'Resize PDF Pages Online - Change PDF Size | Oltag-PDF',
        'seo_desc' => 'Resize PDF page dimensions to A4, Letter, A3, or custom dimensions. Scale PDF contents to fit the new page size.',
        'faqs' => [
            ['q' => 'Can I change Letter to A4?', 'a' => 'Yes. Simply select A4 from the page size dropdown and the PDF will adapt.'],
            ['q' => 'Does it scale page contents?', 'a' => 'Yes, page contents are scaled proportionally to fit the new dimensions without clipping.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],

    // 2. Convert to PDF Category
    'word-to-pdf' => [
        'name' => 'Word to PDF',
        'category' => 'convert-to',
        'desc' => 'Convert DOC and DOCX files into high-quality PDF files.',
        'icon' => $svg_icons['word'],
        'seo_title' => 'Convert Word to PDF Online - Free DOCX to PDF | Oltag-PDF',
        'seo_desc' => 'Convert Microsoft Word (.DOCX, .DOC) files to PDF format online. Fast, free, and fully secure browser-based converter.',
        'faqs' => [
            ['q' => 'Does this preserve layout formatting?', 'a' => 'Our engine renders margins, fonts, and inline images faithfully to match the original Word doc.'],
            ['q' => 'Is there any size limit?', 'a' => 'You can upload documents up to 50MB.']
        ],
        'action_type' => 'doc-to-pdf'
    ],
    'excel-to-pdf' => [
        'name' => 'Excel to PDF',
        'category' => 'convert-to',
        'desc' => 'Turn XLS and XLSX spreadsheets into clean, printable PDF documents.',
        'icon' => $svg_icons['excel'],
        'seo_title' => 'Convert Excel to PDF Online - XLSX to PDF Free | Oltag-PDF',
        'seo_desc' => 'Convert Excel spreadsheets (XLSX, XLS) to PDF format. Keep tables and formatting intact. Processed client-side.',
        'faqs' => [
            ['q' => 'Will it split sheets into separate pages?', 'a' => 'Yes, sheets are scaled to page widths so columns aren\'t cut off.'],
            ['q' => 'Can I convert XLSX files?', 'a' => 'Yes, XLSX is fully supported.']
        ],
        'action_type' => 'sheet-to-pdf'
    ],
    'powerpoint-to-pdf' => [
        'name' => 'PPT to PDF',
        'category' => 'convert-to',
        'desc' => 'Convert PPT and PPTX slideshows into portable PDF presentation decks.',
        'icon' => $svg_icons['ppt'],
        'seo_title' => 'Convert PowerPoint to PDF Online - PPTX to PDF | Oltag-PDF',
        'seo_desc' => 'Convert PPTX slideshows to PDF online. Perfect for distributing presentation materials in a universal format.',
        'faqs' => [
            ['q' => 'Will slide animations remain?', 'a' => 'No. PDF is a static document format, so animations and slide transitions will be flattened.']
        ],
        'action_type' => 'ppt-to-pdf'
    ],
    'jpg-to-pdf' => [
        'name' => 'JPG to PDF',
        'category' => 'convert-to',
        'desc' => 'Convert JPG and JPEG images into a single PDF file or a page-by-page booklet.',
        'icon' => $svg_icons['image'],
        'seo_title' => 'Convert JPG to PDF Online - Convert JPEG to PDF | Oltag-PDF',
        'seo_desc' => 'Convert JPG/JPEG images to PDF online. Reorder images, set margins, orientation, and combine them into a single PDF.',
        'faqs' => [
            ['q' => 'Can I merge multiple images into one PDF?', 'a' => 'Yes. Upload all your images, arrange them in order, and compile them into a single PDF.']
        ],
        'action_type' => 'image-to-pdf'
    ],
    'png-to-pdf' => [
        'name' => 'PNG to PDF',
        'category' => 'convert-to',
        'desc' => 'Convert transparent or opaque PNG files into structured PDF files.',
        'icon' => $svg_icons['image'],
        'seo_title' => 'Convert PNG to PDF Online - Transparent PNG to PDF | Oltag-PDF',
        'seo_desc' => 'Convert PNG files to PDF format. Supports transparency layers and compiles multiple PNG images into a single PDF document.',
        'faqs' => [
            ['q' => 'Is image transparency preserved?', 'a' => 'Yes, PNG transparency is fully preserved inside the PDF canvas.']
        ],
        'action_type' => 'image-to-pdf'
    ],
    'html-to-pdf' => [
        'name' => 'HTML to PDF',
        'category' => 'convert-to',
        'desc' => 'Convert HTML code snippets or live web pages directly to PDF format.',
        'icon' => $svg_icons['html'],
        'seo_title' => 'Convert HTML to PDF Online - Web Page to PDF | Oltag-PDF',
        'seo_desc' => 'Convert HTML files or copy-paste code to generate clean PDF files with CSS formatting preserved.',
        'faqs' => [
            ['q' => 'Can I enter a URL to convert?', 'a' => 'You can upload an HTML file or write/paste HTML code to render it immediately to PDF.']
        ],
        'action_type' => 'html-to-pdf'
    ],
    'txt-to-pdf' => [
        'name' => 'TXT to PDF',
        'category' => 'convert-to',
        'desc' => 'Convert plain text files into cleanly aligned, readable PDF documents.',
        'icon' => $svg_icons['txt'],
        'seo_title' => 'Convert TXT to PDF Online - Plain Text to PDF | Oltag-PDF',
        'seo_desc' => 'Convert plain text (.txt) files to PDF format. Customize font style, margins, and page sizes.',
        'faqs' => [
            ['q' => 'Does this support UTF-8 characters?', 'a' => 'Yes, Oltag-PDF supports multi-language UTF-8 plain text rendering.']
        ],
        'action_type' => 'txt-to-pdf'
    ],

    // 3. Convert from PDF Category
    'pdf-to-word' => [
        'name' => 'PDF to Word',
        'category' => 'convert-from',
        'desc' => 'Convert PDF files into editable DOCX and DOC documents.',
        'icon' => $svg_icons['word'],
        'seo_title' => 'Convert PDF to Word Online - Free PDF to DOCX | Oltag-PDF',
        'seo_desc' => 'Convert PDF files to editable Microsoft Word documents (.DOCX). Extract text and tables with high accuracy in-browser.',
        'faqs' => [
            ['q' => 'Can I edit the output Word document?', 'a' => 'Yes, the file is saved as a standard DOCX file that is fully editable in Microsoft Word or Google Docs.']
        ],
        'action_type' => 'pdf-to-doc'
    ],
    'pdf-to-excel' => [
        'name' => 'PDF to Excel',
        'category' => 'convert-from',
        'desc' => 'Extract tables and structured data from your PDF into XLSX spreadsheets.',
        'icon' => $svg_icons['excel'],
        'seo_title' => 'Convert PDF to Excel Online - Extract PDF to XLSX | Oltag-PDF',
        'seo_desc' => 'Convert PDF files to Excel spreadsheets (XLSX). Automatically detect grid structures and export them to spreadsheets.',
        'faqs' => [
            ['q' => 'Will it capture multi-column data structures?', 'a' => 'Yes, our engine reads page lines and clusters cells into Excel columns.']
        ],
        'action_type' => 'pdf-to-sheet'
    ],
    'pdf-to-powerpoint' => [
        'name' => 'PDF to PPT',
        'category' => 'convert-from',
        'desc' => 'Convert PDF pages back into slides for PowerPoint presentations.',
        'icon' => $svg_icons['ppt'],
        'seo_title' => 'Convert PDF to PowerPoint - PDF to PPTX Free | Oltag-PDF',
        'seo_desc' => 'Convert PDF documents to PowerPoint presentation decks (.PPTX). Each PDF page is converted to an editable slide.',
        'faqs' => [
            ['q' => 'Are texts editable in the PPTX?', 'a' => 'Yes, texts are exported as text boxes rather than locked images.']
        ],
        'action_type' => 'pdf-to-ppt'
    ],
    'pdf-to-jpg' => [
        'name' => 'PDF to JPG',
        'category' => 'convert-from',
        'desc' => 'Convert PDF pages into high-resolution JPG images, ready to share.',
        'icon' => $svg_icons['image'],
        'seo_title' => 'Convert PDF to JPG Online - PDF to Images Free | Oltag-PDF',
        'seo_desc' => 'Convert PDF pages to JPG images. Preview page sizes and extract all pages into a zip archive or individual images.',
        'faqs' => [
            ['q' => 'What resolution are the images exported at?', 'a' => 'Images are exported at high-quality 200 DPI (approx 2000px width) by default.']
        ],
        'action_type' => 'pdf-to-image'
    ],
    'pdf-to-png' => [
        'name' => 'PDF to PNG',
        'category' => 'convert-from',
        'desc' => 'Render PDF pages as high-quality, lossless PNG images.',
        'icon' => $svg_icons['image'],
        'seo_title' => 'Convert PDF to PNG Online - PDF to PNG Free | Oltag-PDF',
        'seo_desc' => 'Convert PDF pages to lossless PNG images. Ideal for high-fidelity extraction of graphics and drawings.',
        'faqs' => [
            ['q' => 'Are PNG images better than JPG?', 'a' => 'Yes, PNG is lossless and handles texts and vector graphics without fuzzy compression artifacts.']
        ],
        'action_type' => 'pdf-to-image'
    ],
    'pdf-to-html' => [
        'name' => 'PDF to HTML',
        'category' => 'convert-from',
        'desc' => 'Convert PDF files into responsive HTML web pages with layout tags.',
        'icon' => $svg_icons['html'],
        'seo_title' => 'Convert PDF to HTML Online - PDF to Web Page | Oltag-PDF',
        'seo_desc' => 'Convert PDF documents to HTML pages. Save layouts, paragraphs, and styles for web integrations.',
        'faqs' => [
            ['q' => 'Does this generate CSS?', 'a' => 'Yes, it compiles inline styles to maintain position and font margins.']
        ],
        'action_type' => 'pdf-to-html'
    ],
    'pdf-to-txt' => [
        'name' => 'PDF to TXT',
        'category' => 'convert-from',
        'desc' => 'Extract raw text content from PDF files, removing layout graphics.',
        'icon' => $svg_icons['txt'],
        'seo_title' => 'Convert PDF to TXT - Extract PDF Text Free | Oltag-PDF',
        'seo_desc' => 'Extract plain text from your PDF online. Convert PDF to editable TXT format instantly. Works 100% offline.',
        'faqs' => [
            ['q' => 'Does this work on scanned PDFs?', 'a' => 'For scanned PDFs, please use our "OCR PDF" tool instead to read text from images.']
        ],
        'action_type' => 'pdf-to-txt'
    ],

    // 4. Security & Utilities Category
    'protect-pdf' => [
        'name' => 'Protect PDF',
        'category' => 'security-utility',
        'desc' => 'Encrypt your PDF with a password to restrict viewing, editing, or copying.',
        'icon' => $svg_icons['security'],
        'seo_title' => 'Protect PDF - Encrypt PDF with Password | Oltag-PDF',
        'seo_desc' => 'Lock PDF files with passwords online. Encrypt documents to block unauthorized access, editing, or copying.',
        'faqs' => [
            ['q' => 'How strong is the encryption?', 'a' => 'Our security script applies standard 128-bit RC4 / 256-bit AES encryption schemas.'],
            ['q' => 'Can I recover my password if I forget it?', 'a' => 'No. Oltag-PDF does not store passwords or document copies. Write down your password carefully!']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'unlock-pdf' => [
        'name' => 'Unlock PDF',
        'category' => 'security-utility',
        'desc' => 'Decrypt password-protected PDFs and remove access security permanently.',
        'icon' => $svg_icons['unlock'],
        'seo_title' => 'Unlock PDF Online - Remove PDF Password | Oltag-PDF',
        'seo_desc' => 'Remove password protection from PDFs. Decrypt secured files to copy, edit, or print them. (Owner authorization required).',
        'faqs' => [
            ['q' => 'Do I need to know the password to unlock it?', 'a' => 'Yes, you must input the correct password once to verify authorization, then Oltag-PDF will strip it.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'ocr-pdf' => [
        'name' => 'OCR PDF',
        'category' => 'security-utility',
        'desc' => 'Convert scanned PDF pages and images into searchable, selectable text.',
        'icon' => $svg_icons['ocr'],
        'seo_title' => 'OCR PDF Online - Convert Scanned PDF to Text | Oltag-PDF',
        'seo_desc' => 'Optical Character Recognition (OCR) for PDFs. Make scanned paper documents selectable and searchable using WebAssembly Tesseract.',
        'faqs' => [
            ['q' => 'Does this support multiple languages?', 'a' => 'Yes, our local WebAssembly OCR engine supports English, Spanish, French, German, and 20+ other profiles.'],
            ['q' => 'Where does processing happen?', 'a' => 'OCR runs locally in your browser using CPU threads.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'sign-pdf' => [
        'name' => 'Sign PDF',
        'category' => 'security-utility',
        'desc' => 'Draw, type, or upload an image of your signature to sign PDF pages visually.',
        'icon' => $svg_icons['sign'],
        'seo_title' => 'Sign PDF Online - Draw or Add Signature to PDF | Oltag-PDF',
        'seo_desc' => 'Add your electronic signature to PDFs online. Draw, type, or upload an image signature and position it on any page.',
        'faqs' => [
            ['q' => 'Is an electronic signature legally binding?', 'a' => 'Yes, simple e-signatures are legally recognized in most countries under the ESIGN Act and eIDAS.'],
            ['q' => 'Can I sign multiple pages?', 'a' => 'Yes, you can place signatures on multiple pages before saving the finalized PDF.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'fill-pdf-forms' => [
        'name' => 'Fill PDF Forms',
        'category' => 'security-utility',
        'desc' => 'Fill out interactive PDF form fields, text inputs, checkboxes, and dropdowns.',
        'icon' => $svg_icons['sign'],
        'seo_title' => 'Fill PDF Forms Online - Free PDF Filler | Oltag-PDF',
        'seo_desc' => 'Fill interactive PDF forms online. Input text fields, tick checkboxes, choose dropdowns, and download the updated form.',
        'faqs' => [
            ['q' => 'Can I edit non-interactive forms?', 'a' => 'If a form is flat, you can use our "Sign PDF" tool to place custom text overlay layers anywhere.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'flatten-pdf' => [
        'name' => 'Flatten PDF',
        'category' => 'security-utility',
        'desc' => 'Merge interactive form fields, signatures, and annotations into static PDF content.',
        'icon' => $svg_icons['split'],
        'seo_title' => 'Flatten PDF Online - Lock Form Fields | Oltag-PDF',
        'seo_desc' => 'Flatten PDF files online. Turn form fields and annotations into permanent, non-editable page layers to prevent tampering.',
        'faqs' => [
            ['q' => 'Why should I flatten a PDF?', 'a' => 'Flattening prevents others from editing form fields, checkboxes, or signature placements.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'repair-pdf' => [
        'name' => 'Repair PDF',
        'category' => 'security-utility',
        'desc' => 'Fix corrupt, broken, or unreadable PDF structures and restore file data.',
        'icon' => $svg_icons['repair'],
        'seo_title' => 'Repair PDF Online - Fix Corrupted PDF Files | Oltag-PDF',
        'seo_desc' => 'Fix corrupted or broken PDF files. Analyze internal tables and reconstruct files using pdf-lib safely.',
        'faqs' => [
            ['q' => 'Can all broken PDFs be repaired?', 'a' => 'If the main page objects are intact, yes. If the file is 0 bytes or completely empty, recovery is impossible.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'view-pdf' => [
        'name' => 'View PDF',
        'category' => 'security-utility',
        'desc' => 'A clean, secure, and lightning-fast browser-based PDF reader.',
        'icon' => $svg_icons['view'],
        'seo_title' => 'Free PDF Viewer Online - Read PDFs In Browser | Oltag-PDF',
        'seo_desc' => 'Read PDFs online. Open, zoom, scroll, and search text inside any PDF document using our secure, zero-upload local reader.',
        'faqs' => [
            ['q' => 'Do I need to upload my PDF to read it?', 'a' => 'No. The file is read directly from your local disk using the browser\'s file reader APIs.']
        ],
        'action_type' => 'pdf-view'
    ],
    'compare-pdf' => [
        'name' => 'Compare PDF',
        'category' => 'security-utility',
        'desc' => 'View two PDFs side-by-side or overlaid to highlight structural and text changes.',
        'icon' => $svg_icons['compare'],
        'seo_title' => 'Compare PDF Files Online - Spot Differences | Oltag-PDF',
        'seo_desc' => 'Compare two PDF documents online. Spot differences in text, formatting, and layout using side-by-side visualization.',
        'faqs' => [
            ['q' => 'How does the comparison work?', 'a' => 'It renders pages onto dual canvases and highlights pixel-level changes and text edits.']
        ],
        'action_type' => 'pdf-compare'
    ],
    'redact-pdf' => [
        'name' => 'Redact PDF',
        'category' => 'security-utility',
        'desc' => 'Black out private text and sensitive graphic details permanently from your PDF.',
        'icon' => $svg_icons['redact'],
        'seo_title' => 'Redact PDF Online - Blackout Sensitive Info | Oltag-PDF',
        'seo_desc' => 'Permanently redact sensitive details from PDFs. Draw blackout blocks over elements, fully destroying underlying text.',
        'faqs' => [
            ['q' => 'Can people inspect the code to see redacted text?', 'a' => 'No, our redaction engine removes the actual character records from the PDF stream, rendering it unrecoverable.']
        ],
        'action_type' => 'pdf-to-pdf'
    ],
    'scan-to-pdf' => [
        'name' => 'Scan to PDF',
        'category' => 'security-utility',
        'desc' => 'Use your camera or scanner feed to capture paper notes and bundle them to PDF.',
        'icon' => $svg_icons['scan'],
        'seo_title' => 'Scan to PDF Online - Mobile Scanner App | Oltag-PDF',
        'seo_desc' => 'Turn your camera feed or mobile phone into a scanner. Crop borders, apply contrast filters, and export snaps directly to PDF.',
        'faqs' => [
            ['q' => 'Does this require a mobile app?', 'a' => 'No, it runs in your standard mobile browser by accessing your camera directly.']
        ],
        'action_type' => 'scan-to-pdf'
    ]
];

// Mapping aliases / aliases configuration
$GLOBALS['ALIASES'] = [
    'reorder-pages' => 'organize-pages',
    'encrypt-pdf' => 'protect-pdf',
    'set-password' => 'protect-pdf',
    'decrypt-pdf' => 'unlock-pdf',
    'remove-password' => 'unlock-pdf',
    'optimize-pdf' => 'compress-pdf'
];

// Apply aliases to routing registry
foreach ($GLOBALS['ALIASES'] as $alias => $target) {
    if (isset($GLOBALS['TOOLS'][$target])) {
        $GLOBALS['TOOLS'][$alias] = $GLOBALS['TOOLS'][$target];
        // Override name and SEO titles for alias routes to optimize index SEO
        $alias_words = ucwords(str_replace('-', ' ', $alias));
        $GLOBALS['TOOLS'][$alias]['name'] = $alias_words;
        $GLOBALS['TOOLS'][$alias]['seo_title'] = $alias_words . ' Online - Free PDF Utility | Oltag-PDF';
    }
}
