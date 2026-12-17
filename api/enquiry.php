<?php
/**
 * Business Enquiry Submission API
 *
 * Security controls:
 *  - POST-only enforcement
 *  - Session CSRF token verification
 *  - Honeypot & HMAC-signed form timing guard
 *  - Dual Session + IP-hash rate limiting
 *  - Strict server-side validation, array-input protection & sanitization
 *  - Honest SMTP delivery status without exposing internal server terms
 *  - Optional MySQL PDO persistence
 */

declare(strict_types=1);

$needsSession = true;
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/Mailer.php';

$wantsJson = str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json')
    || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';

function respond_enquiry(int $statusCode, array $payload, bool $wantsJson): void
{
    http_response_code($statusCode);
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    $ok = (bool) ($payload['ok'] ?? false);
    $msg = (string) ($payload['message'] ?? '');
    $title = $ok ? 'Enquiry Recorded' : 'Enquiry Validation Notice';
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . e($title) . ' — Shree Saadhana Group</title>'
        . '<link rel="stylesheet" href="' . e(asset('/assets/css/tokens.css')) . '">'
        . '<link rel="stylesheet" href="' . e(asset('/assets/css/base.css')) . '">'
        . '</head><body style="background:#F5F4EF;padding:3rem 1.25rem;">'
        . '<div style="max-width:680px;margin:0 auto;background:#fff;padding:2.5rem;border:1px solid rgba(11,56,42,.2);border-top:4px solid #176747;">'
        . '<h1 style="font-size:1.75rem;color:#0B382A;margin-bottom:1rem;">' . e($title) . '</h1>'
        . '<p style="margin-bottom:1.5rem;color:#111A16;">' . e($msg) . '</p>'
        . '<a class="btn btn--dark" href="' . e(url('/contact.php')) . '">Back to Contact Page</a>'
        . '</div></body></html>';
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    respond_enquiry(405, [
        'ok'      => false,
        'message' => 'Method not allowed. Please submit via the enquiry form.',
    ], $wantsJson);
}

function post_str(string $key, string $default = ''): string
{
    $val = $_POST[$key] ?? $default;
    return is_string($val) ? $val : $default;
}

function clean_text(string $raw, int $maxLen): string
{
    $val = trim($raw);
    $val = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $val) ?? '';
    return mb_substr($val, 0, $maxLen, 'UTF-8');
}

// 1. CSRF Token Check
$submittedCsrf = post_str('csrf_token');
if (!verify_csrf($submittedCsrf)) {
    respond_enquiry(403, [
        'ok'      => false,
        'message' => 'Your security token expired or could not be verified. Please refresh the page and submit again.',
    ], $wantsJson);
}

// 2. Honeypot Check
$honeypot = trim(post_str('website_url'));
if ($honeypot !== '') {
    respond_enquiry(400, [
        'ok'      => false,
        'message' => 'Submission could not be verified.',
    ], $wantsJson);
}

// 3. Server-Signed Minimum Fill Duration Guard
$minFill = (int) ($config['security']['min_fill_seconds'] ?? 3);
$timingRaw = post_str('form_timing');
$secret = (string) ($_SESSION['saadhana_form_secret'] ?? '');

$parts = explode('.', $timingRaw, 2);
if (count($parts) !== 2 || !ctype_digit($parts[0]) || $secret === '') {
    respond_enquiry(400, [
        'ok'      => false,
        'message' => 'Invalid submission signature. Please reload the page and try again.',
    ], $wantsJson);
}

$issuedTs = (int) $parts[0];
$expectedSig = hash_hmac('sha256', (string) $issuedTs, $secret);
if (!hash_equals($expectedSig, $parts[1]) || $issuedTs > (time() + 5)) {
    respond_enquiry(400, [
        'ok'      => false,
        'message' => 'Submission timing token could not be verified. Please reload the page and try again.',
    ], $wantsJson);
}

if ((time() - $issuedTs) < $minFill) {
    respond_enquiry(429, [
        'ok'      => false,
        'message' => 'Please take a moment to review your details before submitting.',
    ], $wantsJson);
}

// 4. Dual Rate Limit Guard (Session + IP-hash temp storage)
$now = time();
$rateLimitSec = (int) ($config['security']['rate_limit_seconds'] ?? 30);
$ipRaw = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
$ipHash = $ipRaw !== '' ? hash('sha256', $ipRaw . '|saadhana') : null;

