<?php

namespace Src\Controllers;

use Src\Models\Event;
use Src\Models\EventAttendance;
use Src\Models\Member;

class EventAttendanceController {
    private $eventModel;
    private $eventAttendanceModel;
    private $db;

    public function __construct() {
        $this->eventModel = new Event();
        $this->eventAttendanceModel = new EventAttendance();
        
        $dbConfig = new \Config\Database();
        $this->db = $dbConfig->getConnection();
    }

    public function joinEvent() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        $slug = $data['slug'] ?? '';
        $identifier = $data['identifier'] ?? ''; // phone_number or email

        if (!$slug || !$identifier) {
            http_response_code(400);
            echo json_encode(['error' => 'Slug and identifier are required']);
            return;
        }

        // Find event
        $event = $this->eventModel->findBySlug($slug);
        if (!$event) {
            http_response_code(404);
            echo json_encode(['error' => 'Event not found']);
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
        $this->eventAttendanceModel->recordAttendance($event['id'], $member['id']);

        // Success response
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'member_name' => $member['full_name']
        ]);
    }

    public function getAttendees() {
        $eventId = $_GET['event'] ?? null;
        if (!$eventId) {
            http_response_code(400);
            echo json_encode(['error' => 'Event ID is required']);
            return;
        }

        $attendees = $this->eventAttendanceModel->getAttendeesByEvent($eventId);
        
        http_response_code(200);
        echo json_encode($attendees);
    }

    public function checkInAttendee() {
        $data = json_decode(file_get_contents("php://input"), true);
        $eventId = $data['event_id'] ?? null;
        $memberId = $data['member_id'] ?? null;

        if (!$eventId || !$memberId) {
            http_response_code(400);
            echo json_encode(['error' => 'event_id and member_id are required']);
            return;
        }

        $success = $this->eventAttendanceModel->checkIn($eventId, $memberId);
        
        if ($success) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Checked in successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to check in']);
        }
    }

    public function undoCheckInAttendee() {
        $data = json_decode(file_get_contents("php://input"), true);
        $eventId = $data['event_id'] ?? null;
        $memberId = $data['member_id'] ?? null;

        if (!$eventId || !$memberId) {
            http_response_code(400);
            echo json_encode(['error' => 'event_id and member_id are required']);
            return;
        }

        $success = $this->eventAttendanceModel->undoCheckIn($eventId, $memberId);
        
        if ($success) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Undo successful']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to undo check-in']);
        }
    }
}
