<?php
/**
 * Oltag-PDF - Dynamic PWA Manifest Generator
 */

header('Content-Type: application/json; charset=utf-8');
?>
{
  "name": "Oltag-PDF - Premium Client-Side PDF Tools",
  "short_name": "Oltag-PDF",
  "start_url": "<?= e(url('/')) ?>",
  "display": "standalone",
  "background_color": "#090b11",
  "theme_color": "#d72116",
  "description": "Secure, lightning-fast client-side PDF editing in your browser.",
  "icons": [
    {
      "src": "<?= e(url('/assets/images/icon-192x192.png')) ?>",
      "sizes": "192x192",
      "type": "image/png"
    },
    {
      "src": "<?= e(url('/assets/images/icon-512x512.png')) ?>",
      "sizes": "512x512",
      "type": "image/png"
    }
  ]
}
