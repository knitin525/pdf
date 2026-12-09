<?php
/**
 * Oltag-PDF - 404 Not Found Page
 */

$seo_title = 'Page Not Found - Oltag-PDF';
$seo_desc = 'The page you requested could not be found. Return to Oltag-PDF to access 45+ free client-side PDF tools.';

require_once __DIR__ . '/../components/header.php';
?>

<div class="tool-workspace" style="max-width: 600px; text-align: center; margin-top: 80px; margin-bottom: 80px;">
    <div style="background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 60px 40px; box-shadow: var(--shadow-premium);">
        <h1 class="hero-title" style="font-size: 80px; line-height: 1; margin-bottom: 20px; font-weight: 800;">
            <span class="gradient-text">404</span>
        </h1>
        <h2 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 15px;">Page Not Found</h2>
        <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 30px; line-height: 1.6;">
            The page you are looking for does not exist or has been moved. Use the button below to return to the dashboard and browse our PDF tools.
        </p>
        <a href="<?= url('/') ?>" class="btn-gradient">
            Return to Dashboard
        </a>
    </div>
</div>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
