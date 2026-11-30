<?php
// Models/DiscountCategory.php
namespace Models;

class DiscountCategory extends Model {
    protected $table = 'discount_categories';

    /**
     * Link discount to categories
     */
    public function linkToDiscount($discountId, $categoryIds) {
        // First delete existing links
        $this->deleteByDiscount($discountId);

        // Then add new links
        if (!empty($categoryIds)) {
            foreach ($categoryIds as $categoryId) {
                $this->create([
                    'discount_id' => $discountId,
                    'category_id' => $categoryId
                ]);
            }
        }
    }

    /**
     * Delete all categories for a discount
     */
    public function deleteByDiscount($discountId) {
        $sql = "DELETE FROM {$this->table} WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        return $stmt->execute();
    }

    /**
     * Get categories for a discount
     */
    public function getByDiscount($discountId) {
        $sql = "SELECT * FROM {$this->table} WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>