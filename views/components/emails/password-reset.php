<?php
/**
 * Email Template: Password Reset
 * ─────────────────────────────────────────────────────────────
 * Required variables (pass via compact() or extract()):
 *   $designerName  string  — e.g. "Rakesh Kumar"
 *   $resetUrl      string  — full reset link with token
 *   $siteName      string  — e.g. "ALTmod"
 *   $supportEmail  string  — e.g. "support@altmod.in"
 *
 * Usage in controller:
 *   $html = renderEmailTemplate('components/emails/password-reset', [
 *       'designerName' => 'Rakesh Kumar',
 *       'resetUrl'     => 'https://...',
 *       'siteName'     => 'ALTmod',
 *       'supportEmail' => 'support@altmod.in',
 *   ]);
 * ─────────────────────────────────────────────────────────────
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password — <?= htmlspecialchars($siteName) ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f0eb;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff;padding:10px 10px;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="max-width:600px;width:100%;border-radius:4px;overflow:hidden;">

        <!-- ── Header ── -->
        <tr>
          <td style="background:#eb2627;padding:10px 10px;text-align:center;">
            <div style="font-size:20px;font-weight:900;color:#fff;letter-spacing:3px;">
                <?= htmlspecialchars($siteName) ?>
            </div>
            <div style="font-size:11px;color:#fff;letter-spacing:4px;margin-top:5px;text-transform:uppercase;">
                Designer Portal
            </div>
          </td>
        </tr>

        <!-- ── Hero strip ── -->
        <tr>
          <td style="background:whitesmoke;padding: 15px 8px 15px 8px;">
            <p style="margin:0;font-size:13px;font-weight:700;color:#1a1a1a;letter-spacing:1px;text-transform:uppercase;text-align:center;">
                🔐 Password Reset Request
            </p>
          </td>
        </tr>

        <!-- ── Body ── -->
        <tr>
          <td style="background:#ffffff;padding-left:10px; padding-right:10px;padding-top:15px; padding-bottom:15px;">

            <p style="margin:0 0 6px;font-size:22px;font-weight:700;color:#1a1a1a;line-height:1.3;">
                Hi, <?= htmlspecialchars($designerName) ?>!
            </p>
            <p style="margin:0 0 28px;font-size:15px;color:#666;line-height:1.7;">
                We received a request to reset the password for your
                <strong style="color:#1a1a1a;"><?= htmlspecialchars($siteName) ?> designer account</strong>.
                Click the button below to choose a new password.
            </p>

            <!-- CTA Button -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:32px;">
              <tr>
                <td align="center">
                  <a href="<?= htmlspecialchars($resetUrl) ?>"
                     style="display:inline-block;
                            background:#000;
                            color:#fff;font-size:15px;font-weight:700;
                            text-decoration:none;padding:15px 15px;
                            border-radius:4px;letter-spacing:.5px;">
                    Reset Password
                  </a>
                </td>
              </tr>
            </table>

            <!-- Divider -->
            <hr style="border:none;border-top:1px solid #f0ebe3;margin:0 0 24px;">

            <!-- Link fallback -->
            <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">
                Button not working? Copy this link:
            </p>
            <div style="background:whitesmoke;border-radius:4px;padding:14px 18px;margin-bottom:28px;word-break:break-all;">
              <a href="<?= htmlspecialchars($resetUrl) ?>"
                 style="font-size:12px;color:#000;text-decoration:none;line-height:1.6;">
                <?= htmlspecialchars($resetUrl) ?>
              </a>
            </div>

            <!-- Expiry warning -->
            <div style="border-left:3px solid #c9a96e;padding:14px 18px;
                        background:#fdf9f3;border-radius:0 8px 8px 0;margin-bottom:28px;">
              <p style="margin:0;font-size:13px;color:#555;line-height:1.7;">
                <strong style="color:#1a1a1a;">⏰ This link expires in 1 hour.</strong><br>
                After that you'll need to request a new reset link.<br>
                If you didn't request this, you can safely ignore this email —
                your password will not change.
              </p>
            </div>

            <!-- Security note -->
            <p style="margin:0;font-size:12px;color:#aaa;line-height:1.7;">
                For your security, never share this link with anyone.
                The <?= htmlspecialchars($siteName) ?> team will <strong>never</strong> ask for your password.
            </p>

          </td>
        </tr>

        <!-- ── Footer ── -->
        <tr>
          <td style="background:#f8f5f0;padding:24px 40px;text-align:center;border-top:1px solid #ede8df;">
            <p style="margin:0 0 6px;font-size:12px;color:#bbb;line-height:1.6;">
                © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?> · Designer Portal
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