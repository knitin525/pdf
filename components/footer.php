<?php
/**
 * Oltag-PDF - Global Footer Component
 */
?>
    </main>

    <!-- Scroll to Top Floating Button -->
    <button id="scroll-top" class="btn-scroll-top" aria-label="Scroll to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
    </button>

    <!-- Footer Area -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?= url('/') ?>" class="logo-link">
                    <img src="<?= url('/assets/images/footer%20oltag.png') ?>" alt="<?= e(SITE_NAME) ?> Logo" style="height: 60px; object-fit: contain;">
                </a>
                <p class="footer-text">
                    Sleek, lightning-fast client-side PDF editing. Oltag-PDF protects your privacy by processing files directly in-browser.
                </p>
            </div>
            
            <div>
                <h4 class="footer-title">PDF Tools</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('/merge-pdf') ?>">Merge PDF</a></li>
                    <li><a href="<?= url('/split-pdf') ?>">Split PDF</a></li>
                    <li><a href="<?= url('/compress-pdf') ?>">Compress PDF</a></li>
                    <li><a href="<?= url('/protect-pdf') ?>">Protect PDF</a></li>
                    <li><a href="<?= url('/ocr-pdf') ?>">OCR PDF</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="footer-title">Company</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('/blog') ?>">Articles & Blog</a></li>
                    <li><a href="<?= url('/contact') ?>">Contact Support</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="footer-title">Legal</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('/privacy-policy') ?>">Privacy Policy</a></li>
                    <li><a href="<?= url('/terms') ?>">Terms of Service</a></li>
                    <li><a href="<?= url('/sitemap.xml') ?>">XML Sitemap</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved. Built completely from scratch.</p>
            <p>Oltag-PDF operates 100% in-browser using WebAssembly. Files are never stored on our servers.</p>
        </div>
    </footer>

    <!-- Global JavaScript Bundle -->
    <script src="<?= url('/assets/js/main.js?v=' . filemtime(__DIR__ . '/../assets/js/main.js')) ?>"></script>

    <?php if (isset($tool_id)): ?>
        <!-- Workspace Tool Scripts: Load PDF processing libraries -->
        <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
        <script src="https://unpkg.com/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <?php if ($tool_id === 'ocr-pdf'): ?>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/tesseract.js/4.1.1/tesseract.min.js"></script>
        <?php endif; ?>
        
        <script>
            // Set current tool context for processor
            const currentTool = <?= json_encode($tool_id) ?>;
        </script>
        <script src="<?= url('/assets/js/tools-processor.js?v=' . filemtime(__DIR__ . '/../assets/js/tools-processor.js')) ?>"></script>
    <?php endif; ?>

</body>
</html>
