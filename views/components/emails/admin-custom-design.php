<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Customization Request — <?= htmlspecialchars($siteName) ?></title>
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
                Admin Design Request Notification
            </div>
          </td>
        </tr>

        <!-- ── Hero strip ── -->
        <tr>
          <td style="background:#eb2627;padding:15px 8px;">
            <p style="margin:0;font-size:14px;font-weight:700;color:#fff;letter-spacing:1px;text-transform:uppercase;text-align:center;">
                🎨 New Custom Design Request — #<?= (int) $request['id'] ?>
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
                        View in Admin Panel →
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
                        <strong><?= htmlspecialchars($request['full_name']) ?></strong>
                    </p>
                    <p style="margin:0 0 4px;font-size:13px;color:#555;">
                        📱 <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $request['phone_number']) ?>"
                              style="color:#555;text-decoration:none;">
                            <?= htmlspecialchars($request['phone_number']) ?> (WhatsApp)
                        </a>
                    </p>
                    <?php if (!empty($request['email'])): ?>
                    <p style="margin:0 0 4px;font-size:13px;color:#555;">
                        ✉️ <a href="mailto:<?= htmlspecialchars($request['email']) ?>" style="color:#555;text-decoration:none;"><?= htmlspecialchars($request['email']) ?></a>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($request['city'])): ?>
                    <p style="margin:0;font-size:13px;color:#555;">
                        📍 <?= htmlspecialchars($request['city']) ?>
                    </p>
                    <?php endif; ?>
                </td>
              </tr>
            </table>

            <!-- What to customize -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="background:#fdf9f3;border-radius:8px;padding:14px 18px;border-left:3px solid #c9a96e;">
                    <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                        What They Want to Customize
                    </p>
                    <p style="margin:0;font-size:16px;font-weight:700;color:#1a1a1a;">
                        <?= htmlspecialchars($request['category_name'] ?? $request['other_category_text'] ?? 'Not specified') ?>
                    </p>
                </td>
              </tr>
            </table>

            <!-- Reference -->
            <?php
                $refImages = !empty($request['reference_images']) ? json_decode($request['reference_images'], true) : [];
            ?>
            <?php if (!empty($refImages) || !empty($request['reference_link'])): ?>
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Reference
            </p>
            <div style="background:whitesmoke;border-radius:4px;padding:14px 18px;margin-bottom:24px;">
                <?php if (!empty($refImages)): ?>
                    <p style="margin:0 0 8px;font-size:13px;color:#1a1a1a;">
                        <?= count($refImages) ?> inspiration image(s) uploaded — view in admin panel.
                    </p>
                <?php endif; ?>
                <?php if (!empty($request['reference_link'])): ?>
                    <p style="margin:0;font-size:13px;">
                        <a href="<?= htmlspecialchars($request['reference_link']) ?>" style="color:#eb2627;text-decoration:none;">
                            <?= htmlspecialchars($request['reference_link']) ?>
                        </a>
                    </p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Design Preferences -->
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Design Preferences
            </p>
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;background:whitesmoke;border-radius:4px;">
                <?php
                    $budgetLabels = [
                        'under_2000'  => 'Under ₹2,000',
                        '2000_5000'   => '₹2,000 – ₹5,000',
                        '5000_10000'  => '₹5,000 – ₹10,000',
                        '10000_plus'  => '₹10,000+',
                    ];
                    $prefRows = [
                        'Fabric'     => $request['fabric_preference'] ?? null,
                        'Color'      => $request['color_preference']  ?? null,
                        'Embroidery' => !empty($request['embroidery']) ? ucfirst($request['embroidery']) : null,
                        'Print'      => $request['print_preference']  ?? null,
                        'Occasion'   => $request['occasion']          ?? null,
                        'Budget'     => !empty($request['budget_range']) ? ($budgetLabels[$request['budget_range']] ?? $request['budget_range']) : null,
                    ];
                ?>
                <?php foreach ($prefRows as $label => $value): if (empty($value)) continue; ?>
                <tr>
                    <td style="padding:8px 18px;font-size:13px;color:#666;width:35%;"><?= $label ?></td>
                    <td style="padding:8px 18px;font-size:13px;color:#1a1a1a;font-weight:600;"><?= htmlspecialchars($value) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <!-- Measurements -->
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Measurements
            </p>
            <div style="background:whitesmoke;border-radius:4px;padding:14px 18px;margin-bottom:24px;">
                <p style="margin:0;font-size:13px;color:#1a1a1a;">
                    <?php
                        $measurementLabels = [
                            'standard_size'    => 'Standard Size: ' . ($request['standard_size'] ?? '—'),
                            'provide_later'    => "Customer will provide measurements later",
                            'need_assistance'  => 'Customer needs measurement assistance',
                        ];
                        echo htmlspecialchars($measurementLabels[$request['measurement_type'] ?? ''] ?? 'Not specified');
                    ?>
                </p>
            </div>

            <!-- Delivery -->
            <?php
                $hasDeliveryInfo = !empty($request['delivery_date'])
                    || !empty($request['delivery_address_line1'])
                    || !empty($request['delivery_city']);
            ?>
            <?php if ($hasDeliveryInfo): ?>
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Delivery
            </p>
            <div style="background:whitesmoke;border-radius:4px;padding:14px 18px;margin-bottom:24px;">
                <?php if (!empty($request['delivery_date'])): ?>
                    <p style="margin:0 0 8px;font-size:13px;color:#1a1a1a;">
                        Required by: <strong><?= date('d M Y', strtotime($request['delivery_date'])) ?></strong>
                    </p>
                <?php endif; ?>
                <p style="margin:0;font-size:13px;color:#1a1a1a;line-height:1.6;">
                    <?php if (!empty($request['delivery_address_line1'])): ?>
                        <?= htmlspecialchars($request['delivery_address_line1']) ?><br>
                    <?php endif; ?>
                    <?php if (!empty($request['delivery_address_line2'])): ?>
                        <?= htmlspecialchars($request['delivery_address_line2']) ?><br>
                    <?php endif; ?>
                    <?php if (!empty($request['delivery_landmark'])): ?>
                        Landmark: <?= htmlspecialchars($request['delivery_landmark']) ?><br>
                    <?php endif; ?>
                    <?php
                        $cityStatePin = array_filter([
                            $request['delivery_city']    ?? null,
                            $request['delivery_state']   ?? null,
                            $request['delivery_pincode'] ?? null,
                        ]);
                    ?>
                    <?php if (!empty($cityStatePin)): ?>
                        <?= htmlspecialchars(implode(', ', $cityStatePin)) ?>
                    <?php endif; ?>
                </p>
            </div>
            <?php endif; ?>

            <!-- Additional Instructions -->
            <?php if (!empty($request['customization_details'])): ?>
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Additional Instructions
            </p>
            <div style="background:whitesmoke;border-radius:4px;padding:14px 18px;margin-bottom:24px;">
                <p style="margin:0;font-size:13px;color:#1a1a1a;line-height:1.6;">
                    <?= nl2br(htmlspecialchars($request['customization_details'])) ?>
                </p>
            </div>
            <?php endif; ?>

            <p style="margin:0;font-size:12px;color:#aaa;line-height:1.7;">
                This is an internal notification sent automatically whenever a new custom design consultation request is submitted.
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