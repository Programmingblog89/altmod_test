<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\Shipment;
use Models\Product;
use Services\EShipzService;

class ShipmentController extends Controller {

    private const FROM_NAME    = 'Altmod Fashion';
    private const FROM_ADDRESS = 'IDT Campus, Bela Road, Mithanpura Chowk';
    private const FROM_CITY    = 'Muzaffarpur';
    private const FROM_STATE   = 'Bihar';
    private const FROM_PINCODE = '842002';
    private const FROM_PHONE   = '9199873066';

    private $orderModel;
    private $shipmentModel;
    private $productModel;
    private $shippingService;

    public function __construct() {
        $this->orderModel      = new Order();
        $this->shipmentModel   = new Shipment();
        $this->productModel    = new Product();
        $this->shippingService = new EShipzService();
    }

    // =========================================================================
    // CREATE SHIPMENT
    // Route: POST /admin/shipments/create/{orderId}
    // =========================================================================

    public function create($orderId) {
        $this->checkRole('admin');

        $orderId = (int)$orderId;
        $order   = $this->orderModel->getOrderDetails($orderId);

        if (!$order) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/admin/orders');
            return;
        }

        // Already shipped?
        $existing = $this->shipmentModel->getByOrderId($orderId);
        if ($existing) {
            $_SESSION['error'] = 'Shipment already created. AWB: ' . ($existing['awb_number'] ?? 'N/A');
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        $items    = $order['items'] ?? [];
        $weightKg = isset($_POST['weight_kg']) && (float)$_POST['weight_kg'] > 0
            ? (float)$_POST['weight_kg']
            : $this->estimateWeight($items);

        // ── Call eShipz — no designer needed, uses fixed pickup ───────────
        $result = $this->shippingService->createShipment($order, $items, $weightKg);

        if (!$result['success']) {
            $errMsg = $result['message'] ?? 'Unknown eShipz error';
            error_log('[ShipmentController] createShipment failed: ' . $errMsg);
            $_SESSION['error'] = 'eShipz API error: ' . $errMsg;
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── Save to DB ────────────────────────────────────────────────────
        $shipmentId = $this->shipmentModel->createShipment([
            'order_id'            => $orderId,
            'eshipz_shipment_id'  => $result['eshipz_shipment_id'],
            'awb_number'          => $result['awb_number'],
            'carrier'             => 'bluedart',
            'slug'                => 'bluedart',
            'service_type'        => $result['service_type'],
            'is_cod'              => $result['is_cod'] ? 1 : 0,
            'label_url'           => $result['label_url'],
            'tracking_url'        => $result['tracking_url'],
            'status'              => $result['status'] ?? 'created',
            // Fixed AltMod pickup details
            'ship_from_name'      => self::FROM_NAME,
            'ship_from_address'   => self::FROM_ADDRESS,
            'ship_from_city'      => self::FROM_CITY,
            'ship_from_state'     => self::FROM_STATE,
            'ship_from_pincode'   => self::FROM_PINCODE,
            'ship_from_phone'     => self::FROM_PHONE,
            // Customer delivery details from order
            'ship_to_name'        => $order['full_name']     ?? '',
            'ship_to_address'     => $order['address_line1'] ?? '',
            'ship_to_city'        => $order['city']          ?? '',
            'ship_to_state'       => $order['state']         ?? '',
            'ship_to_pincode'     => $order['pincode']       ?? '',
            'ship_to_phone'       => $order['phone']         ?? '',
            'weight_kg'           => $weightKg,
            'customer_reference'  => $order['order_number'],
            'eshipz_response'     => json_encode($result['raw'] ?? []),
            'created_by'          => $_SESSION['user_id'],
        ]);

        if (!$shipmentId) {
            $awb = $result['awb_number'] ?? 'N/A';
            error_log('[ShipmentController] DB save failed. AWB: ' . $awb);
            $_SESSION['error'] = 'Shipment created on BlueDart (AWB: ' . $awb .
                                 ') but failed to save locally. Note this AWB manually.';
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── Update order ──────────────────────────────────────────────────
        $this->orderModel->update($orderId, [
            'order_status' => 'shipped',
            'awb_number'   => $result['awb_number'],
            'shipped_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        $awb = $result['awb_number'] ?? 'N/A';
        $_SESSION['success'] = '✅ Shipment created! AWB: ' . $awb . '. Order marked as Shipped.' .
                               ($result['label_url'] ? ' Label ready to print.' : '');

        $this->redirect('/admin/orders/' . $orderId);
    }

    // =========================================================================
    // CHECK PINCODE SERVICEABILITY — AJAX
    // Route: GET /admin/shipments/check-pincode?from=XXXXXX&to=XXXXXX
    // =========================================================================

    public function checkPincode() {
        $this->checkRole('admin');
        header('Content-Type: application/json');

        // from pin is ignored — always uses AltMod fixed pincode internally
        $to = preg_replace('/\s+/', '', trim($_GET['to'] ?? ''));

        if (!preg_match('/^\d{6}$/', $to)) {
            echo json_encode(['success' => false, 'serviceable' => true, 'message' => 'Invalid pincode.']);
            exit;
        }

        $result = $this->shippingService->checkPincode('842002', $to);
        echo json_encode($result);
        exit;
    }

    // =========================================================================
    // SYNC AWB — for existing shipments without AWB
    // Route: GET /admin/shipments/sync-awb/{shipmentId}
    // =========================================================================

    public function syncAwb($shipmentId) {
        $this->checkRole('admin');

        $shipmentId = (int)$shipmentId;
        $shipment   = $this->shipmentModel->find($shipmentId);

        if (!$shipment) {
            $_SESSION['error'] = 'Shipment not found.';
            $this->redirect('/admin/orders');
            return;
        }

        if (!empty($shipment['awb_number'])) {
            $_SESSION['success'] = 'AWB already exists: ' . $shipment['awb_number'];
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        $fetched = null;

        // Try by eshipz_shipment_id first
        if (!empty($shipment['eshipz_shipment_id'])) {
            $fetched = $this->shippingService->fetchAwbPublic($shipment['eshipz_shipment_id']);
        }

        // Fallback: try by customer_reference (order number)
        if (empty($fetched['awb_number']) && !empty($shipment['customer_reference'])) {
            $fetched = $this->shippingService->fetchAwbByReferencePublic($shipment['customer_reference']);
        }

        if (!empty($fetched['awb_number'])) {
            $trackingUrl = $fetched['tracking_url']
                ?? 'https://www.bluedart.com/web/guest/trackdartresult?trackFor=0&trackNum=' . $fetched['awb_number'];

            $updateData = [
                'awb_number'   => $fetched['awb_number'],
                'label_url'    => $fetched['label_url']   ?? $shipment['label_url'],
                'tracking_url' => $trackingUrl,
                'status'       => $fetched['status']      ?? $shipment['status'],
                'updated_at'   => date('Y-m-d H:i:s'),
            ];

            if (empty($shipment['eshipz_shipment_id']) && !empty($fetched['raw']['order_id'])) {
                $updateData['eshipz_shipment_id'] = $fetched['raw']['order_id'];
            }

            $this->shipmentModel->update($shipmentId, $updateData);

            $this->orderModel->update($shipment['order_id'], [
                'awb_number' => $fetched['awb_number'],
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $_SESSION['success'] = '✅ AWB synced: ' . $fetched['awb_number'];
        } else {
            $_SESSION['error'] = 'Could not retrieve AWB from eShipz. Check dashboard for: '
                                 . ($shipment['customer_reference'] ?? 'N/A');
        }

        $this->redirect('/admin/orders/' . $shipment['order_id']);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    private function estimateWeight(array $items): float {
        $total = 0;
        foreach ($items as $item) {
            $total += (int)($item['quantity'] ?? 1) * 0.5;
        }
        return max(0.5, round($total, 1));
    }
}