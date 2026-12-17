<?php
/**
 * Dependency-Free SMTP Client for PHP 8+ Shared Hosting (cPanel Compatible)
 *
 * Supports TLS (STARTTLS port 587), SSL (SMTPS port 465), or plain SMTP.
 * Never simulates email delivery when SMTP configuration is incomplete.
 */

declare(strict_types=1);

class SaadhanaMailer
{
    private array $smtp;

    public function __construct(array $smtpConfig)
    {
        $this->smtp = $smtpConfig;
    }

    public function isConfigured(): bool
    {
        return !empty($this->smtp['enabled'])
            && !empty($this->smtp['host'])
            && !empty($this->smtp['port'])
            && !empty($this->smtp['from_email'])
            && filter_var($this->smtp['from_email'], FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Send an email via configured SMTP server.
     *
     * @return array{ok:bool,status:string,message:string}
     */
    public function send(
        string $toEmail,
        string $subject,
        string $htmlBody,
        string $textBody,
        string $replyToEmail = '',
        string $replyToName = ''
    ): array {
        if (!$this->isConfigured()) {
            return [
                'ok'      => false,
                'status'  => 'smtp_unconfigured',
                'message' => 'SMTP delivery is not configured on this server yet.',
            ];
        }

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return [
                'ok'      => false,
                'status'  => 'smtp_failed',
                'message' => 'Target recipient email address is invalid.',
            ];
        }

        $host = (string) $this->smtp['host'];
        $port = (int) $this->smtp['port'];
        $enc = strtolower((string) ($this->smtp['encryption'] ?? 'tls'));
        $allowSelfSigned = !empty($this->smtp['allow_self_signed']);
        $transport = ($enc === 'ssl') ? "ssl://{$host}" : "tcp://{$host}";

        $context = stream_context_create([
            'ssl' => [
                'verify_peer'       => !$allowSelfSigned,
                'verify_peer_name'  => !$allowSelfSigned,
                'allow_self_signed' => $allowSelfSigned,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client(
            "{$transport}:{$port}",
            $errno,
            $errstr,
            12,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$socket) {
            return [
                'ok'      => false,
                'status'  => 'smtp_failed',
                'message' => "Unable to connect to SMTP host ({$errno}: {$errstr}).",
            ];
        }

        stream_set_timeout($socket, 12);

        try {
            $this->expect($socket, [220]);
            $serverHost = preg_replace('/[^a-zA-Z0-9.\-]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')) ?: 'localhost';
            $this->command($socket, "EHLO {$serverHost}", [250]);

            if ($enc === 'tls') {
                $this->command($socket, 'STARTTLS', [220]);
                $cryptoOk = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
                if ($cryptoOk !== true) {
                    throw new RuntimeException('Failed to negotiate TLS encryption.');
                }
                $this->command($socket, "EHLO {$serverHost}", [250]);
            }

            if (!empty($this->smtp['username']) && !empty($this->smtp['password'])) {
                $this->command($socket, 'AUTH LOGIN', [334]);
                $this->command($socket, base64_encode((string) $this->smtp['username']), [334]);
                $this->command($socket, base64_encode((string) $this->smtp['password']), [235]);
            }

            $fromEmail = $this->sanitizeHeader((string) $this->smtp['from_email']);
            $fromNameRaw = $this->sanitizeHeader((string) ($this->smtp['from_name'] ?? 'Shree Saadhana Group'));
            $fromNameHeader = '=?UTF-8?B?' . base64_encode($fromNameRaw) . '?=';
            $safeTo = $this->sanitizeHeader($toEmail);

            $this->command($socket, "MAIL FROM:<{$fromEmail}>", [250]);
            $this->command($socket, "RCPT TO:<{$safeTo}>", [250, 251]);
            $this->command($socket, 'DATA', [354]);

            $boundary = 'bnd_' . bin2hex(random_bytes(12));
            $safeSubject = '=?UTF-8?B?' . base64_encode($this->sanitizeHeader($subject)) . '?=';
            $headers = [
                'Date: ' . date('r'),
                "From: {$fromNameHeader} <{$fromEmail}>",
                "To: <{$safeTo}>",
                "Subject: {$safeSubject}",
                'MIME-Version: 1.0',
                "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
            ];

            if ($replyToEmail !== '' && filter_var($replyToEmail, FILTER_VALIDATE_EMAIL)) {
                $safeReplyEmail = $this->sanitizeHeader($replyToEmail);
                $safeReplyName = $this->sanitizeHeader($replyToName);
                $headers[] = $safeReplyName !== ''
                    ? ('Reply-To: =?UTF-8?B?' . base64_encode($safeReplyName) . "?= <{$safeReplyEmail}>")
                    : "Reply-To: <{$safeReplyEmail}>";
            }

            $body = implode("\r\n", $headers) . "\r\n\r\n"
                . "--{$boundary}\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n"
                . "Content-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($textBody)) . "\r\n"
                . "--{$boundary}\r\n"
                . "Content-Type: text/html; charset=UTF-8\r\n"
                . "Content-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($htmlBody)) . "\r\n"
                . "--{$boundary}--\r\n";

            // Dot-stuff lines beginning with '.'
            $escapedBody = preg_replace('/^\./m', '..', $body);
            fwrite($socket, $escapedBody . "\r\n.\r\n");
            $this->expect($socket, [250]);

            $this->command($socket, 'QUIT', [221]);
            fclose($socket);

            return [
                'ok'      => true,
                'status'  => 'sent',
                'message' => 'Email delivered successfully.',
            ];
        } catch (Throwable $ex) {
            if (is_resource($socket)) {
                @fclose($socket);
            }
            return [
                'ok'      => false,
                'status'  => 'smtp_failed',
                'message' => $ex->getMessage(),
            ];
        }
    }

    private function sanitizeHeader(string $val): string
    {
        return trim(str_replace(["\r", "\n", "\0"], '', $val));
    }

    private function command($socket, string $cmd, array $expectedCodes): string
    {
        fwrite($socket, $cmd . "\r\n");
        return $this->expect($socket, $expectedCodes);
    }

    private function expect($socket, array $expectedCodes): string
    {
        $response = '';
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr(trim($response), 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new RuntimeException("SMTP protocol error (code {$code}): " . trim($response));
        }
        return $response;
    }
}
