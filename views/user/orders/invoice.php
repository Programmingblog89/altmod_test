<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Order #<?= $order['order_number'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;600;700&family=Sarala:wght@400;700&display=swap">
    <style>
        :root {
            --primary-color: #2c2c2c;
            --secondary-color: #f9eddf;
            --dark-red: #eb2627;
            --success-dark: #15803D;
            --success-light: #DCFCE7;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Sarala", sans-serif;
            background: #f3f0eb;
            color: var(--primary-color);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: "Cabin", sans-serif;
        }

        .invoice-box {
            max-width: 850px;
            margin: 40px auto;
            padding: 48px;
            border: 1.5px solid #f0ece6;
            border-radius: 4px;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        }

        /* ---------- Print Button ---------- */
        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 24px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.88rem;
            letter-spacing: 0.3px;
            background: var(--primary-color);
            color: #fff;
            border: 1.5px solid var(--primary-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-print:hover {
            background: var(--dark-red);
            border-color: var(--dark-red);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(235, 38, 39, 0.25);
        }

        /* ---------- Header ---------- */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 24px;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .invoice-title {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 6px;
            color: var(--primary-color);
        }

        .invoice-meta {
            font-size: 0.88rem;
            color: #999;
            margin-bottom: 2px;
        }

        .invoice-brand h3 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark-red);
            margin-bottom: 4px;
            text-align: right;
        }

        .invoice-brand p {
            font-size: 0.85rem;
            color: #777;
            margin-bottom: 2px;
            text-align: right;
        }

        /* ---------- Bill/Ship blocks ---------- */
        .invoice-parties {
            display: flex;
            gap: 40px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }

        .invoice-party {
            flex: 1;
            min-width: 220px;
        }

        .invoice-party h6 {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--dark-red);
            margin-bottom: 10px;
        }

        .invoice-party p {
            font-size: 0.9rem;
            color: var(--primary-color);
            margin-bottom: 3px;
        }

        /* ---------- Table ---------- */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .invoice-table thead th {
            background: var(--primary-color);
            color: #fff;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 14px;
            text-align: left;
            border: none;
        }

        .invoice-table thead th:first-child { border-radius: 4px 0 0 0; }
        .invoice-table thead th:last-child  { border-radius: 0 4px 0 0; text-align: right; }

        .invoice-table tbody td {
            padding: 13px 14px;
            font-size: 0.9rem;
            border-bottom: 1px solid #f5f5f5;
            color: var(--primary-color);
        }

        .invoice-table tbody td:last-child {
            text-align: right;
            font-weight: 600;
        }

        .invoice-table tbody tr:hover {
            background: #faf7f4;
        }

        /* ---------- Totals ---------- */
        .invoice-totals {
            max-width: 340px;
            margin-left: auto;
            margin-bottom: 36px;
        }

        .invoice-totals-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            padding: 8px 0;
            color: var(--primary-color);
        }

        .invoice-totals-row.discount { color: var(--success-dark); }

        .invoice-totals-divider {
            border: none;
            border-top: 1.5px solid #f0ece6;
            margin: 8px 0;
        }

        .invoice-totals-grand {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 6px;
        }

        .invoice-totals-grand span:first-child {
            font-size: 1.05rem;
            font-weight: 700;
        }

        .invoice-totals-grand span:last-child {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-red);
        }

        /* ---------- Payment Info ---------- */
        .invoice-payment {
            border: 1.5px solid #f0ece6;
            border-radius: 4px;
            padding: 20px 24px;
            background: #faf7f4;
            margin-bottom: 36px;
        }

        .invoice-payment h6 {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--dark-red);
            margin-bottom: 12px;
        }

        .invoice-payment p {
            font-size: 0.88rem;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .invoice-payment .paid-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            background: var(--success-light);
            color: var(--success-dark);
            text-transform: capitalize;
        }

        /* ---------- Footer ---------- */
        .invoice-footer {
            text-align: center;
            padding-top: 28px;
            border-top: 1.5px solid #f0ece6;
        }

        .invoice-footer p {
            color: #999;
            font-size: 0.85rem;
            margin-bottom: 4px;
        }

        .invoice-footer .thank-you {
            font-family: "Cabin", sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 6px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .invoice-box {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .invoice-box { padding: 24px; }
            .invoice-brand h3, .invoice-brand p { text-align: left; }
            .invoice-header { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="invoice-box">
            <!-- Print Button -->
            <div class="text-end mb-4 no-print">
                <button onclick="window.print()" class="btn-print">
                    <i class="bi bi-printer"></i> Print Invoice
                </button>
            </div>

            <!-- Invoice Header -->
            <div class="invoice-header">
                <div>
                    <div class="invoice-title">INVOICE</div>
                    <div class="invoice-meta">Order #<?= $order['order_number'] ?></div>
                    <div class="invoice-meta">Date: <?= date('d M Y', strtotime($order['created_at'])) ?></div>
                </div>
                <div class="invoice-brand">
                    <h3>altMod</h3>
                    <p>Handcrafted with Love</p>
                    <p>contact@altmod.com</p>
                    <p>+91-9876543210</p>
                </div>
            </div>

            <!-- Bill To & Ship To -->
            <div class="invoice-parties">
                <div class="invoice-party">
                    <h6>Bill To</h6>
                    <?php
                        // FIX: customer_name/email/mobile come from a LEFT JOIN to
                        // users in Order::getOrderDetails() — if the joined user
                        // row has a NULL phone (or the join itself finds no user),
                        // these are NULL, and htmlspecialchars(null) is deprecated
                        // in PHP 8.1+. Coalesce to '' defensively.
                    ?>
                    <p><?= htmlspecialchars($order['customer_name'] ?? '') ?></p>
                    <p><?= htmlspecialchars($order['customer_email'] ?? '') ?></p>
                    <p><?= htmlspecialchars($order['customer_mobile'] ?? '') ?></p>
                </div>
                <div class="invoice-party">
                    <h6>Ship To</h6>
                    <?php
                        // FIX: orders.delivery_name / orders.delivery_mobile don't
                        // exist in the schema — the order's own full_name/phone
                        // ARE the shipping contact for this order (set at
                        // checkout), so use those directly instead.
                    ?>
                    <p><?= htmlspecialchars($order['full_name'] ?? '') ?></p>
                    <p><?= htmlspecialchars($order['address_line1'] ?? '') ?></p>
                    <?php if (!empty($order['address_line2'])): ?>
                        <p><?= htmlspecialchars($order['address_line2']) ?></p>
                    <?php endif; ?>
                    <p>
                        <?= htmlspecialchars($order['city'] ?? '') ?>,
                        <?= htmlspecialchars($order['state'] ?? '') ?> -
                        <?= htmlspecialchars($order['pincode'] ?? '') ?>
                    </p>
                    <p><?= htmlspecialchars($order['phone'] ?? '') ?></p>
                </div>
            </div>

            <!-- Order Items Table -->
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sno = 1;
                    foreach ($order_items as $item):
                        // FIX: order_items has no 'price' column — the per-unit
                        // price after any discount is stored as 'final_price'
                        // (getOrderItems() also aliases it as 'unit_price', but
                        // the raw column is always present since oi.* is selected).
                        $unitPrice = $item['final_price'] ?? $item['unit_price'] ?? 0;
                    ?>
                    <tr>
                        <td><?= $sno++ ?></td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['size_name'] ?? '-' ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₹<?= number_format($unitPrice, 2) ?></td>
                        <td>₹<?= number_format($item['subtotal'] ?? 0, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Totals -->
            <div class="invoice-totals">
                <div class="invoice-totals-row">
                    <span>Subtotal</span>
                    <span>₹<?= number_format($order['subtotal'] ?? 0, 2) ?></span>
                </div>
                <?php if (!empty($order['discount_amount']) && $order['discount_amount'] > 0): ?>
                <div class="invoice-totals-row discount">
                    <span>Discount</span>
                    <span>-₹<?= number_format($order['discount_amount'], 2) ?></span>
                </div>
                <?php endif; ?>
                <div class="invoice-totals-row">
                    <span>Shipping</span>
                    <span>₹<?= number_format($order['shipping_charge'] ?? 0, 2) ?></span>
                </div>
                <?php
                    // FIX: orders.tax_amount does not exist in the schema at all —
                    // no code anywhere currently calculates or stores GST. This
                    // defaults to 0 so the page doesn't error, but it means this
                    // line will always show ₹0.00 until real tax calculation is
                    // added at order-creation time (Order::createOrder()) and a
                    // tax_amount column is added to the orders table.
                ?>
                <div class="invoice-totals-row">
                    <span>Tax (GST 18%)</span>
                    <span>₹<?= number_format($order['tax_amount'] ?? 0, 2) ?></span>
                </div>
                <hr class="invoice-totals-divider">
                <div class="invoice-totals-grand">
                    <span>Total Amount</span>
                    <span>₹<?= number_format($order['total_amount'] ?? 0, 2) ?></span>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="invoice-payment">
                <h6>Payment Information</h6>
                <p>Payment Method: <strong class="text-capitalize"><?= str_replace('_', ' ', $order['payment_method'] ?? '') ?></strong></p>
                <p>Payment Status: <span class="paid-badge"><?= htmlspecialchars($order['payment_status'] ?? '') ?></span></p>
                <?php if (!empty($order['transaction_id'])): ?>
                    <p class="mb-0">Transaction ID: <?= htmlspecialchars($order['transaction_id']) ?></p>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <div class="invoice-footer">
                <p class="thank-you">Thank you for shopping with us!</p>
                <p>For any queries, contact us at support@altmod.com</p>
            </div>
        </div>
    </div>
</body>
</html>