<?php
/**
 * Email Helper — PHPMailer + SMTP
 * ─────────────────────────────────────────────────────────
 * Install:  composer require phpmailer/phpmailer
 *
 * Set these in your .env or config file:
 *   SMTP_HOST      smtp.gmail.com
 *   SMTP_PORT      587
 *   SMTP_USER      yourname@gmail.com
 *   SMTP_PASS      xxxx xxxx xxxx xxxx   (Gmail App Password)
 *   SMTP_FROM      yourname@gmail.com
 *   SMTP_FROM_NAME ALTmod
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Render an email template file into an HTML string.
 *
 * @param  string $template  Path relative to views/  e.g. 'components/emails/password-reset'
 * @param  array  $data      Variables available inside the template
 * @return string            Rendered HTML
 */
function renderEmailTemplate(string $template, array $data = []): string {
    $path = BASE_PATH . '/views/' . ltrim($template, '/') . '.php';

    if (!file_exists($path)) {
        throw new \RuntimeException("Email template not found: {$path}");
    }

    extract($data, EXTR_SKIP);
    ob_start();
    include $path;
    return ob_get_clean();
}

/**
 * Send an email using PHPMailer + SMTP.
 *
 * @param  string $toEmail    Recipient email
 * @param  string $toName     Recipient name
 * @param  string $subject    Email subject
 * @param  string $htmlBody   Rendered HTML body
 * @return bool               true on success, false on failure
 */
function sendEmail(string $toEmail, string $toName, string $subject, string $htmlBody): bool {
    // ── SMTP credentials ───────────────────────────────────────────────────
    $smtpHost     = defined('SMTP_HOST')      ? SMTP_HOST      : 'smtp.gmail.com';
    $smtpPort     = defined('SMTP_PORT')      ? (int)SMTP_PORT : 587;
    $smtpUser     = defined('SMTP_USER')      ? SMTP_USER      : 'yourname@gmail.com';
    $smtpPass     = defined('SMTP_PASS')      ? SMTP_PASS      : 'your-app-password';
    $smtpFrom     = defined('SMTP_FROM')      ? SMTP_FROM      : $smtpUser;
    $smtpFromName = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'Altmod';
    // ──────────────────────────────────────────────────────────────────────

    // FIX: everything — including object construction — now lives inside the
    // try block, and we catch \Throwable (not just PHPMailer's own Exception
    // class) so nothing slips through uncaught or unlogged.
    try {
        $mail = new PHPMailer(true);

        // Uncomment while debugging to get the full SMTP conversation in
        // your PHP error log (verbose, remove/comment out once working):
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        // $mail->Debugoutput = function ($str, $level) {
        //     error_log("PHPMailer SMTP debug: {$str}");
        // };

        // Server settings
        $mail->isSMTP();
        $mail->Host       = $smtpHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtpUser;
        $mail->Password   = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS on port 587
        $mail->Port       = $smtpPort;
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 20; // fail fast instead of hanging the request

        // Sender & recipient
        $mail->setFrom($smtpFrom, $smtpFromName);
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo($smtpFrom, $smtpFromName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;

        // Plain text fallback (strip tags)
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '</p>', '</tr>'], "\n", $htmlBody));

        $mail->send();
        return true;

    } catch (\Throwable $e) {
        // Logs the REAL reason — PHPMailer's ErrorInfo when available,
        // otherwise the exception message (covers class-not-found, TLS
        // failures, connection timeouts, etc. — anything, not just
        // PHPMailer's own narrow Exception type).
        $detail = isset($mail) && $mail->ErrorInfo ? $mail->ErrorInfo : $e->getMessage();
        error_log('sendEmail() failed to ' . $toEmail . ': ' . $detail);
        return false;
    }
}