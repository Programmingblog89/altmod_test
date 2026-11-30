<?php
// Controllers/Admin/SizeController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Size;

class SizeController extends Controller {
    private $sizeModel;
    
    public function __construct() {
        $this->sizeModel = new Size();
    }
    
    public function index() {
        $this->checkRole('admin');
        
        $sizes = $this->sizeModel->getAll();
        
        $this->view('admin.sizes.index', [
            'sizes' => $sizes
        ]);
    }
    
    public function create() {
        $this->checkRole('admin');
        
        $this->view('admin.sizes.create', [
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        // Validate size code uniqueness
        $sizeCode = strtoupper($this->input('size_code'));
        if ($this->sizeModel->sizeCodeExists($sizeCode)) {
            $_SESSION['error'] = 'Size code already exists';
            $this->redirect('/admin/sizes/create');
        }
        
        // Create size
        $data = [
            'size_name' => $this->input('size_name'),
            'size_code' => $sizeCode,
            'sort_order' => $this->input('sort_order') ?: 0,
            'is_active' => $this->input('is_active') ? 1 : 0,
            'added_by' => $_SESSION['user_id'],
            'added_date' => date('Y-m-d H:i:s'),
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        $sizeId = $this->sizeModel->create($data);
        
        if ($sizeId) {
            $_SESSION['success'] = 'Size created successfully';
            $this->redirect('/admin/sizes');
        } else {
            $_SESSION['error'] = 'Failed to create size';
            $this->redirect('/admin/sizes/create');
        }
    }
    
    public function edit($id) {
        $this->checkRole('admin');
        
        $size = $this->sizeModel->find($id);
        
        if (!$size) {
            $_SESSION['error'] = 'Size not found';
            $this->redirect('/admin/sizes');
        }
        
        $this->view('admin.sizes.edit', [
            'size' => $size,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $size = $this->sizeModel->find($id);
        
        if (!$size) {
            $_SESSION['error'] = 'Size not found';
            $this->redirect('/admin/sizes');
        }
        
        // Validate size code uniqueness
        $sizeCode = strtoupper($this->input('size_code'));
        if ($this->sizeModel->sizeCodeExists($sizeCode, $id)) {
            $_SESSION['error'] = 'Size code already exists';
            $this->redirect('/admin/sizes/edit/' . $id);
        }
        
        // Update size
        $data = [
            'size_name' => $this->input('size_name'),
            'size_code' => $sizeCode,
            'sort_order' => $this->input('sort_order') ?: 0,
            'is_active' => $this->input('is_active') ? 1 : 0,
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        $result = $this->sizeModel->update($id, $data);
        
        if ($result) {
            $_SESSION['success'] = 'Size updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update size';
        }
        
        $this->redirect('/admin/sizes');
    }
    
    public function delete($id) {
        $this->checkRole('admin');
        
        $size = $this->sizeModel->find($id);
        
        if (!$size) {
            $_SESSION['error'] = 'Size not found';
            $this->redirect('/admin/sizes');
        }
        
        // Delete size
        $result = $this->sizeModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Size deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete size. It may be in use.';
        }
        
        $this->redirect('/admin/sizes');
    }
}