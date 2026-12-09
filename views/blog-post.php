<?php
/**
 * Oltag-PDF - Individual Blog Article View
 */

require_once __DIR__ . '/../components/ads.php';

// Mock content database matching slug
$posts_content = [
    'how-to-merge-pdf' => [
        'title' => 'How to Merge PDF Files Online Safely',
        'desc' => 'Learn how to combine multiple PDF documents into one single file without risking your privacy or layout format.',
        'date' => 'June 28, 2026',
        'read_time' => '4 min read',
        'image' => '/assets/images/blog/blog-merge-pdf.jpg',
        'content' => '
            <p>Merging PDF files is one of the most common administrative tasks. Whether you are assembling a report, combining financial sheets, or compiling contract clauses, you need a quick way to bundle your sheets.</p>
            <h3>The Risks of Cloud Tools</h3>
            <p>Most online PDF mergers upload your documents to their cloud servers. While convenient, this opens up major vulnerabilities. If you are uploading documents containing corporate assets, bank statements, or user data, you are potentially breaching data regulations (such as GDPR or HIPAA).</p>
            <h3>Oltag-PDF client-side solution</h3>
            <p>Oltag-PDF compiles files directly in the client browser using WebAssembly. This means the merger occurs using your local memory space, and the merged file is downloaded directly as a browser stream. The document never leaves your machine.</p>
            <h3>Step-by-Step Instructions</h3>
            <ol>
                <li>Open the <a href="merge-pdf">Merge PDF tool</a> on Oltag-PDF.</li>
                <li>Drag and drop your PDF files into the highlighted target box.</li>
                <li>Drag card thumbnails to reorder them in the sequence you need.</li>
                <li>Click <strong>Process File</strong> to run the local compiler.</li>
                <li>Click <strong>Download File</strong> to save the merged output.</li>
            </ol>
        '
    ],
    'how-to-compress-pdf' => [
        'title' => 'How to Compress PDFs Without Quality Loss',
        'desc' => 'Discover the secrets behind resizing and shrinking document file sizes while maintaining crystal-clear text quality.',
        'date' => 'June 25, 2026',
        'read_time' => '5 min read',
        'image' => '/assets/images/blog/blog-compress-pdf.jpg',
        'content' => '
            <p>PDF documents can grow very large, especially when they contain high-resolution scans, images, and heavy font libraries. Large PDFs are difficult to email, slow to load, and consume valuable server storage space.</p>
            <h3>How Compression Works</h3>
            <p>Standard compression programs shrink PDFs by rebuilding internal objects. This includes down-sampling high-resolution images, dropping unused font records, and stripping internal XML metadata tags that add bloat.</p>
            <h3>Choosing the Right Compression Balance</h3>
            <p>When compressing your document, you should target three main tiers:</p>
            <ul>
                <li><strong>Extreme Compression:</strong> Reduces image resolution significantly, ideal for pure text sheets or fast drafts.</li>
                <li><strong>Recommended Compression:</strong> Retains high text sharpness and reduces graphics resolution slightly to fit email attachments.</li>
                <li><strong>Low Compression:</strong> Focuses on stripping metadata while preserving absolute graphic fidelity.</li>
            </ul>
        '
    ],
    'browser-pdf-safety' => [
        'title' => 'Why Browser-Based PDF Tools are Safer than Cloud Uploads',
        'desc' => 'A deep-dive analysis on how WebAssembly and client-side processing protect sensitive company documents from leaks.',
        'date' => 'June 18, 2026',
        'read_time' => '6 min read',
        'image' => '/assets/images/blog/blog-browser-safety.jpg',
        'content' => '
            <p>For over a decade, web users have relied on cloud platforms to convert, compress, and edit documents. However, corporate data governance requirements have changed dramatically, making remote file uploads a compliance liability.</p>
            <h3>The Evolution of Browser Engines</h3>
            <p>Historically, browsers were too slow to execute heavy file conversions. Modern browser engines support <strong>WebAssembly (WASM)</strong> and high-speed JavaScript compilation, allowing apps to run C/C++ or Rust binaries directly in the client window at near-native speeds.</p>
            <h3>No Server Storage = Absolute Security</h3>
            <p>Because processing takes place locally inside your browser sandbox, Oltag-PDF is completely safe. The files never pass over the network to a central backend. Even if a cyberattack targeted our domain, there is no centralized document database to breach.</p>
        '
    ]
];

$slug = $article_slug ?? '';
if (!isset($posts_content[$slug])) {
    // Redirect to blog home
    header('Location: ' . url('/blog'));
    exit;
}

