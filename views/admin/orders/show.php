<?php
ob_start();
$pageTitle   = 'Order #' . htmlspecialchars($order['order_number']);
$breadcrumbs = [
    ['title' => 'Orders', 'url' => BASE_URL . '/admin/orders'],
    ['title' => 'Order #' . htmlspecialchars($order['order_number']), 'url' => '']
];

$orderColors = [
    'pending'    => 'warning',  'confirmed'  => 'primary',
    'processing' => 'info',     'awaiting_balance_payment' => 'warning',
    'shipped'    => 'secondary',
    'delivered'  => 'success',  'cancelled'  => 'danger',
    'returned'   => 'dark',
];
$payColors = [
    'pending' => 'warning', 'paid'     => 'success',
    'failed'  => 'danger',  'refunded' => 'info',
];
$itemStatusColors = [
    'pending'            => 'secondary', 'confirmed'          => 'info',
    'production_started' => 'warning',   'quality_check'      => 'warning',
    'packed'             => 'primary',   'shipped'            => 'info',
    'delivered'          => 'success',   'cancelled'          => 'danger',
    'returned'           => 'dark',
];

$oc = $orderColors[$order['order_status']] ?? 'secondary';
$pc = $payColors[$order['payment_status']]  ?? 'secondary';

$returnStatusLabels = [
    'none'                    => 'None',
    'return_requested'        => 'Return Requested',
    'return_under_review'     => 'Return Under Review',
    'return_approved'         => 'Return Approved',
    'return_rejected'         => 'Return Rejected',
    'return_pickup_scheduled' => 'Pickup Scheduled',
    'return_pickup_failed'    => 'Pickup Failed',
    'return_picked_up'        => 'Picked Up',
    'return_in_transit'       => 'Return In Transit',
    'return_received'         => 'Return Received',
    'qc_in_progress'          => 'QC In Progress',
    'qc_passed'               => 'QC Passed',
    'qc_failed'               => 'QC Failed',
    'refund_initiated'        => 'Refund Initiated',
    'refund_completed'        => 'Refund Completed',
];
$returnStatusColors = [
    'return_requested'        => 'warning',
    'return_under_review'     => 'info',
    'return_approved'         => 'primary',
    'return_rejected'         => 'danger',
    'return_pickup_scheduled' => 'info',
    'return_pickup_failed'    => 'danger',
    'return_picked_up'        => 'info',
    'return_in_transit'       => 'info',
    'return_received'         => 'primary',
    'qc_in_progress'          => 'warning',
    'qc_passed'               => 'success',
    'qc_failed'               => 'danger',
    'refund_initiated'        => 'info',
    'refund_completed'        => 'success',
];

$rs            = $order['return_status'] ?? 'none';
$return_detail = $return_detail ?? null;

$shipment        = $shipment        ?? null;
$estimatedWeight = $estimatedWeight ?? 0.5;
$toPin           = $order['pincode'] ?? '';

// ── Custom-order / balance-payment gating ──────────────────────────────────
// FIX: shipment must not be creatable for a custom order until the balance
// has actually been collected — otherwise a garment could ship before the
// customer has paid for it in full.
$isCustomOrder = !empty($order['is_custom_order']);
$balanceDue    = $isCustomOrder
                  && (float) ($order['balance_amount'] ?? 0) > 0
                  && empty($order['balance_collected_at']);

$canShip = !in_array($order['order_status'], ['cancelled', 'returned']) && !$balanceDue;

// Parse stored dimensions e.g. "25×20×5" → [25, 20, 5]
$storedDims = null;
if ($shipment && !empty($shipment['dimensions'])) {
    $parts = explode('×', $shipment['dimensions']);
    if (count($parts) === 3) {
        $storedDims = ['l' => $parts[0], 'w' => $parts[1], 'h' => $parts[2]];
    }
}

// ── Shipment action flags — all null-safe ─────────────────────────────────
$shipStatus      = $shipment ? ($shipment['status'] ?? '') : '';

$canSchedule     = $shipment
                   && !empty($shipment['eshipz_shipment_id'])
                   && !in_array($shipStatus, ['picked_up','in_transit','delivered','cancelled','RETURN_PICKUP_SCHEDULED'])
                   && $shipStatus !== 'pickup_scheduled';

$canCancel       = $shipment
                   && !empty($shipment['eshipz_shipment_id'])
                   && !in_array($shipStatus, ['delivered','cancelled','in_transit','RETURN_PICKUP_SCHEDULED']);

// Gate: DB stores lowercase 'return_approved'
$canReturnPickup = $shipment
                   && strtolower($rs) === 'return_approved'
                   && !empty($shipment['eshipz_shipment_id'])
                   && $shipStatus !== 'RETURN_PICKUP_SCHEDULED';

