<?php

namespace Src\Models;

class FastingCommitment extends BaseModel {
    protected $table = 'fasting_commitments';

    public function commit($data) {
        $query = "INSERT INTO " . $this->table . " (fasting_event_id, full_name, email, phone, days_fasting) 
                  VALUES (:fasting_event_id, :full_name, :email, :phone, :days_fasting)";
        $stmt = $this->db->prepare($query);
        $eventId = $data['fasting_event_id'] ?? null;
        $stmt->bindParam(':fasting_event_id', $eventId);
        $stmt->bindParam(':full_name', $data['full_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':days_fasting', $data['days_fasting']);
        return $stmt->execute();
    }

    public function getAllCommitments() {
        $query = "SELECT fc.*, fe.title as event_title 
                  FROM " . $this->table . " fc
                  LEFT JOIN fasting_events fe ON fc.fasting_event_id = fe.id
                  ORDER BY fc.created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
