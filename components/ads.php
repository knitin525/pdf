<?php
/**
 * Oltag-PDF - AdSense Placeholder Component
 */
function render_ad_slot($type = 'horizontal') {
    // Clean responsive ad spaces. Swap with actual AdSense code in production.
    echo '<div class="ads-banner-container" data-ad-slot="' . e($type) . '">';
    echo '<span>ADVERTISEMENT - SPONSOR DECK</span>';
    echo '</div>';
}
