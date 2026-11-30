<?php
namespace Controllers;

use Models\Designer;
use Models\DesignerOnboarding;
use Models\OrderItem;
use Models\Setting;

class DesignerOrderController extends Controller {

    private $designerModel;
    private $onboardingModel;
    private $orderItemModel;
    private $settingModel;

    public function __construct() {
        $this->designerModel   = new Designer();
        $this->onboardingModel = new DesignerOnboarding();
        $this->orderItemModel  = new OrderItem();
        $this->settingModel    = new Setting();
    }

    // ----------------------------------------------------------------
    // Guard — returns designer or redirects (never exits mid-AJAX)
    // ----------------------------------------------------------------
    private function requireOnboarded() {
        if (!isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/login');
            return null;
        }
        $designer = $this->designerModel->find((int) $_SESSION['designer_id']);
        if (!$designer || $designer['status'] !== 'approved') {
            $this->redirect('/designer/status');
            return null;
        }
        if (!$this->onboardingModel->isCompleted($designer['id'])) {
            $this->redirect('/designer/onboarding');
            return null;
        }
        return $designer;
    }

    // ----------------------------------------------------------------
    // Orders List
    // ----------------------------------------------------------------
    public function index() {
        $designer = $this->requireOnboarded();
        if (!$designer) return;

        $status   = $this->input('status') ?: null;
        $items    = $this->orderItemModel->getByDesigner($designer['id'], $status);
        $stats    = $this->orderItemModel->getDesignerStats($designer['id']);
        $settings = $this->settingModel->getAllAsArray();

        $this->view('designer/orders/index', [
            'designer'       => $designer,
            'orders'         => $items,
            'stats'          => $stats,
            'current_status' => $status,
            'settings'       => $settings,
        ]);
    }

    // ----------------------------------------------------------------
    // Order Detail
    // Route: GET /designer/orders/{id}  → DesignerOrderController@detail
    // ----------------------------------------------------------------
    public function detail($id) {
        $designer = $this->requireOnboarded();
        if (!$designer) return;

        $item = $this->orderItemModel->findById($id);

        if (!$item || $item['designer_id'] != $designer['id']) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/designer/orders');
            return;
        }

        $settings = $this->settingModel->getAllAsArray();

        $this->view('designer/orders/view', [
            'designer' => $designer,
            'order'    => $item,
            'settings' => $settings,
        ]);
    }

    // ----------------------------------------------------------------
    // Update Status (AJAX POST)
    // Route: POST /designer/orders/{id}/status → DesignerOrderController@updateStatus
    // ----------------------------------------------------------------
    public function updateStatus($id) {
        header('Content-Type: application/json');

        // Guard — for AJAX, return JSON error instead of redirecting
        if (!isset($_SESSION['designer_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }

        $designer = $this->designerModel->find((int) $_SESSION['designer_id']);
        if (!$designer || $designer['status'] !== 'approved') {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            exit;
        }

        try {
            $item = $this->orderItemModel->findById((int) $id);

            if (!$item || (int) $item['designer_id'] !== (int) $designer['id']) {
                throw new \Exception('Order item not found');
            }

            $newStatus = trim($this->input('item_status') ?? '');

            $allowedTransitions = [
                'pending'            => ['confirmed'],
                'confirmed'          => ['production_started'],
                'production_started' => ['quality_check'],
                'quality_check'      => ['packed'],
                'packed'             => ['shipped'],
            ];

            $currentStatus = $item['item_status'];

            if (!isset($allowedTransitions[$currentStatus]) ||
                !in_array($newStatus, $allowedTransitions[$currentStatus])) {
                throw new \Exception(
                    'Invalid status transition from "' . $currentStatus . '" to "' . $newStatus . '"'
                );
            }

            $extra = [];

            if ($newStatus === 'shipped') {
                $trackingNumber = trim($this->input('tracking_number') ?? '');
                $courierName    = trim($this->input('courier_name') ?? '');

                if (empty($trackingNumber)) throw new \Exception('Tracking number is required');
                if (empty($courierName))    throw new \Exception('Courier name is required');

                $extra['tracking_number']   = $trackingNumber;
                $extra['courier_name']      = $courierName;
                $extra['expected_delivery'] = $this->input('expected_delivery') ?: null;
            }

            $this->orderItemModel->updateStatus((int) $id, (int) $designer['id'], $newStatus, $extra);

            echo json_encode([
                'success' => true,
                'message' => 'Status updated to: ' . ucwords(str_replace('_', ' ', $newStatus)),
            ]);

        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
}