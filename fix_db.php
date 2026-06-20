<?php
require_once 'config/database.php';

$db = (new \Config\Database())->getConnection();

$stmt = $db->prepare("UPDATE fasting_commitments SET fasting_event_id = 2 WHERE fasting_event_id IS NULL AND id IN (2, 3)");
$stmt->execute();
echo "Updated rows: " . $stmt->rowCount() . "\n";
