<?php
/**
 * Oltag-PDF - Helper Functions
 */

/**
 * Returns dynamic relative URL path to handle subdirectories cleanly.
 */
function url($path = '') {
    $script_name = $_SERVER['SCRIPT_NAME'];
    $base_path = dirname($script_name);
    if ($base_path === '/' || $base_path === '\\') {
        $base_path = '';
    }
    return $base_path . '/' . ltrim($path, '/');
}

/**
 * Clean string output for safety.
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generates and outputs JSON-LD schema markup for SEO.
 */
function get_schema_markup($tool_id = null) {
    $schemas = [];

    // Global Breadcrumb Schema
    $breadcrumbs = [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => SITE_URL . url('/')
            ]
        ]
    ];

    if ($tool_id && isset($GLOBALS['TOOLS'][$tool_id])) {
        $tool = $GLOBALS['TOOLS'][$tool_id];
        
        // Add item to breadcrumb
        $breadcrumbs['itemListElement'][] = [
            "@type" => "ListItem",
            "position" => 2,
            "name" => $tool['name'],
            "item" => SITE_URL . url('/' . $tool_id)
        ];
        
        $schemas[] = $breadcrumbs;

        // Tool Product / SoftwareApplication Schema
        $schemas[] = [
            "@context" => "https://schema.org",
            "@type" => "SoftwareApplication",
            "name" => $tool['name'],
            "operatingSystem" => "Windows, macOS, Linux, iOS, Android",
            "applicationCategory" => "OfficeApplication",
            "offers" => [
                "@type" => "Offer",
                "price" => "0.00",
                "priceCurrency" => "USD"
            ]
        ];

        // FAQ Schema if tools has FAQs
        if (!empty($tool['faqs'])) {
            $faq_list = [];
            foreach ($tool['faqs'] as $faq) {
                $faq_list[] = [
                    "@type" => "Question",
                    "name" => $faq['q'],
                    "acceptedAnswer" => [
                        "@type" => "Answer",
                        "text" => $faq['a']
                    ]
                ];
            }
            $schemas[] = [
                "@context" => "https://schema.org",
                "@type" => "FAQPage",
                "mainEntity" => $faq_list
            ];
        }
    } else {
        // Home sitemap Breadcrumbs
        $schemas[] = $breadcrumbs;
    }

    $output = '';
    foreach ($schemas as $schema) {
        $output .= '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }

    return $output;
}


/**
 * Generates an original, multi-color SVG icon tailored to each tool's name & format.
 */
