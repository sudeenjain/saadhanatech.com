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

/**
 * Generate / retrieve per-request CSP nonce.
 */
function csp_nonce(): string
{
    static $nonce = null;
    if ($nonce === null) {
        $nonce = base64_encode(random_bytes(16));
    }
    return $nonce;
}

// Security headers (skip for XML/text responses if overridden before bootstrap or checked by caller)
if (!headers_sent()) {
    $nonce = csp_nonce();
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header(
        "Content-Security-Policy: default-src 'self'; "
        . "script-src 'self' 'nonce-{$nonce}'; "
        . "style-src 'self' 'unsafe-inline'; "
        . "img-src 'self' data:; "
        . "font-src 'self'; "
        . "connect-src 'self'; "
        . "frame-ancestors 'self'; "
        . "base-uri 'self'; "
        . "form-action 'self';"
    );
}

/**
 * Start session lazily only on pages/endpoints that require CSRF or session state.
 */
function saadhana_ensure_session(): void
{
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
}

if (!empty($needsSession)) {
    saadhana_ensure_session();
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
 * Generate / retrieve session CSRF token (lazy-starts session).
 */
function csrf_token(): string
{
    saadhana_ensure_session();
    if (empty($_SESSION['saadhana_csrf']) || !is_string($_SESSION['saadhana_csrf'])) {
        $_SESSION['saadhana_csrf'] = bin2hex(random_bytes(32));
    }
    if (empty($_SESSION['saadhana_form_issued_at'])) {
        $_SESSION['saadhana_form_issued_at'] = time();
    }
    return $_SESSION['saadhana_csrf'];
}

/**
 * Issue a fresh server-signed timing token for the enquiry form.
 */
function form_timing_token(): string
{
    saadhana_ensure_session();
    $ts = time();
    if (empty($_SESSION['saadhana_form_secret']) || !is_string($_SESSION['saadhana_form_secret'])) {
        $_SESSION['saadhana_form_secret'] = bin2hex(random_bytes(16));
    }
    $sig = hash_hmac('sha256', (string) $ts, $_SESSION['saadhana_form_secret']);
    return $ts . '.' . $sig;
}

/**
 * Verify submitted CSRF token in constant time.
 */
function verify_csrf(?string $submitted): bool
{
    saadhana_ensure_session();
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
 * Render an image with WebP <picture> wrapper, responsive srcset support, and universal JPEG/PNG fallback.
 */
function render_picture(
    string $webpPath,
    string $fallbackPath,
    string $alt,
    string $class = '',
    int $width = 0,
    int $height = 0,
    bool $lazy = true,
    string $extraAttrs = '',
    string $webp960Path = '',
    string $sizes = '(max-width: 900px) 100vw, 1344px'
): string {
    $dimAttrs = ($width > 0 && $height > 0) ? sprintf(' width="%d" height="%d"', $width, $height) : '';
    $loadAttr = $lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high" decoding="async"';
    $clsAttr = $class !== '' ? ' class="' . e($class) . '"' : '';
    $webpSrc = e(asset($webpPath));
    $fbSrc = e(asset($fallbackPath));
    $altEsc = e($alt);

    if ($webp960Path !== '') {
        $w960 = e(asset($webp960Path));
        $sizesEsc = e($sizes);
        $sourceTag = "  <source srcset=\"{$w960} 960w, {$webpSrc} 1344w\" sizes=\"{$sizesEsc}\" type=\"image/webp\">";
    } else {
        $sourceTag = "  <source srcset=\"{$webpSrc}\" type=\"image/webp\">";
    }

    return "<picture>\n"
        . $sourceTag . "\n"
        . "  <img src=\"{$fbSrc}\" alt=\"{$altEsc}\"{$clsAttr}{$dimAttrs}{$loadAttr} {$extraAttrs}>\n"
        . "</picture>";
}
