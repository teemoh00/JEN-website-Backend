<?php

namespace Src\Controllers;

use Src\Models\Meeting;

class MeetingController {
    private $meetingModel;

    public function __construct() {
        $this->meetingModel = new Meeting();
    }

    public function index() {
        $meetings = $this->meetingModel->findAllWithCategory();
        http_response_code(200);
        echo json_encode($meetings);
    }

    public function bySlug() {
        $slug = $_GET['slug'] ?? '';
        if (!$slug) {
            http_response_code(400);
            echo json_encode(['error' => 'Slug is required']);
            return;
        }

        $meeting = $this->meetingModel->findBySlug($slug);
        if ($meeting) {
            http_response_code(200);
            echo json_encode($meeting);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Meeting not found']);
        }
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!empty($data['title']) && !empty($data['date'])) {
            $meetingId = $this->meetingModel->create([
                'title' => $data['title'],
                'category_id' => $data['category_id'] ?? $data['category'] ?? null,
                'date' => $data['date'],
                'time' => $data['time'] ?? null,
                'location' => $data['location'] ?? null,
                'description' => $data['description'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'meeting_type' => $data['meeting_type'] ?? 'Physical',
                'meeting_link' => $data['meeting_link'] ?? null,
                'facilitator_id' => $data['facilitator'] ?? null
            ]);

            if($meetingId) {
                http_response_code(201);
                echo json_encode(["message" => "Meeting created successfully.", "id" => $meetingId]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to create meeting."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Unable to create meeting. Data is incomplete."]);
        }
    }

    public function stats() {
        // Basic stats logic
        $meetings = $this->meetingModel->findAll();
        $total = count($meetings);
        
        $upcoming = 0;
        $upcoming_7 = 0;
        $completed = 0;
        $now = new \DateTime();
        
        foreach ($meetings as $meeting) {
            $date = new \DateTime($meeting['date'] . ' ' . ($meeting['time'] ?? '00:00:00'));
            if ($date > $now) {
                $upcoming++;
                $diff = $now->diff($date);
                if ($diff->days <= 7) {
                    $upcoming_7++;
                }
            } else {
                $completed++;
            }
        }
        
        http_response_code(200);
        echo json_encode([
            "total_meetings" => $total,
            "upcoming" => $upcoming,
            "upcoming_7_days" => $upcoming_7,
            "completed" => $completed,
            "avg_attendance" => 0 // Dummy value for now
        ]);
    }

    public function destroy($id) {
        if ($this->meetingModel->delete($id)) {
            http_response_code(200);
            echo json_encode(["message" => "Meeting deleted successfully."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to delete meeting."]);
        }
    }
}
