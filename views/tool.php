<?php
/**
 * Oltag-PDF - Dynamic Tool Workspace
 */

require_once __DIR__ . '/../components/ads.php';
require_once __DIR__ . '/../components/header.php';

$cat = $GLOBALS['CATEGORIES'][$tool['category']];
?>

<div class="tool-workspace">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; font-size: 13px; color: var(--text-secondary);">
        <a href="<?= url('/') ?>">Home</a> &gt; 
        <span style="color: <?= $cat['color'] ?>; font-weight: 500;"><?= e($cat['name']) ?></span> &gt; 
        <span style="color: var(--text-primary); font-weight: 600;"><?= e($tool['name']) ?></span>
    </div>

    <!-- Title Header -->
    <div class="tool-hero-header">
        <div class="tool-hero-icon">
            <?= render_tool_icon($tool_id) ?>
        </div>
        <div>
            <h1 class="hero-title" style="font-size: 36px; text-align: left; margin-bottom: 6px;">
                <?= e($tool['name']) ?>
            </h1>
            <p style="color: var(--text-secondary); max-width: 640px; font-size: 15px;">
                <?= e($tool['desc']) ?> Processed locally in-browser for absolute confidentiality.
            </p>
        </div>
    </div>

    <!-- Ad Slot Header -->
    <?php render_ad_slot('horizontal'); ?>

    <!-- Drag & Drop Upload Zone -->
    <div id="drop-zone-section" style="margin-bottom: 50px;">
        <div id="drop-zone" class="drop-zone">
            <div class="drop-zone-icon">
                <?= render_tool_icon($tool_id) ?>
            </div>
            <span class="btn-gradient drop-zone-cta">
                <?= in_array($tool_id, ['jpg-to-pdf', 'png-to-pdf']) ? 'Select Images' : (in_repeat_upload($tool_id) ? 'Select PDF files' : 'Select PDF file') ?>
            </span>
            <p class="drop-zone-desc">or drop <?= in_array($tool_id, ['jpg-to-pdf', 'png-to-pdf']) ? 'JPG, PNG, or WEBP images' : 'PDF files' ?> here (up to 200MB)</p>
            <input type="file" id="file-input" class="file-input" accept="<?= in_array($tool_id, ['jpg-to-pdf', 'png-to-pdf']) ? 'image/jpeg,image/png,image/webp' : '.pdf,application/pdf' ?>" <?= (in_repeat_upload($tool_id) ? 'multiple' : '') ?>>
        </div>
    </div>

    <!-- Interactive Workspace (Revealed after upload) -->
    <div id="workspace" class="workspace-container d-none" style="margin-bottom: 60px;">
        
        <!-- Left Panel: Pages/Files Preview Grid -->
        <div class="preview-panel">
            <div class="panel-header-row">
                <div>
                    <h3 class="panel-title" style="border:none; margin-bottom:2px; padding-bottom:0;">Uploaded Pages / Documents</h3>
                    <span id="workspace-stats" class="workspace-stats">0 items</span>
                </div>
                <div class="workspace-toolbar">
                    <?php if (in_repeat_upload($tool_id)): ?>
                        <button type="button" id="btn-add-more" class="toolbar-btn">+ Add Files</button>
                    <?php endif; ?>
                    <?php if (in_array($tool_id, ['split-pdf', 'extract-pages'])): ?>
                        <button type="button" id="btn-select-all" class="toolbar-btn">Select All</button>
                        <button type="button" id="btn-deselect-all" class="toolbar-btn">Deselect All</button>
                    <?php endif; ?>
                    <button type="button" id="btn-clear-workspace" class="toolbar-btn toolbar-btn-danger">Clear</button>
                </div>
            </div>
            <div id="pages-grid" class="pages-grid">
                <!-- Page thumbnails populated by JS dynamically -->
            </div>
            
            <!-- Floating Processing Spinner inside panel -->
            <div id="processing-overlay" class="processing-overlay">
                <div class="spinner"></div>
                <h4 style="font-family: var(--font-heading); margin-bottom: 5px;" id="progress-label">Processing files...</h4>
                <p style="color: var(--text-muted); font-size: 12px;">This occurs locally in your browser using CPU threads.</p>
                <div class="progress-container">
                    <div class="progress-bar"></div>
                </div>
            </div>
        </div>

        <!-- Right Panel: Configurations Drawer -->
        <div class="settings-panel">
            <h3 class="panel-title">Configuration Options</h3>
            <div id="settings-form-container">
                <!-- Dynamic Parameters based on tool_id -->
                
                <?php if ($tool_id === 'merge-pdf'): ?>
                    <div class="settings-group">
                        <p style="font-size:13px; color:var(--text-secondary); margin-bottom:15px;">Drag and drop file cards in the preview panel to rearrange their merge order.</p>
                    </div>

                <?php elseif ($tool_id === 'split-pdf'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Split Method</label>
                        <select class="settings-select" id="split-mode">
                            <option value="all">Split every page individually</option>
                            <option value="range">Extract selected pages only</option>
                        </select>
                    </div>

                <?php elseif ($tool_id === 'compress-pdf' || $tool_id === 'optimize-pdf'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Compression Level</label>
                        <select class="settings-select" id="compress-level">
                            <option value="medium">Recommended (High quality, standard shrink)</option>
                            <option value="high">Extreme Compression (Lower resolution, smallest size)</option>
                            <option value="low">Low Compression (Highest resolution, minimal shrink)</option>
                        </select>
                    </div>

                <?php elseif ($tool_id === 'rotate-pdf'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Global Rotate Direction</label>
                        <p style="font-size:12px; color:var(--text-secondary); margin-bottom:15px;">You can also rotate pages individually by clicking the rotate icon on page cards.</p>
                        <select class="settings-select" id="global-rotate">
                            <option value="90">90° Clockwise</option>
                            <option value="180">180° Flip</option>
                            <option value="270">90° Counter-Clockwise</option>
                        </select>
                        <button type="button" id="btn-apply-global-rotate" class="toolbar-btn" style="width:100%; margin-top:10px; justify-content:center;">Apply to All Pages</button>
                    </div>

                <?php elseif ($tool_id === 'add-watermark'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Watermark Text</label>
                        <input type="text" class="settings-input" id="watermark-text" value="CONFIDENTIAL">
                    </div>
                    <div class="settings-group">
                        <label class="settings-label">Watermark Color</label>
                        <input type="color" class="settings-input" id="watermark-color" value="#ff0000" style="padding: 5px; height: 40px;">
                    </div>

                <?php elseif ($tool_id === 'protect-pdf' || $tool_id === 'encrypt-pdf' || $tool_id === 'set-password'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Set Document Password</label>
                        <input type="password" class="settings-input" id="pdf-password" placeholder="Enter password" required>
                    </div>
                    <div class="settings-group">
                        <label class="settings-label">Confirm Password</label>
                        <input type="password" class="settings-input" id="pdf-password-confirm" placeholder="Confirm password" required>
                    </div>

                <?php elseif ($tool_id === 'unlock-pdf' || $tool_id === 'decrypt-pdf' || $tool_id === 'remove-password'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Verify Document Password</label>
                        <p style="font-size:12px; color:var(--text-secondary); margin-bottom:15px;">Please enter the password to authorize removal of restriction locks.</p>
                        <input type="password" class="settings-input" id="decrypt-password" placeholder="Enter file password" required>
                    </div>

                <?php elseif ($tool_id === 'ocr-pdf'): ?>
                    <div class="settings-group">
                        <label class="settings-label">Primary Language</label>
                        <select class="settings-select" id="ocr-lang">
                            <option value="eng">English</option>
                            <option value="spa">Spanish (Español)</option>
                            <option value="fra">French (Français)</option>
                            <option value="deu">German (Deutsch)</option>
                        </select>
                    </div>

                <?php else: ?>
                    <div class="settings-group">
                        <p style="font-size:13px; color:var(--text-secondary);">No configuration required. Ready to process.</p>
                    </div>
                <?php endif; ?>

                <button id="btn-process" class="btn-gradient" style="width: 100%; justify-content: center; margin-top: 15px;">
                    Process File
                </button>
            </div>
        </div>

    </div>

    <!-- FAQ Section -->
    <?php if (!empty($tool['faqs'])): ?>
        <section class="faqs-section" style="padding: 40px 0;">
            <div class="section-header" style="border:none; margin-bottom: 20px;">
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>
            <div class="faq-list">
                <?php foreach ($tool['faqs'] as $faq): ?>
                    <details class="faq-item">
                        <summary class="faq-question"><?= e($faq['q']) ?></summary>
                        <div class="faq-answer"><?= e($faq['a']) ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Ad Slot Footer -->
    <?php render_ad_slot('horizontal'); ?>
</div>

<!-- Extra CSS Helper classes -->
<style>
.d-none { display: none !important; }
</style>

<?php
// Function helper to check multi upload capability
function in_repeat_upload($tid) {
    return in_array($tid, ['merge-pdf', 'jpg-to-pdf', 'png-to-pdf']);
}

require_once __DIR__ . '/../components/footer.php';
?>
