<?php
namespace Models;

class Brand extends Model {
    protected $table = 'brands';

    /**
     * Get all active brands (used by product forms etc.)
     */
    public function getActive() {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY name ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Get all ADMIN/SITE brands (designer_id IS NULL) with creator name from users table.
     * Used by existing BrandController@index for the site brands table.
     */
    public function getAll() {
        $sql = "SELECT b.*, u.name AS added_by_name
                FROM {$this->table} b
                LEFT JOIN users u ON u.id = b.added_by
                WHERE b.designer_id IS NULL
                ORDER BY b.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // DESIGNER — onboarding view
    // =========================================================================

    /**
     * Brands a designer can see on their onboarding page:
     * - Their own submitted brands (any status)
     * - All admin/global approved brands
     */
    public function getForDesigner(int $designerId): array {
        // Only return brands submitted by THIS designer — no global brands shown here
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE designer_id = ?
             ORDER BY created_at DESC"
        );
        $stmt->execute([$designerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // DESIGNER — add / delete
    // =========================================================================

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
    // DUPLICATE CHECK
    // =========================================================================

    /**
     * Check if brand name already taken — simple case-insensitive exact match.
     * Returns the matching row or null.
     */
    public function nameExists(string $name, ?int $excludeId = null): ?array {
        $sql    = "SELECT id, name, designer_id, is_global, status
                   FROM {$this->table}
                   WHERE LOWER(TRIM(name)) = LOWER(TRIM(?))";
        $params = [$name];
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
    // ADMIN — approve / reject / create global
    // =========================================================================

    /**
     * Admin: get ALL designer-submitted brands with designer info from designers table.
     * Joins designers table (NOT users table) for name/email.
     */
    public function getAllDesignerBrands(?string $status = null): array {
        $sql = "SELECT
                    b.id,
                    b.name,
                    b.brand_logo,
                    b.image,
                    b.brand_description,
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
     * Admin approves a designer-submitted brand.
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
     * Admin rejects a designer-submitted brand.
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
}