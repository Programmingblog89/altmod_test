<?php


/*
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\OrderItem;
use Models\Shipment;
use Models\Designer;
use Models\Product;
use Models\OrderReturnDetail;

class OrderController extends Controller {
    private $orderModel;
    private $orderItemModel;
    private $shipmentModel;
    private $designerModel;
    private $productModel;
    private $returnDetailModel;

    public function __construct() {
        $this->orderModel     = new Order();
        $this->orderItemModel = new OrderItem();
        $this->shipmentModel  = new Shipment();
        $this->designerModel  = new Designer();
        $this->productModel   = new Product();
        $this->returnDetailModel = new OrderReturnDetail();
    }

    // =========================================================================
    // LIST ALL ORDERS
    // =========================================================================
    public function index() {
        $this->checkRole('admin');

        $status   = $_GET['status']    ?? '';
        $payment  = $_GET['payment']   ?? '';
        $returnStatus = $_GET['return_status'] ?? '';
        $search   = $_GET['search']    ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';
        $page     = max(1, (int)($_GET['page'] ?? 1));
        $perPage  = 20;
        $offset   = ($page - 1) * $perPage;

        $filters = array_filter([
            'status'    => $status,
            'payment'   => $payment,
            'return_status' => $returnStatus,
            'search'    => $search,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]);

        $orders     = $this->orderModel->getFiltered($filters, $perPage, $offset);
        $totalCount = $this->orderModel->getFilteredCount($filters);
        $totalPages = ceil($totalCount / $perPage);
        $stats      = $this->orderModel->getOrderStats();

        $this->view('admin.orders.index', [
            'orders'      => $orders,
            'stats'       => $stats,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalCount'  => $totalCount,
            'status'      => $status,
            'payment'     => $payment,
            'returnStatus' => $returnStatus,
            'search'      => $search,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    // =========================================================================
    // SHOW ORDER DETAIL (with shipment panel)
    // =========================================================================
     public function show($id) {
        $this->checkRole('admin');
 
        $id    = (int) $id;
        $order = $this->orderModel->getOrderDetails($id);
 
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/admin/orders');
            return;
        }
 
        $items = $this->orderItemModel->getOrderItems($id);
 
        // Shipment record (if already created)
        $shipment = $this->shipmentModel->getByOrderId($id);
        $returnDetail  = $this->returnDetailModel->getByOrderId($id);
 
        // Estimate weight from items
        $estimatedWeight = 0.5;
        if (!empty($items)) {
            $totalQty = 0;
            foreach ($items as $item) {
                $totalQty += (int)($item['quantity'] ?? 1);
            }
            $estimatedWeight = round(max(0.5, $totalQty * 0.5), 1);
        }
 
        $this->view('admin.orders.show', [
            'order'           => $order,
            'items'           => $items,
            'shipment'        => $shipment,
            'estimatedWeight' => $estimatedWeight,
            'return_detail'   => $returnDetail,
            'csrf_token'      => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // UPDATE ORDER STATUS — AJAX POST
    // =========================================================================
    public function updateStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('order_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $validStatuses = ['pending','confirmed','processing','shipped','delivered','cancelled','returned'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid status']);
        }

        $result = $this->orderModel->updateStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Order status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update status']);
    }

    // =========================================================================
    // UPDATE PAYMENT STATUS — AJAX POST
    // =========================================================================
    public function updatePayment($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('payment_status');
        $txnId     = trim($this->input('transaction_id') ?? '');

        $validStatuses = ['pending','paid','failed','refunded'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid payment status']);
        }

        $result = $this->orderModel->updatePaymentStatus($id, $newStatus, $txnId ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Payment status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update payment status']);
    }


    public function updateReturnStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('return_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $valid = [
            'return_requested', 'return_under_review', 'return_approved', 'return_rejected',
            'return_pickup_scheduled', 'return_pickup_failed', 'return_picked_up',
            'return_in_transit', 'return_received',
            'qc_in_progress', 'qc_passed', 'qc_failed',
            'refund_initiated', 'refund_completed',
        ];
        if (!in_array($newStatus, $valid, true)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid return status']);
        }

        // Only allow if a return was started
        if (($order['return_status'] ?? 'none') === 'none' && $newStatus !== 'return_requested') {
            $this->jsonResponse(['success' => false, 'message' => 'No return request exists for this order']);
        }

        $result = $this->orderModel->updateReturnStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $labels = [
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
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Return status updated to ' . ($labels[$newStatus] ?? $newStatus),
                'new_status' => $newStatus,
                'label'      => $labels[$newStatus] ?? $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update return status']);
    }


    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================
    private function jsonResponse(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}


*/



