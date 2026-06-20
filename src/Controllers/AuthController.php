<?php

namespace Src\Controllers;

use Src\Models\User;

class AuthController {
    public function login() {
        // Read JSON input
        $input = json_decode(file_get_contents('php://input'), true);

        // The React frontend sends the email address under the key "username"
        $email = $input['username'] ?? $input['email'] ?? null;
        $password = $input['password'] ?? null;

        if (!$email || !$password) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password required']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            // Remove hash from response
            unset($user['password_hash']);
            
            // Fetch member info
            $db = (new \Config\Database())->getConnection();
            // Fetch member details if they exist, including their commitment status
            $stmt = $db->prepare("
                SELECT m.*, 
                       CASE WHEN cm.id IS NOT NULL THEN 'Committed Member' ELSE 'Not Committed' END as commitment_status
                FROM members m 
                LEFT JOIN committed_members cm ON m.id = cm.member_id 
                WHERE m.email = :email
            ");
            $stmt->execute([':email' => $email]);
            $member = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($member) {
                $user['member_id'] = $member['id'];
                $user['date_of_birth'] = $member['date_of_birth'];
                $user['phone_number'] = $member['phone_number'];
                $user['residence'] = $member['residence'];
                $user['employment_status'] = $member['employment_status'];
                $user['commitment_status'] = $member['commitment_status'];
                $user['date_joined'] = $member['date_joined'];
                $user['profile'] = [
                    'full_name' => $member['full_name'],
                    'about_me' => $member['about_me'],
                    'avatar' => $member['profile_picture']
                ];
            }
            
            // In a real app we'd issue a JWT. For now, just return user info.
            echo json_encode([
                'message' => 'Login successful',
                'user' => $user,
                'token' => 'mock-jwt-token-for-dev'
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
        }
    }

    public function register() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $email = $input['email'] ?? $input['username'] ?? null;
        $password = $input['password'] ?? null;
        $phone_number = $input['phone_number'] ?? null;
        $residence = $input['residence'] ?? null;
        $employment_status = $input['employment_status'] ?? null;
        $date_of_birth = $input['date_of_birth'] ?? null;
        $gender = $input['gender'] ?? null;
        if ($date_of_birth === '') $date_of_birth = null;

        if (!$email || !$password) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password are required']);
            return;
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email already registered']);
            return;
        }

            // We don't have full_name in the registration form, so we derive from email
            $nameParts = explode('@', $email);
            $fullName = ucfirst($nameParts[0]);
            // If full_name is passed explicitly (like from Attendee Modal), use it
            if (isset($input['full_name']) && !empty($input['full_name'])) {
                $fullName = $input['full_name'];
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // We need direct DB access to perform transactions
            $db = (new \Config\Database())->getConnection();

            try {
                $db->beginTransaction();

                // 1. Insert into users (users still has first/last for now, we'll just put the full name in first_name)
                $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, is_staff) VALUES (:username, :email, :password, :first_name, :last_name, false) RETURNING id, username, email, first_name, last_name, is_staff");
                $stmt->execute([
                    ':username' => $email,
                    ':email' => $email,
                    ':password' => $hashedPassword,
                    ':first_name' => $fullName,
                    ':last_name' => ''
                ]);
                $userRecord = $stmt->fetch();

                // 2. Insert into members
                $stmt = $db->prepare("INSERT INTO members (full_name, email, phone_number, residence, employment_status, date_of_birth, gender) VALUES (:full_name, :email, :phone_number, :residence, :employment_status, :date_of_birth, :gender)");
                $stmt->execute([
                    ':full_name' => $fullName,
                    ':email' => $email,
                    ':phone_number' => $phone_number,
                    ':residence' => $residence,
                    ':employment_status' => $employment_status,
                    ':date_of_birth' => $date_of_birth,
                    ':gender' => $gender
                ]);

            $db->commit();

            // Populate the rest of the profile into userRecord so it populates frontend
            $userRecord['date_of_birth'] = $date_of_birth;
            $userRecord['residence'] = $residence;
            $userRecord['employment_status'] = $employment_status;
            $userRecord['gender'] = $gender;
            $userRecord['profile'] = [
                'full_name' => $fullName,
                'about_me' => null,
                'avatar' => null
            ];

            echo json_encode([
                'message' => 'Registration successful',
                'user' => $userRecord,
                'token' => 'mock-jwt-token-for-dev'
            ]);

        } catch (\Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => 'Failed to register: ' . $e->getMessage()]);
        }
    }

    public function updateProfile() {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? null;
        
        if (!$email) {
            http_response_code(400);
            echo json_encode(['error' => 'Email is required to update profile']);
            return;
        }

        $fullName = $input['profile']['full_name'] ?? null;
        $aboutMe = $input['profile']['about_me'] ?? null;
        $residence = $input['residence'] ?? null;
        $employmentStatus = $input['employment_status'] ?? null;
        $phoneNumber = $input['phone_number'] ?? null;
        $gender = $input['gender'] ?? null;
        $dateOfBirth = $input['date_of_birth'] ?? null;
        if ($dateOfBirth === '') $dateOfBirth = null;

        $db = (new \Config\Database())->getConnection();

        try {
            // Update members table based on email
            $stmt = $db->prepare("UPDATE members SET full_name = :full_name, about_me = :about_me, residence = :residence, employment_status = :employment_status, date_of_birth = :date_of_birth, phone_number = :phone_number, gender = :gender WHERE email = :email");
            $stmt->execute([
                ':full_name' => $fullName,
                ':about_me' => $aboutMe,
                ':residence' => $residence,
                ':employment_status' => $employmentStatus,
                ':date_of_birth' => $dateOfBirth,
                ':phone_number' => $phoneNumber,
                ':gender' => $gender,
                ':email' => $email
            ]);

            // For now, return a success message
            echo json_encode(['message' => 'Profile updated successfully']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update profile: ' . $e->getMessage()]);
        }
    }

    public function updateAvatar() {
        error_log("Incoming updateAvatar request. POST: " . print_r($_POST, true) . " FILES: " . print_r($_FILES, true));
        $email = $_POST['email'] ?? null;
        if (!$email) {
            http_response_code(400);
            echo json_encode(['error' => 'Email is required', 'debug_post' => $_POST, 'debug_files' => $_FILES]);
            return;
        }

        if (!isset($_FILES['profile_avatar']) || $_FILES['profile_avatar']['error'] !== UPLOAD_ERR_OK) {
            // Also check if they sent it as 'profile.avatar' literally
            if (isset($_FILES['profile.avatar'])) {
                $_FILES['profile_avatar'] = $_FILES['profile.avatar'];
            } else if (isset($_FILES['avatar'])) {
                $_FILES['profile_avatar'] = $_FILES['avatar'];
            }
            
            if (!isset($_FILES['profile_avatar']) || $_FILES['profile_avatar']['error'] !== UPLOAD_ERR_OK) {
                http_response_code(400);
                echo json_encode(['error' => 'No valid image uploaded', 'debug_files' => $_FILES, 'debug_post' => $_POST]);
                return;
            }
        }

        $file = $_FILES['profile_avatar'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . md5($email . time()) . '.' . $ext;
        
        $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $avatarUrl = 'http://localhost:8000/uploads/avatars/' . $filename;

            $db = (new \Config\Database())->getConnection();
            try {
                $stmt = $db->prepare("UPDATE members SET profile_picture = :avatar WHERE email = :email");
                $stmt->execute([
                    ':avatar' => $avatarUrl,
                    ':email' => $email
                ]);
                echo json_encode(['message' => 'Avatar updated successfully', 'avatarUrl' => $avatarUrl]);
            } catch (\Exception $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to save uploaded file']);
        }
    }

    public function getUser() {
        $email = $_GET['email'] ?? null;
        if (!$email) {
            http_response_code(400);
            echo json_encode(['error' => 'Email parameter is required']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            return;
        }

        unset($user['password_hash']);

        $db = (new \Config\Database())->getConnection();
        $stmt = $db->prepare("
            SELECT m.*, c.name as cell_group_name,
                   CASE WHEN cm.id IS NOT NULL THEN 'Committed Member' ELSE 'Not Committed' END as commitment_status
            FROM members m 
            LEFT JOIN cells c ON m.cell_group_id = c.id
            LEFT JOIN committed_members cm ON m.id = cm.member_id 
            WHERE m.email = :email
        ");
        $stmt->execute([':email' => $email]);
        $member = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($member) {
            $user['member_id'] = $member['id'];
            $user['date_of_birth'] = $member['date_of_birth'];
            $user['phone_number'] = $member['phone_number'];
            $user['residence'] = $member['residence'];
            $user['employment_status'] = $member['employment_status'];
            $user['commitment_status'] = $member['commitment_status'];
            $user['date_joined'] = $member['date_joined'];
            $user['cell_group_id'] = $member['cell_group_id'];
            $user['cell_group_name'] = $member['cell_group_name'];
            $user['gender'] = $member['gender'] ?? null;
            $user['profile'] = [
                'full_name' => $member['full_name'],
                'about_me' => $member['about_me'],
                'avatar' => $member['profile_picture']
            ];
        }

        echo json_encode(['user' => $user]);
    }
}
