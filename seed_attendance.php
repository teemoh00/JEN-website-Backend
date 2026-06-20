<?php
require_once __DIR__ . '/config/database.php';
$db = (new \Config\Database())->getConnection();

// Seed attendance for members that exist but have no attendance
$stmt = $db->query("SELECT id FROM members");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($members as $m) {
    $id = $m['id'];
    // Check if attendance exists
    $check = $db->prepare("SELECT COUNT(*) FROM attendance WHERE member_id = ?");
    $check->execute([$id]);
    if ($check->fetchColumn() == 0) {
        $db->query("INSERT INTO attendance (member_id, meeting_type, date, attended) VALUES 
            ($id, 'Sunday Service', '2026-06-14', true),
            ($id, 'Mid-Week Cell Group', '2026-06-10', true),
            ($id, 'Sunday Service', '2026-06-07', false),
            ($id, 'Mid-Week Cell Group', '2026-06-03', true),
            ($id, 'Sunday Service', '2026-05-31', true)");
    }
}
echo "Seeded attendance records.\n";
