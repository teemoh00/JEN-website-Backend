<?php
require_once __DIR__ . '/config/database.php';
$db = (new \Config\Database())->getConnection();

$slug = uniqid('mtg_');
$portal_link = '/join/' . $slug;
$query = "INSERT INTO meetings (title, date, time, meeting_type, meeting_link, slug, portal_link) 
          VALUES ('Online Prayer Meeting', '2026-06-25', '19:00:00', 'Online', 'https://meet.google.com/abc-defg-hij', '$slug', '$portal_link')";

if ($db->exec($query)) {
    echo "Created: $slug\n";
} else {
    echo "Failed to create\n";
}
