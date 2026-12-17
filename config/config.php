<?php
/**
 * Master Application Configuration — Shree Saadhana Group of Companies
 */

declare(strict_types=1);

if (!defined('SAADHANA_ROOT')) {
    define('SAADHANA_ROOT', dirname(__DIR__));
}

function saadhana_load_env(string $envPath): void
{
    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $eqPos));
        $val = trim(substr($trimmed, $eqPos + 1));

        if (
            (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))
        ) {
            $val = substr($val, 1, -1);
        }

        if ($key !== '' && getenv($key) === false) {
            $_ENV[$key] = $val;
            putenv("{$key}={$val}");
        }
    }
}

saadhana_load_env(SAADHANA_ROOT . DIRECTORY_SEPARATOR . '.env');

function saadhana_env(string $key, string $default = ''): string
{
    $val = $_ENV[$key] ?? getenv($key);
    if ($val === false || $val === null) {
        return $default;
    }
    return (string) $val;
}

function saadhana_env_nonempty(string $key, string $default = ''): string
{
    $val = trim(saadhana_env($key, ''));
    return $val !== '' ? $val : $default;
}

function saadhana_env_bool(string $key, bool $default = false): bool
{
    $val = strtolower(trim(saadhana_env($key, $default ? 'true' : 'false')));
    return in_array($val, ['1', 'true', 'yes', 'on'], true);
}

$baseUrl = rtrim(saadhana_env('APP_URL', ''), '/');
// Reject template example.com URL if copied without configuration
if ($baseUrl !== '' && preg_match('#^https?://(www\.)?example\.com$#i', $baseUrl)) {
    $baseUrl = '';
}
if ($baseUrl === '' && !empty($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', (string) $_SERVER['HTTP_HOST']);
    $baseUrl = $scheme . '://' . $host;
}
if ($baseUrl === '') {
    $baseUrl = 'http://localhost';
}

$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
$appRoot = realpath(SAADHANA_ROOT);
$basePath = '';
if ($docRoot !== false && $appRoot !== false) {
    $normDoc = str_replace('\\', '/', $docRoot);
    $normApp = str_replace('\\', '/', $appRoot);
    if (str_starts_with(strtolower($normApp), strtolower($normDoc))) {
        $rel = substr($normApp, strlen($normDoc));
        $basePath = rtrim($rel, '/');
    }
}

$generalEmail = trim(saadhana_env('GROUP_CONTACT_EMAIL', ''));
if (str_ends_with(strtolower($generalEmail), '@example.com')) {
    $generalEmail = '';
}

$defaultLogDir = dirname(SAADHANA_ROOT) . DIRECTORY_SEPARATOR . 'saadhana-enquiry-logs';
$configuredLogDir = saadhana_env_nonempty('ENQUIRY_LOG_DIR', $defaultLogDir);

$config = [
    'app' => [
        'env'        => saadhana_env_nonempty('APP_ENV', 'production'),
        'url'        => $baseUrl,
        'base_path'  => $basePath,
        'name'       => saadhana_env_nonempty('SITE_NAME', 'Shree Saadhana Group of Companies'),
        'short_name' => 'Shree Saadhana',
        'tagline'    => 'Building Beyond Boundaries.',
    ],
    'contact' => [
        'email'           => $generalEmail,
        'phone'           => trim(saadhana_env('GROUP_CONTACT_PHONE', '')),
        'whatsapp'        => preg_replace('/[^0-9]/', '', saadhana_env('GROUP_WHATSAPP_NUMBER', '')),
        'office_address'  => saadhana_env_nonempty(
            'GROUP_OFFICE_ADDRESS',
            '431/A/90, Behind SBI Bank, Hebbal Industrial Estate, Hebbal, Mysuru, Karnataka 570016, India'
        ),
        'unit_address'    => '431/A/90, Behind SBI Bank, Hebbal Industrial Estate, Hebbal, Mysuru, Karnataka 570016, India',
        'routing_emails'  => [
            'general'     => $generalEmail,
            'electronics' => saadhana_env_nonempty('ENQUIRY_EMAIL_ELECTRONICS', $generalEmail),
            'education'   => saadhana_env_nonempty('ENQUIRY_EMAIL_EDUCATION', $generalEmail),
            'development' => saadhana_env_nonempty('ENQUIRY_EMAIL_DEVELOPMENT', $generalEmail),
            'hospitality' => saadhana_env_nonempty('ENQUIRY_EMAIL_HOSPITALITY', $generalEmail),
        ],
    ],
    'smtp' => [
        'enabled'           => saadhana_env_bool('SMTP_ENABLED', false),
        'host'              => trim(saadhana_env('SMTP_HOST', '')),
        'port'              => (int) saadhana_env_nonempty('SMTP_PORT', '587'),
        'encryption'        => strtolower(trim(saadhana_env_nonempty('SMTP_ENCRYPTION', 'tls'))),
        'allow_self_signed' => saadhana_env_bool('SMTP_ALLOW_SELF_SIGNED', false),
        'username'          => trim(saadhana_env('SMTP_USERNAME', '')),
        'password'          => saadhana_env('SMTP_PASSWORD', ''),
        'from_email'        => saadhana_env_nonempty('SMTP_FROM_EMAIL', $generalEmail),
        'from_name'         => saadhana_env_nonempty('SMTP_FROM_NAME', 'Shree Saadhana Group'),
    ],
    'db' => [
        'enabled' => saadhana_env_bool('DB_ENABLED', false),
        'host'    => saadhana_env_nonempty('DB_HOST', '127.0.0.1'),
        'port'    => (int) saadhana_env_nonempty('DB_PORT', '3306'),
        'name'    => saadhana_env_nonempty('DB_NAME', 'shree_saadhana_db'),
        'user'    => saadhana_env('DB_USER', ''),
        'pass'    => saadhana_env('DB_PASS', ''),
        'charset' => saadhana_env_nonempty('DB_CHARSET', 'utf8mb4'),
    ],
    'security' => [
        'rate_limit_seconds' => max(10, (int) saadhana_env_nonempty('ENQUIRY_RATE_LIMIT_SECONDS', '30')),
        'min_fill_seconds'   => max(2, (int) saadhana_env_nonempty('ENQUIRY_MIN_FILL_SECONDS', '3')),
        'log_unsent_local'   => saadhana_env_bool('ENQUIRY_LOG_UNSENT_LOCAL', false),
        'log_dir'            => $configuredLogDir,
    ],
    'seo' => [
        'default_title'       => 'Shree Saadhana Group of Companies | Electronics Manufacturing & Multi-Industry Vision',
        'default_description' => 'Shree Saadhana Group of Companies unites active electronics manufacturing in Mysuru (Shree Saadhana Technology, est. 2015) with developing group ventures across education, design and land development, and hospitality.',
        'og_image'            => '/assets/images/hero/hero-campus.jpg',
    ],
];

return $config;
