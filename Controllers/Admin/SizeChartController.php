<?php
// Controllers/Admin/SizeChartController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\SizeChart;
use Models\Category;
use Models\SubCategory;
use Models\Size;

class SizeChartController extends Controller {
    private $sizeChartModel;
    private $categoryModel;
    private $subcategoryModel;
    private $sizeModel;
    
    public function __construct() {
        $this->sizeChartModel = new SizeChart();
        $this->categoryModel = new Category();
        $this->subcategoryModel = new SubCategory();
        $this->sizeModel = new Size();
    }
    
    public function index() {
        $this->checkRole('admin');
        
        $charts = $this->sizeChartModel->getAll();
        
        $this->view('admin.size_charts.index', [
            'charts' => $charts
        ]);
    }
    
    public function create() {
        $this->checkRole('admin');
        
        $categories = $this->categoryModel->getActive();
        $subcategories = $this->subcategoryModel->getAll();
        $sizes = $this->sizeModel->getActive();
        
        $this->view('admin.size_charts.create', [
            'categories' => $categories,
            'subcategories' => $subcategories,
            'sizes' => $sizes,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        // Handle image upload
        $imageName = null;
        if (isset($_FILES['chart_image']) && $_FILES['chart_image']['error'] === 0) {
            $imageName = $this->uploadChartImage($_FILES['chart_image']);
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image';
                $this->redirect('/admin/size-charts/create');
            }
        }
        
        // Create size chart
        $data = [
            'chart_name' => $this->input('chart_name'),
            'category_id' => $this->input('category_id') ?: null,
            'subcategory_id' => $this->input('subcategory_id') ?: null,
            'chart_image' => $imageName,
            'description' => $this->input('description'),
            'is_active' => $this->input('is_active') ? 1 : 0,
            'added_by' => $_SESSION['user_id'],
            'added_date' => date('Y-m-d H:i:s'),
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        $chartId = $this->sizeChartModel->create($data);
        
        if ($chartId) {
            // Add measurements
            $sizes = $_POST['sizes'] ?? [];
            foreach ($sizes as $sizeId => $measurements) {
                // Check if any measurement is filled
                $hasMeasurement = false;
                foreach ($measurements as $value) {
                    if (!empty($value)) {
                        $hasMeasurement = true;
                        break;
                    }
                }
                
                if ($hasMeasurement) {
                    $measurementData = [
                        'size_chart_id' => $chartId,
                        'size_id' => $sizeId,
                        'chest' => $measurements['chest'] ?? null,
                        'waist' => $measurements['waist'] ?? null,
                        'hip' => $measurements['hip'] ?? null,
                        'shoulder' => $measurements['shoulder'] ?? null,
                        'sleeve' => $measurements['sleeve'] ?? null,
                        'length' => $measurements['length'] ?? null,
                        'inseam' => $measurements['inseam'] ?? null,
                        'neck' => $measurements['neck'] ?? null
                    ];
                    
                    $this->sizeChartModel->addMeasurement($measurementData);
                }
            }
            
            $_SESSION['success'] = 'Size chart created successfully';
            $this->redirect('/admin/size-charts');
        } else {
            $_SESSION['error'] = 'Failed to create size chart';
            $this->redirect('/admin/size-charts/create');
        }
    }
    
    public function edit($id) {
        $this->checkRole('admin');
        
        $chart = $this->sizeChartModel->getWithMeasurements($id);
        
        if (!$chart) {
            $_SESSION['error'] = 'Size chart not found';
            $this->redirect('/admin/size-charts');
        }
        
        $categories = $this->categoryModel->getActive();
        $subcategories = $this->subcategoryModel->getAll();
        $sizes = $this->sizeModel->getActive();
        
        $this->view('admin.size_charts.edit', [
            'chart' => $chart,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'sizes' => $sizes,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $chart = $this->sizeChartModel->find($id);
        
        if (!$chart) {
            $_SESSION['error'] = 'Size chart not found';
            $this->redirect('/admin/size-charts');
        }
        
        // Handle image upload
        $imageName = $chart['chart_image'];
        if (isset($_FILES['chart_image']) && $_FILES['chart_image']['error'] === 0) {
            $newImage = $this->uploadChartImage($_FILES['chart_image']);
            if ($newImage) {
                // Delete old image
                if ($chart['chart_image']) {
                    $oldImagePath = BASE_PATH . '/public/images/size_charts/' . $chart['chart_image'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                $imageName = $newImage;
            }
        }
        
        // Update size chart
        $data = [
            'chart_name' => $this->input('chart_name'),
            'category_id' => $this->input('category_id') ?: null,
            'subcategory_id' => $this->input('subcategory_id') ?: null,
            'chart_image' => $imageName,
            'description' => $this->input('description'),
            'is_active' => $this->input('is_active') ? 1 : 0,
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        $result = $this->sizeChartModel->update($id, $data);
        
        if ($result) {
            // Delete old measurements
            $this->sizeChartModel->deleteMeasurements($id);
            
            // Add new measurements
            $sizes = $_POST['sizes'] ?? [];
            foreach ($sizes as $sizeId => $measurements) {
                // Check if any measurement is filled
                $hasMeasurement = false;
                foreach ($measurements as $value) {
                    if (!empty($value)) {
                        $hasMeasurement = true;
                        break;
                    }
                }
                
                if ($hasMeasurement) {
                    $measurementData = [
                        'size_chart_id' => $id,
                        'size_id' => $sizeId,
                        'chest' => $measurements['chest'] ?? null,
                        'waist' => $measurements['waist'] ?? null,
                        'hip' => $measurements['hip'] ?? null,
                        'shoulder' => $measurements['shoulder'] ?? null,
                        'sleeve' => $measurements['sleeve'] ?? null,
                        'length' => $measurements['length'] ?? null,
                        'inseam' => $measurements['inseam'] ?? null,
                        'neck' => $measurements['neck'] ?? null
                    ];
                    
                    $this->sizeChartModel->addMeasurement($measurementData);
                }
            }
            
            $_SESSION['success'] = 'Size chart updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update size chart';
        }
        
        $this->redirect('/admin/size-charts');
    }
    
    public function delete($id) {
        $this->checkRole('admin');
        
        $chart = $this->sizeChartModel->find($id);
        
        if (!$chart) {
            $_SESSION['error'] = 'Size chart not found';
            $this->redirect('/admin/size-charts');
        }
        
        // Delete image file
        if ($chart['chart_image']) {
            $imagePath = BASE_PATH . '/public/images/size_charts/' . $chart['chart_image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        // Delete size chart (measurements will be deleted automatically via CASCADE)
        $result = $this->sizeChartModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Size chart deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete size chart';
        }
        
        $this->redirect('/admin/size-charts');
    }
    
    public function show($id) {
        $this->checkRole('admin');
        
        $chart = $this->sizeChartModel->getWithMeasurements($id);
        
        if (!$chart) {
            $_SESSION['error'] = 'Size chart not found';
            $this->redirect('/admin/size-charts');
        }
        
        $this->view('admin.size_charts.view', [
            'chart' => $chart
        ]);
    }
    
    private function uploadChartImage($file) {
        $uploadDir = BASE_PATH . '/public/images/size_charts/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) { // 5MB
            return false;
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'chart_' . time() . '_' . uniqid() . '.' . $extension;
        
        // Move file
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }
        
        return false;
    }
}