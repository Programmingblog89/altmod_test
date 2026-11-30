<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmed — <?= htmlspecialchars($siteName) ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f0eb;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff;padding:10px 10px;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="max-width:600px;width:100%;border-radius:4px;overflow:hidden;">

        <tr>
          <td style="background:#166534;padding:15px 10px;text-align:center;">
            <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>"
                 alt="<?= htmlspecialchars($siteName) ?>" width="140"
                 style="display:block;margin:0 auto;max-width:140px;height:auto;">
          </td>
        </tr>

        <tr>
          <td style="background:#166534;padding:15px 8px;">
            <p style="margin:0;font-size:14px;font-weight:700;color:#fff;letter-spacing:1px;text-transform:uppercase;text-align:center;">
                ✓ Payment Received — Order Confirmed
            </p>
          </td>
        </tr>

        <tr>
          <td style="background:#ffffff;padding:24px 24px 15px;">

            <p style="margin:0 0 16px;font-size:14px;color:#1a1a1a;">
                Hi <?= htmlspecialchars($order['full_name']) ?>,
            </p>
            <p style="margin:0 0 20px;font-size:14px;color:#555;line-height:1.6;">
                We've received your payment and your custom order <strong>#<?= htmlspecialchars($order['order_number']) ?></strong>
                is now confirmed. Our design team will begin work and keep you updated.
            </p>

            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="background:whitesmoke;border-radius:4px;padding:14px 18px;">
                    <p style="margin:0 0 4px;font-size:13px;color:#666;">Amount Paid (Advance)</p>
                    <p style="margin:0 0 12px;font-size:18px;font-weight:700;color:#1a1a1a;">₹<?= number_format($order['advance_amount'], 2) ?></p>
                    <?php if ((float) $order['balance_amount'] > 0): ?>
                        <p style="margin:0;font-size:13px;color:#666;">
                            Remaining balance of <strong>₹<?= number_format($order['balance_amount'], 2) ?></strong> will be collected closer to delivery.
                        </p>
                    <?php endif; ?>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 12px;font-size:14px;color:#1a1a1a;font-weight:700;">
                We've also set up an account for you
            </p>
            <p style="margin:0 0 18px;font-size:13px;color:#555;line-height:1.6;">
                You can track this order, view your delivery address, and see order history any time by setting up
                your password and logging in with <strong><?= htmlspecialchars($user['email']) ?></strong>.
            </p>

            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
              <tr>
                <td align="center">
                    <a href="<?= htmlspecialchars($resetUrl) ?>"
                       style="display:inline-block;background:#1a1a1a;color:#fff;text-decoration:none;
                              font-size:13px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;
                              padding:12px 28px;border-radius:4px;">
                        Set My Password →
                    </a>
                </td>
              </tr>
            </table>

            <p style="margin:0;font-size:12px;color:#aaa;line-height:1.7;">
                This link is valid for 7 days. If it expires, use "Forgot Password" on the login page with this email address.
            </p>

          </td>
        </tr>

        <tr>
          <td style="background:#f8f5f0;padding:24px 40px;text-align:center;border-top:1px solid #ede8df;">
            <p style="margin:0;font-size:12px;color:#bbb;line-height:1.6;">
                © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>