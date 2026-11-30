<?php
// Models/DiscountProduct.php
namespace Models;

class DiscountProduct extends Model {
    protected $table = 'discount_products';

    /**
     * Link discount to products
     */
    public function linkToDiscount($discountId, $productIds) {
        // First delete existing links
        $this->deleteByDiscount($discountId);

        // Then add new links
        if (!empty($productIds)) {
            foreach ($productIds as $productId) {
                $this->create([
                    'discount_id' => $discountId,
                    'product_id' => $productId
                ]);
            }
        }
    }

    /**
     * Delete all products for a discount
     */
    public function deleteByDiscount($discountId) {
        $sql = "DELETE FROM {$this->table} WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        return $stmt->execute();
    }

    /**
     * Get products for a discount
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