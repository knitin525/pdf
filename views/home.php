<?php
/**
 * Oltag-PDF - Homepage Dashboard
 */

require_once __DIR__ . '/../components/ads.php';
require_once __DIR__ . '/../components/header.php';

// Get recently used tools
$recent_tool_ids = get_recent_tools();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-pill">
        <span class="hero-pill-dot"></span>
        100% Client-Side &bull; Zero Server Uploads
    </div>
    <h1 class="hero-title">
        Simplify Your Document Workflow with <span class="gradient-text"><?= e(SITE_NAME) ?></span>
    </h1>
    <p class="hero-subtitle">
        Secure, lightning-fast, client-side PDF editing. Oltag-PDF handles files directly inside your browser so your documents never touch a remote server.
    </p>
    <div class="hero-cta-row">
        <a href="#dashboard" class="btn-gradient">
            Explore <?= count($GLOBALS['TOOLS']) ?>+ Tools
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:16px; height:16px;"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a href="<?= url('/merge-pdf') ?>" class="btn-secondary-outline">Quick Merge PDF</a>
    </div>

    <!-- Centered Hero Search Bar -->
    <div class="hero-search-container">
        <svg class="hero-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" id="global-search" class="hero-search-input" placeholder="What are you looking for?" autocomplete="off">
        <button type="button" id="voice-search-btn" class="hero-voice-btn" title="Voice search" aria-label="Voice search">
            <svg viewBox="0 0 24 24" fill="currentColor" style="width:20px; height:20px;">
                <path d="M12 14a3 3 0 0 0 3-3V5a3 3 0 0 0-6 0v6a3 3 0 0 0 3 3zm5-3a5 5 0 0 1-10 0H5a7 7 0 0 0 6 6.92V21h2v-3.08A7 7 0 0 0 19 11h-2z"/>
            </svg>
        </button>
    </div>
</section>

<!-- Ad Banner -->
<?php render_ad_slot('horizontal'); ?>

