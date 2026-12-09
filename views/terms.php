<?php
/**
 * Oltag-PDF - Terms of Service
 */

$seo_title = 'Terms of Service - Oltag-PDF';
$seo_desc = 'Review the Terms of Service and usage license details for Oltag-PDF client-side tools.';

require_once __DIR__ . '/../components/header.php';
?>

<div class="tool-workspace" style="max-width: 800px; margin-top: 40px; margin-bottom: 60px;">
    <article style="background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-premium);">
        <header style="margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
            <h1 class="hero-title" style="font-size: 32px; text-align: left; margin: 0; line-height: 1.2;">
                Terms of Service
            </h1>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;">Last Updated: June 30, 2026</p>
        </header>

        <div style="line-height: 1.8; font-size: 15px; color: var(--text-secondary);">
            <p style="margin-bottom: 20px;">Welcome to Oltag-PDF. By accessing or using our website, you agree to comply with and be bound by the following terms and conditions.</p>
            
            <h3 style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 30px 0 15px;">1. Usage License</h3>
            <p style="margin-bottom: 20px;">Oltag-PDF grants you a free, non-exclusive, revocable license to use our in-browser PDF utilities for personal or commercial purposes. You agree not to exploit the website to distribute malicious files or violate local copyrights.</p>
            
            <h3 style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 30px 0 15px;">2. Disclaimer of Warranties</h3>
            <p style="margin-bottom: 20px;">Our tools are provided "as is" and "as available" without warranties of any kind. While we construct our client-side modules to avoid errors, we make no representations regarding the suitability of files for specific legal, tax, or business registries.</p>
        </div>
    </article>
</div>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
