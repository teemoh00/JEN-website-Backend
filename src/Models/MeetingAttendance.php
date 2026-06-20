<?php

namespace Src\Models;

use PDO;

class MeetingAttendance extends BaseModel {
    protected $table = 'meeting_attendance';

    public function recordAttendance($meetingId, $memberId) {
        $query = "INSERT INTO " . $this->table . " (meeting_id, member_id) 
                  VALUES (:meeting_id, :member_id)
                  ON CONFLICT (meeting_id, member_id) DO NOTHING";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':meeting_id', $meetingId);
        $stmt->bindParam(':member_id', $memberId);
        return $stmt->execute();
    }

    public function getAttendeesByMeeting($meetingId) {
        $query = "SELECT a.id, a.joined_at as created_at, 
                         m.full_name as member_name, 
                         m.phone_number as member_phone,
                         cg.name as member_cell_group
                  FROM " . $this->table . " a
                  JOIN members m ON a.member_id = m.id
                  LEFT JOIN cells cg ON m.cell_group_id = cg.id
                  WHERE a.meeting_id = :meeting_id
                  ORDER BY a.joined_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':meeting_id', $meetingId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
