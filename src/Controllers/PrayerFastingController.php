<?php

namespace Src\Controllers;

use Src\Models\FastingEvent;
use Src\Models\FastingCommitment;

class PrayerFastingController {
    private $eventModel;
    private $commitmentModel;

    public function __construct() {
        $this->eventModel = new FastingEvent();
        $this->commitmentModel = new FastingCommitment();
    }

    public function getEvents() {
        $events = $this->eventModel->getAllEvents();
        http_response_code(200);
        echo json_encode($events);
    }

    public function getEvent($id) {
        $event = $this->eventModel->getEventById($id);
        if ($event) {
            http_response_code(200);
            echo json_encode($event);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Event not found']);
        }
    }

    public function createEvent() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['title']) || empty($data['start_date']) || empty($data['end_date'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title, Start Date, and End Date are required']);
            return;
        }

        if ($this->eventModel->createEvent($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Fasting event created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create fasting event']);
        }
    }

    public function getCommitments() {
        $commitments = $this->commitmentModel->getAllCommitments();
        http_response_code(200);
        echo json_encode($commitments);
    }

    public function commitToFast() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['full_name']) || empty($data['days_fasting'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Full Name and Days Fasting are required']);
            return;
        }

        if (is_array($data['days_fasting'])) {
            $data['days_fasting'] = json_encode($data['days_fasting']);
        }

        if ($this->commitmentModel->commit($data)) {
            http_response_code(201);
            echo json_encode(['message' => 'Fasting commitment recorded successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to record fasting commitment']);
        }
    }

    public function getStats() {
        $events = $this->eventModel->getAllEvents();
        $commitments = $this->commitmentModel->getAllCommitments();

        $uniqueParticipants = [];
        $todayCommitments = 0;
        $dayCounts = [
            'Monday' => 0, 'Tuesday' => 0, 'Wednesday' => 0,
            'Thursday' => 0, 'Friday' => 0, 'Saturday' => 0, 'Sunday' => 0
        ];
        $commitmentsOverTimeRaw = [];
        $today = date('Y-m-d');

        foreach ($commitments as $c) {
            // Unique participants by email or phone
            $key = (!empty($c['email'])) ? $c['email'] : ((!empty($c['phone'])) ? $c['phone'] : $c['id']);
            $uniqueParticipants[$key] = true;

            // Today's commitments
            $cDate = date('Y-m-d', strtotime($c['created_at']));
            if ($cDate === $today) {
                $todayCommitments++;
            }

            // Days distribution
            $daysArray = json_decode($c['days_fasting'], true);
            if (is_array($daysArray)) {
                foreach ($daysArray as $day) {
                    if (isset($dayCounts[$day])) {
                        $dayCounts[$day]++;
                    }
                }
            }

            // Commitments over time
            $shortDate = date('M j', strtotime($c['created_at']));
            if (!isset($commitmentsOverTimeRaw[$shortDate])) {
                $commitmentsOverTimeRaw[$shortDate] = 0;
            }
            $commitmentsOverTimeRaw[$shortDate]++;
        }

        $mostPopularDay = 'N/A';
        $maxCount = -1;
        $dayDistribution = [];
        $shortDays = ['Monday'=>'Mon', 'Tuesday'=>'Tue', 'Wednesday'=>'Wed', 'Thursday'=>'Thu', 'Friday'=>'Fri', 'Saturday'=>'Sat', 'Sunday'=>'Sun'];
        foreach ($dayCounts as $day => $count) {
            $dayDistribution[] = ['name' => $shortDays[$day], 'count' => $count];
            if ($count > $maxCount) {
                $maxCount = $count;
                $mostPopularDay = $day;
            }
        }

        $commitmentsOverTime = [];
        foreach ($commitmentsOverTimeRaw as $date => $count) {
            $commitmentsOverTime[] = ['date' => $date, 'count' => $count];
        }
        // sort by date if needed, though they are likely appended in order

        $stats = [
            'total_fasts_declared' => count($events),
            'total_commitments' => count($commitments),
            'unique_participants' => count($uniqueParticipants),
            'today_commitments' => $todayCommitments,
            'most_popular_day' => $maxCount > 0 ? $mostPopularDay : 'N/A',
            'dayDistribution' => $dayDistribution,
            'commitmentsOverTime' => $commitmentsOverTime,
            'participationData' => [
                ['name' => 'Active Participants', 'value' => count($uniqueParticipants)],
                ['name' => 'Inactive', 'value' => max(0, 100 - count($uniqueParticipants))] // just a dummy filler for inactive
            ]
        ];

        http_response_code(200);
        echo json_encode($stats);
    }
}
