<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($label) ?> — <?= htmlspecialchars($siteName) ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f0eb;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff;padding:10px 10px;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="max-width:600px;width:100%;border-radius:4px;overflow:hidden;">

        <tr>
          <td style="background:#eb2627;padding:15px 10px;text-align:center;">
            <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>"
                 alt="<?= htmlspecialchars($siteName) ?>" width="140"
                 style="display:block;margin:0 auto;max-width:140px;height:auto;">
          </td>
        </tr>

        <tr>
          <td style="background:#eb2627;padding:15px 8px;">
            <p style="margin:0;font-size:14px;font-weight:700;color:#fff;letter-spacing:1px;text-transform:uppercase;text-align:center;">
                <?= htmlspecialchars($label) ?> Required
            </p>
          </td>
        </tr>

        <tr>
          <td style="background:#ffffff;padding:24px 24px 15px;">

            <p style="margin:0 0 16px;font-size:14px;color:#1a1a1a;">
                Hi <?= htmlspecialchars($order['full_name']) ?>,
            </p>
            <p style="margin:0 0 20px;font-size:14px;color:#555;line-height:1.6;">
                Thank you for confirming the details for your custom order. To move ahead with production,
                please complete the <?= strtolower(htmlspecialchars($label)) ?> below.
            </p>

            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="background:#fdf9f3;border-radius:8px;padding:18px;border-left:3px solid #c9a96e;text-align:center;">
                    <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                        Order #<?= htmlspecialchars($order['order_number']) ?>
                    </p>
                    <p style="margin:0 0 16px;font-size:26px;font-weight:700;color:#1a1a1a;">
                        ₹<?= number_format($amount, 2) ?>
                    </p>
                    <a href="<?= htmlspecialchars($paymentLink) ?>"
                       style="display:inline-block;background:#eb2627;color:#fff;text-decoration:none;
                              font-size:14px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;
                              padding:13px 32px;border-radius:4px;">
                        Pay Now →
                    </a>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 6px;font-size:13px;color:#666;">
                Order Total: <strong style="color:#1a1a1a;">₹<?= number_format($order['total_amount'], 2) ?></strong>
            </p>
            <?php if ((float) $order['balance_amount'] > 0 && $label === 'Advance payment'): ?>
            <p style="margin:0 0 20px;font-size:13px;color:#666;">
                Balance of ₹<?= number_format($order['balance_amount'], 2) ?> will be collected separately closer to delivery.
            </p>
            <?php endif; ?>

            <p style="margin:0;font-size:12px;color:#aaa;line-height:1.7;">
                If the button above doesn't work, copy and paste this link into your browser:<br>
                <?= htmlspecialchars($paymentLink) ?>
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