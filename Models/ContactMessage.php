<?php
namespace Models;

class ContactMessage extends Model {
    protected $table = 'contact_messages';

    /**
     * Save new contact form submission
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (full_name, email, phone, city, subject, message, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'new', NOW())";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $data['city'],
            $data['subject'],
            $data['message'],
        ]);
    }

    /**
     * Get all messages grouped by status counts
     */
    public function getCounts() {
        $sql = "SELECT status, COUNT(*) as total FROM {$this->table} GROUP BY status";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $counts = ['new' => 0, 'in_progress' => 0, 'resolved' => 0];
        foreach ($rows as $row) {
            $counts[$row['status']] = (int)$row['total'];
        }
        return $counts;
    }

    /**
     * Get messages by status
     */
    public function getByStatus($status) {
        $sql = "SELECT cm.*, u.name as resolved_by_name 
                FROM {$this->table} cm
                LEFT JOIN users u ON cm.resolved_by = u.id
                WHERE cm.status = ?
                ORDER BY cm.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    /**
     * Get single message with resolver info
     */
    public function findWithResolver($id) {
        $sql = "SELECT cm.*, u.name as resolved_by_name 
                FROM {$this->table} cm
                LEFT JOIN users u ON cm.resolved_by = u.id
                WHERE cm.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Update status (move to "In Progress")
     */
    public function markInProgress($id) {
        $sql = "UPDATE {$this->table} SET status = 'in_progress' WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Mark as resolved with method (call/whatsapp/email) and notes
     */
    public function markResolved($id, $resolvedVia, $adminNotes, $resolvedBy) {
        $sql = "UPDATE {$this->table} 
                SET status = 'resolved', 
                    resolved_via = ?, 
                    admin_notes = ?, 
                    resolved_by = ?, 
                    resolved_at = NOW() 
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$resolvedVia, $adminNotes, $resolvedBy, $id]);
    }

    /**
     * Reopen a resolved/in-progress message back to "New"
     */
    public function reopen($id) {
        $sql = "UPDATE {$this->table} 
                SET status = 'new', resolved_via = NULL, resolved_by = NULL, resolved_at = NULL 
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Delete a message
     */
    public function deleteMessage($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}