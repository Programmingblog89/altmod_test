<?php
// Controllers/Admin/DesignerManagementController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Designer;

class DesignerManagementController extends Controller {
    private $designerModel;
    
    public function __construct() {
        $this->designerModel = new Designer();
    }
    
    /**
     * Display all designers
     */
    public function index() {
        $this->checkRole('admin');
        
        $this->view('admin/designers/index');
    }
    
    /**
     * Get designers list (AJAX)
     */
    public function list() {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designers = $this->designerModel->getAll();
            
            echo json_encode([
                'success' => true,
                'data' => $designers
            ]);
        } catch (\Exception $e) {
            error_log("Designer list error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Failed to load designers'
            ]);
        }
        
        exit;
    }
    
    /**
     * Get statistics (AJAX)
     */
    public function statistics() {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $stats = $this->designerModel->getStatistics();
            
            echo json_encode([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            error_log("Designer statistics error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Failed to load statistics'
            ]);
        }
        
        exit;
    }
    
    /**
     * Show single designer details (AJAX)
     */
    public function show($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer not found'
                ]);
                exit;
            }
            
            echo json_encode([
                'success' => true,
                'data' => $designer
            ]);
        } catch (\Exception $e) {
            error_log("Designer show error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Failed to load designer details'
            ]);
        }
        
        exit;
    }
    
    /**
     * Approve designer
     */
    public function approve($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer not found'
                ]);
                exit;
            }
            
            if ($designer['status'] !== 'pending') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer is already ' . $designer['status']
                ]);
                exit;
            }
            
            $adminId = $_SESSION['user_id'];
            $result = $this->designerModel->approve($id, $adminId);
            
            if ($result) {
                error_log("Designer ID $id approved by admin ID $adminId");
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Designer approved successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to approve designer'
                ]);
            }
        } catch (\Exception $e) {
            error_log("Designer approval error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Failed to approve designer'
            ]);
        }
        
        exit;
    }
    
    /**
     * Reject designer
     */
    public function reject($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $reason = trim($this->input('reason'));
            
            if (empty($reason)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Rejection reason is required'
                ]);
                exit;
            }
            
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer not found'
                ]);
                exit;
            }
            
            if ($designer['status'] !== 'pending') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer is already ' . $designer['status']
                ]);
                exit;
            }
            
            $result = $this->designerModel->reject($id, $reason);
            
            if ($result) {
                error_log("Designer ID $id rejected by admin ID " . $_SESSION['user_id']);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Designer rejected successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to reject designer'
                ]);
            }
        } catch (\Exception $e) {
            error_log("Designer rejection error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Failed to reject designer'
            ]);
        }
        
        exit;
    }
    
    /**
     * Export designers to CSV
     */
    public function export() {
        $this->checkRole('admin');
        
        try {
            $designers = $this->designerModel->getAll();
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="designers_' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            fputcsv($output, [
                'ID', 'First Name', 'Last Name', 'Email', 'Contact', 
                'Qualification', 'Status', 'Applied On'
            ]);
            
            foreach ($designers as $designer) {
                fputcsv($output, [
                    $designer['id'],
                    $designer['first_name'],
                    $designer['last_name'],
                    $designer['email'],
                    $designer['personal_contact'],
                    $designer['designer_qualification'],
                    $designer['status'],
                    $designer['created_at']
                ]);
            }
            
            fclose($output);
            exit;
        } catch (\Exception $e) {
            error_log("Designer export error: " . $e->getMessage());
            $_SESSION['error'] = 'Failed to export designers';
            $this->redirect('/admin/designers');
        }
    }
}