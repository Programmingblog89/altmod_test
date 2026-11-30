<?php
namespace Models;

class IsiraBanner extends Model {
    protected $table = 'isira_banners';

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY sort_order ASC, id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getActive() {
        $sql = "SELECT * FROM {$this->table}
                WHERE is_active = 1
                ORDER BY sort_order ASC, id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // === ISIRA / BANNER ADD === homepage + both
    public function getForHomepage() {
        $sql = "SELECT * FROM {$this->table}
                WHERE is_active = 1
                  AND show_on IN ('homepage', 'both')
                ORDER BY sort_order ASC, id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // === ISIRA / BANNER ADD === accessories + both
    public function getForAccessories() {
        $sql = "SELECT * FROM {$this->table}
                WHERE is_active = 1
                  AND show_on IN ('accessories', 'both')
                ORDER BY sort_order ASC, id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
        $stmt->execute([(int)$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // No type hints — must match parent Model::create($data)
    public function create($data) {
        $cols = array_keys($data);
        $placeholders = array_map(function ($c) {
            return ':' . $c;
        }, $cols);
        $sql = "INSERT INTO {$this->table} (" . implode(',', $cols) . ")
                VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->db->prepare($sql);
        foreach ($data as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        if ($stmt->execute()) {
            return (int)$this->db->lastInsertId();
        }
        return false;
    }

    public function update($id, $data) {
        $sets = [];
        foreach ($data as $k => $v) {
            $sets[] = "`$k` = :$k";
        }
        $sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        foreach ($data as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':id', (int)$id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }
}