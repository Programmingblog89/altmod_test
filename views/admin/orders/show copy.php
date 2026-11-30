<?php
ob_start();
$pageTitle   = 'Order #' . htmlspecialchars($order['order_number']);
$breadcrumbs = [
    ['title' => 'Orders', 'url' => BASE_URL . '/admin/orders'],
    ['title' => 'Order #' . htmlspecialchars($order['order_number']), 'url' => '']
];

$orderColors = [
    'pending'    => 'warning',
    'confirmed'  => 'primary',
    'processing' => 'info',
    'shipped'    => 'secondary',
    'delivered'  => 'success',
    'cancelled'  => 'danger',
    'returned'   => 'dark',
];
$payColors = [
    'pending'  => 'warning',
    'paid'     => 'success',
    'failed'   => 'danger',
    'refunded' => 'info',
];

// Designer item status colors (order_items.item_status)
$itemStatusColors = [
    'pending'            => 'secondary',
    'confirmed'          => 'info',
    'production_started' => 'warning',
    'quality_check'      => 'warning',
    'packed'             => 'primary',
    'shipped'            => 'info',
    'delivered'          => 'success',
    'cancelled'          => 'danger',
    'returned'           => 'dark',
];

$oc = $orderColors[$order['order_status']] ?? 'secondary';
$pc = $payColors[$order['payment_status']]  ?? 'secondary';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">Order #<?= htmlspecialchars($order['order_number']) ?></h4>
        <small class="text-muted">
            <i class="fas fa-clock me-1"></i>
            Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
        </small>
    </div>
    <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-4">

    <!-- ── LEFT COLUMN ──────────────────────────────────── -->
    <div class="col-12 col-xl-8">

        <!-- Order Items with designer fulfillment status -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-shopping-bag text-primary"></i>
                <strong>Order Items</strong>
                <span class="badge bg-secondary ms-auto"><?= count($items) ?> item<?= count($items) != 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px;"></th>
                                <th>Product</th>
                                <th class="text-center">Size / Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Discount</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Fulfillment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item):
                                $isCls = $itemStatusColors[$item['item_status'] ?? 'pending'] ?? 'secondary';
                            ?>
                            <tr>
                                <td class="ps-3">
                                    <?php if (!empty($item['product_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($item['product_image']) ?>"
                                             style="width:50px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6;">
                                    <?php else: ?>
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="width:50px;height:50px;border-radius:6px;border:1px solid #dee2e6;">
                                            <i class="fas fa-tshirt text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></div>
                                    <?php if (!empty($item['designer_name'])): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-palette me-1"></i><?= htmlspecialchars($item['designer_name']) ?>
                                        </small>
                                    <?php endif; ?>
                                    <?php if (!empty($item['tracking_number'])): ?>
                                        <div class="mt-1">
                                            <small class="text-info">
                                                <i class="fas fa-truck me-1"></i>
                                                <?= htmlspecialchars($item['courier_name'] ?? '') ?>
                                                · <?= htmlspecialchars($item['tracking_number']) ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($item['size_name'])): ?>
                                        <span class="badge bg-light text-dark border d-block mb-1">
                                            <?= htmlspecialchars($item['size_name']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="fw-bold">× <?= (int)$item['quantity'] ?></span>
                                </td>
                                <td class="text-end">
                                    ₹<?= number_format($item['unit_price'], 2) ?>
                                    <?php if (($item['price_adjustment'] ?? 0) != 0): ?>
                                        <br><small class="text-muted"><?= $item['price_adjustment'] > 0 ? '+' : '' ?>₹<?= number_format($item['price_adjustment'], 2) ?> (size)</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if (($item['discount_amount'] ?? 0) > 0): ?>
                                        <span class="text-success">-₹<?= number_format($item['discount_amount'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <strong>₹<?= number_format($item['item_total'], 2) ?></strong>
                                    <?php if (!empty($item['commission_percentage'])): ?>
                                        <br><small class="text-muted" title="Designer payout after <?= $item['commission_percentage'] ?>% platform fee">
                                            Designer: ₹<?= number_format($item['designer_payout'] ?? 0, 2) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $isCls ?>" style="font-size:0.7rem; white-space:nowrap;">
                                        <?= ucwords(str_replace('_', ' ', $item['item_status'] ?? 'pending')) ?>
                                    </span>
                                    <?php if (!empty($item['expected_delivery'])): ?>
                                        <br><small class="text-muted" style="font-size:0.65rem;">
                                            ETA: <?= date('d M', strtotime($item['expected_delivery'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">Subtotal</td>
                                <td class="text-end pe-3" colspan="2">₹<?= number_format($order['subtotal'], 2) ?></td>
                            </tr>
                            <?php if (($order['discount_amount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 text-success fw-semibold">Discount</td>
                                <td class="text-end pe-3 text-success" colspan="2">-₹<?= number_format($order['discount_amount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">Shipping</td>
                                <td class="text-end pe-3" colspan="2">
                                    <?= ($order['shipping_charge'] ?? 0) > 0
                                        ? '₹' . number_format($order['shipping_charge'], 2)
                                        : '<span class="text-success">Free</span>' ?>
                                </td>
                            </tr>
                            <?php if (($order['donation_amount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">
                                    <i class="fas fa-heart text-danger me-1"></i>Designer Tip
                                </td>
                                <td class="text-end pe-3" colspan="2">₹<?= number_format($order['donation_amount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr class="table-primary">
                                <td colspan="5" class="text-end pe-3 fw-bold fs-6">Total</td>
                                <td class="text-end pe-3 fw-bold fs-6" colspan="2">₹<?= number_format($order['total_amount'], 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Fulfillment Summary — one row per designer -->
        <?php
        // Group items by designer
        $byDesigner = [];
        foreach ($items as $item) {
            $dId = $item['designer_id'] ?? 0;
            if (!isset($byDesigner[$dId])) {
                $byDesigner[$dId] = [
                    'name'   => $item['designer_name'] ?? ('Designer #' . $dId),
                    'items'  => [],
                    'payout' => 0,
                ];
            }
            $byDesigner[$dId]['items'][]  = $item;
            $byDesigner[$dId]['payout']  += ($item['designer_payout'] ?? 0);
        }
        if (count($byDesigner) > 0):
        ?>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-palette text-warning"></i>
                <strong>Designer Fulfillment Summary</strong>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Designer</th>
                            <th class="text-center">Items</th>
                            <th class="text-center">Item Statuses</th>
                            <th class="text-end">Payout Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byDesigner as $dId => $dData): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($dData['name']) ?></strong></td>
                            <td class="text-center"><?= count($dData['items']) ?></td>
                            <td class="text-center">
                                <?php foreach ($dData['items'] as $di):
                                    $diCls = $itemStatusColors[$di['item_status'] ?? 'pending'] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $diCls ?> me-1" style="font-size:0.65rem;">
                                    <?= ucwords(str_replace('_', ' ', $di['item_status'] ?? 'pending')) ?>
                                </span>
                                <?php endforeach; ?>
                            </td>
                            <td class="text-end fw-semibold">₹<?= number_format($dData['payout'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Customer & Shipping -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center gap-2">
                        <i class="fas fa-user text-primary"></i>
                        <strong>Customer Information</strong>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted small" style="width:80px;">Name</td>
                                <td><strong><?= htmlspecialchars($order['full_name']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Email</td>
                                <td><?= htmlspecialchars($order['email']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Phone</td>
                                <td><?= htmlspecialchars($order['phone']) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center gap-2">
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        <strong>Shipping Address</strong>
                    </div>
                    <div class="card-body">
                        <address class="mb-0" style="font-size:14px;line-height:1.8;">
                            <?= htmlspecialchars($order['address_line1']) ?>
                            <?php if (!empty($order['address_line2'])): ?>
                                <br><?= htmlspecialchars($order['address_line2']) ?>
                            <?php endif; ?>
                            <br><?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> – <?= htmlspecialchars($order['pincode']) ?>
                            <br><?= htmlspecialchars($order['country'] ?? 'India') ?>
                        </address>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Timeline -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-history text-primary"></i>
                <strong>Order Timeline</strong>
            </div>
            <div class="card-body">
                <?php
                $timeline = [
                    ['label' => 'Order Placed',    'time' => $order['created_at'],   'icon' => 'fa-shopping-cart', 'color' => 'primary'],
                    ['label' => 'Order Confirmed', 'time' => $order['confirmed_at'] ?? null, 'icon' => 'fa-check-circle',  'color' => 'primary'],
                    ['label' => 'Shipped',         'time' => $order['shipped_at'] ?? null,   'icon' => 'fa-truck',         'color' => 'info'],
                    ['label' => 'Delivered',       'time' => $order['delivered_at'] ?? null, 'icon' => 'fa-box',           'color' => 'success'],
                    ['label' => 'Cancelled',       'time' => $order['cancelled_at'] ?? null, 'icon' => 'fa-times-circle',  'color' => 'danger'],
                ];
                $shown = array_values(array_filter($timeline, fn($t) => $t['label'] === 'Order Placed' || !empty($t['time'])));
                $count = count($shown);
                foreach ($shown as $idx => $tl):
                ?>
                <div class="d-flex align-items-start <?= $idx < $count - 1 ? 'mb-3' : '' ?>">
                    <div class="me-3 text-center" style="min-width:40px;">
                        <div class="rounded-circle bg-<?= $tl['color'] ?> text-white d-flex align-items-center justify-content-center"
                             style="width:36px;height:36px;">
                            <i class="fas <?= $tl['icon'] ?> small"></i>
                        </div>
                        <?php if ($idx < $count - 1): ?>
                            <div style="width:2px;height:24px;background:#dee2e6;margin:4px auto;"></div>
                        <?php endif; ?>
                    </div>
                    <div class="pt-1">
                        <div class="fw-semibold small"><?= $tl['label'] ?></div>
                        <?php if (!empty($tl['time'])): ?>
                            <div class="text-muted" style="font-size:12px;">
                                <?= date('d M Y, h:i A', strtotime($tl['time'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Notes -->
        <?php if (!empty($order['order_notes']) || !empty($order['admin_notes']) || !empty($order['cancellation_reason'])): ?>
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-sticky-note text-warning"></i>
                <strong>Notes</strong>
            </div>
            <div class="card-body">
                <?php if (!empty($order['order_notes'])): ?>
                <div class="mb-3">
                    <label class="small fw-semibold text-muted text-uppercase">Customer Note</label>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($order['order_notes'])) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($order['admin_notes'])): ?>
                <div class="mb-3">
                    <label class="small fw-semibold text-muted text-uppercase">Admin Note</label>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($order['admin_notes'])) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($order['cancellation_reason'])): ?>
                <div>
                    <label class="small fw-semibold text-danger text-uppercase">Cancellation Reason</label>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($order['cancellation_reason'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div><!-- /left -->

    <!-- ── RIGHT COLUMN ─────────────────────────────────── -->
    <div class="col-12 col-xl-4">

        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-receipt text-primary"></i>
                <strong>Order Summary</strong>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small">Order Status</td>
                        <td class="text-end">
                            <span class="badge bg-<?= $oc ?>" id="order-status-badge">
                                <?= ucfirst($order['order_status']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Payment Status</td>
                        <td class="text-end">
                            <span class="badge bg-<?= $pc ?>" id="payment-status-badge">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Payment Method</td>
                        <td class="text-end"><strong><?= strtoupper($order['payment_method']) ?></strong></td>
                    </tr>
                    <?php if (!empty($order['transaction_id'])): ?>
                    <tr>
                        <td class="text-muted small">Transaction ID</td>
                        <td class="text-end" style="font-size:11px;"><?= htmlspecialchars($order['transaction_id']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($order['razorpay_order_id'])): ?>
                    <tr>
                        <td class="text-muted small">Razorpay ID</td>
                        <td class="text-end" style="font-size:11px;"><?= htmlspecialchars($order['razorpay_order_id']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr class="border-top">
                        <td class="fw-bold">Total</td>
                        <td class="text-end fw-bold fs-5">₹<?= number_format($order['total_amount'], 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Update Order Status -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-edit text-primary"></i>
                <strong>Update Order Status</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Order Status</label>
                    <select id="orderStatusSelect" class="form-select form-select-sm">
                        <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['order_status'] === $s ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">
                        Admin Note <span class="text-muted fw-normal">(optional)</span>
                    </label>
                    <textarea id="adminNote" class="form-control form-control-sm" rows="3"
                              placeholder="Add a note..."><?= htmlspecialchars($order['admin_notes'] ?? '') ?></textarea>
                </div>
                <button onclick="updateOrderStatus()" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-save me-1"></i> Update Order Status
                </button>
                <div id="orderMsg" class="mt-2 d-none"></div>
            </div>
        </div>

        <!-- Update Payment Status -->
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-credit-card text-success"></i>
                <strong>Update Payment Status</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Payment Status</label>
                    <select id="paymentStatusSelect" class="form-select form-select-sm">
                        <?php foreach (['pending','paid','failed','refunded'] as $p): ?>
                            <option value="<?= $p ?>" <?= $order['payment_status'] === $p ? 'selected' : '' ?>>
                                <?= ucfirst($p) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">
                        Transaction ID <span class="text-muted fw-normal">(optional)</span>
                    </label>
                    <input id="txnId" type="text" class="form-control form-control-sm"
                           placeholder="e.g. pay_xxx..."
                           value="<?= htmlspecialchars($order['transaction_id'] ?? '') ?>">
                </div>
                <button onclick="updatePaymentStatus()" class="btn btn-success btn-sm w-100">
                    <i class="fas fa-save me-1"></i> Update Payment Status
                </button>
                <div id="paymentMsg" class="mt-2 d-none"></div>
            </div>
        </div>

    </div><!-- /right -->
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
const ORDER_ID = <?= (int)$order['id'] ?>;
const BASE     = '<?= BASE_URL ?>';

const orderColors = {
    pending:'warning', confirmed:'primary', processing:'info',
    shipped:'secondary', delivered:'success', cancelled:'danger', returned:'dark'
};
const paymentColors = {
    pending:'warning', paid:'success', failed:'danger', refunded:'info'
};

function showMsg(elId, success, text) {
    const el     = document.getElementById(elId);
    el.className = 'mt-2 alert ' + (success ? 'alert-success' : 'alert-danger');
    el.textContent = text;
    if (success) setTimeout(() => el.className = 'mt-2 d-none', 3000);
}

function updateOrderStatus() {
    const status = document.getElementById('orderStatusSelect').value;
    const note   = document.getElementById('adminNote').value;
    const fd     = new FormData();
    fd.append('order_status', status);
    fd.append('admin_notes',  note);

    document.getElementById('orderMsg').className   = 'mt-2 alert alert-secondary';
    document.getElementById('orderMsg').textContent = 'Updating...';

    fetch(`${BASE}/admin/orders/${ORDER_ID}/status`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('orderMsg', res.success, res.message);
            if (res.success) {
                const badge = document.getElementById('order-status-badge');
                badge.className   = 'badge bg-' + (orderColors[res.new_status] || 'secondary');
                badge.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('orderMsg', false, 'Network error.'));
}

function updatePaymentStatus() {
    const status = document.getElementById('paymentStatusSelect').value;
    const txnId  = document.getElementById('txnId').value;
    const fd     = new FormData();
    fd.append('payment_status', status);
    fd.append('transaction_id', txnId);

    document.getElementById('paymentMsg').className   = 'mt-2 alert alert-secondary';
    document.getElementById('paymentMsg').textContent = 'Updating...';

    fetch(`${BASE}/admin/orders/${ORDER_ID}/payment`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('paymentMsg', res.success, res.message);
            if (res.success) {
                const badge = document.getElementById('payment-status-badge');
                badge.className   = 'badge bg-' + (paymentColors[res.new_status] || 'secondary');
                badge.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('paymentMsg', false, 'Network error.'));
}
</script>