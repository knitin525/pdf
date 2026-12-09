<?php
/**
 * Oltag-PDF - Blog Landing Page
 */

require_once __DIR__ . '/../components/ads.php';

// Define blog posts database in-memory
$GLOBALS['BLOG_POSTS'] = [
    'how-to-merge-pdf' => [
        'title' => 'How to Merge PDF Files Online Safely',
        'desc' => 'Learn how to combine multiple PDF documents into one single file without risking your privacy or layout format.',
        'date' => 'June 28, 2026',
        'read_time' => '4 min read',
        'image' => '/assets/images/blog/blog-merge-pdf.jpg'
    ],
    'how-to-compress-pdf' => [
        'title' => 'How to Compress PDFs Without Quality Loss',
        'desc' => 'Discover the secrets behind resizing and shrinking document file sizes while maintaining crystal-clear text quality.',
        'date' => 'June 25, 2026',
        'read_time' => '5 min read',
        'image' => '/assets/images/blog/blog-compress-pdf.jpg'
    ],
    'browser-pdf-safety' => [
        'title' => 'Why Browser-Based PDF Tools are Safer than Cloud Uploads',
        'desc' => 'A deep-dive analysis on how WebAssembly and client-side processing protect sensitive company documents from leaks.',
        'date' => 'June 18, 2026',
        'read_time' => '6 min read',
        'image' => '/assets/images/blog/blog-browser-safety.jpg'
    ]
];

$seo_title = 'Oltag-PDF Blog - Ultimate PDF Tips, Security Guides & Tutorials';
$seo_desc = 'Read the latest tutorials, guides, and security breakdowns on managing, converting, and editing PDF documents securely.';

require_once __DIR__ . '/../components/header.php';
?>

<div class="tool-workspace" style="max-width: 1000px;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; font-size: 13px; color: var(--text-secondary);">
        <a href="<?= url('/') ?>">Home</a> &gt; 
        <span style="color: var(--text-primary); font-weight: 600;">Blog</span>
    </div>

    <!-- Title -->
    <div style="margin-bottom: 40px; text-align: center;">
        <h1 class="hero-title" style="font-size: 38px; margin-bottom: 10px;">
            Oltag-PDF <span class="gradient-text">Insights</span>
        </h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 15px;">
            Helpful tutorials, guides, and security compliance analyses written by document processing experts.
        </p>
    </div>

    <!-- Ad Banner -->
    <?php render_ad_slot('horizontal'); ?>

    <!-- Featured Post -->
    <?php 
    $posts = $GLOBALS['BLOG_POSTS'];
    $featured_slug = key($posts);
    $featured = array_shift($posts);
    ?>
    <div class="blog-featured-card">
        <div class="blog-featured-content">
            <span class="blog-meta-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px; margin-right: 4px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Featured Article
            </span>
            <h2 class="hero-title" style="font-size: 26px; text-align: left; margin-bottom: 15px; line-height: 1.3;">
                <a href="<?= url('/blog/' . $featured_slug) ?>"><?= e($featured['title']) ?></a>
            </h2>
            <p style="color: var(--text-secondary); margin-bottom: 25px; font-size: 14.5px;">
                <?= e($featured['desc']) ?>
            </p>
            <div style="display: flex; align-items: center; justify-content: space-between; margin-top: auto; flex-wrap: wrap; gap: 15px;">
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 500;">
                    <?= e($featured['date']) ?> &bull; <?= e($featured['read_time']) ?>
                </span>
                <a href="<?= url('/blog/' . $featured_slug) ?>" class="btn-gradient" style="padding: 8px 20px; font-size: 12px; border-radius: 20px;">
                    Read Article
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 12px; height: 12px;"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
        <a href="<?= url('/blog/' . $featured_slug) ?>" class="blog-featured-image">
            <img src="<?= url($featured['image']) ?>" alt="<?= e($featured['title']) ?>" loading="lazy">
        </a>
    </div>

    <!-- Section Header -->
    <div class="section-header" style="margin-bottom: 30px;">
        <h2 class="section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; color: var(--primary);"><path d="M12 20h9M3 20h6M5 4h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/></svg>
            All Articles
        </h2>
    </div>

    <!-- Grid -->
    <div class="blog-post-grid" style="margin-bottom: 50px;">
        <?php foreach ($posts as $slug => $post): ?>
            <article class="blog-card">
                <a href="<?= url('/blog/' . $slug) ?>" class="blog-card-image">
                    <img src="<?= url($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                </a>
                <div class="blog-card-content">
                    <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; margin-bottom: 10px; display: block;">
                        <?= e($post['date']) ?> &bull; <?= e($post['read_time']) ?>
                    </span>
                    <h3 class="blog-card-title">
                        <a href="<?= url('/blog/' . $slug) ?>"><?= e($post['title']) ?></a>
                    </h3>
                    <p class="blog-card-desc"><?= e($post['desc']) ?></p>
                    <a href="<?= url('/blog/' . $slug) ?>" style="font-size: 13.2px; color: var(--primary); font-weight: 700; display: inline-flex; align-items: center; gap: 5px; margin-top: auto; text-decoration: none;">
                        Read Article 
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px;"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Ad Banner -->
    <?php render_ad_slot('horizontal'); ?>
</div>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
