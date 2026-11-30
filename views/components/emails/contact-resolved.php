<?php
/**
 * Email Template: Contact Query Resolved
 * Required variables:
 *   $fullName     string
 *   $subject      string
 *   $adminNotes   string
 *   $siteName     string
 *   $supportEmail string
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Query Has Been Resolved — <?= htmlspecialchars($siteName) ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f0eb;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff;padding:10px 10px;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="max-width:600px;width:100%;border-radius:4px;overflow:hidden;">

        <!-- Header -->
        <tr>
          <td style="background:#eb2627;padding:15px 10px;text-align:center;">
            <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>" 
                 alt="<?= htmlspecialchars($siteName) ?>" 
                 width="140" 
                 style="display:block;margin:0 auto;max-width:140px;height:auto;">
            <div style="font-size:11px;color:#fff;letter-spacing:4px;margin-top:8px;text-transform:uppercase;">
                Customer Support
            </div>
          </td>
        </tr>

        <!-- Hero strip -->
        <tr>
          <td style="background:whitesmoke;padding: 15px 8px 15px 8px;">
            <p style="margin:0;font-size:13px;font-weight:700;color:#1a1a1a;letter-spacing:1px;text-transform:uppercase;text-align:center;">
                ✅ Your Query Has Been Resolved
            </p>
          </td>
        </tr>

        <!-- Body -->
        <tr>
          <td style="background:#ffffff;padding-left:10px; padding-right:10px;padding-top:15px; padding-bottom:15px;">

            <p style="margin:0 0 6px;font-size:22px;font-weight:700;color:#1a1a1a;line-height:1.3;">
                Hi, <?= htmlspecialchars($fullName) ?>!
            </p>
            <p style="margin:0 0 20px;font-size:15px;color:#666;line-height:1.7;">
                Your query regarding "<strong style="color:#1a1a1a;"><?= htmlspecialchars($subject) ?></strong>"
                has been resolved by our support team.
            </p>

            <?php if (!empty($adminNotes)): ?>
            <div style="border-left:3px solid #c9a96e;padding:14px 18px;
                        background:#fdf9f3;border-radius:0 8px 8px 0;margin-bottom:28px;">
              <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#1a1a1a;text-transform:uppercase;letter-spacing:.5px;">
                Resolution Notes:
              </p>
              <p style="margin:0;font-size:13px;color:#555;line-height:1.7;">
                <?= nl2br(htmlspecialchars($adminNotes)) ?>
              </p>
            </div>
            <?php endif; ?>

            <p style="margin:0;font-size:12px;color:#aaa;line-height:1.7;">
                If you have any further questions, feel free to reach out to us again.
            </p>

          </td>
        </tr>

        <!-- Footer -->
        <tr>
          <td style="background:#f8f5f0;padding:24px 40px;text-align:center;border-top:1px solid #ede8df;">
            <p style="margin:0 0 6px;font-size:12px;color:#bbb;line-height:1.6;">
                © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>
            </p>
            <p style="margin:0;font-size:12px;color:#bbb;">
                Need help?
                <a href="mailto:<?= htmlspecialchars($supportEmail) ?>"
                   style="color:#c9a96e;text-decoration:none;">
                    <?= htmlspecialchars($supportEmail) ?>
                </a>
            </p>
            <p style="margin:8px 0 0;font-size:11px;color:#ccc;">
                This is an automated email — please do not reply directly.
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>