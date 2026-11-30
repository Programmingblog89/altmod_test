<?php

/*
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
    private const FROM_PHONE   = '9229261113';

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

        $existing = $this->shipmentModel->getByOrderId($orderId);
        if ($existing) {
            $_SESSION['error'] = 'Shipment already created. AWB: ' . ($existing['awb_number'] ?? 'N/A');
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        $items = $order['items'] ?? [];

        // ── Package weight ────────────────────────────────────────────────
        $weightKg = isset($_POST['weight_kg']) && (float)$_POST['weight_kg'] > 0
            ? (float)$_POST['weight_kg']
            : $this->estimateWeight($items);

        // ── Box dimensions from admin form ────────────────────────────────
        $dimLength = isset($_POST['dim_length']) && (float)$_POST['dim_length'] > 0
            ? (float)$_POST['dim_length'] : 25;
        $dimWidth  = isset($_POST['dim_width'])  && (float)$_POST['dim_width']  > 0
            ? (float)$_POST['dim_width']  : 20;
        $dimHeight = isset($_POST['dim_height']) && (float)$_POST['dim_height'] > 0
            ? (float)$_POST['dim_height'] : 5;

        $dimension = [
            'length' => $dimLength,
            'width'  => $dimWidth,
            'height' => $dimHeight,
            'unit'   => 'cm',
        ];

        // Human-readable string for DB storage e.g. "25×20×5"
        $dimensionStr = $dimLength . '×' . $dimWidth . '×' . $dimHeight;

        $volWeight = round(($dimLength * $dimWidth * $dimHeight) / 5000, 3);
        $billed    = max($weightKg, $volWeight);

        error_log('[ShipmentController] Order=' . $order['order_number'] .
                  ' Weight=' . $weightKg . 'KG Dims=' . $dimensionStr .
                  'cm VolWeight=' . $volWeight . 'KG BilledWeight=' . $billed . 'KG');

        // ── Call eShipz ───────────────────────────────────────────────────
        $result = $this->shippingService->createShipment($order, $items, $weightKg, $dimension);

        if (!$result['success']) {
            $errMsg = $result['message'] ?? 'Unknown eShipz error';
            error_log('[ShipmentController] createShipment failed: ' . $errMsg);
            $_SESSION['error'] = 'eShipz API error: ' . $errMsg;
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── Save to DB — includes dimensions ──────────────────────────────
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
            'ship_from_name'      => self::FROM_NAME,
            'ship_from_address'   => self::FROM_ADDRESS,
            'ship_from_city'      => self::FROM_CITY,
            'ship_from_state'     => self::FROM_STATE,
            'ship_from_pincode'   => self::FROM_PINCODE,
            'ship_from_phone'     => self::FROM_PHONE,
            'ship_to_name'        => $order['full_name']     ?? '',
            'ship_to_address'     => $order['address_line1'] ?? '',
            'ship_to_city'        => $order['city']          ?? '',
            'ship_to_state'       => $order['state']         ?? '',
            'ship_to_pincode'     => $order['pincode']       ?? '',
            'ship_to_phone'       => $order['phone']         ?? '',
            'weight_kg'           => $weightKg,
            'dimensions'          => $dimensionStr,     // ← saved to DB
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
    // =========================================================================

    public function checkPincode() {
        $this->checkRole('admin');
        header('Content-Type: application/json');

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
    // SYNC AWB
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

        if (!empty($shipment['eshipz_shipment_id'])) {
            $fetched = $this->shippingService->fetchAwbPublic($shipment['eshipz_shipment_id']);
        }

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

            if (empty($shipment['eshipz_shipment_id']) && !empty($fetched['eshipz_order_id'])) {
                $updateData['eshipz_shipment_id'] = $fetched['eshipz_order_id'];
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
    // PRIVATE
    // =========================================================================

    private function estimateWeight(array $items): float {
        $total = 0;
        foreach ($items as $item) {
            $total += (int)($item['quantity'] ?? 1) * 0.3;
        }
        return max(0.3, round($total, 3));
    }
}

*/


namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\Shipment;
use Services\EShipzService;

class ShipmentController extends Controller {

