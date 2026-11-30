<?php
namespace Models;

class DesignerBrand extends Model {

    protected $table = 'designer_brands';

    // ── Slug helpers ──────────────────────────────────────────────────────────

    private function makeSlug(string $name): string {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));
    }

    private function uniqueSlug(string $name, ?int $excludeId = null): string {
        $base    = $this->makeSlug($name);
        $slug    = $base;
        $counter = 1;
        while (true) {
            $sql    = "SELECT id FROM {$this->table} WHERE brand_slug = ?";
            $params = [$slug];
            if ($excludeId) { $sql .= " AND id != ?"; $params[] = $excludeId; }
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            if (!$stmt->fetch()) break;
            $slug = $base . '-' . $counter++;
        }
        return $slug;
    }

    // ── Designer: get brands ──────────────────────────────────────────────────

    /** Own brands + global approved brands — shown in onboarding */
    public function getForDesigner(int $designerId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE (designer_id = ? OR (is_global = 1 AND status = 'approved'))
             ORDER BY is_global ASC, created_at DESC"
        );
        $stmt->execute([$designerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Only this designer's own brands */
    public function getByDesigner(int $designerId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE designer_id = ?
             ORDER BY created_at DESC"
        );
        $stmt->execute([$designerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // ── Designer: add / delete ────────────────────────────────────────────────

    public function addBrand(int $designerId, string $name, string $description = '', string $logoPath = ''): int {
        $slug = $this->uniqueSlug($name);
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table}
             (designer_id, brand_name, brand_slug, brand_description, brand_logo, is_global, status)
             VALUES (?, ?, ?, ?, ?, 0, 'pending')"
        );
        $stmt->execute([$designerId, trim($name), $slug, trim($description), $logoPath]);
        return (int) $this->db->lastInsertId();
    }

    /** Only pending brands can be deleted by the designer */
    public function deletePending(int $id, int $designerId): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table}
             WHERE id = ? AND designer_id = ? AND status = 'pending'"
        );
        $stmt->execute([$id, $designerId]);
        return $stmt->rowCount() > 0;
    }

    // ── Duplicate / search ────────────────────────────────────────────────────

    /** Returns existing brand if name already taken, null if available */
    public function nameExists(string $name, ?int $excludeId = null): ?array {
        $slug   = $this->makeSlug($name);
        $sql    = "SELECT id, brand_name, designer_id, is_global, status
                   FROM {$this->table} WHERE brand_slug = ?";
        $params = [$slug];
        if ($excludeId) { $sql .= " AND id != ?"; $params[] = $excludeId; }
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    /** Live AJAX search — brands similar to what designer is typing */
    public function searchNames(string $query, int $designerId, int $limit = 8): array {
        $stmt = $this->db->prepare(
            "SELECT id, brand_name, is_global, status,
                    CASE WHEN designer_id = ? THEN 'yours' ELSE 'global' END AS ownership
             FROM {$this->table}
             WHERE brand_name LIKE ?
               AND (designer_id = ? OR is_global = 1)
             ORDER BY is_global DESC, brand_name ASC
             LIMIT ?"
        );
        $stmt->execute([$designerId, '%' . $query . '%', $designerId, $limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // ── Admin: list / approve / reject ───────────────────────────────────────

    public function getAll(?string $status = null): array {
        $sql    = "SELECT db.*, d.first_name, d.last_name, d.email
                   FROM {$this->table} db
                   LEFT JOIN designers d ON d.id = db.designer_id";
        $params = [];
        if ($status) { $sql .= " WHERE db.status = ?"; $params[] = $status; }
        $sql .= " ORDER BY db.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function approve(int $id, int $adminId): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status = 'approved', approved_by = ?, approved_at = NOW(),
                 rejection_reason = NULL, updated_at = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$adminId, $id]);
    }

    public function rejectBrand(int $id, string $reason): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status = 'rejected', rejection_reason = ?, updated_at = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$reason, $id]);
    }

    /** Admin creates a global brand — auto-approved, visible to all designers */
    public function createGlobal(string $name, string $description = '', string $logoPath = '', int $adminId = 0): int {
        $slug = $this->uniqueSlug($name);
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table}
             (designer_id, brand_name, brand_slug, brand_description, brand_logo,
              is_global, status, approved_by, approved_at)
             VALUES (NULL, ?, ?, ?, ?, 1, 'approved', ?, NOW())"
        );
        $stmt->execute([trim($name), $slug, trim($description), $logoPath, $adminId]);
        return (int) $this->db->lastInsertId();
    }

    public function getStatistics(): array {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                COUNT(CASE WHEN status='pending'  THEN 1 END) AS pending,
                COUNT(CASE WHEN status='approved' THEN 1 END) AS approved,
                COUNT(CASE WHEN status='rejected' THEN 1 END) AS rejected,
                COUNT(CASE WHEN is_global=1       THEN 1 END) AS global_brands
             FROM {$this->table}"
        );
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}