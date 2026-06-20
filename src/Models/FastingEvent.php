<?php

namespace Src\Models;

class FastingEvent extends BaseModel {
    protected $table = 'fasting_events';

    public function createEvent($data) {
        $query = "INSERT INTO " . $this->table . " (title, start_date, end_date, description) 
                  VALUES (:title, :start_date, :end_date, :description)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':start_date', $data['start_date']);
        $stmt->bindParam(':end_date', $data['end_date']);
        $stmt->bindParam(':description', $data['description']);
        return $stmt->execute();
    }

    public function getAllEvents() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY start_date DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getEventById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
