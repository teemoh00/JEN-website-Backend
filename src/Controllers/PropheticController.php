<?php

namespace Src\Controllers;

use Src\Models\PropheticInstruction;
use Src\Models\PrayerSchedule;

class PropheticController {
    private $instructionModel;
    private $scheduleModel;

    public function __construct() {
        $this->instructionModel = new PropheticInstruction();
        $this->scheduleModel = new PrayerSchedule();
    }

    public function getInstructions() {
        $instructions = $this->instructionModel->getAllInstructions();
        http_response_code(200);
        echo json_encode($instructions);
    }

    public function createInstruction() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['title']) || empty($data['date'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title and Date are required']);
            return;
        }

        if ($this->instructionModel->createInstruction($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Prophetic instruction created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create prophetic instruction']);
        }
    }

    public function getSchedules() {
        $schedules = $this->scheduleModel->getAllSchedules();
        http_response_code(200);
        echo json_encode($schedules);
    }

    public function createSchedule() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['title'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title is required']);
            return;
        }

        if ($this->scheduleModel->createSchedule($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Prayer schedule created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create prayer schedule']);
        }
    }
}
