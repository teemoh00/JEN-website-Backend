<?php

namespace Src\Models;

class Event extends BaseModel {
    protected $table = 'events';

    public function createEvent($data) {
        $slug = uniqid('evt_');
        $portal_link = '/event-join/' . $slug;

        $query = "INSERT INTO " . $this->table . " 
                  (name, type, start_date, start_time, end_date, end_time, venue, description, target_attendees, facilitation_fee, slug, portal_link) 
                  VALUES (:name, :type, :start_date, :start_time, :end_date, :end_time, :venue, :description, :target_attendees, :facilitation_fee, :slug, :portal_link)
                  RETURNING id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':start_date', $data['start_date']);
        $stmt->bindParam(':start_time', $data['start_time']);
        $stmt->bindParam(':end_date', $data['end_date']);
        $stmt->bindParam(':end_time', $data['end_time']);
        $stmt->bindParam(':venue', $data['venue']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':target_attendees', $data['target_attendees'], \PDO::PARAM_INT);
        $stmt->bindParam(':facilitation_fee', $data['facilitation_fee']);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':portal_link', $portal_link);
        
        if ($stmt->execute()) {
            return $stmt->fetchColumn();
        }
        return false;
    }

    public function findBySlug($slug) {
        $query = "SELECT * FROM " . $this->table . " WHERE slug = :slug LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
