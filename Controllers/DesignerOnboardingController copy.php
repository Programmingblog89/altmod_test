<?php
namespace Controllers;

use Models\Designer;
use Models\DesignerOnboarding;
use Models\Setting;

class DesignerOnboardingController extends Controller {

    private $designerModel;
    private $onboardingModel;
    private $settingModel;

    public function __construct() {
        $this->designerModel   = new Designer();
        $this->onboardingModel = new DesignerOnboarding();
        $this->settingModel    = new Setting();
    }

    // ----------------------------------------------------------------
    // Guards  (same pattern as CheckoutController — no $this->db)
    // ----------------------------------------------------------------

    private function requireApproved() {
        if (!isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/login');
            exit;
        }
        $designer = $this->designerModel->find((int) $_SESSION['designer_id']);
        if (!$designer || $designer['status'] !== 'approved') {
            $this->redirect('/designer/status');
            exit;
        }
        return $designer;
    }

    // ----------------------------------------------------------------
    // Onboarding Hub
    // ----------------------------------------------------------------
    public function index() {
        $designer   = $this->requireApproved();
        $onboarding = $this->onboardingModel->getByDesigner($designer['id']);

        if ($onboarding && $onboarding['onboarding_status'] === 'completed') {
            $this->redirect('/designer/dashboard');
            return;
        }

        if (!$onboarding) {
            $this->onboardingModel->initOnboarding($designer['id']);
            $onboarding = $this->onboardingModel->getByDesigner($designer['id']);
        }

        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/onboarding/index', [
            'designer'   => $designer,
            'onboarding' => $onboarding,
            'settings'   => $settings,
        ]);
    }


    public function accountSetup() {
        $designer   = $this->requireApproved();
        $onboarding = $this->onboardingModel->getByDesigner($designer['id']);

        if (!$onboarding) {
            $this->onboardingModel->initOnboarding($designer['id']);
            $onboarding = $this->onboardingModel->getByDesigner($designer['id']);
        }

        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/onboarding/account-setup', [
            'designer'   => $designer,
            'onboarding' => $onboarding,
            'settings'   => $settings,
        ]);
    }

    // ----------------------------------------------------------------
    // Step 1 — Business Details
    // ----------------------------------------------------------------
    public function showBusiness() {
        $designer   = $this->requireApproved();
        $onboarding = $this->onboardingModel->getByDesigner($designer['id']) ?? [];
        $settings   = $this->settingModel->getAllAsArray();
        $this->view('designer/onboarding/business', [
            'designer'   => $designer,
            'onboarding' => $onboarding,
            'settings'   => $settings,
        ]);
    }

    public function saveBusiness() {
        header('Content-Type: application/json');
        $designer = $this->requireApproved();
        try {
            $data = [
                'brand_name'                   => trim($this->input('brand_name')),
                'gst_number'                   => strtoupper(trim($this->input('gst_number'))),
                'business_registration_number' => trim($this->input('business_registration_number')),
                'business_type'                => $this->input('business_type'),
                'pan_number'                   => strtoupper(trim($this->input('pan_number'))),
                'manufacturing_type'           => $this->input('manufacturing_type'),
                'production_capacity'          => $this->input('production_capacity'),
            ];
            if (empty($data['brand_name'])) throw new \Exception('Brand name is required');
            if (!empty($data['gst_number']) &&
                !preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $data['gst_number'])) {
                throw new \Exception('Invalid GST number format');
            }
            if (!empty($data['pan_number']) &&
                !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $data['pan_number'])) {
                throw new \Exception('Invalid PAN number format');
            }
            $this->onboardingModel->saveBusinessDetails($designer['id'], $data);
            echo json_encode(['success' => true, 'message' => 'Business details saved!', 'next_step' => 2]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ----------------------------------------------------------------
    // Step 2 — Bank Details
    // ----------------------------------------------------------------
    public function showBank() {
        $designer   = $this->requireApproved();
        $onboarding = $this->onboardingModel->getByDesigner($designer['id']) ?? [];
        if (empty($onboarding) || ($onboarding['onboarding_step'] ?? 1) < 2) {
            $this->redirect('/designer/onboarding/business');
            return;
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/onboarding/bank', [
            'designer'   => $designer,
            'onboarding' => $onboarding,
            'settings'   => $settings,
        ]);
    }

    public function saveBank() {
        header('Content-Type: application/json');
        $designer = $this->requireApproved();
        try {
            $data = [
                'bank_account_holder' => trim($this->input('bank_account_holder')),
                'bank_account_number' => trim($this->input('bank_account_number')),
                'bank_name'           => trim($this->input('bank_name')),
                'bank_ifsc'           => strtoupper(trim($this->input('bank_ifsc'))),
                'bank_branch'         => trim($this->input('bank_branch')),
            ];
            foreach (['bank_account_holder', 'bank_account_number', 'bank_name', 'bank_ifsc'] as $f) {
                if (empty($data[$f]))
                    throw new \Exception(ucwords(str_replace('_', ' ', $f)) . ' is required');
            }
            if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $data['bank_ifsc']))
                throw new \Exception('Invalid IFSC code format (e.g. SBIN0001234)');
            $this->onboardingModel->saveBankDetails($designer['id'], $data);
            echo json_encode(['success' => true, 'message' => 'Bank details saved!', 'next_step' => 3]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ----------------------------------------------------------------
    // Step 3 — Shipping Details
    // ----------------------------------------------------------------
    public function showShipping() {
        $designer   = $this->requireApproved();
        $onboarding = $this->onboardingModel->getByDesigner($designer['id']) ?? [];
        if (empty($onboarding) || ($onboarding['onboarding_step'] ?? 1) < 3) {
            $this->redirect('/designer/onboarding/bank');
            return;
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/onboarding/shipping', [
            'designer'   => $designer,
            'onboarding' => $onboarding,
            'settings'   => $settings,
        ]);
    }

    public function saveShipping() {
        header('Content-Type: application/json');
        $designer = $this->requireApproved();
        try {
            $data = [
                'pickup_address'        => trim($this->input('pickup_address')),
                'pickup_city'           => trim($this->input('pickup_city')),
                'pickup_state'          => trim($this->input('pickup_state')),
                'pickup_zip'            => trim($this->input('pickup_zip')),
                'pickup_country'        => trim($this->input('pickup_country')) ?: 'India',
                'return_same_as_pickup' => $this->input('return_same_as_pickup'),
                'return_address'        => trim($this->input('return_address')),
                'return_city'           => trim($this->input('return_city')),
                'return_state'          => trim($this->input('return_state')),
                'return_zip'            => trim($this->input('return_zip')),
            ];
            foreach (['pickup_address', 'pickup_city', 'pickup_state', 'pickup_zip'] as $f) {
                if (empty($data[$f]))
                    throw new \Exception(ucwords(str_replace('_', ' ', $f)) . ' is required');
            }
            if (!preg_match('/^[0-9]{6}$/', $data['pickup_zip']))
                throw new \Exception('Invalid pickup PIN code (6 digits required)');
            $this->onboardingModel->saveShippingDetails($designer['id'], $data);
            echo json_encode(['success' => true, 'message' => 'Shipping details saved!', 'next_step' => 4]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ----------------------------------------------------------------
    // Step 4 — Agreement
    // ----------------------------------------------------------------
    public function showAgreement() {
        $designer   = $this->requireApproved();
        $onboarding = $this->onboardingModel->getByDesigner($designer['id']) ?? [];
        if (empty($onboarding) || ($onboarding['onboarding_step'] ?? 1) < 4) {
            $this->redirect('/designer/onboarding/shipping');
            return;
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/onboarding/agreement', [
            'designer'   => $designer,
            'onboarding' => $onboarding,
            'settings'   => $settings,
        ]);
    }

    public function signAgreement() {
        header('Content-Type: application/json');
        $designer = $this->requireApproved();
        try {
            if ($this->input('agreed') !== '1')
                throw new \Exception('You must agree to the terms to proceed');
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $this->onboardingModel->signAgreement($designer['id'], $ip);
            echo json_encode([
                'success'  => true,
                'message'  => 'Agreement signed! Welcome to ALTmod.',
                'redirect' => BASE_URL . '/designer/dashboard',
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
}