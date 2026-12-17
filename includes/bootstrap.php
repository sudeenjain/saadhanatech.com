<?php
/**
 * Core Bootstrap & Shared Helpers — Shree Saadhana Group of Companies
 */

declare(strict_types=1);

if (!defined('SAADHANA_BOOTSTRAPPED')) {
    define('SAADHANA_BOOTSTRAPPED', true);
}

$config = require __DIR__ . '/../config/config.php';
$divisions = require __DIR__ . '/../config/divisions.php';

// Security headers for HTML responses (API endpoints override Content-Type as needed)
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

// Start secure session
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * HTML-escape helper.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build an internal URL respecting deployment base_path.
 */
function url(string $path = '/'): string
{
    global $config;
    $base = $config['app']['base_path'] ?? '';
    if ($path === '' || $path === '/') {
        return ($base === '' ? '' : $base) . '/';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '#')) {
        return $path;
    }
    $clean = '/' . ltrim($path, '/');
    return $base . $clean;
}

/**
 * Build a versioned asset URL for cache busting.
 */
function asset(string $path): string
{
    $clean = '/' . ltrim($path, '/');
    $abs = SAADHANA_ROOT . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    $ver = is_file($abs) ? ('?v=' . (string) filemtime($abs)) : '';
    return url($clean) . $ver;
}

/**
 * Build full canonical URL for meta tags & structured data.
 */
function canonical_url(string $path = '/'): string
{
    global $config;
    $origin = rtrim($config['app']['url'] ?? 'http://localhost', '/');
    return $origin . url($path);
}

/**
 * Get current request path normalized.
 */
function current_path(): string
{
    global $config;
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $path = (string) parse_url($uri, PHP_URL_PATH);
    $base = $config['app']['base_path'] ?? '';
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    $path = '/' . trim($path, '/');
    return $path === '/' ? '/' : $path . '/';
}

/**
 * Generate / retrieve session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['saadhana_csrf']) || !is_string($_SESSION['saadhana_csrf'])) {
        $_SESSION['saadhana_csrf'] = bin2hex(random_bytes(32));
    }
    if (empty($_SESSION['saadhana_form_issued_at'])) {
        $_SESSION['saadhana_form_issued_at'] = time();
    }
    return $_SESSION['saadhana_csrf'];
}

/**
 * Verify submitted CSRF token in constant time.
 */
function verify_csrf(?string $submitted): bool
{
    if (empty($_SESSION['saadhana_csrf']) || !is_string($submitted) || $submitted === '') {
        return false;
    }
    return hash_equals($_SESSION['saadhana_csrf'], $submitted);
}

/**
 * Return all enquiry categories from config + divisions dynamically.
 *
 * @return array<string, array{label:string,division_name:string}>
 */
function get_enquiry_categories(): array
{
    global $divisions;
    $categories = [
        'general' => [
            'label'         => 'General Group Enquiries',
            'division_name' => 'Shree Saadhana Group of Companies',
        ],
    ];
    foreach ($divisions as $div) {
        $key = (string) ($div['enquiry_key'] ?? $div['slug']);
        $categories[$key] = [
            'label'         => (string) ($div['enquiry_label'] ?? ($div['nav_title'] . ' Enquiries')),
            'division_name' => (string) ($div['display_title'] ?? $div['nav_title']),
        ];
    }
    return $categories;
}

/**
 * Render an image with optional WebP <picture> wrapper and zero layout shift attributes.
 */
function render_picture(
    string $webpOrPath,
    string $fallbackPath,
    string $alt,
    string $class = '',
    int $width = 0,
    int $height = 0,
    bool $lazy = true,
    string $extraAttrs = ''
): string {
    $dimAttrs = ($width > 0 && $height > 0) ? sprintf(' width="%d" height="%d"', $width, $height) : '';
    $loadAttr = $lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high" decoding="async"';
    $clsAttr = $class !== '' ? ' class="' . e($class) . '"' : '';
    $webpSrc = e(asset($webpOrPath));
    $fbSrc = e(asset($fallbackPath));
    $altEsc = e($alt);

    return "<picture>\n"
        . "  <source srcset=\"{$webpSrc}\" type=\"image/webp\">\n"
        . "  <img src=\"{$fbSrc}\" alt=\"{$altEsc}\"{$clsAttr}{$dimAttrs}{$loadAttr} {$extraAttrs}>\n"
        . "</picture>";
}
