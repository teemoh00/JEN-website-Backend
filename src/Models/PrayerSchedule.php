<?php

namespace Src\Models;

class PrayerSchedule extends BaseModel {
    protected $table = 'prayer_schedules';

    public function createSchedule($data) {
        $query = "INSERT INTO " . $this->table . " (title, schedule_details, start_date, end_date) 
                  VALUES (:title, :schedule_details, :start_date, :end_date)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':schedule_details', $data['schedule_details']);
        $stmt->bindParam(':start_date', $data['start_date']);
        $stmt->bindParam(':end_date', $data['end_date']);
        return $stmt->execute();
    }

    public function getAllSchedules() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
