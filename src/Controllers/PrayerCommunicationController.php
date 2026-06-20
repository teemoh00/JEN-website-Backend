<?php

namespace Src\Controllers;

use Src\Models\PrayerMessage;

class PrayerCommunicationController {
    private $messageModel;

    public function __construct() {
        $this->messageModel = new PrayerMessage();
    }

    public function getMessages() {
        $messages = $this->messageModel->getAllMessages();
        http_response_code(200);
        echo json_encode($messages);
    }

    public function sendMessage() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['body']) || empty($data['type'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Message body and type are required']);
            return;
        }

        // Simulate sending logic (e.g. log to DB instead of actual API call to Twilio/SendGrid)
        $data['status'] = 'Sent';

        if ($this->messageModel->createMessage($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Communication sent successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to send communication']);
        }
    }

    public function getStats() {
        $messages = $this->messageModel->getAllMessages();
        
        $totalSent = count($messages);
        $totalSMS = count(array_filter($messages, fn($m) => strcasecmp($m['type'], 'SMS') === 0));
        $totalEmail = count(array_filter($messages, fn($m) => strcasecmp($m['type'], 'Email') === 0));

        http_response_code(200);
        echo json_encode([
            'total_communications' => $totalSent,
            'sms_sent' => $totalSMS,
            'emails_sent' => $totalEmail
        ]);
    }
}
