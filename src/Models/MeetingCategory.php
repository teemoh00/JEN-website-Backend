<?php

namespace Src\Models;

use PDO;

class MeetingCategory extends BaseModel {
    protected $table = 'meeting_categories';

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, description) VALUES (:name, :description)";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);

        if($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
}
