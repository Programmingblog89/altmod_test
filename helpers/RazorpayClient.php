<?php
/**
 * Razorpay Payment Links — minimal REST client
 * ─────────────────────────────────────────────────────────
 * No SDK/Composer dependency — plain cURL against Razorpay's REST API,
 * matching the style of email_helper.php elsewhere in this codebase.
 *
 * REQUIRES these constants to be defined in your config (wherever
 * SMTP_HOST etc. are defined) — this project's orders table already has
 * a razorpay_order_id column, so you likely have a Razorpay account and
 * keys already; just make sure they're exposed as:
 *
 *   RAZORPAY_KEY_ID        rzp_live_xxxxxxxxxxxx (or rzp_test_... )
 *   RAZORPAY_KEY_SECRET    your_key_secret
 *   RAZORPAY_WEBHOOK_SECRET   (set when you configure the webhook in the
 *                              Razorpay dashboard — see webhook controller)
 *
 * If these aren't defined yet, createPaymentLink() throws instead of
 * silently failing, so you'll see it immediately rather than discover it
 * when a customer's link never arrives.
 */

namespace Helpers;

class RazorpayClient {

    private static function auth(): array {
        if (!defined('RAZORPAY_KEY_ID') || !defined('RAZORPAY_KEY_SECRET')) {
            throw new \RuntimeException(
                'RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET are not defined. ' .
                'Add them to your config alongside your other API credentials.'
            );
        }
        return [RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET];
    }

    /**
     * Create a Razorpay Payment Link for a fixed amount.
     *
     * @param float  $amountRupees  Amount in rupees (converted to paise internally)
     * @param string $description   Shown to the customer on the payment page
     * @param array  $customer      ['name' => ..., 'email' => ..., 'contact' => '+91XXXXXXXXXX']
     * @param string $referenceId   Your own reference (we pass the order_number)
     * @param string $callbackUrl   Where Razorpay redirects the customer after payment
     * @return array  ['id' => 'plink_xxx', 'short_url' => 'https://rzp.io/...']
     * @throws \RuntimeException on any failure — caller should catch and
     *         surface this to the admin rather than silently continuing,
     *         since a failed link means the customer has nothing to pay.
     */
    public static function createPaymentLink(
        float $amountRupees,
        string $description,
        array $customer,
        string $referenceId,
        string $callbackUrl
    ): array {
        [$keyId, $keySecret] = self::auth();

        $payload = [
            'amount'          => (int) round($amountRupees * 100), // paise
            'currency'        => 'INR',
            'accept_partial'  => false,
            'description'     => $description,
            'reference_id'    => $referenceId,
            'customer'        => [
                'name'    => $customer['name']    ?? '',
                'email'   => $customer['email']    ?? '',
                'contact' => $customer['contact']  ?? '',
            ],
            'notify'          => ['sms' => true, 'email' => !empty($customer['email'])],
            'reminder_enable' => true,
            'callback_url'    => $callbackUrl,
            'callback_method' => 'get',
        ];

        $response = self::request('POST', 'https://api.razorpay.com/v1/payment_links', $keyId, $keySecret, $payload);

        if (empty($response['id']) || empty($response['short_url'])) {
            throw new \RuntimeException(
                'Razorpay payment link creation returned an unexpected response: ' . json_encode($response)
            );
        }

        return [
            'id'        => $response['id'],
            'short_url' => $response['short_url'],
        ];
    }

    /**
     * Verify a Razorpay webhook's signature. Call this before trusting
     * ANY webhook payload — Razorpay signs the raw request body with your
     * webhook secret using HMAC-SHA256; without this check, anyone who
     * discovers your webhook URL could fake a "payment received" event.
     */
    public static function verifyWebhookSignature(string $rawBody, string $signatureHeader): bool {
        if (!defined('RAZORPAY_WEBHOOK_SECRET')) {
            error_log('RazorpayClient::verifyWebhookSignature() — RAZORPAY_WEBHOOK_SECRET not defined, rejecting webhook.');
            return false;
        }
        $expected = hash_hmac('sha256', $rawBody, RAZORPAY_WEBHOOK_SECRET);
        return hash_equals($expected, $signatureHeader);
    }

    private static function request(string $method, string $url, string $keyId, string $keySecret, array $payload = []): array {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 20,
        ]);

        $body = curl_exec($ch);
        $errNo = curl_errno($ch);
        $err   = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errNo) {
            throw new \RuntimeException("Razorpay request failed (cURL): {$err}");
        }

        $decoded = json_decode($body, true);

        if ($httpCode >= 400) {
            $msg = $decoded['error']['description'] ?? $body;
            throw new \RuntimeException("Razorpay API error ({$httpCode}): {$msg}");
        }

        return $decoded ?: [];
    }
}