$lastSubmitSession = (int) ($_SESSION['last_enquiry_ts'] ?? 0);
$lastSubmitIp = 0;
$rlFile = null;
if ($ipHash !== null) {
    $rlDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'saadhana_rl';
    if (!is_dir($rlDir)) {
        @mkdir($rlDir, 0700, true);
    }
    if (is_dir($rlDir)) {
        $rlFile = $rlDir . DIRECTORY_SEPARATOR . $ipHash . '.ts';
        if (is_file($rlFile)) {
            $lastSubmitIp = (int) trim((string) @file_get_contents($rlFile));
        }
    }
}

$lastSubmit = max($lastSubmitSession, $lastSubmitIp);
if ($lastSubmit > 0 && ($now - $lastSubmit) < $rateLimitSec) {
    $wait = $rateLimitSec - ($now - $lastSubmit);
    respond_enquiry(429, [
        'ok'      => false,
        'message' => "Please wait {$wait} seconds before submitting another enquiry.",
    ], $wantsJson);
}

// 5. Input Extraction & Sanitization
$categories = get_enquiry_categories();
$category = clean_text(post_str('category', 'general'), 64);
$fullName = clean_text(post_str('full_name'), 120);
$companyName = clean_text(post_str('company_name'), 160);
$email = clean_text(post_str('email'), 180);
$phone = clean_text(post_str('phone'), 30);
$subject = clean_text(post_str('subject'), 200);
$message = clean_text(post_str('message'), 4000);
$sourcePage = clean_text(post_str('source_page', '/'), 255);

$errors = [];

if (!array_key_exists($category, $categories)) {
    $errors['category'] = 'Please select a valid enquiry category.';
}
if (mb_strlen($fullName, 'UTF-8') < 2) {
    $errors['full_name'] = 'Please enter your full name (minimum 2 characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,25}$/', $phone)) {
    $errors['phone'] = 'Please enter a valid contact number or leave blank.';
}
if (mb_strlen($subject, 'UTF-8') < 4) {
    $errors['subject'] = 'Please enter a clear enquiry subject.';
}
if (mb_strlen($message, 'UTF-8') < 12) {
    $errors['message'] = 'Please provide at least 12 characters describing your enquiry.';
}

if ($errors !== []) {
    respond_enquiry(422, [
        'ok'      => false,
        'errors'  => $errors,
        'message' => 'Please correct the highlighted fields and try again.',
    ], $wantsJson);
}

$referenceCode = 'SSG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$categoryLabel = $categories[$category]['label'];
$rawRecipient = trim((string) ($config['contact']['routing_emails'][$category] ?? ''));
$recipientEmail = $rawRecipient !== '' ? $rawRecipient : trim((string) ($config['contact']['email'] ?? ''));
$userAgent = mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255, 'UTF-8');

// 6. Attempt Email Dispatch (Strict Honesty: never pretend sent if mail service unconfigured)
$mailer = new SaadhanaMailer($config['smtp']);
$deliveryStatus = 'smtp_unconfigured';
$smtpMessage = '';

if ($mailer->isConfigured() && $recipientEmail !== '' && filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
    $mailSubject = "[{$categoryLabel}] {$subject} ({$referenceCode})";
    $textBody = "Shree Saadhana Group of Companies — Business Enquiry\n"
        . "Reference: {$referenceCode}\n"
        . "Category: {$categoryLabel}\n"
        . "Full Name: {$fullName}\n"
        . "Organization: " . ($companyName !== '' ? $companyName : 'Not specified') . "\n"
        . "Email: {$email}\n"
        . "Phone: " . ($phone !== '' ? $phone : 'Not specified') . "\n"
        . "Source Page: {$sourcePage}\n\n"
        . "Message:\n{$message}\n";

    $htmlBody = '<h2>Shree Saadhana Group — New Business Enquiry</h2>'
        . '<p><strong>Reference:</strong> ' . e($referenceCode) . '<br>'
        . '<strong>Category:</strong> ' . e($categoryLabel) . '<br>'
        . '<strong>Name:</strong> ' . e($fullName) . '<br>'
        . '<strong>Organization:</strong> ' . e($companyName !== '' ? $companyName : 'Not specified') . '<br>'
        . '<strong>Email:</strong> ' . e($email) . '<br>'
        . '<strong>Phone:</strong> ' . e($phone !== '' ? $phone : 'Not specified') . '<br>'
        . '<strong>Source:</strong> ' . e($sourcePage) . '</p>'
        . '<hr><p>' . nl2br(e($message)) . '</p>';

    $sendResult = $mailer->send($recipientEmail, $mailSubject, $htmlBody, $textBody, $email, $fullName);
    $deliveryStatus = $sendResult['status'];
    $smtpMessage = $sendResult['message'];
}