/*
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\OrderItem;
use Models\Shipment;
use Models\Designer;
use Models\Product;
use Models\OrderReturnDetail;
use Models\Setting;
use helpers\RazorpayClient;

class OrderController extends Controller {
    private $orderModel;
    private $orderItemModel;
    private $shipmentModel;
    private $designerModel;
    private $productModel;
    private $returnDetailModel;
    private $settingModel;

    public function __construct() {
        $this->orderModel     = new Order();
        $this->orderItemModel = new OrderItem();
        $this->shipmentModel  = new Shipment();
        $this->designerModel  = new Designer();
        $this->productModel   = new Product();
        $this->returnDetailModel = new OrderReturnDetail();
        $this->settingModel   = new Setting();
    }

    // =========================================================================
    // LIST ALL ORDERS
    // =========================================================================
    public function index() {
        $this->checkRole('admin');

        $status   = $_GET['status']    ?? '';
        $payment  = $_GET['payment']   ?? '';
        $returnStatus = $_GET['return_status'] ?? '';
        $search   = $_GET['search']    ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';
        $page     = max(1, (int)($_GET['page'] ?? 1));
        $perPage  = 20;
        $offset   = ($page - 1) * $perPage;

        $filters = array_filter([
            'status'    => $status,
            'payment'   => $payment,
            'return_status' => $returnStatus,
            'search'    => $search,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]);

        $orders     = $this->orderModel->getFiltered($filters, $perPage, $offset);
        $totalCount = $this->orderModel->getFilteredCount($filters);
        $totalPages = ceil($totalCount / $perPage);
        $stats      = $this->orderModel->getOrderStats();

        $this->view('admin.orders.index', [
            'orders'      => $orders,
            'stats'       => $stats,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalCount'  => $totalCount,
            'status'      => $status,
            'payment'     => $payment,
            'returnStatus' => $returnStatus,
            'search'      => $search,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    // =========================================================================
    // SHOW ORDER DETAIL (with shipment panel)
    // =========================================================================
     public function show($id) {
        $this->checkRole('admin');
 
        $id    = (int) $id;
        $order = $this->orderModel->getOrderDetails($id);
 
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/admin/orders');
            return;
        }
 
        $items = $this->orderItemModel->getOrderItems($id);
 
        // Shipment record (if already created)
        $shipment = $this->shipmentModel->getByOrderId($id);
        $returnDetail  = $this->returnDetailModel->getByOrderId($id);
 
        // Estimate weight from items
        $estimatedWeight = 0.5;
        if (!empty($items)) {
            $totalQty = 0;
            foreach ($items as $item) {
                $totalQty += (int)($item['quantity'] ?? 1);
            }
            $estimatedWeight = round(max(0.5, $totalQty * 0.5), 1);
        }
 
        $this->view('admin.orders.show', [
            'order'           => $order,
            'items'           => $items,
            'shipment'        => $shipment,
            'estimatedWeight' => $estimatedWeight,
            'return_detail'   => $returnDetail,
            'csrf_token'      => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // UPDATE ORDER STATUS — AJAX POST
    // =========================================================================
    public function updateStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('order_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $validStatuses = ['pending','confirmed','processing','awaiting_balance_payment','shipped','delivered','cancelled','returned'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid status']);
        }

        $result = $this->orderModel->updateStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Order status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update status']);
    }

    // =========================================================================
    // UPDATE PAYMENT STATUS — AJAX POST
    // =========================================================================
    public function updatePayment($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('payment_status');
        $txnId     = trim($this->input('transaction_id') ?? '');

        $validStatuses = ['pending','paid','failed','refunded'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid payment status']);
        }

        $result = $this->orderModel->updatePaymentStatus($id, $newStatus, $txnId ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Payment status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update payment status']);
    }


    public function updateReturnStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('return_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $valid = [
            'return_requested', 'return_under_review', 'return_approved', 'return_rejected',
            'return_pickup_scheduled', 'return_pickup_failed', 'return_picked_up',
            'return_in_transit', 'return_received',
            'qc_in_progress', 'qc_passed', 'qc_failed',
            'refund_initiated', 'refund_completed',
        ];
        if (!in_array($newStatus, $valid, true)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid return status']);
        }

        // Only allow if a return was started
        if (($order['return_status'] ?? 'none') === 'none' && $newStatus !== 'return_requested') {
            $this->jsonResponse(['success' => false, 'message' => 'No return request exists for this order']);
        }

        $result = $this->orderModel->updateReturnStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $labels = [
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
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Return status updated to ' . ($labels[$newStatus] ?? $newStatus),
                'new_status' => $newStatus,
                'label'      => $labels[$newStatus] ?? $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update return status']);
    }

    // =========================================================================
    // MARK PRODUCTION COMPLETE — custom orders only.
    // Bumps status to 'awaiting_balance_payment', generates the balance
    // Razorpay link, and emails it to the customer.
    // =========================================================================
    public function completeProduction($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/admin/orders');
            return;
        }
        if (!$order['is_custom_order']) {
            $_SESSION['error'] = 'This action only applies to custom orders.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if (!empty($order['production_completed_at'])) {
            $_SESSION['error'] = 'Production was already marked complete for this order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if ($order['payment_status'] !== 'paid') {
            $_SESSION['error'] = 'Cannot mark production complete before the advance payment is received.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        $this->orderModel->update($id, [
            'production_completed_at' => date('Y-m-d H:i:s'),
            'order_status'            => 'awaiting_balance_payment',
            'updated_at'              => date('Y-m-d H:i:s'),
        ]);

        $order = $this->orderModel->find($id); // reload with the fresh fields

        if ((float) $order['balance_amount'] <= 0) {
            $_SESSION['success'] = 'Production marked complete. No balance is due on this order — you can proceed to shipment.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        try {
            $this->generateBalanceLink($order);
            $_SESSION['success'] = 'Production marked complete. Balance payment link has been sent to the customer.';
        } catch (\Throwable $e) {
            error_log('Balance payment link generation failed for order ' . $id . ': ' . $e->getMessage());
            $_SESSION['error'] = "Production marked complete, but the balance payment link failed: {$e->getMessage()}. Use \"Resend Balance Link\" once fixed.";
        }

        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // RESEND BALANCE PAYMENT LINK — manual retry if the automatic one
    // (in completeProduction) failed, or if the customer needs a fresh link.
    // =========================================================================
    public function resendBalanceLink($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order || !$order['is_custom_order']) {
            $_SESSION['error'] = 'Order not found or not a custom order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if (empty($order['production_completed_at'])) {
            $_SESSION['error'] = 'Mark production complete first.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if (!empty($order['balance_collected_at'])) {
            $_SESSION['success'] = 'Balance has already been collected on this order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        try {
            $this->generateBalanceLink($order);
            $_SESSION['success'] = 'Balance payment link regenerated and sent to the customer.';
        } catch (\Throwable $e) {
            error_log('Resend balance link failed for order ' . $id . ': ' . $e->getMessage());
            $_SESSION['error'] = 'Failed to generate payment link: ' . $e->getMessage();
        }

        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // MARK BALANCE COLLECTED MANUALLY (e.g. COD at delivery)
    // =========================================================================
    public function markBalanceCollected($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order || !$order['is_custom_order']) {
            $_SESSION['error'] = 'Order not found or not a custom order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        $this->orderModel->update($id, [
            'balance_collected_at' => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);

        $_SESSION['success'] = 'Balance marked as collected. You can now create the shipment.';
        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================
    private function jsonResponse(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

   
    private function generateBalanceLink(array $order): void {
        $settings = $this->settingModel->getAllAsArray();
        $siteName = $settings['site_name'] ?? 'ALTmod';
        $amount   = (float) $order['balance_amount'];

        $callbackUrl = BASE_URL . '/custom-design/payment-callback/' . $order['id'];

        $link = RazorpayClient::createPaymentLink(
            $amount,
            "Balance payment — Order #{$order['order_number']} ({$siteName})",
            [
                'name'    => $order['full_name'],
                'email'   => $order['email'],
                'contact' => $order['phone'],
            ],
            $order['order_number'] . '-BAL',
            $callbackUrl
        );

        $this->orderModel->update((int) $order['id'], [
            'razorpay_payment_link_id'  => $link['id'],
            'razorpay_payment_link_url' => $link['short_url'],
            'updated_at'                => date('Y-m-d H:i:s'),
        ]);

        $order['razorpay_payment_link_url'] = $link['short_url'];

        try {
            $html = renderEmailTemplate('components/emails/advance-payment-link', [
                'order'       => $order,
                'request'     => [], // template doesn't actually read this key
                'amount'      => $amount,
                'label'       => 'Balance payment',
                'paymentLink' => $link['short_url'],
                'settings'    => $settings,
                'siteName'    => $siteName,
            ]);

            sendEmail(
                $order['email'] ?: '',
                $order['full_name'],
                "Balance payment link for your order #{$order['order_number']}",
                $html
            );
        } catch (\Throwable $e) {
            error_log('Balance payment link email failed for order ' . $order['id'] . ': ' . $e->getMessage());
        }
    }
}



*/



namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\OrderItem;
use Models\Shipment;
use Models\Designer;
use Models\Product;
use Models\OrderReturnDetail;
use Models\Setting;
use helpers\RazorpayClient;

class OrderController extends Controller {
    private $orderModel;
    private $orderItemModel;
    private $shipmentModel;
    private $designerModel;
    private $productModel;
    private $returnDetailModel;
    private $settingModel;

    public function __construct() {
        $this->orderModel     = new Order();
        $this->orderItemModel = new OrderItem();
        $this->shipmentModel  = new Shipment();
        $this->designerModel  = new Designer();
        $this->productModel   = new Product();
        $this->returnDetailModel = new OrderReturnDetail();
        $this->settingModel   = new Setting();
    }

    // =========================================================================
    // LIST ALL ORDERS
    // =========================================================================
    public function index() {
        $this->checkRole('admin');

        $status   = $_GET['status']    ?? '';
        $payment  = $_GET['payment']   ?? '';
        $returnStatus = $_GET['return_status'] ?? '';
        $search   = $_GET['search']    ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';
        $page     = max(1, (int)($_GET['page'] ?? 1));
        $perPage  = 20;
        $offset   = ($page - 1) * $perPage;

        $filters = array_filter([
            'status'    => $status,
            'payment'   => $payment,
            'return_status' => $returnStatus,
            'search'    => $search,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]);

        $orders     = $this->orderModel->getFiltered($filters, $perPage, $offset);
        $totalCount = $this->orderModel->getFilteredCount($filters);
        $totalPages = ceil($totalCount / $perPage);
        $stats      = $this->orderModel->getOrderStats();

        $this->view('admin.orders.index', [
            'orders'      => $orders,
            'stats'       => $stats,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalCount'  => $totalCount,
            'status'      => $status,
            'payment'     => $payment,
            'returnStatus' => $returnStatus,
            'search'      => $search,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    // =========================================================================
    // SHOW ORDER DETAIL (with shipment panel)
    // =========================================================================
     public function show($id) {
        $this->checkRole('admin');
 
        $id    = (int) $id;
        $order = $this->orderModel->getOrderDetails($id);
 
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/admin/orders');
            return;
        }
 
        $items = $this->orderItemModel->getOrderItems($id);
 
        // Shipment record (if already created)
        $shipment = $this->shipmentModel->getByOrderId($id);
        $returnDetail  = $this->returnDetailModel->getByOrderId($id);
 
        // Estimate weight from items
        $estimatedWeight = 0.5;
        if (!empty($items)) {
            $totalQty = 0;
            foreach ($items as $item) {
                $totalQty += (int)($item['quantity'] ?? 1);
            }
            $estimatedWeight = round(max(0.5, $totalQty * 0.5), 1);
        }
 
        $this->view('admin.orders.show', [
            'order'           => $order,
            'items'           => $items,
            'shipment'        => $shipment,
            'estimatedWeight' => $estimatedWeight,
            'return_detail'   => $returnDetail,
            'csrf_token'      => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // UPDATE ORDER STATUS — AJAX POST
    // =========================================================================
    public function updateStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('order_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $validStatuses = ['pending','confirmed','processing','awaiting_balance_payment','shipped','delivered','cancelled','returned'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid status']);
        }

        $result = $this->orderModel->updateStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Order status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update status']);
    }

    // =========================================================================
    // UPDATE PAYMENT STATUS — AJAX POST
    // =========================================================================
    public function updatePayment($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('payment_status');
        $txnId     = trim($this->input('transaction_id') ?? '');

        $validStatuses = ['pending','paid','failed','refunded'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid payment status']);
        }

        $result = $this->orderModel->updatePaymentStatus($id, $newStatus, $txnId ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Payment status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update payment status']);
    }


    public function updateReturnStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('return_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $valid = [
            'return_requested', 'return_under_review', 'return_approved', 'return_rejected',
            'return_pickup_scheduled', 'return_pickup_failed', 'return_picked_up',
            'return_in_transit', 'return_received',
            'qc_in_progress', 'qc_passed', 'qc_failed',
            'refund_initiated', 'refund_completed',
        ];
        if (!in_array($newStatus, $valid, true)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid return status']);
        }

        // Only allow if a return was started
        if (($order['return_status'] ?? 'none') === 'none' && $newStatus !== 'return_requested') {
            $this->jsonResponse(['success' => false, 'message' => 'No return request exists for this order']);
        }

        $result = $this->orderModel->updateReturnStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $labels = [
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
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Return status updated to ' . ($labels[$newStatus] ?? $newStatus),
                'new_status' => $newStatus,
                'label'      => $labels[$newStatus] ?? $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update return status']);
    }

    // =========================================================================
    // MARK ADVANCE RECEIVED MANUALLY — override for when the Razorpay
    // webhook hasn't fired (misconfigured webhook, delayed delivery, etc.)
    // but the admin has confirmed the payment in the Razorpay dashboard.
    // Without this, the pipeline is stuck waiting on the webhook forever.
    // =========================================================================
    public function markAdvancePaid($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order || !$order['is_custom_order']) {
            $_SESSION['error'] = 'Order not found or not a custom order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if ($order['payment_status'] === 'paid') {
            $_SESSION['success'] = 'Advance was already marked as received.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        $this->orderModel->update($id, [
            'payment_status' => 'paid',
            'paid_at'        => date('Y-m-d H:i:s'),
            'order_status'   => 'processing',
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);

        $_SESSION['success'] = 'Advance marked as received. You can now mark production complete once ready.';
        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // MARK PRODUCTION COMPLETE — custom orders only.
    // Bumps status to 'awaiting_balance_payment', generates the balance
    // Razorpay link, and emails it to the customer.
    // =========================================================================
    public function completeProduction($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/admin/orders');
            return;
        }
        if (!$order['is_custom_order']) {
            $_SESSION['error'] = 'This action only applies to custom orders.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if (!empty($order['production_completed_at'])) {
            $_SESSION['error'] = 'Production was already marked complete for this order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if ($order['payment_status'] !== 'paid') {
            $_SESSION['error'] = 'Cannot mark production complete before the advance payment is received.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        $this->orderModel->update($id, [
            'production_completed_at' => date('Y-m-d H:i:s'),
            'order_status'            => 'awaiting_balance_payment',
            'updated_at'              => date('Y-m-d H:i:s'),
        ]);

        $order = $this->orderModel->find($id); // reload with the fresh fields

        if ((float) $order['balance_amount'] <= 0) {
            $_SESSION['success'] = 'Production marked complete. No balance is due on this order — you can proceed to shipment.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        try {
            $this->generateBalanceLink($order);
            $_SESSION['success'] = 'Production marked complete. Balance payment link has been sent to the customer.';
        } catch (\Throwable $e) {
            error_log('Balance payment link generation failed for order ' . $id . ': ' . $e->getMessage());
            $_SESSION['error'] = "Production marked complete, but the balance payment link failed: {$e->getMessage()}. Use \"Resend Balance Link\" once fixed.";
        }

        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // RESEND ADVANCE PAYMENT LINK — regenerate directly from the order page.
    // (Separate from CustomizationRequestController::resendPaymentLink(),
    // which is keyed by customization-request id rather than order id.)
    // =========================================================================
    public function resendPaymentLink($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order || !$order['is_custom_order']) {
            $_SESSION['error'] = 'Order not found or not a custom order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if ($order['payment_status'] === 'paid') {
            $_SESSION['success'] = 'Advance has already been received on this order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        try {
            $this->generateAdvanceLink($order);
            $_SESSION['success'] = 'Advance payment link regenerated and sent to the customer.';
        } catch (\Throwable $e) {
            error_log('Resend advance link failed for order ' . $id . ': ' . $e->getMessage());
            $_SESSION['error'] = 'Failed to generate payment link: ' . $e->getMessage();
        }

        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // RESEND BALANCE PAYMENT LINK — manual retry if the automatic one
    // (in completeProduction) failed, or if the customer needs a fresh link.
    // =========================================================================
    public function resendBalanceLink($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order || !$order['is_custom_order']) {
            $_SESSION['error'] = 'Order not found or not a custom order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if (empty($order['production_completed_at'])) {
            $_SESSION['error'] = 'Mark production complete first.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }
        if (!empty($order['balance_collected_at'])) {
            $_SESSION['success'] = 'Balance has already been collected on this order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        try {
            $this->generateBalanceLink($order);
            $_SESSION['success'] = 'Balance payment link regenerated and sent to the customer.';
        } catch (\Throwable $e) {
            error_log('Resend balance link failed for order ' . $id . ': ' . $e->getMessage());
            $_SESSION['error'] = 'Failed to generate payment link: ' . $e->getMessage();
        }

        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // MARK BALANCE COLLECTED MANUALLY (e.g. COD at delivery)
    // =========================================================================
    public function markBalanceCollected($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $id    = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order || !$order['is_custom_order']) {
            $_SESSION['error'] = 'Order not found or not a custom order.';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        $this->orderModel->update($id, [
            'balance_collected_at' => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);

        $_SESSION['success'] = 'Balance marked as collected. You can now create the shipment.';
        $this->redirect('/admin/orders/' . $id);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================
    private function jsonResponse(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Generate a Razorpay payment link for the outstanding ADVANCE amount,
     * save it onto the order, and email it to the customer. Used when the
     * original advance link (created at conversion time, in
     * CustomizationRequestController::convert()) needs to be regenerated —
     * e.g. it expired, or the customer lost it.
     */
    private function generateAdvanceLink(array $order): void {
        $this->sendPaymentLinkEmail($order, (float) $order['advance_amount'], 'Advance payment', $order['order_number']);
    }

    /**
     * Generate a Razorpay payment link for the outstanding BALANCE amount,
     * save it onto the order, and email it to the customer. Mirrors the
     * advance-payment link logic in Admin\CustomizationRequestController —
     * kept separate here since this fires from the order detail page after
     * production is complete, not from the conversion flow.
     */
    private function generateBalanceLink(array $order): void {
        $this->sendPaymentLinkEmail($order, (float) $order['balance_amount'], 'Balance payment', $order['order_number'] . '-BAL');
    }

    /**
     * Shared implementation for both generateAdvanceLink() and
     * generateBalanceLink() — creates the Razorpay link, saves it on the
     * order, and emails the customer.
     */
    private function sendPaymentLinkEmail(array $order, float $amount, string $label, string $referenceId): void {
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
            $referenceId,
            $callbackUrl
        );

        $this->orderModel->update((int) $order['id'], [
            'razorpay_payment_link_id'  => $link['id'],
            'razorpay_payment_link_url' => $link['short_url'],
            'updated_at'                => date('Y-m-d H:i:s'),
        ]);

        $order['razorpay_payment_link_url'] = $link['short_url'];

        try {
            $html = renderEmailTemplate('components/emails/advance-payment-link', [
                'order'       => $order,
                'request'     => [], // template doesn't actually read this key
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
            error_log("Payment link email ({$label}) failed for order " . $order['id'] . ': ' . $e->getMessage());
        }
    }
}