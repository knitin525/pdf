<?php
/**
 * Oltag-PDF - Dynamic robots.txt Handler
 */

header('Content-Type: text/plain; charset=utf-8');
?>
User-agent: *
Allow: /

Sitemap: <?= e(SITE_URL . url('/sitemap.xml')) ?>
