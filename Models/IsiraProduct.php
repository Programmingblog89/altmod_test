<?php
namespace Models;

class IsiraProduct extends Model {
    protected $table = 'isira_products';

    public static function nameToSlug(string $name): string {
        return strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
    }

    public function getAll(?int $categoryId = null): array {
        $sql = "SELECT p.*, c.name AS category_name,
                       (SELECT image_path FROM isira_product_images i
                        WHERE i.product_id = p.id AND i.is_primary = 1 LIMIT 1) AS primary_image,
                       (SELECT COUNT(*) FROM isira_product_altmod a WHERE a.isira_product_id = p.id) AS altmod_count
                FROM {$this->table} p
                LEFT JOIN isira_categories c ON c.id = p.category_id";
        $params = [];
        if ($categoryId) {
            $sql .= " WHERE p.category_id = ?";
            $params[] = $categoryId;
        }
        $sql .= " ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name
             FROM {$this->table} p
             LEFT JOIN isira_categories c ON c.id = p.category_id
             WHERE p.id = ? LIMIT 1"
        );
        $stmt->execute([(int)$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function skuExists(string $sku, ?int $excludeId = null): bool {
        $sql = "SELECT id FROM {$this->table} WHERE sku = ?";
        $params = [$sku];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql . " LIMIT 1");
        $stmt->execute($params);
        return (bool)$stmt->fetch();
    }

    public function create($data): int {
        $data = (array)$data;
        $cols = implode(', ', array_map(fn($k) => "`{$k}`", array_keys($data)));
        $places = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$cols}) VALUES ({$places})");
        $stmt->execute(array_values($data));
        return (int)$this->db->lastInsertId();
    }

    public function update($id, $data): bool {
        $data = (array)$data;
        $set = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$set} WHERE id = ?");
        return $stmt->execute([...array_values($data), (int)$id]);
    }

    public function delete($id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }

    // Images
    public function getImages(int $productId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM isira_product_images
             WHERE product_id = ?
             ORDER BY is_primary DESC, sort_order ASC, id ASC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function addImage(int $productId, string $path, bool $isPrimary = false, int $sort = 0): int {
        if ($isPrimary) {
            $this->db->prepare("UPDATE isira_product_images SET is_primary = 0 WHERE product_id = ?")
                     ->execute([$productId]);
        }
        $stmt = $this->db->prepare(
            "INSERT INTO isira_product_images (product_id, image_path, is_primary, sort_order, created_at)
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->execute([$productId, $path, $isPrimary ? 1 : 0, $sort]);
        return (int)$this->db->lastInsertId();
    }

    public function findImage(int $imageId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM isira_product_images WHERE id = ? LIMIT 1");
        $stmt->execute([$imageId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function deleteImage(int $imageId): bool {
        $stmt = $this->db->prepare("DELETE FROM isira_product_images WHERE id = ?");
        return $stmt->execute([$imageId]);
    }

    public function setPrimaryImage(int $productId, int $imageId): bool {
        $this->db->prepare("UPDATE isira_product_images SET is_primary = 0 WHERE product_id = ?")
                 ->execute([$productId]);
        $stmt = $this->db->prepare(
            "UPDATE isira_product_images SET is_primary = 1 WHERE id = ? AND product_id = ?"
        );
        return $stmt->execute([$imageId, $productId]);
    }

    // Altmod links
    public function getLinkedAltmodIds(int $isiraProductId): array {
        $stmt = $this->db->prepare(
            "SELECT altmod_product_id FROM isira_product_altmod WHERE isira_product_id = ?"
        );
        $stmt->execute([$isiraProductId]);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function getLinkedAltmodProducts(int $isiraProductId): array {
        $stmt = $this->db->prepare(
            "SELECT p.id, p.product_name, p.slug,
                    (SELECT image_path FROM product_images pi
                     WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) AS primary_image
             FROM isira_product_altmod a
             JOIN products p ON p.id = a.altmod_product_id
             WHERE a.isira_product_id = ?
             ORDER BY p.product_name ASC"
        );
        $stmt->execute([$isiraProductId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function syncAltmodLinks(int $isiraProductId, array $altmodIds): void {
        $this->db->prepare("DELETE FROM isira_product_altmod WHERE isira_product_id = ?")
                 ->execute([$isiraProductId]);
        $stmt = $this->db->prepare(
            "INSERT INTO isira_product_altmod (isira_product_id, altmod_product_id, created_at)
             VALUES (?, ?, NOW())"
        );
        foreach (array_unique(array_map('intval', $altmodIds)) as $pid) {
            if ($pid > 0) {
                $stmt->execute([$isiraProductId, $pid]);
            }
        }
    }

    public function isLowStock(array $product): bool {
        if (empty($product['manage_stock'])) {
            return false;
        }
        return (int)$product['stock'] <= (int)($product['stock_alert'] ?? 5);
    }

    public function getSuggestedForAltmodProduct(int $altmodProductId, int $limit = 8): array {
        $limit = max(1, min(50, $limit));
        $stmt = $this->db->prepare(
            "SELECT p.*,
                    c.name AS category_name,
                    (SELECT image_path FROM isira_product_images i
                     WHERE i.product_id = p.id AND i.is_primary = 1 LIMIT 1) AS primary_image
             FROM isira_product_altmod a
             JOIN {$this->table} p ON p.id = a.isira_product_id
             LEFT JOIN isira_categories c ON c.id = p.category_id
             WHERE a.altmod_product_id = ?
               AND p.is_active = 1
             ORDER BY p.created_at DESC
             LIMIT {$limit}"
        );
        $stmt->execute([$altmodProductId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getActiveForSelect(): array {
        $stmt = $this->db->query(
            "SELECT p.id, p.name, p.sku,
                    (SELECT image_path FROM isira_product_images i
                     WHERE i.product_id = p.id AND i.is_primary = 1 LIMIT 1) AS primary_image
             FROM {$this->table} p
             WHERE p.is_active = 1
             ORDER BY p.name ASC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function getActiveForListing($categoryId = null, $limit = 48) {
    $limit = max(1, (int)$limit);

    if ($categoryId) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE is_active = 1 AND category_id = ?
             ORDER BY id DESC
             LIMIT {$limit}"
        );
        $stmt->execute([(int)$categoryId]);
    } else {
        // ALL active accessories products
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table}
             WHERE is_active = 1
             ORDER BY id DESC
             LIMIT {$limit}"
        );
    }

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}



}