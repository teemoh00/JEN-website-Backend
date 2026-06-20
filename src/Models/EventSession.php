<?php

namespace Src\Models;

class EventSession {
    private $db;
    private $table = 'event_sessions';

    public function __construct() {
        $this->db = (new \Config\Database())->getConnection();
    }

    public function getSessionsByEvent($eventId) {
        // Order by day_name and start_time
        $query = "SELECT * FROM " . $this->table . " WHERE event_id = :event_id ORDER BY day_name ASC, start_time ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':event_id' => $eventId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function createSession($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (event_id, title, day_name, session_type, start_time, end_time, speaker, location, description)
                  VALUES 
                  (:event_id, :title, :day_name, :session_type, :start_time, :end_time, :speaker, :location, :description)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':event_id' => $data['event_id'],
            ':title' => $data['title'],
            ':day_name' => $data['day_name'],
            ':session_type' => $data['session_type'],
            ':start_time' => $data['start_time'],
            ':end_time' => $data['end_time'],
            ':speaker' => $data['speaker'] ?? null,
            ':location' => $data['location'] ?? null,
            ':description' => $data['description'] ?? null
        ]);
    }

    public function deleteSession($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}
