<?php
/**
 * Oltag-PDF - Premium PDF Tools Router
 * Single entry point router.
 */

// Serve static files as-is when running with the PHP built-in server
if (php_sapi_name() === 'cli-server') {
    $path = urldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
    $file = __DIR__ . $path;
    if (is_file($file)) {
        return false;
    }
}

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/tracker.php';

// Normalize path & query for routing
$request_uri = $_SERVER['REQUEST_URI'];
$request_path = parse_url($request_uri, PHP_URL_PATH);

// Calculate base path for subdirectory support (e.g., if hosted at /PDF Tool/)
$script_name = $_SERVER['SCRIPT_NAME'];
$base_path = dirname($script_name);
if ($base_path === '/' || $base_path === '\\') {
    $base_path = '';
}

// Extract the sub-route
$route = substr($request_path, strlen($base_path));
$route = trim($route, '/');

// Decode urlencoded spaces and special characters
$route = urldecode($route);

// Simple path router
if ($route === '') {
    // Homepage
    require __DIR__ . '/views/home.php';
} elseif ($route === 'blog') {
    require __DIR__ . '/views/blog.php';
} elseif (preg_match('/^blog\/([a-zA-Z0-9\-]+)$/', $route, $matches)) {
    $article_slug = $matches[1];
    require __DIR__ . '/views/blog-post.php';
} elseif (isset($GLOBALS['TOOLS'][$route])) {
    // Dynamic Tool View
    $tool_id = $route;
    $tool = $GLOBALS['TOOLS'][$route];
    require __DIR__ . '/views/tool.php';
} elseif ($route === 'privacy-policy') {
    require __DIR__ . '/views/privacy-policy.php';
} elseif ($route === 'terms') {
    require __DIR__ . '/views/terms.php';
} elseif ($route === 'contact') {
    require __DIR__ . '/views/contact.php';
} elseif ($route === 'sitemap.xml') {
    require __DIR__ . '/views/sitemap.php';
} elseif ($route === 'robots.txt') {
    require __DIR__ . '/views/robots.php';
} elseif ($route === 'manifest.json') {
    require __DIR__ . '/views/manifest.php';
} else {
    // 404 Route
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
