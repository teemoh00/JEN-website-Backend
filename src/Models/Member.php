<?php

namespace Src\Models;

use PDO;

class Member extends BaseModel {
    protected $table = 'members';

    public function findAllWithCell() {
        $query = "
            SELECT m.*, c.name as cell_group, 
                   CASE WHEN cm.id IS NOT NULL THEN 'Committed Member' ELSE 'Regular Member' END as commitment_status
            FROM " . $this->table . " m 
            LEFT JOIN cells c ON m.cell_group_id = c.id
            LEFT JOIN committed_members cm ON m.id = cm.member_id
        ";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCommitment($commitment) {
        $query = "
            SELECT m.*, c.name as cell_group, 
                   'Committed Member' as commitment_status
            FROM " . $this->table . " m 
            LEFT JOIN cells c ON m.cell_group_id = c.id
            INNER JOIN committed_members cm ON m.id = cm.member_id
        ";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCellId($cellId) {
        $query = "
            SELECT m.*, c.name as cell_group, 
                   CASE WHEN cm.id IS NOT NULL THEN 'Committed Member' ELSE 'Regular Member' END as commitment_status
            FROM " . $this->table . " m 
            LEFT JOIN cells c ON m.cell_group_id = c.id
            LEFT JOIN committed_members cm ON m.id = cm.member_id
            WHERE m.cell_group_id = :cell_id
        ";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':cell_id' => $cellId]);
        return $stmt->fetchAll();
    }

    public function getStats() {
        $query = "SELECT COUNT(*) as total_members FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $total = $stmt->fetchColumn();

        return [
            'total_members' => $total,
            'active_members' => $total, // Mocking active for now
            'new_this_month' => 0,
            'inactive_members' => 0
        ];
    }
}
