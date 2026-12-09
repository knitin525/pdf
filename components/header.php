<?php
/**
 * Oltag-PDF - Global Header Component
 */
$page_title = isset($tool) ? $tool['seo_title'] : (isset($seo_title) ? $seo_title : SITE_NAME . ' - ' . SITE_TAGLINE);
$page_desc = isset($tool) ? $tool['seo_desc'] : (isset($seo_desc) ? $seo_desc : 'A premium, modern client-side PDF tools suite. Merge, split, rotate, delete pages, sign, protect, and edit PDF files in-browser securely.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_desc) ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_desc) ?>">
    <meta property="og:url" content="<?= e(SITE_URL . $_SERVER['REQUEST_URI']) ?>">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="<?= e($page_title) ?>">
    <meta property="twitter:description" content="<?= e($page_desc) ?>">

    <!-- PWA Manifest & Icons -->
    <link rel="manifest" href="<?= url('/manifest.json') ?>">
    <meta name="theme-color" content="#d72116">
    <link rel="icon" type="image/png" href="<?= url('/favicon.png?v=2') ?>" id="favicon">
    <link rel="shortcut icon" href="<?= url('/favicon.ico?v=2') ?>" type="image/x-icon">

    <!-- CSS stylesheets -->
    <link rel="stylesheet" href="<?= url('/assets/css/style.css?v=' . filemtime(__DIR__ . '/../assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= url('/assets/css/tools.css?v=' . filemtime(__DIR__ . '/../assets/css/tools.css')) ?>">

    <!-- JSON-LD SEO Schema Injections -->
    <?= get_schema_markup($tool_id ?? null) ?>
</head>
<body>

    <!-- Dynamic Header Navigation -->
    <header class="header-nav">
        <div class="nav-left">
            <a href="<?= url('/') ?>" class="logo-link header-logo-box">
                <img src="<?= url('/assets/images/logo.png') ?>" alt="<?= e(SITE_NAME) ?> Logo" class="logo-img-light">
                <img src="<?= url('/assets/images/footer%20oltag.png') ?>" alt="<?= e(SITE_NAME) ?> Logo" class="logo-img-dark">
            </a>

            <nav class="primary-nav" aria-label="Primary PDF Tools">
                <a href="<?= url('/merge-pdf') ?>" class="nav-item <?= ($tool_id ?? '') === 'merge-pdf' ? 'active' : '' ?>">Merge PDF</a>
                <a href="<?= url('/split-pdf') ?>" class="nav-item <?= ($tool_id ?? '') === 'split-pdf' ? 'active' : '' ?>">Split PDF</a>
                <a href="<?= url('/compress-pdf') ?>" class="nav-item <?= ($tool_id ?? '') === 'compress-pdf' ? 'active' : '' ?>">Compress PDF</a>

                <div class="nav-dropdown">
                    <button type="button" class="nav-item nav-dropdown-trigger">
                        Convert PDF
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="mega-menu mega-menu-2col">
                        <div class="mega-col">
                            <div class="mega-col-title">Convert to PDF</div>
                            <?php foreach ($GLOBALS['TOOLS'] as $tid => $t): if ($t['category'] !== 'convert-to') continue; ?>
                                <a href="<?= url('/' . $tid) ?>" class="mega-link">
                                    <span class="mega-icon"><?= render_tool_icon($tid) ?></span>
                                    <span><?= e($t['name']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="mega-col">
                            <div class="mega-col-title">Convert from PDF</div>
                            <?php foreach ($GLOBALS['TOOLS'] as $tid => $t): if ($t['category'] !== 'convert-from') continue; ?>
                                <a href="<?= url('/' . $tid) ?>" class="mega-link">
                                    <span class="mega-icon"><?= render_tool_icon($tid) ?></span>
                                    <span><?= e($t['name']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="nav-dropdown">
                    <button type="button" class="nav-item nav-dropdown-trigger">
                        All PDF Tools
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="mega-menu mega-menu-4col">
                        <?php foreach ($GLOBALS['CATEGORIES'] as $cid => $cinfo): ?>
                        <div class="mega-col">
                            <div class="mega-col-title"><?= e($cinfo['name']) ?></div>
                            <?php foreach ($GLOBALS['TOOLS'] as $tid => $t): if ($t['category'] !== $cid) continue; ?>
                                <a href="<?= url('/' . $tid) ?>" class="mega-link">
                                    <span class="mega-icon"><?= render_tool_icon($tid) ?></span>
                                    <span><?= e($t['name']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </nav>
        </div>

        <div class="nav-actions">
            <?php $nav_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
            <!-- Navigation links -->
            <a href="<?= url('/blog') ?>" class="nav-item <?= str_starts_with($nav_path, url('/blog')) ? 'active' : '' ?>">Blog</a>
            <a href="<?= url('/contact') ?>" class="nav-item <?= $nav_path === url('/contact') ? 'active' : '' ?>">Contact</a>

            <!-- Theme switcher -->
            <button id="theme-toggle" class="btn-toggle" aria-label="Toggle Theme">
                <!-- Sun Icon -->
                <svg class="light-theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                <!-- Moon Icon -->
                <svg class="dark-theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>
        </div>
    </header>

    <!-- Main Content Area -->
    <main style="flex-grow: 1; width: 100%;">
