<?php

namespace Src\Controllers;

use Src\Models\Event;

class EventController {
    public function index() {
        $model = new Event();
        $events = $model->findAll();
        // Since findAll doesn't order by default, we could order them in the frontend or update the model.
        echo json_encode($events);
    }

    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);

        // Basic validation
        $required = ['name', 'type', 'start_date', 'start_time', 'end_date', 'end_time', 'venue'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "Field '$field' is required"]);
                return;
            }
        }

        $data = [
            'name' => $input['name'],
            'type' => $input['type'],
            'start_date' => $input['start_date'],
            'start_time' => $input['start_time'],
            'end_date' => $input['end_date'],
            'end_time' => $input['end_time'],
            'venue' => $input['venue'],
            'description' => $input['description'] ?? '',
            'target_attendees' => isset($input['target_attendees']) && $input['target_attendees'] !== '' ? (int)$input['target_attendees'] : 0,
            'facilitation_fee' => isset($input['facilitation_fee']) && $input['facilitation_fee'] !== '' ? (float)$input['facilitation_fee'] : 0.00,
        ];

        $model = new Event();
        $id = $model->createEvent($data);

        if ($id) {
            http_response_code(201);
            $event = $model->findById($id);
            echo json_encode($event);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create event']);
        }
    }

    public function getBySlug() {
        $slug = $_GET['slug'] ?? null;
        if (!$slug) {
            http_response_code(400);
            echo json_encode(['error' => 'Slug is required']);
            return;
        }

        $model = new Event();
        $event = $model->findBySlug($slug);

        if ($event) {
            echo json_encode($event);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Event not found']);
        }
    }
}
