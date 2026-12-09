<?php
/**
 * Oltag-PDF - Privacy Policy
 */

$seo_title = 'Privacy Policy - Oltag-PDF';
$seo_desc = 'Learn how Oltag-PDF protects your privacy by processing all PDF and image files client-side directly in your web browser.';

require_once __DIR__ . '/../components/header.php';
?>

<div class="tool-workspace" style="max-width: 800px; margin-top: 40px; margin-bottom: 60px;">
    <article style="background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-premium);">
        <header style="margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
            <h1 class="hero-title" style="font-size: 32px; text-align: left; margin: 0; line-height: 1.2;">
                Privacy Policy
            </h1>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;">Last Updated: June 30, 2026</p>
        </header>

        <div style="line-height: 1.8; font-size: 15px; color: var(--text-secondary);">
            <p style="margin-bottom: 20px;">At Oltag-PDF, your privacy is our absolute priority. Unlike typical document conversion websites, we operate a client-side execution model which completely prevents file collection.</p>
            
            <h3 style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 30px 0 15px;">1. File Processing Safeguards</h3>
            <p style="margin-bottom: 20px;">Any document you drag-and-drop into Oltag-PDF is processed locally inside your web browser using HTML5, CSS3, JavaScript, and WebAssembly APIs. Files are not transferred or saved onto our servers. Once processing finishes, the output is directly served to your device via local download streams.</p>
            
            <h3 style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 30px 0 15px;">2. Cookies & Local Storage</h3>
            <p style="margin-bottom: 20px;">We use standard functional cookies and HTML5 LocalStorage to remember your dashboard user preferences, theme setting (light/dark mode), and a list of your recently used tools. These cookies do not track cross-site details or hold personal identifiers.</p>

            <h3 style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 30px 0 15px;">3. Data Regulation Compliance</h3>
            <p style="margin-bottom: 20px;">Because no document uploads occur, Oltag-PDF is fully compliant with strict data protection frameworks including <strong>GDPR (General Data Protection Regulation)</strong>, <strong>CCPA (California Consumer Privacy Act)</strong>, and <strong>HIPAA (Health Insurance Portability and Accountability Act)</strong>.</p>
        </div>
    </article>
</div>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
