<?php

namespace Src\Controllers;

use Src\Models\Meeting;
use Src\Models\MeetingAttendance;
use Src\Models\Member;

class AttendanceController {
    private $meetingModel;
    private $meetingAttendanceModel;
    private $db;

    public function __construct() {
        $this->meetingModel = new Meeting();
        $this->meetingAttendanceModel = new MeetingAttendance();
        
        // Quick direct DB connection for member lookup
        $dbConfig = new \Config\Database();
        $this->db = $dbConfig->getConnection();
    }

    public function joinMeeting() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        $slug = $data['slug'] ?? '';
        $identifier = $data['identifier'] ?? ''; // Can be phone_number or email

        if (!$slug || !$identifier) {
            http_response_code(400);
            echo json_encode(['error' => 'Slug and identifier are required']);
            return;
        }

        // Find meeting
        $meeting = $this->meetingModel->findBySlug($slug);
        if (!$meeting) {
            http_response_code(404);
            echo json_encode(['error' => 'Meeting not found']);
            return;
        }

        // Find member by phone or email
        $query = "SELECT id, full_name FROM members WHERE phone_number = :identifier OR email = :identifier LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':identifier', $identifier);
        $stmt->execute();
        $member = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$member) {
            http_response_code(404);
            echo json_encode([
                'status' => 'unregistered',
                'error' => 'Member not found. Please register first.'
            ]);
            return;
        }

        // Record attendance
        $this->meetingAttendanceModel->recordAttendance($meeting['id'], $member['id']);

        // Success response
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'member_name' => $member['full_name'],
            'redirect_url' => $meeting['meeting_link'] ?? null
        ]);
    }

    public function getAttendees() {
        $meetingId = $_GET['meeting'] ?? null;
        if (!$meetingId) {
            http_response_code(400);
            echo json_encode(['error' => 'Meeting ID is required']);
            return;
        }

        $attendees = $this->meetingAttendanceModel->getAttendeesByMeeting($meetingId);
        
        http_response_code(200);
        echo json_encode($attendees);
    }
    public function getAnalytics() {
        // We will collect both Event and Meeting attendance stats
        $stats = [
            'total_sessions' => 0,
            'total_attendance' => 0,
            'average_attendance' => 0,
            'attendance_rate' => 0,
            'missed_rate' => 0
        ];
        
        $breakdown = [];
        $totalPresent = 0;
        $totalAbsent = 0;

        // 1. Fetch Events
        $eventsQuery = "
            SELECT e.id, e.name as title, e.start_date as date, 'Event' as type,
                   COUNT(ea.id) as total_registered,
                   SUM(CASE WHEN ea.status = 'Checked In' THEN 1 ELSE 0 END) as present_count,
                   SUM(CASE WHEN ea.status != 'Checked In' THEN 1 ELSE 0 END) as absent_count
            FROM events e
            LEFT JOIN event_attendance ea ON e.id = ea.event_id
            GROUP BY e.id, e.name, e.start_date
            ORDER BY e.start_date DESC
        ";
        $stmt = $this->db->query($eventsQuery);
        $eventsData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($eventsData as $event) {
            $present = (int)$event['present_count'];
            $absent = (int)$event['absent_count'];
            $total = $present + $absent;
            $rate = $total > 0 ? round(($present / $total) * 100) : 0;
            
            $breakdown[] = [
                'id' => 'evt_' . $event['id'],
                'name' => $event['title'],
                'date' => date('M d, Y', strtotime($event['date'])),
                'type' => 'Event',
                'present' => $present,
                'absent' => $absent,
                'excused' => 0,
                'rate' => $rate,
                'raw_date' => $event['date']
            ];

            $totalPresent += $present;
            $totalAbsent += $absent;
            $stats['total_sessions']++;
        }

        // 2. Fetch Meetings
        $meetingsQuery = "
            SELECT m.id, m.title, m.date, 'Meeting' as type,
                   COUNT(ma.id) as present_count
            FROM meetings m
            LEFT JOIN meeting_attendance ma ON m.id = ma.meeting_id
            GROUP BY m.id, m.title, m.date
            ORDER BY m.date DESC
        ";
        $stmt = $this->db->query($meetingsQuery);
        $meetingsData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($meetingsData as $meeting) {
            $present = (int)$meeting['present_count'];
            $absent = 0; // As requested, leave absent as 0 for meetings
            $rate = $present > 0 ? 100 : 0;
            
            $breakdown[] = [
                'id' => 'mtg_' . $meeting['id'],
                'name' => $meeting['title'],
                'date' => date('M d, Y', strtotime($meeting['date'])),
                'type' => 'Meeting',
                'present' => $present,
                'absent' => $absent,
                'excused' => 0,
                'rate' => $rate,
                'raw_date' => $meeting['date']
            ];

            $totalPresent += $present;
            // No absent to add
            $stats['total_sessions']++;
        }

        // Sort breakdown by date descending
        usort($breakdown, function($a, $b) {
            return strtotime($b['raw_date']) - strtotime($a['raw_date']);
        });

        // Calculate overall stats
        $stats['total_attendance'] = $totalPresent;
        if ($stats['total_sessions'] > 0) {
            $stats['average_attendance'] = round($totalPresent / $stats['total_sessions']);
        }
        
        $grandTotal = $totalPresent + $totalAbsent;
        if ($grandTotal > 0) {
            $stats['attendance_rate'] = round(($totalPresent / $grandTotal) * 100);
            $stats['missed_rate'] = round(($totalAbsent / $grandTotal) * 100);
        } else {
            // Default if no pending/absent data to weigh against
            $stats['attendance_rate'] = 100;
        }

        http_response_code(200);
        echo json_encode([
            'stats' => $stats,
            'breakdown' => $breakdown
        ]);
    }
}
