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
    // (category_name / sub_category_name below now reflect the PRIMARY
    //  category/subcategory only — used for simple listing columns.
    //  Use getCategoriesForProduct()/getSubcategoriesForProduct() for the
    //  full multi-select list, e.g. to show all tags in the admin table.)
    // =========================================================================

    public function getAll() {
        $sql = "SELECT p.*,
                b.name as brand_name,
                u.name as added_by_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo,
                GROUP_CONCAT(DISTINCT c.category_name ORDER BY c.category_name SEPARATOR '||') as category_names,
                GROUP_CONCAT(DISTINCT sc.sub_category_name ORDER BY sc.sub_category_name SEPARATOR '||') as sub_category_names
                FROM {$this->table} p
                LEFT JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN categories c ON c.id = pc.category_id
                LEFT JOIN product_subcategories psc ON psc.product_id = p.id
                LEFT JOIN sub_categories sc ON sc.id = psc.subcategory_id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN users u ON p.added_by = u.id
                LEFT JOIN designers d ON p.designed_by = d.id
                GROUP BY p.id
                ORDER BY p.added_date DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getActive() {
        $sql = "SELECT p.*,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo,
                GROUP_CONCAT(DISTINCT c.category_name ORDER BY c.category_name SEPARATOR '||') as category_names,
                GROUP_CONCAT(DISTINCT sc.sub_category_name ORDER BY sc.sub_category_name SEPARATOR '||') as sub_category_names
                FROM {$this->table} p
                LEFT JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN categories c ON c.id = pc.category_id
                LEFT JOIN product_subcategories psc ON psc.product_id = p.id
                LEFT JOIN sub_categories sc ON sc.id = psc.subcategory_id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.is_active = 1
                GROUP BY p.id
                ORDER BY p.added_date DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getFeatured($limit = 6) {
        $limit = intval($limit);
        $sql = "SELECT p.*,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.username as username,
                d.photo_file as designer_photo,
                GROUP_CONCAT(DISTINCT c.category_name ORDER BY c.category_name SEPARATOR '||') as category_names,
                GROUP_CONCAT(DISTINCT sc.sub_category_name ORDER BY sc.sub_category_name SEPARATOR '||') as sub_category_names
                FROM {$this->table} p
                LEFT JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN categories c ON c.id = pc.category_id
                LEFT JOIN product_subcategories psc ON psc.product_id = p.id
                LEFT JOIN sub_categories sc ON sc.id = psc.subcategory_id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.is_active = 1 AND p.is_featured = 1
                GROUP BY p.id
                ORDER BY p.added_date DESC
                LIMIT {$limit}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // =========================================================================
    // FETCH — BY CATEGORY / SLUG / ID
    // =========================================================================

    /**
     * Products belonging to a category via the many-to-many junction table.
     *
     * FIX: previously queried p.category_id directly, which doesn't exist on
     * the products table (categorization is fully many-to-many now). Now
     * joins through product_categories instead. Also added an optional
     * $limit param since HomeController calls this with a limit argument.
     */
    public function getByCategory($categoryId, $limit = null) {
        $sql = "SELECT DISTINCT p.*,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                INNER JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE pc.category_id = :category_id AND p.is_active = 1
                ORDER BY p.added_date DESC";
        if ($limit !== null) {
            $sql .= " LIMIT " . intval($limit);
        }
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * NEW: products belonging to a category via the many-to-many table.
     * Use this on category listing/storefront pages so a product tagged
     * with multiple categories shows up under all of them.
     */
    public function getByCategoryMulti($categoryId) {
        // NOTE: sub_category_name is intentionally not selected here — a
        // product can now belong to multiple subcategories via
        // product_subcategories, so there's no single correct value to put
        // in one column. If you need a product's subcategories, call
        // getSubcategoriesForProduct($productId) per row, or GROUP_CONCAT
        // them the way getAll()/getActive()/getFeatured() do.
        $sql = "SELECT DISTINCT p.*,
                c.category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                INNER JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN categories c ON c.id = pc.category_id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE pc.category_id = :category_id AND p.is_active = 1
                ORDER BY p.added_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * NEW: products belonging to a subcategory via the many-to-many table.
     */
    public function getBySubcategoryMulti($subcategoryId) {
        $sql = "SELECT DISTINCT p.*,
                c.category_name,
                sc.sub_category_name,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.photo_file as designer_photo
                FROM {$this->table} p
                INNER JOIN product_subcategories psc ON psc.product_id = p.id
                LEFT JOIN sub_categories sc ON sc.id = psc.subcategory_id
                LEFT JOIN categories c ON c.id = sc.category_id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE psc.subcategory_id = :subcategory_id AND p.is_active = 1
                ORDER BY p.added_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':subcategory_id', $subcategoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * FIX: is_active is a tinyint(1) column on products (0/1), not an enum —
     * comparing it to the string 'active' silently coerces to 0 in MySQL,
     * which meant this was actually returning INACTIVE products only.
     */
    public function getByCategorySection(int $categoryId, int $limit = 12): array {
        $stmt = $this->db->prepare(
            "SELECT DISTINCT p.* FROM {$this->table} p
            INNER JOIN product_categories pc ON pc.product_id = p.id
            WHERE pc.category_id = ? AND p.is_active = 1
            ORDER BY p.added_date DESC
            LIMIT ?"
        );
        $stmt->bindValue(1, $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug($slug) {
        $sql = "SELECT p.*,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.product_slug = :slug";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        $product = $stmt->fetch();
        if ($product) {
            $product['categories']    = $this->getCategoriesForProduct((int)$product['id']);
            $product['subcategories'] = $this->getSubcategoriesForProduct((int)$product['id']);
        }
        return $product;
    }

    public function getWithDetails($id) {
        $sql = "SELECT p.*,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.alumni_of as designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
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

        $product['category_ids']    = $this->getCategoryIds((int) $id);
        $product['subcategory_ids'] = $this->getSubcategoryIds((int) $id);
        $product['categories']      = $this->getCategoriesForProduct((int) $id);
        $product['subcategories']   = $this->getSubcategoriesForProduct((int) $id);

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
    // NEW: MULTI CATEGORY / SUBCATEGORY (many-to-many)
    // =========================================================================

    public function getLinkedIsiraProductIds(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT isira_product_id FROM isira_product_altmod WHERE altmod_product_id = ?"
        );
        $stmt->execute([$productId]);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function syncIsiraProducts(int $productId, array $isiraProductIds): void {
        $this->db->prepare("DELETE FROM isira_product_altmod WHERE altmod_product_id = ?")
                 ->execute([$productId]);

        $ids = array_values(array_unique(array_filter(array_map('intval', $isiraProductIds))));
        if (empty($ids)) return;

        $stmt = $this->db->prepare(
            "INSERT INTO isira_product_altmod (isira_product_id, altmod_product_id, created_at)
             VALUES (?, ?, NOW())"
        );
        foreach ($ids as $isiraId) {
            $stmt->execute([$isiraId, $productId]);
        }
    }

    /**
     * Sync the many-to-many categories for a product.
     */
    public function syncCategories(int $productId, array $categoryIds): void {
        $categoryIds = array_values(array_unique(array_filter(array_map('intval', $categoryIds))));

        $this->db->prepare("DELETE FROM product_categories WHERE product_id = ?")
                ->execute([$productId]);

        if (!empty($categoryIds)) {
            $stmt = $this->db->prepare(
                "INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)"
            );
            foreach ($categoryIds as $catId) {
                $stmt->execute([$productId, $catId]);
            }
        }
        
    }

    /**
     * Sync the many-to-many subcategories for a product.
     */
    public function syncSubcategories(int $productId, array $subcategoryIds): void {
        $subcategoryIds = array_values(array_unique(array_filter(array_map('intval', $subcategoryIds))));

        $this->db->prepare("DELETE FROM product_subcategories WHERE product_id = ?")
                ->execute([$productId]);

        if (!empty($subcategoryIds)) {
            $stmt = $this->db->prepare(
                "INSERT INTO product_subcategories (product_id, subcategory_id) VALUES (?, ?)"
            );
            foreach ($subcategoryIds as $subId) {
                $stmt->execute([$productId, $subId]);
            }
        }
       
    }

    public function getCategoryIds(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT category_id FROM product_categories WHERE product_id = ?"
        );
        $stmt->execute([$productId]);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function getSubcategoryIds(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT subcategory_id FROM product_subcategories WHERE product_id = ?"
        );
        $stmt->execute([$productId]);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function getCategoriesForProduct(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT c.id, c.category_name
             FROM product_categories pc
             JOIN categories c ON c.id = pc.category_id
             WHERE pc.product_id = ?
             ORDER BY c.category_name ASC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getSubcategoriesForProduct(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT sc.id, sc.sub_category_name, sc.category_id
             FROM product_subcategories psc
             JOIN sub_categories sc ON sc.id = psc.subcategory_id
             WHERE psc.product_id = ?
             ORDER BY sc.sub_category_name ASC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // DESIGNER — PUBLIC STOREFRONT (active only)
    // =========================================================================

    public function getByDesigner($designerId) {
        $sql = "SELECT p.*,
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.username as username,
                d.photo_file as designer_photo
                FROM {$this->table} p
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

   public function getByDesignerAll($designedBy, $reviewStatus = null) {
        $sql    = "SELECT p.*,
                        COALESCE(prs.review_status, 'pending') AS review_status,
                        prs.rejection_reason
                FROM {$this->table} p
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

    public function findByDesignerAndId($id, $designedBy) {
        $sql = "SELECT p.*,
                    COALESCE(prs.review_status, 'pending') AS review_status,
                    prs.rejection_reason,
                    prs.reviewed_at
                FROM {$this->table} p
                LEFT JOIN product_review_status prs ON prs.product_id = p.id
                WHERE p.id = ? AND p.designed_by = ?
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $designedBy]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        if ($row) {
            $row['category_ids']    = $this->getCategoryIds((int) $id);
            $row['subcategory_ids'] = $this->getSubcategoryIds((int) $id);
        }
        return $row;
    }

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

    public function createProduct(array $data) {
        $data['product_slug']   = $this->generateSlug($data['product_name'] ?? '');
        $data['is_active']      = 0;
        $data['is_featured']    = 0;
        $data['is_recommended'] = 0;
        $data['added_date']     = date('Y-m-d H:i:s');
        $data['updated_date']   = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    public function updateProduct($id, $designedBy, array $data) {
        $allowed = [
            'product_name',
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

    public function approveReviewStatus($productId, $reviewedBy) {
        $stmt = $this->db->prepare(
            "UPDATE product_review_status
             SET review_status = 'approved',
                 reviewed_by   = ?,
                 reviewed_at   = NOW(),
                 updated_at    = NOW()
             WHERE product_id = ?"
        );
        return $stmt->execute([$reviewedBy, $productId]);
    }

    public function rejectReviewStatus($productId, $reviewedBy, $reason) {
        $stmt = $this->db->prepare(
            "UPDATE product_review_status
             SET review_status    = 'rejected',
                 rejection_reason = ?,
                 reviewed_by      = ?,
                 reviewed_at      = NOW(),
                 updated_at       = NOW()
             WHERE product_id = ?"
        );
        return $stmt->execute([$reason, $reviewedBy, $productId]);
    }

    public function setFeatured($id, $value = 1) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET is_featured = ?, updated_date = NOW() WHERE id = ?"
        );
        return $stmt->execute([$value, $id]);
    }

    public function getPendingReview() {
        $sql = "SELECT p.*,
                    CONCAT(d.first_name, ' ', d.last_name) AS designer_name,
                    COALESCE(prs.review_status, 'pending') AS review_status,
                    prs.submitted_at,
                    GROUP_CONCAT(DISTINCT c.category_name ORDER BY c.category_name SEPARATOR '||') as category_names
                FROM {$this->table} p
                LEFT JOIN designers d               ON d.id  = p.designed_by
                LEFT JOIN product_review_status prs ON prs.product_id = p.id
                LEFT JOIN product_categories pc     ON pc.product_id = p.id
                LEFT JOIN categories c              ON c.id = pc.category_id
                WHERE p.is_active = 0
                AND COALESCE(prs.review_status, 'pending') IN ('pending', 'under_review')
                GROUP BY p.id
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

    public function productCodeExists(string $code, ?int $excludeId = null): bool {
        $sql    = "SELECT id FROM {$this->table} WHERE product_code = ?";
        $params = [$code];
        if ($excludeId) {
            $sql    .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetch();
    }

    public function styleNoExists(string $styleNo, ?int $excludeId = null): bool {
        $sql    = "SELECT id FROM {$this->table} WHERE style_no = ?";
        $params = [$styleNo];
        if ($excludeId) {
            $sql    .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetch();
    }
}