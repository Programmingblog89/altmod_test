<?php
namespace Controllers;

use Models\Category;
use Models\CustomizationRequest;
use Models\Setting;

class CustomDesignController extends Controller {

    private $categoryModel;
    private $requestModel;
    private $settingModel;

    public function __construct() {
        $this->categoryModel = new Category();
        $this->requestModel  = new CustomizationRequest();
        $this->settingModel  = new Setting();
    }

    /**
     * GET /custom-design — show the form.
     * Step 2 options are pulled live from the categories table, per
     * the requirement that "what do you want to customize" is driven
     * by existing categories rather than a hardcoded list.
     *
     * Supports arriving from a product's "Request Customization" button
     * via ?product_id=X&category_id=Y — pre-fills product context and
     * pre-selects the matching category radio. If category_id isn't
     * passed but product_id is, falls back to the product's own first
     * linked category.
     */
    public function index() {
        $categories = $this->categoryModel->getActive();
        $settings   = $this->settingModel->getAllAsArray();

        $productId          = isset($_GET['product_id'])  ? (int) $_GET['product_id']  : null;
        $preselectedCategory = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;
        $contextProduct      = null;

        if ($productId) {
            $productModel = new \Models\Product();
            $product      = $productModel->find($productId);

            if ($product) {
                $contextProduct = [
                    'id'       => (int) $product['id'],
                    'name'     => $product['product_name'],
                    'style_no' => $product['style_no'] ?? null,
                ];

                if (!$preselectedCategory) {
                    $catIds              = $productModel->getCategoryIds($productId);
                    $preselectedCategory = $catIds[0] ?? null;
                }
            } else {
                // Invalid/unknown product id — ignore silently, form just
                // behaves like a standalone request.
                $productId = null;
            }
        }

        $this->view('custom-design', [
            'categories'          => $categories,
            'settings'            => $settings,
            'csrf_token'          => $this->generateCsrf(),
            'contextProduct'      => $contextProduct,
            'preselectedCategory' => $preselectedCategory,
        ]);
    }