    private const FROM_NAME    = 'AltMod Fashion';
    private const FROM_ADDRESS = 'IDT Campus, Bela Road, Mithanpura Chowk';
    private const FROM_CITY    = 'Muzaffarpur';
    private const FROM_STATE   = 'Bihar';
    private const FROM_PINCODE = '842002';
    private const FROM_PHONE   = '9229261113';

    private $orderModel;
    private $shipmentModel;
    private $shippingService;

    public function __construct() {
        $this->orderModel      = new Order();
        $this->shipmentModel   = new Shipment();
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

        // ── Already shipped? ──────────────────────────────────────────────
        $existing = $this->shipmentModel->getByOrderId($orderId);
        if ($existing) {
            $_SESSION['error'] = 'Shipment already created for this order. AWB: ' .
                                 ($existing['awb_number'] ?? 'N/A');
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        $items = $order['items'] ?? [];

        // ── Package weight (exact float, no rounding) ─────────────────────
        $weightKg = isset($_POST['weight_kg']) && (float)$_POST['weight_kg'] > 0
            ? (float)$_POST['weight_kg']
            : $this->estimateWeight($items);

        // ── Box dimensions from admin form ────────────────────────────────
        $dimLength = isset($_POST['dim_length']) && (float)$_POST['dim_length'] > 0
            ? (float)$_POST['dim_length'] : 25;
        $dimWidth  = isset($_POST['dim_width'])  && (float)$_POST['dim_width']  > 0
            ? (float)$_POST['dim_width']  : 20;
        $dimHeight = isset($_POST['dim_height']) && (float)$_POST['dim_height'] > 0
            ? (float)$_POST['dim_height'] : 5;

        $dimension    = ['length' => $dimLength, 'width' => $dimWidth, 'height' => $dimHeight, 'unit' => 'cm'];
        $dimensionStr = $dimLength . '×' . $dimWidth . '×' . $dimHeight;

        $volWeight = round(($dimLength * $dimWidth * $dimHeight) / 5000, 3);
        $billed    = max($weightKg, $volWeight);

        error_log('[ShipmentController] Order=' . $order['order_number'] .
                  ' Weight=' . $weightKg . ' Dims=' . $dimensionStr .
                  ' Vol=' . $volWeight . ' Billed=' . $billed);

        // ── Call eShipz ───────────────────────────────────────────────────
        $result = $this->shippingService->createShipment($order, $items, $weightKg, $dimension);

        error_log('[ShipmentController] eShipz result: ' . json_encode([
            'success'            => $result['success'],
            'awb_number'         => $result['awb_number'] ?? null,
            'eshipz_shipment_id' => $result['eshipz_shipment_id'] ?? null,
            'message'            => $result['message'] ?? null,
        ]));

        // ── HARD STOP: do not insert if API failed ────────────────────────
        if (!$result['success']) {
            $_SESSION['error'] = 'eShipz API error: ' . ($result['message'] ?? 'Unknown error');
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── HARD STOP: do not insert if no eShipz order ID returned ───────
        // This means eShipz did not actually create a shipment
        if (empty($result['eshipz_shipment_id'])) {
            error_log('[ShipmentController] No eshipz_shipment_id returned — not saving to DB');
            $_SESSION['error'] = 'Shipment was not confirmed by eShipz (no shipment ID returned). ' .
                                 'Check eShipz dashboard before trying again.';
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── DUPLICATE CHECK: ensure this eShipz shipment ID is not already saved ──
        // Prevents duplicate rows when admin clicks "Create" twice
        $duplicateCheck = $this->shipmentModel->findByEshipzId($result['eshipz_shipment_id']);
        if ($duplicateCheck) {
            error_log('[ShipmentController] Duplicate eshipz_shipment_id detected: ' .
                      $result['eshipz_shipment_id'] . ' — already linked to order_id=' .
                      $duplicateCheck['order_id']);
            $_SESSION['error'] = 'This shipment (ID: ' . $result['eshipz_shipment_id'] .
                                 ') is already recorded for another order. ' .
                                 'Please check eShipz dashboard.';
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── Save to DB ────────────────────────────────────────────────────
        $shipmentId = $this->shipmentModel->createShipment([
            'order_id'            => $orderId,
            'eshipz_shipment_id'  => $result['eshipz_shipment_id'],
            'awb_number'          => $result['awb_number'],   // may be null — syncable later
            'carrier'             => 'bluedart',
            'slug'                => 'bluedart',
            'service_type'        => $result['service_type'],
            'is_cod'              => $result['is_cod'] ? 1 : 0,
            'label_url'           => $result['label_url'],
            'tracking_url'        => $result['tracking_url'],
            'status'              => $result['status'] ?? 'created',
            'ship_from_name'      => self::FROM_NAME,
            'ship_from_address'   => self::FROM_ADDRESS,
            'ship_from_city'      => self::FROM_CITY,
            'ship_from_state'     => self::FROM_STATE,
            'ship_from_pincode'   => self::FROM_PINCODE,
            'ship_from_phone'     => self::FROM_PHONE,
            'ship_to_name'        => $order['full_name']     ?? '',
            'ship_to_address'     => $order['address_line1'] ?? '',
            'ship_to_city'        => $order['city']          ?? '',
            'ship_to_state'       => $order['state']         ?? '',
            'ship_to_pincode'     => $order['pincode']       ?? '',
            'ship_to_phone'       => $order['phone']         ?? '',
            'weight_kg'           => $weightKg,
            'dimensions'          => $dimensionStr,
            'customer_reference'  => $order['order_number'],
            'eshipz_response'     => json_encode($result['raw'] ?? []),
            'created_by'          => $_SESSION['user_id'],
        ]);

        if (!$shipmentId) {
            error_log('[ShipmentController] DB insert failed for order ' . $order['order_number']);
            $_SESSION['error'] = 'Shipment created on eShipz (ID: ' . $result['eshipz_shipment_id'] .
                                 ', AWB: ' . ($result['awb_number'] ?? 'pending') .
                                 ') but failed to save in database. Note these details manually.';
            $this->redirect('/admin/orders/' . $orderId);
            return;
        }

        // ── Update order status ───────────────────────────────────────────
        $this->orderModel->update($orderId, [
            'order_status' => 'shipped',
            'awb_number'   => $result['awb_number'],
            'shipped_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        // Build success message
        $awb = $result['awb_number'];
        if ($awb) {
            $_SESSION['success'] = '✅ Shipment created! AWB: ' . $awb .
                                   '. Order marked as Shipped.' .
                                   ($result['label_url'] ? ' Label ready to print.' : '');
        } else {
            $_SESSION['success'] = '✅ Shipment created on eShipz (ID: ' .
                                   $result['eshipz_shipment_id'] .
                                   '). AWB is being processed by BlueDart — use Sync AWB to retrieve it.';
        }

        $this->redirect('/admin/orders/' . $orderId);
    }

    // =========================================================================
    // CHECK PINCODE SERVICEABILITY — AJAX
    // =========================================================================

    public function checkPincode() {
        $this->checkRole('admin');
        header('Content-Type: application/json');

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
    // SYNC AWB — for shipments created without AWB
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

        // Try by eshipz_shipment_id first (most reliable — specific to this shipment)
        if (!empty($shipment['eshipz_shipment_id'])) {
            $fetched = $this->shippingService->fetchAwbPublic($shipment['eshipz_shipment_id']);
        }

        // Fallback: by customer_reference
        if (empty($fetched['awb_number']) && !empty($shipment['customer_reference'])) {
            $fetched = $this->shippingService->fetchAwbByReferencePublic($shipment['customer_reference']);
        }

        if (!empty($fetched['awb_number'])) {
            $trackingUrl = $fetched['tracking_url']
                ?? 'https://www.bluedart.com/web/guest/trackdartresult?trackFor=0&trackNum=' .
                   $fetched['awb_number'];

            $updateData = [
                'awb_number'   => $fetched['awb_number'],
                'label_url'    => $fetched['label_url']   ?? $shipment['label_url'],
                'tracking_url' => $trackingUrl,
                'status'       => $fetched['status']      ?? $shipment['status'],
                'updated_at'   => date('Y-m-d H:i:s'),
            ];

            if (empty($shipment['eshipz_shipment_id']) && !empty($fetched['eshipz_order_id'])) {
                $updateData['eshipz_shipment_id'] = $fetched['eshipz_order_id'];
            }

            $this->shipmentModel->update($shipmentId, $updateData);

            $this->orderModel->update($shipment['order_id'], [
                'awb_number' => $fetched['awb_number'],
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $_SESSION['success'] = '✅ AWB synced: ' . $fetched['awb_number'];
        } else {
            $_SESSION['error'] = 'Could not retrieve AWB. Check eShipz dashboard for: ' .
                                 ($shipment['customer_reference'] ?? 'N/A') .
                                 ' (eShipz ID: ' . ($shipment['eshipz_shipment_id'] ?? 'N/A') . ')';
        }

        $this->redirect('/admin/orders/' . $shipment['order_id']);
    }


    // =========================================================================
    // SCHEDULE PICKUP
    // Route: POST /admin/shipments/schedule-pickup/{shipmentId}
    // =========================================================================

    public function schedulePickup($shipmentId) {
        $this->checkRole('admin');

        $shipmentId = (int)$shipmentId;
        $shipment   = $this->shipmentModel->find($shipmentId);

        if (!$shipment) {
            $_SESSION['error'] = 'Shipment not found.';
            $this->redirect('/admin/orders');
            return;
        }

        if (empty($shipment['eshipz_shipment_id'])) {
            $_SESSION['error'] = 'Cannot schedule pickup — eShipz shipment ID is missing. Try Sync AWB first.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        // Read pickup date and time from POST
        $pickupDate = trim($_POST['pickup_date'] ?? '');
        $pickupTime = trim($_POST['pickup_time'] ?? '10:00');

        if (!$pickupDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $pickupDate)) {
            $_SESSION['error'] = 'Please select a valid pickup date.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        // Must not be in the past
        $pickupDatetime = $pickupDate . 'T' . $pickupTime . ':00';
        if (strtotime($pickupDatetime) < time()) {
            $_SESSION['error'] = 'Pickup date/time cannot be in the past.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        $result = $this->shippingService->schedulePickup(
            $shipment['eshipz_shipment_id'],
            $pickupDatetime
        );

        if ($result['success']) {
            // Update shipment status to reflect pickup scheduled
            $this->shipmentModel->update($shipmentId, [
                'status'     => 'pickup_scheduled',
                'pickup_scheduled_at' => date('Y-m-d H:i:s', strtotime($pickupDatetime)),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $_SESSION['success'] = '✅ Pickup scheduled for ' .
                                date('d M Y, h:i A', strtotime($pickupDatetime)) .
                                '. BlueDart will collect from Muzaffarpur.';
        } else {
            $_SESSION['error'] = 'Pickup scheduling failed: ' . ($result['message'] ?? 'Unknown error');
        }

        $this->redirect('/admin/orders/' . $shipment['order_id']);
    }


    // =========================================================================
    // CANCEL SHIPMENT
    // Route: POST /admin/shipments/cancel/{shipmentId}
    // =========================================================================

    public function cancelShipment($shipmentId) {
        $this->checkRole('admin');

        $shipmentId = (int)$shipmentId;
        $shipment   = $this->shipmentModel->find($shipmentId);

        if (!$shipment) {
            $_SESSION['error'] = 'Shipment not found.';
            $this->redirect('/admin/orders');
            return;
        }

        // Cannot cancel already delivered or already cancelled shipment
        if (in_array($shipment['status'], ['delivered', 'cancelled'])) {
            $_SESSION['error'] = 'Cannot cancel a shipment that is already ' . $shipment['status'] . '.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        if (empty($shipment['eshipz_shipment_id'])) {
            $_SESSION['error'] = 'Cannot cancel — eShipz shipment ID is missing.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        $result = $this->shippingService->cancelShipment($shipment['eshipz_shipment_id']);

        if ($result['success']) {
            // Update shipment status in DB
            $this->shipmentModel->update($shipmentId, [
                'status'     => 'cancelled',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Revert order status back to confirmed
            $this->orderModel->update($shipment['order_id'], [
                'order_status' => 'confirmed',
                'awb_number'   => null,
                'shipped_at'   => null,
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);

            $_SESSION['success'] = '✅ Shipment cancelled successfully. Order status reverted to Confirmed. You can create a new shipment.';
        } else {
            $_SESSION['error'] = 'Cancellation failed: ' . ($result['message'] ?? 'Unknown error') .
                                '. Please try cancelling from eShipz dashboard directly.';
        }

        $this->redirect('/admin/orders/' . $shipment['order_id']);
    }


    // // =========================================================================
    // // SCHEDULE RETURN PICKUP WITH QC
    // // Route: POST /admin/shipments/schedule-return-pickup/{shipmentId}
    // // Only available when order return_status = RETURN_APPROVED
    // // =========================================================================

    // public function scheduleReturnPickup($shipmentId) {
    //     $this->checkRole('admin');

    //     $shipmentId = (int)$shipmentId;
    //     $shipment   = $this->shipmentModel->find($shipmentId);

    //     if (!$shipment) {
    //         $_SESSION['error'] = 'Shipment not found.';
    //         $this->redirect('/admin/orders');
    //         return;
    //     }

    //     // Get the order to check return_status
    //     $order = $this->orderModel->find($shipment['order_id']);

    //     if (!$order) {
    //         $_SESSION['error'] = 'Order not found.';
    //         $this->redirect('/admin/orders');
    //         return;
    //     }

    //     // HARD GATE: only allow if return is approved
    //     if (($order['return_status'] ?? '') !== 'RETURN_APPROVED') {
    //         $_SESSION['error'] = 'Return pickup can only be scheduled when return status is RETURN_APPROVED. ' .
    //                             'Current status: ' . ($order['return_status'] ?? 'N/A');
    //         $this->redirect('/admin/orders/' . $shipment['order_id']);
    //         return;
    //     }

    //     if (empty($shipment['eshipz_shipment_id'])) {
    //         $_SESSION['error'] = 'Cannot schedule return — eShipz shipment ID is missing.';
    //         $this->redirect('/admin/orders/' . $shipment['order_id']);
    //         return;
    //     }

    //     // Read pickup date and time from POST
    //     $pickupDate = trim($_POST['return_pickup_date'] ?? '');
    //     $pickupTime = trim($_POST['return_pickup_time'] ?? '10:00');

    //     if (!$pickupDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $pickupDate)) {
    //         $_SESSION['error'] = 'Please select a valid return pickup date.';
    //         $this->redirect('/admin/orders/' . $shipment['order_id']);
    //         return;
    //     }

    //     $pickupDatetime = $pickupDate . 'T' . $pickupTime . ':00';

    //     if (strtotime($pickupDatetime) < time()) {
    //         $_SESSION['error'] = 'Return pickup date/time cannot be in the past.';
    //         $this->redirect('/admin/orders/' . $shipment['order_id']);
    //         return;
    //     }

    //     // Customer address for reverse pickup
    //     $customerAddress = [
    //         'name'    => $shipment['ship_to_name'],
    //         'address' => $shipment['ship_to_address'],
    //         'city'    => $shipment['ship_to_city'],
    //         'state'   => $shipment['ship_to_state'],
    //         'pincode' => $shipment['ship_to_pincode'],
    //         'phone'   => $shipment['ship_to_phone'],
    //     ];

    //     $result = $this->shippingService->scheduleReturnPickup(
    //         $shipment['eshipz_shipment_id'],
    //         $pickupDatetime,
    //         $customerAddress
    //     );

    //     if ($result['success']) {
    //         // Update shipment with return pickup scheduled
    //         $this->shipmentModel->update($shipmentId, [
    //             'status'     => 'RETURN_PICKUP_SCHEDULED',
    //             'return_pickup_at' => date('Y-m-d H:i:s', strtotime($pickupDatetime)),
    //             'updated_at' => date('Y-m-d H:i:s'),
    //         ]);

    //         // Update orders table return_status
    //         $this->orderModel->update($shipment['order_id'], [
    //             'return_status' => 'RETURN_PICKUP_SCHEDULED',
    //             'updated_at'    => date('Y-m-d H:i:s'),
    //         ]);

    //         $_SESSION['success'] = '✅ Return pickup with quality check scheduled for ' .
    //                             date('d M Y, h:i A', strtotime($pickupDatetime)) .
    //                             '. BlueDart will collect from customer with QC.';
    //     } else {
    //         $_SESSION['error'] = 'Return pickup scheduling failed: ' .
    //                             ($result['message'] ?? 'Unknown error');
    //     }

    //     $this->redirect('/admin/orders/' . $shipment['order_id']);
    // }







// ─────────────────────────────────────────────────────────────────
// REPLACE scheduleReturnPickup() in ShipmentController.php
// with this complete version.
// ─────────────────────────────────────────────────────────────────

    public function scheduleReturnPickup($shipmentId) {
        $this->checkRole('admin');

        $shipmentId = (int)$shipmentId;
        $shipment   = $this->shipmentModel->find($shipmentId);

        if (!$shipment) {
            $_SESSION['error'] = 'Shipment not found.';
            $this->redirect('/admin/orders');
            return;
        }

        $order = $this->orderModel->find($shipment['order_id']);
        if (!$order) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/admin/orders');
            return;
        }

        // Gate: only when return_approved
        if (strtolower($order['return_status'] ?? '') !== 'return_approved') {
            $_SESSION['error'] = 'Return pickup can only be scheduled when return is APPROVED. ' .
                                 'Current: ' . ($order['return_status'] ?? 'N/A');
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        if (empty($shipment['eshipz_shipment_id'])) {
            $_SESSION['error'] = 'Cannot schedule return — eShipz shipment ID is missing.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        $pickupDate = trim($_POST['return_pickup_date'] ?? '');
        $pickupTime = trim($_POST['return_pickup_time'] ?? '10:00');

        if (!$pickupDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $pickupDate)) {
            $_SESSION['error'] = 'Please select a valid return pickup date.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        $pickupDatetime = $pickupDate . 'T' . $pickupTime . ':00';

        if (strtotime($pickupDatetime) < time()) {
            $_SESSION['error'] = 'Return pickup date/time cannot be in the past.';
            $this->redirect('/admin/orders/' . $shipment['order_id']);
            return;
        }

        // Customer address — from existing shipment ship_to_* fields
        // (ship_to is the customer, ship_from is AltMod)
        $customerAddress = [
            'name'    => $shipment['ship_to_name']    ?? '',
            'address' => $shipment['ship_to_address'] ?? '',
            'city'    => $shipment['ship_to_city']    ?? '',
            'state'   => $shipment['ship_to_state']   ?? '',
            'pincode' => $shipment['ship_to_pincode'] ?? '',
            'phone'   => $shipment['ship_to_phone']   ?? '',
        ];

        $result = $this->shippingService->scheduleReturnPickup(
            $shipment['eshipz_shipment_id'],
            $pickupDatetime,
            $customerAddress
        );

        if ($result['success']) {
            // Update shipment record with return pickup details
            $updateData = [
                'status'           => 'RETURN_PICKUP_SCHEDULED',
                'return_pickup_at' => date('Y-m-d H:i:s', strtotime($pickupDatetime)),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            // Save reverse AWB and eShipz ID in dedicated columns
            if (!empty($result['reverse_awb'])) {
                $updateData['return_awb_number'] = $result['reverse_awb'];
            }
            if (!empty($result['reverse_eshipz_id'])) {
                $updateData['return_eshipz_id'] = $result['reverse_eshipz_id'];
            }

            $this->shipmentModel->update($shipmentId, $updateData);

            // Update order return_status
            $this->orderModel->update($shipment['order_id'], [
                'return_status' => 'return_pickup_scheduled',
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

            $msg = '✅ ' . $result['message'];
            if (!empty($result['reverse_awb'])) {
                $msg .= ' Return AWB: ' . $result['reverse_awb'] . '. BlueDart will collect from customer with QC.';
            }
            if (!($result['pickup_scheduled'] ?? true)) {
                // Partial success — shipment created but pickup not scheduled
                $_SESSION['error'] = $result['message']; // show warning
            } else {
                $_SESSION['success'] = $msg;
            }
        } else {
            $_SESSION['error'] = 'Return pickup failed: ' . ($result['message'] ?? 'Unknown error');
        }

        $this->redirect('/admin/orders/' . $shipment['order_id']);
    }




    // =========================================================================
    // PRIVATE
    // =========================================================================

    private function estimateWeight(array $items): float {
        $total = 0;
        foreach ($items as $item) {
            $total += (int)($item['quantity'] ?? 1) * 0.3;
        }
        return max(0.3, $total);
    }
}