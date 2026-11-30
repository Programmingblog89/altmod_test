<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order — <?= htmlspecialchars($siteName) ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f0eb;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff;padding:10px 10px;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="max-width:600px;width:100%;border-radius:4px;overflow:hidden;">

        <!-- ── Header ── -->
        <tr>
          <td style="background:#eb2627;padding:15px 10px;text-align:center;">
            <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>"
                 alt="<?= htmlspecialchars($siteName) ?>"
                 width="140"
                 style="display:block;margin:0 auto;max-width:140px;height:auto;">
            <div style="font-size:11px;color:#fff;letter-spacing:4px;margin-top:8px;text-transform:uppercase;">
                Admin Order Notification
            </div>
          </td>
        </tr>

        <!-- ── Hero strip ── -->
        <tr>
          <td style="background:#eb2627;padding:15px 8px;">
            <p style="margin:0;font-size:14px;font-weight:700;color:#fff;letter-spacing:1px;text-transform:uppercase;text-align:center;">
                🔔 New Order Received — #<?= htmlspecialchars($order['order_number']) ?>
            </p>
          </td>
        </tr>

        <!-- ── Body ── -->
        <tr>
          <td style="background:#ffffff;padding-left:10px;padding-right:10px;padding-top:20px;padding-bottom:15px;">

            <!-- Quick action button -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td align="center">
                    <a href="<?= BASE_URL ?>/auth/login/admin-xyz-xxxxxxxxxxxxxxx"
                       style="display:inline-block;background:#1a1a1a;color:#fff;text-decoration:none;
                              font-size:13px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;
                              padding:12px 28px;border-radius:4px;">
                        View Order in Admin Panel →
                    </a>
                </td>
              </tr>
            </table>

            <!-- Customer Info -->
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Customer Details
            </p>
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="background:whitesmoke;border-radius:4px;padding:14px 18px;">
                    <p style="margin:0 0 4px;font-size:14px;color:#1a1a1a;">
                        <strong><?= htmlspecialchars($order['full_name']) ?></strong>
                    </p>
                    <p style="margin:0 0 4px;font-size:13px;color:#555;">
                        📞 <a href="tel:<?= htmlspecialchars($order['phone']) ?>" style="color:#555;text-decoration:none;"><?= htmlspecialchars($order['phone']) ?></a>
                    </p>
                    <p style="margin:0;font-size:13px;color:#555;">
                        ✉️ <a href="mailto:<?= htmlspecialchars($order['email']) ?>" style="color:#555;text-decoration:none;"><?= htmlspecialchars($order['email']) ?></a>
                    </p>
                </td>
              </tr>
            </table>

            <!-- Order Number / Payment Box -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="background:#fdf9f3;border-radius:8px;padding:14px 18px;border-left:3px solid #c9a96e;">
                    <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                        Order Number
                    </p>
                    <p style="margin:0 0 12px;font-size:18px;font-weight:700;color:#1a1a1a;">
                        #<?= htmlspecialchars($order['order_number']) ?>
                    </p>
                    <p style="margin:0;font-size:13px;color:#555;">
                        <strong style="color:#1a1a1a;">Payment:</strong>
                        <?= $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Online Payment' ?>
                        <?php if ($order['payment_method'] !== 'cod'): ?>
                            — <strong style="color:#1e7e34;">✓ Paid</strong>
                        <?php else: ?>
                            — <strong style="color:#a3550c;">Pending Collection</strong>
                        <?php endif; ?>
                    </p>
                </td>
              </tr>
            </table>

            <!-- Items Table (internal — shows product_id + style_no) -->
            <p style="margin:0 0 10px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Order Items
            </p>

            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;border-collapse:collapse;">
              <?php foreach ($order['items'] as $item): ?>
              <tr>
                <td style="padding:10px 0;border-bottom:1px solid #f0ebe3;font-size:14px;color:#1a1a1a;">
                    <?= htmlspecialchars($item['product_name']) ?>
                    <?php if (!empty($item['size_name'])): ?>
                        <span style="color:#999;font-size:12px;"> (Size: <?= htmlspecialchars($item['size_name']) ?>)</span>
                    <?php endif; ?>
                    <br>
                    <span style="color:#999;font-size:12px;">
                        Qty: <?= (int) $item['quantity'] ?>
                        <?php if (!empty($item['product_id'])): ?>
                            &nbsp;|&nbsp;Product ID: <?= (int) $item['product_id'] ?>
                        <?php endif; ?>
                        <?php if (!empty($item['style_no'])): ?>
                            &nbsp;|&nbsp;Style No: <?= htmlspecialchars($item['style_no']) ?>
                        <?php endif; ?>
                    </span>
                </td>
                <td style="padding:10px 0;border-bottom:1px solid #f0ebe3;font-size:14px;color:#1a1a1a;text-align:right;font-weight:600;">
                    ₹<?= number_format($item['final_price'] * $item['quantity'], 2) ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </table>

            <!-- Price Breakdown -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="padding:4px 0;font-size:13px;color:#666;">Subtotal</td>
                <td style="padding:4px 0;font-size:13px;color:#666;text-align:right;">₹<?= number_format($order['subtotal'], 2) ?></td>
              </tr>
              <?php if (!empty($order['discount_amount']) && $order['discount_amount'] > 0): ?>
              <tr>
                <td style="padding:4px 0;font-size:13px;color:#1e7e34;">Discount</td>
                <td style="padding:4px 0;font-size:13px;color:#1e7e34;text-align:right;">-₹<?= number_format($order['discount_amount'], 2) ?></td>
              </tr>
              <?php endif; ?>
              <tr>
                <td style="padding:4px 0;font-size:13px;color:#666;">Shipping</td>
                <td style="padding:4px 0;font-size:13px;color:#666;text-align:right;">
                    <?= $order['shipping_charge'] == 0 ? 'FREE' : '₹' . number_format($order['shipping_charge'], 2) ?>
                </td>
              </tr>
              <?php if (!empty($order['online_payment_discount']) && $order['online_payment_discount'] > 0): ?>
              <tr>
                <td style="padding:4px 0;font-size:13px;color:#1e7e34;">Online Payment Discount</td>
                <td style="padding:4px 0;font-size:13px;color:#1e7e34;text-align:right;">-₹<?= number_format($order['online_payment_discount'], 2) ?></td>
              </tr>
              <?php endif; ?>
              <?php if (!empty($order['donation_amount']) && $order['donation_amount'] > 0): ?>
              <tr>
                <td style="padding:4px 0;font-size:13px;color:#666;">Designer Tip</td>
                <td style="padding:4px 0;font-size:13px;color:#666;text-align:right;">₹<?= number_format($order['donation_amount'], 2) ?></td>
              </tr>
              <?php endif; ?>
              <tr>
                <td colspan="2" style="padding-top:8px;border-top:1px solid #f0ebe3;"></td>
              </tr>
              <tr>
                <td style="padding:8px 0 0;font-size:16px;font-weight:700;color:#1a1a1a;">Total</td>
                <td style="padding:8px 0 0;font-size:16px;font-weight:700;color:#1a1a1a;text-align:right;">₹<?= number_format($order['total_amount'], 2) ?></td>
              </tr>
            </table>

            <!-- Shipping Address -->
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Shipping Address
            </p>
            <div style="background:whitesmoke;border-radius:4px;padding:14px 18px;margin-bottom:24px;">
              <p style="margin:0;font-size:13px;color:#1a1a1a;line-height:1.6;">
                <?= htmlspecialchars($order['full_name']) ?><br>
                <?= htmlspecialchars($order['address_line1']) ?><?php if (!empty($order['address_line2'])): ?>, <?= htmlspecialchars($order['address_line2']) ?><?php endif; ?><br>
                <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> — <?= htmlspecialchars($order['pincode']) ?><br>
                <?= htmlspecialchars($order['country']) ?>
              </p>
            </div>

            <p style="margin:0;font-size:12px;color:#aaa;line-height:1.7;">
                This is an internal notification sent automatically whenever a new order is placed or a payment is confirmed.
            </p>

          </td>
        </tr>

        <!-- ── Footer ── -->
        <tr>
          <td style="background:#f8f5f0;padding:24px 40px;text-align:center;border-top:1px solid #ede8df;">
            <p style="margin:0;font-size:12px;color:#bbb;line-height:1.6;">
                © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?> — Admin Notifications
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>