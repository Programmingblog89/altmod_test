<?php
namespace Models;

class Product extends Model {
    protected $table = 'products';

    // =========================================================================
    // COUNTS & STATS
    // =========================================================================

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }

    public function getTopSelling($limit = 5) {
        $sql = "SELECT p.*, u.name as added_by_name, b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.photo_file as designer_photo,
                COUNT(oi.id) as sales_count,
                SUM(oi.quantity) as total_quantity
                FROM {$this->table} p
                JOIN users u ON p.added_by = u.id
                LEFT JOIN designers d ON p.designed_by = d.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN order_items oi ON p.id = oi.product_id
                WHERE p.is_active = 1
                GROUP BY p.id
                ORDER BY sales_count DESC, total_quantity DESC
                LIMIT " . intval($limit);
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // =========================================================================
    // FETCH — ALL / ACTIVE / FEATURED
    // =========================================================================

    public function getAll() {
        $sql = "SELECT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                u.name as added_by_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.highest_qualification as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN users u ON p.added_by = u.id
                LEFT JOIN designers d ON p.designed_by = d.id
                ORDER BY p.added_date DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getActive() {
        $sql = "SELECT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.highest_qualification as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.is_active = 1
                ORDER BY p.added_date DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getFeatured($limit = 6) {
        $limit = intval($limit);
        $sql = "SELECT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.highest_qualification as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.username as username,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.is_active = 1 AND p.is_featured = 1
                ORDER BY p.added_date DESC
                LIMIT {$limit}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // =========================================================================
    // FETCH — BY CATEGORY / SLUG / ID
    // =========================================================================

    public function getByCategory($categoryId) {
        $sql = "SELECT DISTINCT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.highest_qualification as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.category_id = :category_id AND p.is_active = 1
                GROUP BY p.id
                ORDER BY p.added_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug($slug) {
        $sql = "SELECT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.highest_qualification as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.product_slug = :slug";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getWithDetails($id) {
        $sql = "SELECT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.highest_qualification as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $product = $stmt->fetch();

        if (!$product) return null;

        $stmt = $this->db->prepare(
            "SELECT * FROM product_images WHERE product_id = :pid ORDER BY is_primary DESC, sort_order ASC"
        );
        $stmt->bindParam(':pid', $id);
        $stmt->execute();
        $product['images'] = $stmt->fetchAll();

        $stmt = $this->db->prepare(
            "SELECT ps.*, s.size_name, s.size_code
             FROM product_sizes ps
             LEFT JOIN sizes s ON ps.size_id = s.id
             WHERE ps.product_id = :pid ORDER BY s.sort_order ASC"
        );
        $stmt->bindParam(':pid', $id);
        $stmt->execute();
        $product['sizes'] = $stmt->fetchAll();

        $stmt = $this->db->prepare(
            "SELECT sc.id, sc.chart_name
             FROM size_charts sc
             INNER JOIN product_size_charts psc ON sc.id = psc.size_chart_id
             WHERE psc.product_id = :pid"
        );
        $stmt->bindParam(':pid', $id);
        $stmt->execute();
        $product['size_charts'] = $stmt->fetchAll();

        return $product;
    }

    public function getActiveForSelect() {
        $sql = "SELECT p.id, p.product_name, p.product_slug, p.product_price,
                b.name as brand_name,
                pi.image_path as primary_image
                FROM {$this->table} p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                WHERE p.is_active = 1
                ORDER BY p.product_name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // =========================================================================
    // DESIGNER — PUBLIC STOREFRONT (active only)
    // =========================================================================

    /**
     * Public storefront: only live/approved products for a designer.
     * Used by DesignerController@profile (public page).
     */
    public function getByDesigner($designerId) {
        $sql = "SELECT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.username as username,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.designed_by = :designer_id AND p.is_active = 1
                ORDER BY p.added_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['designer_id' => $designerId]);
        return $stmt->fetchAll();
    }

    // =========================================================================
    // DESIGNER — DASHBOARD (all statuses)
    // =========================================================================

    /**
     * All products for a designer including drafts/rejected.
     * Used by DesignerProductController@index (dashboard).
     */
    public function getByDesignerAll($designedBy, $reviewStatus = null) {
        $sql    = "SELECT p.*,
                          c.category_name,
                          sc.sub_category_name,
                          COALESCE(prs.review_status, 'pending') AS review_status,
                          prs.rejection_reason
                   FROM {$this->table} p
                   LEFT JOIN categories c              ON c.id  = p.category_id
                   LEFT JOIN sub_categories sc         ON sc.id = p.subcategory_id
                   LEFT JOIN product_review_status prs ON prs.product_id = p.id
                   WHERE p.designed_by = ?";
        $params = [$designedBy];

        if ($reviewStatus) {
            $sql     .= " AND COALESCE(prs.review_status, 'pending') = ?";
            $params[] = $reviewStatus;
        }

        $sql .= " ORDER BY p.added_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Find a single product scoped to a designer — includes review status.
     * Used by DesignerProductController (edit, update, delete, submit).
     */
    public function findByDesignerAndId($id, $designedBy) {
        $sql = "SELECT p.*,
                       c.category_name,
                       sc.sub_category_name,
                       COALESCE(prs.review_status, 'pending') AS review_status,
                       prs.rejection_reason,
                       prs.reviewed_at
                FROM {$this->table} p
                LEFT JOIN categories c              ON c.id  = p.category_id
                LEFT JOIN sub_categories sc         ON sc.id = p.subcategory_id
                LEFT JOIN product_review_status prs ON prs.product_id = p.id
                WHERE p.id = ? AND p.designed_by = ?
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $designedBy]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Designer dashboard stats.
     * Called as getDesignerStats() from DesignerProductController.
     */
    public function getDesignerStats($designedBy) {
        $sql  = "SELECT
                    COUNT(*)                                                                             AS total,
                    COUNT(CASE WHEN p.is_active = 1                                       THEN 1 END)  AS approved,
                    COUNT(CASE WHEN p.is_active = 0
                               AND COALESCE(prs.review_status,'pending') = 'pending'      THEN 1 END)  AS draft,
                    COUNT(CASE WHEN p.is_active = 0
                               AND COALESCE(prs.review_status,'pending') = 'under_review' THEN 1 END)  AS under_review,
                    COUNT(CASE WHEN p.is_active = 0
                               AND COALESCE(prs.review_status,'pending') = 'rejected'     THEN 1 END)  AS rejected
                 FROM {$this->table} p
                 LEFT JOIN product_review_status prs ON prs.product_id = p.id
                 WHERE p.designed_by = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designedBy]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: ['total'=>0,'approved'=>0,'draft'=>0,'under_review'=>0,'rejected'=>0];
    }

    // =========================================================================
    // DESIGNER — CREATE / UPDATE / DELETE
    // =========================================================================

    /**
     * Designer creates a new product (always draft, is_active=0).
     */
    public function createProduct(array $data) {
        $data['product_slug']   = $this->generateSlug($data['product_name'] ?? '');
        $data['is_active']      = 0;
        $data['is_featured']    = 0;
        $data['is_recommended'] = 0;
        $data['added_date']     = date('Y-m-d H:i:s');
        $data['updated_date']   = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    /**
     * Designer updates their own product (resets to draft, is_active=0).
     */
    public function updateProduct($id, $designedBy, array $data) {
        $allowed = [
            'product_name', 'category_id', 'subcategory_id',
            'product_description', 'meta_description',
            'product_price', 'stock',
            'buy_return_policy', 'youtube_url',
        ];

        $setClauses = [];
        $params     = [];

        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $setClauses[] = "`{$col}` = ?";
                $params[]     = $data[$col];
            }
        }

        if (empty($setClauses)) return false;

        if (!empty($data['product_name'])) {
            $setClauses[] = '`product_slug` = ?';
            $params[]     = $this->generateSlug($data['product_name'], $id);
        }

        $setClauses[] = '`is_active` = 0';
        $setClauses[] = '`updated_date` = NOW()';
        $params[]     = $id;
        $params[]     = $designedBy;

        $sql  = "UPDATE {$this->table} SET " . implode(', ', $setClauses)
              . " WHERE id = ? AND designed_by = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Designer deletes their product (only if still draft/inactive).
     */
    public function deleteProduct($id, $designedBy) {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id = ? AND designed_by = ? AND is_active = 0"
        );
        $stmt->execute([$id, $designedBy]);
        return $stmt->rowCount() > 0;
    }

    // =========================================================================
    // ADMIN — APPROVE / REJECT / FEATURE
    // =========================================================================

    public function approve($id) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET is_active = 1, updated_date = NOW() WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    public function reject($id) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET is_active = 0, updated_date = NOW() WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    public function setFeatured($id, $value = 1) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET is_featured = ?, updated_date = NOW() WHERE id = ?"
        );
        return $stmt->execute([$value, $id]);
    }

    public function getPendingReview() {
        $sql = "SELECT p.*,
                       c.category_name,
                       CONCAT(d.first_name, ' ', d.last_name) AS designer_name,
                       COALESCE(prs.review_status, 'pending') AS review_status,
                       prs.submitted_at
                FROM {$this->table} p
                LEFT JOIN categories c              ON c.id  = p.category_id
                LEFT JOIN designers d               ON d.id  = p.designed_by
                LEFT JOIN product_review_status prs ON prs.product_id = p.id
                WHERE p.is_active = 0
                  AND COALESCE(prs.review_status, 'pending') IN ('pending', 'under_review')
                ORDER BY prs.submitted_at ASC, p.added_date ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // REVIEW STATUS
    // =========================================================================

    public function createReviewStatus($productId) {
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO product_review_status (product_id, review_status) VALUES (?, 'pending')"
        );
        $stmt->execute([$productId]);
    }

    public function resetReviewStatus($productId) {
        $stmt = $this->db->prepare(
            "INSERT INTO product_review_status (product_id, review_status)
             VALUES (?, 'pending')
             ON DUPLICATE KEY UPDATE review_status='pending', rejection_reason=NULL, updated_at=NOW()"
        );
        $stmt->execute([$productId]);
    }

    public function submitForReview($productId) {
        $stmt = $this->db->prepare(
            "INSERT INTO product_review_status (product_id, review_status, submitted_at)
             VALUES (?, 'under_review', NOW())
             ON DUPLICATE KEY UPDATE review_status='under_review', submitted_at=NOW(), updated_at=NOW()"
        );
        $stmt->execute([$productId]);
    }

    // =========================================================================
    // SIZES
    // =========================================================================

    public function getSizes($productId) {
        $stmt = $this->db->prepare(
            "SELECT ps.*, s.size_name, s.size_code
             FROM product_sizes ps
             LEFT JOIN sizes s ON ps.size_id = s.id
             WHERE ps.product_id = ?
             ORDER BY s.sort_order ASC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function syncSizes($productId, array $sizeData) {
        $this->db->prepare("DELETE FROM product_sizes WHERE product_id = ?")->execute([$productId]);
        if (empty($sizeData)) return;
        $stmt = $this->db->prepare(
            "INSERT INTO product_sizes (product_id, size_id, stock_quantity, price_adjustment, is_available)
             VALUES (?, ?, ?, ?, 1)"
        );
        foreach ($sizeData as $row) {
            $stmt->execute([
                $productId,
                $row['size_id'],
                $row['stock_quantity']   ?? 0,
                $row['price_adjustment'] ?? 0.00,
            ]);
        }
    }

    public function hasSizes(int $productId): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM product_sizes WHERE product_id = ?");
        $stmt->execute([$productId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function isSizeValid(int $productId, int $sizeId): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM product_sizes WHERE product_id = ? AND size_id = ?"
        );
        $stmt->execute([$productId, $sizeId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getAllSizes() {
        try {
            $stmt = $this->db->query("SELECT * FROM sizes ORDER BY sort_order, size_name");
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return [];
        }
    }

    // =========================================================================
    // CATEGORIES (used by designer product forms)
    // =========================================================================

    public function getActiveCategories() {
        $stmt = $this->db->query(
            "SELECT id, category_name FROM categories WHERE is_active = 'active' ORDER BY category_name"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getSubCategories($categoryId) {
        if (!$categoryId) return [];
        $stmt = $this->db->prepare(
            "SELECT id, sub_category_name FROM sub_categories WHERE category_id = ? ORDER BY sub_category_name"
        );
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getSubcategoriesByCategories(array $categoryIds) {
        if (empty($categoryIds)) return [];
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT sc.id, sc.sub_category_name, sc.category_id
             FROM sub_categories sc
             WHERE sc.category_id IN ($placeholders)
             ORDER BY sc.category_id ASC, sc.sub_category_name ASC"
        );
        $stmt->execute(array_values($categoryIds));
        return $stmt->fetchAll();
    }

    // =========================================================================
    // STOCK
    // =========================================================================

    public function updateStock($productId, $quantity) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET stock = stock + ? WHERE id = ?"
        );
        return $stmt->execute([$quantity, $productId]);
    }

    // =========================================================================
    // SLUG HELPERS
    // =========================================================================

    public function slugExists($slug, $excludeId = null) {
        $sql  = "SELECT id FROM {$this->table} WHERE product_slug = :slug";
        if ($excludeId) $sql .= " AND id != :exclude_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        if ($excludeId) $stmt->bindParam(':exclude_id', $excludeId);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    public function generateSlug($productName, $excludeId = null) {
        $slug         = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $productName)));
        $originalSlug = $slug;
        $counter      = 1;
        while ($this->slugExists($slug, $excludeId)) {
            $slug = $originalSlug . '-' . $counter++;
        }
        return $slug;
    }
}