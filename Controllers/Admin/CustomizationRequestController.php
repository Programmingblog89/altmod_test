<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\CustomizationRequest;
use Models\Category;
use Models\Brand;
use Models\Designer;
use Models\Product;
use Models\ProductImage;
use Models\ProductSize;
use Models\Size;
use Models\Order;
use Models\Setting;
use helpers\RazorpayClient;

class CustomizationRequestController extends Controller {

    private $db;
    private $requestModel;
    private $categoryModel;
    private $brandModel;
    private $designerModel;
    private $productModel;
    private $productImageModel;
    private $productSizeModel;
    private $sizeModel;
    private $orderModel;
    private $settingModel;

    public function __construct() {
        // This controller runs a couple of raw queries directly (user /
        // address lookups that don't have a dedicated Model), so it needs
        // its own PDO handle — same singleton every Model uses internally.
        $this->db                = \Database::getInstance()->getConnection();

        $this->requestModel      = new CustomizationRequest();
        $this->categoryModel     = new Category();
        $this->brandModel        = new Brand();
        $this->designerModel     = new Designer();
        $this->productModel      = new Product();
        $this->productImageModel = new ProductImage();
        $this->productSizeModel  = new ProductSize();
        $this->sizeModel         = new Size();
        $this->orderModel        = new Order();
        $this->settingModel      = new Setting();
    }

    // =========================================================================
    // LIST
    // =========================================================================
    public function index() {
        $this->checkRole('admin');

        $status   = $_GET['status'] ?? null;
        $requests = $this->requestModel->getAllForAdmin($status);

        $this->view('admin.customization-requests.index', [
            'requests'      => $requests,
            'activeStatus'  => $status,
        ]);
    }

