<?php

namespace Src\Controllers;

use Src\Models\Devotional;

class DevotionalController {
    private $devotionalModel;

    public function __construct() {
        $this->devotionalModel = new Devotional();
    }

    public function getDevotionals() {
        $devotionals = $this->devotionalModel->getAllDevotionals();
        http_response_code(200);
        echo json_encode($devotionals);
    }

    public function createDevotional() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['title']) || empty($data['date']) || empty($data['scriptureReference']) || empty($data['scriptureText']) || empty($data['message'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title, Date, Scripture Reference, Scripture Text, and Message are required']);
            return;
        }

        if ($this->devotionalModel->createDevotional($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Devotional created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create devotional']);
        }
    }
}
