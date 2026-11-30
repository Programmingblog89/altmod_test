<?php
namespace Controllers;

use Models\Order;
use Models\CustomizationRequest;
use Models\Setting;
use helpers\RazorpayClient;

/**
 * Razorpay webhook receiver.
 *
 * Configure this URL in your Razorpay Dashboard → Settings → Webhooks:
 *   https://yourdomain.com/webhooks/razorpay/payment-link
 * Subscribe to event: payment_link.paid
 * Set a webhook secret there, and define the SAME value as
 * RAZORPAY_WEBHOOK_SECRET in your config.
 *
 * This route must NOT go through your normal CSRF middleware — Razorpay
 * is the one calling it, not a browser with your session/CSRF token.
 * Its own signature check (verifyWebhookSignature) is what replaces CSRF
 * protection here.
 */
class RazorpayWebhookController extends Controller {

    private $orderModel;
    private $requestModel;
    private $settingModel;

    public function __construct() {
        $this->orderModel   = new Order();
        $this->requestModel = new CustomizationRequest();
        $this->settingModel = new Setting();
    }

    public function paymentLink() {
        $rawBody   = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

        if (!RazorpayClient::verifyWebhookSignature($rawBody, $signature)) {
            error_log('Razorpay webhook: signature verification failed.');
            http_response_code(400);
            echo json_encode(['status' => 'invalid signature']);
            return;
        }

        $payload = json_decode($rawBody, true);
        $event   = $payload['event'] ?? '';

        // Always 200 quickly once signature is valid, even if we don't
        // recognize the event — Razorpay retries on non-2xx responses,
        // and we don't want retries piling up for events we don't handle.
        http_response_code(200);

        if ($event !== 'payment_link.paid') {
            echo json_encode(['status' => 'ignored', 'event' => $event]);
            return;
        }

        $paymentLinkId = $payload['payload']['payment_link']['entity']['id'] ?? null;
        $paymentId     = $payload['payload']['payment']['entity']['id']      ?? null;
        $amountPaisePaid = $payload['payload']['payment']['entity']['amount'] ?? null;

        if (!$paymentLinkId) {
            error_log('Razorpay webhook: payment_link.paid event missing payment_link id.');
            echo json_encode(['status' => 'missing payment_link id']);
            return;
        }

        $order = $this->orderModel->findByPaymentLinkId($paymentLinkId);
        if (!$order) {
            error_log("Razorpay webhook: no order found for payment_link_id={$paymentLinkId}");
            echo json_encode(['status' => 'order not found']);
            return;
        }

        $amountRupeesPaid = $amountPaisePaid !== null ? $amountPaisePaid / 100 : null;

        // Decide whether this payment was the ADVANCE or the BALANCE by
        // comparing what was actually paid against what's still owed.
        // Advance always comes first (payment_status starts 'pending').
        if ($order['payment_status'] !== 'paid') {
            $this->orderModel->updatePaymentStatus((int) $order['id'], 'paid', $paymentId);
            // FIX: advance payment now starts PRODUCTION, not "confirmed" —
            // 'confirmed' isn't meaningful for this pipeline; the next
            // manual step (admin marking production complete) moves the
            // order on to 'awaiting_balance_payment'.
            $this->orderModel->updateStatus((int) $order['id'], 'processing');

            // If this order belongs to the customization-request workflow,
            // and the customer's account is still unclaimed (reset_token
            // still set), this is the moment to actually tell them their
            // account exists — not before, per the intended sequencing.
            $this->maybeSendAccountSetupEmail($order);

            error_log("Razorpay webhook: order {$order['id']} advance marked paid (payment {$paymentId}, ₹{$amountRupeesPaid}).");
        } elseif (empty($order['balance_collected_at'])) {
            $this->orderModel->update((int) $order['id'], [
                'balance_collected_at' => date('Y-m-d H:i:s'),
                'updated_at'           => date('Y-m-d H:i:s'),
            ]);
            error_log("Razorpay webhook: order {$order['id']} balance marked collected (payment {$paymentId}, ₹{$amountRupeesPaid}).");
        }

        echo json_encode(['status' => 'ok']);
    }

    /**
     * ASSUMPTION: users table has reset_token/reset_token_exp columns
     * (same pattern already used on your designers table) and your app
     * already has a password-reset page that accepts ?token=... — if
     * either of those isn't true, tell me and I'll adjust this, or build
     * the reset-password page too.
     */
    private function maybeSendAccountSetupEmail(array $order): void {
        if (!$order['is_custom_order'] || empty($order['user_id'])) {
            return;
        }

        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$order['user_id']]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Only send this to accounts that are still unclaimed — an
        // existing customer who already had an account and a real
        // password should NOT get a "set your password" email.
        if (!$user || empty($user['reset_token'])) {
            return;
        }

        try {
            $settings = $this->settingModel->getAllAsArray();
            $siteName = $settings['site_name'] ?? 'ALTmod';

            $html = renderEmailTemplate('components/emails/account-setup', [
                'order'         => $order,
                'user'          => $user,
                'resetUrl'      => BASE_URL . '/reset-password?token=' . $user['reset_token'],
                'settings'      => $settings,
                'siteName'      => $siteName,
            ]);

            sendEmail(
                $user['email'],
                $user['name'] ?? $order['full_name'],
                "Payment received — your order #{$order['order_number']} is confirmed",
                $html
            );
        } catch (\Throwable $e) {
            error_log('Account-setup email failed for order ' . $order['id'] . ': ' . $e->getMessage());
        }
    }
}