    // =========================================================================
    // DETAIL / FULFILLMENT FORM
    // =========================================================================
    public function show($id) {
        $this->checkRole('admin');

        $request = $this->requestModel->getFullDetail((int) $id);
        if (!$request) {
            $_SESSION['error'] = 'Request not found.';
            $this->redirect('/admin/customization-requests');
            return;
        }

        $request['reference_images_decoded'] = !empty($request['reference_images'])
            ? json_decode($request['reference_images'], true)
            : [];

        $order = null;
        if (!empty($request['converted_order_id'])) {
            $order = $this->orderModel->find((int) $request['converted_order_id']);
        }

        $this->view('admin.customization-requests.show', [
            'request'    => $request,
            'order'      => $order,
            'categories' => $this->categoryModel->getActive(),
            'brands'     => $this->brandModel->getActive(),
            'designers'  => $this->designerModel->getApproved(),
            'sizes'      => $this->sizeModel->getActive(),
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // CONVERT — creates the product, user account, address, order, and
    // the advance-payment Razorpay link, all in one action.
    // =========================================================================
    public function convert($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id      = (int) $id;
        $request = $this->requestModel->getFullDetail($id);

        if (!$request) {
            $_SESSION['error'] = 'Request not found.';
            $this->redirect('/admin/customization-requests');
            return;
        }
        if (!empty($request['fulfilled_product_id'])) {
            $_SESSION['error'] = 'This request has already been converted.';
            $this->redirect('/admin/customization-requests/show/' . $id);
            return;
        }

        // ── Validate admin-entered product details ─────────────────────────
        $productName = trim($_POST['product_name'] ?? '');
        $productCode = trim($_POST['product_code'] ?? '');
        $styleNo     = trim($_POST['style_no'] ?? '');
        $price       = (float) ($_POST['product_price'] ?? 0);
        $stock       = max(1, (int) ($_POST['stock'] ?? 1));
        $brandId     = !empty($_POST['brand_id']) ? (int) $_POST['brand_id'] : null;
        $designerId  = !empty($_POST['designed_by']) ? (int) $_POST['designed_by'] : null;
        $description = trim($_POST['product_description'] ?? '');
        $sizeId      = !empty($_POST['size_id']) ? (int) $_POST['size_id'] : null;
        $advancePct  = (float) ($_POST['advance_percentage'] ?? 50);

        $categoryIds    = array_values(array_filter(array_map('intval', $_POST['category_id'] ?? [])));
        $subcategoryIds = array_values(array_filter(array_map('intval', $_POST['subcategory_id'] ?? [])));

        if ($productName === '') {
            $this->fail($id, 'Product name is required.'); return;
        }
        if ($productCode === '') {
            $this->fail($id, 'Product code / SKU is required.'); return;
        }
        if ($this->productModel->productCodeExists($productCode)) {
            $this->fail($id, 'Product code "' . htmlspecialchars($productCode) . '" is already in use.'); return;
        }
        if ($styleNo === '') {
            $this->fail($id, 'Style number is required.'); return;
        }
        if ($this->productModel->styleNoExists($styleNo)) {
            $this->fail($id, 'Style number "' . htmlspecialchars($styleNo) . '" is already in use.'); return;
        }
        if ($price <= 0) {
            $this->fail($id, 'Please enter a valid price.'); return;
        }
        if (empty($categoryIds)) {
            $this->fail($id, 'Please select at least one category.'); return;
        }
        if (!$designerId) {
            $this->fail($id, 'Please assign a designer.'); return;
        }
        $designer = $this->designerModel->find($designerId);
        if (!$designer || $designer['status'] !== 'approved') {
            $this->fail($id, 'Invalid or unapproved designer selected.'); return;
        }
        if ($advancePct < 1 || $advancePct > 100) {
            $this->fail($id, 'Advance percentage must be between 1 and 100.'); return;
        }
        // The delivery address was already collected on the customer-facing
        // form — if it's somehow missing (e.g. very old request predating
        // that field), we can't create a valid order, so stop here rather
        // than silently creating an order with no shipping address.
        if (empty($request['delivery_address_line1']) || empty($request['delivery_city'])
            || empty($request['delivery_state']) || empty($request['delivery_pincode'])) {
            $this->fail($id, 'This request is missing delivery address details and cannot be converted automatically. Please collect the address from the customer and update the request first.');
            return;
        }

        // ── Create the product ──────────────────────────────────────────────
        $productData = [
            'product_name'        => $productName,
            'product_code'        => $productCode,
            'style_no'            => $styleNo,
            'product_slug'        => $this->productModel->generateSlug($productName),
            'brand_id'            => $brandId,
            'product_price'       => $price,
            'online_payment_discount' => 0,
            'stock'               => $stock,
            'product_description' => $description ?: null,
            // Bespoke, one-off item made for this specific customer —
            // deliberately NOT shown on the public storefront.
            'is_active'           => 0,
            'is_featured'         => 0,
            'is_customized'       => 1,
            'designed_by'         => $designerId,
            'added_by'            => $_SESSION['user_id'],
            'added_date'          => date('Y-m-d H:i:s'),
            'updated_date'        => date('Y-m-d H:i:s'),
        ];

        $productId = $this->productModel->create($productData);
        if (!$productId) {
            $this->fail($id, 'Failed to create the product record.'); return;
        }

        $this->productModel->syncCategories($productId, $categoryIds);
        $this->productModel->syncSubcategories($productId, $subcategoryIds);

        // ── Images ───────────────────────────────────────────────────────────
        if (!empty($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
            $this->uploadProductImages($productId, $_FILES['product_images']);
        }

        // ── Optional single size ─────────────────────────────────────────────
        $sizeName = null;
        if ($sizeId) {
            $this->productSizeModel->create([
                'product_id'       => $productId,
                'size_id'          => $sizeId,
                'stock_quantity'   => $stock,
                'price_adjustment' => 0.00,
                'is_available'     => 1,
            ]);
            $sizeRow  = $this->sizeModel->find($sizeId);
            $sizeName = $sizeRow['size_name'] ?? null;
        }

        // ── Find or create the customer's user account ──────────────────────
        // NOTE: assumes users table has (name, email, phone, password,
        // created_at, reset_token, reset_token_exp) — adjust here if your
        // actual schema differs.
        [$userId, $isNewUser, $resetToken] = $this->findOrCreateUser(
            $request['full_name'],
            $request['email'],
            $request['phone_number']
        );

        // ── Create the delivery address on file for this user ───────────────
        $this->createAddressIfNeeded($userId, $request);

        // ── Create the order ─────────────────────────────────────────────────
        $advanceAmount = round($price * $advancePct / 100, 2);
        $balanceAmount = round($price - $advanceAmount, 2);

        $orderData = [
            'user_id'                          => $userId,
            'full_name'                        => $request['full_name'],
            'email'                            => $request['email'] ?: '',
            'phone'                            => $request['phone_number'],
            'address_line1'                    => $request['delivery_address_line1'],
            'address_line2'                    => $request['delivery_address_line2'] ?? null,
            'city'                             => $request['delivery_city'],
            'state'                            => $request['delivery_state'],
            'pincode'                          => $request['delivery_pincode'],
            'country'                          => 'India',
            'subtotal'                         => $price,
            'discount_amount'                  => 0,
            'shipping_charge'                  => 0,
            'total_amount'                     => $price,
            'payment_method'                   => 'online',
            'payment_status'                   => 'pending',
            'order_status'                      => 'pending',
            'is_custom_order'                  => 1,
            'source_customization_request_id'  => $id,
            'advance_amount'                   => $advanceAmount,
            'balance_amount'                   => $balanceAmount,
        ];

        $orderItems = [[
            'product_id'      => $productId,
            'size_id'          => $sizeId,
            'product_name'    => $productName,
            'size_name'       => $sizeName,
            'quantity'        => 1,
            'base_price'      => $price,
            'discount_amount' => 0,
            'final_price'     => $price,
        ]];

        $orderId = $this->orderModel->createOrder($orderData, $orderItems);
        if (!$orderId) {
            $this->fail($id, 'Product was created, but the order could not be created. Please check the error log.');
            return;
        }

        $order = $this->orderModel->find($orderId);

        // ── Generate the advance payment link ───────────────────────────────
        $linkError = null;
        try {
            $this->generateLinkForOrder($order, $request, $advanceAmount, 'Advance payment');
        } catch (\Throwable $e) {
            error_log('Payment link generation failed for order ' . $orderId . ': ' . $e->getMessage());
            $linkError = $e->getMessage();
        }

        $this->requestModel->markConverted($id, $productId, $orderId);

        if ($linkError) {
            $_SESSION['error'] = "Product and order #{$order['order_number']} were created, but the payment link failed: {$linkError}. Use \"Resend Payment Link\" once the issue is fixed.";
        } else {
            $_SESSION['success'] = "Product created and order #{$order['order_number']} generated. Advance payment link has been sent to the customer.";
        }

        $this->redirect('/admin/customization-requests/show/' . $id);
    }

    // =========================================================================
    // Regenerate / resend whichever payment (advance or balance) is
    // currently outstanding for this request's order.
    // =========================================================================
    public function resendPaymentLink($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id      = (int) $id;
        $request = $this->requestModel->getFullDetail($id);

        if (!$request || empty($request['converted_order_id'])) {
            $_SESSION['error'] = 'This request has no associated order yet.';
            $this->redirect('/admin/customization-requests/show/' . $id);
            return;
        }

        $order = $this->orderModel->find((int) $request['converted_order_id']);
        if (!$order) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/admin/customization-requests/show/' . $id);
            return;
        }

        try {
            if ($order['payment_status'] !== 'paid') {
                $this->generateLinkForOrder($order, $request, (float) $order['advance_amount'], 'Advance payment');
                $_SESSION['success'] = 'Advance payment link regenerated and sent to the customer.';
            } elseif (empty($order['balance_collected_at']) && (float) $order['balance_amount'] > 0) {
                $this->generateLinkForOrder($order, $request, (float) $order['balance_amount'], 'Balance payment');
                $_SESSION['success'] = 'Balance payment link generated and sent to the customer.';
            } else {
                $_SESSION['success'] = 'Nothing is currently due on this order.';
            }
        } catch (\Throwable $e) {
            error_log('Resend payment link failed for order ' . $order['id'] . ': ' . $e->getMessage());
            $_SESSION['error'] = 'Failed to generate payment link: ' . $e->getMessage();
        }

        $this->redirect('/admin/customization-requests/show/' . $id);
    }

    // =========================================================================
    // Manual fallback — mark the balance as collected without going
    // through a second online payment (e.g. collected via COD at delivery).
    // =========================================================================
    public function markBalancePaid($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id      = (int) $id;
        $request = $this->requestModel->getFullDetail($id);

        if (!$request || empty($request['converted_order_id'])) {
            $_SESSION['error'] = 'This request has no associated order yet.';
            $this->redirect('/admin/customization-requests/show/' . $id);
            return;
        }

        $this->orderModel->update((int) $request['converted_order_id'], [
            'balance_collected_at' => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);

        $_SESSION['success'] = 'Balance marked as collected.';
        $this->redirect('/admin/customization-requests/show/' . $id);
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function fail(int $id, string $message): void {
        $_SESSION['error'] = $message;
        $this->redirect('/admin/customization-requests/show/' . $id);
    }

    private function uploadProductImages(int $productId, array $files): void {
        $uploadDir = BASE_PATH . '/public/images/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileCount    = count($files['name']);

        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] !== 0) continue;
            if (!in_array($files['type'][$i], $allowedTypes)) continue;
            if ($files['size'][$i] > 5 * 1024 * 1024) continue;

            $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
            $filename  = 'product_' . $productId . '_' . time() . '_' . uniqid() . '.' . $extension;

            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                $this->productImageModel->create([
                    'product_id'    => $productId,
                    'image_path'    => $filename,
                    'is_primary'    => ($i === 0) ? 1 : 0,
                    'sort_order'    => $i,
                    'uploaded_date' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    /**
     * Find an existing user by email (or by phone, if email was left
     * blank on the request form), or create a new account.
     *
     * users.email is UNIQUE but nullable, so a customer who skipped email
     * simply gets NULL there — no placeholder/fake email needed. If we
     * can't email them (no address on file), we just don't send the
     * account-setup email later; the admin already has their phone number
     * from the conversation.
     *
     * @return array [int $userId, bool $isNewUser, ?string $resetToken]
     */
    private function findOrCreateUser(string $fullName, string $email, string $phone): array {
        $existing = null;

        if ($email !== '') {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $existing = $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        if (!$existing && $phone !== '') {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE phone = ? LIMIT 1");
            $stmt->execute([$phone]);
            $existing = $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        if ($existing) {
            return [(int) $existing['id'], false, null];
        }

        $resetToken     = bin2hex(random_bytes(32));
        $resetTokenExp  = date('Y-m-d H:i:s', strtotime('+7 days'));
        $randomPassword = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO users
                (name, email, password, phone, login_type, role, is_active,
                 reset_token, reset_token_exp, created_at, updated_at)
             VALUES (?, ?, ?, ?, 'password', 'user', 1, ?, ?, NOW(), NOW())"
        );
        $stmt->execute([
            $fullName,
            $email !== '' ? $email : null,
            $randomPassword,
            $phone !== '' ? $phone : null,
            $resetToken,
            $resetTokenExp,
        ]);

        return [(int) $this->db->lastInsertId(), true, $resetToken];
    }

    /**
     * Save the request's delivery address to the addresses table for this
     * user, unless an identical one already exists. Marked default if
     * it's their first saved address.
     */
    private function createAddressIfNeeded(int $userId, array $request): void {
        $stmt = $this->db->prepare(
            "SELECT id FROM addresses
             WHERE user_id = ? AND address_line1 = ? AND pincode = ?
             LIMIT 1"
        );
        $stmt->execute([$userId, $request['delivery_address_line1'], $request['delivery_pincode']]);
        if ($stmt->fetch()) {
            return; // identical address already on file
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM addresses WHERE user_id = ?");
        $countStmt->execute([$userId]);
        $isFirstAddress = ((int) $countStmt->fetchColumn()) === 0;

        $stmt = $this->db->prepare(
            "INSERT INTO addresses
                (user_id, full_name, mobile, address_line1, address_line2,
                 city, state, pincode, landmark, address_type, is_default,
                 created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'home', ?, NOW(), NOW())"
        );
        $stmt->execute([
            $userId,
            $request['full_name'],
            $request['phone_number'],
            $request['delivery_address_line1'],
            $request['delivery_address_line2'] ?? null,
            $request['delivery_city'],
            $request['delivery_state'],
            $request['delivery_pincode'],
            $request['delivery_landmark'] ?? null,
            $isFirstAddress ? 1 : 0,
        ]);
    }

    /**
     * Generate a Razorpay payment link for the given amount, save it onto
     * the order, and email it to the customer.
     */
    private function generateLinkForOrder(array $order, array $request, float $amount, string $label): void {
        $settings = $this->settingModel->getAllAsArray();
        $siteName = $settings['site_name'] ?? 'ALTmod';

        $callbackUrl = BASE_URL . '/custom-design/payment-callback/' . $order['id'];

        $link = RazorpayClient::createPaymentLink(
            $amount,
            "{$label} — Order #{$order['order_number']} ({$siteName})",
            [
                'name'    => $order['full_name'],
                'email'   => $order['email'],
                'contact' => $order['phone'],
            ],
            $order['order_number'],
            $callbackUrl
        );

        $this->orderModel->update((int) $order['id'], [
            'razorpay_payment_link_id'  => $link['id'],
            'razorpay_payment_link_url' => $link['short_url'],
            'updated_at'                => date('Y-m-d H:i:s'),
        ]);

        try {
            $html = renderEmailTemplate('components/emails/advance-payment-link', [
                'order'       => $order,
                'request'     => $request,
                'amount'      => $amount,
                'label'       => $label,
                'paymentLink' => $link['short_url'],
                'settings'    => $settings,
                'siteName'    => $siteName,
            ]);

            sendEmail(
                $order['email'] ?: '',
                $order['full_name'],
                "{$label} link for your order #{$order['order_number']}",
                $html
            );
        } catch (\Throwable $e) {
            // The link itself is already saved on the order even if the
            // email fails — admin can still copy/share it manually from
            // the request detail page.
            error_log('Payment link email failed for order ' . $order['id'] . ': ' . $e->getMessage());
        }
    }
}