    /**
     * POST /custom-design/submit
     */
    public function submit() {
        $this->validateCsrf();

        // ── Required fields ─────────────────────────────────────────────
        $fullName    = trim($_POST['full_name']    ?? '');
        $phoneNumber = trim($_POST['phone_number']  ?? '');
        $email       = trim($_POST['email']         ?? '');
        $city        = trim($_POST['city']          ?? '');

        $categoryId        = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $otherCategoryText = trim($_POST['other_category_text'] ?? '');

        if ($fullName === '' || strlen($fullName) < 2) {
            $this->respondError('Please enter your full name.');
            return;
        }
        if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phoneNumber)) {
            $this->respondError('Please enter a valid mobile number.');
            return;
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->respondError('Please enter a valid email address, or leave it blank.');
            return;
        }
        if ($city === '') {
            $this->respondError('Please enter your city.');
            return;
        }
        if (!$categoryId && $otherCategoryText === '') {
            $this->respondError('Please select what you want to customize.');
            return;
        }
        $deliveryPincode = trim($_POST['delivery_pincode'] ?? '');
        if (!preg_match('/^\d{6}$/', $deliveryPincode)) {
            $this->respondError('Please enter a valid 6-digit delivery pincode.');
            return;
        }
        if (trim($_POST['delivery_address_line1'] ?? '') === '') {
            $this->respondError('Please enter your delivery address.');
            return;
        }
        if (trim($_POST['delivery_city'] ?? '') === '') {
            $this->respondError('Please enter your delivery city.');
            return;
        }
        if (trim($_POST['delivery_state'] ?? '') === '') {
            $this->respondError('Please enter your delivery state.');
            return;
        }

        // ── Reference images (up to 5, optional) ────────────────────────
        $uploadedImages = [];
        if (!empty($_FILES['reference_images']) && !empty($_FILES['reference_images']['name'][0])) {
            $uploadedImages = $this->uploadReferenceImages($_FILES['reference_images']);
        }

        // ── Build data & save ─────────────────────────────────────────────
        $data = [
            'product_id'              => !empty($_POST['product_id']) ? (int) $_POST['product_id'] : null,
            'style_no'                => trim($_POST['style_no'] ?? ''),
            'category_id'             => $categoryId,
            'other_category_text'     => $otherCategoryText ?: null,
            'full_name'               => $fullName,
            'phone_number'            => $phoneNumber,
            'email'                   => $email,
            'city'                    => $city,
            'reference_images'        => $uploadedImages,
            'reference_link'          => trim($_POST['reference_link'] ?? ''),
            'fabric_preference'       => trim($_POST['fabric_preference'] ?? ''),
            'color_preference'        => trim($_POST['color_preference'] ?? ''),
            'embroidery'              => in_array($_POST['embroidery'] ?? '', ['yes', 'no'], true) ? $_POST['embroidery'] : null,
            'print_preference'        => trim($_POST['print_preference'] ?? ''),
            'occasion'                => trim($_POST['occasion'] ?? ''),
            'budget_range'            => in_array($_POST['budget_range'] ?? '', ['under_2000', '2000_5000', '5000_10000', '10000_plus'], true)
                                            ? $_POST['budget_range'] : null,
            'measurement_type'        => in_array($_POST['measurement_type'] ?? '', ['standard_size', 'provide_later', 'need_assistance'], true)
                                            ? $_POST['measurement_type'] : null,
            'standard_size'           => in_array($_POST['standard_size'] ?? '', ['XS','S','M','L','XL','XXL','XXXL'], true)
                                            ? $_POST['standard_size'] : null,
            'delivery_date'           => !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null,
            'delivery_address_line1' => trim($_POST['delivery_address_line1'] ?? ''),
            'delivery_address_line2' => trim($_POST['delivery_address_line2'] ?? ''),
            'delivery_city'           => trim($_POST['delivery_city'] ?? ''),
            'delivery_state'          => trim($_POST['delivery_state'] ?? ''),
            'delivery_pincode'        => trim($_POST['delivery_pincode'] ?? ''),
            'delivery_landmark'       => trim($_POST['delivery_landmark'] ?? ''),
            'additional_instructions' => trim($_POST['additional_instructions'] ?? ''),
        ];

        $requestId = $this->requestModel->createGeneralRequest($data);

        if (!$requestId) {
            $this->respondError('Something went wrong submitting your request. Please try again.');
            return;
        }

        // ── Email the admin (failure here should never block the user's
        //    confirmation — the request is already saved regardless) ─────
        try {
            $this->sendAdminNotification($requestId);
        } catch (\Throwable $e) {
            error_log('Custom design admin email failed: ' . $e->getMessage());
        }

        $this->respondSuccess();
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function uploadReferenceImages(array $files): array {
        $uploadDir = BASE_PATH . '/public/images/custom-design/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $saved        = [];
        $fileCount    = min(count($files['name']), 5); // hard cap at 5

        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] !== 0) continue;
            if (!in_array($files['type'][$i], $allowedTypes)) continue;
            if ($files['size'][$i] > 5 * 1024 * 1024) continue; // 5MB cap

            $extension = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $filename  = 'design_' . time() . '_' . uniqid() . '.' . $extension;

            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                $saved[] = $filename;
            }
        }

        return $saved;
    }

    private function sendAdminNotification(int $requestId): void {
        $request = $this->requestModel->getGeneralRequestWithCategory($requestId);
        if (!$request) return;

        $settings = $this->settingModel->getAllAsArray();
        $siteName = $settings['site_name'] ?? 'ALTmod';

        $adminEmail = defined('ADMIN_NOTIFICATION_EMAIL')
            ? ADMIN_NOTIFICATION_EMAIL
            : ($settings['admin_email'] ?? null);

        if (!$adminEmail) {
            error_log('Custom design admin email skipped: no admin email configured.');
            return;
        }

        $html = renderEmailTemplate('components/emails/admin-custom-design', [
            'request'  => $request,
            'settings' => $settings,
            'siteName' => $siteName,
        ]);

        sendEmail(
            $adminEmail,
            'Admin',
            'New Custom Design Request — ' . $request['full_name'],
            $html
        );
    }

    private function respondError(string $message): void {
        if ($this->isAjax()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $message]);
            exit;
        }
        $_SESSION['error'] = $message;
        $this->redirect('/custom-design');
    }

    private function respondSuccess(): void {
        if ($this->isAjax()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => "Thank you! Our designer will contact you on WhatsApp within 24 hours to discuss your custom outfit.",
            ]);
            exit;
        }
        $_SESSION['success'] = "Thank you! Our designer will contact you on WhatsApp within 24 hours to discuss your custom outfit.";
        $this->redirect('/custom-design');
    }

    private function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}