$tomorrow      = date('Y-m-d', strtotime('+1 day'));
$maxDate       = date('Y-m-d', strtotime('+30 days'));
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');
:root {
    --red:#eb2627; --red-dark:#c41f20; --black:#000; --white:#fff;
    --gray-50:#fafafa; --gray-100:#f3f3f3; --gray-200:#e8e8e8;
    --gray-400:#a0a0a0; --gray-600:#555; --radius:4px;
}
body,.card,.form-control,.form-select{font-family:'Barlow',sans-serif}
.page-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px}
.page-top h4{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1.5rem;letter-spacing:.04em;text-transform:uppercase;color:var(--black);margin:0 0 4px;display:flex;align-items:center;gap:10px}
.page-top h4::before{content:'';display:inline-block;width:4px;height:22px;background:var(--red);border-radius:2px;flex-shrink:0}
.page-top small{font-size:.8rem;color:var(--gray-400)}
.btn-back{background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);color:var(--black);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.8rem;letter-spacing:.06em;text-transform:uppercase;padding:8px 16px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:background .15s,color .15s}
.btn-back:hover{background:var(--black);color:var(--white)}
.card{border:1.5px solid var(--gray-200);border-radius:var(--radius);background:var(--white);overflow:hidden}
.card-header{background:var(--black);padding:12px 18px;border-bottom:none;display:flex;align-items:center;gap:8px}
.card-header strong{color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:.07em;text-transform:uppercase}
.card-header i{color:var(--red);font-size:.85rem}
.card-header .badge{margin-left:auto}
.card-body{padding:18px}
.table{font-size:.875rem;font-family:'Barlow',sans-serif;margin:0}
.table thead th{background:var(--gray-50);color:var(--black);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.72rem;letter-spacing:.07em;text-transform:uppercase;padding:10px 14px;border-bottom:2px solid var(--gray-200);border-top:none;white-space:nowrap}
.table tbody tr{border-bottom:1px solid var(--gray-200);transition:background .1s}
.table tbody tr:hover{background:#fff5f5}
.table tbody td{vertical-align:middle;border:none;border-bottom:1px solid var(--gray-200)}
.table tbody tr:last-child td{border-bottom:none}
.table tfoot tr{border-top:1.5px solid var(--gray-200)}
.table tfoot td{padding:9px 14px;border:none;border-top:1px solid var(--gray-200);font-size:.875rem}
.table-borderless td{border:none!important;padding:6px 0}
.table .table-primary{background:var(--black)!important}
.table .table-primary td{color:var(--white)!important;border-color:var(--black)!important}
.item-img{width:48px;height:48px;object-fit:cover;border-radius:var(--radius);border:1.5px solid var(--gray-200);display:block}
.item-img-placeholder{width:48px;height:48px;border-radius:var(--radius);border:1.5px solid var(--gray-200);background:var(--gray-100);display:flex;align-items:center;justify-content:center;color:var(--gray-400)}
.badge{border-radius:2px;font-family:'Barlow Condensed',sans-serif;font-weight:600;letter-spacing:.05em;font-size:.72rem;padding:3px 8px}
.badge.bg-warning{background:#d97706!important;color:#fff!important}
.badge.bg-primary{background:var(--red)!important;color:#fff!important}
.badge.bg-info{background:#0284c7!important;color:#fff!important}
.badge.bg-secondary{background:var(--gray-600)!important;color:#fff!important}
.badge.bg-success{background:#16a34a!important}
.badge.bg-danger{background:var(--red)!important}
.badge.bg-dark{background:var(--black)!important}
.badge.bg-light{background:var(--gray-100)!important;color:var(--black)!important;border:1px solid var(--gray-200)!important}
.text-primary{color:var(--red)!important}.text-success{color:#16a34a!important}
.text-info{color:#0284c7!important}.text-muted{color:var(--gray-400)!important}
.text-danger{color:var(--red)!important}.text-warning{color:#d97706!important}
.info-label{font-size:.72rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:var(--gray-600);white-space:nowrap;padding-right:12px!important}
address{font-size:.875rem;line-height:1.8;color:var(--black);margin:0}
.timeline-icon{width:36px;height:36px;border-radius:var(--radius);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.8rem}
.timeline-icon.bg-primary{background:var(--red)!important;color:#fff}
.timeline-icon.bg-info{background:#0284c7!important;color:#fff}
.timeline-icon.bg-success{background:#16a34a!important;color:#fff}
.timeline-icon.bg-danger{background:var(--red)!important;color:#fff}
.timeline-icon.bg-warning{background:#d97706!important;color:#fff}
.timeline-line{width:2px;height:24px;background:var(--gray-200);margin:4px auto}
.note-label{font-size:.72rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--gray-600);display:block;margin-bottom:4px}
.form-label{font-weight:600;font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;color:var(--black);margin-bottom:6px;display:block}
.form-control,.form-select{border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.875rem;color:var(--black);background:var(--white);padding:8px 12px;transition:border-color .15s;font-family:'Barlow',sans-serif}
.form-control-sm,.form-select-sm{padding:6px 10px;font-size:.82rem}
.form-control:focus,.form-select:focus{border-color:var(--red);outline:none;box-shadow:none;background:var(--white)}
.form-control::placeholder{color:var(--gray-400)}
.btn-update-order{background:var(--red);border:none;border-radius:var(--radius);color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.85rem;padding:9px 16px;width:100%;cursor:pointer;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:6px}
.btn-update-order:hover{background:var(--red-dark)}
.btn-update-payment{background:#16a34a;border:none;border-radius:var(--radius);color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.85rem;padding:9px 16px;width:100%;cursor:pointer;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:6px}
.btn-update-payment:hover{background:#15803d}
.msg-alert{border-radius:var(--radius);font-size:.82rem;padding:8px 12px;margin-top:10px}
.msg-alert.success{background:#f0fdf4;border:1.5px solid #16a34a;color:#15803d}
.msg-alert.danger{background:#fff5f5;border:1.5px solid var(--red);color:var(--red-dark)}
.msg-alert.loading{background:var(--gray-50);border:1.5px solid var(--gray-200);color:var(--gray-600)}
.shipment-created-box{background:#d1e7dd;border:1.5px solid #a3cfbb;border-radius:var(--radius);padding:14px 16px;margin-bottom:14px}
.shipment-created-box .awb-number{font-family:'Barlow Condensed',sans-serif;font-size:1.4rem;font-weight:700;color:#0f5132;letter-spacing:.06em;word-break:break-all}
.shipment-info-row{display:flex;justify-content:space-between;font-size:.82rem;padding:5px 0;border-bottom:1px solid var(--gray-100)}
.shipment-info-row:last-child{border-bottom:none}
.shipment-info-row .s-label{color:var(--gray-600);font-weight:500}
.shipment-info-row .s-value{font-weight:600;text-align:right}
.btn-ship-action{background:var(--red);border:none;border-radius:var(--radius);color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.85rem;padding:10px 16px;width:100%;cursor:pointer;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:6px}
.btn-ship-action:hover{background:var(--red-dark)}
.btn-ship-action:disabled{opacity:.6;cursor:not-allowed}
.btn-outline-action{background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);color:var(--black);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.06em;text-transform:uppercase;font-size:.78rem;padding:6px 12px;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:background .15s,color .15s}
.btn-outline-action:hover{background:var(--black);color:var(--white)}
.route-check-box{background:var(--gray-50);border:1.5px solid var(--gray-200);border-radius:var(--radius);padding:10px 12px;margin-bottom:12px;font-size:.82rem}
.pincode-result{font-size:.8rem;padding:6px 10px;border-radius:var(--radius);margin-top:8px;display:none}
.shipment-summary-box{background:var(--gray-50);border:1.5px solid var(--gray-200);border-radius:var(--radius);padding:12px 14px;margin-bottom:14px;font-size:.82rem;line-height:1.9;color:var(--gray-600)}
.shipment-summary-box strong{color:var(--black)}
.package-section{border:1.5px solid var(--gray-200);border-radius:var(--radius);padding:14px;margin-bottom:14px;background:var(--white)}
.package-section-title{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.78rem;letter-spacing:.07em;text-transform:uppercase;color:var(--black);margin-bottom:12px;display:flex;align-items:center;gap:6px}
.package-section-title i{color:var(--red)}
.dim-row{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.dim-input{border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.85rem;padding:6px 8px;width:68px;text-align:center;font-family:'Barlow',sans-serif;transition:border-color .15s}
.dim-input:focus{border-color:var(--red);outline:none}
.dim-sep{color:var(--gray-400);font-size:.85rem;font-weight:700;padding:0 2px}
.dim-label{font-size:.62rem;color:var(--gray-400);text-align:center;margin-top:2px;text-transform:uppercase;letter-spacing:.04em}
.weight-input{border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.875rem;padding:7px 10px;width:110px;font-family:'Barlow',sans-serif;transition:border-color .15s}
.weight-input:focus{border-color:var(--red);outline:none}
.vol-badge{display:inline-flex;align-items:center;gap:5px;font-size:.73rem;padding:4px 10px;border-radius:20px;margin-top:6px;background:var(--gray-100);color:var(--gray-600);font-weight:600}
.vol-badge.warn{background:#fef3c7;color:#92400e}
.vol-badge.ok{background:#d1fae5;color:#065f46}
.action-divider{margin-top:14px;padding-top:14px;border-top:1.5px solid var(--gray-200)}
.action-section-title{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--black);margin-bottom:8px;display:flex;align-items:center;gap:5px}

/* Custom order panel */
.custom-order-box{border-radius:var(--radius);padding:14px 16px;margin-bottom:14px;font-size:.85rem}
.custom-order-box.pending{background:#fffbeb;border:1.5px solid #fde68a;color:#92400e}
.custom-order-box.done{background:#d1e7dd;border:1.5px solid #a3cfbb;color:#0f5132}
.custom-order-box strong{display:block;margin-bottom:4px;font-size:.9rem}
.btn-link-plain{background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);color:var(--black);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.06em;text-transform:uppercase;font-size:.78rem;padding:7px 14px;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:background .15s,color .15s;text-decoration:none;}
.btn-link-plain:hover{background:var(--black);color:#fff}
.payment-link-copy{display:flex;gap:6px;margin-top:8px;}
.payment-link-copy input{flex:1;font-size:.78rem;padding:6px 8px;border:1.5px solid var(--gray-200);border-radius:var(--radius);background:#fff;}
.payment-link-copy button{padding:6px 12px;border-radius:var(--radius);border:1.5px solid var(--black);background:#fff;cursor:pointer;font-size:.78rem;}
</style>

<!-- Page Header -->
<div class="page-top">
    <div>
        <h4>Order #<?= htmlspecialchars($order['order_number']) ?></h4>
        <small><i class="fas fa-clock me-1"></i>Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></small>
    </div>
    <a href="<?= BASE_URL ?>/admin/orders" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="msg-alert success mb-3" style="margin-top:0;"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="msg-alert danger mb-3" style="margin-top:0;"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="row g-4">

    <!-- ── LEFT COLUMN ── -->
    <div class="col-12 col-xl-8">

        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-shopping-bag"></i>
                <strong>Order Items</strong>
                <span class="badge bg-secondary ms-auto"><?= count($items) ?> item<?= count($items) != 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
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
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($item['product_image']) ?>" class="item-img">
                                    <?php else: ?>
                                        <div class="item-img-placeholder"><i class="fas fa-tshirt"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></div>
                                    <?php if (!empty($item['designer_name'])): ?>
                                        <small class="text-muted"><i class="fas fa-palette me-1"></i><?= htmlspecialchars($item['designer_name']) ?></small>
                                    <?php endif; ?>
                                    <?php if (!empty($item['tracking_number'])): ?>
                                        <div class="mt-1"><small class="text-info"><i class="fas fa-truck me-1"></i><?= htmlspecialchars($item['courier_name'] ?? '') ?> · <?= htmlspecialchars($item['tracking_number']) ?></small></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($item['size_name'])): ?>
                                        <span class="badge bg-light d-block mb-1"><?= htmlspecialchars($item['size_name']) ?></span>
                                    <?php endif; ?>
                                    <span class="fw-bold">× <?= (int)$item['quantity'] ?></span>
                                </td>
                                <td class="text-end">
                                    ₹<?= number_format($item['unit_price'] ?? $item['base_price'] ?? 0, 2) ?>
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
                                    <strong>₹<?= number_format(($item['final_price'] ?? $item['unit_price'] ?? 0) * (int)$item['quantity'], 2) ?></strong>
                                    <?php if (!empty($item['commission_percentage'])): ?>
                                        <br><small class="text-muted" title="Designer payout">Designer: ₹<?= number_format($item['designer_payout'] ?? 0, 2) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $isCls ?>"><?= ucwords(str_replace('_', ' ', $item['item_status'] ?? 'pending')) ?></span>
                                    <?php if (!empty($item['expected_delivery'])): ?>
                                        <br><small class="text-muted" style="font-size:.65rem;">ETA: <?= date('d M', strtotime($item['expected_delivery'])) ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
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
                            <?php if (($order['online_payment_discount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 text-success fw-semibold">Online Discount</td>
                                <td class="text-end pe-3 text-success" colspan="2">-₹<?= number_format($order['online_payment_discount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">Shipping</td>
                                <td class="text-end pe-3" colspan="2">
                                    <?= ($order['shipping_charge'] ?? 0) > 0 ? '₹' . number_format($order['shipping_charge'], 2) : '<span class="text-success">Free</span>' ?>
                                </td>
                            </tr>
                            <?php if (($order['donation_amount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold"><i class="fas fa-heart text-danger me-1"></i>Designer Tip</td>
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

        <!-- Designer Fulfillment Summary -->
        <?php
        $byDesigner = [];
        foreach ($items as $item) {
            $dId = $item['designer_id'] ?? 0;
            if (!isset($byDesigner[$dId])) {
                $byDesigner[$dId] = ['name' => $item['designer_name'] ?? ('Designer #' . $dId), 'items' => [], 'payout' => 0];
            }
            $byDesigner[$dId]['items'][]  = $item;
            $byDesigner[$dId]['payout'] += ($item['designer_payout'] ?? 0);
        }
        if (count($byDesigner) > 0 && !array_key_exists(0, $byDesigner)):
        ?>
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-palette"></i><strong>Designer Fulfillment Summary</strong></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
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
                                <span class="badge bg-<?= $diCls ?> me-1"><?= ucwords(str_replace('_', ' ', $di['item_status'] ?? 'pending')) ?></span>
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
                    <div class="card-header"><i class="fas fa-user"></i><strong>Customer Information</strong></div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td class="info-label">Name</td><td><strong><?= htmlspecialchars($order['full_name']) ?></strong></td></tr>
                            <tr><td class="info-label">Email</td><td><?= htmlspecialchars($order['email'] ?? '') ?></td></tr>
                            <tr><td class="info-label">Phone</td><td><?= htmlspecialchars($order['phone'] ?? '') ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-map-marker-alt"></i><strong>Shipping Address</strong></div>
                    <div class="card-body">
                        <address>
                            <?= htmlspecialchars($order['address_line1']) ?>
                            <?php if (!empty($order['address_line2'])): ?><br><?= htmlspecialchars($order['address_line2']) ?><?php endif; ?>
                            <br><?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> – <?= htmlspecialchars($order['pincode']) ?>
                            <br><?= htmlspecialchars($order['country'] ?? 'India') ?>
                        </address>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Timeline -->
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-history"></i><strong>Order Timeline</strong></div>
            <div class="card-body">
                <?php
                $timeline = [
                    ['label' => 'Order Placed',    'time' => $order['created_at'],          'icon' => 'fa-shopping-cart', 'color' => 'primary'],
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
                        <div class="timeline-icon bg-<?= $tl['color'] ?>"><i class="fas <?= $tl['icon'] ?>"></i></div>
                        <?php if ($idx < $count - 1): ?><div class="timeline-line"></div><?php endif; ?>
                    </div>
                    <div class="pt-1">
                        <div class="fw-semibold" style="font-size:.875rem;"><?= $tl['label'] ?></div>
                        <?php if (!empty($tl['time'])): ?>
                            <div class="text-muted" style="font-size:.75rem;"><?= date('d M Y, h:i A', strtotime($tl['time'])) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Notes -->
        <?php if (!empty($order['order_notes']) || !empty($order['admin_notes']) || !empty($order['cancellation_reason'])): ?>
        <div class="card">
            <div class="card-header"><i class="fas fa-sticky-note"></i><strong>Notes</strong></div>
            <div class="card-body">
                <?php if (!empty($order['order_notes'])): ?>
                <div class="mb-3"><span class="note-label">Customer Note</span><p class="mb-0" style="font-size:.875rem;"><?= nl2br(htmlspecialchars($order['order_notes'])) ?></p></div>
                <?php endif; ?>
                <?php if (!empty($order['admin_notes'])): ?>
                <div class="mb-3"><span class="note-label">Admin Note</span><p class="mb-0" style="font-size:.875rem;"><?= nl2br(htmlspecialchars($order['admin_notes'])) ?></p></div>
                <?php endif; ?>
                <?php if (!empty($order['cancellation_reason'])): ?>
                <div><span class="note-label" style="color:var(--red);">Cancellation Reason</span><p class="mb-0" style="font-size:.875rem;"><?= nl2br(htmlspecialchars($order['cancellation_reason'])) ?></p></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>



        <div class="row">
                    <!-- Update Order Status -->
        <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-edit"></i><strong>Update Order Status</strong></div>
            <div class="card-body">
                <?php if ($isCustomOrder): ?>
                <div style="font-size:.72rem;color:#92400e;background:#fffbeb;border:1px solid #fde68a;border-radius:4px;padding:6px 10px;margin-bottom:12px;">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    This is a custom order — use the <strong>Production &amp; Balance Payment</strong> panel on the right for
                    advance/production/balance steps instead of setting status here directly. Changing it manually here does
                    <strong>not</strong> mark payments received or send payment links.
                </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select id="orderStatusSelect" class="form-select form-select-sm">
                        <?php foreach (['pending','confirmed','processing','awaiting_balance_payment','shipped','delivered','cancelled','returned'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['order_status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Note <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                    <textarea id="adminNote" class="form-control form-control-sm" rows="3" placeholder="Add a note..."><?= htmlspecialchars($order['admin_notes'] ?? '') ?></textarea>
                </div>
                <button onclick="updateOrderStatus()" class="btn-update-order">
                    <i class="fas fa-save"></i> Update Order Status
                </button>
                <div id="orderMsg" class="d-none"></div>
            </div>
        </div>
        </div>

        <!-- Update Payment Status -->
         <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-credit-card"></i><strong>Update Payment Status</strong></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Payment Status</label>
                    <select id="paymentStatusSelect" class="form-select form-select-sm">
                        <?php foreach (['pending','paid','failed','refunded'] as $p): ?>
                            <option value="<?= $p ?>" <?= $order['payment_status'] === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Transaction ID <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                    <input id="txnId" type="text" class="form-control form-control-sm" placeholder="e.g. pay_xxx..."
                           value="<?= htmlspecialchars($order['transaction_id'] ?? '') ?>">
                </div>
                <button onclick="updatePaymentStatus()" class="btn-update-payment">
                    <i class="fas fa-save"></i> Update Payment Status
                </button>
                <div id="paymentMsg" class="d-none"></div>
            </div>
        </div>
        </div>

        <!-- Return Management -->
        <?php if ($rs !== 'none'): ?>
        <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-undo"></i>
                <strong>Return Management</strong>
                <span class="badge bg-<?= $returnStatusColors[$rs] ?? 'secondary' ?> ms-auto" id="return-status-header-badge">
                    <?= $returnStatusLabels[$rs] ?? $rs ?>
                </span>
            </div>
            <div class="card-body">

                <?php if (!empty($order['returned_at'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Requested On</span>
                    <span class="s-value"><?= date('d M Y, h:i A', strtotime($order['returned_at'])) ?></span>
                </div>
                <?php endif; ?>

                <?php if (!empty($order['return_reason'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Reason</span>
                    <span class="s-value" style="max-width:60%;"><?= htmlspecialchars($order['return_reason']) ?></span>
                </div>
                <?php endif; ?>

                <?php if (!empty($return_detail)): ?>
                    <?php if (($order['payment_method'] ?? '') === 'cod'): ?>
                    <div style="margin-top:12px;padding:10px 12px;background:var(--gray-50);border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.82rem;">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px;color:var(--gray-600);">COD Refund Details</div>
                        <?php if (($return_detail['refund_method'] ?? '') === 'upi'): ?>
                            <div><strong>UPI:</strong> <?= htmlspecialchars($return_detail['upi_id'] ?? '') ?></div>
                        <?php else: ?>
                            <div><strong>Holder:</strong> <?= htmlspecialchars($return_detail['account_holder_name'] ?? '') ?></div>
                            <div><strong>Account:</strong> <?= htmlspecialchars($return_detail['account_number'] ?? '') ?></div>
                            <div><strong>IFSC:</strong> <?= htmlspecialchars($return_detail['ifsc_code'] ?? '') ?></div>
                            <div><strong>Bank:</strong> <?= htmlspecialchars($return_detail['bank_name'] ?? '') ?></div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-muted" style="font-size:.82rem;margin-top:8px;">Online order — refund to original payment method.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <hr style="border-color:var(--gray-200);margin:14px 0;">

                <div class="mb-3">
                    <label class="form-label">Return Status</label>
                    <select id="returnStatusSelect" class="form-select form-select-sm">
                        <?php
                        $returnOptions = [
                            'return_requested','return_under_review','return_approved','return_rejected',
                            'return_pickup_scheduled','return_pickup_failed','return_picked_up',
                            'return_in_transit','return_received',
                            'qc_in_progress','qc_passed','qc_failed',
                            'refund_initiated','refund_completed',
                        ];
                        foreach ($returnOptions as $s):
                        ?>
                        <option value="<?= $s ?>" <?= $rs === $s ? 'selected' : '' ?>>
                            <?= $returnStatusLabels[$s] ?? $s ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Note <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                    <textarea id="returnAdminNote" class="form-control form-control-sm" rows="2" placeholder="Note for this status change..."></textarea>
                </div>
                <button type="button" onclick="updateReturnStatus()" class="btn-update-order">
                    <i class="fas fa-save"></i> Update Return Status
                </button>
                <div id="returnMsg" class="d-none"></div>
            </div>
        </div>
        </div>
        <?php endif; ?>
        </div>





    </div><!-- /col-xl-8 -->

    <!-- ── RIGHT COLUMN ── -->
    <div class="col-12 col-xl-4">

        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-receipt"></i><strong>Order Summary</strong></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="info-label">Order Status</td>
                        <td class="text-end"><span class="badge bg-<?= $oc ?>" id="order-status-badge"><?= ucfirst(str_replace('_',' ',$order['order_status'])) ?></span></td>
                    </tr>
                    <?php if ($rs !== 'none'): ?>
                    <tr>
                        <td class="info-label">Return Status</td>
                        <td class="text-end">
                            <span class="badge bg-<?= $returnStatusColors[$rs] ?? 'secondary' ?>" id="return-status-badge">
                                <?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="info-label">Payment Status</td>
                        <td class="text-end"><span class="badge bg-<?= $pc ?>" id="payment-status-badge"><?= ucfirst($order['payment_status']) ?></span></td>
                    </tr>
                    <tr>
                        <td class="info-label">Payment Method</td>
                        <td class="text-end"><strong><?= strtoupper($order['payment_method']) ?></strong></td>
                    </tr>
                    <?php if (!empty($order['awb_number'])): ?>
                    <tr>
                        <td class="info-label">AWB / Tracking</td>
                        <td class="text-end" style="color:var(--red);font-weight:700;font-size:.85rem;"><?= htmlspecialchars($order['awb_number']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($order['transaction_id'])): ?>
                    <tr><td class="info-label">Transaction ID</td><td class="text-end" style="font-size:.75rem;"><?= htmlspecialchars($order['transaction_id']) ?></td></tr>
                    <?php endif; ?>
                    <?php if (!empty($order['razorpay_order_id'])): ?>
                    <tr><td class="info-label">Razorpay ID</td><td class="text-end" style="font-size:.75rem;"><?= htmlspecialchars($order['razorpay_order_id']) ?></td></tr>
                    <?php endif; ?>
                    <tr style="border-top:1.5px solid var(--gray-200);">
                        <td class="fw-bold">Total</td>
                        <td class="text-end fw-bold" style="font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;">₹<?= number_format($order['total_amount'], 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════════════
             CUSTOM ORDER — Production & Balance Payment
        ══════════════════════════════════════════════════════════════ -->
        <?php if ($isCustomOrder): ?>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-cut"></i>
                <strong>Production &amp; Balance Payment</strong>
            </div>
            <div class="card-body">
                <div class="shipment-info-row">
                    <span class="s-label">Advance Amount</span>
                    <span class="s-value"><?= $order['payment_status'] === 'paid' ? '✓ ' : '' ?>₹<?= number_format($order['advance_amount'], 2) ?></span>
                </div>
                <div class="shipment-info-row">
                    <span class="s-label">Balance Amount</span>
                    <span class="s-value"><?= !empty($order['balance_collected_at']) ? '✓ ' : '' ?>₹<?= number_format($order['balance_amount'], 2) ?></span>
                </div>

                <?php if ($order['payment_status'] !== 'paid'): ?>
                    <!-- Advance not yet received — nothing to do here yet -->
                    <div class="custom-order-box pending" style="margin-top:12px;">
                        <strong>⏳ Awaiting Advance Payment</strong>
                        Production can't start until the advance is received.
                    </div>

                    <?php if (!empty($order['razorpay_payment_link_url'])): ?>
                        <div class="payment-link-copy">
                            <input type="text" readonly value="<?= htmlspecialchars($order['razorpay_payment_link_url']) ?>" id="advanceLinkInput">
                            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('advanceLinkInput').value); this.textContent='Copied!'">Copy</button>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 mt-2 flex-wrap">
                        <form action="<?= BASE_URL ?>/admin/orders/resend-payment-link/<?= $order['id'] ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <button type="submit" class="btn-link-plain"><i class="fas fa-paper-plane"></i> Resend / Regenerate Advance Link</button>
                        </form>
                        <form action="<?= BASE_URL ?>/admin/orders/mark-advance-paid/<?= $order['id'] ?>" method="POST"
                              onsubmit="return confirm('Confirm the advance payment has actually been received (checked in your Razorpay dashboard)? This bypasses the automatic webhook.')">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <button type="submit" class="btn-link-plain"><i class="fas fa-check-circle"></i> Mark Advance Received Manually</button>
                        </form>
                    </div>
                    <div style="font-size:.7rem;color:var(--gray-400);margin-top:6px;">
                        <i class="fas fa-info-circle me-1"></i>
                        This normally happens automatically via the Razorpay webhook when the customer pays. Only use "Mark Advance Received Manually" if you've confirmed the payment yourself and the status hasn't updated.
                    </div>

                <?php elseif (empty($order['production_completed_at'])): ?>
                    <!-- Advance received, production in progress -->
                    <div class="custom-order-box done" style="margin-top:12px;">
                        <strong>✓ Advance Received — In Production</strong>
                    </div>
                    <form action="<?= BASE_URL ?>/admin/orders/complete-production/<?= $order['id'] ?>" method="POST"
                          onsubmit="return confirm('Mark production complete and send the balance payment link to the customer?')">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <button type="submit" class="btn-update-order">
                            <i class="fas fa-check-circle"></i> Mark Production Complete &amp; Send Balance Link
                        </button>
                    </form>

                <?php elseif (empty($order['balance_collected_at']) && (float) $order['balance_amount'] > 0): ?>
                    <!-- Production done, balance outstanding -->
                    <div class="custom-order-box pending" style="margin-top:12px;">
                        <strong>⏳ Awaiting Balance Payment</strong>
                        Production completed on <?= date('d M Y', strtotime($order['production_completed_at'])) ?>.
                        Shipment is locked until the balance is collected.
                    </div>

                    <?php if (!empty($order['razorpay_payment_link_url'])): ?>
                        <div class="payment-link-copy">
                            <input type="text" readonly value="<?= htmlspecialchars($order['razorpay_payment_link_url']) ?>" id="balanceLinkInput">
                            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('balanceLinkInput').value); this.textContent='Copied!'">Copy</button>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 mt-2 flex-wrap">
                        <form action="<?= BASE_URL ?>/admin/orders/resend-balance-link/<?= $order['id'] ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <button type="submit" class="btn-link-plain"><i class="fas fa-paper-plane"></i> Resend Link</button>
                        </form>
                        <form action="<?= BASE_URL ?>/admin/orders/mark-balance-collected/<?= $order['id'] ?>" method="POST"
                              onsubmit="return confirm('Mark the balance as collected (e.g. via COD)?')">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <button type="submit" class="btn-link-plain"><i class="fas fa-hand-holding-usd"></i> Mark Collected Manually</button>
                        </form>
                    </div>

                <?php else: ?>
                    <!-- Fully paid -->
                    <div class="custom-order-box done" style="margin-top:12px;">
                        <strong>✓ Fully Paid</strong>
                        Ready for shipment.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ══════════════════════════════════════════════════════════════
             SHIPMENT PANEL — everything shipment-related lives inside here
        ══════════════════════════════════════════════════════════════ -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-truck"></i>
                <strong>Shipment (BlueDart)</strong>
                <?php if ($shipment): ?>
                    <span class="badge bg-success ms-auto">Created</span>
                <?php elseif ($canShip): ?>
                    <span class="badge bg-warning ms-auto">Pending</span>
                <?php else: ?>
                    <span class="badge bg-dark ms-auto">N/A</span>
                <?php endif; ?>
            </div>
            <div class="card-body">

                <?php if ($shipment): ?>
                <!-- ═══════════════════════════════════════
                     SHIPMENT EXISTS
                ═══════════════════════════════════════ -->

                <!-- AWB box -->
                <div class="shipment-created-box">
                    <div style="font-size:.72rem;color:#0f5132;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">
                        <i class="fas fa-check-circle me-1"></i> AWB / Tracking Number
                    </div>
                    <div class="awb-number"><?= htmlspecialchars($shipment['awb_number'] ?? 'N/A') ?></div>
                </div>

                <!-- Info rows -->
                <div class="shipment-info-row">
                    <span class="s-label">Carrier</span>
                    <span class="s-value">BlueDart</span>
                </div>
                <div class="shipment-info-row">
                    <span class="s-label">Service</span>
                    <span class="s-value"><?= htmlspecialchars($shipment['service_type'] ?? '—') ?></span>
                </div>
                <div class="shipment-info-row">
                    <span class="s-label">COD</span>
                    <span class="s-value"><?= $shipment['is_cod'] ? '<span style="color:#d97706;font-weight:700;">Yes</span>' : 'No' ?></span>
                </div>
                <div class="shipment-info-row">
                    <span class="s-label">Weight</span>
                    <span class="s-value"><?= number_format($shipment['weight_kg'], 3) ?> KG</span>
                </div>
                <?php if (!empty($shipment['dimensions'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Box Dimensions</span>
                    <span class="s-value">
                        <?= htmlspecialchars($shipment['dimensions']) ?> cm
                        <?php if ($storedDims): $vol = round(($storedDims['l'] * $storedDims['w'] * $storedDims['h']) / 5000, 3); ?>
                        <br><small style="color:var(--gray-400);font-size:.72rem;">Vol: <?= $vol ?> KG</small>
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>
                <div class="shipment-info-row">
                    <span class="s-label">Pickup From</span>
                    <span class="s-value">Muzaffarpur, 842002</span>
                </div>
                <div class="shipment-info-row">
                    <span class="s-label">Deliver To</span>
                    <span class="s-value"><?= htmlspecialchars($shipment['ship_to_city'] . ', ' . $shipment['ship_to_pincode']) ?></span>
                </div>
                <div class="shipment-info-row">
                    <span class="s-label">Status</span>
                    <span class="s-value">
                        <span class="badge bg-<?= $shipStatus === 'delivered' ? 'success' : ($shipStatus === 'cancelled' ? 'danger' : 'info') ?>">
                            <?= ucfirst($shipStatus) ?>
                        </span>
                    </span>
                </div>
                <?php if (!empty($shipment['pickup_scheduled_at'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Pickup Scheduled</span>
                    <span class="s-value" style="color:#16a34a;"><?= date('d M Y, h:i A', strtotime($shipment['pickup_scheduled_at'])) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($shipment['return_pickup_at'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Return Pickup At</span>
                    <span class="s-value" style="color:#0284c7;"><?= date('d M Y, h:i A', strtotime($shipment['return_pickup_at'])) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($shipment['return_awb_number'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Return AWB</span>
                    <span class="s-value" style="color:#0284c7;font-weight:700;"><?= htmlspecialchars($shipment['return_awb_number']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($shipment['return_eshipz_id'])): ?>
                <div class="shipment-info-row">
                    <span class="s-label">Return Shipment ID</span>
                    <span class="s-value" style="font-size:.75rem;"><?= htmlspecialchars($shipment['return_eshipz_id']) ?></span>
                </div>
                <?php endif; ?>
                <div class="shipment-info-row">
                    <span class="s-label">Created</span>
                    <span class="s-value"><?= date('d M Y, h:i A', strtotime($shipment['created_at'])) ?></span>
                </div>

                <!-- Print / Track buttons -->
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <?php if (!empty($shipment['label_url'])): ?>
                    <a href="<?= htmlspecialchars($shipment['label_url']) ?>" target="_blank" class="btn-outline-action">
                        <i class="fas fa-print"></i> Print Label
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($shipment['tracking_url'])): ?>
                    <a href="<?= htmlspecialchars($shipment['tracking_url']) ?>" target="_blank" class="btn-outline-action">
                        <i class="fas fa-map-marker-alt"></i> Track
                    </a>
                    <?php endif; ?>
                </div>

                <!-- ══ SCHEDULE PICKUP ══════════════════════════════════ -->
                <?php if ($canSchedule): ?>
                <div class="action-divider">
                    <div class="action-section-title">
                        <i class="fas fa-calendar-check" style="color:var(--red);"></i> Schedule Pickup
                    </div>
                    <form action="<?= BASE_URL ?>/admin/shipments/schedule-pickup/<?= $shipment['id'] ?>" method="POST" id="pickupForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
                            <div>
                                <label style="font-size:.68rem;color:var(--gray-600);font-weight:600;text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:3px;">Date</label>
                                <input type="date" name="pickup_date" id="pickupDate"
                                       min="<?= $tomorrow ?>" max="<?= $maxDate ?>" value="<?= $tomorrow ?>"
                                       style="border:1.5px solid var(--gray-200);border-radius:4px;padding:6px 10px;font-size:.82rem;font-family:'Barlow',sans-serif;color:var(--black);cursor:pointer;"
                                       required>
                            </div>
                            <div>
                                <label style="font-size:.68rem;color:var(--gray-600);font-weight:600;text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:3px;">Time</label>
                                <select name="pickup_time" id="pickupTime"
                                        style="border:1.5px solid var(--gray-200);border-radius:4px;padding:6px 10px;font-size:.82rem;font-family:'Barlow',sans-serif;color:var(--black);">
                                    <option value="09:00">09:00 AM</option>
                                    <option value="10:00" selected>10:00 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="12:00">12:00 PM</option>
                                    <option value="13:00">01:00 PM</option>
                                    <option value="14:00">02:00 PM</option>
                                    <option value="15:00">03:00 PM</option>
                                    <option value="16:00">04:00 PM</option>
                                    <option value="17:00">05:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <div style="font-size:.7rem;color:var(--gray-400);margin-bottom:8px;">
                            <i class="fas fa-map-pin me-1"></i> Pickup from: AltMod Fashion, Muzaffarpur (842002)
                        </div>
                        <button type="submit" id="btnSchedulePickup"
                                style="background:var(--black);border:none;border-radius:4px;color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.07em;text-transform:uppercase;font-size:.82rem;padding:8px 16px;cursor:pointer;display:flex;align-items:center;gap:6px;transition:background .15s;"
                                onmouseover="this.style.background='#333';" onmouseout="this.style.background='#000';">
                            <i class="fas fa-truck-loading"></i> Schedule Pickup
                        </button>
                    </form>
                </div>
                <?php elseif ($shipStatus === 'pickup_scheduled'): ?>
                <div class="action-divider">
                    <div style="background:#d1e7dd;border:1.5px solid #a3cfbb;border-radius:4px;padding:8px 12px;font-size:.82rem;color:#0f5132;font-weight:600;">
                        <i class="fas fa-calendar-check me-1"></i> Pickup has been scheduled
                    </div>
                </div>
                <?php endif; ?>

                <!-- ══ CANCEL SHIPMENT ══════════════════════════════════ -->
                <?php if ($canCancel): ?>
                <div class="action-divider">
                    <form action="<?= BASE_URL ?>/admin/shipments/cancel/<?= $shipment['id'] ?>" method="POST" id="cancelShipmentForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <button type="submit" id="btnCancelShipment"
                                style="background:transparent;border:1.5px solid var(--red);border-radius:4px;color:var(--red);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.07em;text-transform:uppercase;font-size:.78rem;padding:6px 14px;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:background .15s,color .15s;"
                                onmouseover="this.style.background='#eb2627';this.style.color='#fff';"
                                onmouseout="this.style.background='transparent';this.style.color='#eb2627';">
                            <i class="fas fa-times-circle"></i> Cancel Shipment
                        </button>
                        <div style="font-size:.68rem;color:var(--gray-400);margin-top:4px;">
                            Cancels on eShipz and reverts order to Confirmed.
                        </div>
                    </form>
                </div>
                <?php elseif ($shipStatus === 'cancelled'): ?>
                <div class="action-divider">
                    <div style="background:#f8d7da;border:1.5px solid #f5c2c7;border-radius:4px;padding:8px 12px;font-size:.82rem;color:#842029;font-weight:600;">
                        <i class="fas fa-times-circle me-1"></i> Shipment cancelled
                    </div>
                </div>
                <?php endif; ?>

                <!-- ══ RETURN PICKUP WITH QC ════════════════════════════
                     Only visible when order.return_status = 'return_approved'
                ══════════════════════════════════════════════════════ -->
                <?php if ($canReturnPickup): ?>
                <div class="action-divider">
                    <div class="action-section-title">
                        <i class="fas fa-undo" style="color:var(--red);"></i> Schedule Return Pickup with QC
                    </div>
                    <div style="font-size:.72rem;color:#0284c7;background:#e0f2fe;border:1px solid #bae6fd;border-radius:4px;padding:5px 10px;margin-bottom:10px;">
                        <i class="fas fa-info-circle me-1"></i>
                        Return approved — BlueDart will collect from customer <strong>with QC at doorstep</strong>.
                    </div>
                    <form action="<?= BASE_URL ?>/admin/shipments/schedule-return-pickup/<?= $shipment['id'] ?>" method="POST" id="returnPickupForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
                            <div>
                                <label style="font-size:.68rem;color:var(--gray-600);font-weight:600;text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:3px;">Date</label>
                                <input type="date" name="return_pickup_date" id="returnPickupDate"
                                       min="<?= $tomorrow ?>" max="<?= $maxDate ?>" value="<?= $tomorrow ?>"
                                       style="border:1.5px solid var(--gray-200);border-radius:4px;padding:6px 10px;font-size:.82rem;font-family:'Barlow',sans-serif;color:var(--black);cursor:pointer;"
                                       required>
                            </div>
                            <div>
                                <label style="font-size:.68rem;color:var(--gray-600);font-weight:600;text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:3px;">Time</label>
                                <select name="return_pickup_time" id="returnPickupTime"
                                        style="border:1.5px solid var(--gray-200);border-radius:4px;padding:6px 10px;font-size:.82rem;font-family:'Barlow',sans-serif;color:var(--black);">
                                    <option value="09:00">09:00 AM</option>
                                    <option value="10:00" selected>10:00 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="12:00">12:00 PM</option>
                                    <option value="13:00">01:00 PM</option>
                                    <option value="14:00">02:00 PM</option>
                                    <option value="15:00">03:00 PM</option>
                                    <option value="16:00">04:00 PM</option>
                                    <option value="17:00">05:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <!-- Customer address for pickup -->
                        <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:4px;padding:8px 10px;font-size:.75rem;color:var(--gray-600);margin-bottom:8px;line-height:1.7;">
                            <strong style="color:var(--black);">Pickup from customer:</strong><br>
                            <?= htmlspecialchars($shipment['ship_to_name']) ?><br>
                            <?= htmlspecialchars($shipment['ship_to_address']) ?>,
                            <?= htmlspecialchars($shipment['ship_to_city']) ?> – <?= htmlspecialchars($shipment['ship_to_pincode']) ?><br>
                            <i class="fas fa-phone me-1"></i><?= htmlspecialchars($shipment['ship_to_phone']) ?>
                        </div>
                        <button type="submit" id="btnReturnPickup"
                                style="background:#0284c7;border:none;border-radius:4px;color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.07em;text-transform:uppercase;font-size:.82rem;padding:8px 16px;cursor:pointer;display:flex;align-items:center;gap:6px;transition:background .15s;"
                                onmouseover="this.style.background='#0369a1';" onmouseout="this.style.background='#0284c7';">
                            <i class="fas fa-undo-alt"></i> Schedule Return + QC Pickup
                        </button>
                    </form>
                </div>

                <?php elseif ($shipStatus === 'RETURN_PICKUP_SCHEDULED'): ?>
                <div class="action-divider">
                    <div style="background:#dbeafe;border:1.5px solid #93c5fd;border-radius:4px;padding:10px 12px;font-size:.82rem;color:#1e40af;font-weight:600;">
                        <i class="fas fa-undo me-1"></i> Return pickup with QC scheduled
                        <?php if (!empty($shipment['return_pickup_at'])): ?>
                        <span style="font-weight:400;margin-left:4px;">— <?= date('d M Y, h:i A', strtotime($shipment['return_pickup_at'])) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php elseif ($balanceDue): ?>
                <!-- ═══════════════════════════════════════
                     CUSTOM ORDER — BALANCE NOT YET COLLECTED
                ═══════════════════════════════════════ -->
                <div style="text-align:center;padding:16px 0;color:var(--gray-600);font-size:.88rem;">
                    <i class="fas fa-lock mb-2" style="font-size:1.5rem;color:#d97706;display:block;"></i>
                    Shipment is locked until the balance of<br>
                    <strong>₹<?= number_format($order['balance_amount'], 2) ?></strong> is collected.<br>
                    <span style="font-size:.78rem;color:var(--gray-400);">Use the Production &amp; Balance Payment panel above.</span>
                </div>

                <?php elseif (!$canShip): ?>
                <!-- ═══════════════════════════════════════
                     CANNOT SHIP
                ═══════════════════════════════════════ -->
                <div style="text-align:center;padding:16px 0;color:var(--gray-600);font-size:.88rem;">
                    <i class="fas fa-ban mb-2" style="font-size:1.5rem;color:var(--gray-400);display:block;"></i>
                    Shipment cannot be created for<br>
                    <strong><?= ucfirst($order['order_status']) ?></strong> orders.
                </div>

                <?php else: ?>
                <!-- ═══════════════════════════════════════
                     CREATE SHIPMENT FORM
                ═══════════════════════════════════════ -->

                <!-- Route check -->
                <div class="route-check-box">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-600);margin-bottom:6px;">Route</div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <span style="font-weight:600;font-size:.85rem;"><i class="fas fa-map-pin" style="color:var(--red);"></i> Muzaffarpur (842002)</span>
                        <i class="fas fa-arrow-right" style="color:var(--gray-400);font-size:.7rem;"></i>
                        <span style="font-weight:600;font-size:.85rem;"><?= htmlspecialchars($order['city']) ?> (<?= htmlspecialchars($toPin) ?>)</span>
                    </div>
                    <?php if ($toPin): ?>
                    <button type="button" id="btnCheckRoute"
                            style="margin-top:8px;background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.05em;text-transform:uppercase;font-size:.72rem;padding:4px 10px;cursor:pointer;color:var(--black);transition:background .15s,color .15s;"
                            onmouseover="this.style.background='#000';this.style.color='#fff';"
                            onmouseout="this.style.background='transparent';this.style.color='#000';">
                        <i class="fas fa-search me-1"></i> Check Serviceability
                    </button>
                    <div id="routeCheckResult" class="pincode-result"></div>
                    <?php endif; ?>
                </div>

                <!-- Will Create summary -->
                <div class="shipment-summary-box">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--black);margin-bottom:6px;">
                        <i class="fas fa-info-circle me-1" style="color:var(--red);"></i> Will Create
                    </div>
                    Carrier: <strong>BlueDart</strong><br>
                    Service: <strong><?= $order['payment_method'] === 'cod' ? 'eTailCODAir' : 'eTailPrePaidAir' ?></strong><br>
                    <?php if ($order['payment_method'] === 'cod'): ?>
                    COD Amount: <strong>₹<?= number_format($order['total_amount'], 2) ?></strong><br>
                    <?php else: ?>
                    COD: <strong>No (Prepaid)</strong><br>
                    <?php endif; ?>
                    Pickup: <strong>AltMod Fashion</strong><br>
                    IDT Campus, Mithanpura, Muzaffarpur, Bihar
                </div>

                <!-- Create form -->
                <form action="<?= BASE_URL ?>/admin/shipments/create/<?= $order['id'] ?>" method="POST" id="shipmentForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="package-section">
                        <div class="package-section-title">
                            <i class="fas fa-box-open"></i> Package Details
                        </div>

                        <div style="margin-bottom:14px;">
                            <label class="form-label">Weight (KG) <span style="color:var(--red);">*</span></label>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <input type="number" name="weight_kg" id="weightKg"
                                       class="weight-input" step="any" min="0.001" max="999"
                                       value="<?= number_format($estimatedWeight, 3) ?>" required>
                                <span style="font-size:.75rem;color:var(--gray-600);">Est: <?= number_format($estimatedWeight, 3) ?> KG</span>
                            </div>
                        </div>

                        <div>
                            <label class="form-label">
                                Box Dimensions (cm) <span style="color:var(--red);">*</span>
                                <span style="font-weight:400;color:var(--gray-400);font-size:.68rem;text-transform:none;letter-spacing:0;"> — L × W × H</span>
                            </label>
                            <div class="dim-row">
                                <div>
                                    <input type="number" name="dim_length" id="dimLength" class="dim-input" step="0.1" min="1" max="999" value="25" required>
                                    <div class="dim-label">Length</div>
                                </div>
                                <span class="dim-sep">×</span>
                                <div>
                                    <input type="number" name="dim_width" id="dimWidth" class="dim-input" step="0.1" min="1" max="999" value="20" required>
                                    <div class="dim-label">Width</div>
                                </div>
                                <span class="dim-sep">×</span>
                                <div>
                                    <input type="number" name="dim_height" id="dimHeight" class="dim-input" step="0.1" min="1" max="999" value="5" required>
                                    <div class="dim-label">Height</div>
                                </div>
                                <span style="font-size:.75rem;color:var(--gray-600);font-weight:600;align-self:flex-start;padding-top:7px;">cm</span>
                            </div>
                            <div id="volBadge" class="vol-badge ok" style="margin-top:7px;">
                                <i class="fas fa-calculator" style="font-size:.7rem;"></i>
                                Volumetric: <strong id="volKg">0.50</strong> KG &nbsp;|&nbsp;
                                Billed: <strong id="billedKg"><?= number_format($estimatedWeight, 3) ?></strong> KG
                            </div>
                            <div style="font-size:.68rem;color:var(--gray-400);margin-top:3px;">
                                L×W×H ÷ 5000 · BlueDart bills the higher of actual vs volumetric
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-ship-action" id="btnCreateShipment">
                        <i class="fas fa-truck"></i> Create Shipment & Get AWB
                    </button>
                </form>

                <?php endif; ?>
            </div>
        </div>
        <!-- END SHIPMENT PANEL -->

    </div><!-- /col-xl-4 -->


    




</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
const ORDER_ID = <?= (int)$order['id'] ?>;
const BASE     = '<?= BASE_URL ?>';
const TO_PIN   = '<?= htmlspecialchars($toPin) ?>';

const orderColors   = { pending:'warning', confirmed:'primary', processing:'info', awaiting_balance_payment:'warning', shipped:'secondary', delivered:'success', cancelled:'danger', returned:'dark' };
const paymentColors = { pending:'warning', paid:'success', failed:'danger', refunded:'info' };
const returnColors  = {
    return_requested:'warning', return_under_review:'info', return_approved:'primary',
    return_rejected:'danger', return_pickup_scheduled:'info', return_pickup_failed:'danger',
    return_picked_up:'info', return_in_transit:'info', return_received:'primary',
    qc_in_progress:'warning', qc_passed:'success', qc_failed:'danger',
    refund_initiated:'info', refund_completed:'success'
};

function showMsg(elId, type, text) {
    const el = document.getElementById(elId);
    el.className   = 'msg-alert ' + type;
    el.textContent = text;
    if (type === 'success') setTimeout(() => el.className = 'd-none', 3000);
}

function updateOrderStatus() {
    const fd = new FormData();
    fd.append('order_status', document.getElementById('orderStatusSelect').value);
    fd.append('admin_notes',  document.getElementById('adminNote').value);
    showMsg('orderMsg', 'loading', 'Updating...');
    fetch(`${BASE}/admin/orders/${ORDER_ID}/status`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('orderMsg', res.success ? 'success' : 'danger', res.message);
            if (res.success) {
                const b = document.getElementById('order-status-badge');
                b.className = 'badge bg-' + (orderColors[res.new_status] || 'secondary');
                b.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1).replace('_',' ');
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('orderMsg', 'danger', 'Network error.'));
}

function updatePaymentStatus() {
    const fd = new FormData();
    fd.append('payment_status', document.getElementById('paymentStatusSelect').value);
    fd.append('transaction_id', document.getElementById('txnId').value);
    showMsg('paymentMsg', 'loading', 'Updating...');
    fetch(`${BASE}/admin/orders/${ORDER_ID}/payment`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('paymentMsg', res.success ? 'success' : 'danger', res.message);
            if (res.success) {
                const b = document.getElementById('payment-status-badge');
                b.className = 'badge bg-' + (paymentColors[res.new_status] || 'secondary');
                b.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('paymentMsg', 'danger', 'Network error.'));
}

function updateReturnStatus() {
    const fd = new FormData();
    fd.append('return_status', document.getElementById('returnStatusSelect').value);
    fd.append('admin_notes',   document.getElementById('returnAdminNote').value);
    showMsg('returnMsg', 'loading', 'Updating...');
    fetch(`${BASE}/admin/orders/${ORDER_ID}/return-status`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('returnMsg', res.success ? 'success' : 'danger', res.message);
            if (res.success) {
                const cls = 'badge bg-' + (returnColors[res.new_status] || 'secondary');
                const b1 = document.getElementById('return-status-badge');
                const b2 = document.getElementById('return-status-header-badge');
                if (b1) { b1.className = cls; b1.textContent = res.label || res.new_status; }
                if (b2) { b2.className = cls + ' ms-auto'; b2.textContent = res.label || res.new_status; }
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('returnMsg', 'danger', 'Network error.'));
}

document.addEventListener('DOMContentLoaded', function () {

    // Volumetric weight calculator
    function updateVolumetric() {
        var l = parseFloat(document.getElementById('dimLength')?.value) || 0;
        var w = parseFloat(document.getElementById('dimWidth')?.value)  || 0;
        var h = parseFloat(document.getElementById('dimHeight')?.value) || 0;
        var a = parseFloat(document.getElementById('weightKg')?.value)  || 0;
        var volEl = document.getElementById('volKg');
        var billedEl = document.getElementById('billedKg');
        var badge = document.getElementById('volBadge');
        if (!volEl || !billedEl || !badge) return;
        if (l > 0 && w > 0 && h > 0) {
            var vol    = parseFloat(((l * w * h) / 5000).toFixed(3));
            var billed = parseFloat(Math.max(a, vol).toFixed(3));
            volEl.textContent    = vol;
            billedEl.textContent = billed;
            badge.className = (vol > a && a > 0) ? 'vol-badge warn' : 'vol-badge ok';
        }
    }
    ['dimLength','dimWidth','dimHeight','weightKg'].forEach(id => {
        var el = document.getElementById(id);
        if (el) el.addEventListener('input', updateVolumetric);
    });
    updateVolumetric();

    // Serviceability check
    var checkBtn = document.getElementById('btnCheckRoute');
    if (checkBtn) {
        checkBtn.addEventListener('click', function() {
            var res = document.getElementById('routeCheckResult');
            checkBtn.innerHTML = 'Checking...';
            checkBtn.disabled  = true;
            res.style.display  = 'none';
            fetch(BASE + '/admin/shipments/check-pincode?from=842002&to=' + TO_PIN)
                .then(r => r.json())
                .then(data => {
                    res.style.display = 'block';
                    if (data.serviceable) {
                        res.style.cssText = 'display:block;background:#d1e7dd;color:#0f5132;border:1px solid #a3cfbb;border-radius:4px;padding:6px 10px;font-size:.8rem;margin-top:8px;';
                        res.innerHTML = '<i class="fas fa-check-circle me-1"></i>' + data.message;
                    } else {
                        res.style.cssText = 'display:block;background:#f8d7da;color:#842029;border:1px solid #f5c2c7;border-radius:4px;padding:6px 10px;font-size:.8rem;margin-top:8px;';
                        res.innerHTML = '<i class="fas fa-times-circle me-1"></i>' + (data.message || 'Not serviceable by BlueDart');
                    }
                })
                .catch(() => {
                    res.style.display = 'block';
                    res.style.cssText = 'display:block;background:#f8d7da;color:#842029;border:1px solid #f5c2c7;border-radius:4px;padding:6px 10px;font-size:.8rem;margin-top:8px;';
                    res.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Could not check serviceability.';
                })
                .finally(() => {
                    checkBtn.innerHTML = '<i class="fas fa-search me-1"></i> Check Serviceability';
                    checkBtn.disabled  = false;
                });
        });
    }

    // Create shipment form
    var form = document.getElementById('shipmentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            var w = parseFloat(document.getElementById('weightKg').value);
            var l = parseFloat(document.getElementById('dimLength').value);
            var wd = parseFloat(document.getElementById('dimWidth').value);
            var h = parseFloat(document.getElementById('dimHeight').value);
            if (!w || w <= 0) { e.preventDefault(); alert('Please enter a valid weight.'); return; }
            if (!l || !wd || !h || l <= 0 || wd <= 0 || h <= 0) { e.preventDefault(); alert('Please enter valid dimensions.'); return; }
            var vol    = ((l * wd * h) / 5000).toFixed(3);
            var billed = Math.max(w, parseFloat(vol)).toFixed(3);
            if (!confirm('Create BlueDart shipment for Order #<?= htmlspecialchars($order['order_number']) ?>?\n\nPickup: AltMod Fashion, Muzaffarpur\nWeight: ' + w + ' KG\nBox: ' + l + '×' + wd + '×' + h + ' cm\nBilled: ' + billed + ' KG\n\nThis will generate an AWB and update order status to Shipped.')) {
                e.preventDefault(); return;
            }
            var btn = document.getElementById('btnCreateShipment');
            btn.disabled  = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';
        });
    }

    // Schedule pickup confirm
    var pickupForm = document.getElementById('pickupForm');
    if (pickupForm) {
        pickupForm.addEventListener('submit', function(e) {
            var date = document.getElementById('pickupDate').value;
            if (!date) { e.preventDefault(); alert('Please select a pickup date.'); return; }
            var timeLabel = document.getElementById('pickupTime').options[document.getElementById('pickupTime').selectedIndex].text;
            if (!confirm('Schedule BlueDart pickup?\n\nDate: ' + date + '\nTime: ' + timeLabel + '\nFrom: AltMod Fashion, Muzaffarpur')) {
                e.preventDefault(); return;
            }
            var btn = document.getElementById('btnSchedulePickup');
            btn.disabled  = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Scheduling...';
        });
    }

    // Cancel shipment confirm
    var cancelForm = document.getElementById('cancelShipmentForm');
    if (cancelForm) {
        cancelForm.addEventListener('submit', function(e) {
            if (!confirm('⚠ Cancel this BlueDart shipment?\n\nThis will:\n• Cancel on eShipz/BlueDart\n• Revert order to Confirmed\n• Clear AWB number\n\nOnly cancel if parcel has NOT been picked up yet.')) {
                e.preventDefault(); return;
            }
            var btn = document.getElementById('btnCancelShipment');
            btn.disabled  = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Cancelling...';
        });
    }

    // Return pickup confirm
    var returnPickupForm = document.getElementById('returnPickupForm');
    if (returnPickupForm) {
        returnPickupForm.addEventListener('submit', function(e) {
            var date = document.getElementById('returnPickupDate').value;
            if (!date) { e.preventDefault(); alert('Please select a return pickup date.'); return; }
            var timeLabel = document.getElementById('returnPickupTime').options[document.getElementById('returnPickupTime').selectedIndex].text;
            if (!confirm(
                'Schedule BlueDart RETURN pickup with Quality Check?\n\n' +
                'Date: ' + date + '\nTime: ' + timeLabel + '\n\n' +
                'Pickup from: <?= htmlspecialchars(addslashes($shipment['ship_to_name'] ?? '')) ?>\n' +
                '<?= htmlspecialchars(addslashes($shipment['ship_to_city'] ?? '')) ?> – <?= htmlspecialchars($shipment['ship_to_pincode'] ?? '') ?>\n\n' +
                '✓ Delivery man quality checks at customer doorstep\n' +
                '✓ Product returned to AltMod if QC passes'
            )) { e.preventDefault(); return; }
            var btn = document.getElementById('btnReturnPickup');
            btn.disabled  = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Scheduling...';
        });
    }
});
</script>