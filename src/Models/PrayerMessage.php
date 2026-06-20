<?php

namespace Src\Models;

class PrayerMessage extends BaseModel {
    protected $table = 'prayer_messages';

    public function createMessage($data) {
        $query = "INSERT INTO " . $this->table . " (subject, body, type, recipient_group, status) 
                  VALUES (:subject, :body, :type, :recipient_group, :status)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':subject', $data['subject']);
        $stmt->bindParam(':body', $data['body']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':recipient_group', $data['recipient_group']);
        $status = $data['status'] ?? 'Sent';
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function getAllMessages() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
