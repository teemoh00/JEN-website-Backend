<?php

namespace Src\Models;

class PropheticInstruction extends BaseModel {
    protected $table = 'prophetic_instructions';

    public function createInstruction($data) {
        $query = "INSERT INTO " . $this->table . " (title, purpose, date, status) 
                  VALUES (:title, :purpose, :date, :status)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':purpose', $data['purpose']);
        $stmt->bindParam(':date', $data['date']);
        $status = $data['status'] ?? 'Not Fulfilled';
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function getAllInstructions() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY date DESC, created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
