<?php
namespace Controllers;

use Models\Designer;
use Models\Brand;
use Models\Setting;

class DesignerBrandController extends Controller {

    private $designerModel;
    private $brandModel;
    private $settingModel;

    public function __construct() {
        $this->designerModel = new Designer();
        $this->brandModel    = new Brand();
        $this->settingModel  = new Setting();
    }

    // ── Auth guard ────────────────────────────────────────────────────────────
    private function getDesigner(): ?array {
        if (!isset($_SESSION['designer_id'])) return null;
        return $this->designerModel->find((int)$_SESSION['designer_id']) ?: null;
    }

    // ── GET /designer/brands ──────────────────────────────────────────────────
    public function index() {
        $designer = $this->getDesigner();
        if (!$designer) { $this->redirect('/designer/login'); return; }
        $brands   = $this->brandModel->getForDesigner((int)$designer['id']);
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/brands/index', [
            'designer' => $designer,
            'brands'   => $brands,
            'settings' => $settings,
        ]);
    }

    // ── GET /designer/brands/check?name=...  (AJAX) ───────────────────────────
    public function check() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['designer_id'])) {
            echo json_encode(['available' => false, 'suggestions' => []]);
            exit;
        }

        $name = trim($_GET['name'] ?? '');

        if (strlen($name) < 2) {
            echo json_encode(['available' => true, 'suggestions' => []]);
            exit;
        }

        try {
            $existing    = $this->brandModel->nameExists($name);
            $suggestions = $this->brandModel->searchSimilar($name);

            echo json_encode([
                'available'   => ($existing === null),
                'conflict'    => $existing,
                'suggestions' => $suggestions,
            ]);
        } catch (\Throwable $e) {
            error_log('Brand check error: ' . $e->getMessage());
            // Return available=true on error so UI doesn't block the designer
            echo json_encode(['available' => true, 'suggestions' => [], 'db_error' => true]);
        }
        exit;
    }

    // ── POST /designer/brands/add  (AJAX) ─────────────────────────────────────
    public function add() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['designer_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            exit;
        }

        $designer = $this->getDesigner();
        if (!$designer) {
            echo json_encode(['success' => false, 'message' => 'Designer not found']);
            exit;
        }

        try {
            $name        = trim($this->input('brand_name') ?? '');
            $description = trim($this->input('brand_description') ?? '');

            if (empty($name)) {
                echo json_encode(['success' => false, 'message' => 'Brand name is required']);
                exit;
            }
            if (strlen($name) < 2) {
                echo json_encode(['success' => false, 'message' => 'Minimum 2 characters']);
                exit;
            }
            if (strlen($name) > 100) {
                echo json_encode(['success' => false, 'message' => 'Maximum 100 characters']);
                exit;
            }

            // Duplicate check
            $existing = $this->brandModel->nameExists($name);
            if ($existing) {
                $who = !empty($existing['is_global'])
                    ? 'a global brand'
                    : ($existing['designer_id'] == $designer['id']
                        ? 'your own brand'
                        : "another designer's brand");
                echo json_encode([
                    'success'  => false,
                    'message'  => '"' . htmlspecialchars($name) . '" already exists as ' . $who . '.',
                ]);
                exit;
            }

            // Optional logo upload
            $logoPath = '';
            if (!empty($_FILES['brand_logo']) && $_FILES['brand_logo']['error'] === UPLOAD_ERR_OK) {
                $logoPath = $this->saveLogo($_FILES['brand_logo'], (int)$designer['id']);
            }

            $brandId = $this->brandModel->addDesignerBrand(
                (int)$designer['id'], $name, $description, $logoPath
            );
            $brand = $this->brandModel->find($brandId);

            echo json_encode([
                'success' => true,
                'message' => '"' . htmlspecialchars($name) . '" submitted for admin approval.',
                'brand'   => $brand,
            ]);

        } catch (\Throwable $e) {
            error_log('DesignerBrandController::add: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ── POST /designer/brands/delete/{id}  (AJAX) ─────────────────────────────
    public function delete($id) {
        header('Content-Type: application/json');

        if (!isset($_SESSION['designer_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            exit;
        }
        $designer = $this->getDesigner();
        if (!$designer) {
            echo json_encode(['success' => false, 'message' => 'Designer not found']);
            exit;
        }

        $deleted = $this->brandModel->deletePending((int)$id, (int)$designer['id']);
        echo json_encode([
            'success' => $deleted,
            'message' => $deleted
                ? 'Brand removed.'
                : 'Cannot delete — brand may already be approved.',
        ]);
        exit;
    }

    // ── Private: save logo ────────────────────────────────────────────────────
    private function saveLogo(array $file, int $designerId): string {
        if ($file['size'] > 1024 * 1024) throw new \Exception('Logo exceeds 1 MB');
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp','svg'])) {
            throw new \Exception('Logo must be JPG, PNG, WEBP or SVG');
        }
        $dir = BASE_PATH . '/public/images/brands/';          // ← same as admin
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = 'brand_' . time() . '_' . uniqid() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            throw new \Exception('Failed to save logo');
        }
        return $filename;
    }
}