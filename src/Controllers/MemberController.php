<?php

namespace Src\Controllers;

use Src\Models\Member;

class MemberController {
    public function index() {
        $model = new Member();
        $cellId = $_GET['cell_id'] ?? null;
        $commitment = $_GET['commitment'] ?? null;
        
        if ($cellId) {
            $members = $model->findByCellId($cellId);
        } else if ($commitment && $commitment === 'Committed Member') {
            $members = $model->findByCommitment($commitment);
        } else {
            $members = $model->findAllWithCell();
        }
        
        echo json_encode($members);
    }

    public function show($id) {
        $model = new Member();
        $member = $model->findById($id);
        
        if ($member) {
            echo json_encode($member);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Member not found']);
        }
    }

    public function commitToMinistry() {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? null;

        if (!$email) {
            http_response_code(400);
            echo json_encode(['error' => 'Email is required']);
            return;
        }

        $db = (new \Config\Database())->getConnection();

        // Find member ID first
        $stmt = $db->prepare("SELECT id FROM members WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $memberId = $stmt->fetchColumn();

        if (!$memberId) {
            http_response_code(404);
            echo json_encode(['error' => 'Member record not found']);
            return;
        }

        // Insert into committed_members if not exists (using conflict ignore or handling exception)
        try {
            $stmt = $db->prepare("INSERT INTO committed_members (member_id) VALUES (:member_id) ON CONFLICT (member_id) DO NOTHING");
            $stmt->execute([':member_id' => $memberId]);
            echo json_encode(['message' => 'Successfully committed to ministry']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to commit: ' . $e->getMessage()]);
        }
    }

    public function getAttendance() {
        $memberId = $_GET['member_id'] ?? null;
        if (!$memberId) {
            http_response_code(400);
            echo json_encode(['error' => 'member_id is required']);
            return;
        }

        $db = (new \Config\Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM attendance WHERE member_id = :member_id ORDER BY date DESC");
        $stmt->execute([':member_id' => $memberId]);
        $attendance = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        echo json_encode($attendance);
    }

    public function assignCell() {
        $input = json_decode(file_get_contents('php://input'), true);
        $memberIds = $input['member_ids'] ?? [];
        $cellId = $input['cell_id'] ?? null;

        if (empty($memberIds) || !$cellId) {
            http_response_code(400);
            echo json_encode(['error' => 'member_ids and cell_id are required']);
            return;
        }

        $db = (new \Config\Database())->getConnection();
        $placeholders = implode(',', array_fill(0, count($memberIds), '?'));
        $query = "UPDATE members SET cell_group_id = ? WHERE id IN ($placeholders)";
        $stmt = $db->prepare($query);
        $params = array_merge([$cellId], $memberIds);
        
        if ($stmt->execute($params)) {
            echo json_encode(['message' => 'Members assigned successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to assign members']);
        }
    }
}
