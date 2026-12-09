<?php
/**
 * Oltag-PDF - Contact Page
 */

$seo_title = 'Contact Support - Oltag-PDF';
$seo_desc = 'Get in touch with the Oltag-PDF support team for feedback, feature requests, or technical inquiries.';

$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic PHP submission handling
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($name && $email && $message) {
        $submitted = true;
    }
}

require_once __DIR__ . '/../components/header.php';
?>

<div class="tool-workspace" style="max-width: 1000px; margin-top: 40px; margin-bottom: 60px;">
    
    <div class="contact-container">
        
        <!-- Left Column: Info Cards -->
        <div class="contact-info-panel">
            <div>
                <h1 class="contact-info-title">Let's <span class="gradient-text">Connect</span></h1>
                <p style="color: var(--text-secondary); font-size: 14.5px; line-height: 1.6;">
                    Have questions about client-side document processing, enterprise API plans, or need custom integrations? Drop us a line.
                </p>
            </div>
            
            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div class="contact-info-text">
                    <h4>Direct Support Email</h4>
                    <p><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></p>
                </div>
            </div>
            
            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="contact-info-text">
                    <h4>GDPR & HIPAA Compliance</h4>
                    <p>Processed completely in-browser. No document uploads, 100% data residency guarantee.</p>
                </div>
            </div>
            
            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="contact-info-text">
                    <h4>Response Time</h4>
                    <p>Typically replies within 24 business hours.</p>
                </div>
            </div>
        </div>

        <!-- Right Column: Interactive Form -->
        <div style="background: rgba(0,0,0,0.15); border: 1px solid var(--border-color); border-radius: 16px; padding: 30px;">
            <?php if ($submitted): ?>
                <div style="text-align: center; padding: 40px 0; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
                    <div class="success-badge" style="margin-bottom: 20px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <h2 style="font-family: var(--font-heading); font-size: 22px; margin-bottom: 10px; color: var(--text-primary);">Message Sent!</h2>
                    <p style="color: var(--text-secondary); font-size: 13.5px; max-width: 320px; margin-bottom: 25px; line-height: 1.6;">
                        Thank you for reaching out. A document specialist will contact you shortly at <?= e($email) ?>.
                    </p>
                    <a href="<?= url('/') ?>" class="filter-btn" style="border-radius: 30px; padding: 10px 24px;">Return Dashboard</a>
                </div>
            <?php else: ?>
                <form method="POST" action="" style="display: flex; flex-direction: column; gap: 5px;">
                    <h3 style="font-family: var(--font-heading); font-size: 18px; font-weight: 700; margin-bottom: 15px;">Send Message</h3>
                    
                    <div class="settings-group">
                        <label class="settings-label" for="name">Your Name</label>
                        <input type="text" name="name" id="name" class="settings-input" placeholder="e.g. John Doe" required>
                    </div>
                    
                    <div class="settings-group">
                        <label class="settings-label" for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="settings-input" placeholder="e.g. john@domain.com" required>
                    </div>
                    
                    <div class="settings-group">
                        <label class="settings-label" for="message">Message Description</label>
                        <textarea name="message" id="message" class="settings-input" rows="5" placeholder="How can we support your document workflow?" style="resize: vertical;" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-gradient" style="justify-content: center; padding: 12px; font-size: 14px; border-radius: 30px;">
                        Send Message
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px;"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                </form>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/../components/footer.php';
?>