$post = $posts_content[$slug];
$seo_title = $post['title'] . ' | Oltag-PDF Blog';
$seo_desc = $post['desc'];

require_once __DIR__ . '/../components/header.php';
?>

<div class="reading-progress-bar" id="reading-bar"></div>

<div class="tool-workspace" style="max-width: 1100px; margin-top: 40px;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 25px; font-size: 13px; color: var(--text-secondary);">
        <a href="<?= url('/') ?>">Home</a> &gt; 
        <a href="<?= url('/blog') ?>">Blog</a> &gt; 
        <span style="color: var(--text-primary); font-weight: 600;"><?= e($post['title']) ?></span>
    </div>

    <!-- Workspace Container (Split Layout) -->
    <div class="workspace-container" style="align-items: start;">
        
        <!-- Left Side: Main Article -->
        <article style="background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-premium);">
            <header style="margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
                <span class="blog-meta-badge" style="margin-bottom: 10px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px; height:12px; margin-right:4px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?= e($post['date']) ?> &bull; <?= e($post['read_time']) ?>
                </span>
                <h1 class="hero-title" style="font-size: 32px; text-align: left; margin: 10px 0 0; line-height: 1.25;">
                    <?= e($post['title']) ?>
                </h1>
            </header>

            <?php if (!empty($post['image'])): ?>
                <div class="blog-post-cover">
                    <img src="<?= url($post['image']) ?>" alt="<?= e($post['title']) ?>">
                </div>
            <?php endif; ?>

            <!-- Main Body -->
            <div class="blog-body-text" style="line-height: 1.8; font-size: 15px; color: var(--text-secondary);">
                <?= $post['content'] ?>
            </div>

            <div style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 30px; text-align: center;">
                <a href="<?= url('/blog') ?>" class="filter-btn" style="border-radius: 30px; display: inline-flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px;"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Back to Articles
                </a>
            </div>
        </article>

        <!-- Right Side: Sidebar Widget Panel -->
        <aside class="settings-panel" style="padding: 24px; width: 100%;">
            <h3 class="panel-title" style="font-size: 16px; margin-bottom: 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                Quick PDF Utilities
            </h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="<?= url('/merge-pdf') ?>" class="contact-info-card" style="padding: 12px; gap: 10px;">
                    <div class="contact-info-icon" style="width: 32px; height: 32px; border-radius: 6px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M12 22V12h10M2 12h10V2"/></svg>
                    </div>
                    <div class="contact-info-text">
                        <h4 style="font-size: 13.5px; margin: 0; font-weight:600;">Merge PDF</h4>
                    </div>
                </a>
                <a href="<?= url('/compress-pdf') ?>" class="contact-info-card" style="padding: 12px; gap: 10px;">
                    <div class="contact-info-icon" style="width: 32px; height: 32px; border-radius: 6px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M4 14h16M4 10h16M12 4v6M12 20v-6"/></svg>
                    </div>
                    <div class="contact-info-text">
                        <h4 style="font-size: 13.5px; margin: 0; font-weight:600;">Compress PDF</h4>
                    </div>
                </a>
                <a href="<?= url('/split-pdf') ?>" class="contact-info-card" style="padding: 12px; gap: 10px;">
                    <div class="contact-info-icon" style="width: 32px; height: 32px; border-radius: 6px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="12" y1="3" x2="12" y2="21"/></svg>
                    </div>
                    <div class="contact-info-text">
                        <h4 style="font-size: 13.5px; margin: 0; font-weight:600;">Split PDF</h4>
                    </div>
                </a>
            </div>
            
            <div style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 20px; text-align: center;">
                <span style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 12px;">Require lock security?</span>
                <a href="<?= url('/protect-pdf') ?>" class="btn-gradient" style="font-size: 11px; padding: 10px 18px; width: 100%; justify-content: center; border-radius: 20px; text-decoration:none;">
                    Protect Document
                </a>
            </div>
        </aside>

    </div>

    <!-- Ad Banner -->
    <?php render_ad_slot('horizontal'); ?>
</div>

<script>
// Script to control scroll progress bar
window.addEventListener('scroll', () => {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    const bar = document.getElementById('reading-bar');
    if (bar) bar.style.width = scrolled + '%';
});
</script>

<style>
.blog-body-text h3 {
    font-family: var(--font-heading);
    font-size: 20px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 35px 0 15px;
}
.blog-body-text p {
    margin-bottom: 20px;
}
.blog-body-text ul, .blog-body-text ol {
    margin-bottom: 20px;
    padding-left: 20px;
}
.blog-body-text li {
    margin-bottom: 8px;
}
.blog-body-text a {
    color: var(--primary);
    text-decoration: underline;
}
</style>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
