<?php
/**
 * Oltag-PDF - Dynamic Sitemap Generator
 * Outputs valid XML sitemap of all active tools and pages.
 */

header('Content-Type: application/xml; charset=utf-8');

// Ensure correct line endings
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Main URLs -->
    <url>
        <loc><?= e(SITE_URL . url('/')) ?></loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc><?= e(SITE_URL . url('/blog')) ?></loc>
        <priority>0.7</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc><?= e(SITE_URL . url('/contact')) ?></loc>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc><?= e(SITE_URL . url('/privacy-policy')) ?></loc>
        <priority>0.3</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc><?= e(SITE_URL . url('/terms')) ?></loc>
        <priority>0.3</priority>
        <changefreq>monthly</changefreq>
    </url>

    <!-- Dynamic Tool URLs -->
    <?php foreach ($GLOBALS['TOOLS'] as $tid => $tool): ?>
    <url>
        <loc><?= e(SITE_URL . url('/' . $tid)) ?></loc>
        <priority>0.9</priority>
        <changefreq>weekly</changefreq>
    </url>
    <?php endforeach; ?>
</urlset>