<!-- Dashboard Section -->
<section id="dashboard" class="tools-grid-section">
    
    <!-- Recently Used Tools (Cookie Based) -->
    <?php if (!empty($recent_tool_ids)): ?>
        <div class="section-header">
            <h2 class="section-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:20px; height:20px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Recently Used Tools
            </h2>
        </div>
        <div class="tools-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); margin-bottom: 50px;">
            <?php foreach ($recent_tool_ids as $tid): ?>
                <?php if (isset($GLOBALS['TOOLS'][$tid])): 
                    $t = $GLOBALS['TOOLS'][$tid];
                    $cat = $GLOBALS['CATEGORIES'][$t['category']];
                ?>
                    <a href="<?= url('/' . $tid) ?>" class="tool-card" data-name="<?= e($t['name']) ?>" data-desc="<?= e($t['desc']) ?>" data-category="<?= e($t['category']) ?>">
                        <div class="card-icon-slot">
                            <?= render_tool_icon($tid) ?>
                        </div>
                        <h3 class="card-title"><?= e($t['name']) ?></h3>
                        <p class="card-desc"><?= e($t['desc']) ?></p>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Category Selector Bar -->
    <div class="category-filter-bar">
        <button class="filter-btn active" data-filter="all">All Tools <span class="filter-count"><?= count($GLOBALS['TOOLS']) ?></span></button>
        <?php foreach ($GLOBALS['CATEGORIES'] as $cat_id => $cat):
            $cat_count = count(array_filter($GLOBALS['TOOLS'], fn($item) => $item['category'] === $cat_id));
        ?>
            <button class="filter-btn" data-filter="<?= e($cat_id) ?>"><?= e($cat['name']) ?> <span class="filter-count"><?= $cat_count ?></span></button>
        <?php endforeach; ?>
    </div>

    <!-- Empty Search State -->
    <div id="tools-empty-state" class="empty-state d-none">
        <p>No PDF tools matched your search.</p>
        <button type="button" id="clear-search-btn" class="filter-btn active">Show All Tools</button>
    </div>

    <!-- Active Tools Grid -->
    <div class="tools-grid">
        <?php foreach ($GLOBALS['TOOLS'] as $tid => $t): 
            $cat = $GLOBALS['CATEGORIES'][$t['category']];
        ?>
            <a href="<?= url('/' . $tid) ?>" class="tool-card" data-name="<?= e($t['name']) ?>" data-desc="<?= e($t['desc']) ?>" data-category="<?= e($t['category']) ?>">
                <div class="card-top-row">
                    <div class="card-icon-slot">
                        <?= render_tool_icon($tid) ?>
                    </div>
                    <span class="category-badge" style="border: 1px solid <?= $cat['color'] ?>; color: <?= $cat['color'] ?>;">
                        <?= e($cat['name']) ?>
                    </span>
                </div>
                <h3 class="card-title"><?= e($t['name']) ?></h3>
                <p class="card-desc"><?= e($t['desc']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Ad Banner -->
<?php render_ad_slot('horizontal'); ?>

<!-- Why Choose Us -->
<section class="features-section">
    <div class="section-header" style="justify-content: center; border: none; margin-bottom: 40px;">
        <h2 class="section-title" style="font-size: 28px;">Why Choose Oltag-PDF?</h2>
    </div>
    <div class="tools-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        <div class="tool-card" style="cursor: default;">
            <div class="card-icon-wrapper" style="background: var(--category-security);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-svg"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 class="card-title">100% Local Privacy</h3>
            <p class="card-desc" style="display: block;">Your files are processed directly in your browser using client-side WebAssembly. No uploading to cloud servers, no data leaks, absolute compliance.</p>
        </div>
        <div class="tool-card" style="cursor: default;">
            <div class="card-icon-wrapper" style="background: var(--category-convert-from);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-svg"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </div>
            <h3 class="card-title">High Quality Processing</h3>
            <p class="card-desc" style="display: block;">Powered by modern standards-compliant render compilers, ensuring texts remain selectable, tables stay aligned, and layout resolutions are preserved.</p>
        </div>
        <div class="tool-card" style="cursor: default;">
            <div class="card-icon-wrapper" style="background: var(--category-convert-to);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-svg"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
            </div>
            <h3 class="card-title">No Ads in Workspaces</h3>
            <p class="card-desc" style="display: block;">While we display minimal banners in empty header margins, workspace areas remain 100% free of invasive popups or floating ads, keeping you focused.</p>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="faqs-section">
    <div class="section-header" style="justify-content: center; border: none; margin-bottom: 20px;">
        <h2 class="section-title" style="font-size: 28px;">Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
        <details class="faq-item">
            <summary class="faq-question">How does client-side PDF processing work?</summary>
            <div class="faq-answer">
                Normally, tools upload files to remote servers, process them, and download them back. Oltag-PDF loads open-source JavaScript packages (like pdf-lib and pdf.js) directly inside your browser. The file is processed using your CPU threads locally, and compiled into a downloadable Blob immediately.
            </div>
        </details>
        <details class="faq-item">
            <summary class="faq-question">Are my documents safe with Oltag-PDF?</summary>
            <div class="faq-answer">
                Yes, they are safer than on any other platform. Because files never leave your local computer, third parties can never inspect, copy, or save your confidential data.
            </div>
        </details>
        <details class="faq-item">
            <summary class="faq-question">Do I need to install any plugins or software?</summary>
            <div class="faq-answer">
                No, Oltag-PDF runs inside any standard browser (Chrome, Firefox, Safari, Edge) on both desktop computers and mobile devices.
            </div>
        </details>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="section-header" style="justify-content: center; border: none; margin-bottom: 40px;">
        <h2 class="section-title" style="font-size: 28px;">What Our Users Say</h2>
    </div>
    <div class="tools-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        <div class="tool-card" style="cursor: default; padding: 20px;">
            <p style="font-style: italic; font-size: 13.5px; color: var(--text-secondary); margin-bottom: 15px;">"Oltag-PDF processed my tax sheets in seconds. Knowing the documents didn't get uploaded to some unknown cloud server is a massive relief."</p>
            <h4 style="font-size: 14px; font-weight: 700;">Sarah K.</h4>
            <span style="font-size: 11px; color: var(--text-muted);">Finance Consultant</span>
        </div>
        <div class="tool-card" style="cursor: default; padding: 20px;">
            <p style="font-style: italic; font-size: 13.5px; color: var(--text-secondary); margin-bottom: 15px;">"The layout builder is outstanding. Dragging pages to merge PDFs directly on my phone was smooth and fast. Highly recommended!"</p>
            <h4 style="font-size: 14px; font-weight: 700;">David M.</h4>
            <span style="font-size: 11px; color: var(--text-muted);">Creative Director</span>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section" style="text-align: center;">
    <h2 class="hero-title" style="font-size: 32px; margin-bottom: 10px;">Stay Updated</h2>
    <p style="color: var(--text-secondary); max-width: 500px; margin: 0 auto 20px;">Get updates on new tools, client-side libraries, and security tips.</p>
    <form class="newsletter-form">
        <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
        <button type="submit" class="btn-gradient">Subscribe</button>
    </form>
</section>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