function render_tool_icon($tool_id) {
    // Reusable mini format badge builder (PDF, DOC, XLS, PPT, IMG, HTML, TXT)
    $docBadge = function($label, $bg, $fold, $x = 2, $y = 4, $w = 24, $h = 30) {
        $rx = 4;
        $fx = $x + $w - 7;
        $fy = $y + 7;
        $tx = $x + $w / 2;
        $ty = $y + $h * 0.66;
        return '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="'.$rx.'" fill="'.$bg.'"/>'
             . '<polygon points="'.$fx.','.$y.' '.($x+$w).','.$fy.' '.$fx.','.$fy.'" fill="'.$fold.'"/>'
             . '<text x="'.$tx.'" y="'.$ty.'" text-anchor="middle" fill="#ffffff" font-family="Inter,Arial,sans-serif" font-weight="800" font-size="8.5">'.$label.'</text>';
    };

    $convertArrow = '<path d="M22 14h6m0 0l-2.5-2.5M28 14l-2.5 2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.7"/>';

    $icons = [
        // Format conversions (To PDF)
        'word-to-pdf' => $docBadge('DOC', '#2563eb', '#93c5fd', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#2563eb" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'excel-to-pdf' => $docBadge('XLS', '#16a34a', '#86efac', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#16a34a" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'powerpoint-to-pdf' => $docBadge('PPT', '#ea580c', '#fdba74', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#ea580c" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'jpg-to-pdf' => $docBadge('JPG', '#0284c7', '#7dd3fc', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#0284c7" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'png-to-pdf' => $docBadge('PNG', '#0d9488', '#5eead4', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#0d9488" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'html-to-pdf' => $docBadge('HTML', '#7c3aed', '#c4b5fd', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#7c3aed" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'txt-to-pdf' => $docBadge('TXT', '#475569', '#cbd5e1', 2, 4, 21, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#475569" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',

        // Format conversions (From PDF)
        'pdf-to-word' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('DOC', '#2563eb', '#93c5fd', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'pdf-to-excel' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('XLS', '#16a34a', '#86efac', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'pdf-to-powerpoint' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('PPT', '#ea580c', '#fdba74', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'pdf-to-jpg' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('JPG', '#0284c7', '#7dd3fc', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'pdf-to-png' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('PNG', '#0d9488', '#5eead4', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'pdf-to-html' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('HTML', '#7c3aed', '#c4b5fd', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'pdf-to-txt' => $docBadge('PDF', '#e5322d', '#fca5a5', 2, 4, 21, 26) . $docBadge('TXT', '#475569', '#cbd5e1', 25, 18, 21, 26) . '<path d="M26 11h7a3 3 0 0 1 3 3v2m-2-1.5L36 16l2-1.5" stroke="#e5322d" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',

        // Edit & Organize tools
        'merge-pdf' => $docBadge('PDF', '#fca5a5', '#fecaca', 6, 4, 20, 26) . $docBadge('PDF', '#e5322d', '#fca5a5', 20, 14, 22, 28) . '<path d="M12 34l8-4m0 0l-4-2m4 2l-2 4" stroke="#ffffff" stroke-width="2" fill="none" stroke-linecap="round"/>',
        'split-pdf' => $docBadge('1', '#e5322d', '#fca5a5', 3, 10, 17, 26) . $docBadge('2', '#f97316', '#fed7aa', 28, 10, 17, 26) . '<line x1="24" y1="5" x2="24" y2="43" stroke="#94a3b8" stroke-width="2" stroke-dasharray="3 3"/>',
        'compress-pdf' => $docBadge('PDF', '#16a34a', '#86efac', 11, 8, 26, 32) . '<path d="M4 24h6m0 0l-2.5-2.5M10 24l-2.5 2.5M44 24h-6m0 0l2.5-2.5M38 24l2.5 2.5" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>',
        'rotate-pdf' => $docBadge('PDF', '#0ea5e9', '#bae6fd', 10, 12, 24, 30) . '<path d="M37 14a11 11 0 0 0-18-5m18 5v-5m0 5h-5" stroke="#0ea5e9" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
        'delete-pages' => $docBadge('PDF', '#e5322d', '#fca5a5', 8, 8, 24, 32) . '<circle cx="35" cy="34" r="9" fill="#ef4444" stroke="#ffffff" stroke-width="2"/><path d="M31.5 30.5l7 7m0-7l-7 7" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>',
        'extract-pages' => $docBadge('PDF', '#f59e0b', '#fde68a', 6, 12, 22, 28) . $docBadge('NEW', '#10b981', '#a7f3d0', 22, 6, 20, 26) . '<path d="M29 36l6-6m0 0h-4m4 0v4" stroke="#10b981" stroke-width="2.2" fill="none" stroke-linecap="round"/>',
        'organize-pages' => '<rect x="6" y="6" width="16" height="16" rx="3" fill="#e5322d"/><rect x="26" y="6" width="16" height="16" rx="3" fill="#f59e0b"/><rect x="6" y="26" width="16" height="16" rx="3" fill="#3b82f6"/><rect x="26" y="26" width="16" height="16" rx="3" fill="#10b981"/>',
        'add-page-numbers' => $docBadge('123', '#6366f1', '#c7d2fe', 11, 7, 26, 34),
        'add-watermark' => $docBadge('PDF', '#ec4899', '#fbcfe8', 11, 7, 26, 34) . '<rect x="6" y="20" width="36" height="9" rx="3" transform="rotate(-18 24 24)" fill="rgba(255,255,255,0.9)"/><text x="24" y="27" text-anchor="middle" transform="rotate(-18 24 24)" fill="#ec4899" font-family="Inter,sans-serif" font-weight="800" font-size="6.5">STAMP</text>',
        'remove-watermark' => $docBadge('PDF', '#64748b', '#cbd5e1', 11, 7, 26, 34) . '<line x1="8" y1="38" x2="40" y2="10" stroke="#ef4444" stroke-width="3" stroke-linecap="round"/>',
        'crop-pdf' => '<path d="M12 4v30h30M4 12h30v30" stroke="#f59e0b" stroke-width="3.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="16" y="16" width="14" height="14" rx="2" fill="#e5322d" opacity="0.85"/>',
        'resize-pdf' => '<rect x="8" y="8" width="32" height="32" rx="5" fill="#3b82f6" opacity="0.18" stroke="#3b82f6" stroke-width="2"/><path d="M15 33l18-18m0 0h-7m7 0v7M15 33h7m-7 0v-7" stroke="#3b82f6" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',

        // Security & Utilities
        'protect-pdf' => $docBadge('PDF', '#e5322d', '#fca5a5', 8, 8, 24, 32) . '<rect x="26" y="25" width="16" height="14" rx="3" fill="#f59e0b" stroke="#ffffff" stroke-width="1.5"/><path d="M30 25v-3a4 4 0 0 1 8 0v3" stroke="#f59e0b" stroke-width="2.5" fill="none"/>',
        'unlock-pdf' => $docBadge('PDF', '#10b981', '#a7f3d0', 8, 8, 24, 32) . '<rect x="26" y="25" width="16" height="14" rx="3" fill="#10b981" stroke="#ffffff" stroke-width="1.5"/><path d="M30 25v-3a4 4 0 0 1 7.5-1.8" stroke="#10b981" stroke-width="2.5" fill="none" stroke-linecap="round"/>',
        'ocr-pdf' => $docBadge('OCR', '#8b5cf6', '#ddd6fe', 8, 7, 24, 32) . '<circle cx="34" cy="33" r="7" fill="#ffffff" stroke="#8b5cf6" stroke-width="2.5"/><line x1="39" y1="38" x2="44" y2="43" stroke="#8b5cf6" stroke-width="3" stroke-linecap="round"/>',
        'sign-pdf' => $docBadge('PDF', '#2563eb', '#93c5fd', 8, 7, 24, 32) . '<path d="M24 38c3-4 6 2 9-2l8-11 3 3-8 11z" fill="#f59e0b" stroke="#ffffff" stroke-width="1.2"/>',
        'fill-pdf-forms' => '<rect x="10" y="6" width="28" height="36" rx="4" fill="#0ea5e9"/><rect x="15" y="13" width="6" height="6" rx="1.5" fill="#ffffff"/><rect x="24" y="15" width="10" height="2.5" rx="1" fill="#bae6fd"/><rect x="15" y="23" width="6" height="6" rx="1.5" fill="#ffffff"/><rect x="24" y="25" width="10" height="2.5" rx="1" fill="#bae6fd"/><rect x="15" y="33" width="19" height="3" rx="1" fill="#bae6fd"/>',
        'flatten-pdf' => '<polygon points="24,8 42,16 24,24 6,16" fill="#e5322d"/><polygon points="24,20 42,28 24,36 6,28" fill="#f59e0b" opacity="0.85"/><path d="M24 34v8m0 0l-4-4m4 4l4-4" stroke="#10b981" stroke-width="2.5" stroke-linecap="round"/>',
        'repair-pdf' => $docBadge('PDF', '#e5322d', '#fca5a5', 8, 8, 24, 32) . '<circle cx="35" cy="34" r="9" fill="#475569" stroke="#ffffff" stroke-width="1.5"/><path d="M32 37l6-6m-5-1l2 2" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>',
        'view-pdf' => $docBadge('PDF', '#e5322d', '#fca5a5', 9, 7, 24, 32) . '<ellipse cx="34" cy="34" rx="10" ry="6.5" fill="#0ea5e9" stroke="#ffffff" stroke-width="1.5"/><circle cx="34" cy="34" r="2.5" fill="#ffffff"/>',
        'compare-pdf' => $docBadge('A', '#e5322d', '#fca5a5', 3, 9, 19, 28) . $docBadge('B', '#2563eb', '#93c5fd', 26, 9, 19, 28) . '<path d="M18 39h12" stroke="#10b981" stroke-width="2.5" stroke-linecap="round"/>',
        'redact-pdf' => $docBadge('PDF', '#334155', '#94a3b8', 11, 7, 26, 34) . '<rect x="15" y="17" width="18" height="4" rx="1" fill="#0f172a"/><rect x="15" y="24" width="14" height="4" rx="1" fill="#0f172a"/>',
        'scan-to-pdf' => '<rect x="6" y="11" width="36" height="26" rx="5" fill="#0d9488"/><circle cx="24" cy="24" r="7" fill="#ffffff"/><circle cx="24" cy="24" r="3.5" fill="#0d9488"/>',
    ];

    $inner = $icons[$tool_id] ?? $docBadge('PDF', '#e5322d', '#fca5a5', 11, 8, 26, 32);
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="tool-svg-icon" aria-hidden="true">' . $inner . '</svg>';
}
