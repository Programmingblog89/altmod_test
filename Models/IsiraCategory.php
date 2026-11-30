<?php
namespace Models;

class IsiraCategory extends Model {
    protected $table = 'isira_categories';

    public static function nameToSlug(string $name): string {
        return strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
    }

    public function getAll(): array {
        $stmt = $this->db->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM isira_products p WHERE p.category_id = c.id) AS product_count
             FROM {$this->table} c
             ORDER BY c.sort_order ASC, c.name ASC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getActive(): array {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table}
             WHERE is_active = 1
             ORDER BY sort_order ASC, name ASC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
        $stmt->execute([(int)$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool {
        $sql = "SELECT id FROM {$this->table} WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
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

    public function hasProducts(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM isira_products WHERE category_id = ?");
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}