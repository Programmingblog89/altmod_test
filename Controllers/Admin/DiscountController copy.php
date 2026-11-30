<?php
// Controllers/Admin/DiscountController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Discount;
use Models\DiscountCategory;
use Models\DiscountProduct;
use Models\DiscountUserGroup;
use Models\Category;
use Models\Product;

class DiscountController extends Controller {
    private $discountModel;
    private $discountCategoryModel;
    private $discountProductModel;
    private $discountUserGroupModel;
    private $categoryModel;
    private $productModel;
    
    public function __construct() {
        $this->discountModel = new Discount();
        $this->discountCategoryModel = new DiscountCategory();
        $this->discountProductModel = new DiscountProduct();
        $this->discountUserGroupModel = new DiscountUserGroup();
        $this->categoryModel = new Category();
        $this->productModel = new Product();
    }
    
    // LIST ALL DISCOUNTS
    public function index() {
        $this->checkRole('admin');
        
        $discounts = $this->discountModel->getAllWithDetails();
        
        $this->view('admin.discounts.index', [
            'discounts' => $discounts
        ]);
    }
    
    // SHOW CREATE FORM
    public function create() {
        $this->checkRole('admin');
        
        $categories = $this->categoryModel->getActive();
        $products = $this->productModel->getActive();
        
        $this->view('admin.discounts.create', [
            'categories' => $categories,
            'products' => $products,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // STORE NEW DISCOUNT
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        // Validate discount code if provided
        $discountCode = $this->input('discount_code');
        if ($discountCode && $this->discountModel->codeExists($discountCode)) {
            $_SESSION['error'] = 'Discount code already exists';
            $this->redirect('/admin/discounts/create');
            return;
        }
        
        $discountType  = $this->input('discount_type');
        $discountValue = $this->input('discount_value') ?: 0;

        // Resolve bulk reward
        if ($discountType === 'bulk') {
            $bulkReward = $this->input('bulk_reward_type');
            if ($bulkReward === 'shipping') {
                $discountType  = 'bulk_shipping';
                $discountValue = 0;
            } elseif ($bulkReward === 'percentage') {
                $discountType  = 'bulk_percentage';
                $discountValue = $this->input('bulk_discount_value') ?: 0;
            } else {
                $_SESSION['error'] = 'Please select a reward type for Bulk discount';
                $this->redirect('/admin/discounts/create');
                return;
            }
        }

        // Resolve cart reward
        if ($this->input('discount_type') === 'cart') {
            $cartReward = $this->input('cart_reward_type');
            if ($cartReward === 'shipping') {
                $discountType  = 'cart_shipping';
                $discountValue = 0;
            } elseif ($cartReward === 'percentage') {
                $discountType  = 'cart_percentage';
                $discountValue = $this->input('cart_discount_value') ?: 0;
            } else {
                $_SESSION['error'] = 'Please select a reward type for Cart discount';
                $this->redirect('/admin/discounts/create');
                return;
            }
        }
        
        // Prepare discount data
        $discountData = [
            'discount_name'       => $this->input('discount_name'),
            'discount_code'       => $discountCode ?: null,
            'discount_type'       => $discountType,
            'discount_value'      => $discountValue,
            'max_discount_amount' => null,
            'min_purchase_amount' => $this->input('min_purchase_amount') ?: null,
            'min_quantity'        => $this->input('min_quantity') ?: null,
            'buy_quantity'        => null,
            'get_quantity'        => null,
            'apply_to'            => $this->input('apply_to'),
            'start_date'          => $this->input('start_date') ?: null,
            'end_date'            => $this->input('end_date') ?: null,
            'usage_limit'         => $this->input('usage_limit') ?: null,
            'usage_per_user'      => $this->input('usage_per_user') ?: null,
            'is_active'           => $this->input('is_active') ? 1 : 0,
            'is_auto_apply'       => $this->input('is_auto_apply') ? 1 : 0,
            'priority'            => $this->input('priority') ?: 0,
            'description'         => $this->input('description'),
            'terms_conditions'    => $this->input('terms_conditions'),
            'created_by'          => $_SESSION['user_id']
        ];
        
        // Create discount
        $discountId = $this->discountModel->create($discountData);
        
        if ($discountId) {
            // Link categories
            $categoryIds = $_POST['category_ids'] ?? [];
            if (!empty($categoryIds)) {
                $this->discountCategoryModel->linkToDiscount($discountId, $categoryIds);
            }
            
            // Link products
            $productIds = $_POST['product_ids'] ?? [];
            if (!empty($productIds)) {
                $this->discountProductModel->linkToDiscount($discountId, $productIds);
            }
            
            // Link user groups
            $userGroups = $_POST['user_groups'] ?? [];
            if (!empty($userGroups)) {
                $this->discountUserGroupModel->linkToDiscount($discountId, $userGroups);
            }
            
            $_SESSION['success'] = 'Discount created successfully';
            $this->redirect('/admin/discounts');
        } else {
            $_SESSION['error'] = 'Failed to create discount';
            $this->redirect('/admin/discounts/create');
        }
    }
    
    // SHOW EDIT FORM
    public function edit($id) {
        $this->checkRole('admin');
        
        $discount = $this->discountModel->getWithRelations($id);
        
        if (!$discount) {
            $_SESSION['error'] = 'Discount not found';
            $this->redirect('/admin/discounts');
            return;
        }
        
        $categories = $this->categoryModel->getActive();
        $products = $this->productModel->getActive();
        
        // Get linked IDs for easy checking
        $linkedCategoryIds = array_column($discount['categories'], 'id');
        $linkedProductIds = array_column($discount['products'], 'id');
        
        $this->view('admin.discounts.edit', [
            'discount' => $discount,
            'categories' => $categories,
            'products' => $products,
            'linkedCategoryIds' => $linkedCategoryIds,
            'linkedProductIds' => $linkedProductIds,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // UPDATE DISCOUNT
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $discount = $this->discountModel->find($id);
        
        if (!$discount) {
            $_SESSION['error'] = 'Discount not found';
            $this->redirect('/admin/discounts');
            return;
        }
        
        // Validate discount code if provided
        $discountCode = $this->input('discount_code');
        if ($discountCode && $this->discountModel->codeExists($discountCode, $id)) {
            $_SESSION['error'] = 'Discount code already exists';
            $this->redirect('/admin/discounts/edit/' . $id);
            return;
        }
        
        // Prepare update data
        $discountData = [
            'discount_name' => $this->input('discount_name'),
            'discount_code' => $discountCode ?: null,
            'discount_type' => $this->input('discount_type'),
            'discount_value' => $this->input('discount_value'),
            'max_discount_amount' => $this->input('max_discount_amount') ?: null,
            'min_purchase_amount' => $this->input('min_purchase_amount') ?: null,
            'min_quantity' => $this->input('min_quantity') ?: null,
            'buy_quantity' => $this->input('buy_quantity') ?: null,
            'get_quantity' => $this->input('get_quantity') ?: null,
            'apply_to' => $this->input('apply_to'),
            'start_date' => $this->input('start_date') ?: null,
            'end_date' => $this->input('end_date') ?: null,
            'usage_limit' => $this->input('usage_limit') ?: null,
            'usage_per_user' => $this->input('usage_per_user') ?: null,
            'is_active' => $this->input('is_active') ? 1 : 0,
            'is_auto_apply' => $this->input('is_auto_apply') ? 1 : 0,
            'priority' => $this->input('priority') ?: 0,
            'description' => $this->input('description'),
            'terms_conditions' => $this->input('terms_conditions')
        ];
        
        // Update discount
        $result = $this->discountModel->update($id, $discountData);
        
        if ($result) {
            // Update categories
            $categoryIds = $_POST['category_ids'] ?? [];
            $this->discountCategoryModel->linkToDiscount($id, $categoryIds);
            
            // Update products
            $productIds = $_POST['product_ids'] ?? [];
            $this->discountProductModel->linkToDiscount($id, $productIds);
            
            // Update user groups
            $userGroups = $_POST['user_groups'] ?? [];
            $this->discountUserGroupModel->linkToDiscount($id, $userGroups);
            
            $_SESSION['success'] = 'Discount updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update discount';
        }
        
        $this->redirect('/admin/discounts');
    }
    
    // DELETE DISCOUNT
    public function delete($id) {
        $this->checkRole('admin');
        
        $discount = $this->discountModel->find($id);
        
        if (!$discount) {
            $_SESSION['error'] = 'Discount not found';
            $this->redirect('/admin/discounts');
            return;
        }
        
        // Delete discount (cascade will handle related records)
        $result = $this->discountModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Discount deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete discount';
        }
        
        $this->redirect('/admin/discounts');
    }
    
    // TOGGLE STATUS
    public function toggleStatus($id) {
        $this->checkRole('admin');
        
        $discount = $this->discountModel->find($id);
        
        if (!$discount) {
            $_SESSION['error'] = 'Discount not found';
            $this->redirect('/admin/discounts');
            return;
        }
        
        $newStatus = $discount['is_active'] ? 0 : 1;
        $result = $this->discountModel->update($id, ['is_active' => $newStatus]);
        
        if ($result) {
            $_SESSION['success'] = 'Discount status updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update status';
        }
        
        $this->redirect('/admin/discounts');
    }
}
?>