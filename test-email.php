<?php
/**
 * ⚠️ TEMPORARY DIAGNOSTIC SCRIPT — DELETE AFTER USE ⚠️
 * Upload to your public_html root and visit it directly in the browser:
 * https://altmod.in/test-email.php
 *
 * It sends a real test email using your live SMTP config and prints the
 * exact success/failure reason on screen — no error_log digging needed.
 *
 * DELETE THIS FILE IMMEDIATELY after you're done — it's not meant to stay
 * on a live server (exposes config-loading behavior to anyone who finds
 * the URL).
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_PATH', __DIR__);
define('BASE_URL', 'https://altmod.in');

require_once __DIR__ . '/config/auth-config.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/helpers/email_helper.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: text/plain');

echo "=== STEP 1: Config check ===\n";
echo "SMTP_HOST: " . (defined('SMTP_HOST') ? SMTP_HOST : 'NOT DEFINED') . "\n";
echo "SMTP_PORT: " . (defined('SMTP_PORT') ? SMTP_PORT : 'NOT DEFINED') . "\n";
echo "SMTP_USER: " . (defined('SMTP_USER') ? SMTP_USER : 'NOT DEFINED') . "\n";
echo "SMTP_PASS: " . (defined('SMTP_PASS') ? str_repeat('*', strlen(SMTP_PASS)) . ' (' . strlen(SMTP_PASS) . ' chars)' : 'NOT DEFINED') . "\n";
echo "SMTP_FROM: " . (defined('SMTP_FROM') ? SMTP_FROM : 'NOT DEFINED') . "\n";
echo "ADMIN_NOTIFICATION_EMAIL: " . (defined('ADMIN_NOTIFICATION_EMAIL') ? ADMIN_NOTIFICATION_EMAIL : 'NOT DEFINED') . "\n\n";

echo "=== STEP 2: PHPMailer class check ===\n";
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "OK — PHPMailer class found via Composer autoload.\n\n";
} else {
    echo "FAIL — PHPMailer\\PHPMailer\\PHPMailer class NOT FOUND.\n";
    echo "This means Composer's vendor/ folder is missing or PHPMailer was never installed.\n";
    echo "Run: composer require phpmailer/phpmailer\n";
    echo "Then re-upload the vendor/ folder if you installed it locally.\n";
    exit;
}

echo "=== STEP 3: Sending real test email with FULL SMTP debug output ===\n";
echo "(This will show the raw conversation between your server and Hostinger's mail server.)\n\n";

$testRecipient = defined('SMTP_FROM') ? SMTP_FROM : 'support@altmod.in'; // sends to yourself

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug   = SMTP::DEBUG_SERVER; // verbose output
    $mail->Debugoutput = function ($str, $level) {
        echo htmlspecialchars($str) . "\n";
    };

    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->Timeout    = 20;

    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($testRecipient, 'Test');

    $mail->isHTML(true);
    $mail->Subject = 'Test Email — ' . date('Y-m-d H:i:s');
    $mail->Body    = '<p>This is a diagnostic test email from your checkout email system.</p>';

    $mail->send();

    echo "\n=== RESULT ===\n";
    echo "✅ SUCCESS — email sent to {$testRecipient}. Check that inbox (and spam folder).\n";

} catch (Exception $e) {
    echo "\n=== RESULT ===\n";
    echo "❌ FAILED\n";
    echo "PHPMailer ErrorInfo: " . $mail->ErrorInfo . "\n";
    echo "Exception message:   " . $e->getMessage() . "\n";
}