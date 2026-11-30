<?php
namespace Models;

class Brand extends Model {
    protected $table = 'brands';

    // =========================================================================
    // HELPERS
    // =========================================================================

    /**
     * Convert brand name to URL-safe slug on the fly.
     * "Silk & Thread" → "silk-thread"
     * Brand name is UNIQUE in DB so derived slug is also unique.
     */
    public static function nameToSlug(string $name): string {
        return strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
    }

    // =========================================================================
    // BASIC LOOKUPS
    // =========================================================================

    /**
     * Get a single brand by ID.
     * NOTE: no `int` type hint on $id here — must match parent Model::find($id)
     * signature exactly (PHP forbids a child method from narrowing a parent's
     * parameter type). Cast to int internally instead.
     */
    public function find($id): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1"
        );
        $stmt->execute([(int) $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get all active brands (used in admin dropdowns / product form).
     */
    public function getActive(): array {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table}
             WHERE is_active = 1
             ORDER BY name ASC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all ADMIN/SITE brands (designer_id IS NULL) with creator name from users table.
     * Used by BrandController@index for the site brands table.
     */
    public function getAll(): array {
        $sql = "SELECT b.*, u.name AS added_by_name
                FROM {$this->table} b
                LEFT JOIN users u ON u.id = b.added_by
                WHERE b.designer_id IS NULL
                ORDER BY b.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get ALL brands (any designer_id, any status) with designer name (admin list page).
     */
    public function getAllWithDesigner(): array {
        $stmt = $this->db->query(
            "SELECT b.*,
                    CONCAT(d.first_name, ' ', d.last_name) AS designer_name
             FROM {$this->table} b
             LEFT JOIN designers d ON b.designer_id = d.id
             ORDER BY b.created_at DESC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // DESIGNER — onboarding / own brands
    // =========================================================================

    /**
     * Get brands submitted by a specific designer (any status).
     */
    public function getByDesigner(int $designerId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE designer_id = ?
             ORDER BY created_at DESC"
        );
        $stmt->execute([$designerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Alias of getByDesigner() — kept for callers using the newer name
     * (designer onboarding page).
     */
    public function getForDesigner(int $designerId): array {
        return $this->getByDesigner($designerId);
    }

    /**
     * Get only APPROVED brands for a specific designer (for product brand dropdown).
     */
    public function getApprovedForDesigner(int $designerId): array {
        $stmt = $this->db->prepare(
            "SELECT id, name, brand_logo FROM {$this->table}
             WHERE designer_id = ? AND status = 'approved'
             ORDER BY name ASC"
        );
        $stmt->execute([$designerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Designer submits a new brand → status = pending, needs admin approval.
     */
    public function addDesignerBrand(
        int    $designerId,
        string $name,
        string $description = '',
        string $logoPath    = ''
    ): int {
        // added_by is excluded — it references the users table.
        // Designer brands use designer_id instead.
        // NOTE: Run brands_alter_addedby.sql to make added_by nullable if not done yet.
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table}
             (name, image, brand_logo, brand_description,
              designer_id, is_global, is_active, status,
              added_by, created_at, updated_at)
             VALUES (?, NULL, ?, ?, ?, 0, 0, 'pending',
             ?, NOW(), NOW())"
        );
        $stmt->execute([
            trim($name),
            $logoPath    ?: null,
            $description ?: null,
            $designerId,
            $designerId,  // added_by = designer_id as fallback
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Designer can only delete their OWN pending brands.
     */
    public function deletePending(int $id, int $designerId): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table}
             WHERE id = ? AND designer_id = ? AND status = 'pending'"
        );
        $stmt->execute([$id, $designerId]);
        return $stmt->rowCount() > 0;
    }

    // =========================================================================
    // GENERIC CRUD
    // =========================================================================

    /**
     * Create a new brand (generic — any fields).
     * NOTE: no `array` type hint on $data — must match parent
     * Model::create($data) signature exactly (PHP forbids narrowing a
     * parent's parameter type in an override). Cast/validate internally.
     */
    public function create($data): int {
        $data   = (array) $data;
        $cols   = implode(', ', array_keys($data));
        $places = implode(', ', array_fill(0, count($data), '?'));
        $stmt   = $this->db->prepare(
            "INSERT INTO {$this->table} ({$cols}) VALUES ({$places})"
        );
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update a brand (generic — any fields).
     * NOTE: no `int`/`array` type hints — must match parent
     * Model::update($id, $data) signature exactly.
     */
    public function update($id, $data): bool {
        $data = (array) $data;
        $set  = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET {$set} WHERE id = ?"
        );
        return $stmt->execute([...array_values($data), (int) $id]);
    }

    /**
     * Delete a brand.
     * NOTE: no `int` type hint — must match parent Model::delete($id)
     * signature exactly.
     */
    public function delete($id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id = ?"
        );
        return $stmt->execute([(int) $id]);
    }

    // =========================================================================
    // DUPLICATE / SEARCH
    // =========================================================================

    /**
     * Check if a brand name already exists (unique check).
     * Checks BOTH exact match and case-insensitive match to cover all collation
     * scenarios. Returns the matching row (or null) instead of a plain bool so
     * callers can inspect status/ownership before blocking submission.
     */
    public function nameExists(string $name, ?int $excludeId = null): ?array {
        $trimmed = trim($name);
        $sql     = "SELECT id, name, designer_id, is_global, status
                    FROM {$this->table}
                    WHERE (name = ? OR LOWER(name) = LOWER(?))";
        $params  = [$trimmed, $trimmed];
        if ($excludeId) { $sql .= " AND id != ?"; $params[] = $excludeId; }
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Live search for suggestions dropdown.
     */
    public function searchSimilar(string $query, int $limit = 6): array {
        $stmt = $this->db->prepare(
            "SELECT id, name, designer_id, is_global, status
             FROM {$this->table}
             WHERE name LIKE ?
             ORDER BY is_global DESC, status ASC, name ASC
             LIMIT ?"
        );
        $stmt->execute(['%' . $query . '%', $limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // ADMIN — approvals
    // =========================================================================

    /**
     * Get pending brands awaiting admin approval (simple list).
     */
    public function getPending(): array {
        $stmt = $this->db->query(
            "SELECT b.*,
                    CONCAT(d.first_name, ' ', d.last_name) AS designer_name
             FROM {$this->table} b
             LEFT JOIN designers d ON b.designer_id = d.id
             WHERE b.status = 'pending'
             ORDER BY b.created_at DESC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Admin: get ALL designer-submitted brands (optionally filtered by status)
     * with designer info joined from the designers table.
     */
    public function getAllDesignerBrands(?string $status = null): array {
        $sql = "SELECT
                    b.id,
                    b.name,
                    b.brand_logo,
                    b.image,
                    b.brand_description,
                    b.about_brand,
                    b.is_global,
                    b.status,
                    b.rejection_reason,
                    b.created_at,
                    b.updated_at,
                    b.designer_id,
                    d.first_name,
                    d.last_name,
                    d.email AS designer_email
                FROM {$this->table} b
                INNER JOIN designers d ON d.id = b.designer_id
                WHERE b.designer_id IS NOT NULL";

        $params = [];
        if ($status && $status !== 'all') {
            $sql    .= " AND b.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY b.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Stats for admin dashboard cards.
     */
    public function getDesignerBrandStats(): array {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*)                                       AS total,
                COUNT(CASE WHEN status='pending'  THEN 1 END) AS pending,
                COUNT(CASE WHEN status='approved' THEN 1 END) AS approved,
                COUNT(CASE WHEN status='rejected' THEN 1 END) AS rejected,
                COUNT(CASE WHEN is_global=1       THEN 1 END) AS global_brands
             FROM {$this->table}
             WHERE designer_id IS NOT NULL"
        );
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Approve a brand (generic — works for any brand row, global or designer).
     */
    public function approve(int $id, int $adminId): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status      = 'approved',
                 approved_by = ?,
                 approved_at = NOW(),
                 updated_at  = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$adminId, $id]);
    }

    /**
     * Reject a brand with a reason (generic — works for any brand row).
     */
    public function reject(int $id, string $reason): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status           = 'rejected',
                 rejection_reason = ?,
                 updated_at       = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$reason, $id]);
    }

    /**
     * Admin approves a designer-submitted brand specifically.
     * Also flips is_active = 1 and clears any previous rejection reason.
     */
    public function approveBrand(int $id, int $adminId): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status           = 'approved',
                 is_active        = 1,
                 approved_by      = ?,
                 approved_at      = NOW(),
                 rejection_reason = NULL,
                 updated_at       = NOW()
             WHERE id = ? AND designer_id IS NOT NULL"
        );
        return $stmt->execute([$adminId, $id]);
    }

    /**
     * Admin rejects a designer-submitted brand specifically.
     * Also flips is_active = 0.
     */
    public function rejectBrand(int $id, string $reason): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status           = 'rejected',
                 is_active        = 0,
                 rejection_reason = ?,
                 updated_at       = NOW()
             WHERE id = ? AND designer_id IS NOT NULL"
        );
        return $stmt->execute([$reason, $id]);
    }

    /**
     * Admin creates a global brand — auto-approved, visible to all designers.
     * added_by = admin user id (from users table).
     */
    public function createGlobalBrand(
        string $name,
        string $description = '',
        string $logoPath    = '',
        int    $adminId     = 0
    ): int {
        $existing = $this->nameExists($name);
        if ($existing) {
            throw new \Exception('"' . htmlspecialchars($name) . '" already exists.');
        }
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table}
             (name, image, brand_logo, brand_description,
              designer_id, is_global, is_active, status,
              added_by, approved_by, approved_at,
              created_at, updated_at)
             VALUES (?, ?, ?, ?, NULL, 1, 1, 'approved', ?, ?, NOW(), NOW(), NOW())"
        );
        $stmt->execute([
            trim($name),
            $logoPath ?: null,
            $logoPath ?: null,
            $description ?: null,
            $adminId,
            $adminId,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Get approved global brands (admin/site brands visible to all designers).
     */
    public function getGlobal(): array {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table}
             WHERE is_global  = 1
               AND status     = 'approved'
               AND is_active  = 1
             ORDER BY name ASC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // HOMEPAGE / BRAND PROFILE PAGE
    // =========================================================================

    /**
     * Homepage logo scroll — approved non-global designer brands with logo.
     * Attaches slug derived from name so the view can build the href.
     */
    public function getApprovedDesignerBrandsForHomepage(int $limit = 24): array {
        $limit = (int) $limit; // guarantee integer, safe to interpolate
        $stmt  = $this->db->query(
            "SELECT id, name, brand_logo, image, brand_description
             FROM {$this->table}
             WHERE is_global  = 0
               AND status     = 'approved'
               AND is_active  = 1
               AND brand_logo IS NOT NULL
               AND brand_logo != ''
             ORDER BY approved_at DESC
             LIMIT {$limit}"
        );
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['slug'] = self::nameToSlug($row['name']);
        }
        return $rows;
    }

    /**
     * Get ALL approved, active, non-global designer brands for the public
     * brand directory page (/brands). Unlike getApprovedDesignerBrandsForHomepage()
     * this does NOT require a logo — the view falls back to a letter avatar
     * for brands that haven't uploaded one yet.
     */
    public function getAllApprovedBrands(): array {
        $stmt = $this->db->query(
            "SELECT id, name, brand_logo, image, brand_description, approved_at
             FROM {$this->table}
             WHERE is_global  = 0
               AND status     = 'approved'
               AND is_active  = 1
             ORDER BY name ASC"
        );
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['slug'] = self::nameToSlug($row['name']);
        }
        return $rows;
    }

    /**
     * Find a single approved brand by its name-derived slug.
     * Joins full designer info for the brand profile page.
     */
    public function findBySlug(string $slug): ?array {
        $stmt = $this->db->prepare(
            "SELECT b.*,
                    d.first_name,
                    d.last_name,
                    d.city,
                    d.state,
                    d.photo_file              AS designer_photo,
                    d.industrial_experience,
                    d.fashion_show_participation,
                    d.work_portfolio          AS designer_portfolio,
                    d.alumni_of
             FROM {$this->table} b
             LEFT JOIN designers d ON b.designer_id = d.id
             WHERE b.status    = 'approved'
               AND b.is_active = 1"
        );
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            if (self::nameToSlug($row['name']) === $slug) {
                $row['slug']          = $slug;
                $row['designer_name'] = trim(
                    ($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')
                );
                return $row;
            }
        }
        return null;
    }

    /**
     * Get all active approved products for a brand with primary image.
     *
     * FIX: products.category_id / products.subcategory_id don't exist —
     * categorization is many-to-many via product_categories /
     * product_subcategories. Joins now go through those junction tables,
     * and results are grouped per product with category/subcategory names
     * concatenated (same '||'-delimited pattern used in Product::getAll()),
     * since a product can carry more than one of each now.
     */
    public function getProductsByBrand(int $brandId): array {
        $stmt = $this->db->prepare(
            "SELECT p.*,
                    GROUP_CONCAT(DISTINCT c.category_name ORDER BY c.category_name SEPARATOR '||') AS category_names,
                    GROUP_CONCAT(DISTINCT sc.sub_category_name ORDER BY sc.sub_category_name SEPARATOR '||') AS sub_category_names,
                    pi.image_path AS primary_image
             FROM products p
             LEFT JOIN product_categories pc ON pc.product_id = p.id
             LEFT JOIN categories c ON c.id = pc.category_id
             LEFT JOIN product_subcategories psc ON psc.product_id = p.id
             LEFT JOIN sub_categories sc ON sc.id = psc.subcategory_id
             LEFT JOIN product_images pi ON pi.product_id = p.id
                                        AND pi.is_primary  = 1
             WHERE p.brand_id  = ?
               AND p.is_active = 1
             GROUP BY p.id
             ORDER BY p.added_date DESC"
        );
        $stmt->execute([$brandId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // STATS
    // =========================================================================

    /**
     * Count total approved designer brands (for stats).
     */
    public function countApproved(): int {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM {$this->table}
             WHERE status = 'approved' AND is_active = 1"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count pending brands (for admin badge).
     */
    public function countPending(): int {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE status = 'pending'"
        );
        return (int) $stmt->fetchColumn();
    }
}