// 7. Optional MySQL PDO Persistence
$dbSaved = false;
if (!empty($config['db']['enabled']) && !empty($config['db']['user'])) {
    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['db']['host'],
            (int) $config['db']['port'],
            $config['db']['name'],
            $config['db']['charset'] ?? 'utf8mb4'
        );
        $pdo = new PDO($dsn, (string) $config['db']['user'], (string) $config['db']['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $stmt = $pdo->prepare(
            'INSERT INTO enquiries (reference_code, category, full_name, company_name, email, phone, subject, message, source_page, delivery_status, ip_hash, user_agent)
             VALUES (:ref, :cat, :name, :comp, :email, :phone, :subj, :msg, :src, :status, :ip, :ua)'
        );
        $stmt->execute([
            ':ref'    => $referenceCode,
            ':cat'    => $category,
            ':name'   => $fullName,
            ':comp'   => $companyName !== '' ? $companyName : null,
            ':email'  => $email,
            ':phone'  => $phone !== '' ? $phone : null,
            ':subj'   => $subject,
            ':msg'    => $message,
            ':src'    => $sourcePage,
            ':status' => $deliveryStatus,
            ':ip'     => $ipHash,
            ':ua'     => $userAgent,
        ]);
        $dbSaved = true;
    } catch (Throwable $dbErr) {
        error_log('[Shree Saadhana Enquiry DB Error] ' . $dbErr->getMessage());
    }
}

// 8. Optional Out-of-Web-Root Fallback Log (Disabled by default for PII privacy)
$localLogged = false;
if ($deliveryStatus !== 'sent' && !empty($config['security']['log_unsent_local'])) {
    $logDir = (string) ($config['security']['log_dir'] ?? '');
    if ($logDir !== '' && (is_dir($logDir) || @mkdir($logDir, 0750, true))) {
        $record = [
            'reference_code'  => $referenceCode,
            'timestamp'       => date('c'),
            'category'        => $category,
            'category_label'  => $categoryLabel,
            'full_name'       => $fullName,
            'company_name'    => $companyName,
            'email'           => $email,
            'phone'           => $phone,
            'subject'         => $subject,
            'message'         => $message,
            'source_page'     => $sourcePage,
            'delivery_status' => $deliveryStatus,
        ];
        $logFile = rtrim($logDir, '/\\') . DIRECTORY_SEPARATOR . 'enquiries-' . date('Y-m') . '.jsonl';
        if (@file_put_contents($logFile, json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX) !== false) {
            $localLogged = true;
        }
    }
}

$_SESSION['last_enquiry_ts'] = $now;
if ($rlFile !== null) {
    @file_put_contents($rlFile, (string) $now, LOCK_EX);
}

if ($deliveryStatus === 'sent') {
    respond_enquiry(200, [
        'ok'              => true,
        'reference_code'  => $referenceCode,
        'delivery_status' => 'sent',
        'db_saved'        => $dbSaved,
        'message'         => "Thank you. Your enquiry ({$referenceCode}) under {$categoryLabel} has been received and forwarded to our team.",
    ], $wantsJson);
}

if ($deliveryStatus === 'smtp_failed') {
    error_log("[Shree Saadhana SMTP Failed] ({$referenceCode}): {$smtpMessage}");
    respond_enquiry(502, [
        'ok'              => false,
        'reference_code'  => $referenceCode,
        'delivery_status' => 'smtp_failed',
        'db_saved'        => $dbSaved,
        'message'         => "Your enquiry (Ref: {$referenceCode}) could not be dispatched at the moment due to a mail delivery interruption. Please try again shortly.",
    ], $wantsJson);
}

// Honest response when live mail transport is not yet configured (without exposing internal config wording)
$recordNote = $dbSaved
    ? "Your enquiry ({$referenceCode}) for {$categoryLabel} has been recorded"
    : ($localLogged ? "Your enquiry ({$referenceCode}) for {$categoryLabel} has been queued" : "Your enquiry ({$referenceCode}) for {$categoryLabel} has been validated");

respond_enquiry(200, [
    'ok'              => true,
    'reference_code'  => $referenceCode,
    'delivery_status' => 'smtp_unconfigured',
    'db_saved'        => $dbSaved,
    'message'         => "{$recordNote}, however automated email delivery is currently offline on this server. Please reach our Mysuru office directly or check back once mail service is enabled.",
], $wantsJson);
