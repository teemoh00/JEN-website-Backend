<?php

namespace Src\Models;

use PDO;

class EventAttendance extends BaseModel {
    protected $table = 'event_attendance';

    public function recordAttendance($eventId, $memberId) {
        $query = "INSERT INTO " . $this->table . " (event_id, member_id) 
                  VALUES (:event_id, :member_id)
                  ON CONFLICT (event_id, member_id) DO NOTHING";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':event_id', $eventId);
        $stmt->bindParam(':member_id', $memberId);
        
        return $stmt->execute();
    }

    public function getAttendeesByEvent($eventId) {
        $query = "SELECT ea.*, m.full_name, m.email, m.phone_number, m.gender, m.residence 
                  FROM " . $this->table . " ea
                  JOIN members m ON ea.member_id = m.id
                  WHERE ea.event_id = :event_id
                  ORDER BY ea.timestamp DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':event_id', $eventId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function checkIn($eventId, $memberId, $method = 'Manual') {
        $query = "UPDATE " . $this->table . " 
                  SET status = 'Checked In', check_in_time = CURRENT_TIMESTAMP, check_in_method = :method 
                  WHERE event_id = :event_id AND member_id = :member_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':event_id', $eventId);
        $stmt->bindParam(':member_id', $memberId);
        $stmt->bindParam(':method', $method);
        
        return $stmt->execute();
    }

    public function undoCheckIn($eventId, $memberId) {
        $query = "UPDATE " . $this->table . " 
                  SET status = 'Pending', check_in_time = NULL, check_in_method = NULL 
                  WHERE event_id = :event_id AND member_id = :member_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':event_id', $eventId);
        $stmt->bindParam(':member_id', $memberId);
        
        return $stmt->execute();
    }
}
