<?php

namespace Src\Models;

use PDO;

class Meeting extends BaseModel {
    protected $table = 'meetings';

    public function findAllWithCategory() {
        $query = "SELECT m.*, mc.name as category_name, 
                         mem.full_name as facilitator_name
                  FROM " . $this->table . " m 
                  LEFT JOIN meeting_categories mc ON m.category_id = mc.id 
                  LEFT JOIN members mem ON m.facilitator_id = mem.id
                  ORDER BY m.date DESC, m.time DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $slug = uniqid('mtg_');
        $portal_link = '/join/' . $slug;

        $query = "INSERT INTO " . $this->table . " 
                  (title, category_id, date, time, location, description, end_date, meeting_type, meeting_link, facilitator_id, slug, portal_link) 
                  VALUES (:title, :category_id, :date, :time, :location, :description, :end_date, :meeting_type, :meeting_link, :facilitator_id, :slug, :portal_link)";
        
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':date', $data['date']);
        $stmt->bindParam(':time', $data['time']);
        $stmt->bindParam(':location', $data['location']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':end_date', $data['end_date']);
        $stmt->bindParam(':meeting_type', $data['meeting_type']);
        $stmt->bindParam(':meeting_link', $data['meeting_link']);
        $stmt->bindParam(':facilitator_id', $data['facilitator_id']);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':portal_link', $portal_link);

        if($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function findBySlug($slug) {
        $query = "SELECT m.*, mc.name as category_name, 
                         mem.full_name as facilitator_name
                  FROM " . $this->table . " m 
                  LEFT JOIN meeting_categories mc ON m.category_id = mc.id 
                  LEFT JOIN members mem ON m.facilitator_id = mem.id
                  WHERE m.slug = :slug LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
