<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="onboarding-wrap">
    <div class="container">

        <div class="text-center mb-4">
            <span class="brand-badge">ALTmod Designer Portal</span>
            <h2 class="mt-3 fw-bold onboarding-title">Complete Your Onboarding</h2>
            <p class="text-muted">Welcome, <?= htmlspecialchars($designer['first_name']) ?>! Set up your designer account in 4 steps.</p>
        </div>

        <?php
        $step = $onboarding['onboarding_step'] ?? 1;
        $done = $onboarding['onboarding_status'] === 'completed' ? 4 : ($step - 1);
        $percent = min(100, ($done / 4) * 100);
        ?>

        <div class="step-card card p-4 mb-4">
            <div class="d-flex justify-content-between mb-1">
                <small class="text-muted fw-semibold">Progress</small>
                <small class="text-muted"><?= $done ?>/4 completed</small>
            </div>
            <div class="progress-bar-alt">
                <div class="progress-bar-alt-fill" style="width:<?= $percent ?>%"></div>
            </div>

            <?php
            $steps = [
                1 => ['title' => 'Business Details',  'sub' => 'Brand name, GST, PAN & manufacturing',    'icon' => 'bi-building',         'url' => BASE_URL . '/designer/onboarding/business'],
                2 => ['title' => 'Bank Details',       'sub' => 'Account number, IFSC for payouts',        'icon' => 'bi-bank',             'url' => BASE_URL . '/designer/onboarding/bank'],
                3 => ['title' => 'Shipping Address',   'sub' => 'Pickup & return address for orders',      'icon' => 'bi-truck',            'url' => BASE_URL . '/designer/onboarding/shipping'],
                4 => ['title' => 'Designer Agreement', 'sub' => 'Commission terms & platform guidelines',  'icon' => 'bi-file-text-fill',   'url' => BASE_URL . '/designer/onboarding/agreement'],
            ];

            foreach ($steps as $num => $s):
                if ($num <= $done):
                    $cls = 'completed';
                    $iconCls = 'done';
                    $iconHtml = '<i class="bi bi-check-lg"></i>';
                    $tag = 'a';
                    $href = "href=\"{$s['url']}\"";
                elseif ($num === $step):
                    $cls = 'active';
                    $iconCls = 'current';
                    $iconHtml = $num;
                    $tag = 'a';
                    $href = "href=\"{$s['url']}\"";
                else:
                    $cls = '';
                    $iconCls = 'locked';
                    $iconHtml = $num;
                    $tag = 'span';
                    $href = '';
                endif;
            ?>
            <<?= $tag ?> <?= $href ?> class="step-item <?= $cls ?>">
                <div class="step-icon <?= $iconCls ?>"><?= $iconHtml ?></div>
                <div class="flex-grow-1">
                    <div class="fw-semibold step-item-title"><?= $s['title'] ?></div>
                    <div class="small text-muted"><?= $s['sub'] ?></div>
                </div>
                <?php if ($num <= $done): ?>
                    <span class="badge bg-success">Done</span>
                <?php elseif ($num === $step): ?>
                    <span class="badge">Start →</span>
                <?php else: ?>
                    <i class="bi bi-lock text-muted"></i>
                <?php endif; ?>
            </<?= $tag ?>>
            <?php endforeach; ?>
        </div>

        <div class="text-center text-muted small">
            Need help? Contact <a href="mailto:support@altmod.in">support@altmod.in</a>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>