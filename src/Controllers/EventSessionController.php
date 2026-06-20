<?php

namespace Src\Controllers;

use Src\Models\EventSession;

class EventSessionController {
    private $eventSessionModel;

    public function __construct() {
        $this->eventSessionModel = new EventSession();
    }

    public function getSessions() {
        $eventId = $_GET['event'] ?? null;
        if (!$eventId) {
            http_response_code(400);
            echo json_encode(['error' => 'Event ID is required']);
            return;
        }

        $sessions = $this->eventSessionModel->getSessionsByEvent($eventId);
        
        http_response_code(200);
        echo json_encode($sessions);
    }

    public function createSession() {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['event_id']) || !isset($input['title']) || !isset($input['day_name']) || !isset($input['session_type']) || !isset($input['start_time']) || !isset($input['end_time'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }

        if ($this->eventSessionModel->createSession($input)) {
            http_response_code(201);
            echo json_encode(['message' => 'Session created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create session']);
        }
    }

    public function deleteSession() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Session ID is required']);
            return;
        }

        if ($this->eventSessionModel->deleteSession($id)) {
            http_response_code(200);
            echo json_encode(['message' => 'Session deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete session']);
        }
    }
}
